<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'forget_password/vendor/autoload.php'; // Make sure to install PHPMailer via Composer

function sendMail($to, $subject, $body, $otp = '') {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Replace with your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'rutvikshira26@gmail.com'; // Replace with your email
        $mail->Password = 'gnag lteg shlq answ'; // Replace with your email password or app password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        
        // Recipients
        $mail->setFrom('rutvikshira26@gmail.com', 'hotel management');
        $mail->addAddress($to);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = '
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { color: #2c3e50; text-align: center; }
        .otp-box { 
            background: #f8f9fa; 
            border: 1px dashed #ddd; 
            padding: 15px; 
            text-align: center; 
            font-size: 24px; 
            font-weight: bold; 
            margin: 20px 0; 
            color: #e74c3c;
        }
        .footer { 
            margin-top: 30px; 
            font-size: 12px; 
            color: #7f8c8d; 
            text-align: center; 
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="header">Your One-Time Password (OTP)</h2>
        <p>Hello,</p>
        <p>Your OTP for verification is:</p>
        
        <div class="otp-box">'.$otp.'</div>
        
        <p>This OTP is valid for 5 minutes. Please do not share this code with anyone.</p>
        <p>If you didn\'t request this OTP, please ignore this email.</p>
        
        <div class="footer">
            <p>© '.date('Y').' Your Company Name. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
';

// For plain text version (for email clients that don't support HTML)
$mail->AltBody = "Your OTP is: $otp\n\nThis OTP is valid for 5 minutes. Please do not share this code.\n\nIf you didn't request this OTP, please ignore this message.";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        return "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>