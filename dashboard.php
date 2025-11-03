<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Food Donation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('assets/images/background.jpg') no-repeat center center/cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
    }

    .dashboard-card {
      background: rgba(255, 255, 255, 0.9);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.25);
      width: 450px;
      text-align: center;
    }

    h2 {
      color: #2e7d32;
      font-weight: 700;
    }

    .role-badge {
      background-color: #2e7d32;
      color: white;
      border-radius: 20px;
      padding: 6px 12px;
      font-size: 14px;
      display: inline-block;
      margin-bottom: 15px;
    }

    .btn-option {
      background-color: #2e7d32;
      color: white;
      border: none;
      border-radius: 10px;
      padding: 10px 20px;
      margin: 10px;
      font-weight: 500;
      transition: 0.3s;
    }

    .btn-option:hover {
      background-color: #256628;
      transform: translateY(-2px);
    }

    .btn-logout {
      background-color: #d32f2f;
      color: white;
      border: none;
      border-radius: 10px;
      padding: 10px 20px;
      font-weight: 500;
      transition: 0.3s;
    }

    .btn-logout:hover {
      background-color: #b71c1c;
    }
  </style>
</head>
<body>
  <div class="dashboard-card">
    <h2>Welcome, <?php echo $_SESSION['fullname']; ?> 👋</h2>
    <div class="role-badge"><?php echo $_SESSION['role']; ?></div>
    <p>You are logged in to the Food Donation System.</p>

    <?php if ($_SESSION['role'] == 'Donor') { ?>
      <a href="donate_food.php" class="btn-option">Donate Food</a><br><br>
      <a href="requests_received.php" class="btn-option">View Requests</a>
    <?php } else if ($_SESSION['role'] == 'Receiver') { ?>
      <a href="request_food.php" class="btn-option">Request Food</a><br><br>
      <a href="notifications.php" class="btn-option">View Notifications</a>

    <?php } ?>

    <a href="logout.php" class="btn-logout">Logout</a>
  </div>
</body>
</html>
