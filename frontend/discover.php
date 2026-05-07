<?php
require_once '../includes/bootstrap.php';
$bodyClass = 'discover-page';
require_once '../includes/header.php';
?>

<div class="discover-container">
    <!-- Hero Section -->
    <section class="discover-hero">
        <div class="hero-bg"></div>
        <div class="container">
            <div class="hero-content">
                <span class="hero-tag">Khám phá</span>
                <h1 class="hero-title">
                    Âm Thanh <span class="gradient">Hoàn Hảo</span><br>
                    Cho Mọi Đam Mê
                </h1>
                <p class="hero-desc">Trải nghiệm công nghệ âm thanh tiên tiến từ các thương hiệu hàng đầu thế giới</p>
            </div>
        </div>
    </section>

    <!-- Features Grid -->
    <section class="features-section">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-stars"></i>
                    </div>
                    <h3>Chất Lượng Cao</h3>
                    <p>Hi-Res Audio, âm thanh rõ ràng từng chi tiết</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h3>Bảo Hành Chính Hãng</h3>
                    <p>Cam kết 100% sản phẩm chính hãng, bảo hành tận tâm</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h3>Giao Hàng Nhanh</h3>
                    <p>Miễn phí vận chuyển toàn quốc cho đơn từ 500k</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h3>Hỗ Trợ 24/7</h3>
                    <p>Tư vấn nhiệt tình, chuyên nghiệp mọi lúc mọi nơi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Technology Section -->
    <section class="tech-section">
        <div class="container">
            <h2 class="section-title">Công Nghệ Đột Phá</h2>
            <div class="tech-cards">
                <div class="tech-card">
                    <div class="tech-visual">
                        <div class="pulse-circle"></div>
                        <i class="bi bi-soundwave"></i>
                    </div>
                    <h3>Hi-Res Audio</h3>
                    <p>Âm thanh siêu phân giải, vượt xa chất lượng CD thông thường</p>
                </div>
                
                <div class="tech-card">
                    <div class="tech-visual">
                        <div class="pulse-circle"></div>
                        <i class="bi bi-ear"></i>
                    </div>
                    <h3>Active ANC</h3>
                    <p>Chống ồn chủ động thế hệ mới, loại bỏ 99% tạp âm</p>
                </div>
                
                <div class="tech-card">
                    <div class="tech-visual">
                        <div class="pulse-circle"></div>
                        <i class="bi bi-wifi"></i>
                    </div>
                    <h3>Bluetooth 5.3</h3>
                    <p>Kết nối ổn định, độ trễ thấp, tiết kiệm pin tối ưu</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-box">
                <h2>Sẵn Sàng Trải Nghiệm?</h2>
                <p>Khám phá ngay bộ sưu tập sản phẩm đa dạng của chúng tôi</p>
                <div class="cta-buttons">
                    <a href="/frontend/products.php" class="btn-primary">
                        <i class="bi bi-bag-check"></i>
                        Mua Sắm Ngay
                    </a>
                    <a href="/frontend/contact.php" class="btn-secondary">
                        <i class="bi bi-chat-dots"></i>
                        Liên Hệ Tư Vấn
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.discover-page {
    background: #0f0f23;
    color: #fff;
}

.discover-container {
    min-height: 100vh;
}

/* Hero Section */
.discover-hero {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.hero-bg {
    position: absolute;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 30% 50%, rgba(138, 43, 226, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 70% 80%, rgba(0, 191, 255, 0.3) 0%, transparent 50%);
    animation: gradient-shift 15s ease infinite;
}

@keyframes gradient-shift {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

.hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
    padding: 2rem;
}

.hero-tag {
    display: inline-block;
    padding: 8px 24px;
    background: rgba(138, 43, 226, 0.2);
    border: 1px solid rgba(138, 43, 226, 0.5);
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 2rem;
}

.hero-title {
    font-size: clamp(2.5rem, 6vw, 5rem);
    font-weight: 900;
    line-height: 1.2;
    margin-bottom: 1.5rem;
}

.gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-desc {
    font-size: clamp(1rem, 2vw, 1.3rem);
    opacity: 0.8;
    line-height: 1.6;
}

/* Features Section */
.features-section {
    padding: 100px 0;
    background: linear-gradient(180deg, #0f0f23 0%, #1a1a3e 100%);
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.feature-card {
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 40px 30px;
    text-align: center;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.feature-card:hover {
    transform: translateY(-10px);
    border-color: rgba(138, 43, 226, 0.5);
    box-shadow: 0 20px 60px rgba(138, 43, 226, 0.2);
}

.feature-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px;
    font-size: 2rem;
    position: relative;
}

.feature-icon::before {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    background: inherit;
    border-radius: inherit;
    filter: blur(20px);
    opacity: 0.6;
    z-index: -1;
}

.feature-card h3 {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.feature-card p {
    color: rgba(255, 255, 255, 0.7);
    line-height: 1.6;
}

/* Technology Section */
.tech-section {
    padding: 100px 0;
    background: #0f0f23;
}

.section-title {
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 900;
    text-align: center;
    margin-bottom: 60px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.tech-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 40px;
}

.tech-card {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    padding: 50px 30px;
    text-align: center;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.tech-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(138, 43, 226, 0.1), transparent);
    transition: left 0.6s ease;
}

.tech-card:hover::before {
    left: 100%;
}

.tech-card:hover {
    border-color: rgba(138, 43, 226, 0.5);
    transform: scale(1.05);
}

.tech-visual {
    position: relative;
    width: 120px;
    height: 120px;
    margin: 0 auto 30px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.pulse-circle {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    animation: pulse-wave 2s ease-out infinite;
}

@keyframes pulse-wave {
    0% {
        transform: scale(0.8);
        opacity: 1;
    }
    100% {
        transform: scale(1.5);
        opacity: 0;
    }
}

.tech-visual i {
    position: relative;
    font-size: 3rem;
    z-index: 2;
}

.tech-card h3 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 15px;
}

.tech-card p {
    color: rgba(255, 255, 255, 0.7);
    line-height: 1.6;
}

/* CTA Section */
.cta-section {
    padding: 100px 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.cta-box {
    text-align: center;
    max-width: 700px;
    margin: 0 auto;
    padding: 2rem;
}

.cta-box h2 {
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 900;
    margin-bottom: 1rem;
}

.cta-box p {
    font-size: 1.2rem;
    opacity: 0.95;
    margin-bottom: 2.5rem;
}

.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-primary,
.btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 40px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1.1rem;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.btn-primary {
    background: white;
    color: #667eea;
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
    color: #667eea;
}

.btn-secondary {
    background: transparent;
    color: white;
    border-color: white;
}

.btn-secondary:hover {
    background: white;
    color: #667eea;
    transform: translateY(-3px);
}

/* Responsive */
@media (max-width: 768px) {
    .features-grid,
    .tech-cards {
        grid-template-columns: 1fr;
    }
    
    .cta-buttons {
        flex-direction: column;
    }
    
    .btn-primary,
    .btn-secondary {
        width: 100%;
        justify-content: center;
    }
}
</style>

<script>
// Parallax effect
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const hero = document.querySelector('.hero-bg');
    if (hero) {
        hero.style.transform = `translateY(${scrolled * 0.5}px)`;
    }
});

// Smooth scroll for internal links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
