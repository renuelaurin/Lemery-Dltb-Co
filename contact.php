<?php 
include("connection.php");
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us - Lemery DLTB Co</title>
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

/* NAVBAR (same as booking) */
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
.menu-btn:hover { background: #b71c1c; }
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
  padding: 5px 10px;
  margin-left: auto;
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
.sidebar:not(.active) .logout-btn { opacity: 0; pointer-events: none; }
.sidebar.active .logo,
.sidebar.active h3,
.sidebar.active .nav-links,
.sidebar.active .logout-btn { opacity: 1; pointer-events: auto; }
.nav-links { list-style: none; padding: 0; margin: 0; }
.nav-links li { margin-bottom: 20px; }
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

/* MAIN CONTACT SECTION */
.main-section {
  margin-top: 100px;
  padding: 60px 20px;
  max-width: 1200px;
  margin-left: auto;
  margin-right: auto;
  text-align: center;
}
.main-section h1 {
  font-size: 2.5rem;
  color: #e63946;
  margin-bottom: 15px;
  animation: fadeInDown 1s ease forwards;
}
.main-section p {
  font-size: 1.1rem;
  color: #333;
  max-width: 800px;
  margin: 0 auto 50px auto;
  animation: fadeIn 2s ease forwards;
}

.contact-wrapper {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 40px;
}

.contact-card, .contact-form {
  width: 380px;
  background: rgba(255,255,255,0.9);
  padding: 25px;
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.3);
  animation: slideUp 1s ease forwards;
  transition: transform 0.3s, box-shadow 0.3s;
}
.contact-card:hover, .contact-form:hover {
  transform: translateY(-10px);
  box-shadow: 0 0 40px rgba(255,0,0,0.5);
}

.contact-card h3, .contact-form h3 {
  color: #e63946;
  margin-bottom: 20px;
}
.contact-card p { line-height: 1.6; font-size: 15px; }

.contact-form input, .contact-form textarea {
  width: 100%;
  padding: 12px;
  margin-bottom: 10px;
  border-radius: 10px;
  border: 1px solid #ccc;
  outline: none;
}
.contact-form button {
  background: #e63946;
  border: none;
  color: white;
  padding: 12px 25px;
  border-radius: 10px;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
}
.contact-form button:hover { background: #ff4f4f; }

/* WHY CHOOSE US */
.why-section {
  margin-top: 80px;
  background: #f9f9f9;
  padding: 60px 20px;
  animation: fadeIn 1.5s ease forwards;
}
.why-section h2 {
  text-align: center;
  color: #e63946;
  margin-bottom: 40px;
}
.why-cards {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 30px;
}
.why-card {
  width: 280px;
  background: white;
  padding: 25px;
  border-radius: 15px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.2);
  transition: transform 0.3s, box-shadow 0.3s;
}
.why-card i {
  font-size: 40px;
  color: #e63946;
  margin-bottom: 15px;
}
.why-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 0 30px rgba(255,0,0,0.5);
}

/* FOOTER (same as booking) */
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
    <input type="text" placeholder="Search trips...">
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
   <ul class="nav-links">
     <li><a href="bushome.php"><i class="fa-solid fa-house"></i>  Home</a></li>
        <li><a href="about.php"><i class="fa-solid fa-circle-info"></i>  About</a></li>
          <li><a href="schedule.php"><i class="fa-solid fa-clock"></i>  Schedule</a></li>
        <li><a href=""   class="active"><i class="fa-solid fa-envelope"></i>  Contact / Message</a></li>
        <li><a href="booking.php"><i class="fa-solid fa-ticket"></i>   Booking / Ticketing</a></li>
        <?php if(isset($_SESSION['username'])): ?>
            <li><a href="#" onclick="toggleProfile()"> <i class="fa-solid fa-user"></i>    Profile</a></li>
            <a href="logout.php" class="logout-btn"> <i class="fa-solid fa-right-from-bracket"></i>Logout</a>
        <?php endif; ?>
  </ul>
</div>

<!-- MAIN CONTENT -->
<section class="main-section">
  <h1>Contact Lemery DLTB Co</h1>
  <p>We’re here to help! Reach out for inquiries, feedback, or support.  
  Our team will get back to you as soon as possible.</p>

  <div class="contact-wrapper">
    <div class="contact-card">
      <h3>Contact Information</h3>
      <p><i class="fa-solid fa-phone"></i> +63 912 345 6789</p>
      <p><i class="fa-solid fa-envelope"></i> support@lemerydltbco.com</p>
      <p><i class="fa-solid fa-location-dot"></i> Lemery, Batangas, Philippines</p>
      <p><i class="fa-solid fa-clock"></i> Mon-Sun: 6:00 AM - 10:00 PM</p>
    </div>

    <div class="contact-form">
      <h3>Send Us a Message</h3>
      <form method="POST" action="contact_submit.php">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="subject" placeholder="Subject" required>
        <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
        <button type="submit">Send Message</button>
      </form>
    </div>
  </div>
</section>

<!-- WHY CHOOSE US -->
<section class="why-section">
  <h2>Why Choose Lemery DLTB Co?</h2>
  <div class="why-cards">
    <div class="why-card"><i class="fa-solid fa-shield"></i><h4>Safe & Reliable</h4><p>Your safety is our top priority. Our buses are well-maintained and regularly inspected.</p></div>
    <div class="why-card"><i class="fa-solid fa-clock"></i><h4>On-Time Trips</h4><p>We value your time. Expect punctual and organized departures and arrivals.</p></div>
    <div class="why-card"><i class="fa-solid fa-user-tie"></i><h4>Professional Staff</h4><p>Our friendly and professional crew ensures you have a comfortable journey every time.</p></div>
    <div class="why-card"><i class="fa-solid fa-bus"></i><h4>Modern Fleet</h4><p>Travel with style and comfort aboard our modern air-conditioned buses.</p></div>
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
    <p>© 2025 Lemery DLTB Co | Designed for smooth travel experiences</p>
  </div>
</footer>

<script>
function toggleSidebar() {
  document.getElementById("sidebar").classList.toggle("active");
}
</script>
</body>
</html>
