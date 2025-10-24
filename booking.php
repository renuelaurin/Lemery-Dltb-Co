<?php include("connection.php");
session_start();
?>
<?php
// Auto reset full buses after trip date
mysqli_query($conn, "UPDATE buses SET status='Available', available_seats=total_seats 
WHERE bus_id IN (
  SELECT bus_id FROM bookings WHERE date_of_trip < CURDATE()
)");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DLTB Co. Lemery Booking</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>


    /* ========== GLOBAL STYLE ========== */
* {
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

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


/* ========== ROUTE CARDS GRID (FINAL CLEAN VERSION) ========== */
.routes-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 28px;
  padding: 140px 25px 60px; /* 🔹 added top padding = space from navbar */
  justify-content: center;
}


/* Card Container */
.route-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  background: #fff;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  text-align: center;
  padding: 15px 12px 20px;
  min-height: 340px; /* enough space for all content */
}

.route-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 10px 25px rgba(211, 47, 47, 0.25);
}

/* Bus Image (auto-sized and not cropped) */
.route-card img {
  width: 100%;
  height: 160px;
  object-fit: contain;
  background: #fafafa;
  border-radius: 10px;
  padding: 8px;
  border-bottom: 2px solid #eee;
  margin-bottom: 10px;
}

/* Text Details */
.route-card h3 {
  margin: 8px 0 4px;
  font-size: 18px;
  color: #c62828;
  font-weight: 700;
}

.route-card p {
  margin: 3px 0;
  font-size: 13px;
  color: #555;
}

/* Price / Status */
.route-card .price {
  color: #b71c1c;
  font-weight: 600;
  margin: 6px 0 10px;
  font-size: 14px;
}

/* Button Style */
.book-btn {
  background: linear-gradient(90deg, #d32f2f, #b71c1c);
  border: none;
  color: #fff;
  font-weight: 600;
  padding: 10px 22px;
  border-radius: 25px;
  cursor: pointer;
  transition: all 0.3s ease;
  margin-top: auto; /* keeps button at bottom */
}

.book-btn:hover {
  background: linear-gradient(90deg, #b71c1c, #d32f2f);
  transform: scale(1.05);
}

.book-btn:disabled {
  background: #aaa !important;
  cursor: not-allowed;
  transform: none;
}

/* Responsive Tweaks */
@media (max-width: 768px) {
  .route-card {
    min-height: 310px;
  }
  .route-card img {
    height: 140px;
  }
}

@media (max-width: 480px) {
  .routes-grid {
    gap: 20px;
    padding: 20px;
  }
  .route-card {
    min-height: 290px;
  }
  .route-card img {
    height: 130px;
  }
}

/* ========== FORM OVERLAY ========== */
.overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.6);
  display: none;
  justify-content: center;
  align-items: center;
  z-index: 999;
  backdrop-filter: blur(3px);
}

/* ========== BOOKING FORM ========== */
.booking-form {
  background: #fff;
  padding: 35px 40px;
  border-radius: 20px;
  width: 90%;
  max-width: 550px;
  position: relative;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
  animation: popUp 0.35s ease;
}

