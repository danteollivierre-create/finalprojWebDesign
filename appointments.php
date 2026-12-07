<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <nav>
        <a href="index.php">Home</a>
        <a href="doctors.php">Doctors.php</a>
        <a href="appointments.php">Appointments.php</a>
        <a href="contact.php">Contact.php</a>
    </nav>

    <h1>Book An Appointment</h1>

    <form onsubmit = "return validateAppointmentForm()" action="">
        <label for="">Patient Name</label>
        <input type="text" id ="patientName">

        <br><br>

        <label for="">Select Doctor</label>
        <select name="Doctor" id="selectDoctorName">
            <option value="">Dr. Sarah Smith</option>
            <option value="">Dr. Michael Jones</option>
            <option value="">Dr. Lisandra Williams</option>
        </select>

        <br><br>

        <label for="">Date</label>
        <br>

        <label for="">Reason for visit</label>
        <textarea name="" id="textAreaVisit"></textarea>

        <button type= "submit">Book Appointment</button>
    </form>

</body>
</html>