<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

$mail = new PHPMailer(true);

try {
    // SMTP configuration
    $mail->isSMTP();
    $mail->Host = 'smtp.Hostinger.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'support@escleaningservices.ae';
    $mail->Password = 'Alan_walker2';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Email content
    $mail->setFrom('support@escleaningservices.ae', 'ES Cleaning SERVICES');
    $mail->addAddress($_POST['email'], $_POST['fullName']);
    $mail->addAddress('support@escleaningservices.ae');

    // Email subject
    $mail->Subject = 'Booking Confirmation - ES Cleaning SERVICES';

    // Capture form data
    $fullName = $_POST['fullName'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $cleaners = $_POST['cleaners'];
    $hours = $_POST['hours'];
    $frequency = $_POST['frequency'];
    $materials = $_POST['materials'] ? 'Yes' : 'No';
    $cleaningDate = $_POST['cleaningDate'];
    $cleaningTime = $_POST['cleaningTime'];
    $services = $_POST['services'];

    // Ensure final totals are correctly passed
    $finalTotal = $_POST['finalTotal'];  // Final price including VAT
    $totalPriceBeforeDiscount = $_POST['totalPriceBeforeDiscount'];  // Total price before applying discounts
    $discount = $_POST['discount'];  // Discount applied
    $vat = $_POST['vat'];  // VAT applied

    // Email body with proper formatting
    $emailBody = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background-color: #f2f2f2; color: #333; padding: 20px; }
            .container { background-color: #fff; padding: 20px; border-radius: 8px; max-width: 600px; margin: auto; }
            .header { background-color: #007bff; color: #fff; padding: 10px; text-align: center; border-radius: 8px 8px 0 0; }
            .footer { background-color: #007bff; color: #fff; padding: 10px; text-align: center; border-radius: 0 0 8px 8px; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            table, th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>Booking Confirmation</h2>
            </div>
            <p>Thank you for booking <h4>$fullName</h4><br>You Booked the <h4>$services</h4> Services From ES Cleaning SERVICES! Below are your booking details:</p>
            <table>
                <tr><th>Services</th><td>$services</td></tr>
                <tr><th>Full Name</th><td>$fullName</td></tr>
                <tr><th>Full Name</th><td>$fullName</td></tr>
                <tr><th>Email</th><td>{$_POST['email']}</td></tr>
                <tr><th>Phone</th><td>$phone</td></tr>
                <tr><th>Address</th><td>$address</td></tr>
                <tr><th>Number of Cleaners</th><td>$cleaners</td></tr>
                <tr><th>Hours</th><td>$hours</td></tr>
                <tr><th>Frequency</th><td>$frequency</td></tr>
                <tr><th>Materials Provided</th><td>$materials</td></tr>
                <tr><th>Preferred Date</th><td>$cleaningDate</td></tr>
                <tr><th>Preferred Time</th><td>$cleaningTime</td></tr>
            </table>
            <h3>Payment Summary</h3>
            <table>
                <tr><th>Total Price Before Discount</th><td>AED $totalPriceBeforeDiscount</td></tr>
                <tr><th>Discount Applied</th><td>AED $discount</td></tr>
                <tr><th>VAT (5%)</th><td>AED $vat</td></tr>
                <tr><th>Final Total</th><td>AED $finalTotal</td></tr>
            </table>
            <p>If you have any questions, feel free to contact us at support@escleaningservices.ae</p>
            <div class='footer'>
                <p>ES Cleaning SERVICES</p>
                <b>Contact: +971 50 9640024 | support@escleaningservices.ae</b>
            </div>
        </div>
    </body>
    </html>
    ";

    // Set email format to HTML
    $mail->isHTML(true);
    $mail->Body = $emailBody;

        if ($mail->send()) {
        header('Location: thank-you.php');
        exit;
    } else {
        echo 'Error sending email.';
    }

} catch (Exception $e) {
    echo 'Message could not be sent. Mailer Error: ', $mail->ErrorInfo;
}
?>
