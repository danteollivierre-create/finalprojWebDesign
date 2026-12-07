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

if(isset($_POST['send']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $query = "INSERT INTO contacts
    (name, email, message)
    VALUES
    ('$name', '$email', '$message')";

    mysqli_query($conn, $query);

    echo "<script>alert('Message Sent Successfully');</script>";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <a href="index.php">Home</a>
        <a href="doctors.php">Doctors.php</a>
        <a href="appointments.php">Appointments.php</a>
        <a href="contact.php">Contact.php</a>
    </nav>

    <h1>Contact Us</h1>

    <form method="POST" onsubmit="return validateContactForm()" >
        <label for="">Name</label><br>
        <input type="text" id="contactName" name="name">
        <br><br>

        <label for="">Email</label><br>
        <input type="text" id="contactEmail" name="email">
        <br><br>

        <label for="">Type Message</label><br>
        <textarea name="message" id="contactTextArea"></textarea>
        <br><br>

        <button type="submit" name="send">Send Message</button>
    </form>
</body>
</html>