<?php 
include("connection.php");
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About | Lemery DLTB Co</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* === BODY === */

body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    height:100%;
    color: #222222;
    overflow-x: hidden;
    background-color:#F5F5F5;
    

}

.search-bar {
  display: flex;
  align-items: center;
  background: white;
  border-radius: 25px;
  padding: 4px 10px;
  margin: 0 30px;
  width: 300px;
}

.search-bar input {
  border: none;
  outline: none;
  background: transparent;
  padding: 6px 10px;
  flex: 1;
  font-size: 15px;
}

.search-bar button {
  border: none;
  background: #e63946;
  color: white;
  border-radius: 50%;
  width: 32px;
  height: 32px;
  cursor: pointer;
  transition: 0.3s;
}

.search-bar button:hover {
  background: #ff4d5a;
  transform: scale(1.1);
}


.navbar {
  display: flex;
  align-items: center;
  justify-content: flex-start; /* <-- from space-between or end → to flex-start */
  background: #D32F2F;
  color: white;
  padding: 10px 30px;
  position: fixed;
  width: 100%;
  top: 0;
  left: 0;
  z-index: 10;
  box-shadow: 0 2px 6px rgba(0,0,0,0.3);
  gap: 40px; /* spacing between logo, search bar, and nav links */
}

.logo {
  display: flex;
  align-items: center;
  gap: 10px;
  font-weight: bold;
  font-size: 20px;
  color: white ;
}

.logo img {
  width: 45px;
  height: 45px;
  border-radius: 8px;
  background: #D32F2F;
  padding: 4px;
}

.nav-links {
  display: flex;
  align-items: center;
  list-style: none;
  gap: 25px;
  margin: 0;
  padding: 0;
}

.nav-links li a {
  color: white;
  text-decoration: none;
  font-weight: 500;
  padding: 8px 14px;
  border-radius: 6px;
  transition: 0.3s;
}

.nav-links li a:hover,
.nav-links li a.active {
  background:#ffffff;
  color: #d62828;
  box-shadow: 0 0 10px rgba(230,57,70,0.7);
}

.logout-btn {
  background: #FF6B6B;
  color: #ffffff;
  padding: 8px 16px;
  border-radius: 8px;
  font-weight: bold;
  transition: 0.3s;
  margin-left: auto; 
}

.logout-btn:hover {
  background: #ff5555;
  transform: scale(1.05);
  box-shadow: 0 0 10px rgba(255,50,50,0.6);
}


/* === ANIMATIONS === */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(40px); }
  to { opacity: 1; transform: translateY(0); }
}
.fade-up { opacity: 0; transform: translateY(40px); transition: 1s ease; }
.fade-up.show { opacity: 1; transform: translateY(0); }

/* === ABOUT CONTENT === */
.about-container {
    max-width: 1100px;
    margin: 130px auto 60px auto;
    padding: 20px;
}
.about-header {
    text-align: center;
    margin-bottom: 40px;
}
.about-header h1 {
    color: #e63946;
    font-size: 38px;
    margin-bottom: 10px;
    animation: fadeUp 1s ease;
}
.about-header p {
    max-width: 700px;
    margin: 0 auto;
    color: #333;
    line-height: 1.6;
    animation: fadeUp 1.2s ease;
}
.about-section {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(300px,1fr));
    gap: 40px;
    align-items: center;
    margin-top: 40px;
}
.about-section img {
    width: 100%;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.3);
    animation: fadeUp 1.5s ease;
}
.about-text h2 {
    color: #e63946;
    margin-bottom: 10px;
}
.about-text p {
    line-height: 1.6;
    color: #333;
}

/* === CORE VALUES === */
.values-section {
    margin-top: 60px;
    text-align: center;
}
.values-section h2 {
    color: #e63946;
    margin-bottom: 20px;
    font-size: 30px;
}
.values-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(250px,1fr));
    gap: 25px;
    margin-top: 20px;
}
.value-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    padding: 25px;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}
.value-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}
.value-card i {
    font-size: 40px;
    color: #e63946;
    margin-bottom: 10px;
}

/* === WHY CHOOSE US === */
.choose-section {
    text-align: center;
    margin-top: 80px;
}
.choose-section h2 {
    color: #e63946;
    font-size: 30px;
}
.choose-cards {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
    margin-top: 30px;
}
.choose-card {
    width: 280px;
    padding: 20px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    transition: transform 0.3s ease;
}
.choose-card:hover { transform: scale(1.05); }
.choose-card i {
    color: #e63946;
    font-size: 35px;
    margin-bottom: 10px;
}

