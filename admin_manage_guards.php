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

$message = "";
$message_type = "";

// Handle form submission for adding a new guard
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_guard'])) {
    try {
        $full_name = trim($_POST['full_name']);
        $experience_years = intval($_POST['experience_years']);
        $hourly_rate = floatval($_POST['hourly_rate']);
        $specialty = trim($_POST['specialty']);
        $bio = trim($_POST['bio']);
        
        // Insert the new guard into the database
        $query = "INSERT INTO guards (full_name, specialty, experience_years, hourly_rate, bio, is_verified, availability) 
                  VALUES (:full_name, :specialty, :experience_years, :hourly_rate, :bio, 1, 'available')";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':specialty', $specialty);
        $stmt->bindParam(':experience_years', $experience_years);
        $stmt->bindParam(':hourly_rate', $hourly_rate);
        $stmt->bindParam(':bio', $bio);
        
        if ($stmt->execute()) {
            $guard_id = $db->lastInsertId();
            
            // Handle specialty mapping if specialties are selected
            if (isset($_POST['specialties']) && is_array($_POST['specialties'])) {
                foreach ($_POST['specialties'] as $specialty_id) {
                    $specialty_query = "INSERT INTO guard_specialty_map (guard_id, specialty_id) VALUES (:guard_id, :specialty_id)";
                    $specialty_stmt = $db->prepare($specialty_query);
                    $specialty_stmt->bindParam(':guard_id', $guard_id);
                    $specialty_stmt->bindParam(':specialty_id', $specialty_id);
                    $specialty_stmt->execute();
                }
            }
            
            $message = "Security guard added successfully!";
            $message_type = "success";
        } else {
            $message = "Error adding security guard. Please try again.";
            $message_type = "error";
        }
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
        $message_type = "error";
    }
}


if (isset($_GET['delete_guard'])) {
    $guard_id = intval($_GET['delete_guard']);
    
    try {
        
        $delete_map_query = "DELETE FROM guard_specialty_map WHERE guard_id = :guard_id";
        $map_stmt = $db->prepare($delete_map_query);
        $map_stmt->bindParam(':guard_id', $guard_id);
        $map_stmt->execute();
        
        
        $delete_query = "DELETE FROM guards WHERE id = :guard_id";
        $delete_stmt = $db->prepare($delete_query);
        $delete_stmt->bindParam(':guard_id', $guard_id);
        
        if ($delete_stmt->execute()) {
            $message = "Security guard deleted successfully!";
            $message_type = "success";
        } else {
            $message = "Error deleting security guard.";
            $message_type = "error";
        }
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
        $message_type = "error";
    }
}


$guards = [];
try {
    $query = "SELECT g.*, GROUP_CONCAT(gs.name) as specialty_names 
              FROM guards g 
              LEFT JOIN guard_specialty_map gsm ON g.id = gsm.guard_id 
              LEFT JOIN guard_specialties gs ON gsm.specialty_id = gs.id 
              GROUP BY g.id 
              ORDER BY g.created_at DESC";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    $guards = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $message = "Error fetching guards: " . $e->getMessage();
    $message_type = "error";
}


$specialties = [];
try {
    $query = "SELECT * FROM guard_specialties ORDER BY name";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $specialties = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
   
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Guards - Admin</title>
    <link rel="stylesheet" href="admin_manage_guards.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="admin-container">
        <aside class="admin-sidebar">
            <div class="admin-profile">
                <i class="fas fa-user-shield"></i>
                <h3>Admin Panel</h3>
                <p><?php echo $_SESSION['admin_email'] ?? 'IronGuard225@gmail.com'; ?></p>
            </div>
            
            <nav class="admin-menu">
                <a href="admin_dashboard.php">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="admin_manage_guards.php" class="active">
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
                <h1>Manage Security Guards</h1>
                <p>Add and manage security personnel</p>
            </div>

            <?php if (!empty($message)): ?>
                <div class="alert <?php echo $message_type; ?>">
                    <i class="fas <?php echo $message_type == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i> 
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <div class="admin-section">
                <h2>Add New Guard</h2>
                <form method="POST" action="admin_manage_guards.php" class="admin-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="experience_years">Experience (Years) *</label>
                            <input type="number" id="experience_years" name="experience_years" min="0" max="50" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="hourly_rate">Hourly Rate (R) *</label>
                            <input type="number" id="hourly_rate" name="hourly_rate" step="0.01" min="0" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="specialty">Primary Specialty *</label>
                            <select id="specialty" name="specialty" required>
                                <option value="">Select specialty</option>
                                <option value="Event Security">Event Security</option>
                                <option value="Corporate Security">Corporate Security</option>
                                <option value="Personal Protection">Personal Protection</option>
                                <option value="Residential Security">Residential Security</option>
                                <option value="Retail Security">Retail Security</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Additional Specialties</label>
                        <div class="checkbox-group">
                            <?php foreach ($specialties as $specialty): ?>
                                <label class="checkbox-label">
                                    <input type="checkbox" name="specialties[]" value="<?php echo $specialty['id']; ?>">
                                    <?php echo htmlspecialchars($specialty['name']); ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="bio">Bio/Description</label>
                        <textarea id="bio" name="bio" rows="4" placeholder="Brief description of the guard's experience and qualifications..."></textarea>
                    </div>

                    <button type="submit" name="add_guard" class="btn primary">
                        <i class="fas fa-user-plus"></i> Add Security Guard
                    </button>
                </form>
            </div>

            <div class="admin-section">
                <h2>Existing Guards (<?php echo count($guards); ?>)</h2>
                <div class="guards-grid">
                    <?php if (empty($guards)): ?>
                        <div class="no-data">
                            <i class="fas fa-users"></i>
                            <p>No security guards found.</p>
                            <p>Add your first guard using the form above.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($guards as $guard): ?>
                            <div class="guard-card">
                                <div class="guard-header">
                                    <h3><?php echo htmlspecialchars($guard['full_name']); ?></h3>
                                    <?php if ($guard['is_verified']): ?>
                                        <span class="verified-badge">Verified</span>
                                    <?php endif; ?>
                                </div>
                                <div class="guard-details">
                                    <p><strong>Specialty:</strong> <?php echo htmlspecialchars($guard['specialty']); ?></p>
                                    <p><strong>Experience:</strong> <?php echo $guard['experience_years']; ?> years</p>
                                    <p><strong>Rate:</strong> R<?php echo number_format($guard['hourly_rate'], 2); ?>/hour</p>
                                    <p><strong>Skills:</strong> <?php echo htmlspecialchars($guard['specialty_names'] ?? 'N/A'); ?></p>
                                    <p><strong>Status:</strong> 
                                        <span class="status-badge <?php echo $guard['availability']; ?>">
                                            <?php echo ucfirst($guard['availability']); ?>
                                        </span>
                                    </p>
                                    <?php if (!empty($guard['bio'])): ?>
                                        <p><strong>Bio:</strong> <?php echo htmlspecialchars(substr($guard['bio'], 0, 100)) . (strlen($guard['bio']) > 100 ? '...' : ''); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="guard-actions">
                                    <button class="btn small"  onclick="return confirm('Are you sure you want to edit <?php echo htmlspecialchars($guard['full_name']); ?>?')">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <a href="admin_manage_guards.php?delete_guard=<?php echo $guard['id']; ?>" 
                                       class="btn small danger" 
                                       onclick="return confirm('Are you sure you want to delete <?php echo htmlspecialchars($guard['full_name']); ?>? This action cannot be undone.')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    
</body>
</html>