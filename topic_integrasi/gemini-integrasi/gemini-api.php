<?php
// Matikan display error di browser
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Aktifkan log error
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');

// Header JSON
header('Content-Type: application/json');

// Ambil input JSON dari frontend
$rawInput = file_get_contents("php://input");
$input = json_decode($rawInput, true);
$prompt = trim($input['prompt'] ?? '');

if ($prompt === '') {
    echo json_encode(['reply' => 'Prompt kosong']);
    exit;
}

// Ganti dengan API key baru Anda
$apiKey = 'AIzaSyCE-kjcDeF76zp8huzO0XTFyBpvke1iIDU';

// Gunakan model yang valid
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

// Payload request ke Gemini
$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => $prompt]
            ]
        ]
    ]
];

// Inisialisasi cURL
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($ch);
$curlError = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Tangani error cURL
if ($curlError) {
    echo json_encode(['reply' => 'cURL error: ' . $curlError]);
    exit;
}

// Decode response JSON
$result = json_decode($response, true);

// Tangani error response API
if ($httpCode !== 200) {
    $errorMessage = $result['error']['message'] ?? 'Gagal menghubungi Gemini API';
    echo json_encode(['reply' => 'API Error: ' . $errorMessage]);
    exit;
}

// Ambil balasan dari Gemini
$reply = $result['candidates'][0]['content']['parts'][0]['text']
    ?? 'Maaf, saya tidak menemukan jawaban yang sesuai.';

// Kirim balasan ke frontend
echo json_encode(['reply' => $reply]);