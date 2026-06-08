<?php
session_start();
$user = isset($_SESSION['loggedInUser']) ? $_SESSION['loggedInUser'] : 'Guest';
?>

<!DOCTYPE html>
<html>
<head>
<title>Room Booking</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Welcome to Aurelia Grand Hotel, <?php echo htmlspecialchars($user); ?> ✨</h2>

<div class="container large">

<h1>Room Booking Page</h1>

<a href="booking.php">Book Room</a> |
<a href="schedule.php">Guest Schedule</a>

<h2>Room Information</h2>

<div class="room-card">
<h3>Single Room</h3>
<p>Suitable for 1 Guest</p>
<p>Single Bed, WiFi, TV</p>
</div>

<div class="room-card">
<h3>Double Room</h3>
<p>Suitable for 2 Guests</p>
<p>Double Bed, WiFi, TV</p>
</div>

<div class="room-card">
<h3>Deluxe Suite</h3>
<p>Suitable for 4 Guests</p>
<p>King Bed, Smart TV</p>
</div>

<div class="room-card">
<h3>Family Room</h3>
<p>Suitable for 6 Guests</p>
<p>Multiple Beds</p>
</div>

<h2>Room Availability</h2>

<table border="1">
<tr>
<th>Room</th>
<th>Mon</th>
<th>Tue</th>
<th>Wed</th>
<th>Thu</th>
<th>Fri</th>
<th>Sat</th>
<th>Sun</th>
</tr>

<tr>
<td>101</td>
<td>Available</td>
<td>Booked</td>
<td>Available</td>
<td>Available</td>
<td>Booked</td>
<td>Available</td>
<td>Available</td>
</tr>
</table>

<h3>Reception Contact</h3>

<p>011-555-7890</p>
<p>reception@grandhotel.com</p>

<h3>Social Media</h3>

<a href="#">Facebook</a>
<a href="#">Instagram</a>
<a href="#">X</a>

</div>

</body>
</html>