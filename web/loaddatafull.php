<?php

if (isset($_GET['date'])) {
    $selectedDate = $_GET["date"];

    $dbname = 'worktime';
    $dbuser = 'root';
    $dbpass = '';
    $dbhost = 'localhost';

    $connect = @mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

    if (!$connect) {
        echo "ERROR";
        exit();
    }

    $sql = "SELECT * from testtable WHERE date LIKE '$selectedDate%' ORDER BY date;";
    $result = $connect->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
?>
            <tr>
                <td><?php echo $row["date"]; ?></td>
                <td><?php echo $row["typex"]; ?></td>
                <td><?php echo $row["unitid"]; ?></td>
            </tr>
    <?php
        }
    }
    ?>


<?php

    $connect->close();
}
?>