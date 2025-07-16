<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Meet the Creators</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: #0d0d0d;
      font-family: 'Segoe UI', sans-serif;
      color: #ffffff;
    }

    h1 {
      text-align: center;
      font-size: 3rem;
      margin: 40px 0 20px;
      color: #ff007a;
      animation: pulseText 2s ease-in-out infinite;
    }

    @keyframes pulseText {
      0%, 100% {
        text-shadow: 0 0 10px #ff007a, 0 0 20px #ff007a;
      }
      50% {
        text-shadow: 0 0 20px #ff66a3, 0 0 40px #ff007a;
      }
    }

    .team-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      padding: 20px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .card {
      background: #1a1a1a;
      border-radius: 20px;
      padding: 30px 20px;
      width: 260px;
      text-align: center;
      position: relative;
      overflow: hidden;
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    .card::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle at center, #ff007a33, transparent 70%);
      transform: rotate(25deg);
      transition: opacity 0.5s;
      opacity: 0;
    }

    .card:hover::before {
      opacity: 1;
    }

    .card:hover {
      transform: translateY(-12px);
      box-shadow: 0 0 25px #ff007a55;
    }

    .card img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #ff007a;
      margin-bottom: 15px;
      transition: transform 0.3s;
    }

    .card:hover img {
      transform: scale(1.05);
    }

    .name {
      font-size: 1.4rem;
      font-weight: bold;
      color: #ffffff;
    }

    .role {
      font-size: 1rem;
      color: #ff007a;
      margin-bottom: 10px;
    }

    .bio {
      font-size: 0.9rem;
      color: #aaa;
      margin-bottom: 15px;
    }

    .socials a {
      margin: 0 8px;
      color: #ffffff;
      font-size: 1.2rem;
      transition: color 0.3s ease, transform 0.3s ease;
    }

    .socials a:hover {
      color: #ff007a;
      transform: scale(1.2);
    }

    @media (max-width: 768px) {
      .team-container {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
  <!-- Font Awesome for icons -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>

  <h1>Meet the Creators</h1>

  <div class="team-container">
    <div class="card">
      <img src="creator1.jpg" alt="Creator 1">
      <div class="name">Arnald</div>
      <div class="role">Frontend Developer</div>
      <div class="bio">Brings travel dreams to life through design and performance.</div>
      <div class="socials">
        <a href="#"><i class="fa-brands fa-linkedin"></i></a>
        <a href="#"><i class="fa-brands fa-github"></i></a>
        <a href="#"><i class="fa-brands fa-instagram"></i></a>
      </div>
    </div>

    <div class="card">
      <img src="creator2.jpg" alt="Creator 2">
      <div class="name">Gowtham</div>
      <div class="role">UI/UX Designer</div>
      <div class="bio">Crafts smooth user journeys and vibrant visuals.</div>
      <div class="socials">
        <a href="#"><i class="fa-brands fa-linkedin"></i></a>
        <a href="#"><i class="fa-brands fa-dribbble"></i></a>
        <a href="#"><i class="fa-brands fa-twitter"></i></a>
      </div>
    </div>

    <div class="card">
      <img src="creator3.jpg" alt="Creator 3">
      <div class="name">Imthiyas</div>
      <div class="role">Backend Developer</div>
      <div class="bio">Handles the engine behind your travel adventures.</div>
      <div class="socials">
        <a href="#"><i class="fa-brands fa-linkedin"></i></a>
        <a href="#"><i class="fa-brands fa-github"></i></a>
        <a href="#"><i class="fa-brands fa-facebook"></i></a>
      </div>
    </div>

    <div class="card">
      <img src="creator4.jpg" alt="Creator 4">
      <div class="name">Barani</div>
      <div class="role">Project Manager</div>
      <div class="bio">Ensures the project is on time, smooth, and perfect.</div>
      <div class="socials">
        <a href="#"><i class="fa-brands fa-linkedin"></i></a>
        <a href="#"><i class="fa-brands fa-instagram"></i></a>
        <a href="#"><i class="fa-brands fa-twitter"></i></a>
      </div>
    </div>
  </div>

</body>
</html>