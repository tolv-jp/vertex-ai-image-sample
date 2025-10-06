<?php
require __DIR__ . '/vendor/autoload.php';

use Google\Auth\ApplicationDefaultCredentials;
use GuzzleHttp\Client;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$projectId = $_ENV['GCP_PROJECT_ID'];
$location = $_ENV['GCP_LOCATION'] ?? 'global';
$modelId = $_ENV['GEMINI_IMAGE_MODEL'] ?? 'gemini-2.5-flash-image-preview';

$prompt = 'a studio photo of a tiny banana-shaped robot';

// アクセストークンの取得
$scopes = ['https://www.googleapis.com/auth/cloud-platform'];
$creds = ApplicationDefaultCredentials::getCredentials($scopes);
$token = $creds->fetchAuthToken();
$accessToken = $token['access_token'];

$url = sprintf(
    'https://aiplatform.googleapis.com/v1/projects/%s/locations/%s/publishers/google/models/%s:generateContent',
    $projectId, $location, $modelId
);

$payload = [
    'contents' => [[
        'role' => 'user',
        'parts' => [['text' => $prompt]],
    ]],
];

// APIコール
$client = new Client();
$res = $client->post($url, [
    'headers' => [
        'Authorization' => "Bearer {$accessToken}",
        'Content-Type' => 'application/json',
    ],
    'json' => $payload,
    'http_errors' => false,
]);

$body = json_decode((string)$res->getBody(), true);
$imageBase64 = null;
if (!empty($body['candidates'])) {
    foreach ($body['candidates'] as $candidate) {
        $parts = $candidate['content']['parts'] ?? [];
        foreach ($parts as $part) {
            $inlineData = $part['inlineData'] ?? null;
            if (!empty($inlineData['data'])) {
                $imageBase64 = $inlineData['data'];
                break 2;
            }
        }
    }
}

if ($imageBase64 !== null && $imageBase64 !== '') {
    $timestamp = date('Ymd_His', strtotime('now'));
    $filename = sprintf('out_%s.png', $timestamp);
    file_put_contents(__DIR__ . '/out/' . $filename, base64_decode($imageBase64));
    echo "Saved: {$filename}\n";
} else {
    echo "No image found\n";
}
