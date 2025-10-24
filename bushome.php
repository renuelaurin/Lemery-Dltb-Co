<?php 
include("connection.php");
session_start();


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bus Home | Lemery Dltb Co</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>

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




#overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    backdrop-filter: blur(5px);
    background: rgba(0,0,0,0.3);
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease;
    z-index: 11;
}

#overlay.active {
    opacity: 1;
    visibility: visible;
}

#profilePanel {
    display: none;
    position: fixed;
    left: 230px;
    top: 80px;
    width: 320px;
    background:white;
    color: black;
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    z-index: 12;
    transition: transform 0.3s ease, opacity 0.3s ease;
}
#profilePanel:hover {
    transform: translateY(-10px);
    box-shadow: 0 0 40px rgba(0, 0, 0, 0.7);
}
#profilePanel.active {
    display: block;
    transform: translateX(0);
    opacity: 1;
}

#profilePanel img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    display: block;
    margin: 0 auto 15px auto;
    border: 3px solid #e63946;
    box-shadow: 0 0 15px rgba(255,0,0,0.5);
}

#profilePanel h3 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 22px;
    color: #e63946;
}

.profile-info {
    margin-top: 15px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 12px;
    background: rgba(255,0,0,0.05);
    border-radius: 8px;
    font-size: 16px;
    font-weight: 500;
}

.label {
    color: #555;
}

.value {
    color: #111;
    font-weight: 600;
}

#profilePanel .back-btn {
    margin-top: 20px;
    display: block;
    text-align: center;
    background: #e63946;
    color: white;
    padding: 10px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: bold;
}

.main-container {
    max-width: 1100px;
    margin: 120px auto 60px auto;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
}

.left-info {
    flex: 1;
    min-width: 300px;
    margin-right: 40px;
}

.left-info h1 span {
    color: #e63946;
}


.welcome-box {
    display: flex;
    align-items: center;
    gap: 25px;
   background: rgba(255, 255, 255, 0.9);
    backdrop-filter:blur(8px);
    padding: 30px 40px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.5);
    max-width: 650px;
    margin: 0 auto; 
    transform: translateY(0);
    opacity: 0;
    animation: slideFadeIn 0.8s forwards;
    position: relative;
    top: 80px; 
    margin-bottom: 120px; 
}


.welcome-box:hover {
    transform: translateY(-10px);
    box-shadow: 0 0 40px rgba(255,0,0,0.7);
}

.welcome-box img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #e63946;
    box-shadow: 0 0 15px rgba(255,0,0,0.5);
}

.welcome-box h2 {
    font-size: 28px;
    margin-bottom: 10px;
}

.welcome-box p {
    font-size: 18px;
    line-height: 1.5;
}

@keyframes slideFadeIn {
    to { transform: translateY(0); opacity: 1; }
}

/
.forms-container {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    justify-content: center;
}

.form-box {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter:blur(8px);
    color: black;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    width: 300px;
    transition: transform 0.3s, box-shadow 0.3s;
}

.form-box:hover {
    transform: translateY(-10px);
    box-shadow: 0 0 40px rgba(255,0,0,0.7);
}

.input-group {
    margin-bottom: 15px;
}

.input-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 5px;
}

