<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "worktime";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM temp";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
    echo  "TEMPERATURE: " . $row["temp"]. "<br>HUMIDITY: " . $row["humi"]. "<br><br><br>";
  }
} else {
  echo "0 results";
}
$conn->close();
?>