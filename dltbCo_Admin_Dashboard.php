<?php
include("connection.php");
session_start();

// === TOTAL COUNTS ===
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings"))['total'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(amount),0) AS total FROM payments WHERE payment_status='Paid'"))['total'];
$total_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings WHERE booking_status='Pending'"))['total'];
$total_cancelled = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings WHERE booking_status='Cancelled'"))['total'];
$total_unpaid = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM payments WHERE payment_status='Unpaid'"))['total'];

// === CHART DATA ===
$daily = mysqli_query($conn, "SELECT DATE(payment_date) AS date, SUM(amount) AS total FROM payments WHERE payment_status='Paid' GROUP BY DATE(payment_date)");
$daily_labels = $daily_values = [];
while ($r = mysqli_fetch_assoc($daily)) {
  $daily_labels[] = $r['date'];
  $daily_values[] = (float)$r['total'] ?: 50;
}

$monthly = mysqli_query($conn, "SELECT DATE_FORMAT(payment_date, '%Y-%m') AS month, SUM(amount) AS total FROM payments WHERE payment_status='Paid' GROUP BY DATE_FORMAT(payment_date, '%Y-%m')");
$monthly_labels = $monthly_values = [];
while ($r = mysqli_fetch_assoc($monthly)) {
  $monthly_labels[] = $r['month'];
  $monthly_values[] = (float)$r['total'] ?: 50;
}

// === RECENT DATA ===
$recentBookings = mysqli_query($conn, "SELECT * FROM bookings ORDER BY booking_id DESC LIMIT 5");

// ✅ FIX: detect kung 'id' or 'user_id' column
$user_id_column = "id";
$check = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'user_id'");
if (mysqli_num_rows($check) > 0) {
  $user_id_column = "user_id";
}

