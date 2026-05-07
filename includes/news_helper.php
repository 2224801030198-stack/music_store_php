<?php
/**
 * NEWS HELPER - HÀM TIỆN ÍCH CHO TÍNH NĂNG TIN TỨC
 * Tổng hợp tin từ RSS feeds, NewsAPI với caching và phân loại theo từ khóa
 */

/**
 * Lấy dữ liệu đã cache từ file JSON
 * @param string $file Đường dẫn file cache
 * @param int $ttl Thời gian sống (giây) - mặc định 3600 (1 tiếng)
 * @return array Dữ liệu cache hoặc mảng rỗng nếu hết hạn
 */
if(!function_exists('nh_get_cached')){
    function nh_get_cached($file, $ttl = 3600){
        if(file_exists($file) && (time() - filemtime($file) < $ttl)){
            $json = @file_get_contents($file);
            return json_decode($json, true) ?: [];
        }
        return [];
    }
}

/**
 * Lưu dữ liệu vào file cache dạng JSON
 * @param string $file Đường dẫn file cache
 * @param array $data Dữ liệu cần lưu
 */
if(!function_exists('nh_set_cached')){
    function nh_set_cached($file, $data){
        @file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
    }
}

/**
 * Lấy tin từ nhiều RSS feeds với cache
 * Hỗ trợ cả RSS 2.0 (channel/item) và Atom (entry)
 * @param array $feeds Danh sách URL RSS feeds
 * @param string $cacheFile Đường dẫn file cache
 * @param int $cacheTtl Thời gian cache (giây) - mặc định 1800 (30 phút)
 * @return array Danh sách tin tức đã sắp xếp theo thời gian mới nhất
 */
