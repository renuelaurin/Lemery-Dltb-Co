<?php 
include("connection.php");
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bus Schedule - Lemery DLTB Co</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: white;
  color: black;
  overflow-x: hidden;
}

/* NAVBAR (same style) */
.navbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: black;
  color: red;
  padding: 10px 20px;
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 10;
  box-shadow: 0 2px 6px rgba(0,0,0,0.3);
}
.nav-left { 
  display: flex; 
  align-items: center; 
  gap: 15px;
 }
.menu-btn {
  background: gray;
   color: white;
    border: none;
  font-size: 24px;
   cursor: pointer; 
   border-radius: 8px;
  padding: 5px 10px; 
  transition: background 0.3s;
}
.menu-btn:hover { 
  background: #b71c1c;
 }
.logo {
    font-weight: bold;
    font-size: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.logo img {
    width: 45px;
    height: 45px;
    object-fit: contain;
    border-radius: 10px;
    background: black;
    padding: 4px;
    box-shadow: 0 0 8px rgba(255,0,0,0.4);
}
.search-box {
  flex: 1; 
  max-width: 400px; 
  display: flex; 
  align-items: center;
  background: white;
   border-radius: 25px;
   
   padding: 5px 10px; margin-left: auto;
}
.search-box input {
  border: none;
   outline: none; 
   flex: 1;
    padding: 8px;
     border-radius: 25px;
}
.search-box button {
  background: none;
   border: none; 
   font-size: 18px; 
   cursor: pointer;
}

/* SIDEBAR */
.sidebar {
  position: fixed;
  top: 55px;
  left: -220px;
  width: 250px;
  height: 85%;
  background: rgba(0,0,0,0.96);
  color: white;
  padding: 25px 20px;
  border-radius: 0 20px 20px 0;
  box-shadow: 3px 0 20px rgba(0,0,0,0.7);
  backdrop-filter: blur(8px);
  transition: all 0.4s ease;
  z-index: 11;
  transform: translateX(-40px);
}
.sidebar.active { transform: translateX(0); left: 0; }
.sidebar:not(.active) .logo,
.sidebar:not(.active) h3,
.sidebar:not(.active) .nav-links,
.sidebar:not(.active) .logout-btn {
   opacity: 0;
    pointer-events: none; 
  }
.sidebar.active .logo,
.sidebar.active h3,
.sidebar.active .nav-links,
.sidebar.active .logout-btn {
   opacity: 1;
    pointer-events: auto; }
.nav-links {
   list-style: none;
    padding: 0; 
    margin: 0; }
.nav-links li {
   margin-bottom: 20px; }
.nav-links a {
  display: flex; align-items: center; gap: 10px;
  color: white; text-decoration: none; font-weight: 600;
  padding: 12px 18px; border-radius: 12px;
  background: rgba(255,255,255,0.05);
  box-shadow: 0 4px 10px rgba(0,0,0,0.3);
  backdrop-filter: blur(8px);
  transition: all 0.3s ease;
}
.nav-links a:hover {
  background: rgba(230,57,70,0.8);
  box-shadow: 0 0 15px rgba(230,57,70,0.9);
  transform: translateX(5px);
}
.nav-links a.active {
    background: rgba(230, 57, 70, 0.9);
    box-shadow: 0 0 15px rgba(230, 57, 70, 0.9);
}
.sidebar .logout-btn {
  position: absolute;
  bottom: 80px;
  left: 20px;
  right: 20px;
  background: linear-gradient(135deg,#ff3b3b,#b30000);
  color: white;
  text-align: center;
  padding: 14px;
  border-radius: 12px;
  text-decoration: none;
  font-weight: bold;
  box-shadow: 0 0 15px rgba(255,0,0,0.5);
}

/* MAIN SECTION */
.main-section {
  margin-top: 100px;
  padding: 60px 20px;
  text-align: center;
  position: relative;
  overflow: hidden;
}
.main-section h1 {
  color: #e63946;
  font-size: 2.5rem;
  margin-bottom: 10px;
  animation: fadeInDown 1s ease forwards;
}
.main-section p {
  font-size: 1.1rem;
  color: #333;
  max-width: 700px;
  margin: 0 auto 50px;
  animation: fadeIn 2s ease forwards;
}

/* MOVING BUS IMAGE */
.bus-img {
  width: 180px;
  position: absolute;
  bottom: 20px;
  left: -200px;
  animation: moveBus 15s linear infinite;
}
@keyframes moveBus {
  0% { left: -200px; }
  50% { left: 50%; transform: translateX(-50%) scale(1.1); }
  100% { left: 120%; }
}

/* SCHEDULE TABLE */
.schedule-table {
  width: 90%;
  max-width: 1000px;
  margin: 0 auto 50px auto;
  border-collapse: collapse;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 0 25px rgba(0,0,0,0.3);
  animation: fadeIn 1.5s ease forwards;
}
.schedule-table th, .schedule-table td {
  padding: 15px;
  text-align: center;
}
.schedule-table th {
  background: #e63946;
  color: white;
  text-transform: uppercase;
  font-size: 15px;
}
.schedule-table tr:nth-child(even) { background: #f8f8f8; }
.schedule-table tr:hover {
  background: #ffe5e5;
  transform: scale(1.01);
  transition: 0.3s;
}

/* ROUTE CARDS */
.route-cards {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 25px;
  padding: 30px;
}
.route-card {
  width: 260px;
  background: white;
  padding: 20px;
  border-radius: 15px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.2);
  text-align: center;
  animation: slideUp 1s ease forwards;
  transition: transform 0.3s, box-shadow 0.3s;
}
.route-card:hover {
  transform: translateY(-10px) scale(1.05);
  box-shadow: 0 0 25px rgba(255,0,0,0.5);
}
.route-card i {
  font-size: 40px;
  color: #e63946;
  margin-bottom: 10px;
}

/* FEATURED ROUTES SECTION */
.featured {
  background: #fff5f5;
  padding: 60px 20px;
  text-align: center;
}
.featured h2 {
  color: #e63946;
  font-size: 2rem;
  margin-bottom: 20px;
  animation: fadeInDown 1s ease forwards;
}
.featured .card-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 30px;
}
.feature-card {
  background: white;
  width: 280px;
  border-radius: 15px;
  box-shadow: 0 0 20px rgba(0,0,0,0.2);
  overflow: hidden;
  transition: transform 0.3s ease;
}
.feature-card:hover { transform: translateY(-10px); }
.feature-card img {
  width: 100%; height: 180px; object-fit: cover;
  transition: transform 0.4s;
}
.feature-card:hover img { transform: scale(1.1); }
.feature-card h4 { margin: 15px 0 5px; color: #e63946; }
.feature-card p { padding: 0 10px 20px; color: #555; }

/* TRAVEL TIPS */
.travel-tips {
  padding: 60px 20px;
  text-align: center;
  background: linear-gradient(135deg, #fff, #ffe5e5);
}
.travel-tips h2 { color: #e63946; font-size: 2rem; margin-bottom: 30px; }
.tips-container {
  display: flex; flex-wrap: wrap; justify-content: center; gap: 25px;
}
.tip {
  background: white;
  border-radius: 12px;
  box-shadow: 0 0 15px rgba(0,0,0,0.1);
  padding: 20px;
  width: 250px;
  transition: all 0.3s;
}
.tip:hover {
  transform: translateY(-8px);
  box-shadow: 0 0 25px rgba(230,57,70,0.4);
}

/* FOOTER */
.footer {
  background: #111;
  color: white;
  padding: 50px 20px 20px;
  font-family: 'Poppins', sans-serif;
  margin-top: 80px;
  box-shadow: 0 -4px 15px rgba(0,0,0,0.4);
}
.footer-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 40px;
  max-width: 1200px;
  margin: auto;
}
.footer-section h3, .footer-section h4 {
  color: #e63946;
  margin-bottom: 15px;
}
.footer-section ul { list-style: none; padding: 0; }
.footer-section ul li a {
  color: #ddd;
  text-decoration: none;
  transition: 0.3s;
}
.footer-section ul li a:hover { color: #e63946; }
.footer-bottom {
  text-align: center;
  margin-top: 40px;
  border-top: 1px solid rgba(255,255,255,0.1);
  padding-top: 15px;
  font-size: 13px;
  color: #ccc;
}

/* Animations */
@keyframes fadeIn { from {opacity: 0;} to {opacity: 1;} }
@keyframes fadeInDown { from {opacity: 0; transform: translateY(-30px);} to {opacity: 1; transform: translateY(0);} }
@keyframes slideUp { from {opacity: 0; transform: translateY(30px);} to {opacity: 1; transform: translateY(0);} }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-left">
    <button class="menu-btn" onclick="toggleSidebar()">☰</button>
    <div class="logo">
    <img src="buss.png" alt="Logo">
    <span>Lemery DLTB Co</span>
</div>
  </div>
  <div class="search-box">
    <input type="text" placeholder="Search routes...">
    <button><i class="fa-solid fa-magnifying-glass"></i></button>
  </div>
</nav>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
 <div class="logo">
    <img src="buss.png" alt="Logo">
    <span>Lemery DLTB Co</span>
</div>
 
  <ul class="nav-links">
    <li><a href="bushome.php"><i class="fa-solid fa-house"></i>  Home</a></li>
        <li><a href="about.php"><i class="fa-solid fa-circle-info"></i>  About</a></li>
          <li><a href="#"class="active"><i class="fa-solid fa-clock"></i>  Schedule</a></li>
        <li><a href="contact.php"><i class="fa-solid fa-envelope"></i>  Contact / Message</a></li>
        <li><a href="booking.php"><i class="fa-solid fa-ticket"></i>   Booking / Ticketing</a></li>
        <?php if(isset($_SESSION['username'])): ?>
            <li><a href="#" onclick="toggleProfile()"> <i class="fa-solid fa-user"></i>    Profile</a></li>
            <a href="logout.php" class="logout-btn"> <i class="fa-solid fa-right-from-bracket"></i>Logout</a>
        <?php endif; ?>
  </ul>
</div>

<!-- MAIN -->
<section class="main-section">
  <h1>Bus Schedule</h1>
  <p>Find your preferred Lemery DLTB Co. route and departure time below.</p>

  <img src="buss.png" class="bus-img" alt="bus animation">

  <table class="schedule-table">
    <tr><th>Route</th><th>Departure</th><th>Arrival</th><th>Bus Type</th><th>Fare</th></tr>
    <tr><td>Lemery - Cubao</td><td>5:00 AM</td><td>9:00 AM</td><td>Aircon</td><td>₱450</td></tr>
    <tr><td>Lemery - Pasay</td><td>6:00 AM</td><td>10:30 AM</td><td>Deluxe</td><td>₱500</td></tr>
    <tr><td>Lemery - Alabang</td><td>8:00 AM</td><td>12:00 PM</td><td>Regular</td><td>₱420</td></tr>
    <tr><td>Lemery - Batangas City</td><td>9:30 AM</td><td>11:30 AM</td><td>Aircon</td><td>₱200</td></tr>
    
  </table>

  <div class="route-cards">
    <div class="route-card"><i class="fa-solid fa-bus"></i><h4>Express Trips</h4><p>Non-stop routes for faster travel from Lemery to Metro Manila.</p></div>
    <div class="route-card"><i class="fa-solid fa-clock"></i><h4>Hourly Departures</h4><p>Enjoy frequent departures daily to fit your schedule.</p></div>
    <div class="route-card"><i class="fa-solid fa-ticket"></i><h4>Affordable Fares</h4><p>Competitive pricing with quality service and comfort.</p></div>
    <div class="route-card"><i class="fa-solid fa-user-tie"></i><h4>Professional Drivers</h4><p>Driven safely by trained, courteous professionals.</p></div>
  </div>
</section>

<!-- FEATURED ROUTES -->
<section class="featured">
  <h2>Featured Routes</h2>
  <div class="card-container">
    <div class="feature-card"><img src="cu.jfif"><h4>Lemery to Cubao</h4><p>Fastest connection to the heart of Metro Manila.</p></div>
    <div class="feature-card"><img src="p.jpg"><h4>Lemery to Pasay</h4><p>Direct service to Pasay terminals — comfort and convenience.</p></div>
    <div class="feature-card"><img src="b.jfif"><h4>Lemery to Batangas</h4><p>Short provincial route with scenic views along the way.</p></div>
  </div>
</section>

<!-- TRAVEL TIPS -->
<section class="travel-tips">
  <h2>Travel Tips for Your Next Trip</h2>
  <div class="tips-container">
    <div class="tip"><i class="fa-solid fa-suitcase"></i><h4>Pack Light</h4><p>Keep your luggage minimal for easier boarding and comfort.</p></div>
    <div class="tip"><i class="fa-solid fa-clock"></i><h4>Arrive Early</h4><p>Be at the terminal at least 30 minutes before departure.</p></div>
    <div class="tip"><i class="fa-solid fa-bottle-water"></i><h4>Stay Hydrated</h4><p>Bring water and snacks for long-distance trips.</p></div>
    <div class="tip"><i class="fa-solid fa-id-card"></i><h4>Bring Valid ID</h4><p>Always carry identification for security checks.</p></div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="footer-container">
    <div class="footer-section about">
      <h3><i class="fa-solid fa-bus"></i> Lemery DLTB Co</h3>
      <p>Your trusted travel companion across the Philippines.  
      Book your bus tickets easily and travel comfortably with safety and reliability in mind. 🚍</p>
    </div>
     <div class="footer-section links">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="schedule.php">Schedule</a></li>
        <li><a href="booking.php">Booking</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </div>

    <div class="footer-section contact">
      <h4>Contact Us</h4>
      <p><i class="fa-solid fa-location-dot"></i> Lemery, Batangas, Philippines</p>
      <p><i class="fa-solid fa-phone"></i> +63 912 345 6789</p>
      <p><i class="fa-solid fa-envelope"></i> support@lemerydltbco.com</p>
    </div>

    <div class="footer-section social">
      <h4>Follow Us</h4>
      <div class="social-icons">
        <a href="#"><i class="fa-brands fa-facebook"></i></a>
        <a href="#"><i class="fa-brands fa-instagram"></i></a>
        <a href="#"><i class="fa-brands fa-twitter"></i></a>
        <a href="#"><i class="fa-brands fa-tiktok"></i></a>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© 2025 Lemery DLTB Co | Designed for safe and comfortable travel</p>
  </div>
</footer>

<script>
function toggleSidebar() {
  document.getElementById("sidebar").classList.toggle("active");
}
</script>

</body>
</html>

