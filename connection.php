<?php
mysqli_report(MYSQLI_REPORT_STRICT | MYSQLI_REPORT_ERROR);

$hostname = "localhost";
$username = "root";
$password = "";
$database = "todo";

try {
    $conn = mysqli_connect($hostname, $username, $password, $database);
} catch (mysqli_sql_exception $e) {
    echo $e->getMessage();
}

?>