$recentUsers = mysqli_query($conn, "SELECT * FROM users ORDER BY $user_id_column DESC LIMIT 5");
$allBookings = mysqli_query($conn, "SELECT * FROM bookings ORDER BY booking_id DESC");
$allUsers = mysqli_query($conn, "SELECT * FROM users ORDER BY $user_id_column DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>DLTB Co | Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<style>
* {margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif;}
body {background:#f6f8fa; color:#333;}
.navbar {
  background:linear-gradient(90deg,#b71c1c,#e53935);
  color:white; padding:15px 40px;
  display:flex; align-items:center; justify-content:space-between;
}
.navbar h1 {font-size:24px; font-weight:700;}
.nav-links a {
  color:white; text-decoration:none; margin:0 10px;
  font-weight:500; padding:8px 14px; border-radius:6px; transition:.3s;
}
.nav-links a:hover, .nav-links a.active {background:rgba(255,255,255,0.3);}
.logout {background:rgba(255,255,255,0.3); padding:6px 12px; border-radius:6px;}
.container {padding:30px; max-width:1300px; margin:auto;}
header {font-size:28px; font-weight:700; color:#b71c1c; margin-bottom:25px;}
.summary {display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:20px;}
.summary2 {display:grid; grid-template-columns:repeat(2,1fr); gap:80px; justify-content:center; margin-bottom:40px;}
.card {
  background:white; border-radius:15px;
  box-shadow:0 4px 10px rgba(0,0,0,0.08);
  padding:25px; text-align:center; transition:.3s;
}
.card:hover {transform:translateY(-4px);}
.card h3 {color:#d32f2f; margin-bottom:8px; font-size:15px;}
.card p {font-size:26px; font-weight:700;}
.charts {display:grid; grid-template-columns:repeat(auto-fit,minmax(500px,1fr)); gap:25px; margin-bottom:40px;}
.chart-card {background:white; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.05); padding:20px;}
.chart-card h3 {color:#b71c1c; margin-bottom:15px;}
.table-container {background:white; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.05); padding:25px; margin-bottom:30px;}
.table-container h2 {color:#b71c1c; margin-bottom:15px;}
table {width:100%; border-collapse:collapse;}
th,td {padding:10px 8px; border-bottom:1px solid #eee; text-align:left; font-size:14px;}
th {background:#fafafa; color:#b71c1c;}
.status {font-weight:600; border-radius:20px; padding:4px 10px; display:inline-block;}
.status.Pending {background:#fffde7; color:#f9a825;}
.status.Paid, .status.Confirmed {background:#e8f5e9; color:#2e7d32;}
.status.Cancelled {background:#ffebee; color:#c62828;}
footer {text-align:center; padding:15px; color:#888; font-size:13px;}
.section {display:none;}
.section.active {display:block;}
</style>
</head>
<body>

<div class="navbar">
  <h1>DLTB Co Admin</h1>
  <div class="nav-links">
    <a href="#" class="nav-btn active" data-section="dashboard">Dashboard</a>
    <a href="#" class="nav-btn" data-section="bookings">Bookings</a>
    <a href="#" class="nav-btn" data-section="users">Users</a>
    <a href="#" class="nav-btn" data-section="settings">Settings</a>
    <a href="logout.php" class="logout">Logout</a>
  </div>
</div>

<div class="container">
  <!-- DASHBOARD -->
  <section id="dashboard" class="section active">
    <header>Welcome, Admin 👋</header>

    <div class="summary">
      <div class="card"><h3>Total Users</h3><p><?= $total_users ?></p></div>
      <div class="card"><h3>Total Bookings</h3><p><?= $total_bookings ?></p></div>
      <div class="card"><h3>Total Revenue</h3><p>₱<?= number_format($total_revenue,2) ?></p></div>
      <div class="card"><h3>Total Pending</h3><p><?= $total_pending ?></p></div>
    </div>

    <div class="summary2">
      <div class="card"><h3>Total Cancelled</h3><p><?= $total_cancelled ?></p></div>
      <div class="card"><h3>Total Unpaid</h3><p><?= $total_unpaid ?></p></div>
    </div>

    <div class="charts">
      <div class="chart-card">
        <h3>Daily Revenue</h3>
        <canvas id="dailyChart"></canvas>
      </div>
      <div class="chart-card">
        <h3>Monthly Revenue</h3>
        <canvas id="monthlyChart"></canvas>
      </div>
    </div>

    <div class="table-container">
      <h2>Recent Bookings</h2>
      <table>
        <tr><th>ID</th><th>Name</th><th>Departure</th><th>Destination</th><th>Date</th><th>Status</th></tr>
        <?php while($r=mysqli_fetch_assoc($recentBookings)): ?>
          <tr>
            <td><?= $r['booking_id'] ?></td>
            <td><?= htmlspecialchars($r['fullname']) ?></td>
            <td><?= htmlspecialchars($r['departure']) ?></td>
            <td><?= htmlspecialchars($r['destination']) ?></td>
            <td><?= htmlspecialchars($r['date_of_trip']) ?></td>
            <td><span class="status <?= ucfirst($r['booking_status']) ?>"><?= ucfirst($r['booking_status']) ?></span></td>
          </tr>
        <?php endwhile; ?>
      </table>
    </div>

    <div class="table-container">
      <h2>Recent Users</h2>
      <table>
        <tr><th>ID</th><th>Username</th><th>Email</th><th>Phone</th></tr>
        <?php while($u=mysqli_fetch_assoc($recentUsers)): ?>
          <tr>
            <td><?= $u[$user_id_column] ?></td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['phone']) ?></td>
          </tr>
        <?php endwhile; ?>
      </table>
    </div>
  </section>

  <!-- BOOKINGS -->
  <section id="bookings" class="section">
    <header>All Bookings</header>
    <div class="table-container">
      <table>
        <tr><th>ID</th><th>Name</th><th>Departure</th><th>Destination</th><th>Date</th><th>Status</th></tr>
        <?php while($b=mysqli_fetch_assoc($allBookings)): ?>
        <tr>
          <td><?= $b['booking_id'] ?></td>
          <td><?= htmlspecialchars($b['fullname']) ?></td>
          <td><?= htmlspecialchars($b['departure']) ?></td>
          <td><?= htmlspecialchars($b['destination']) ?></td>
          <td><?= htmlspecialchars($b['date_of_trip']) ?></td>
          <td><span class="status <?= ucfirst($b['booking_status']) ?>"><?= ucfirst($b['booking_status']) ?></span></td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>
  </section>

  <!-- USERS -->
  <section id="users" class="section">
    <header>All Users</header>
    <div class="table-container">
      <table>
        <tr><th>ID</th><th>Username</th><th>Email</th><th>Phone</th><th>Gender</th></tr>
        <?php while($u=mysqli_fetch_assoc($allUsers)): ?>
        <tr>
          <td><?= $u[$user_id_column] ?></td>
          <td><?= htmlspecialchars($u['username']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= htmlspecialchars($u['phone']) ?></td>
          <td><?= htmlspecialchars($u['gender']) ?></td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>
  </section>

  <!-- SETTINGS -->
  <section id="settings" class="section">
    <header>Admin Settings</header>
    <div class="table-container">
      <p>Admin controls will be added here (e.g. change password, manage buses, etc.).</p>
    </div>
  </section>
</div>

<footer>© 2025 DLTB Co | Admin Dashboard</footer>

<script>
Chart.register(ChartDataLabels);

// Tab switching
document.querySelectorAll('.nav-btn').forEach(btn=>{
  btn.addEventListener('click',e=>{
    e.preventDefault();
    document.querySelectorAll('.nav-btn').forEach(b=>b.classList.remove('active'));
    document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById(btn.dataset.section).classList.add('active');
  });
});

// Charts
new Chart(document.getElementById('dailyChart'), {
  type:'bar',
  data:{
    labels: <?= json_encode($daily_labels) ?>,
    datasets:[{data: <?= json_encode($daily_values) ?>, backgroundColor:'#b71c1c', borderRadius:8}]
  },
  options:{
    plugins:{
      legend:{display:false},
      datalabels:{anchor:'end',align:'top',color:'#111',font:{weight:'bold'}}
    },
    scales:{y:{beginAtZero:true, max:10000}}
  }
});

new Chart(document.getElementById('monthlyChart'), {
  type:'bar',
  data:{
    labels: <?= json_encode($monthly_labels) ?>,
    datasets:[{data: <?= json_encode($monthly_values) ?>, backgroundColor:'#e53935', borderRadius:8}]
  },
  options:{
    plugins:{
      legend:{display:false},
      datalabels:{anchor:'end',align:'top',color:'#111',font:{weight:'bold'}}
    },
    scales:{y:{beginAtZero:true, max:20000}}
  }
});
</script>
</body>
</html>