@keyframes popUp {
  from {
    opacity: 0;
    transform: translateY(-20px) scale(0.95);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.close-btn {
  position: absolute;
  top: 10px;
  right: 15px;
  font-size: 24px;
  cursor: pointer;
  color: #555;
  transition: color 0.3s;
}

.close-btn:hover {
  color: #d32f2f;
}

/* ========== FORM CONTENT ========== */
.form-step {
  display: none;
  animation: fadeIn 0.4s ease;
}

.form-step.active {
  display: block;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.form-step h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #d32f2f;
}

.form-group {
  margin-bottom: 18px;
}

label {
  display: block;
  font-weight: 600;
  margin-bottom: 6px;
}

input,
select {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #ccc;
  border-radius: 10px;
  outline: none;
  transition: all 0.3s;
}

input:focus,
select:focus {
  border-color: #d32f2f;
  box-shadow: 0 0 0 2px rgba(211, 47, 47, 0.15);
}

/* ========== NAV BUTTONS ========== */
.form-nav {
  display: flex;
  justify-content: space-between;
  margin-top: 25px;
}

.next-btn,
.prev-btn {
  background: #d32f2f;
  color: #fff;
  border: none;
  padding: 10px 25px;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 600;
  transition: 0.3s ease;
}

.next-btn:hover,
.prev-btn:hover {
  background: #b71c1c;
}

.confirm-btn {
  background: #2e7d32;
  color: #fff;
  border: none;
  padding: 12px 25px;
  border-radius: 10px;
  font-size: 16px;
  cursor: pointer;
  width: 100%;
  margin-top: 15px;
  transition: 0.3s ease;
}

.confirm-btn:hover {
  background: #1b5e20;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 600px) {
  .booking-form {
    padding: 25px;
  }
  .form-step h2 {
    font-size: 20px;
  }
  .next-btn,
  .prev-btn,
  .confirm-btn {
    width: 100%;
    margin-bottom: 10px;
  }
  .form-nav {
    flex-direction: column;
  }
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
.info-section {
  margin: 80px auto;
  padding: 50px 20px;
  max-width: 1200px;
  text-align: center;
}

.info-section h2 {
  color: red;
  font-size: 26px;
  margin-bottom: 40px;
  font-weight: 700;
}

.info-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 30px;
}

.info-card {
  background: rgba(255,255,255,0.95);
  backdrop-filter: blur(6px);
  border-radius: 20px;
  padding: 25px;
  box-shadow: 0 6px 25px rgba(0,0,0,0.2);
  transition: transform 0.3s, box-shadow 0.3s;
}

.info-card i {
  font-size: 40px;
  color: red;
  margin-bottom: 15px;
}

.info-card h3 {
  color: black;
  margin-bottom: 10px;
  font-size: 18px;
}

.info-card p {
  font-size: 14px;
  color: #333;
  line-height: 1.6;
}

.info-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 0 25px rgba(255, 0, 0, 0.4);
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
    <li><a href="about.php">About</a></li>
    <li><a href="schedule.php">Schedule</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="#"  class="active">Booking</a></li>

    <?php if(isset($_SESSION['username'])): ?>
      
      <li><a href="logout.php" class="logout-btn">Logout</a></li>
    <?php else: ?>
      
    <?php endif; ?>
  </ul>
</nav>


<section class="routes-grid">
  <?php
  $query = mysqli_query($conn, "SELECT * FROM buses");
  while($bus = mysqli_fetch_assoc($query)):
  ?>
  <div class="route-card">
    <img src="buss.png" alt="Bus">
    <h3><?php echo $bus['bus_name']; ?></h3>
    <p>Plate: <?php echo $bus['plate_number']; ?></p>
    <p>Seats Left: <?php echo $bus['available_seats']; ?></p>
    <button class="book-btn"
      data-busid="<?php echo $bus['bus_id']; ?>"
      <?php echo ($bus['available_seats']==0)?'disabled style="background:gray;cursor:not-allowed;"':''; ?>>
      <?php echo ($bus['available_seats']==0)?'Not Available':'Book Now'; ?>
    </button>
  </div>
  <?php endwhile; ?>
</section>

<!-- FORM OVERLAY -->
<div class="overlay" id="overlay">
  <div class="booking-form" id="bookingForm">
    <span class="close-btn" id="closeForm">&times;</span>
    <form action="booking_process.php" method="POST" id="multiStepForm">
      <input type="hidden" name="bus_id" id="bus_id">
      
      <!-- Step 1: Passenger Info -->
      <div class="form-step active" id="step1">
        <h2>Passenger Information</h2>
        <div class="form-group"><label>Full Name</label><input type="text" name="fullname" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
        <div class="form-group"><label>Phone Number</label><input type="text" name="phone" required></div>
        <div class="form-group"><label>Gender</label>
          <select name="gender" required><option>Male</option><option>Female</option></select>
        </div>
        <div class="form-group"><label>Birthday</label><input type="date" name="birthday" required></div>
        <div class="form-nav"><button type="button" class="next-btn">Next</button></div>
      </div>

      <!-- Step 2: Trip Info -->
      <div class="form-step" id="step2">
        <h2>Trip Information</h2>
        <div class="form-group"><label>Departure</label><input type="text" name="departure" required></div>
        <div class="form-group"><label>Destination</label><input type="text" name="destination" required></div>
        <div class="form-group"><label>Date of Trip</label><input type="date" name="trip_date" required></div>
        <div class="form-group"><label>Departure Time</label><input type="time" name="departure_time" required></div>
        <div class="form-group"><label>Seat Number</label><input type="number" name="seat_number" required></div>
        <div class="form-nav"><button type="button" class="prev-btn">Back</button><button type="button" class="next-btn">Next</button></div>
      </div>

      <!-- Step 3: Seat Preference -->
      <div class="form-step" id="step3">
        <h2>Seat Preference</h2>
        <div class="form-group"><label><input type="radio" name="seat_pref" value="Window Seat" required> Window Seat</label></div>
        <div class="form-group"><label><input type="radio" name="seat_pref" value="Aisle Seat"> Aisle Seat</label></div>
        <div class="form-group"><label><input type="checkbox" name="terms" required> I agree to the Terms and Conditions</label></div>
        <div class="form-nav"><button type="button" class="prev-btn">Back</button><button type="button" class="next-btn">Next</button></div>
      </div>

      <!-- Step 4: Payment -->
      <div class="form-step" id="step4">
        <h2>Payment Information</h2>
        <div class="form-group">
          <label>Payment Method</label>
          <label><input type="radio" name="payment_method" value="GCash" required> GCash</label>
          <label><input type="radio" name="payment_method" value="Cash"> Cash</label>
        </div>
        <div class="form-group"><label>Total Fare</label><input type="text" name="total_fare" value="500" readonly></div>
        <div class="form-nav">
          <button type="button" class="prev-btn">Back</button>
          <button type="submit" class="confirm-btn">Confirm Booking</button>
        </div>
      </div>
    </form>
  </div>
</div>
<section class="info-section">
  <h2>📰 Travel Tips & Announcements</h2>
  <div class="info-grid">
    <div class="info-card">
      <i class="fa-solid fa-bus"></i>
      <h3>Plan Ahead</h3>
      <p>Book your tickets early to get your preferred schedule and seats, especially during weekends and holidays.</p>
    </div>
    <div class="info-card">
      <i class="fa-solid fa-ticket"></i>
      <h3>Discounts & Promos</h3>
      <p>Follow our Facebook page for flash seat sales and exclusive online booking discounts!</p>
    </div>
    <div class="info-card">
      <i class="fa-solid fa-shield-heart"></i>
      <h3>Safety Reminder</h3>
      <p>Please wear your seatbelt at all times and follow onboard safety protocols during travel.</p>
    </div>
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


<script>
const overlay = document.getElementById('overlay');
const closeForm = document.getElementById('closeForm');
const nextBtns = document.querySelectorAll('.next-btn');
const prevBtns = document.querySelectorAll('.prev-btn');
const steps = document.querySelectorAll('.form-step');
let stepIndex = 0;

// open form
document.querySelectorAll('.book-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById('bus_id').value = btn.dataset.busid;
    overlay.style.display = 'flex';
  });
});

// close form
closeForm.onclick = () => overlay.style.display = 'none';

// next/prev
nextBtns.forEach(btn => {
  btn.onclick = () => { steps[stepIndex].classList.remove('active'); stepIndex++; steps[stepIndex].classList.add('active'); };
});
prevBtns.forEach(btn => {
  btn.onclick = () => { steps[stepIndex].classList.remove('active'); stepIndex--; steps[stepIndex].classList.add('active'); };
});
</script>

</body>
</html>
