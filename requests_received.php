<?php
include('database/db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$donor_id = $_SESSION['user_id'];

if (isset($_GET['approve'])) {
    $request_id = $_GET['approve'];

    
    mysqli_query($conn, "UPDATE food_requests SET status='approved' WHERE id='$request_id'");

   
    $receiver_query = mysqli_query($conn, "SELECT receiver_id FROM food_requests WHERE id='$request_id'");
    $receiver = mysqli_fetch_assoc($receiver_query)['receiver_id'];

    $message = "Your food request has been approved!";
    mysqli_query($conn, "INSERT INTO notifications (receiver_id, message) VALUES ('$receiver', '$message')");

    echo "<script>alert('Request approved and receiver notified.'); window.location='requests_received.php';</script>";
}

if (isset($_GET['reject'])) {
    $request_id = $_GET['reject'];
    mysqli_query($conn, "UPDATE food_requests SET status='rejected' WHERE id='$request_id'");
    echo "<script>alert('Request rejected.'); window.location='requests_received.php';</script>";
}


$query = "
SELECT fr.id, u.fullname AS receiver_name, d.food_name, fr.status, fr.request_time
FROM food_requests fr
JOIN donations d ON fr.donation_id = d.id
JOIN users u ON fr.receiver_id = u.id
WHERE d.donor_id = '$donor_id'
ORDER BY fr.request_time DESC
";

$requests = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Requests Received - Food Donation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('assets/images/background.jpg') no-repeat center center/cover;
      min-height: 100vh;
      padding: 30px;
      font-family: 'Poppins', sans-serif;
    }

    .container {
      background: rgba(255,255,255,0.95);
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }

    h2 {
      color: #2e7d32;
      text-align: center;
      margin-bottom: 25px;
      font-weight: 700;
    }

    .status {
      font-weight: 600;
      text-transform: capitalize;
    }

    .badge-pending { background: #ff9800; }
    .badge-approved { background: #4caf50; }
    .badge-rejected { background: #f44336; }

    .btn-action {
      border-radius: 8px;
      padding: 5px 12px;
      font-weight: 500;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Requests Received</h2>
    <table class="table table-striped table-bordered text-center">
      <thead class="table-success">
        <tr>
          <th>#</th>
          <th>Receiver Name</th>
          <th>Food</th>
          <th>Status</th>
          <th>Requested On</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (mysqli_num_rows($requests) > 0) {
          $i = 1;
          while ($row = mysqli_fetch_assoc($requests)) {
              $badge = 'badge-pending';
              if ($row['status'] == 'approved') $badge = 'badge-approved';
              if ($row['status'] == 'rejected') $badge = 'badge-rejected';
              echo "
              <tr>
                <td>{$i}</td>
                <td>{$row['receiver_name']}</td>
                <td>{$row['food_name']}</td>
                <td><span class='badge $badge'>{$row['status']}</span></td>
                <td>{$row['request_time']}</td>
                <td>
                  <a href='?approve={$row['id']}' class='btn btn-success btn-sm btn-action'>Approve</a>
                  <a href='?reject={$row['id']}' class='btn btn-danger btn-sm btn-action'>Reject</a>
                </td>
              </tr>
              ";
              $i++;
          }
        } else {
          echo "<tr><td colspan='6' class='text-center text-muted'>No requests received yet.</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <div class="text-center mt-3">
      <a href='dashboard.php' class='btn btn-secondary'>⬅ Back to Dashboard</a>
    </div>
  </div>
</body>
</html>
