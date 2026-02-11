<?php
$host="localhost";
$user= "root";
$pass= "root";
$db="gymsys";
$conn=new mysqli($host,$user,$pass,$db);

if ($conn->connect_error) {
echo("Connection faild". $conn->connect_error);
}



?>