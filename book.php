<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  include 'server.php';

  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $passport = $_POST['passport_no'];
  $destination = $_POST['destination'];
  $travelDate = $_POST['date'];

  // Check for duplicate booking
  $sql_check = "SELECT * FROM book_pakage WHERE email='$email' AND destination='$destination'";
  $result_check = mysqli_query($con, $sql_check);

  if ($result_check) {
    if (mysqli_num_rows($result_check) > 0) {
      header("Location: " . $_SERVER['PHP_SELF'] . "?status=exists");
      exit();
    } else {
      $sql_insert = "INSERT INTO book_pakage (name, email, phone, passport_no, destination, date)
                           VALUES ('$name', '$email', '$phone', '$passport', '$destination', '$travelDate')";
      $result_insert = mysqli_query($con, $sql_insert);
      if ($result_insert) {
        header("Location: " . $_SERVER['PHP_SELF'] . "?status=success");
        exit();
      } else {
        echo "<script>alert('Insert Error: " . mysqli_error($con) . "');</script>";
      }
    }
  } else {
    echo "<script>alert('Check Error: " . mysqli_error($con) . "');</script>";
  }
}
?>

<!-- HTML Starts -->
<!DOCTYPE html>
<html lang="en">

<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Travel Suggestion AI | ElegantTravels</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f5faff;
      color: #333;
    }

    header {
      position: relative;
      height: 300px;
      overflow: hidden;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      border: 2px solid black;
    }

    header video {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -1;
    }

    header h1 {
      font-size: 32px;
      color: white;
      background: rgba(0, 0, 0, 0.6);
      padding: 15px 30px;
      border-radius: 10px;
    }

    .home-button {
      position: absolute;
      top: 20px;
      right: 20px;
      background: rgba(0, 0, 0, 0.6);
      color: white;
      padding: 10px 16px;
      text-decoration: none;
      font-weight: bold;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      transition: background 0.3s;
    }

    .home-button:hover {
      background-color: #248b24;
    }

    .main-container {
      display: flex;
      flex-wrap: wrap;
      padding: 40px 20px;
      gap: 30px;
      max-width: 1200px;
      margin: auto;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeSlideIn 1s ease forwards;
    }

    @keyframes fadeSlideIn {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .offers {
      flex: 1;
      background: linear-gradient(135deg, #d3f2d3, #b2f0e9);
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
      border: 2px solid black;
    }

    .offers h2 {
      font-size: 28px;
      color: #2db92d;
      margin-bottom: 20px;
    }

    .offers p {
      font-size: 18px;
      margin-bottom: 15px;
    }

    .form-section {
      flex: 1;
      background: black;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
      border: 2px solid black;
    }

    .form-section h2 {
      font-size: 24px;
      margin-bottom: 20px;
      color: #2db92d;
      text-align: center;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    select,
    input {
      padding: 12px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }

    #resultMessage {
      font-size: 15px;
      color: #e74c3c;
      text-align: center;
    }

    .book-now-btn {
      background: #2db92d;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .book-now-btn:hover {
      background: #248b24;
    }

    .popup-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.4);
      display: none;
      z-index: 999;
    }

    .booking-popup {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) scale(0.8);
      background: white;
      padding: 20px 25px;
      border-radius: 12px;
      max-width: 360px;
      width: 90%;
      display: none;
      z-index: 1000;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
      opacity: 0;
      animation: popupFade 0.5s forwards;
    }

    @keyframes popupFade {
      to {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1);
      }
    }

    .booking-popup h3 {
      text-align: center;
      color: #2db92d;
      margin-bottom: 10px;
    }

    .booking-popup input,
    .booking-popup select {
      width: 100%;
      padding: 10px;
      margin-bottom: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    .booking-popup button[type="submit"] {
      background-color: #2db92d;
      color: white;
      width: 60%;
      padding: 10px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
    }

    .close-btn {
      position: absolute;
      top: 5px;
      right: 10px;
      font-size: 20px;
      background: transparent;
      border: none;
      color: #333;
      cursor: pointer;
    }

    #successMessage {
      color: green;
      text-align: center;
      font-weight: bold;
      margin-top: 20px;
      display: none;
    }

    footer {
      text-align: center;
      background: #162E3F;
      color: white;
      padding: 20px;
      margin-top: 40px;
    }

    .pay {
      background: #2db92d;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
      float: right;
      justify-content: right;
    }

    .button-row {
      display: flex;
      justify-content: space-between;
      gap: 10px;
    }

    .button-row button {
      flex: 1;
    }
  </style>
</head>

