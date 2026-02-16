<?php
// curl_post_object.php

$url = "https://api.restful-api.dev/objects";

// Data to send
$data = [
    "name" => "AUF Student Laptop",
    "data" => [
        "brand" => "Apple",
        "ram" => "32GB",
        "storage" => "1TB SSD"
    ]
];

// Initialize cURL
$ch = curl_init($url);

// cURL options
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($data),
    CURLOPT_HTTPHEADER     => [
        "Content-Type: application/json",
        "Accept: application/json"
    ],
]);

// Execute request
$response = curl_exec($ch);

// Error handling
if ($response === false) {
    echo "cURL Error: " . curl_error($ch);
} else {
    // Output response
    echo $response;
}

curl_close($ch);
?>