<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>TravelGo | Home</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f5f5f5;
      color: #333;
    }

    header {
      position: relative;
      overflow: hidden;
      color: white;
      text-align: center;
      padding: 100px 20px;
    }

    #bg-video {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -1;
    }

    .header-content {
      position: relative;
      z-index: 1;
    }

    header h1 {
      font-size: 48px;
      margin-bottom: 10px;
    }

    header p {
      font-size: 20px;
    }

    nav {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-top: 30px;
      flex-wrap: wrap;
    }

    nav button {
      background: rgba(0, 0, 0, 0.6);
      color: white;
      padding: 12px 24px;
      border: none;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }

    nav button:hover {
      background: #27a027;
    }

    .top-left-buttons {
      position: absolute;
      top: 20px;
      left: 20px;
      z-index: 2;
      display: flex;
      gap: 15px;
    }

    .top-left-buttons button {
      background: rgba(0, 0, 0, 0.6);
      color: white;
      padding: 8px 16px;
      border: none;
      font-size: 14px;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }

    .top-left-buttons button:hover {
      background: #27a027;
    }

    .package-section {
      padding: 50px 20px;
      text-align: center;
    }

    .package-section h2 {
      margin-bottom: 30px;
      font-size: 32px;
    }

    .image-container {
      position: relative;
      width: 80%;
      height: 350px;
      margin: auto;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .animated-bg {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-size: cover;
      background-position: center;
      opacity: 1;
      transition: opacity 1s ease-in-out;
    }

    .fade-out {
      opacity: 0;
    }

    .plane {
      position: absolute;
      width: 80px;
      top: 70%;
      left: -100px;
      transform: rotate(10deg);
      opacity: 0;
      z-index: 2;
    }

    .fly-curve {
      animation: curveFly 3s ease-in-out forwards;
    }

    @keyframes curveFly {
      0% {
        left: -100px;
        top: 70%;
        opacity: 1;
      }
      50% {
        top: 40%;
        opacity: 1;
      }
      100% {
        left: 100%;
        top: 20%;
        opacity: 0;
      }
    }

    .facilities-section {
      background: grey;
      padding: 50px 20px;
      text-align: center;
    }

    .facilities-section h2 {
      font-size: 30px;
      margin-bottom: 40px;
      color:black;
    }

    .facilities-list {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 40px;
      max-width: 1000px;
      margin: auto;
    }

    .facility {
      flex: 1 1 250px;
      background: #f0f9f0;
      padding: 30px 20px;
      border-radius: 12px;
      width: 33.33%;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      text-align: center;
    }

    .facility p {
      font-size: 16px;
      color: #333;
    }

    footer {
      text-align: center;
      padding: 20px;
      background: #162E3F;
      color: white;
    }

    @media (max-width: 768px) {
      header h1 {
        font-size: 36px;
      }

      .image-container {
        width: 95%;
        height: 250px;
      }

      .plane {
        width: 60px;
      }
      /* .driver{
        width: 10px;

      } */
    }
  </style>
</head>
<body>

<header>
  <video autoplay muted loop playsinline id="bg-video">
    <source src="home_header_vedio.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>

 <div class="top-left-buttons">
  <?php if (isset($_SESSION['email'])): ?>
    <button onclick="location.href='login.php'">Logout</button>
  <?php else: ?>
    <button onclick="location.href='login.php'">Login</button>
  <?php endif; ?>
  <button onclick="location.href='reservations.php'">Reservations</button>
</div>
<!-- 
Hello -->
  <div class="header-content">
    <h1>Welcome to ElegantTravels</h1>
    <p>Your gateway to amazing travel experiences</p>
    <nav>
      <button onclick="location.href='hotel_reserve.php'">Book a Room</button>
      <button onclick="location.href='package.php'">View Packages</button>
      <button onclick="location.href='contact.php'">Contact Us</button>
    </nav>\
    
  </div>
</header>

<section class="package-section">
  <h2>Explore Our Destinations</h2>
  <div class="image-container">
    <div class="animated-bg" id="bg"></div>
    <img src="plane_animation_home.png" alt="Aeroplane" class="plane" id="plane">
  </div>

  <p style="margin-top: 30px; font-size: 18px; max-width: 800px; margin: auto; line-height: 1.6;">
    Discover the world with ElegantTravels — from serene beaches and bustling cities to breathtaking landscapes and cultural landmarks. 
    Our thoughtfully curated travel packages ensure a seamless and memorable journey, tailored to your preferences. 
    Whether you're seeking adventure, relaxation, or exploration, we have the perfect destination waiting for you.
  </p>
</section>

<section class="facilities-section">
  <h2>Facilities Provided in Our Packages</h2>
  <div class="facilities-list">
    <div class="facility">
      <div style="font-size: 48px;"><img  src="https://smactingdrivers.com/images/taxi-driver.png" width="250"></div>
      <p>Cab service with a dedicated driver for the entire trip</p>
    </div>
    <div class="facility">
      <div style="font-size: 48px;"><img src="https://blog.swiggy.com/wp-content/uploads/2024/02/Masala-Dosa-1024x538.jpg" width="250"></div>
      <p>Delicious food provided throughout the journey</p>
    </div>
    <div class="facility">
      <div style="font-size: 48px;"><img src="https://t4.ftcdn.net/jpg/05/25/99/07/360_F_525990766_OKktXosEFG9McFRUNxHgpEYaundbL4N8.jpg" width="200"></div>
      <p>Experienced guide to help you explore every location</p>
    </div>
  </div>
</section>

<footer>
  &copy; 2025 TravelBooker. All rights reserved.
</footer>

<script>
  const bg = document.getElementById('bg');
  const plane = document.getElementById('plane');

  const images = [
    'goa.jpeg',
    'home_america.png',
    'southkorea.jpg',
    'dubai.jpg',
    'home_singapore.jpg'
  ];

  let index = 0;

  function changeBackground() {
    plane.classList.remove('fly-curve');
    void plane.offsetWidth; // force reflow
    plane.classList.add('fly-curve');

    bg.classList.add('fade-out');

    setTimeout(() => {
      bg.style.backgroundImage = `url(${images[index]})`;
      bg.classList.remove('fade-out');
      index = (index + 1) % images.length;
    }, 800);
  }

  setInterval(changeBackground, 5000);
  changeBackground();
</script>

</body>
</html>
