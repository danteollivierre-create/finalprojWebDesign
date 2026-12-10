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

    <p id="indexP">Book appointments online without having to
    wait in line or call the clinic.</p>

    <h2 id="h2Index">Our Services</h2>

    <a href="appointments.php"><div class="ulDiv">
        <ul>
            <li>General Checkups</li>

        </ul>
    </div id="serviceDiv">
    </a>
    <a href="appointments.php"><div class="ulDiv">
        <ul>

            <li>Pediatrics</li>
    </div>
        </ul>
        </a>
    <a href="appointments.php"><div class="ulDiv">
        <ul>

            <li>Cardiology</li>

        </ul>
    </div>
    </a>

    <a href="appointments.php" ><div class="ulDiv" >


        <ul>

            <li>Dental Care</li>
        </ul>
    </div>
    </a>
    <div id="infoDiv">
        <h2>About Our Clinic</h2>
        <p id="infoP">Our philosophy at our medical center is built on the notion
             that healthcare begins with trust, empathy, and dedication to the wellbeing 
             of each and every patient. At our clinic, we strive to offer comprehensive medical 
             services in an atmosphere that encourages and promotes the value of all patients seeking 
             medical attention. We aim to offer professional healthcare services in accordance with each 
             and every individual’s needs. Every patient is unique, and that is exactly the reason why we 
             spend time and effort listening to them, assessing their health problems and offering the most appropriate
            course of action aimed at achieving good health and wellness of each patient.
             Modern medicine is not just about medical expertise and knowledge; it is also about empathy 
             and compassion towards the needs of every patient. Our clinic offers its clients diagnostic and treatment options, 
            as well as the information needed to make the best decisions
             regarding their own health and well-being.</p>
    </div>
    <div id="infoDiv">
    <h2>Excellence in Patient Care</h2>

    <p id="infoP">The experienced team of medical practitioners in our organization ensures 
        that we not only provide high-quality medicine but also make sure that each
         individual who visits us receives a great experience of being taken care of
        by professionals in a caring way. We offer a variety of services such as
        general medicine, pediatric services, cardiology consultations, and preventive health care
        to make sure that the overall well-being of our clients is supported. With the use of advanced medical technologies
        and patient-oriented approach, we make sure that each of our visits is efficient and productive. We think that the
         healthcare services should be available, informative, and empathic, which is why we pay special attention to the
         process of communicating with the clients and making sure that they are educated.
        We continue growing and adapting to the needs of our clients while
         providing the individual approach that makes us unique.
         We dedicate ourselves to the improvement of people's lives by providing them with the highest quality of healthcare
          services.</p>
    </div>



</body>
</html>