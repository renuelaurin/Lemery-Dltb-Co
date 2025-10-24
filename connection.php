<?php
$servername="localhost";
$username="root";
$password="";
$dbname="bus_bookings_db";

$conn = mysqli_connect ($servername, $username, $password, $dbname);

if (!$conn) {
    die ("Connected Error:" . mysqli_connect_error());
}

?>