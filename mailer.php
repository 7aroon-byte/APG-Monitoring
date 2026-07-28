<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/PHPMailer/src/Exception.php';
require __DIR__ . '/vendor/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/vendor/PHPMailer/src/SMTP.php';

function sendOTP($email, $otp)
{
    $mail = new PHPMailer(true);

    try {
        // 🔍 ENABLE DEBUG (TEMPORARY)
        $mail->SMTPDebug = 0; 
        $mail->Debugoutput = 'html';

        // SMTP CONFIG
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'aaronronnie11@gmail.com';   // MUST MATCH FROM
        $mail->Password   = 'cvbr vpok ajvm ptgp';        // APP PASSWORD
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // HEADERS
        $mail->setFrom('aaronronnie11@gmail.com', 'APG Monitoring System');
        $mail->addAddress($email);

        // CONTENT
        $mail->isHTML(true);
        $mail->Subject = 'APG Monitoring System – OTP Verification';
        $mail->Body    = "
            <h2>Your OTP: <b>$otp</b></h2>
            <p>This OTP is valid for <b>5 minutes</b>.</p>
        ";

        return $mail->send();
    } catch (Exception $e) {
        echo "<pre>Mailer Error: {$mail->ErrorInfo}</pre>";
        return false;
    }
}
