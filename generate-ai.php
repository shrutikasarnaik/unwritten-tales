<?php
header("Content-Type: application/json");

// OpenAI API Key (Replace with your actual key)
$api_key = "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"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if ($data["action"] == "title") {
        $prompt = "Generate a creative book title.";
    } elseif ($data["action"] == "synopsis" && !empty($data["story"])) {
        $prompt = "Write a short synopsis for this story: " . $data["story"];
    } else {
        echo json_encode(["error" => "Invalid request"]);
        exit();
    }

    // OpenAI API request data
    $payload = [
        "model" => "gpt-3.5-turbo",
        "messages" => [["role" => "user", "content" => $prompt]],
        "temperature" => 0.7
    ];

    $ch = curl_init("https://api.openai.com/v1/chat/completions");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Authorization: Bearer $api_key"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    $output = $result['choices'][0]['message']['content'] ?? "No response from AI";

    echo json_encode(["result" => $output]);
    exit();
}
