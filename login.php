<?php

session_start();
include("db.php");

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    
    $password = $_POST['password'];

    $query = "SELECT * FROM users
              WHERE username='$username'
              AND password='$password'";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1)
    {
        $_SESSION['username'] = $username;

        header("Location: index.php");
        exit();
    }
    else
    {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>login - MediConnect </title>
    <link rel="stylesheet" href="css\style.css">
</head>


<body>
    <h1> MediConnect</h1>
    <h2> Login </h2>
    
    <form method="POST">
        <label for="">Username</label>
        <br>
        <input type="text" name="username">
        <br><br>

        <label for="">Password</label>
        <br>
        <input type="password" name ="password">
        <br><br>
        
        <button type ="submit" name ="login">Login</button>
    </form>
<?php
if(isset($error)){
    echo"<p>$error</p>";
}
?>

</body>
</html>