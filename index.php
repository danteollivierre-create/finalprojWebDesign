<?php

session_start();

if(!isset($_SESSION['username']))
{
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav>
        <a href="index.php">Home</a>
        <a href="doctors.php">Doctors.php</a>
        <a href="appointments.php">Appointments.php</a>
        <a href="contact.php">Contact.php</a>
    </nav>

    <p id="indexP">Book appointments online without having to
    wait in line or call the clinic.</p>

    <h2 id="h2Index">Our Services</h2>

    <div class="ulDiv">
        <ul>
            <li>General Checkups</li>

        </ul>
    </div>
    <div class="ulDiv">
        <ul>

            <li>Pediatrics</li>
    </div>
        </ul>
    <div class="ulDiv">
        <ul>

            <li>Cardiology</li>

        </ul>
    </div>
    <div class="ulDiv">

        <ul>

            <li>Dental Care</li>
        </ul>
    </div>


</body>
</html>