<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Protect page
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

/**
 * Try to detect a human-readable offer title column from the `offers` table.
 * We’ll accept any of: title, offer, name, offer_text. If none, we’ll fall back to offer_id.
 */
$offerTitleCol = null;
$colCheckSql = "
    SELECT COLUMN_NAME 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = ? 
      AND TABLE_NAME = 'offers' 
      AND COLUMN_NAME IN ('title','offer','name','offer_text')
    LIMIT 1";
$chk = $conn->prepare($colCheckSql);
$chk->bind_param("s", $db);
$chk->execute();
$colRes = $chk->get_result();
if ($colRes && $colRes->num_rows > 0) {
    $offerTitleCol = $colRes->fetch_assoc()['COLUMN_NAME'];
}
$chk->close();

// Build the main query
if ($offerTitleCol) {
    // We found a usable column in offers → show its value
    $sql = "
        SELECT 
            c.id,
            c.customer_name,
            c.phone,
            c.device_id,
            c.claimed_at,
            c.offer_id,
            o.`$offerTitleCol` AS offer_title
        FROM claims c
        LEFT JOIN offers o ON c.offer_id = o.id
        WHERE c.is_claimed = 1
        ORDER BY c.claimed_at DESC, c.id DESC
    ";
} else {
    // No readable column in offers → just show offer_id
    $sql = "
        SELECT 
            c.id,
            c.customer_name,
            c.phone,
            c.device_id,
            c.claimed_at,
            c.offer_id
        FROM claims c
        WHERE c.is_claimed = 1
        ORDER BY c.claimed_at DESC, c.id DESC
    ";
}

$result = $conn->query($sql);

// If there’s an SQL error, show it (useful while debugging 500s)
if ($result === false) {
    die("<pre>SQL error: " . htmlspecialchars($conn->error) . "</pre>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Claimed Offers - Admin Panel</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; background: #f9f9f9; }
    h2 { color: #2c3e50; }
    table {
      width: 100%; border-collapse: collapse; margin-top: 20px; background: white;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
    th { background: #2c3e50; color: white; }
    tr:nth-child(even) { background: #f2f2f2; }
    .logout {
      display: inline-block; margin-bottom: 20px; padding: 8px 15px; background: #e74c3c;
      color: white; text-decoration: none; border-radius: 5px;
    }
    .logout:hover { background: #c0392b; }
    .dash {
      display: inline-block; margin-bottom: 20px; margin-left: 10px; padding: 8px 15px; background: #3498db;
      color: white; text-decoration: none; border-radius: 5px;
    }
    .dash:hover { background: #2980b9; }
  </style>
</head>
<body>

  <h2>📋 Claimed Offers</h2>
  <a class="logout" href="logout.php">Logout</a>
  <a class="dash" href="dashboard.php">Dashboard</a>

  <table>
    <tr>
      <th>ID</th>
      <th>Customer Name</th>
      <th>Phone</th>
      <th>Device ID</th>
      <?php if ($offerTitleCol): ?>
        <th>Offer</th>
      <?php else: ?>
        <th>Offer ID</th>
      <?php endif; ?>
      <th>Claimed At</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['id']) ?></td>
          <td><?= htmlspecialchars($row['customer_name']) ?></td>
          <td><?= htmlspecialchars($row['phone']) ?></td>
          <td><?= htmlspecialchars($row['device_id']) ?></td>
          <?php if ($offerTitleCol): ?>
            <td><?= htmlspecialchars($row['offer_title'] ?? '') ?></td>
          <?php else: ?>
            <td><?= htmlspecialchars($row['offer_id']) ?></td>
          <?php endif; ?>
          <td><?= htmlspecialchars($row['claimed_at']) ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="6">No claimed offers yet.</td></tr>
    <?php endif; ?>
  </table>

</body>
</html>
<?php $conn->close(); ?>
