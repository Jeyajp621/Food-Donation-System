<?php
include('database/db.php');
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}


if (isset($_GET['delete_user'])) {
    $id = $_GET['delete_user'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
    echo "<script>alert('User deleted successfully'); window.location='admin_dashboard.php';</script>";
}

if (isset($_GET['delete_food'])) {
    $id = $_GET['delete_food'];
    mysqli_query($conn, "DELETE FROM food_items WHERE id='$id'");
    echo "<script>alert('Food record deleted successfully'); window.location='admin_dashboard.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Food Donation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f6f7f9;
      font-family: 'Poppins', sans-serif;
    }
    .navbar {
      background-color: #2e7d32;
    }
    .navbar-brand, .nav-link, .navbar-text {
      color: white !important;
    }
    .table-container {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      margin-top: 30px;
    }
    h3 {
      color: #2e7d32;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Food Donation Admin</a>
    <div class="d-flex">
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-4">
  <div class="table-container">
    <h3>Registered Users</h3>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>#</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Created At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
        if (mysqli_num_rows($users) > 0) {
          while ($row = mysqli_fetch_assoc($users)) {
            echo "
              <tr>
                <td>{$row['id']}</td>
                <td>{$row['fullname']}</td>
                <td>{$row['email']}</td>
                <td>{$row['role']}</td>
                <td>{$row['created_at']}</td>
                <td><a href='?delete_user={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Delete this user?\")'>Delete</a></td>
              </tr>";
          }
        } else {
          echo "<tr><td colspan='6' class='text-center'>No users found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

  <div class="table-container mt-5">
    <h3>Food Donations</h3>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>#</th>
          <th>Food Name</th>
          <th>Quantity</th>
          <th>Donor Name</th>
          <th>Contact</th>
          <th>Location</th>
          <th>Created At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $food = mysqli_query($conn, "SELECT * FROM food_items ORDER BY id DESC");
        if (mysqli_num_rows($food) > 0) {
          while ($row = mysqli_fetch_assoc($food)) {
            echo "
              <tr>
                <td>{$row['id']}</td>
                <td>{$row['food_name']}</td>
                <td>{$row['quantity']}</td>
                <td>{$row['donor_name']}</td>
                <td>{$row['contact']}</td>
                <td>{$row['location']}</td>
                <td>{$row['created_at']}</td>
                <td><a href='?delete_food={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Delete this record?\")'>Delete</a></td>
              </tr>";
          }
        } else {
          echo "<tr><td colspan='8' class='text-center'>No food donations found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
