<?php

session_start();

if(!isset($_SESSION['username']))
{
    header("Location: login.php");
    exit();
}

?>

<?php

include("db.php");

if(isset($_POST['book']))
{
    $patient_name = $_POST['patient_name'];
    $doctor_name = $_POST['doctor_name'];
    $appointment_date = $_POST['appointment_date'];
    $reason = $_POST['reason'];

    $query = "INSERT INTO appointments
    (patient_name, doctor_name, appointment_date, reason)
    VALUES
    ('$patient_name','$doctor_name','$appointment_date','$reason')";

    mysqli_query($conn, $query);

    echo "<script>alert('Appointment Booked Successfully');</script>";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments</title>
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


    <h1 id=bookAp>Book An Appointment</h1>

<div id="apDiv">
    <form id="appointmentForm onsubmit = "return validateAppointmentForm()" method="POST">
        <label for="">Patient Name</label>
        <input type="text" id ="patientName" name = "patient_name">

        <br><br>

        <label for="">Select Doctor</label>
        <select name="doctor_name" id="selectDoctorName">
            <option value="">Dr. Sarah Smith</option>
            <option value="">Dr. Michael Jones</option>
            <option value="">Dr. Lisandra Williams</option>
        </select>

        <br><br>
        <label for="">Date</label>
        <input type= "date" name="appointment_date" for="">
        <br>

        <label for="">Reason for visit</label>
        <textarea name="reason" id="textAreaVisit"></textarea>

        <button id="appointmentButton" type= "submit" name ="book">Book Appointment</button>
    </form>
</div>

</body>
</html>