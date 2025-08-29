<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add New Offer</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 50px; }
    form { max-width: 400px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 10px; background: #f9f9f9; }
    input, textarea, button { width: 100%; margin: 10px 0; padding: 10px; font-size: 16px; }
    button { background: #4CAF50; color: white; border: none; cursor: pointer; border-radius: 5px; }
    button:hover { background: #45a049; }
    .logout { text-align: right; margin-bottom: 20px; }
    .logout a { color: red; font-weight: bold; text-decoration: none; }
  </style>
</head>
<body>
  <div class="logout">
    <a href="logout.php">🚪 Logout</a>
  </div>
  <h2>Add New Offer 🎁</h2>
  <form action="saveOffer.php" method="POST">
    <label>Offer Title:</label>
    <input type="text" name="title" placeholder="e.g. 🎁 Free Dessert 🍨" required>

    <label>Description:</label>
    <textarea name="description" placeholder="e.g. Get a free dessert with your meal"></textarea>

    <button type="submit">Save Offer</button>
  </form>
</body>
</html>
