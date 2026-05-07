<?php
// Khởi tạo kết nối database và session
require_once '../includes/bootstrap.php';
require_once '../includes/header.php';
require_once __DIR__ . '/../includes/news_helper.php';

// Hàm lấy nội dung RSS feed từ URL
function fetchRssFeed($url){
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 3);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2);
    curl_setopt($ch, CURLOPT_USERAGENT, 'MusicStore-NewsBot/1.0 (+https://yourdomain.example)');
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if($res && $code >= 200 && $code < 300) return $res;
    return false;
}

// Hàm lấy tin tức từ nhiều RSS feeds với cache
function getNewsItems(array $feeds, $cacheFile, $cacheTtl = 3600){
    // Kiểm tra cache còn hiệu lực không (1 giờ)
    if(file_exists($cacheFile) && (time() - filemtime($cacheFile) < $cacheTtl)){
        $json = file_get_contents($cacheFile);
        $data = json_decode($json, true);
        if(is_array($data)) return $data;
    }

    $items = [];
    // Duyệt qua từng RSS feed
    foreach($feeds as $feed){
        $raw = fetchRssFeed($feed);
        if(!$raw) continue;
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($raw, 'SimpleXMLElement', LIBXML_NOCDATA);
        if(!$xml) continue;

        // Parse RSS format (channel->item)
        if(isset($xml->channel->item)){
            foreach($xml->channel->item as $it){
                $title = (string) $it->title;
                $link = (string) $it->link;
                $desc = (string) ($it->description ?? $it->children('http://purl.org/dc/elements/1.1/')->description);
                $pub = (string) $it->pubDate ?: (string) $it->children('http://purl.org/dc/elements/1.1/')->date;
                $timestamp = $pub ? strtotime($pub) : time();
                
                // Lấy thumbnail từ enclosure hoặc media:content
                $thumb = null;
                if(isset($it->enclosure) && isset($it->enclosure['url'])) $thumb = (string)$it->enclosure['url'];
                else {
                    $namespaces = $it->getNameSpaces(true);
                    if(isset($namespaces['media'])){
                        $media = $it->children($namespaces['media']);
                        if(isset($media->content) && isset($media->content->attributes()->url)) $thumb = (string)$media->content->attributes()->url;
                    }
                }
                
                // Lấy nguồn tin
                $source = null;
                if(isset($it->source)) $source = (string)$it->source;
                else { $u = parse_url($link); if(isset($u['host'])) $source = $u['host']; }
                $items[] = ['title'=>$title,'link'=>$link,'desc'=>$desc,'time'=>$timestamp,'thumb'=>$thumb,'source'=>$source];
            }
        } elseif(isset($xml->entry)){
            foreach($xml->entry as $it){
                $title = (string) $it->title;
                $link = '';
                if(isset($it->link['href'])) $link = (string)$it->link['href'];
                elseif(isset($it->link->attributes()->href)) $link = (string)$it->link->attributes()->href;
                $desc = (string) ($it->summary ?: $it->content);
                $pub = (string) ($it->updated ?: $it->published);
                $timestamp = $pub ? strtotime($pub) : time();
                // try media thumbnail
                $thumb = null;
                $namespaces = $it->getNameSpaces(true);
                if(isset($namespaces['media'])){
                    $media = $it->children($namespaces['media']);
                    if(isset($media->thumbnail) && isset($media->thumbnail->attributes()->url)) $thumb = (string)$media->thumbnail->attributes()->url;
                }
                $source = null;
                if(isset($it->source)) $source = (string)$it->source;
                else { $u = parse_url($link); if(isset($u['host'])) $source = $u['host']; }
                $items[] = ['title'=>$title,'link'=>$link,'desc'=>$desc,'time'=>$timestamp,'thumb'=>$thumb,'source'=>$source];
            }
        }
    }

    // Sắp xếp theo thời gian mới nhất
    usort($items, function($a,$b){ return $b['time'] <=> $a['time']; });
    // Giới hạn 40 tin để tải nhanh
    $items = array_slice($items,0,40);
    // Lưu vào cache
    @file_put_contents($cacheFile, json_encode($items, JSON_UNESCAPED_UNICODE));
    return $items;
}

// Danh sách các RSS feeds (giảm số lượng để load nhanh)
$feeds = [
    // Vietnamese culture/news and music
    'https://vnexpress.net/rss/van-hoa.rss',
    'https://zingnews.vn/rss/tin-nhac.rss',
    // English music/gear/news
    'https://www.musicradar.com/news/rss',
    'https://pitchfork.com/rss/news/',
    // Google News queries for keywords (RSS)
    'https://news.google.com/rss/search?q=music+instrument&hl=vi&gl=VN&ceid=VN:vi',
];
$cacheFile = __DIR__ . '/../storage/news_cache.json';
// Lấy tin tức với cache 1 giờ
$newsItems = nh_fetch_rss($feeds, $cacheFile, 3600);

// Load tin tức thêm thủ công từ admin
$manualFile = __DIR__ . '/../storage/manual_news.json';
$manualItems = [];
if(file_exists($manualFile)){
    $manualItems = json_decode(file_get_contents($manualFile), true) ?: [];
}

// Tích hợp NewsAPI nếu có key
if(defined('NEWSAPI_KEY') && NEWSAPI_KEY){
    $newsApiCache = __DIR__ . '/../storage/newsapi_cache.json';
    $newsApiItems = nh_fetch_newsapi(NEWSAPI_KEY, $newsApiCache, 3600);
    if(!empty($newsApiItems)){
        // Gộp tin nhưng tránh trùng lặp
        $existing = array_column($newsItems, 'link');
        foreach($newsApiItems as $nai){ 
            if(in_array($nai['link'], $existing)) continue; 
            array_unshift($newsItems, $nai); 
        }
    }
}
?>

