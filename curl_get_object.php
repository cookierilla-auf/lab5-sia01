<?php
// curl_get_objects.php


// API endpoint you want to call
$url = "https://api.restful-api.dev/objects/1";


// Initialize cURL
$ch = curl_init($url);


// cURL options
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPGET        => true,
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_HTTPHEADER     => [
        "Accept: application/json"
        // "Authorization: Bearer YOUR_TOKEN", // if needed
    ]
]);


// Execute request
$response = curl_exec($ch);


// Error handling
if ($response === false) {
    http_response_code(500);
    echo json_encode([
        "error" => curl_error($ch)
    ]);
    curl_close($ch);
    exit;
}


// HTTP status code
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);


// Output response
http_response_code($httpCode);
header("Content-Type: application/json");
echo $response;