<?php
// Khởi tạo kết nối database và session
require_once '../includes/bootstrap.php';
require_once '../includes/header.php';

// Lấy tất cả danh mục từ database
$categories = getAllCategories();
?>

<div class="categories-hero">
    <div class="container">
        <h1 class="categories-title">
            <span class="icon-music">🎵</span>
            Danh Mục Sản Phẩm
            <span class="icon-music">🎵</span>
        </h1>
        <p class="categories-subtitle">Khám phá thế giới âm nhạc với đa dạng sản phẩm chất lượng cao</p>
    </div>
</div>

<div class="container mb-5">
    <div class="category-grid">
        <?php 
        // Map tên danh mục với icon tương ứng
        $iconMap = [
            'đĩa' => '📀',
            'đĩa nhạc' => '📀',
            'loa' => '🔊',
            'âm thanh' => '🔊',
            'micro' => '🎤',
            'thu âm' => '🎙️',
            'mix' => '🎛️',
            'dj' => '🎧',
            'nhạc cụ' => '🎸',
            'guitar' => '🎸',
            'trống' => '🥁',
            'phụ kiện' => '🔌',
            'tai nghe' => '🎧',
            'phần mềm' => '💿',
            'plugin' => '💿',
            'nhạc' => '🎶'
        ];

        // Hàm tự động tìm icon phù hợp dựa trên tên danh mục
        function findIconFor($name, $map) {
            $low = mb_strtolower($name, 'UTF-8');
            foreach ($map as $k => $v) {
                if (mb_stripos($low, $k, 0, 'UTF-8') !== false) return $v;
            }
            return '🎵'; // Icon mặc định nếu không tìm thấy
        }

        // Duyệt qua từng danh mục
        foreach ($categories as $cat): 
                // Chỉ hiển thị danh mục cha (parent_id = null)
                if ($cat['parent_id'] != null) continue;
                
                // Lọc ra các danh mục con của danh mục này
                $subs = array_filter($categories, fn($c) => $c['parent_id'] == $cat['id']);
                
                // Ưu tiên dùng icon từ database, không có thì tự động tìm
                if (!empty($cat['icon'])) {
                    $icon = $cat['icon'];
                } else {
                    $icon = findIconFor($cat['name'], $iconMap);
                }
                
                // Đếm số sản phẩm trong danh mục (có thể thêm query nếu cần)
                $productCount = 0;
        ?>
            <div class="category-card" data-category-id="<?= $cat['id'] ?>">
                <div class="category-card-inner">
                    <div class="icon-wrapper">
                        <div class="icon"><?= $icon ?></div>
                    </div>
                    <h3 class="category-name">
                        <a href="products.php?category=<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></a>
                    </h3>
                    
                    <?php if ($subs): ?>
                        <!-- Hiển thị danh sách danh mục con nếu có -->
                        <div class="subcategories-wrapper">
                            <ul class="subcategories">
                                <?php foreach ($subs as $sub): ?>
                                    <li>
                                        <a href="products.php?category=<?= $sub['id'] ?>">
                                            <span class="sub-icon">▶</span>
                                            <?= htmlspecialchars($sub['name']) ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php else: ?>
                        <!-- Hiển thị nếu không có danh mục con -->
                        <p class="no-subcategories">Khám phá ngay →</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
