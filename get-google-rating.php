<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

$apiKey = "AIzaSyCy9s9b7vwqzWN8Oygm6Dwt5u1DaUpfkXM";

// ✅ Latest working Place ID
$placeId = "ChIJzWMQ0ARnUjoR7KE809ukgAw";

$url = "https://maps.googleapis.com/maps/api/place/details/json?place_id={$placeId}&fields=rating,user_ratings_total&key={$apiKey}";

// cURL request
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL            => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 10,
]);

$response = curl_exec($ch);

if (curl_errno($ch) || ! $response) {
    echo json_encode([
        "rating" => 0,
        "total"  => 0,
    ]);
    exit;
}

curl_close($ch);

$data = json_decode($response, true);

// Validate response
if (($data['status'] ?? '') !== 'OK') {
    echo json_encode([
        "rating" => 0,
        "total"  => 0,
    ]);
    exit;
}

echo json_encode([
    "rating" => $data['result']['rating'] ?? 0,
    "total"  => $data['result']['user_ratings_total'] ?? 0,
]);
