<?php
$registered = 0;
$userexists = 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  include 'server.php';
  $name = $_POST['name'];
  $password = $_POST['password'];
  $email = $_POST['email'];

  $sql_check = "SELECT * FROM signup WHERE name='$name'";
  $result_check = mysqli_query($con, $sql_check);

  if ($result_check) {
    $num_rows = mysqli_num_rows($result_check);
    if ($num_rows > 0) {
      $userexists = 1;
    } else {
      $sql_insert = "INSERT INTO signup (name, email, password) VALUES ('$name', '$email', '$password')";
      $result_insert = mysqli_query($con, $sql_insert);
      if ($result_insert) {
        session_start();  // <-- ADD THIS
        $_SESSION['email'] = $email;  // <-- ADD THIS
        header("Location: home.php");
      } else {
        die(mysqli_error($con));
      }
    }
  } else {
    die(mysqli_error($con));
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <meta charset="UTF-8">
  <title>Sign Up | TravelGo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@500&display=swap');

    body {
      margin: 0;
      font-family: 'Quicksand', sans-serif;
      background-size: cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
    }

    video#bg-video {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      object-fit: cover;
      /* Use 'contain' if you want full video visible without crop */
      z-index: -1;
    }


    .overlay {
      position: absolute;
      width: 100%;
      height: 100%;
      background: transparent;
      /* 👈 This dims the screen */
      z-index: 0;
    }


    .form-container {
      position: relative;
      z-index: 1;
      width: 360px;
      padding: 40px;
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(12px);
      border-radius: 20px;
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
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
      background: #f2709c;
      color: #fff;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-weight: bold;
      transition: 0.4s;
    }

    .btn:hover {
      background: #ff9472;
      box-shadow: 0 0 15px #f2709c;
      transform: scale(1.05);
    }

    .switch {
      margin-top: 20px;
      text-align: center;
      color: #eee;
    }

    .switch a {
      color: #f2709c;
      text-decoration: none;
    }

    .switch a:hover {
      text-decoration: underline;
    }

    .alert {
      margin-top: 10px;
      padding: 10px;
      border-radius: 8px;
      text-align: center;
    }

    .alert-success {
      background-color: rgba(40, 167, 69, 0.7);
      color: white;
    }

    .alert-warning {
      background-color: rgba(255, 193, 7, 0.7);
      color: black;
    }
  </style>
</head>

<body>
  <video autoplay muted loop playsinline id="bg-video">
    <source src="123.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
  <div class="overlay"></div>

  <div class="form-container">
    <h2>Create Your ElegantTravels Account</h2>

    <?php if ($registered): ?>
      <div class="alert alert-success">Successfully Registered!</div>
    <?php elseif ($userexists): ?>
      <div class="alert alert-warning">User already exists!</div>
    <?php endif; ?>

    <form method="post" action="">
      <div class="form-group">
        <input type="text" required placeholder=" " name="name" />
        <label>Full Name</label>
      </div>
      <div class="form-group">
        <input type="email" required placeholder=" " name="email" />
        <label>Email</label>
      </div>
      <div class="form-group">
        <input type="password" required placeholder=" " name="password" />
        <label>Password</label>
      </div>
      <button class="btn" type="submit">Sign Up</button>
    </form>
    <div class="switch">Already have an account? <a href="login.php">Login</a></div>
  </div>
</body>

</html>