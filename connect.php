<?php
$host = "localhost";
$username = "pabecca_user";
$password = "Pabecca1231!";
$database = "pabecca_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Error in connection" . mysqli_connect_error());
}
else{
    // echo "Connection successfull";
}

?>