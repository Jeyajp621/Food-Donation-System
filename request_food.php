<?php
include('database/db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


if (isset($_POST['request_food'])) {
    $donation_id = $_POST['donation_id'];
    $request_time = date("Y-m-d H:i:s");

 
    $insert = "INSERT INTO food_requests (donation_id, receiver_id, request_time, status)
               VALUES ('$donation_id', '$user_id', '$request_time', 'Requested')";
    mysqli_query($conn, $insert);

    $update = "UPDATE donations SET status = 'Requested' WHERE id = '$donation_id'";
    mysqli_query($conn, $update);

    echo "<script>alert('Request sent successfully! The donor will be notified.'); window.location='request_food.php';</script>";
}

$query = "SELECT * FROM donations WHERE status = 'Available'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Request Food | Food Donation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('assets/images/background.jpg') no-repeat center center/cover;
      background-attachment: fixed;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      padding: 40px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.15);
      transition: 0.3s;
      background: rgba(255, 255, 255, 0.9);
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 25px rgba(0,0,0,0.25);
    }

    .container {
      max-width: 1100px;
      z-index: 2;
      position: relative;
    }

    h2 {
      text-align: center;
      color: #2e7d32;
      font-weight: 700;
      margin-bottom: 30px;
    }

    .btn-success {
      background: linear-gradient(to right, #43a047, #66bb6a);
      border: none;
      border-radius: 8px;
      font-weight: 600;
      transition: 0.3s;
    }

    .btn-success:hover {
      background: linear-gradient(to right, #2e7d32, #43a047);
      transform: scale(1.05);
    }

    .no-data {
      text-align: center;
      background: rgba(255,255,255,0.9);
      padding: 30px;
      border-radius: 10px;
      color: #444;
      font-weight: 500;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Available Food Donations</h2>
    <div class="row g-4">
      <?php
      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
      ?>
      <div class="col-md-4">
        <div class="card p-3">
          <h5 class="card-title text-success"><?= htmlspecialchars($row['food_name']); ?></h5>
          <p><strong>Quantity:</strong> <?= htmlspecialchars($row['quantity']); ?></p>
          <p><strong>Location:</strong> <?= htmlspecialchars($row['location']); ?></p>
          <p><strong>Expires at:</strong> <?= htmlspecialchars($row['expiry_time']); ?></p>
          <form method="POST">
            <input type="hidden" name="donation_id" value="<?= $row['id']; ?>">
            <button type="submit" name="request_food" class="btn btn-success w-100">Request Food</button>
          </form>
        </div>
      </div>
      <?php
        }
      } else {
        echo "<div class='no-data'>No food donations available right now.</div>";
      }
      ?>
    </div>
  </div>
</body>
</html>
