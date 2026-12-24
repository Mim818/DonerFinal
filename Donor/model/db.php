<?php
function connectDB()
{
    $conn = mysqli_connect("127.0.0.1", "root", "", "blood_donor_finder");
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
    date_default_timezone_set("Asia/Dhaka");
    mysqli_query($conn, "SET time_zone = '+06:00'");
    return $conn;
}
?>