if(!function_exists('nh_fetch_rss')){
    function nh_fetch_rss(array $feeds, $cacheFile, $cacheTtl = 1800){
        $cached = nh_get_cached($cacheFile, $cacheTtl);
        if(!empty($cached)) return $cached;

        $items = [];
        foreach($feeds as $feed){
            $raw = false;
            $ch = curl_init($feed);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 6);
            curl_setopt($ch, CURLOPT_USERAGENT, 'MusicStore-NewsBot/1.0');
            $raw = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if(!$raw || $code < 200 || $code >= 300) continue;
            libxml_use_internal_errors(true);
            $xml = @simplexml_load_string($raw, 'SimpleXMLElement', LIBXML_NOCDATA);
            if(!$xml) continue;

            if(isset($xml->channel->item)){
                foreach($xml->channel->item as $it){
                    $title = (string) ($it->title ?? '');
                    $link = (string) ($it->link ?? '');
                    $desc = (string) ($it->description ?? '');
                    $pub = (string) ($it->pubDate ?? '');
                    $timestamp = $pub ? strtotime($pub) : time();
                    $thumb = null;
                    if(isset($it->enclosure) && isset($it->enclosure['url'])) $thumb = (string)$it->enclosure['url'];
                    $namespaces = $it->getNameSpaces(true);
                    if(!$thumb && isset($namespaces['media'])){
                        $media = $it->children($namespaces['media']);
                        if(isset($media->content) && isset($media->content->attributes()->url)) $thumb = (string)$media->content->attributes()->url;
                    }
                    $source = null;
                    if(isset($it->source)) $source = (string)$it->source;
                    else { $u = parse_url($link); if(isset($u['host'])) $source = $u['host']; }
                    $items[] = ['title'=>$title,'link'=>$link,'desc'=>$desc,'time'=>$timestamp,'thumb'=>$thumb,'source'=>$source];
                }
            } elseif(isset($xml->entry)){
                foreach($xml->entry as $it){
                    $title = (string) ($it->title ?? '');
                    $link = '';
                    if(isset($it->link['href'])) $link = (string)$it->link['href'];
                    elseif(isset($it->link->attributes()->href)) $link = (string)$it->link->attributes()->href;
                    $desc = (string) ($it->summary ?? $it->content ?? '');
                    $pub = (string) ($it->updated ?? $it->published ?? '');
                    $timestamp = $pub ? strtotime($pub) : time();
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

        // deduplicate by link
        $unique = [];
        foreach($items as $it){ if(empty($it['link'])) continue; $unique[$it['link']] = $it; }
        $items = array_values($unique);
        usort($items, function($a,$b){ return ($b['time'] ?? 0) <=> ($a['time'] ?? 0); });
        $items = array_slice($items,0,60);
        nh_set_cached($cacheFile, $items);
        return $items;
    }
}

/**
 * Lấy tin từ NewsAPI với nhiều query khác nhau
 * Tìm kiếm tin về âm nhạc, nhạc cụ, album, concert, producer...
 * @param string $key API key của NewsAPI
 * @param string $cacheFile Đường dẫn file cache
 * @param int $cacheTtl Thời gian cache (giây) - mặc định 1800
 * @return array Danh sách tin tức từ NewsAPI
 */
if(!function_exists('nh_fetch_newsapi')){
    function nh_fetch_newsapi($key, $cacheFile, $cacheTtl = 1800){
        $cached = nh_get_cached($cacheFile, $cacheTtl);
        if(!empty($cached)) return $cached;
        if(empty($key)) return [];
        $queries = [
            'fl studio',
            'guitar OR "bass guitar" OR amp OR pedal',
            'music OR album OR single OR concert',
            'producer OR artist OR "producer interview"'
        ];
        $all = [];
        foreach($queries as $q){
            $url = 'https://newsapi.org/v2/everything?' . http_build_query([
                'q' => $q,
                'pageSize' => 20,
                'sortBy' => 'publishedAt',
            ]);
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: $key"]);
            curl_setopt($ch, CURLOPT_TIMEOUT, 8);
            $res = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if(!$res || $code < 200 || $code >= 300) continue;
            $j = json_decode($res, true);
            if(empty($j['articles'])) continue;
            foreach($j['articles'] as $a){
                if(empty($a['url'])) continue;
                $all[$a['url']] = [
                    'title' => $a['title'] ?? '',
                    'link' => $a['url'],
                    'desc' => $a['description'] ?? $a['content'] ?? '',
                    'time' => isset($a['publishedAt']) ? strtotime($a['publishedAt']) : time(),
                    'thumb' => $a['urlToImage'] ?? null,
                    'source' => $a['source']['name'] ?? null
                ];
            }
            usleep(120000);
        }
        $items = array_values($all);
        usort($items, function($a,$b){ return ($b['time'] ?? 0) <=> ($a['time'] ?? 0); });
        $items = array_slice($items,0,40);
        nh_set_cached($cacheFile, $items);
        return $items;
    }
}

/**
 * Load tin tức thủ công từ file JSON
 * Dùng để thêm tin tức tuỳ chỉnh không từ RSS/API
 * @param string $file Đường dẫn file JSON chứa tin thủ công
 * @return array Danh sách tin đã chuẩn hóa
 */
if(!function_exists('nh_load_manual')){
    function nh_load_manual($file){
        if(!file_exists($file)) return [];
        $raw = @file_get_contents($file);
        $arr = json_decode($raw, true) ?: [];
        // normalize
        $out = [];
        foreach($arr as $a){
            $out[] = [
                'title' => $a['title'] ?? '',
                'link' => $a['link'] ?? '',
                'desc' => $a['content'] ?? '',
                'time' => $a['time'] ?? time(),
                'thumb' => $a['thumb'] ?? null,
                'source' => $a['source'] ?? ''
            ];
        }
        return $out;
    }
}

/**
 * Phân loại tin tức theo từ khóa
 * Tìm kiếm từ khóa trong title và description của tin
 * Nếu không khớp danh mục nào sẽ cho vào 'Khác' hoặc danh mục đầu tiên
 * @param array $items Danh sách tin tức
 * @param array $categoriesConfig Cấu hình danh mục: ['Tên'=>['keywords'=>[], 'items'=>[]]]
 * @return array Danh mục đã được phân tin
 */
if(!function_exists('nh_categorize')){
    function nh_categorize(array $items, array $categoriesConfig){
        // categoriesConfig: ['Name'=>['keywords'=>[], 'items'=>[]], ...]
        foreach($items as $it){
            $hay = mb_strtolower(($it['title'] ?? '') . ' ' . ($it['desc'] ?? ''));
            $assigned = false;
            foreach($categoriesConfig as $name => &$c){
                if(empty($c['keywords'])) continue;
                foreach($c['keywords'] as $kw){
                    if($kw === '') continue;
                    if(stripos($hay, $kw) !== false){ $c['items'][] = $it; $assigned = true; break 2; }
                }
            }
            if(!$assigned){
                // put in 'Khác' if exists, otherwise in first category
                if(isset($categoriesConfig['Khác'])) $categoriesConfig['Khác']['items'][] = $it;
                else reset($categoriesConfig); $firstKey = key($categoriesConfig); $categoriesConfig[$firstKey]['items'][] = $it;
            }
        }
        return $categoriesConfig;
    }
}

// End of file

/**
 * Lấy og:image từ URL với cache lâu dài (7 ngày)
 * Parse HTML để lấy thẻ meta og:image hoặc twitter:image
 * Tránh gọi nhiều request cho cùng một URL
 * @param string $url URL của tin cần lấy hình ảnh
 * @return string|null URL hình ảnh hoặc null nếu không tìm thấy
 */
if(!function_exists('nh_fetch_og_cached')){
    /**
     * Fetch og:image from a URL and cache results to avoid repeated requests.
     * Returns image URL or null.
     */
    function nh_fetch_og_cached($url){
        static $cacheFile = null;
        if($cacheFile === null) $cacheFile = __DIR__ . '/../storage/news_og_cache.json';
        $cache = nh_get_cached($cacheFile, 86400*7); // Cache 7 ngày
        // Tạo key bằng md5 của URL để tra cứu nhanh
        $key = md5($url);
        if(isset($cache[$key]) && !empty($cache[$key]['img'])) return $cache[$key]['img'];

        // fetch page (short timeout)
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 6);
        curl_setopt($ch, CURLOPT_USERAGENT, 'MusicStore-NewsBot/1.0 (+https://yourdomain.example)');
        $html = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $img = null;
        if($html && $code >= 200 && $code < 400){
            // Parse HTML để tìm thẻ meta og:image hoặc twitter:image
            if(preg_match("/<meta[^>]+property=['\"]og:image['\"][^>]+content=['\"]([^'\"]+)['\"]/i", $html, $m)){
                $img = html_entity_decode($m[1]);
            } elseif(preg_match("/<meta[^>]+name=['\"]twitter:image['\"][^>]+content=['\"]([^'\"]+)['\"]/i", $html, $m)){
                $img = html_entity_decode($m[1]);
            }
        }

        // Lưu kết quả vào cache để không phải fetch lại
        $cache[$key] = ['url'=>$url, 'img'=>$img, 'time'=>time()];
        @file_put_contents($cacheFile, json_encode($cache, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
        return $img;
    }
}
