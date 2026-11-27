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

$query = "INSERT INTO testtable(typex,unitid) VALUES ('$status','$unitid')";
$result = mysqli_query($connect,$query);

echo "DONE";

?>