<body>

  <header>
    <video autoplay muted loop>
      <source src="book_header.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
    <h1>Book Your Package</h1>
    <a href="home.php" class="home-button"> Home</a>
  </header>

  <div class="main-container">
    <div class="offers">
      <h2>🔥 Exclusive Deals!</h2>
      <p>💑 50% OFF on Honeymoon Packages!</p>
      <p>🎉 20% OFF on Your First Booking!</p>
      <p>✈️ Limited Period Offer. Hurry!</p>
    </div>

    <section class="form-section">
      <h2>Travel Recommendation</h2>
      <form oninput="checkTravelSuggestion()" method="POST" action="">
        <label for="destination" style="color: white;">Destination</label>
        <select id="destination" name="destination" type="hidden" required>
          <option value="">-- Select Destination --</option>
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

        <label for="travelDate" style="color: #f5faff;">Travel Start Date</label>
        <input type="date" id="date" name="date" required />
        <div id="resultMessage"></div>
      </form>

      <button class="book-now-btn" onclick="showBookingPopup()">Book Now</button>



      <!-- Status message based on GET -->
      <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div id="successMessage" style="color:green;">🎉 Booking submitted successfully!</div>
      <?php elseif (isset($_GET['status']) && $_GET['status'] == 'exists'): ?>
        <div id="successMessage" style="color:orange;">⚠️ You have already booked this destination.</div>
      <?php endif; ?>
    </section>
  </div>

  <!-- Popup Overlay -->
  <div class="popup-overlay" id="popupOverlay" onclick="hideBookingPopup()"></div>

  <!-- Booking Popup -->
  <div class="booking-popup" id="bookingPopup">
    <button class="close-btn" onclick="hideBookingPopup()">✖</button>
    <h3>Book Your Trip</h3>
    <form id="bookingForm" method="POST" action="">
  <input type="hidden" name="destination" id="popupDestination" />
  <input type="hidden" name="date" id="popupDate" />
  <input type="text" name="name" placeholder="Full Name" required />
  <input type="email" name="email" placeholder="Email" required />
  <input type="tel" name="phone" placeholder="Phone Number" required />
  <input type="number" name="age" placeholder="Age" required />
  <input type="number" name="no" placeholder="No of People" required />
  <select name="gender" required>
    <option value="">Gender</option>
    <option value="Male">Male</option>
    <option value="Female">Female</option>
    <option value="Other">Other</option>
  </select>
  <input type="text" name="passport_no" placeholder="Passport Number" required />

  <!-- Wrap buttons in a flex container -->
  <div class="button-row">
    <button type="submit">Submit Booking</button>
    <button type="button" class="pay" onclick="showPaymentPopup()">Pay here</button>
  </div>
</form>

  </div>
  <!-- Fake UPI Payment Popup -->
  <!-- Payment Popup -->
  <div class="booking-popup" id="paymentPopup">
    <button class="close-btn" onclick="hidePaymentPopup()">✖</button>
    <h3>Payment for <span id="paymentDestination"></span></h3>
    <p>Amount: ₹<span id="paymentAmount"></span></p>
    <form onsubmit="fakePaymentSuccess(event)">
      <input type="text" placeholder="Enter your UPI ID" required />
      <h5>Note : Payment request will be sent to your UPI platform</h5>
      <button type="submit">Make Payment</button>
    </form>
  </div>



  <footer>
    &copy; 2025 ElegantTravels. All rights reserved.
  </footer>

  <script>
    const packagePrices = {
      "Goa": 20000,
      "Ladakh": 25000,
      "Shimla": 18000,
      "Thailand": 41517,
      "America": 91167,
      "Japan": 82917,
      "South Korea": 66417,
      "Kerala": 22000,
      "Andaman": 30000,
      "Dubai": 57717,
      "Singapore": 49917,
      "Australia": 107667
    };

    function checkTravelSuggestion() {
      const destination = document.getElementById("destination").value;
      const travelDate = document.getElementById("travelDate").value;
      const resultMessage = document.getElementById("resultMessage");

      resultMessage.textContent = "";
      if (!destination || !travelDate) return;

      const monthName = new Date(travelDate).toLocaleString('default', {
        month: 'long'
      });

      const destinationData = {
        "Goa": ["November", "December", "January", "February", "March", "April"],
        "Ladakh": ["May", "June", "July", "August", "September", "October"],
        "Shimla": ["March", "April", "May", "June", "September", "October"],
        "Thailand": ["November", "December", "January", "February", "March", "April"],
        "America": ["May", "June", "July", "August", "September", "October"],
        "Japan": ["March", "April", "May", "October", "November", "December"],
        "South Korea": ["April", "May", "June", "September", "October", "November"],
        "Kerala": ["October", "November", "December", "January", "February", "March"],
        "Andaman": ["November", "December", "January", "February", "March", "April"],
        "Dubai": ["November", "December", "January", "February", "March", "April"],
        "Singapore": ["February", "March", "April", "July", "August", "September"],
        "Australia": ["November", "December", "January", "February", "March", "April"]
      };

      if (!destinationData[destination]?.includes(monthName)) {
        resultMessage.textContent = `ℹ️ ${destination} may not be ideal in ${monthName}. Try a better season!`;
      }
    }

    function showBookingPopup() {
      const popup = document.getElementById("bookingPopup");
      const overlay = document.getElementById("popupOverlay");

      const selectedDestination = document.getElementById("destination").value;
      const selectedDate = document.getElementById("date").value;

      document.getElementById("popupDestination").value = selectedDestination;
      document.getElementById("popupDate").value = selectedDate;

      popup.style.display = "block";
      overlay.style.display = "block";
    }


    function hideBookingPopup() {
      document.getElementById("bookingPopup").style.display = "none";
      document.getElementById("popupOverlay").style.display = "none";
    }
    const paymentPopup = document.getElementById("paymentPopup");

    document.querySelector(".pay").addEventListener("click", () => {
      paymentPopup.style.display = "block";
      document.getElementById("popupOverlay").style.display = "block";
    });

    function showPaymentPopup() {
      const selectedDestination = document.getElementById("popupDestination").value;
      if (!selectedDestination) {
        alert("Please select a destination first.");
        return;
      }

      const amount = packagePrices[selectedDestination];
      document.getElementById("paymentDestination").textContent = selectedDestination;
      document.getElementById("paymentAmount").textContent = amount;

      document.getElementById("paymentPopup").style.display = "block";
      document.getElementById("popupOverlay").style.display = "block";
    }


    function hidePaymentPopup() {
      document.getElementById("paymentPopup").style.display = "none";
      document.getElementById("popupOverlay").style.display = "none";
    }


    function fakePaymentSuccess(event) {
      event.preventDefault();
      alert("✅ Payment successful! Thank you for booking with us.");
      hidePaymentPopup();
      
    }
  </script>

</body>

</html>