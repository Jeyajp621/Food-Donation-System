<?php
include('database/db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$receiver_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM notifications WHERE receiver_id='$receiver_id' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Notifications</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
  <div class="container">
    <h2 class="mb-4 text-success">Notifications</h2>
    <div class="list-group">
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="list-group-item">
          <?php echo $row['message']; ?>
          <div class="text-muted small"><?php echo $row['created_at']; ?></div>
        </div>
      <?php } ?>
    </div>
  </div>
</body>
</html>
