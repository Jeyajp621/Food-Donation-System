<?php include('database/db.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Food Donation - Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('assets/images/background2.jpg') no-repeat center center/cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
    }

    .login-card {
      background: rgba(255, 255, 255, 0.88);
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.25);
      width: 380px;
      transition: all 0.3s ease;
    }

    .login-card:hover {
      transform: translateY(-3px);
    }

    .login-card h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2e7d32;
      font-weight: 700;
    }

    .btn-login {
      background-color: #2e7d32;
      color: white;
      width: 100%;
      border: none;
      border-radius: 8px;
      padding: 10px;
      font-weight: 600;
    }

    .btn-login:hover {
      background-color: #256628;
    }

    .form-control {
      border-radius: 10px;
    }

    .register-link {
      text-align: center;
      margin-top: 10px;
    }

    .register-link a {
      color: #2e7d32;
      text-decoration: none;
      font-weight: 500;
    }

    .register-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <form class="login-card" method="POST" action="">
    <h2>Welcome Back</h2>
    <input type="email" class="form-control mb-3" name="email" placeholder="Email" required>
    <input type="password" class="form-control mb-3" name="password" placeholder="Password" required>
    <button type="submit" name="login" class="btn-login">Login</button>
    <div class="register-link">
      Don't have an account? <a href="register.php">Register here</a>
    </div>
  </form>
</body>
</html>

<?php
session_start();

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['role'] = $row['role'];
            
            echo "<script>alert('Login successful!'); window.location='dashboard.php';</script>";
        } else {
            echo "<script>alert('Incorrect password!');</script>";
        }
    } else {
        echo "<script>alert('No account found with that email!');</script>";
    }
}
?>
