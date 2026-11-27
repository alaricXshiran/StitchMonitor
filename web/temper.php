<?php

$dbname = 'worktime';
$dbuser = 'root';  
$dbpass = ''; 
$dbhost = 'localhost'; 

$connect = @mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);

if(!$connect){
	echo "ERROR";
	exit();
}

$status = $_GET["status"];
$unitid = $_GET["unitid"];

$query = "UPDATE temp SET temp='$status',humi='$unitid' WHERE id=1";
$result = mysqli_query($connect,$query);

echo "DONE temp";

?>