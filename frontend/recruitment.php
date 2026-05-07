<?php
require_once '../includes/bootstrap.php';
require_once '../includes/header.php';
?>

<div class="recruitment-page">
    <!-- Hero Section -->
    <div class="recruitment-hero">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">🎵 Tuyển Dụng</div>
                <h1 class="hero-title">Gia Nhập Đội Ngũ Music Store</h1>
                <p class="hero-subtitle">Nơi đam mê âm nhạc được lan tỏa, tài năng được phát triển và ước mơ trở thành hiện thực</p>
            </div>
        </div>
    </div>

    <div class="container recruitment-content">
        <!-- Giới thiệu -->
        <div class="intro-section">
            <div class="intro-icon">🎯</div>
            <h2 class="section-heading">Về Music Store</h2>
            <p class="intro-description">
                Music Store luôn tìm kiếm những tài năng đam mê âm nhạc, sáng tạo và nhiệt huyết để gia nhập đội ngũ của chúng tôi. 
                Chúng tôi cam kết tạo môi trường làm việc chuyên nghiệp, năng động và cơ hội phát triển bản thân cho mọi nhân viên.
            </p>
        </div>

        <!-- Vị trí tuyển dụng -->
        <div class="jobs-section">
            <h2 class="section-heading">
                <span class="heading-icon">💼</span>
                Vị Trí Đang Tuyển Dụng
            </h2>
            <div class="jobs-grid">
                <div class="job-card">
                    <div class="job-icon">👔</div>
                    <h3 class="job-title">Nhân viên bán hàng</h3>
                    <p class="job-desc">Tư vấn khách hàng, chăm sóc đơn hàng và phát triển doanh số trực tiếp & online.</p>
                    <div class="job-tag">Full-time</div>
                </div>
                <div class="job-card">
                    <div class="job-icon">📱</div>
                    <h3 class="job-title">Marketing & Content</h3>
                    <p class="job-desc">Xây dựng nội dung, quản lý mạng xã hội, triển khai chiến dịch quảng cáo sáng tạo.</p>
                    <div class="job-tag">Full-time</div>
                </div>
                <div class="job-card">
                    <div class="job-icon">🔧</div>
                    <h3 class="job-title">Kỹ thuật viên nhạc cụ</h3>
                    <p class="job-desc">Bảo trì, sửa chữa nhạc cụ, thiết bị phòng thu và hướng dẫn khách hàng chuyên sâu.</p>
                    <div class="job-tag">Full-time</div>
                </div>
                <div class="job-card">
                    <div class="job-icon">💬</div>
                    <h3 class="job-title">Chăm sóc khách hàng</h3>
                    <p class="job-desc">Giải đáp thắc mắc, hỗ trợ đặt hàng và xử lý khiếu nại một cách chuyên nghiệp.</p>
                    <div class="job-tag">Full-time</div>
                </div>
                <div class="job-card">
                    <div class="job-icon">🎓</div>
                    <h3 class="job-title">Thực tập sinh</h3>
                    <p class="job-desc">Hỗ trợ các phòng ban, học hỏi kinh nghiệm thực tế trong lĩnh vực âm nhạc và bán lẻ.</p>
                    <div class="job-tag internship">Part-time</div>
                </div>
            </div>
        </div>

        <!-- Grid 2 cột: Yêu cầu & Quyền lợi -->
        <div class="requirements-benefits-grid">
            <div class="requirements-card">
                <div class="card-header-icon">📋</div>
                <h2 class="card-heading">Yêu Cầu Chung</h2>
                <ul class="check-list">
                    <li>Đam mê âm nhạc và yêu thích môi trường bán lẻ</li>
                    <li>Kỹ năng giao tiếp tốt, trách nhiệm và chủ động trong công việc</li>
                    <li>Sử dụng máy tính cơ bản và thành thạo các phần mềm văn phòng</li>
                    <li>Tinh thần học hỏi, sáng tạo và làm việc nhóm hiệu quả</li>
                </ul>
            </div>

            <div class="benefits-card">
                <div class="card-header-icon">🎁</div>
                <h2 class="card-heading">Quyền Lợi & Phúc Lợi</h2>
                <ul class="check-list benefits">
                    <li>Mức lương cạnh tranh, thưởng theo hiệu quả công việc</li>
                    <li>Bảo hiểm theo quy định nhà nước, nghỉ lễ, phép năm đầy đủ</li>
                    <li>Môi trường làm việc chuyên nghiệp, thân thiện và nhiều cơ hội thăng tiến</li>
                    <li>Được đào tạo về sản phẩm, kỹ năng bán hàng và quản lý nội dung số</li>
                </ul>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="apply-section">
            <div class="apply-card">
                <div class="apply-icon">✉️</div>
                <h2 class="apply-title">Sẵn Sàng Khởi Đầu Hành Trình?</h2>
                <p class="apply-text">Gửi CV kèm thư xin việc của bạn đến chúng tôi ngay hôm nay!</p>
                <a href="mailto:tleminh37@gmail.com" class="apply-btn">
                    <span>📧</span> tleminh37@gmail.com
                </a>
                <p class="apply-note">
                    Chúng tôi sẽ liên hệ với những ứng viên phù hợp để phỏng vấn trong thời gian sớm nhất.<br>
                    Hãy gia nhập <strong>Music Store</strong> và cùng chúng tôi mang âm nhạc đến gần hơn với mọi người! 🎶
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
