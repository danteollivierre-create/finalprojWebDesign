<?php

session_start();

if(!isset($_SESSION['username']))
{
    header("Location: login.php");
    exit();
}

?>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <a href="index.php">Home</a>
        <a href="doctors.php">Doctors.php</a>
        <a href="appointments.php">Appointments.php</a>
        <a href="contact.php">Contact.php</a>
    </nav>

    <h1>Our Doctors</h1>

    <div class="doctor-card">
        <h3>Dr. Sarah Smith</h3>
        <p>General Practitioner</p>
        <button title="Book Appointment"></button>
    </div>

    <div class="doctor-card">
        <h3>Dr. Michael Jones</h3>
        <p>Pediatrician</p>
        <button title="Book Appointment"></button> 
    </div>

    <div class="doctor-card">
        <h3>Dr. Lisandra Williams</h3>
        <p>Cardiologist</p>
    </div>

    
</body>
</html>