.input-group input,
.input-group select {
    width: 100%;
    padding: 8px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
.input-group i:hover {
    color: #e63946;
    transform: scale(1.1);
    transition: 0.2s ease;
}


.login-btn {
    background: #e63946;
    color: white;
    border: none;
    padding: 10px;
    width: 100%;
    border-radius: 25px;
    cursor: pointer;
    font-weight: bold;
    margin-top: 5px;
}
.forms-container .logout-btn:hover {
    background: linear-gradient(135deg, #ff5555, #ff0000);
    transform: scale(1.05);
    box-shadow: 0 0 25px rgba(255, 50, 50, 0.8);
}

.signup-text {
    text-align: center;
    margin-top: 10px;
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


@media (max-width: 768px) {
    .main-container {
        flex-direction: column;
        text-align: center;
    }

    .left-info {
        margin: 0 0 30px 0;
    }

    .forms-container {
        flex-direction: column;
        gap: 20px;
    }

    #profilePanel {
        right: 20px;
        width: calc(100% - 40px);
    }
}

.why-choose .choose-cards {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  margin-top: 20px;
  text-align: center;
}
.why-choose .card {
  flex: 1;
  min-width: 240px;
  background: white;
  border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.2);
  padding: 25px;
  transition: 0.3s;
}
.why-choose .card i {
  font-size: 2rem;
  color: #e63946;
  margin-bottom: 10px;
}
.why-choose .card:hover {
  transform: translateY(-8px);
  box-shadow: 0 0 25px rgba(230,57,70,0.6);
}


.travel-tips ul {
  list-style: none;
  padding: 0;
  line-height: 2;
  color: #333;
  margin-top: 10px;
}
.travel-tips li {
  background: rgba(255,0,0,0.08);
  padding: 10px 15px;
  border-radius: 10px;
  margin-bottom: 10px;
}


.testimonials .testimonial-cards {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  margin-top: 20px;
}
.testimonials .card {
  flex: 1;
  min-width: 250px;
  background: #fff;
  border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.2);
  padding: 25px;
  font-style: italic;
  color: #444;
  transition: 0.3s;
}
.testimonials .card:hover {
  transform: translateY(-5px);
  box-shadow: 0 0 20px rgba(255,0,0,0.5);
}
.testimonials h4 {
  margin-top: 10px;
  color: #e63946;
  text-align: right;
  font-style: normal;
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
    <li><a href="bushome.php" class="active">Home</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="schedule.php">Schedule</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="booking.php">Booking</a></li>

    <?php if(isset($_SESSION['username'])): ?>
      <li><a href="#" onclick="toggleProfile()">Profile</a></li>
      <li><a href="logout.php" class="logout-btn">Logout</a></li>
    <?php else: ?>
      <li><a href="login.php">Login</a></li>
    <?php endif; ?>
  </ul>
</nav>

<!-- OVERLAY -->
<div id="overlay"></div>

<!-- PROFILE PANEL -->
<?php if(isset($_SESSION['username'])): ?>
<div id="profilePanel">
    <img src="<?php echo !empty($_SESSION['profile']) ? $_SESSION['profile'] : 'uploads/default.png'; ?>" alt="Profile Picture">
    <h3>Profile Info</h3>
    <div class="profile-info">
        <div class="info-row"><span class="label">Username:</span> <span class="value"><?php echo $_SESSION['username']; ?></span></div>
        <div class="info-row"><span class="label">Email:</span> <span class="value"><?php echo $_SESSION['email'] ?? 'Not set'; ?></span></div>
        <div class="info-row"><span class="label">Phone:</span> <span class="value"><?php echo $_SESSION['phone'] ?? 'Not set'; ?></span></div>
        <div class="info-row"><span class="label">Address:</span> <span class="value"><?php echo $_SESSION['address'] ?? 'Not set'; ?></span></div>
        <div class="info-row"><span class="label">Gender:</span> <span class="value"><?php echo $_SESSION['gender'] ?? 'Not set'; ?></span></div>
        <div class="info-row"><span class="label">Birthday:</span> <span class="value"><?php echo $_SESSION['birthday'] ?? 'Not set'; ?></span></div>
    </div>
    <a href="javascript:void(0)" id="closeProfileBtn" class="back-btn">Back</a>
</div>
<?php endif; ?>

<!-- MAIN CONTENT -->
<section class="main-container">
    <div class="left-info">
        <?php if(isset($_SESSION['username'])): ?>
            <div class="welcome-box" id="welcomeBox">
                <img src="<?php echo !empty($_SESSION['profile']) ? $_SESSION['profile'] : 'uploads/default.png'; ?>" alt="Profile Picture">
                <div>
                    <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
                    <p>Ready to book your next trip? Check out the available routes below.</p>
                    <p>Enjoy smooth and safe journeys with Lemery Dltb Co!</p>
                </div>
            </div>
            <!-- WHY CHOOSE US -->
<section class="home-section why-choose">
  <h2>Why Choose Lemery DLTB Co.?</h2>
  <div class="choose-cards">
    <div class="card">
      <i class="fa-solid fa-bus"></i>
      <h3>Modern Buses</h3>
      <p>Experience safe, air-conditioned, and spacious buses built for comfort.</p>
    </div>
    <div class="card">
      <i class="fa-solid fa-clock"></i>
      <h3>On-Time Trips</h3>
      <p>We value your time — our trips depart and arrive as scheduled.</p>
    </div>
    <div class="card">
      <i class="fa-solid fa-headset"></i>
      <h3>Reliable Support</h3>
      <p>Need help? Our friendly team is always ready to assist you 24/7.</p>
    </div>
  </div>
</section>

<!-- TRAVEL TIPS -->
<section class="home-section travel-tips">
  <h2>Travel Tips</h2>
  <ul>
    <li>🧳 Arrive at least 30 minutes before your scheduled departure.</li>
    <li>💳 Keep your e-ticket or booking code ready for verification.</li>
    <li>😷 Follow safety protocols for a worry-free ride.</li>
    <li>🚍 Travel light — make boarding faster and easier.</li>
  </ul>
</section>

<!-- TESTIMONIALS -->
<section class="home-section testimonials">
  <h2>What Our Passengers Say</h2>
  <div class="testimonial-cards">
    <div class="card">
      <p>“Super smooth ride! The buses are clean and the staff are kind.”</p>
      <h4>- Maria Santos</h4>
    </div>
    <div class="card">
      <p>“Booking online is so easy! Will definitely ride again.”</p>
      <h4>- John Dela Cruz</h4>
    </div>
    <div class="card">
      <p>“Affordable fare with quality service — highly recommended!”</p>
      <h4>- Ana Lopez</h4>
    </div>
  </div>
</section>

        <?php else: ?>
            <br><br><br><br><br><br>
            <h1>Welcome to <span>Lemery Dltb Co</span></h1>
            <p>Dltb is your fast, easy, and reliable way to book bus trips across the Philippines. 
            Choose your destination, confirm your booking, and enjoy a smooth journey.</p>
        <?php endif; ?>
    </div>

    <?php if(!isset($_SESSION['username'])): ?>
        
    <div class="forms-container">
        <!-- LOGIN FORM -->
        <div class="form-box" id="loginFormBox">
            <h2>Login</h2>
            <form action="login.php" method="post">
                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="input-group">
    <label>Password</label>
    <div style="position: relative;">
        <input type="password" name="password" id="loginPassword" required style="width:100%; padding-right:5px;">
        <i class="fa-solid fa-eye" id="toggleLoginPassword" 
           style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer; color:#888;">
        </i>
    </div>
</div>

                <button type="submit" name="login" class="login-btn">Login</button>
                <p class="signup-text">Don't have an account? <a href="javascript:void(0)" onclick="showSignup()">Sign up</a></p>
            </form>
        </div>

        <!-- SIGNUP FORM -->
      <!-- SIGNUP FORM (MULTI-STEP) -->
<div class="form-box" id="signupFormBox" style="display:none;">
    <h2>Sign Up</h2>
    <form action="login.php" method="post" enctype="multipart/form-data" id="signupForm">
        
        <!-- STEP 1 -->
        <div class="step" id="step1">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="input-group">
    <label>Password</label>
    <div style="position: relative;">
        <input type="password" name="password" id="signupPassword" required style="width:100%; padding-right:5px;">
        <i class="fa-solid fa-eye" id="toggleSignupPassword"
           style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer; color:#888;">
        </i>
    </div>
</div>

<div class="input-group">
    <label>Confirm Password</label>
    <div style="position: relative;">
        <input type="password" name="confirm_password" id="confirmPassword" required style="width:100%; padding-right:5px;">
        <i class="fa-solid fa-eye" id="toggleConfirmPassword"
           style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer; color:#888;">
        </i>
    </div>
</div>

            <button type="button" class="login-btn" onclick="nextStep(1)">Next </button>
        </div>

        <!-- STEP 2 -->
        <div class="step" id="step2" style="display:none;">
            
            <div class="input-group">
                <label>Gender</label>
                <select name="gender">
                    <option value="">Select</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
            <div class="input-group">
                <label>Birthday</label>
                <input type="date" name="birthday">
            </div>
            <button type="button" class="login-btn" onclick="prevStep(2)"> Back</button>
            <button type="button" class="login-btn" onclick="nextStep(2)">Next </button>
        </div>

        <!-- STEP 3 -->
        <div class="step" id="step3" style="display:none;">
            <div class="input-group">
                <label>Phone</label>
                <input type="text" name="phone">
            </div>
            <div class="input-group">
                <label>Address</label>
                <input type="text" name="address">
            </div>
            <div class="input-group">
                <label>Profile Picture</label>
                <input type="file" name="profile" accept="image/*">
            </div>
            <button type="button" class="login-btn" onclick="prevStep(3)">Back</button>
            <button type="submit" name="signup" class="login-btn">Submit </button>
        </div>

        <p class="signup-text">Already have an account? <a href="javascript:void(0)" onclick="showLogin()">Login</a></p>
    </form>
</div>
    </div>
    <?php endif; ?>
</section>
<br><br><br><br><br>
<!-- FOOTER -->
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

    let currentStep = 1;

function nextStep(step){
    document.getElementById("step"+step).style.display = "none";
    currentStep = step + 1;
    document.getElementById("step"+currentStep).style.display = "block";
}

function prevStep(step){
    document.getElementById("step"+step).style.display = "none";
    currentStep = step - 1;
    document.getElementById("step"+currentStep).style.display = "block";
} 
// SIDEBAR TOGGLE
function toggleSidebar() {
    <?php if(isset($_SESSION['username'])) { ?>
        document.getElementById("sidebar").classList.toggle("active");
    <?php } else { ?>
        alert("Please log in first to access the navigation menu ");
    <?php } ?>
}

// PROFILE PANEL
function toggleProfile() {
    const panel = document.getElementById("profilePanel");
    const overlay = document.getElementById("overlay");
    panel.classList.toggle("active");
    overlay.classList.toggle("active");
}

// Close panel
const closeProfileBtn = document.getElementById("closeProfileBtn");
if(closeProfileBtn){
    closeProfileBtn.addEventListener("click", () => {
        document.getElementById("profilePanel").classList.remove("active");
        document.getElementById("overlay").classList.remove("active");
    });
}

const overlay = document.getElementById("overlay");
overlay.addEventListener("click", () => {
    document.getElementById("profilePanel").classList.remove("active");
    overlay.classList.remove("active");
});

// SHOW LOGIN / SIGNUP
function showSignup() {
    document.getElementById("loginFormBox").style.display = "none";
    document.getElementById("signupFormBox").style.display = "block";
}

function showLogin() {
    document.getElementById("signupFormBox").style.display = "none";
    document.getElementById("loginFormBox").style.display = "block";
}
// SHOW / HIDE PASSWORD FUNCTION
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
        icon.style.color = "#e63946";
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
        icon.style.color = "#888";
    }
}

// Add event listeners for toggles
document.getElementById("toggleLoginPassword")?.addEventListener("click", () => togglePassword("loginPassword", "toggleLoginPassword"));
document.getElementById("toggleSignupPassword")?.addEventListener("click", () => togglePassword("signupPassword", "toggleSignupPassword"));
document.getElementById("toggleConfirmPassword")?.addEventListener("click", () => togglePassword("confirmPassword", "toggleConfirmPassword"));

</script>
</body>
</html>

