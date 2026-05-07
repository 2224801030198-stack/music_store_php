<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Store</title>
    <!-- Load Bootstrap, custom styles và footer styles -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css?v=2">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/icons/bootstrap-icons.css">
    <script src="<?= BASE_URL ?>assets/js/bootstrap.bundle.min.js" defer></script>
</head>
<body class="d-flex flex-column min-vh-100">
    <header>
        <!-- Your header content -->
    </header>

    <main class="flex-fill">
        <!-- Your main content -->
    </main>

    <!-- Footer chính: hiển thị thông tin liên hệ, chính sách, mạng xã hội -->
    <footer class="pt-5 pb-3 mt-5" style="background:var(--primary);">
        <div class="container">
            <div class="row mb-4 text-light">
                <!-- Cột 1: Thông tin Music Store và mạng xã hội (Facebook, Instagram, YouTube) -->
                <div class="col-md-3 mb-3 mb-md-0">
                    <h5 class="fw-bold mb-2" style="color:#fff">🎵 Music Store</h5>
                    <p class="mb-2 small" style="color: rgba(255,255,255,0.9); line-height:1.6;">Nơi chia sẻ âm nhạc, cảm xúc và đam mê.<br>Kết nối mọi người qua từng giai điệu.</p>
                    <div class="d-flex gap-2 mt-2">
                        <a href="#" class="footer-social" aria-label="Facebook">
                            <img class="footer-img" src="<?= BASE_URL ?>assets/images/facebook.png" alt="Facebook">
                        </a>
                        <a href="#" class="footer-social" aria-label="Instagram">
                            <img class="footer-img" src="<?= BASE_URL ?>assets/images/instagram.png" alt="Instagram">
                        </a>
                        <a href="#" class="footer-social" aria-label="YouTube">
                            <img class="footer-img" src="<?= BASE_URL ?>assets/images/youtube.png" alt="YouTube">
                        </a>
                    </div>
                </div>
                <!-- Cột 2: Thông tin liên hệ (địa chỉ, số điện thoại, email) -->
                <div class="col-md-3 mb-3 mb-md-0">
                    <h6 class="fw-bold mb-2" style="color:#fff">Liên hệ</h6>
                    <ul class="list-unstyled small" style="color: rgba(255,255,255,0.9); line-height:1.6;">
                        <li><i class="bi bi-geo-alt" style="margin-right:6px;"></i> 123 Đường Âm Nhạc, Quận 1, TP.HCM</li>
                        <li><i class="bi bi-telephone" style="margin-right:6px;"></i>0374625905</li>
                        <li><i class="bi bi-envelope" style="margin-right:6px;"></i> 2224801030198@student.tdmu.edu.vn</li>
                    </ul>
                </div>
                <!-- Cột 3: Các trang chính sách (bảo hành, điều khoản, quyền riêng tư) -->
                <div class="col-md-3 mb-3 mb-md-0">
                    <h6 class="fw-bold mb-2" style="color:#fff">Chính sách</h6>
                    <ul class="list-unstyled small" style="color: rgba(255,255,255,0.9); line-height:1.6;">
                        <li><a href="/frontend/warranty.php" class="text-decoration-none" style="color:rgba(255,255,255,0.9);">Bảo hành</a></li>
                        <li><a href="/frontend/contact.php" class="text-decoration-none" style="color:rgba(255,255,255,0.9);">Điều khoản</a></li>
                        <li><a href="/frontend/privacy.php" class="text-decoration-none" style="color:rgba(255,255,255,0.9);">Chính sách riêng tư</a></li>
                    </ul>
                </div>
                <!-- Cột 4: Mạng xã hội với các link text -->
                <div class="col-md-3">
                    <h6 class="fw-bold mb-2" style="color:#fff">Mạng xã hội</h6>
                    <p class="small" style="color: rgba(255,255,255,0.9);">Theo dõi chúng tôi để cập nhật sản phẩm mới và khuyến mãi.</p>
                    <div class="d-flex gap-3 mt-2 align-items-center">
                        <a href="#" class="footer-text-link">Facebook</a>
                        <a href="#" class="footer-text-link">Instagram</a>
                        <a href="#" class="footer-text-link">YouTube</a>
                    </div>
                </div>
            </div>
            <div class="text-center small" style="color:#90E0EF;">
                &copy; WEB Music Store. | Thiết kế bởi 
                <a href="#" class="text-decoration-none" style="color:#90E0EF; font-weight:600;">LÊ MINH TRÍ</a>
            </div>
        </div>
    </footer>
    
    <!-- Floating Contact Menu -->
    <div class="floating-contact-wrapper">
        <button class="fc-main-btn" id="fcMainBtn" aria-label="Liên hệ">
            <i class="bi bi-headset"></i>
        </button>
        
        <div class="fc-menu" id="fcMenu">
            <!-- Chat với Admin -->
            <button class="fc-menu-item fc-chat" id="openChatBtn" data-tooltip="Chat với Admin">
                <i class="bi bi-chat-dots-fill"></i>
            </button>
            
            <!-- Zalo -->
            <a class="fc-menu-item fc-zalo" href="https://zalo.me/0374625905" target="_blank" data-tooltip="Zalo">
                <svg width="20" height="20" viewBox="0 0 48 48" fill="currentColor">
                    <path d="M24 4C12.95 4 4 12.95 4 24c0 8.03 4.73 14.95 11.56 18.14L13.5 48l7.47-3.37C21.61 44.87 22.79 45 24 45c11.05 0 20-8.95 20-20S35.05 4 24 4zm7.5 28.5h-15v-3h15v3zm0-6h-15v-3h15v3zm0-6h-15v-3h15v3z"/>
                </svg>
            </a>
            
            <!-- Gmail -->
            <?php $mail = '2224801030198@student.tdmu.edu.vn'; $subject = rawurlencode('Liên hệ từ Music Store'); $body = rawurlencode("Xin chào,%0A%0ATôi muốn liên hệ về..."); ?>
            <a class="fc-menu-item fc-mail" href="https://mail.google.com/mail/?view=cm&fs=1&to=<?= $mail ?>&su=<?= $subject ?>&body=<?= $body ?>" target="_blank" data-tooltip="Gmail">
                <i class="bi bi-envelope-fill"></i>
            </a>
            
            <!-- Phone -->
            <a class="fc-menu-item fc-phone" href="tel:0374625905" data-tooltip="Điện thoại">
                <i class="bi bi-telephone-fill"></i>
            </a>
            
            <!-- Messenger -->
            <a class="fc-menu-item fc-messenger" href="https://m.me/2224801030198" target="_blank" data-tooltip="Messenger">
                <i class="bi bi-messenger"></i>
            </a>
        </div>
    </div>

    <script>
        // Floating contact menu toggle
        const fcMainBtn = document.getElementById('fcMainBtn');
        const fcMenu = document.getElementById('fcMenu');
        const openChatBtn = document.getElementById('openChatBtn');
        
        if (fcMainBtn && fcMenu) {
            fcMainBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                fcMenu.classList.toggle('show');
                fcMainBtn.classList.toggle('active');
            });
            
            // Đóng menu khi click bên ngoài
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.floating-contact-wrapper')) {
                    fcMenu.classList.remove('show');
                    fcMainBtn.classList.remove('active');
                }
            });
        }
        
        // Xử lý nút Chat với Admin
        if (openChatBtn) {
            openChatBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                // Đóng menu liên hệ
                fcMenu.classList.remove('show');
                fcMainBtn.classList.remove('active');
                
                // Mở chat widget (gọi hàm từ compare_chat.js)
                if (typeof window.toggleChat === 'function') {
                    window.toggleChat();
                } else {
                    // Nếu chat widget chưa load, tạo event để compare_chat.js xử lý
                    document.dispatchEvent(new CustomEvent('openChatWidget'));
                }
            });
        }
    </script>
</body>
</html>