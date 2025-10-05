<?php
session_start();

// Predefined admin credentials
$admin_email = "ironguard225@gmail.com";
$admin_password = "admin123";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if ($email === $admin_email && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = $email;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid admin credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Security Hub</title>
    
    <link rel="stylesheet" href="admin_login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="left">
            <h1>Security Hub</h1>
            <p>Administrator Access Only</p>
        </div>
        
        <div class="curve">
            <svg viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0,0 C50,0 50,100 100,100 L100,0 Z" fill="#f4f4f4"/>
            </svg>
        </div>
        
        <div class="right">
            <div class="form-box">
                <h2>Admin Login</h2>
                
                <?php if (isset($error)): ?>
                    <div class="alert error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="admin_login.php">
                    <div class="form-group">
                        <input type="email" id="email" name="email" required 
                               placeholder="Admin Email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <input type="password" id="password" name="password" required 
                               placeholder="Password">
                    </div>
                    
                    <button type="submit" class="btn primary">
                        <i class="fas fa-sign-in-alt"></i> Login as Admin
                    </button>
                </form>
                
               
            </div>
        </div>
    </div>
</body>
</html>