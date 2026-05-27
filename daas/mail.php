<?php
header('Content-Type: application/json');

// Get the raw POST data
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

// Check if data is a valid array before proceeding.
if (!is_array($data)) {
    echo json_encode(['success' => false, 'message' => 'Invalid data received.']);
    exit;
}

// --- Data Sanitization ---
// This part is kept to prevent cross-site scripting (XSS) attacks.
$sanitizedData = [
    'name' => htmlspecialchars(strip_tags($data['name'] ?? '')),
    'email' => filter_var($data['email'] ?? '', FILTER_SANITIZE_EMAIL),
    'phone' => htmlspecialchars(strip_tags($data['phone'] ?? '')),
    'company' => htmlspecialchars(strip_tags($data['company'] ?? '')),
    'message' => htmlspecialchars(strip_tags($data['message'] ?? ''))
];

// --- Send data to Google Apps Script ---
// IMPORTANT: You must replace this with the actual URL from your deployed Google Apps Script.
$appsScriptUrl = 'https://script.google.com/macros/s/AKfycbwMoYZJiWdfvAxp2olTod_AxDXOghczHnqVsHIOvyvYenjebtfQ_oT_BMfBotvk9e2s/exec'; 

$ch = curl_init($appsScriptUrl);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($sanitizedData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
$response = curl_exec($ch);
curl_close($ch);

// Use a more reliable check for a successful response.
if ($response !== false) {
    echo json_encode(['success' => true, 'redirect' => 'thankyou.php']);
} else {
    // Log the error for debugging
    error_log('Google Apps Script Error: ' . ($response ? $response : 'No response from script.'));
    echo json_encode(['success' => false, 'message' => 'Failed to save your message. Please try again later.']);
}
?>
