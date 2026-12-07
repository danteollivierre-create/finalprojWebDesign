<?php

$conn = mysqli_connect("localhost","root","","clinic_db");

if(!$coon){
    die("Connection failed:" .mysqli_connect_error());
}
echo"Databse Connected Successfully";
?>