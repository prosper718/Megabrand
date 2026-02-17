<?php 
session_start();

// Secret URL protection
$secret_key = "megabrand_secret_2025"; // 🔐 Change this to anything unique

if (!isset($_GET['access']) || $_GET['access'] !== $secret_key) {
    // Show 404 page to unauthorized visitors
    header("HTTP/1.0 404 Not Found");
    echo "<h1>404 Not Found</h1>";
    echo "<p>The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }
    .login-card {
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 350px;
      text-align: center;
    }
    .login-card h2 {
      margin-bottom: 20px;
      font-size: 24px;
      color: #333;
    }
    .error {
      color: #c00;
      background: #fee;
      padding: 8px;
      border-radius: 6px;
      margin-bottom: 15px;
      font-size: 14px;
    }
    .login-card label {
      display: block;
      text-align: left;
      margin-bottom: 10px;
      font-weight: bold;
      color: #555;
    }
    .login-card input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      margin-bottom: 20px;
      box-sizing: border-box;
    }
    .login-card button {
      width: 100%;
      padding: 12px;
      background: #007bff;
      border: none;
      color: white;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    .login-card button:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h2>Admin Login</h2>
    <?php if (isset($_GET['error'])): ?>
      <div class="error"><?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>
    <form method="post" action="admin_process_login.php">
      <label for="email">Email</label>
      <input type="email" name="email" id="email" required>

      <label for="password">Password</label>
      <input type="password" name="password" id="password" required>

      <button type="submit">Log In</button>
    </form>
  </div>
</body>
</html>




<!-- http://localhost/MEGABRAND/admin/admin_login.php?access=megabrand_secret_2025 -->
