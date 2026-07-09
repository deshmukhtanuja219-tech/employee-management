<?php
$host="my-database.c2tcmemk247u.us-east-1.rds.amazonaws.com";
$user="tanuja";
$password = "tanuja12345";
$database="mysql";

$conn = mysqli_connect($host, $ user, $password, $database);

if(!$conn){
  dile("connection failed: " .
       mysqli_connect_error());
}

?>
