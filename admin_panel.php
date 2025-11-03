<?php include('database/db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login - Food Donation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('assets/images/admin-bg.jpg') no-repeat center center/cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
    }
    .login-card {
      background: rgba(255, 255, 255, 0.9);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.25);
      width: 360px;
    }
  </style>
</head>
<body>
  <form class="login-card" method="POST">
    <h3 class="text-center mb-3 text-success">Admin Login</h3>
    <input type="email" class="form-control mb-3" name="email" placeholder="Email" required>
    <input type="password" class="form-control mb-3" name="password" placeholder="Password" required>
    <button type="submit" name="login" class="btn btn-success w-100">Login</button>
  </form>
</body>
</html>

<?php
session_start();
if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND role='Admin'");
  $user = mysqli_fetch_assoc($result);

  if ($user && password_verify($password, $user['password'])) {
    $_SESSION['admin'] = $user['fullname'];
    header("Location: admin_dashboard.php");
    exit();
  } else {
    echo "<script>alert('Invalid credentials or not an admin!');</script>";
  }
}
?>
