<?php
include("connection.php");
session_start();

// 🧠 DEBUG MODE (you can remove later)
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ✅ Get form data safely
    $bus_id = mysqli_real_escape_string($conn, $_POST['bus_id']);
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $birthday = mysqli_real_escape_string($conn, $_POST['birthday']);
    $departure = mysqli_real_escape_string($conn, $_POST['departure']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $trip_date = mysqli_real_escape_string($conn, $_POST['trip_date']);
    $departure_time = mysqli_real_escape_string($conn, $_POST['departure_time']);
    $seat_number = mysqli_real_escape_string($conn, $_POST['seat_number']);
    $seat_pref = mysqli_real_escape_string($conn, $_POST['seat_pref']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

    // 💰 Get fare dynamically based on route
    $fareQuery = mysqli_query($conn, "SELECT fare FROM routes WHERE departure='$departure' AND destination='$destination' LIMIT 1");
    if ($fareQuery && mysqli_num_rows($fareQuery) > 0) {
        $fareRow = mysqli_fetch_assoc($fareQuery);
        $total_fare = $fareRow['fare'];
    } else {
        // Default fare if route not found
        $total_fare = 500;
    }

    // 🚌 Check if bus still has available seats
    $busCheck = mysqli_query($conn, "SELECT available_seats FROM buses WHERE bus_id='$bus_id'");
    if (!$busCheck) {
        die("❌ Bus check failed: " . mysqli_error($conn));
    }

    $bus = mysqli_fetch_assoc($busCheck);
    if (!$bus) {
        echo "<script>alert('Bus not found!'); window.location.href='booking.php';</script>";
        exit();
    }

    if ($bus['available_seats'] <= 0) {
        echo "<script>alert('Sorry, this bus is already full!'); window.location.href='booking.php';</script>";
        exit();
    }

    // 🧾 Insert booking record
    $query = "INSERT INTO bookings 
        (bus_id, fullname, email, phone, gender, birthday, departure, destination, date_of_trip, departure_time, seat_number, seat_pref, status) 
        VALUES 
        ('$bus_id', '$fullname', '$email', '$phone', '$gender', '$birthday', '$departure', '$destination', '$trip_date', '$departure_time', '$seat_number', '$seat_pref', 'Confirmed')";

    if (mysqli_query($conn, $query)) {
        $booking_id = mysqli_insert_id($conn);

        // 💳 Insert payment record
        $paymentQuery = "INSERT INTO payments (booking_id, payment_method, total_fare, payment_status) 
                         VALUES ('$booking_id', '$payment_method', '$total_fare', 'Paid')";
        if (!mysqli_query($conn, $paymentQuery)) {
            die("❌ Payment insertion failed: " . mysqli_error($conn));
        }

        // 🔁 Update available seats in buses
        $seatUpdate = "UPDATE buses SET available_seats = available_seats - 1 WHERE bus_id='$bus_id'";
        if (!mysqli_query($conn, $seatUpdate)) {
            die("❌ Seat update failed: " . mysqli_error($conn));
        } else {
            if (mysqli_affected_rows($conn) == 0) {
                die("⚠️ Seat update executed but no matching bus found (bus_id = $bus_id)");
            }
        }

        // 💾 Save booking info for success page
        $_SESSION['booking_info'] = [
            'fullname' => $fullname,
            'departure' => $departure,
            'destination' => $destination,
            'trip_date' => $trip_date,
            'seat_number' => $seat_number,
            'seat_pref' => $seat_pref,
            'payment_method' => $payment_method,
            'total_fare' => $total_fare,
        ];

        // ✅ Redirect to success page
        header("Location: booking_success.php");
        exit();

    } else {
        // ❌ Booking failed
        die("❌ Booking failed: " . mysqli_error($conn));
    }

} else {
    // 🚫 If someone directly accesses this file
    echo "<script>alert('Invalid access. Please book properly.'); window.location.href='booking.php';</script>";
    exit();
}
?>
