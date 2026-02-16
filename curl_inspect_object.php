<?php
// curl_inspect_object.php

$url = "https://api.restful-api.dev/objects";

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HEADER         => true, // This includes headers in the output (like -i)
    CURLOPT_NOBODY         => false // Set to true if you ONLY wanted headers (-I)
]);

$response = curl_exec($ch);
curl_close($ch);

echo $response;
?>