<?php
session_start();
require_once ".gitignore/config.php";

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header("Location: admin_login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();


$stats = [];


$query = "SELECT COUNT(*) as total_guards FROM guards";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['total_guards'] = $stmt->fetchColumn();


$query = "SELECT COUNT(*) as total_bookings FROM bookings";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['total_bookings'] = $stmt->fetchColumn();


$query = "SELECT COUNT(*) as pending_bookings FROM bookings WHERE status = 'pending'";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['pending_bookings'] = $stmt->fetchColumn();


$query = "SELECT COUNT(*) as total_users FROM users";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['total_users'] = $stmt->fetchColumn();


$query = "SELECT b.*, u.username, g.full_name as guard_name 
          FROM bookings b 
          LEFT JOIN users u ON b.user_id = u.id 
          LEFT JOIN guards g ON b.guard_id = g.id 
          ORDER BY b.created_at DESC 
          LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$recent_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Security Hub</title>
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
                <a href="admin_dashboard.php" class="active">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="admin_manage_guards.php">
                    <i class="fas fa-users"></i> Manage Guards
                </a>
                <a href="admin_confirm_bookings.php">
                    <i class="fas fa-calendar-check"></i> Confirm Bookings
                </a>
            </nav>
            
            <a href="logout.php" class="admin-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </aside>

        
        <main class="admin-main-content">
            <div class="admin-header">
                <h1>Admin Dashboard</h1>
                <p>Welcome to IronGuard Security Hub Administration Panel</p>
            </div>

            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_guards']; ?></h3>
                        <p>Total Guards</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_bookings']; ?></h3>
                        <p>Total Bookings</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['pending_bookings']; ?></h3>
                        <p>Pending Bookings</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_users']; ?></h3>
                        <p>Total Users</p>
                    </div>
                </div>
            </div>

            
            <div class="admin-section">
                <h2>Recent Bookings</h2>
                <div class="bookings-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Customer</th>
                                <th>Guard</th>
                                <th>Event</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recent_bookings)): ?>
                                <tr>
                                    <td colspan="6" class="text-center">No bookings found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recent_bookings as $booking): ?>
                                    <tr>
                                        <td>#<?php echo $booking['id']; ?></td>
                                        <td><?php echo htmlspecialchars($booking['username']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['guard_name'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($booking['event_name']); ?></td>
                                        <td><?php echo date('M j, Y', strtotime($booking['event_date'])); ?></td>
                                        <td>
                                            <span class="status-badge <?php echo $booking['status']; ?>">
                                                <?php echo ucfirst($booking['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            
            <div class="admin-section">
                <h2>Quick Actions</h2>
                <div class="quick-actions">
                    <a href="admin_manage_guards.php" class="action-btn">
                        <i class="fas fa-user-plus"></i>
                        <span>Add New Guard</span>
                    </a>
                    <a href="admin_confirm_bookings.php" class="action-btn">
                        <i class="fas fa-check-circle"></i>
                        <span>Confirm Bookings</span>
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>