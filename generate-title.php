<?php
include('config.php'); // Ensure database connection if needed

header("Content-Type: application/json");

// Secure API Key (replace with actual key)
$api_key = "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"; 

// Check if action is set
$data = json_decode(file_get_contents("php://input"), true);
if (!isset($data['action'])) {
    echo json_encode(["error" => "No action specified."]);
    exit;
}

// Determine prompt based on action
if ($data['action'] === "title") {
    $prompt = "Generate a unique and creative book title.";
} elseif ($data['action'] === "synopsis") {
    if (!isset($data['story']) || trim($data['story']) === "") {
        echo json_encode(["error" => "Story content is missing."]);
        exit;
    }
    $prompt = "Generate a short, engaging synopsis for this story: " . $data['story'];
} else {
    echo json_encode(["error" => "Invalid action."]);
    exit;
}

// OpenAI API Request Data
$request_data = [
    "model" => "gpt-3.5-turbo",
    "messages" => [["role" => "user", "content" => $prompt]],
    "temperature" => 0.7,
    "max_tokens" => 100
];

// cURL Request to OpenAI API
$ch = curl_init("https://api.openai.com/v1/chat/completions");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $api_key"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($request_data));

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Handle API Response
if ($httpCode == 429) {
    echo json_encode(["error" => "Rate limit exceeded. Please try again later."]);
    exit;
} elseif (!$response) {
    echo json_encode(["error" => "Failed to connect to OpenAI API."]);
    exit;
}

// Parse Response
$result = json_decode($response, true);
$output = $result['choices'][0]['message']['content'] ?? "No response generated";

// Send JSON response
if ($data['action'] === "title") {
    echo json_encode(["title" => $output]);
} else {
    echo json_encode(["synopsis" => $output]);
}
?>
