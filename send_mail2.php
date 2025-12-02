<?php
ob_start();
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Fetch form values correctly
  $name = htmlspecialchars($_POST['name']);
  $email = htmlspecialchars($_POST['email']);
  $subject = htmlspecialchars($_POST['subject']);
  $message = htmlspecialchars($_POST['message']);

  try {
    // Set up mail server
    $mail->isSMTP();
    $mail->Host = 'smtp.hostinger.com'; // Change to your mail host
    $mail->SMTPAuth = true;
    $mail->Username = 'contact@careerscopelabs.com'; // Sender's email
    $mail->Password = ';5AkqK[d:rY'; // SMTP password
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;
    $mail->CharSet = 'UTF-8';

    // Email settings
    $mail->setFrom('contact@careerscopelabs.com', 'Career Scope Labs'); // Sender
    $mail->addAddress('careerscopelabs@gmail.com'); // **Changed recipient email here**

    $mail->Subject = "Website - New Contact Form Enquiry: $subject";
    $mail->isHTML(true);
    $mail->Body = "<h2>Contact Form Submission Details</h2>
                       <p><strong>Name:</strong> $name</p>
                       <p><strong>Email:</strong> $email</p>
                       <p><strong>Message:</strong></p>
                       <p>$message</p>";

    $mail->AltBody = "New Contact Form Submission Details\n\n
                          Name: $name\n
                          Email: $email\n
                          Message: $message";

    // Send email
    if ($mail->send()) {
      $_SESSION['status2'] = "Your message has been sent successfully!";
      header("Location: contact.php"); // Redirects to contact.php
    } else {
      $_SESSION['status2'] = "Message could not be sent.";
      header("Location: contact.php");
    }
  } catch (Exception $e) {
    $_SESSION['status2'] = "Message could not be sent. Error: {$mail->ErrorInfo}";
    header("Location: contact.php");
  }

  ob_end_flush();
  exit();
}
