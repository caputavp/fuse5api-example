<?php

require_once "../config/greenteam.config.php";

if (!isset($_POST)) {
    if (!isset($_POST["services"])) {
        echo "No services requested.";
        exit;
    }
}

// add token to authenticate object
// not needed for standalone API requests
$token = "";
if (array_key_exists("token", $_POST)) {
	$token = $_POST["token"];
}
$authenticate = array("apikey" => $apiKey, "token" => $token);

//combine authenticate + services to create POST data
$services = $_POST["services"];
$requestData = array("authenticate" => $authenticate , "services" => $services);
$json = json_encode($requestData);

$apiData = array("data" => $json);

//Configure the API request
$options = array(
    'http' => array(
        'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
        'method'  => 'POST',
        'content' => http_build_query($apiData)
    )
);

$context = stream_context_create($options);
$result = file_get_contents($apiURL, false, $context);
if ($result === FALSE) {
    echo "Error";
}

echo ($result);