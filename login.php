<?php
session_start();



$logged = 0;
$invalid = 0;
$not_exists = 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  include 'server.php';
  $email = $_POST['email'];
  $password = $_POST['password'];
  $sql = "SELECT * FROM signup WHERE email='$email'";
  $result = mysqli_query($con, $sql);

  if ($result) {
    $num = mysqli_num_rows($result);
    if ($num > 0) {
      $row = mysqli_fetch_assoc($result);
      // You should use password_verify() for real-world apps
      if ($password == $row['password']) {
        $_SESSION['email'] = $email;
        $_SESSION['success'] = "Login Successful"; // Success message
        session_start();
        $_SESSION['email'] = $email;
        header("Location: home.php"); // Redirect to homepage
        exit();
      } else {
        $invalid = 1;
      }
    } else {
      $not_exists = 1;
    }
  } else {
    die(mysqli_error($con));
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Login | ElegantTravels</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@500&display=swap');

    body {
      margin: 0;
      font-family: 'Quicksand', sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
    }

    #bg-video {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      object-fit: cover;
      z-index: -2;
      filter: brightness(1);
    }

    .form-container {
      position: relative;
      z-index: 1;
      width: 360px;
      padding: 40px;
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: none;
      border-radius: 20px;
      box-shadow: 0 0 15px rgba(255, 255, 255, 0.3);
      animation: fadeIn 1s ease;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .form-container h2 {
      text-align: center;
      color: #fff;
      margin-bottom: 30px;
    }

    .form-group {
      position: relative;
      margin-bottom: 25px;
    }

    .form-group input {
      width: 100%;
      padding: 12px;
      background: transparent;
      border: none;
      border-bottom: 2px solid #fff;
      color: #fff;
      outline: none;
      transition: 0.3s;
    }

    .form-group label {
      position: absolute;
      left: 10px;
      top: 12px;
      color: #eee;
      transition: 0.3s;
      pointer-events: none;
    }

    .form-group input:focus+label,
    .form-group input:not(:placeholder-shown)+label {
      top: -10px;
      left: 5px;
      font-size: 12px;
      background: rgba(0, 0, 0, 0.3);
      padding: 2px 5px;
      border-radius: 4px;
    }

    .btn {
      width: 100%;
      padding: 12px;
      background: #00c6ff;
      color: #fff;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-weight: bold;
      transition: 0.4s;
    }

    .btn:hover {
      background: #0072ff;
      box-shadow: 0 0 15px #00c6ff;
      transform: scale(1.05);
    }

    .switch {
      margin-top: 20px;
      text-align: center;
      color: #eee;
    }

    .switch a {
      color: #00c6ff;
      text-decoration: none;
    }

    .switch a:hover {
      text-decoration: underline;
    }

    .alert {
      text-align: center;
      margin-bottom: 20px;
      padding: 10px;
      border-radius: 5px;
      font-size: 14px;
    }

    .alert-danger {
      background: rgba(255, 0, 0, 0.6);
      color: white;
    }

    .alert-warning {
      background: rgba(255, 165, 0, 0.6);
      color: white;
    }
  </style>
</head>

<body>
  <!-- Background Video -->
  <video autoplay muted loop playsinline id="bg-video">
    <source src="login_vedio.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>

  <!-- Login Form -->
  <div class="form-container">
    <h2>Login to ElegantTravels</h2>

    <!-- Error Alerts -->
    <?php if ($invalid): ?>
      <div class="alert alert-danger">Invalid password. Please try again.</div>
    <?php elseif ($not_exists): ?>
      <div class="alert alert-warning">Email does not exist.</div>
    <?php endif; ?>

    <form method="post" action="">
      <div class="form-group">
        <input type="email" required placeholder=" " name="email" />
        <label>Email</label>
      </div>
      <div class="form-group">
        <input type="password" required placeholder=" " name="password" />
        <label>Password</label>
      </div>
      <button class="btn" type="submit">Login</button>
    </form>
    <div class="switch">Don't have an account? <a href="signup.php">Sign Up</a></div>
  </div>
</body>

</html>