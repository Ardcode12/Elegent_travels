<?php
session_start();
if (!isset($_SESSION['email'])) {
    // Redirect if not logged in
    header("Location: login.html");
    exit();
}

$email = $_SESSION['email']; // The logged-in user's email

// Connect to the database
$servername = "localhost";
$username = "root";
$password = ""; // Replace with your DB password
$dbname = "elegant_travels"; // Replace with your DB name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch reservations for the logged-in user
$sql = "SELECT * FROM book_pakage WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Your Reservations</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-image: url('res bg.avif');
      background-size: cover;
      padding: 40px;
      color: #333;
      
    }

    h1 {
      text-align: center;
      margin-bottom: 40px;
    }

    .reservation-box {
      max-width: 900px;
      margin: auto;
      background: rgba(0, 0, 0, 0.6);
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      color: white;
      padding: 12px 16px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }

    th {
      background:rgba(0, 0, 0, 0.6);
      color: white;
    }

    .home-btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background:rgba(0, 0, 0, 0.6);
      color: white;
      text-decoration: none;
      border-radius: 6px;
      transition: background 0.3s;
    }

    .home-btn:hover {
      background: #1a861a;
    }

    .no-data {
      text-align: center;
      font-size: 18px;
      color: #666;
    }
  </style>
</head>
<body>

<h1 style="color: white;">Your Bookings</h1>

<div class="reservation-box">
<?php if ($result->num_rows > 0): ?>
  <table>
    <tr>
      <th>Package Name</th>
      <th>Travel Date</th>
      <th>Travelers</th>
      <th>Passport Number</th>
      <th>Phone NO</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['destination']) ?></td>
        <td><?= htmlspecialchars($row['date']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['passport_no']) ?></td>
        <td><?= htmlspecialchars($row['phone']) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
<?php else: ?>
  <p class="no-data">No reservations found for your account.</p>
<?php endif; ?>

  <a href="home.php" class="home-btn">🏠 Home</a>
</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
