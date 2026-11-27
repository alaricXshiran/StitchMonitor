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

    $total = 0;
    $unitid = "UNIT1";
    if ($result->num_rows > 0) {
        $results = $result->fetch_all();
        $is_even = $result->num_rows % 2 == 0;
        for ($i = 1; $i < $result->num_rows; $i++) {

            $rON = $results[$i - 1];
            $rOFF = $results[($i)];
            $unitid = $rON[2];
            $startTime = new DateTime($rON[0]);
            $endTime = new DateTime($rOFF[0]);

            $difference = $startTime->diff($endTime);

            $daysInSecs = $difference->format('%r%a') * 24 * 60 * 60;
            $hoursInSecs = $difference->h * 60 * 60;
            $minsInSecs = $difference->i * 60;

            $seconds = $daysInSecs + $hoursInSecs + $minsInSecs + $difference->s;

            $total += $seconds;
        }
?>
        <tr>
            <td><?php echo $selectedDate; ?></td>
            <td><?php echo $total / 60; ?>Min(s)</td>
            <td><?php echo $unitid; ?></td>
        </tr>

<?php
    }
    $connect->close();
}
?>