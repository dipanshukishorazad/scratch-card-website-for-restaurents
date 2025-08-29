<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 50px;
      text-align: center;
      background: #f9f9f9;
    }
    h2 { color: #2c3e50; }
    a {
      display: inline-block;
      margin: 15px;
      padding: 12px 20px;
      background: #3498db;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }
    a:hover {
      background: #2980b9;
    }
    .logout {
      background: #e74c3c;
    }
    .logout:hover {
      background: #c0392b;
    }
  </style>
</head>
<body>
  <h2>⚙️ Admin Dashboard</h2>
  <a href="addOffer.html">➕ Add Offer</a>
  <a href="viewClaims.php">📋 View Claimed Offers</a>
  <a href="logout.php" class="logout">🚪 Logout</a>
</body>
</html>
