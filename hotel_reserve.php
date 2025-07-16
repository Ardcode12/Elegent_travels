<?php
$registered = 0;
$userexists = 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'server.php'; // $con = mysqli_connect(...)

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city = $_POST['hotelcity'];
    $capacity = $_POST['capacity'];

    $start_day = $_POST['startdate'];
   
   

    // Check if user already exists by name and email (or any preferred unique constraint)
    $sql_check = "SELECT * FROM hotel_room WHERE name='$name' AND email='$email'";
    $result_check = mysqli_query($con, $sql_check);

    if ($result_check) {
        if (mysqli_num_rows($result_check) > 0) {
            $userexists = 1;
        } else {
            $sql_insert = "INSERT INTO hotel_room (Name, Email, Phone, City, Date, Capacity) VALUES ('$name', '$email', '$phone', '$city', '$start_day', '$capacity')";
            $result_insert = mysqli_query($con, $sql_insert);

            if ($result_insert) {
                $registered = 1;
            } else {
                echo "Insert Error: " . mysqli_error($con);
            }
        }
    } else {
        echo "Check Error: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Hotel Reservation</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background: url('hotel.jpg') no-repeat center center/cover;
      font-family: 'Segoe UI', sans-serif;
      color: white;
      min-height: 100vh;
    }

    nav {
      background-color:rgba(26, 60, 85, 0.85);
      padding: 15px 20px;
      display: flex;
      justify-content: flex-start;
      gap: 20px;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      font-size: 16px;
      padding: 8px 14px;
      border-radius: 4px;
      transition: background 0.3s;
    }

    nav a:hover {
      background-color: rgba(255, 255, 255, 0.2);
    }

    h1 {
      text-align: center;
      padding: 30px 10px 0;
      font-size: 36px;
      text-shadow: 1px 1px 3px black;
    }

    .form-wrapper {
      max-width: 800px;
      margin: 40px auto;
      background: rgba(26, 60, 85, 0.85); /* Slightly transparent form container */
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
    }

    form {
      color: #fff;
    }

    fieldset {
      border: none;
      margin-bottom: 25px;
    }

    legend {
      font-size: 22px;
      font-weight: bold;
      margin-bottom: 15px;
    }

    .double-input {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 15px;
    }

    .form-input-container {
      flex: 1;
      min-width: 200px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
    }

    input,
    select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      background-color: rgba(255, 255, 255, 0.1);
      color: white;
      font-size: 14px;
    }

    input::placeholder {
      color: #ddd;
    }

    select option {
      color: black;
    }

    input:focus,
    select:focus {
      border-color: #2db92d;
      outline: none;
    }

    .date-select select {
      width: 48%;
      margin-right: 4%;
    }

    button[type="submit"] {
      display: block;
      width: 100%;
      padding: 15px;
      background-color: #2db92d;
      color: white;
      font-size: 18px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s;
    }

    button[type="submit"]:hover {
      background-color: #27a027;
    }

    @media (max-width: 600px) {
      .double-input {
        flex-direction: column;
      }

      .date-select select {
        width: 100%;
        margin: 0 0 10px 0;
      }
    }
  </style>
</head>
<body>

<nav>
  <a href="home.php">Home</a>
  <a href="package.php">Packages</a>
</nav>

<h1>Reserve a Hotel Room</h1>

<div class="form-wrapper">
  <form method="POST" action="">
    <fieldset>
      <legend>Personal Data</legend>
      <div class="double-input">
        <div class="form-input-container">
          <label for="fname" >First Name</label>
          <input type="text" id="name" name="name" placeholder="bharani" required minlength="3" />
        </div>
        <div class="form-input-container">
          <label for="lname">Last Name</label>
          <input type="text" id="lname" name="lastname" placeholder="Cruse" required />
        </div>
      </div>
      <div class="double-input">
        <div class="form-input-container">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="bharani@1234" required />
        </div>
        <div class="form-input-container">
          <label for="phone">Phone</label>
          <input type="tel" id="phone" name="phone" placeholder="123 456 789" required />
        </div>
      </div>
    </fieldset>

    <fieldset>
      <legend>Room Details</legend>
      <div class="double-input">
        <div class="form-input-container">
          <label for="hotelcity">City</label>
          <select id="hotelcity" name="hotelcity" required>
            <option value="" disabled selected>Select a city</option>
            <option value="Goa">Goa</option>
        <option value="Ladakh">Ladakh</option>
        <option value="Shimla">Shimla</option>
        <option value="Thailand">Thailand</option>
        <option value="America">America</option>
        <option value="Japan">Japan</option>
        <option value="South Korea">South Korea</option>
        <option value="Kerala">Kerala</option>
        <option value="Andaman">Andaman</option>
        <option value="Dubai">Dubai</option>
        <option value="Singapore">Singapore</option>
        <option value="Australia">Australia</option>
          </select>
        </div>
        <div class="form-input-container">
          <label for="capacity">Capacity</label>
          <input type="number" id="capacity" name="capacity" min="1" max="10" value="1" />
        </div>
      </div>

      <div class="double-input">
        <div class="form-input-container date-select">
          <label>Start Date</label>
          
          <input type="date" name="startdate" id="startdate">
<label>
  End Date
</label>
<input type="date" name="" id="">

        
        </div>
      </div>
    </fieldset>

    <button type="submit">Submit Reservation</button>
  </form>
</div>

</body>
</html>
