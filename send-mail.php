<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = strip_tags(trim($_POST["name"]));
    $email   = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $phone   = strip_tags(trim($_POST["phone"]));
    $subject = strip_tags(trim($_POST["subject"]));
    $address = strip_tags(trim($_POST["address"])); // ✅ Capture address
    $message = trim($_POST["message"]);

    // Validate fields
    if ( empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($phone) || empty($subject) || empty($message) || empty($address)) {
        $_SESSION['mail_status'] = "❌ Please fill all fields correctly.";
        header("Location: contact.php");
        exit;
    }

    // Email to Admin
    $admin_content = "New contact form submission:\n\n";
    $admin_content .= "Name: $name\n";
    $admin_content .= "Email: $email\n";
    $admin_content .= "Phone: $phone\n";
    $admin_content .= "Address: $address\n"; // ✅ Include address
    $admin_content .= "Course: $subject\n\n";
    $admin_content .= "Message:\n$message\n";

    // Email to Client
    $client_content = "Dear $name,\n\n";
    $client_content .= "Thank you for contacting Gian Institute.\n\n";
    $client_content .= "We have received your enquiry with the following details:\n";
    $client_content .= "Course: $subject\n";
    $client_content .= "Address: $address\n\n"; // ✅ Include address
    $client_content .= "We will get back to you shortly.\n\nBest regards,\nGian Institute";

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'institutegian@gmail.com'; // Your email
        $mail->Password   = 'gwsi jtea kxjz xdow';     // Your app-specific password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Send to Admin
        $mail->setFrom('institutegian@gmail.com', 'Gian Institute Contact Form');
        $mail->addAddress('institutegian@gmail.com', 'Gian Admin');
        $mail->Subject = "New contact form submission: $subject";
        $mail->Body    = $admin_content;
        $mail->isHTML(false);
        $mail->send();

        // Send to Client
        $mail->clearAddresses();
        $mail->setFrom('institutegian@gmail.com', 'Gian Institute');
        $mail->addAddress($email, $name);
        $mail->Subject = "Thank you for contacting Gian Institute";
        $mail->Body    = $client_content;
        $mail->isHTML(false);
        $mail->send();

        $_SESSION['mail_status'] = "✅ Your message has been sent successfully!";
    } catch (Exception $e) {
        $_SESSION['mail_status'] = "❌ Mail error: {$mail->ErrorInfo}";
    }

    header("Location: contact.php");
    exit;
} else {
    $_SESSION['mail_status'] = "❌ Invalid request.";
    header("Location: contact.php");
    exit;
}
