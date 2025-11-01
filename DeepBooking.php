<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $serviceType = $_POST['serviceType'];
    $service = $_POST['service'];
    $price = $_POST['price'] == 'Subject for Inspection' ? 'Subject for Inspection' : $_POST['price'];
    $vat = $_POST['vat'] == '-' ? 'Subject for Inspection' : $_POST['vat'];
    $total = $_POST['total'] == '-' ? 'Subject for Inspection' : $_POST['total'];

    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $address = $_POST['address'];
    $postalCode = $_POST['postalCode'];

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.hostinger.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'support@escleaningservices.ae';
        $mail->Password   = 'Alan_walker2';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('support@escleaningservices.ae', 'Deep Cleaning Service');
        $mail->addAddress($email, $fullName); // Customer email
        $mail->addAddress('support@escleaningservices.ae'); // Admin email

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Invoice for Deep Cleaning Service';

        // Email Body
        $mail->Body    = "
        <h2>Invoice for Deep Cleaning Service</h2>
        <table border='1' cellpadding='10' cellspacing='0'>
            <tr><th>Service Type</th><td>$serviceType</td></tr>
            <tr><th>Service</th><td>$service</td></tr>
            <tr><th>Price</th><td>$price AED</td></tr>
            <tr><th>VAT (5%)</th><td>$vat AED</td></tr>
            <tr><th>Total Price</th><td>$total AED</td></tr>
        </table>
        <h3>Customer Details</h3>
        <p><strong>Full Name:</strong> $fullName</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone Number:</strong> $phone</p>
        <p><strong>Address:</strong> $address</p>
        <p><strong>Postal Code:</strong> $postalCode</p>
        <p><strong>Date:</strong> $date</p>
        <p><strong>Time:</strong> $time</p>";

        $mail->send();
        header('Location: thank-you.php');
        exit;
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
