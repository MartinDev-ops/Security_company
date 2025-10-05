<?php
// Manual PHPMailer inclusion
require_once __DIR__ . '/vendor/phpmailer/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/vendor/phpmailer/phpmailer/src/SMTP.php';
require_once __DIR__ . '/vendor/phpmailer/phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;


function sendAccountCreationEmail($userData) {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        
        // Recipients
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($userData['email'], $userData['username']);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Welcome to Iron Guard Security Hub - Account Created Successfully';
        
        $message = "
        <html>
        <head>
            <title>Account Created Successfully</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #1f2937; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9fafb; }
                .welcome-box { background: white; padding: 20px; border-radius: 8px; border-left: 4px solid #3b82f6; margin: 15px 0; }
                .footer { text-align: center; padding: 20px; font-size: 0.9em; color: #6b7280; }
                .feature { margin: 10px 0; padding: 10px; background: #f0f9ff; border-radius: 5px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Welcome to IronGuard Security Hub!</h1>
                </div>
                <div class='content'>
                    <p>Dear " . htmlspecialchars($userData['username']) . ",</p>
                    
                    <div class='welcome-box'>
                        <h3>Your Account Has Been Created Successfully!</h3>
                        <p>We're excited to have you as part of our security community. Your account details:</p>
                        
                        <table style='width: 100%; border-collapse: collapse; margin: 15px 0;'>
                            <tr><td style='padding: 8px; border-bottom: 1px solid #ddd;'><strong>Username:</strong></td><td style='padding: 8px; border-bottom: 1px solid #ddd;'>" . htmlspecialchars($userData['username']) . "</td></tr>
                            <tr><td style='padding: 8px; border-bottom: 1px solid #ddd;'><strong>Email:</strong></td><td style='padding: 8px; border-bottom: 1px solid #ddd;'>" . htmlspecialchars($userData['email']) . "</td></tr>
                            <tr><td style='padding: 8px;'><strong>Phone:</strong></td><td style='padding: 8px;'>" . htmlspecialchars($userData['phone']) . "</td></tr>
                        </table>
                    </div>
                    
                    <h4>What You Can Do Now:</h4>
                    <div class='feature'>
                        <strong>Book Security Services</strong>
                        <p>Schedule professional security guards for your events, businesses, or personal needs.</p>
                    </div>
                    <div class='feature'>
                        <strong>Manage Bookings</strong>
                        <p>View and manage all your security bookings in one place.</p>
                    </div>
                    <div class='feature'>
                        <strong>Easy Access</strong>
                        <p>Login anytime to book new services or check existing bookings.</p>
                    </div>
                    
                    <p style='margin-top: 20px;'><strong>Ready to get started?</strong> <a href='".(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http")."://".$_SERVER['HTTP_HOST']."/index.php' style='color: #3b82f6;'>Login to your account</a> and book your first security service!</p>
                </div>
                <div class='footer'>
                    <p>Thank you for choosing IronGuard Security Hub!</p>
                    <p>If you have any questions, feel free to contact our support team.</p>
                    <p><em>This is an automated email. Please do not reply.</em></p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $mail->Body = $message;
        
        // Plain text alternative
        $mail->AltBody = "Welcome to IronGuard Security Hub!\n\n" .
            "Dear " . $userData['username'] . ",\n\n" .
            "Your account has been created successfully!\n\n" .
            "Account Details:\n" .
            "Username: " . $userData['username'] . "\n" .
            "Email: " . $userData['email'] . "\n" .
            "Phone: " . $userData['phone'] . "\n\n" .
            "You can now login to book security services, manage your bookings, and more.\n\n" .
            "Login here: " . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . "/index.php\n\n" .
            "Thank you for choosing IronGuard Security Hub!\n\n" .
            "This is an automated email. Please do not reply.";
        
        $mail->send();
        error_log("Account creation email sent successfully to: " . $userData['email']);
        return true;
    } catch (Exception $e) {
        error_log("Account creation email could not be sent. Mailer Error: {$mail->ErrorInfo}");
        // Fallback to basic mail() function if PHPMailer fails
        return sendBasicAccountEmail($userData);
    }
}

function sendBasicAccountEmail($userData) {
    $to = $userData['email'];
    $subject = "Welcome to Iron Guard Security Hub - Account Created Successfully";
    
    $message = "
    <html>
    <head>
        <title>Account Created Successfully</title>
    </head>
    <body>
        <h2>Welcome to IronGuard Security Hub!</h2>
        <p>Dear " . htmlspecialchars($userData['username']) . ",</p>
        <p>Your account has been created successfully!</p>
        
        <h3>Account Details:</h3>
        <table border='1' cellpadding='10'>
            <tr><td><strong>Username:</strong></td><td>" . htmlspecialchars($userData['username']) . "</td></tr>
            <tr><td><strong>Email:</strong></td><td>" . htmlspecialchars($userData['email']) . "</td></tr>
            <tr><td><strong>Phone:</strong></td><td>" . htmlspecialchars($userData['phone']) . "</td></tr>
        </table>
        
        <p>You can now login to book security services, manage your bookings, and more.</p>
        <p><a href='".(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http")."://".$_SERVER['HTTP_HOST']."/index.php'>Click here to login</a></p>
        
        <p>Thank you for choosing IronGuard Security Hub!</p>
        <p><em>This is an automated email. Please do not reply.</em></p>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: IronGuard Security Hub <" . SMTP_FROM_EMAIL . ">" . "\r\n";
    
    if (mail($to, $subject, $message, $headers)) {
        error_log("Basic account email sent successfully to: " . $to);
        return true;
    } else {
        error_log("Basic account email failed to send to: " . $to);
        return false;
    }
}
function sendBookingConfirmationEmail($booking) {
    $mail = new PHPMailer(true);
    
    try {
        
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        
       
        
        
        // Recipients
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($booking['email'], $booking['username']);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Booking Confirmed - Iron Guard Security Hub';
        
        $message = "
        <html>
        <head>
            <title>Booking Confirmation</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #1f2937; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9fafb; }
                table { width: 100%; border-collapse: collapse; margin: 15px 0; }
                th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
                th { background-color: #e5e7eb; }
                .footer { text-align: center; padding: 20px; font-size: 0.9em; color: #6b7280; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Booking Confirmed!</h1>
                </div>
                <div class='content'>
                    <p>Dear " . htmlspecialchars($booking['username']) . ",</p>
                    <p>Your security booking has been confirmed. Here are your booking details:</p>
                    
                    <table>
                        <tr><th>Event:</th><td>" . htmlspecialchars($booking['event_name']) . "</td></tr>
                        <tr><th>Guard:</th><td>" . htmlspecialchars($booking['guard_name'] ?? 'To be assigned') . "</td></tr>
                        <tr><th>Date:</th><td>" . date('F j, Y', strtotime($booking['event_date'])) . "</td></tr>
                        <tr><th>Time:</th><td>" . date('g:i A', strtotime($booking['event_time'])) . "</td></tr>
                        <tr><th>Duration:</th><td>" . $booking['duration_hours'] . " hours</td></tr>
                        <tr><th>Location:</th><td>" . htmlspecialchars($booking['location']) . "</td></tr>
                        <tr><th>Total Amount:</th><td>R" . $booking['total_amount'] . "</td></tr>
                    </table>
                    
                    <p>If you have any questions, please contact our support team.</p>
                </div>
                <div class='footer'>
                    <p>Thank you for choosing IronGuard Security Hub!</p>
                    <p><em>This is an automated email. Please do not reply.</em></p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $mail->Body = $message;
        
        // Plain text alternative
        $mail->AltBody = "Booking Confirmed!\n\nDear " . $booking['username'] . ",\n\n" .
            "Your security booking has been confirmed.\n\n" .
            "Event: " . $booking['event_name'] . "\n" .
            "Guard: " . ($booking['guard_name'] ?? 'To be assigned') . "\n" .
            "Date: " . date('F j, Y', strtotime($booking['event_date'])) . "\n" .
            "Time: " . date('g:i A', strtotime($booking['event_time'])) . "\n" .
            "Duration: " . $booking['duration_hours'] . " hours\n" .
            "Location: " . $booking['location'] . "\n" .
            "Total Amount: R" . $booking['total_amount'] . "\n\n" .
            "Thank you for choosing IronGuard Security Hub!";
        
        $mail->send();
        error_log("Booking confirmation email sent successfully to: " . $booking['email']);
        return true;
    } catch (Exception $e) {
        error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
        // Fallback to basic mail() function if PHPMailer fails
        return sendBasicEmail($booking);
    }
}

function sendContactFormEmail($userData, $subject, $message, $category) {
    $mail = new PHPMailer(true);
    
    try {
        
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        
        // Recipients
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress(SMTP_FROM_EMAIL, 'IronGuard Support'); 
        $mail->addReplyTo($userData['email'], $userData['username']);
        
        
        $mail->isHTML(true);
        $mail->Subject = 'Contact Form: ' . $subject;
        
        $htmlMessage = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #1f2937; color: white; padding: 15px; }
                .content { padding: 20px; background: #f9fafb; }
                .field { margin-bottom: 10px; }
                .label { font-weight: bold; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>New Contact Form Submission</h2>
                </div>
                <div class='content'>
                    <div class='field'><span class='label'>Category:</span> " . htmlspecialchars($category) . "</div>
                    <div class='field'><span class='label'>From:</span> " . htmlspecialchars($userData['username']) . " (" . htmlspecialchars($userData['email']) . ")</div>
                    <div class='field'><span class='label'>Subject:</span> " . htmlspecialchars($subject) . "</div>
                    <div class='field'><span class='label'>Message:</span></div>
                    <div style='background: white; padding: 15px; border-left: 4px solid #3b82f6; margin: 10px 0;'>
                        " . nl2br(htmlspecialchars($message)) . "
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $mail->Body = $htmlMessage;
        $mail->AltBody = "New Contact Form Submission\n\n" .
            "Category: " . $category . "\n" .
            "From: " . $userData['username'] . " (" . $userData['email'] . ")\n" .
            "Subject: " . $subject . "\n\n" .
            "Message:\n" . $message;
        
        $mail->send();
        error_log("Contact form email sent successfully from: " . $userData['email']);
        return true;
    } catch (Exception $e) {
        error_log("Contact form email could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return sendBasicContactEmail($userData, $subject, $message, $category);
    }
}

// Fallback function using basic mail() function
function sendBasicEmail($booking) {
    $to = $booking['email'];
    $subject = "Booking Confirmed - Iron Guard Security Hub";
    
    $message = "
    <html>
    <head>
        <title>Booking Confirmation</title>
    </head>
    <body>
        <h2>Booking Confirmed!</h2>
        <p>Dear " . htmlspecialchars($booking['username']) . ",</p>
        <p>Your security booking has been confirmed. Here are your booking details:</p>
        
        <table border='1' cellpadding='10'>
            <tr><td><strong>Event:</strong></td><td>" . htmlspecialchars($booking['event_name']) . "</td></tr>
            <tr><td><strong>Guard:</strong></td><td>" . htmlspecialchars($booking['guard_name'] ?? 'To be assigned') . "</td></tr>
            <tr><td><strong>Date:</strong></td><td>" . date('F j, Y', strtotime($booking['event_date'])) . "</td></tr>
            <tr><td><strong>Time:</strong></td><td>" . date('g:i A', strtotime($booking['event_time'])) . "</td></tr>
            <tr><td><strong>Duration:</strong></td><td>" . $booking['duration_hours'] . " hours</td></tr>
            <tr><td><strong>Location:</strong></td><td>" . htmlspecialchars($booking['location']) . "</td></tr>
            <tr><td><strong>Total Amount:</strong></td><td>R" . $booking['total_amount'] . "</td></tr>
        </table>
        
        <p>Thank you for choosing IronGuard Security Hub!</p>
        <p><em>This is an automated email. Please do not reply.</em></p>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: IronGuard Security Hub <" . SMTP_FROM_EMAIL . ">" . "\r\n";
    
    if (mail($to, $subject, $message, $headers)) {
        error_log("Basic email sent successfully to: " . $to);
        return true;
    } else {
        error_log("Basic email failed to send to: " . $to);
        return false;
    }
}

function sendBasicContactEmail($userData, $subject, $message, $category) {
    $to = SMTP_FROM_EMAIL;
    $subject = "Contact Form: " . $subject;
    
    $email_message = "
    New Contact Form Submission
    
    Category: " . $category . "
    From: " . $userData['username'] . " (" . $userData['email'] . ")
    Subject: " . $subject . "
    
    Message:
    " . $message . "
    ";
    
    $headers = "From: " . $userData['email'] . "\r\n" .
               "Reply-To: " . $userData['email'] . "\r\n";
    
    if (mail($to, $subject, $email_message, $headers)) {
        error_log("Basic contact email sent successfully");
        return true;
    } else {
        error_log("Basic contact email failed to send");
        return false;
    }
}
?>