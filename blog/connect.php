<?php
session_start();

$dbhost = "localhost";
$dbuser = "chris";
$dbpass = "CHANGEME";
$dbname = "akkoro";

$dbcon = mysqli_connect($dbhost, $dbuser, $dbpass);

if (!$dbcon) {
    die("Connection failed" . mysqli_connect_error());
}
mysqli_select_db($dbcon, $dbname);