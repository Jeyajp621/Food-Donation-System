<?php

session_start();
include('database/db.php');


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'donor') {
    
    echo "<script>alert('Access denied — donors only.'); window.location='dashboard.php';</script>";
    exit();
}

if (isset($_POST['donate'])) {
    $donor_id    = $_SESSION['user_id'];
    $food_name   = mysqli_real_escape_string($conn, $_POST['food_name']);
    $quantity    = mysqli_real_escape_string($conn, $_POST['quantity']);
    $location    = mysqli_real_escape_string($conn, $_POST['location']);
    $expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date']); // YYYY-MM-DD

    $sql = "INSERT INTO donations (donor_id, food_name, quantity, location, expiry_time, status, created_at)
            VALUES ('$donor_id', '$food_name', '$quantity', '$location', '$expiry_date', 'Available', NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Food donated successfully!'); window.location='donate_food.php';</script>";
        exit();
    } else {
        $err = mysqli_error($conn);
        echo "<div class='alert alert-danger text-center'>Error saving donation: " . htmlspecialchars($err) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donate Food | Food Donation</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: url('assets/images/volunteer-bg.jpg') no-repeat center center/cover;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      padding: 30px;
    }
    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.55);
      z-index: 1;
    }
    .donate-card {
      position: relative;
      z-index: 2;
      background: rgba(255,255,255,0.95);
      border-radius: 15px;
      padding: 35px;
      width: 100%;
      max-width: 520px;
      box-shadow: 0 5px 25px rgba(0,0,0,0.2);
    }
    .donate-card h2 {
      text-align: center;
      color: #2e7d32;
      margin-bottom: 20px;
      font-weight: 700;
    }
    .form-control, .form-select {
      border-radius: 10px;
      border: 1px solid #c8e6c9;
    }
    .btn-success {
      background: linear-gradient(to right, #43a047, #66bb6a);
      border: none;
      border-radius: 10px;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-success:hover {
      background: linear-gradient(to right, #2e7d32, #43a047);
      transform: scale(1.02);
    }
    @media (max-width:576px) {
      .donate-card { padding: 20px; }
    }
  </style>
</head>
<body>
  <div class="donate-card">
    <h2>Donate Food</h2>
    <form method="POST" novalidate>
      <div class="mb-3">
        <label class="form-label">Food Name</label>
        <input type="text" name="food_name" class="form-control" placeholder="e.g. Rice parcels" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Quantity</label>
        <input type="text" name="quantity" class="form-control" placeholder="e.g. 10 packets / 3 kg" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Pickup Location</label>
        <input type="text" name="location" class="form-control" placeholder="Address / landmark" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Expiry Date</label>
        <input type="date" name="expiry_date" class="form-control" required>
      </div>

      <button type="submit" name="donate" class="btn btn-success w-100 py-2">Donate Now</button>
    </form>
    <div class="mt-3 text-center">
      <a href="dashboard.php" class="text-decoration-none">⬅ Back to Dashboard</a>
    </div>
  </div>
</body>
</html>