<div class="container mt-5 mb-5">
    <div class="text-center mb-4">
        <p class="text-muted fs-5">
            Cập nhật những thông tin mới nhất về âm nhạc, sản phẩm, khuyến mãi và phần mềm tại <strong>Music Store</strong>.
        </p>
    </div>

    <?php
    // Phân loại tin tức theo từ khóa
    $categories = [
        'Sản phẩm' => ['keywords' => ['giảm','sale','discount','giá','rẻ','sinh viên','sale','deal','mua','bán','giá rẻ','khuyến mãi','review','đánh giá','amp','pedal','accessory','accessories','amp'] , 'items'=>[]],
        'Phần mềm' => ['keywords' => ['fl studio','ableton','logic pro','pro tools','plugin','vst','metro boomin','studio'],'items'=>[]],
        'Nghệ sĩ' => ['keywords' => ['nghệ sĩ','artist','producer','ca sĩ','nói','interview','phỏng vấn','tuyên bố','comment'],'items'=>[]],
        'Tin âm nhạc' => ['keywords' => ['album','single','bài hát','concert','tour','award','giải','chart','top','ca khúc','nhạc'],'items'=>[]],
        'Khác' => ['keywords'=>[], 'items'=>[]]
    ];

    // Thêm tin thủ công vào danh mục trước
    if(!empty($manualItems)){
        foreach($manualItems as $m){
            $catKey = $m['category'] ?? 'Khác';
            $it = [
                'title' => $m['title'] ?? '',
                'link' => $m['link'] ?? '#',
                'desc' => $m['content'] ?? '',
                'time' => $m['time'] ?? time(),
                'thumb' => $m['thumb'] ?? null,
                'source' => $m['source'] ?? ''
            ];
            if(isset($categories[$catKey])){
                $categories[$catKey]['items'][] = $it;
            } else {
                $categories['Khác']['items'][] = $it;
            }
        }
    }

    // Phân loại tin tức RSS vào các danh mục dựa trên từ khóa
    foreach($newsItems as $it){
        $hay = mb_strtolower($it['title'].' '.$it['desc']);
        $assigned = false;
        foreach($categories as $catName => &$cat){
            if(empty($cat['keywords'])) continue;
            foreach($cat['keywords'] as $kw){
                if(stripos($hay, $kw) !== false){
                    $cat['items'][] = $it;
                    $assigned = true;
                    break 2;
                }
            }
        }
        if(!$assigned) $categories['Khác']['items'][] = $it;
    }

    // Hiển thị từng danh mục
    foreach($categories as $catName => $cat){
        $items = $cat['items'];
        if(empty($items)) continue;
    ?>
    <section class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h4 class="mb-0"><?= htmlspecialchars($catName) ?></h4>
            <small class="text-muted"><?= count($items) ?> tin</small>
        </div>
        <div class="row g-3 news-grid" data-cat="<?= htmlspecialchars($catName) ?>">
            <?php foreach($items as $i => $n):
                $title = htmlspecialchars($n['title']);
                $link = $n['link'] ?: '#';
                $date = date('d/m/Y', $n['time']);
                $desc = strip_tags($n['desc']);
                $snippet = strlen($desc) > 220 ? htmlspecialchars(mb_substr($desc,0,220)).'...' : htmlspecialchars($desc);
                $thumb = $n['thumb'] ?? null;
                // Dùng thumbnail có sẵn từ RSS, không fetch OG để tải nhanh
                if(empty($thumb)) $thumb = '/assets/images/no-image.png';
                $source = $n['source'] ?: parse_url($link, PHP_URL_HOST);
                // Ẩn tin từ thứ 7 trở đi (dùng nút "Tải thêm" để hiện)
                $hidden = $i >= 6 ? 'more-item d-none' : 'more-item';
            ?>
            <div class="col-12 col-md-6 <?= $hidden ?>">
                <a href="<?= htmlspecialchars($link) ?>" target="_blank" rel="noopener" class="d-flex gap-3 text-reset text-decoration-none border rounded-3 p-3 shadow-sm h-100">
                    <img src="<?= htmlspecialchars($thumb) ?>" alt="thumb" loading="lazy" style="width:120px;height:80px;object-fit:cover;border-radius:6px;flex-shrink:0">
                    <div>
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="mb-1" style="font-size:1rem;color:#0d47a1"><?= $title ?></h5>
                        </div>
                        <div class="text-muted" style="font-size:0.9rem"><?= $snippet ?></div>
                        <div class="mt-2 text-muted" style="font-size:0.8rem"><?= htmlspecialchars($source) ?> · <?= $date ?></div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if(count($items) > 6): ?>
            <div class="text-center mt-2">
                <button class="btn btn-sm btn-outline-primary load-more" data-cat="<?= htmlspecialchars($catName) ?>">Tải thêm</button>
            </div>
        <?php endif; ?>
    </section>
    <?php }
    ?>
</div>

<?php require_once '../includes/footer.php'; ?>
<script>
// Xử lý nút "Tải thêm" - hiện các tin đã ẩn
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.load-more').forEach(btn => {
        btn.addEventListener('click', function(){
            const cat = this.getAttribute('data-cat');
            const container = document.querySelector('.news-grid[data-cat="'+cat+'"]');
            if(!container) return;
            // Hiện tất cả tin đã ẩn
            container.querySelectorAll('.more-item.d-none').forEach(el => el.classList.remove('d-none'));
            // Ẩn nút "Tải thêm"
            this.style.display = 'none';
        });
    });
});
</script>
