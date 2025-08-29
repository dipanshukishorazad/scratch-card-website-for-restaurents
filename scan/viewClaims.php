<?php
session_start();

// ✅ Protect this page with login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.html");
    exit;
}

$host = "localhost";
$user = "u995482075_scan";  
$pass = "Radheylal@321";    
$db   = "u995482075_scan";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// ✅ Fetch claimed offers
$sql = "SELECT c.id, c.customer_name, c.phone, o.title AS offer, c.created_at
        FROM claims c
        JOIN offers o ON c.offer_id = o.id
        WHERE c.is_claimed = 1
        ORDER BY c.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Claimed Offers - Admin Panel</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 40px;
      background: #f9f9f9;
    }
    h2 {
      color: #2c3e50;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background: white;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    table th, table td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: center;
    }
    table th {
      background: #2c3e50;
      color: white;
    }
    table tr:nth-child(even) {
      background: #f2f2f2;
    }
    .logout {
      display: inline-block;
      margin-bottom: 20px;
      padding: 8px 15px;
      background: #e74c3c;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }
    .logout:hover {
      background: #c0392b;
    }
  </style>
</head>
<body>

  <h2>📋 Claimed Offers</h2>
  <a class="logout" href="logout.php">Logout</a>

  <table>
    <tr>
      <th>ID</th>
      <th>Customer Name</th>
      <th>Phone</th>
      <th>Offer</th>
      <th>Claimed At</th>
    </tr>
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['id']); ?></td>
          <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
          <td><?php echo htmlspecialchars($row['phone']); ?></td>
          <td><?php echo htmlspecialchars($row['offer']); ?></td>
          <td><?php echo htmlspecialchars($row['created_at']); ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="5">No claimed offers yet.</td></tr>
    <?php endif; ?>
  </table>

</body>
</html>
<?php $conn->close(); ?>
