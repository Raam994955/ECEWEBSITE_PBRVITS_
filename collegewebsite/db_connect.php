<?php
// db_connect.php
require_once 'config.php';
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
if($conn === false){
    die("ERROR: Could not connect to database. " . mysqli_connect_error());
}
// No closing ?> tag here is recommended