<?php
$dbhost ="localhost";
$dbUser ="root";
$dbPass ="";
$dbName ="php_api_tutorail_1hour";

$mysqli = new mysqli($dbhost, $dbUser, $dbPass, $dbName);

if($mysqli->connect_errno)
{
    $response = array(
        "error" =>true,
        "message" => "Invalid Database Connection Error"
    );

echo json_encode($response);
die();
}


?>