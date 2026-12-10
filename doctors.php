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
    <link rel="stylesheet" href="css\style.css">
</head>
<body>
    <script src="script.js"></script>
    <nav>
        <a href="index.php">Home</a>
        <a href="doctors.php">Doctors</a>
        <a href="appointments.php">Appointments</a>
        <a href="contact.php">Contact</a>
    </nav>

    <h1>Our Doctors</h1>

    <div class="doctor-card">
        <h3>Dr. Sarah Smith</h3>
        <img src="images\Dr.Sarah Smith.jpg" height="200px" width ="249px" alt="General Practicioner">
        <p><b>General Practitioner</b></p>

        <p class="doctor-card-info">Dr. Sarah Smith is an extremely experienced GP with a profound commitment to offering her services 
            for complete health care to all age groups of patients. Dr. Smith has great expertise in preventive 
            medicine, health check-ups, and education of her patients. She takes a very kind approach towards each patient, 
            paying great attention to detail while creating individual treatment plans for her patients.</p>
        <button title="Book Appointment" class="docButton" >Book Appointment</button>
    </div>

    <div class="doctor-card">
        <h3>Dr. Michael Jones</h3>
        <img src="images\Dr.Michael Jones.jpg" height="200px" width ="249px" alt="Prediatrician">
        <p><b>Pediatrician</b></p>

        <p class="doctor-card-info">Dr. Michael Jones is an experienced Pediatrician who focuses on the care and 
            development of infants, children, and teens. Dr. Jones is known for providing 
            general health check-ups, vaccination, diagnosis, and treatment of various diseases
             affecting children thanks to his rich experience in pediatrics. 
            Dr. Jones creates a very friendly atmosphere which makes all his patients feel 
            at ease and ensures they receive excellent care.</p>
        <button title="Book Appointment" class="docButton" >Book Appointment</button> 
    </div>

    <div class="doctor-card">
        <h3>Dr. Lisandra Williams</h3>
        <img src="images\Dr.Lisandra Williams.jpg" height="200px" width ="249px" alt="Very good looking Cardiologist">
        <p><b>Cardiologist</b></p>

        <p class="doctor-card-info">Dr. Lisandra Williams is an experienced Cardiologist who focuses on the diagnosis, treatment,
             and prevention of cardiovascular diseases. Dr. Williams is specialized in the management of heart disease, 
            hypertension and other heart problems through his unique approach which 
            is aimed at helping people improve their heart health.</p>
        <button title="Book Appointment" class="docButton">Book Appointment</button> 
    </div>

    
</body>
</html>