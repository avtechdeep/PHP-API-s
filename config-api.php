<?php

//generic api key
$api_key = $_SERVER["HTTP_API_KEY"] ?? "";
$valid_api_key = "hsdfsklfksjfklasdjfklsjlk488dfk";

//verify by api key in header pass
if($api_key !== $valid_api_key)
{
    header('HTTP/1.1 401 Unauthorized');  //for show error in postman on error json formate
    $response['message'] = "Invalid API Key!";
    echo json_encode($response);
    die();
}


?>