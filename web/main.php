<!DOCTYPE html>
<html lang="en">

<head>
    <title>Unit Logs</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>

<body onload="loadData();loadDataFullLogs();loadtemp();" style="background-color:powderblue;">

    <div class="container">
        <h2>Unit Logs</h2>
        <span id="temp"  ></span>

        <input class="form-control" type="date" id="datepicker" value="<?php echo date('Y-m-d'); ?>"/>
        <br>
        <button class="btn btn-primary" onclick="loadData();loadDataFullLogs();">Load</button>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Unit ID</th>
                </tr>
            </thead>
            <tbody id="tablebody">
            </tbody>
        </table>

        <table class="table table-striped" id="dbTable">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Unit ID</th>
                </tr>
            </thead>
            <tbody id="tablebodyFullData">
            </tbody>
        </table>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js" integrity="sha512-pumBsjNRGGqkPzKHndZMaAG+bir374sORyzM3uulLV14lN5LyykqNk8eEeUlUkB3U0M4FApyaHraT65ihJhDpQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
setInterval(loadtemp, 1000);
        function loadData() {
            let selectedDate = document.getElementById("datepicker").value;
            if (selectedDate) {
                const xhr = new XMLHttpRequest();
                xhr.open("GET", "http://localhost/IOT/loaddata.php?date=" + selectedDate);
                xhr.send();
                xhr.onload = () => {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        document.getElementById('tablebody').innerHTML = xhr.response;
                    } else {
                        console.log(`Error: ${xhr.status}`);
                    }
                };
            }

        }

        function loadDataFullLogs() {
            let selectedDate = document.getElementById("datepicker").value;
            if (selectedDate) {
                const xhr = new XMLHttpRequest();
                xhr.open("GET", "http://localhost/IOT/loaddatafull.php?date=" + selectedDate);
                xhr.send();
                xhr.onload = () => {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        document.getElementById('tablebodyFullData').innerHTML = xhr.response;
                    } else {
                        console.log(`Error: ${xhr.status}`);
                    }
                };
            }

        }



        function loadtemp() {
            
                
                const xhr = new XMLHttpRequest();
                xhr.open("GET", "http://localhost/IOT/showtemp.php");
                xhr.send();
                xhr.onload = () => {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        document.getElementById('temp').innerHTML = xhr.response;
                    } else {
                        console.log(`Error: ${xhr.status}`);
                    }
                };
            

        }
    </script>
</body>

</html>