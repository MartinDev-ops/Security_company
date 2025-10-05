<?php
require_once ".gitignore/config.php";
require_once "email_helper.php";

$test_booking = [
    'email' => 'test@example.com',
    'username' => 'Test User',
    'event_name' => 'Test Event',
    'guard_name' => 'Test Guard',
    'event_date' => date('Y-m-d'),
    'event_time' => '14:00:00',
    'duration_hours' => 4,
    'location' => 'Test Location',
    'total_amount' => 400.00
];

if (sendBookingConfirmationEmail($test_booking)) {
    echo "Test email sent successfully!";
} else {
    echo "Failed to send test email. Check error logs.";
}
?>