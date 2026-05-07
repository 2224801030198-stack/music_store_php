<?php
require_once '../includes/bootstrap.php';

require_once '../includes/header.php';

$success = '';
$errors = [];

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if(!$name || !$email || !$message){
        $errors[] = "Vui lòng điền đầy đủ thông tin.";
    }

    if(empty($errors)){
    // Gửi email bằng PHPMailer
    require_once '../vendor/autoload.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = '2224801030198@student.tdmu.edu.vn'; // Thay bằng Gmail của bạn
            $mail->Password = 'ycvz onoz fjpp qrqa'; // Thay bằng mật khẩu ứng dụng Gmail
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
                $mail->CharSet = 'UTF-8'; // Thiết lập charset UTF-8 để hiển thị tiếng Việt

            //Recipients
            $mail->setFrom('2224801030198@student.tdmu.edu.vn', 'Music Store Contact Form');
            $mail->addAddress('2224801030198@student.tdmu.edu.vn', 'Admin Music Store');
            $mail->addReplyTo($email, $name); // Khi admin reply, email sẽ gửi về khách hàng

            //Content
            $mail->isHTML(true);
            $mail->Subject = "🎵 Liên hệ mới từ $name - Music Store";
            $mail->Body    = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 10px; overflow: hidden;'>
                <div style='background: linear-gradient(135deg, #0066cc, #004999); color: white; padding: 25px; text-align: center;'>
                    <h2 style='margin: 0; font-size: 24px;'>📧 Liên Hệ Mới Từ Website</h2>
                </div>
                <div style='padding: 30px; background: #f9f9f9;'>
                    <div style='background: white; padding: 20px; border-radius: 8px; margin-bottom: 15px;'>
                        <p style='margin: 0 0 10px 0; color: #666; font-size: 14px;'>👤 <strong>Họ tên:</strong></p>
                        <p style='margin: 0 0 20px 0; font-size: 16px; color: #333;'>" . htmlspecialchars($name) . "</p>
                        
                        <p style='margin: 0 0 10px 0; color: #666; font-size: 14px;'>📧 <strong>Email:</strong></p>
                        <p style='margin: 0 0 20px 0;'><a href='mailto:" . htmlspecialchars($email) . "' style='color: #0066cc; text-decoration: none; font-size: 16px;'>" . htmlspecialchars($email) . "</a></p>
                        
                        <p style='margin: 0 0 10px 0; color: #666; font-size: 14px;'>💬 <strong>Nội dung:</strong></p>
                        <div style='background: #f5f5f5; padding: 15px; border-radius: 5px; border-left: 4px solid #0066cc;'>
                            <p style='margin: 0; line-height: 1.6; color: #333;'>" . nl2br(htmlspecialchars($message)) . "</p>
                        </div>
                    </div>
                    
                    <div style='background: #e7f3ff; padding: 15px; border-radius: 8px; border-left: 4px solid #0066cc; margin-top: 20px;'>
                        <p style='margin: 0; font-size: 14px; color: #004999;'><strong>💡 Tip:</strong> Nhấn nút <strong>Reply</strong> để trả lời trực tiếp cho khách hàng qua email!</p>
                    </div>
                </div>
                <div style='background: #f0f0f0; padding: 15px; text-align: center; color: #666; font-size: 12px;'>
                    <p style='margin: 0;'>Email này được gửi tự động từ hệ thống Music Store</p>
                </div>
            </div>
            ";

            $mail->send();
            $success = "Cảm ơn $name, chúng tôi đã nhận được phản hồi của bạn!";
        } catch (Exception $e) {
            $errors[] = "Gửi email thất bại: {$mail->ErrorInfo}";
        }
    }
}
?>

<div class="contact-page">
    <div class="contact-hero">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">✉️ Liên hệ</div>
                <h1 class="hero-title">Liên Hệ Với Chúng Tôi</h1>
                <p class="hero-subtitle">Gửi câu hỏi hoặc góp ý — chúng tôi sẽ liên hệ lại trong thời gian sớm nhất</p>
            </div>
        </div>
    </div>

    <div class="container contact-content">
        <div class="contact-wrapper">
            <!-- Contact Info -->
            <div class="contact-info">
                <h2 class="info-title">Thông tin liên hệ</h2>
                <p class="info-desc">Bạn có thể liên hệ với chúng tôi qua các kênh sau:</p>
                
                <div class="info-items">
                    <div class="info-item">
                        <div class="info-icon">📍</div>
                        <div class="info-content">
                            <h3>Địa chỉ</h3>
                            <p>123 Đường Âm Nhạc, Quận 1, TP.HCM</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">📞</div>
                        <div class="info-content">
                            <h3>Điện thoại</h3>
                            <p>0374825905</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">📧</div>
                        <div class="info-content">
                            <h3>Email</h3>
                            <p>2224801030198@student.tdmu.edu.vn</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">🕐</div>
                        <div class="info-content">
                            <h3>Giờ làm việc</h3>
                            <p>T2 - T7: 8:00 - 20:00<br>Chủ nhật: 9:00 - 18:00</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-section">
                <?php if(!empty($errors)): ?>
                    <div class="alert-error">
                        <strong>⚠️ Lỗi:</strong>
                        <ul>
                        <?php foreach($errors as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if($success): ?>
                    <div class="alert-success">
                        <strong>✓ Thành công!</strong>
                        <?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>

                <form action="contact.php" method="post" class="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Họ và tên</label>
                            <input type="text" id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Nội dung</label>
                        <textarea id="message" name="message" rows="6" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn">
                        <span>📨</span> Gửi liên hệ
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
