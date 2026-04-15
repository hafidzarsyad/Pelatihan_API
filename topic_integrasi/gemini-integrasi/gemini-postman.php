<?php
// Matikan error agar tidak tampil di browser (lebih aman untuk production)
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Simpan error ke file log
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');

// Set response selalu dalam format JSON
header('Content-Type: application/json');

// Hanya izinkan method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // 405 = Method Not Allowed
    echo json_encode([
        'status' => false,
        'message' => 'Method tidak diizinkan. Gunakan POST.'
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Ambil input dari x-www-form-urlencoded
| Contoh body Postman:
| prompt = Jelaskan apa itu REST API
| api_key = API_KEY_BARU_ANDA
|--------------------------------------------------------------------------
*/
// Ambil parameter prompt dari body POST
$prompt = isset($_POST['prompt']) ? trim($_POST['prompt']) : '';
// Ambil parameter api_key dari body POST
$apiKey = isset($_POST['api_key']) ? trim($_POST['api_key']) : '';

// Validasi input prompt
if ($prompt === '') {
    http_response_code(400); // 400 = Bad Request
    echo json_encode([
        'status' => false,
        'message' => 'Parameter prompt wajib diisi.'
    ]);
    exit;
}

// Validasi input api_key
if ($apiKey === '') {
    http_response_code(400);
    echo json_encode([
        'status' => false,
        'message' => 'Parameter api_key wajib diisi.'
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Endpoint Gemini
| Anda bisa ganti model jika perlu
|--------------------------------------------------------------------------
*/
// Tentukan model Gemini yang digunakan
$model = 'gemini-2.5-flash';
// URL endpoint API Gemini
$url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

/*
|--------------------------------------------------------------------------
| Payload JSON ke Gemini
|--------------------------------------------------------------------------
*/
// Payload yang dikirim ke API Gemini
$payload = [
    "contents" => [
        [
            "parts" => [
                [
                    "text" => $prompt // isi prompt dari user
                ]
            ]
        ]
    ]
];

// Inisialisasi cURL untuk request ke Gemini
$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true, // hasil dikembalikan sebagai string
    CURLOPT_POST => true,           // gunakan method POST
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'x-goog-api-key: ' . $apiKey // sertakan API key di header
    ],
    CURLOPT_POSTFIELDS => json_encode($payload), // data JSON dikirim
    CURLOPT_TIMEOUT => 60 // batas waktu request 60 detik
]);

// Eksekusi request
$response = curl_exec($ch);
// Ambil error dari cURL jika ada
$curlError = curl_error($ch);
// Ambil kode HTTP response
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// Tutup koneksi cURL
curl_close($ch);

// Jika ada error cURL
if ($curlError) {
    http_response_code(500); // 500 = Internal Server Error
    echo json_encode([
        'status' => false,
        'message' => 'cURL error: ' . $curlError
    ]);
    exit;
}

// Decode response JSON dari Gemini
$result = json_decode($response, true);

// Jika API Google mengembalikan error (bukan 200 OK)
if ($httpCode !== 200) {
    $errorMessage = $result['error']['message'] ?? 'Gagal menghubungi Gemini API';
    http_response_code($httpCode);
    echo json_encode([
        'status' => false,
        'message' => $errorMessage,
        'raw_response' => $result // sertakan response mentah untuk debugging
    ]);
    exit;
}

// Ambil jawaban dari model Gemini
$reply = $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Tidak ada jawaban dari Gemini.';

// Output akhir dalam format JSON
echo json_encode([
    'status' => true,
    'message' => 'Berhasil',
    'prompt' => $prompt,
    'reply' => $reply
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
