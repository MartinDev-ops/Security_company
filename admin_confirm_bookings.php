<?php
session_start();
require_once ".gitignore/config.php";
require_once "email_helper.php";

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header("Location: admin_login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

$success = '';
$error = '';

// Handle booking confirmation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_booking'])) {
    $booking_id = $_POST['booking_id'];
    
    try {
        // Update booking status
        $query = "UPDATE bookings SET status = 'confirmed', confirmed_at = NOW() WHERE id = :booking_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":booking_id", $booking_id);
        
        if ($stmt->execute()) {
            // Get booking details for email
            $query = "SELECT b.*, u.email, u.username, g.full_name as guard_name 
                      FROM bookings b 
                      JOIN users u ON b.user_id = u.id 
                      LEFT JOIN guards g ON b.guard_id = g.id 
                      WHERE b.id = :booking_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":booking_id", $booking_id);
            $stmt->execute();
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);
            
           
            $email_sent = sendBookingConfirmationEmail($booking);

            if ($email_sent) {
                $success = "Booking confirmed and email notification successfully sent!";
            } else {
                $success = "Booking confirmed but email notification failed to be sent.";
            }
        }
    } catch (PDOException $e) {
        $error = "Error confirming booking: " . $e->getMessage();
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cancel_booking'])) {
    $booking_id = $_POST['booking_id'];
    $cancellation_reason = $_POST['cancellation_reason'];
    
    try {
        $query = "UPDATE bookings SET status = 'cancelled' WHERE id = :booking_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":booking_id", $booking_id);
        
        if ($stmt->execute()) {
            $success = "Booking cancelled successfully!";
        }
    } catch (PDOException $e) {
        $error = "Error cancelling booking: " . $e->getMessage();
    }
}


$query = "SELECT b.*, u.username, u.email, g.full_name as guard_name 
          FROM bookings b 
          JOIN users u ON b.user_id = u.id 
          LEFT JOIN guards g ON b.guard_id = g.id 
          WHERE b.status = 'pending' 
          ORDER BY b.event_date ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$pending_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get recent confirmed bookings
$query = "SELECT b.*, u.username, g.full_name as guard_name 
          FROM bookings b 
          JOIN users u ON b.user_id = u.id 
          LEFT JOIN guards g ON b.guard_id = g.id 
          WHERE b.status = 'confirmed' 
          ORDER BY b.confirmed_at DESC 
          LIMIT 10";
$stmt = $db->prepare($query);
$stmt->execute();
$confirmed_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Bookings - Admin</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="admin-container">
        
        <aside class="admin-sidebar">
            <div class="admin-profile">
                <i class="fas fa-user-shield"></i>
                <h3>Admin Panel</h3>
                <p><?php echo $_SESSION['admin_email']; ?></p>
            </div>
            
            <nav class="admin-menu">
                <a href="admin_dashboard.php">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="admin_manage_guards.php">
                    <i class="fas fa-users"></i> Manage Guards
                </a>
                <a href="admin_confirm_bookings.php" class="active">
                    <i class="fas fa-calendar-check"></i> Confirm Bookings
                </a>
            </nav>
            
            <a href="logout.php" class="admin-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </aside>

        
        <main class="admin-main-content">
            <div class="admin-header">
                <h1>Confirm Bookings</h1>
                <p>Manage and confirm customer bookings</p>
            </div>

            <?php if ($success): ?>
                <div class="alert success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            
            <div class="admin-section">
                <h2>Pending Bookings (<?php echo count($pending_bookings); ?>)</h2>
                
                <?php if (empty($pending_bookings)): ?>
                    <div class="no-data">
                        <i class="fas fa-calendar-check"></i>
                        <p>No pending bookings</p>
                    </div>
                <?php else: ?>
                    <div class="bookings-list">
                        <?php foreach ($pending_bookings as $booking): ?>
                            <div class="booking-card pending">
                                <div class="booking-header">
                                    <h3><?php echo htmlspecialchars($booking['event_name']); ?></h3>
                                    <span class="status-badge pending">Pending</span>
                                </div>
                                
                                <div class="booking-details">
                                    <p><strong>Customer:</strong> <?php echo htmlspecialchars($booking['username']); ?> (<?php echo htmlspecialchars($booking['email']); ?>)</p>
                                    <p><strong>Guard:</strong> <?php echo htmlspecialchars($booking['guard_name'] ?? 'Not assigned'); ?></p>
                                    <p><strong>Date:</strong> <?php echo date('M j, Y', strtotime($booking['event_date'])); ?></p>
                                    <p><strong>Time:</strong> <?php echo date('g:i A', strtotime($booking['event_time'])); ?></p>
                                    <p><strong>Duration:</strong> <?php echo $booking['duration_hours']; ?> hours</p>
                                    <p><strong>Amount:</strong> R<?php echo $booking['total_amount']; ?></p>
                                    <p><strong>Location:</strong> <?php echo htmlspecialchars($booking['location']); ?></p>
                                    
                                    <?php if (!empty($booking['special_requirements'])): ?>
                                        <p><strong>Special Requirements:</strong> <?php echo htmlspecialchars($booking['special_requirements']); ?></p>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="booking-actions">
                                    <form method="POST" action="admin_confirm_bookings.php" style="display: inline;">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <button type="submit" name="confirm_booking" class="btn success">
                                            <i class="fas fa-check"></i> Confirm Booking
                                        </button>
                                    </form>
                                    
                                    <button type="button" class="btn danger" onclick="showCancelForm(<?php echo $booking['id']; ?>)">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                    
                                    
                                    <form method="POST" action="admin_confirm_bookings.php" class="cancel-form" id="cancelForm<?php echo $booking['id']; ?>" style="display: none; margin-top: 10px;">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <div class="form-group">
                                            <label for="reason<?php echo $booking['id']; ?>">Cancellation Reason:</label>
                                            <textarea id="reason<?php echo $booking['id']; ?>" name="cancellation_reason" rows="2" placeholder="Reason for cancellation..." required></textarea>
                                        </div>
                                        <button type="submit" name="cancel_booking" class="btn danger">
                                            <i class="fas fa-times"></i> Confirm Cancellation
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

           
            <div class="admin-section">
                <h2>Recently Confirmed Bookings</h2>
                
                <?php if (empty($confirmed_bookings)): ?>
                    <div class="no-data">
                        <i class="fas fa-calendar"></i>
                        <p>No confirmed bookings yet</p>
                    </div>
                <?php else: ?>
                    <div class="bookings-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Booking ID</th>
                                    <th>Customer</th>
                                    <th>Event</th>
                                    <th>Date</th>
                                    <th>Confirmed On</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($confirmed_bookings as $booking): ?>
                                    <tr>
                                        <td>#<?php echo $booking['id']; ?></td>
                                        <td><?php echo htmlspecialchars($booking['username']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['event_name']); ?></td>
                                        <td><?php echo date('M j, Y', strtotime($booking['event_date'])); ?></td>
                                        <td><?php echo date('M j, Y g:i A', strtotime($booking['confirmed_at'])); ?></td>
                                        <td>R<?php echo $booking['total_amount']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        function showCancelForm(bookingId) {
            const form = document.getElementById('cancelForm' + bookingId);
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    </script>
</body>
</html>