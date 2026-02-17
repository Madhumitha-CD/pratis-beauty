<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['phone']) && !empty($_POST['qualification']) && !empty($_POST['role']) && isset($_FILES['resume'])) {
    
    $name = htmlspecialchars(strip_tags($_POST['name']));
    $email = htmlspecialchars(strip_tags($_POST['email']));
    $phone = htmlspecialchars(strip_tags($_POST['phone']));
    $qualification = htmlspecialchars(strip_tags($_POST['qualification']));
    $role = htmlspecialchars(strip_tags($_POST['role']));
    $message = !empty($_POST['message']) ? htmlspecialchars(strip_tags($_POST['message'])) : 'No message provided';
    
    $resume = $_FILES['resume'];
    $resumePath = 'uploads/' . basename($resume['name']);
    move_uploaded_file($resume['tmp_name'], $resumePath);
    
    $mail = new PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host = 'newdedi.clouddreams.in';
        $mail->SMTPAuth = true;
        $mail->Username = 'tester@clouddreams.in';
        $mail->Password = 'OUHbP$W2$';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('tester@clouddreams.in', 'Pratis');
        $mail->addAddress('pratis.blb@gmail.com', 'Recipient Name');
        
        $mail->addAttachment($resumePath);
        
        $mail->isHTML(true);
        $mail->Subject = 'New Job Application Received';
        $mail->Body = "
        <html>
        <body>
            <h2>New Job Application</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone Number:</strong> $phone</p>
            <p><strong>Qualification:</strong> $qualification</p>
            <p><strong>Role Applied For:</strong> $role</p>
            <p><strong>Message:</strong> $message</p>
        </body>
        </html>";
        
        $mail->send();
        
        echo json_encode(["status" => "success", "message" => "Application submitted successfully!"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "failed", "message" => "Application could not be sent. Mailer Error: {$mail->ErrorInfo}"]);
    }
} else {
    echo json_encode(["status" => "failed", "message" => "All fields are required."]);
}
