<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit();
}
include '../db.php';

$sql ="SELECT * FROM contacts ORDER BY submitted_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="admin.css">
  <title>Document</title>
</head>
<body>
  <h2>Contact Messages</h2>
<table border="1">
  <tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Date</th>
  </tr>
  <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td><?= htmlspecialchars($row['email']) ?></td>
      <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
      <td><?= $row['submitted_at'] ?></td>
    </tr>
  <?php } ?>
</table>
<div class="logout">
<a href="logout.php">Logout</a>
</div>
</body>
</html>