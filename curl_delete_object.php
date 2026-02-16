<?php
// curl_delete_object.php

$id = "ff8081819c5368bb019c646317491583";
$url = "https://api.restful-api.dev/objects/" . $id;

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST  => "DELETE", // Specifies the DELETE method
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Status Code: " . $httpCode . "\n";
echo "Response: " . $response;
?>