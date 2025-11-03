<?php
include('database/db.php');

if (isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Email already exists!');</script>";
    } else {
        $sql = "INSERT INTO users (fullname, email, password, role, created_at) 
                VALUES ('$fullname', '$email', '$password', '$role', NOW())";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
        } else {
            echo "<div class='alert alert-danger text-center'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | Food Donation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      background: url('assets/images/background.jpg') no-repeat center center/cover;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
    }

    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.55);
      z-index: 1;
    }

    .register-card {
      position: relative;
      z-index: 2;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(8px);
      border-radius: 20px;
      box-shadow: 0 4px 25px rgba(0,0,0,0.25);
      padding: 40px 35px;
      width: 100%;
      max-width: 430px;
      transition: all 0.3s ease;
    }

    .register-card:hover {
      transform: translateY(-5px);
    }

    .register-card h2 {
      text-align: center;
      font-weight: 700;
      margin-bottom: 25px;
      color: #2e7d32;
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
      transform: scale(1.03);
    }

    .form-label {
      font-weight: 500;
      color: #333;
    }

    .login-link {
      text-align: center;
      margin-top: 15px;
      color: #333;
    }

    .login-link a {
      color: #2e7d32;
      font-weight: 600;
      text-decoration: none;
    }

    .login-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="register-card">
    <h2>Create Account</h2>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="fullname" class="form-control" placeholder="Enter your full name" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter a password" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Select Role</label>
        <select name="role" class="form-select" required>
          <option value="">-- Choose Role --</option>
          <option value="Donor">Donor</option>
          <option value="Receiver">Receiver</option>
        </select>
      </div>

      <button type="submit" name="register" class="btn btn-success w-100 py-2">Register</button>
    </form>
    <div class="login-link">
      Already have an account? <a href="login.php">Login</a>
    </div>
  </div>
</body>
</html>
