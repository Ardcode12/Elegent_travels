<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Travel Explorer</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #eef1f4;
      display: flex;
      flex-direction: column;
    }

    header {
      background: url('pakage_header.webp') center/cover no-repeat;
      color: black;
      padding: 20px;
      text-align: center;
    }

    main {
      display: flex;
      flex-grow: 1;
    }

    .sidebar {
      background-color: white;
      padding: 20px;
      width: 300px;
      box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
      display: flex;
      flex-direction: column;
    }

    .sidebar h3 {
      margin-top: 20px;
      font-size: 16px;
      border-bottom: 1px solid #ccc;
      padding-bottom: 5px;
    }

    .sidebar input,
    .sidebar button {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      font-size: 14px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    .sidebar button {
      background-color: black;
      color: white;
      font-weight: bold;
      border: none;
      cursor: pointer;
    }

    .sidebar button:hover {
      background-color: grey;
    }

    .content {
      flex-grow: 1;
      padding: 20px;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(1, 1fr);
      gap: 20px;
    }

    @media (min-width: 600px) {
      .grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (min-width: 900px) {
      .grid {
        grid-template-columns: repeat(3, 1fr);
      }
    }

    .card {
      perspective: 1000px;
    }

    .card-inner {
      position: relative;
      width: 100%;
      height: 300px;
      transform-style: preserve-3d;
      transition: transform 0.6s;
    }

    .card:hover .card-inner {
      transform: rotateY(180deg);
    }

    .card-front,
    .card-back {
      position: absolute;
      width: 100%;
      height: 100%;
      backface-visibility: hidden;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .card-front {
      color: white;
      background-color: black;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    .card-front img {
      width: 100%;
      height: 80%;
      object-fit: cover;
    }

    .card-front h3 {
      margin: 10px;
      font-size: 16px;
    }

    .card-back {
      background-color: black;
      color: white;
      transform: rotateY(180deg);
      padding: 15px;
    }

    .card-back h3 {
      margin-top: 0;
    }

    .card-back p {
      margin: 5px 0;
      font-size: 14px;
    }

    .price {
      font-weight: bold;
      color: #2e7d32;
    }

    #recommendationResult {
      padding: 10px;
      background-color: #f0f0f0;
      border-radius: 5px;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <header>
    <h1>Elegant Travels</h1>
    <p>Find your perfect getaway</p>
  </header>

  <main>
    <aside class="sidebar">
      <button onclick="window.location.replace('home.php');">Home</button>
      <button onclick="window.location.replace('book.php');">Book Now</button>

      <h3>🔍 Search Packages</h3>
      <input type="text" id="packageNameInput" placeholder="Package Name" />
      <button onclick="filterPackages()">Search</button>

      <h3> SMART Package Recommender</h3>
      <input type="number" id="budgetInput" placeholder="Total Budget (₹)" />
      <input type="number" id="peopleInput" placeholder="No. of People" />
      <input type="number" id="recommendDaysInput" placeholder="Max Days" />
      <button onclick="recommendPackage()">Recommend</button>
      <div id="recommendationResult"></div>
    </aside>

    <section class="content">
      <div id="packagesContainer" class="grid"></div>
    </section>
  </main>

  <script>
    const packages = [
      { name: "Goa", days: 3, price: "₹20,000", image: "goa.jpeg", description: "Chill on beaches and enjoy nightlife." },
      { name: "Ladakh", days: 6, price: "₹25,000", image: "ladak.jpeg", description: "Explore cold deserts and monasteries." },
      { name: "Shimla", days: 4, price: "₹ 18,000", image: "simla.jpg", description: "Relax in the queen of hills." },
      { name: "Thailand", days: 5, price: "₹41,517", image: "thailand.jpg", description: "Enjoy exotic beaches and culture." },
      { name: "America", days: 10, price: "₹91,167", image: "america.jpg", description: "Explore major cities and landmarks." },
      { name: "Japan", days: 8, price: "₹82,917", image: "japan.jpeg", description: "Experience traditions and technology." },
      { name: "South Korea", days: 7, price: "₹66,417", image: "southkorea.jpg", description: "Discover K-pop and ancient palaces." },
      { name: "Kerala", days: 5, price: "₹22,000", image: "kerala.jpeg", description: "Cruise through peaceful backwaters." },
      { name: "Andaman", days: 4, price: "₹30000", image: "andaman.jpg", description: "Island paradise with coral reefs." },
      { name: "Dubai", days: 5, price: "₹57,717", image: "dubai.jpg", description: "Luxury shopping and desert safaris." },
      { name: "Singapore", days: 4, price: "₹49,917", image: "singapore.jpg", description: "City of gardens and modern life." },
      { name: "Australia", days: 9, price: "₹1,07,667", image: "australia.jpg", description: "Explore beaches, reefs, and cities." }
    ];

    function displayPackages(list) {
      const container = document.getElementById('packagesContainer');
      container.innerHTML = '';
      list.forEach(pkg => {
        const card = document.createElement('div');
        card.className = 'card';
        card.innerHTML = `
          <div class="card-inner">
            <div class="card-front">
              <img src="${pkg.image}" alt="${pkg.name}" />
              <h3>${pkg.name}</h3>
            </div>
            <div class="card-back">
              <h3>${pkg.name}</h3>
              <p>${pkg.description}</p>
              <p>Duration: ${pkg.days} days</p>
              <p class="price">Price: ${pkg.price}</p>
            </div>
          </div>
        `;
        container.appendChild(card);
      });
    }

    function filterPackages() {
      const name = document.getElementById('packageNameInput').value.toLowerCase();
      const filtered = packages.filter(p =>
        p.name.toLowerCase().includes(name) 
      );
      displayPackages(filtered);
    }

    function recommendPackage() {
      const budget = parseInt(document.getElementById('budgetInput').value, 10);
      const people = parseInt(document.getElementById('peopleInput').value, 10);
      const maxDays = parseInt(document.getElementById('recommendDaysInput').value, 10);
      const result = document.getElementById('recommendationResult');

      if (isNaN(budget) || isNaN(people) || isNaN(maxDays)) {
        result.textContent = "Please fill in all recommendation fields.";
        return;
      }

      const recommended = packages
        .map(pkg => {
          const pricePerPerson = parseInt(pkg.price.replace(/[₹,]/g, ''));
          const totalPrice = pricePerPerson * people;
          return { ...pkg, totalPrice, pricePerPerson };
        })
        .filter(pkg =>
          pkg.days <= maxDays &&
          pkg.totalPrice <= budget
        )
        .sort((a, b) => b.totalPrice - a.totalPrice);

      if (recommended.length > 0) {
        const top2 = recommended.slice(0, 2);
        result.innerHTML = top2.map(pkg => `
          <div style="margin-bottom: 10px; padding: 10px; background: white; border-radius: 5px; box-shadow: 0 0 5px rgba(0,0,0,0.1);">
            ✅ <strong>${pkg.name}</strong><br>
            💰 ₹<strong>${pkg.pricePerPerson}</strong> per person<br>
            📆 ${pkg.days} days<br>
            🧍 Total for ${people} person(s): ₹${pkg.totalPrice}
          </div>
        `).join('');
      } else {
        result.textContent = "❌ No suitable package found based on your inputs.";
      }
    }

    displayPackages(packages);
  </script>
</body>
</html>
