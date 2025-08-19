<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "shikshaversedb";

$conn = mysqli_connect($server, $username, $password, $database);
if (!$conn){
//     echo "success";
// }
// else{
    die("Error". mysqli_connect_error());
}

?>