<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <a href="">Home</a>
        <a href="">Doctors.php</a>
        <a href="">Appointments.php</a>
        <a href="">Contact.php</a>
    </nav>

    <h1>Contact Us</h1>

    <form onsubmit="return validateContactForm()" action="">
        <label for="">Name</label><br>
        <input type="text" id="contactName">
        <br><br>

        <label for="">Email</label><br>
        <input type="text" id="contactEmail">
        <br><br>

        <label for="">Type Message</label><br>
        <textarea name="" id="contactTextArea"></textarea>
        <br><br>

        <button type="submit">Send Message</button>
    </form>
</body>
</html>