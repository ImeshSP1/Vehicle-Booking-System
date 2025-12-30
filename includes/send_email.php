<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

function sendBookingEmail($to, $customerName, $bookingID) {
    $mail = new PHPMailer(true);

    try {
        // Server settings 
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your_email@gmail.com'; 
        $mail->Password   = 'your_app_password';    
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('no-reply@gorent.com', 'GoRent System');
        $mail->addAddress($to, $customerName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Booking Confirmation - ID #' . $bookingID;
        $mail->Body    = "<h3>Hello $customerName,</h3>
                          <p>Thank you for booking with GoRent.</p>
                          <p>Your Booking ID is <b>#$bookingID</b>.</p>
                          <p>Status: <b>Pending Approval</b></p>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false; // Email sending failed
    }
}
?>