/* === TEAM SECTION === */
.team-section {
    margin-top: 80px;
    text-align: center;
}
.team-section h2 {
    color: #e63946;
    font-size: 30px;
    margin-bottom: 30px;
}
.team-container {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(200px,1fr));
    gap: 25px;
}
.team-card {
    background: white;
    border-radius: 15px;
    padding: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    transition: transform 0.3s;
}
.team-card:hover { transform: translateY(-10px); }
.team-card img {
    width: 100%;
    border-radius: 15px;
    height: 200px;
    object-fit: cover;
}
.team-card h3 { margin: 10px 0 5px; color: #e63946; }
.team-card p { font-size: 14px; color: #555; }

/* === MAP SECTION === */
.map-section {
    margin-top: 80px;
    text-align: center;
}
.map-section h2 {
    color: #e63946;
    font-size: 28px;
    margin-bottom: 15px;
}
.map-section iframe {
    width: 100%;
    height: 450px;
    border: none;
    border-radius: 20px;
    box-shadow: 0 0 25px rgba(0,0,0,0.3);
}

.footer {
  background: linear-gradient(135deg, #B71C1C, #D32F2F);
  color: #fff;
  padding: 60px 20px 25px;
  font-family: 'Poppins', sans-serif;
  position: relative;
  margin-top: 100px;
  box-shadow: 0 -5px 25px rgba(0, 0, 0, 0.4);
  border-top: 4px solid #ff5555;
}

.footer-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 50px;
  max-width: 1200px;
  margin: auto;
  text-align: left;
}

.footer-section h3, 
.footer-section h4 {
  color: #fff;
  margin-bottom: 18px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
  position: relative;
}

.footer-section h3::after,
.footer-section h4::after {
  content: '';
  display: block;
  width: 50px;
  height: 3px;
  background: #FFB4B4;
  margin-top: 6px;
  border-radius: 3px;
}

.footer-section p,
.footer-section li {
  font-size: 14px;
  line-height: 1.8;
  color: #eee;
}

.footer-section.about p {
  text-align: justify;
  color: #f8f8f8;
}

.footer-section ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.footer-section ul li {
  margin-bottom: 12px;
}

.footer-section ul li a {
  color: #ffdddd;
  text-decoration: none;
  transition: 0.3s;
  display: inline-block;
}

.footer-section ul li a:hover {
  color: #fff;
  transform: translateX(6px);
  text-shadow: 0 0 8px rgba(255,255,255,0.6);
}

.footer-section.contact p i {
  color: #FFB4B4;
  margin-right: 10px;
  font-size: 16px;
}

.footer-section.social .social-icons {
  display: flex;
  gap: 15px;
  margin-top: 12px;
}

.footer-section.social .social-icons a {
  color: #fff;
  background: rgba(255,255,255,0.15);
  width: 38px;
  height: 38px;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 50%;
  font-size: 18px;
  transition: 0.3s;
  box-shadow: 0 0 10px rgba(0,0,0,0.3);
}

.footer-section.social .social-icons a:hover {
  background: #fff;
  color: #D32F2F;
  transform: translateY(-4px);
  box-shadow: 0 0 20px rgba(255,255,255,0.6);
}

.footer-bottom {
  text-align: center;
  margin-top: 45px;
  border-top: 1px solid rgba(255,255,255,0.2);
  padding-top: 20px;
  font-size: 13px;
  color: #f5f5f5;
  letter-spacing: 0.5px;
}

.footer-bottom p {
  margin: 0;
  opacity: 0.9;
}

@media (max-width: 768px) {
  .footer-container {
    text-align: center;
  }

  .footer-section.social .social-icons {
    justify-content: center;
  }

  .footer-section h3::after,
  .footer-section h4::after {
    margin: 6px auto 0;
  }
}


@media (max-width: 768px) {
    .footer-container {
        text-align: center;
    }
    .footer-section.social .social-icons {
        justify-content: center;
    }
}
</style>
</head>
<body>

<nav class="navbar">
  <div class="nav-left">
    <div class="logo">
      <img src="buss.png" alt="Logo">
      <span>Lemery DLTB Co</span>
    </div>
  </div>

  <form class="search-bar" action="search.php" method="GET">
    <input type="text" name="query" placeholder="Search trips, routes..." required>
    <button type="submit"><i class="fas fa-search"></i></button>
  </form>

  <ul class="nav-links">
    <li><a href="bushome.php">Home</a></li>
    <li><a href="#" class="active">About</a></li>
    <li><a href="schedule.php">Schedule</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="booking.php">Booking</a></li>

    <?php if(isset($_SESSION['username'])): ?>
      
      <li><a href="logout.php" class="logout-btn">Logout</a></li>
    <?php else: ?>
      
    <?php endif; ?>
  </ul>
</nav>

<!-- MAIN CONTENT -->
<section class="about-container">
    <div class="about-header fade-up">
        <h1>About Lemery DLTB Co</h1>
        <p>DLTB Co. Lemery is part of the well-known DLTB Group, providing safe and comfortable bus rides from Lemery to key destinations across the Philippines. We are committed to ensuring every passenger enjoys a smooth, reliable, and convenient travel experience.</p>
    </div>

    <div class="about-section fade-up">
        <img src="buss.png" alt="DLTB Bus">
        <div class="about-text">
            <h2>Our Mission</h2>
            <p>To connect communities through safe, affordable, and efficient transport services while maintaining the highest standards of customer satisfaction and reliability.</p>
            <h2>Our Vision</h2>
            <p>To be the leading land transport company in Southern Luzon, known for innovation, safety, and excellent service.</p>
            <h2>Our Story</h2>
            <p>Established as part of the Del Monte Land Transport Bus Company network, Lemery DLTB Co. continues a proud tradition of serving Filipino travelers with dedication, comfort, and care.</p>
        </div>
    </div>

    <!-- CORE VALUES -->
    <div class="values-section fade-up">
        <h2>Our Core Values</h2>
        <div class="values-cards">
            <div class="value-card"><i class="fa-solid fa-shield-halved"></i><h3>Safety</h3><p>Passenger safety is our top priority in every trip we take.</p></div>
            <div class="value-card"><i class="fa-solid fa-users"></i><h3>Service</h3><p>We provide quality service and hospitality every step of the way.</p></div>
            <div class="value-card"><i class="fa-solid fa-clock"></i><h3>Reliability</h3><p>We are punctual, dependable, and committed to consistent schedules.</p></div>
            <div class="value-card"><i class="fa-solid fa-heart"></i><h3>Care</h3><p>We treat every passenger like family — with kindness and respect.</p></div>
        </div>
    </div>

    <!-- WHY CHOOSE US -->
    <div class="choose-section fade-up">
        <h2>Why Choose Lemery DLTB Co?</h2>
        <div class="choose-cards">
            <div class="choose-card"><i class="fa-solid fa-wifi"></i><h3>Free Wi-Fi</h3><p>Stay connected while on the road with our onboard Wi-Fi service.</p></div>
            <div class="choose-card"><i class="fa-solid fa-chair"></i><h3>Comfortable Seats</h3><p>Enjoy reclining seats and air-conditioned buses for ultimate comfort.</p></div>
            <div class="choose-card"><i class="fa-solid fa-bus"></i><h3>Modern Fleet</h3><p>We maintain clean, modern buses for safe and efficient travel.</p></div>
            <div class="choose-card"><i class="fa-solid fa-route"></i><h3>Wide Routes</h3><p>Serving major cities and towns to bring you closer to your destinations.</p></div>
        </div>
    </div>

    <!-- TEAM SECTION -->
    <div class="team-section fade-up">
        <h2>Meet Our Team</h2>
        <div class="team-container">
            <div class="team-card"><img src="m1.png" alt=""><h3>Juan Dela Cruz</h3><p>Head Driver</p></div>
            <div class="team-card"><img src="f1.png" alt=""><h3>Maria Santos</h3><p>Customer Service</p></div>
            <div class="team-card"><img src="m3.png" alt=""><h3>Pedro Ramos</h3><p>Bus Maintenance</p></div>
            <div class="team-card"><img src="f2.png" alt=""><h3>Ana Dela Torre</h3><p>Operations Manager</p></div>
        </div>
    </div>

    <!-- MAP -->
    <div class="map-section fade-up">
        <h2>Find Us</h2>
        <p>Visit our Lemery terminal and experience comfortable, reliable travel.</p>
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3875.540876688035!2d120.89804837475737!3d13.883181094941684!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33bd0801b78f8ef5%3A0xc55e2f0dd66a35c9!2sDLTB%20Co.%20Lemery%20Terminal!5e0!3m2!1sen!2sph!4v1697890123456!5m2!1sen!2sph" allowfullscreen="" loading="lazy"></iframe>
    </div>
</section>
<!-- FOOTER -->
<footer class="footer">
    <div class="footer-container">
        <!-- About Section -->
        <div class="footer-section about">
            <h3><i class="fa-solid fa-bus"></i>  Lemery DLTB Co</h3>
            <p>Your trusted travel companion across the Philippines.  
            Book your bus tickets easily and travel comfortably with safety and reliability in mind. 🚍</p>
        </div>

        <!-- Quick Links -->
        <div class="footer-section links">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="bushome.php"><i class="fa-solid fa-angle-right"></i> Home</a></li>
                <li><a href="about.php"><i class="fa-solid fa-angle-right"></i> About</a></li>
                <li><a href="booking.php"><i class="fa-solid fa-angle-right"></i> Booking</a></li>
                <li><a href="contact.php"><i class="fa-solid fa-angle-right"></i> Contact</a></li>
            </ul>
        </div>

        <!-- Contact Info -->
        <div class="footer-section contact">
            <h4>Contact Us</h4>
            <p><i class="fa-solid fa-location-dot"></i> Lemery, Batangas, Philippines</p>
            <p><i class="fa-solid fa-phone"></i> +63 912 345 6789</p>
            <p><i class="fa-solid fa-envelope"></i> support@lemerydltbco.com</p>
        </div>

        <!-- Social Media -->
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
        <p>© 2025 Lemery DLTB Co | Designed with for smooth travel experiences</p>
    </div>
</footer>



<!-- === JAVASCRIPT === -->
<script>
function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    sidebar.classList.toggle("active");
}

// Scroll animation (fade up)
const fadeEls = document.querySelectorAll('.fade-up');
window.addEventListener('scroll', () => {
  fadeEls.forEach(el => {
    const rect = el.getBoundingClientRect();
    if (rect.top < window.innerHeight - 100) {
      el.classList.add('show');
    }
  });
});
</script>

</body>
</html>
