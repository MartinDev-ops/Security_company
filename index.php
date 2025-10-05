<?php
session_start();

$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';

unset($_SESSION['success']);
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Security Hub Login</title>
  <link rel="stylesheet" href="index.css">
  <style>
    .success-message {
      background-color: #efe;
      color: #363;
      border: 1px solid #cfc;
      padding: 12px;
      margin-bottom: 20px;
      border-radius: 8px;
      text-align: center;
      font-weight: 500;
    }
    
    .error-message {
      background-color: #fee;
      color: #633;
      border: 1px solid #fcc;
      padding: 12px;
      margin-bottom: 20px;
      border-radius: 8px;
      text-align: center;
      font-weight: 500;
    }
    
    .admin-login-link {
      margin-top: 15px;
      text-align: center;
      font-size: 0.9rem;
      color: #666;
    }
    
    .admin-login-link a {
      color: #a777e3;
      text-decoration: none;
      font-weight: 600;
    }
    
    .admin-login-link a:hover {
      color: #6e8efb;
    }
  </style>
</head>
<body>
  <div class="container">
    
    <div class="left">
     <h1>Welcome to IronGuard Security Hub</h1>
     <p>Your trusted gateway to reliable security solutions. Sign in to connect with professionals, and safeguard what matters most.</p>
     <p><small>Contact: ironguard225@gmail.com</small></p>
    </div>

    
    <div class="curve">
      <svg viewBox="0 0 100 100" preserveAspectRatio="none">
        <path d="M 0 0 C 25 50, 75 50, 100 100 L 100 0 Z" fill="#f4f4f4" />
      </svg>
    </div>

    
    <div class="right">
      <div class="form-box">
        <h2>Sign In</h2>
        
        <?php if ($success): ?>
          <div class="success-message">
            <?php echo htmlspecialchars($success); ?>
          </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
          <div class="error-message">
            <?php echo htmlspecialchars($error); ?>
          </div>
        <?php endif; ?>
        
        <form id="loginForm" method="POST" action="login.php">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="Enter Email(abe@gmail.com)" required />

          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Enter your Password" required />

          <button type="submit" id="login">Sign In</button>
        </form>
        <p class="signup-text">
          Don't have an account? <a href="signup.php">Sign up</a>
        </p>
        
        <div class="admin-login-link">
          <p>Admin access? <a href="admin_login.php">Login as administrator</a></p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>