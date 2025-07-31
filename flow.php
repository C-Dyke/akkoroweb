<?php 
    require_once "blog/connect.php";
    $sid = $_GET['sid'];
    $source = $_GET['source'];
    $destination = $_GET['destination'];
    $date = date('Y-m-d H:i:s');

    $sql = "INSERT INTO flow (id, source, destination, date) VALUES ('$sid', '$source', '$destination', '$date')";
    mysqli_query($dbcon, $sql) or die("error" . mysqli_error($dbcon));
?>