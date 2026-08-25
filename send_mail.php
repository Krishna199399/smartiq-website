<?php
/**
 * SmartIQ Educational Services - Contact Form Mail Handler
 * Sends contact messages using Zoho Mail SMTP via PHPMailer
 */

header('Content-Type: application/json; charset=utf-8');

// Disable direct access
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

// Load configuration
require_once __DIR__ . '/inc/mail_config.php';

// Load PHPMailer classes
require_once __DIR__ . '/inc/phpmailer/Exception.php';
require_once __DIR__ . '/inc/phpmailer/PHPMailer.php';
require_once __DIR__ . '/inc/phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Honeypot spam protection
if (!empty($_POST['hp_check'])) {
    // Silent return for spambots
    echo json_encode(['status' => 'success', 'message' => 'Message received.']);
    exit;
}

// Sanitize and capture inputs
$firstName = isset($_POST['f_name']) ? htmlspecialchars(trim($_POST['f_name']), ENT_QUOTES, 'UTF-8') : '';
$lastName  = isset($_POST['l_name']) ? htmlspecialchars(trim($_POST['l_name']), ENT_QUOTES, 'UTF-8') : '';
$email     = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
$phone     = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone']), ENT_QUOTES, 'UTF-8') : '';
$message   = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message']), ENT_QUOTES, 'UTF-8') : '';

$fullName = trim($firstName . ' ' . $lastName);

// Validation
$errors = [];
if (empty($firstName)) {
    $errors[] = 'First name is required.';
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
}
if (empty($phone)) {
    $errors[] = 'Phone number is required.';
}
if (empty($message)) {
    $errors[] = 'Message content is required.';
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'status'  => 'error',
        'message' => implode(' ', $errors)
    ]);
    exit;
}

// Compose Email
$mail = new PHPMailer(true);

try {
    // Server Settings
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USERNAME;
    $mail->Password   = SMTP_PASSWORD;
    
    if (SMTP_SECURE === 'ssl') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    } else {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    }
    $mail->Port       = SMTP_PORT;
    $mail->CharSet    = 'UTF-8';

    // Recipients
    $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
    $mail->addAddress(MAIL_TO_EMAIL);
    
    if (!empty(MAIL_CC_EMAIL) && filter_var(MAIL_CC_EMAIL, FILTER_VALIDATE_EMAIL)) {
        $mail->addCC(MAIL_CC_EMAIL);
    }
    
    // Allows direct reply to the customer's email
    $mail->addReplyTo($email, $fullName);

    // Subject
    $mail->Subject = MAIL_SUBJECT_PREFIX . ' New Contact Inquiry from ' . $fullName;

    // Current Timestamp
    $currentTime = date('d M Y, h:i A') . ' (IST)';
    $clientIp = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';

    // HTML Body
    $htmlBody = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: "Segoe UI", Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #333; }
            .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
            .header { background: linear-gradient(135deg, #90488a, #5b2355); color: #ffffff; padding: 24px; text-align: center; }
            .header h2 { margin: 0; font-size: 22px; font-weight: 600; }
            .header p { margin: 6px 0 0 0; font-size: 14px; opacity: 0.9; }
            .content { padding: 24px; }
            .table-info { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
            .table-info td { padding: 10px 12px; border-bottom: 1px solid #edf2f7; font-size: 14px; }
            .table-info td.label { font-weight: 600; color: #555; width: 35%; background: #fbfbfd; }
            .table-info td.val { color: #222; }
            .message-box { background: #f8f9fa; border-left: 4px solid #90488a; padding: 16px; border-radius: 4px; font-size: 14px; line-height: 1.6; white-space: pre-line; }
            .footer { background: #f1f3f5; padding: 14px; text-align: center; font-size: 12px; color: #777; border-top: 1px solid #e9ecef; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h2>New Contact Inquiry</h2>
                <p>Received via SmartIQ Website Contact Form</p>
            </div>
            <div class="content">
                <table class="table-info">
                    <tr>
                        <td class="label">Customer Name</td>
                        <td class="val"><strong>' . $fullName . '</strong></td>
                    </tr>
                    <tr>
                        <td class="label">Email Address</td>
                        <td class="val"><a href="mailto:' . $email . '" style="color: #90488a;">' . $email . '</a></td>
                    </tr>
                    <tr>
                        <td class="label">Mobile Number</td>
                        <td class="val"><a href="tel:' . $phone . '" style="color: #90488a;">' . $phone . '</a></td>
                    </tr>
                    <tr>
                        <td class="label">Received On</td>
                        <td class="val">' . $currentTime . '</td>
                    </tr>
                    <tr>
                        <td class="label">Sender IP</td>
                        <td class="val">' . $clientIp . '</td>
                    </tr>
                </table>
                <h4 style="margin: 18px 0 8px 0; color: #444; font-size: 15px;">Customer Message:</h4>
                <div class="message-box">' . nl2br($message) . '</div>
            </div>
            <div class="footer">
                This is an automated notification from <a href="https://smartiqedutech.com" style="color:#90488a; text-decoration:none;">SmartIQ Educational Services</a>.
            </div>
        </div>
    </body>
    </html>';

    // Plain text alternative
    $textBody = "New Contact Inquiry - SmartIQ Website\n"
              . "----------------------------------------\n"
              . "Name: $fullName\n"
              . "Email: $email\n"
              . "Phone: $phone\n"
              . "Date: $currentTime\n\n"
              . "Message:\n$message\n"
              . "----------------------------------------";

    $mail->isHTML(true);
    $mail->Body    = $htmlBody;
    $mail->AltBody = $textBody;

    $mail->send();

    echo json_encode([
        'status'  => 'success',
        'message' => 'Thank you! Your message has been sent successfully. We will get in touch with you shortly.'
    ]);

} catch (Exception $e) {
    http_response_code(500);
    // Log internal error for debugging
    error_log("PHPMailer Error: " . $mail->ErrorInfo);
    
    echo json_encode([
        'status'  => 'error',
        'message' => 'Sorry, we were unable to send your message right now. Please try again or reach us directly at info@smartiqedutech.com.',
        'debug'   => (defined('WP_DEBUG') && WP_DEBUG) ? $mail->ErrorInfo : null
    ]);
}
