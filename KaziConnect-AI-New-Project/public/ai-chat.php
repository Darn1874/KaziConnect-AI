
<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit;
}

// Read API settings from the project root .env file.
$envFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';

if (is_file($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim(trim($value), "\"'");

        if (!getenv($key)) {
            putenv($key . '=' . $value);
        }
    }
}

$apiKey = getenv('OPENAI_API_KEY') ?: '';
$model = getenv('OPENAI_MODEL') ?: 'gpt-6.2-sol';

if ($apiKey === '') {
    http_response_code(503);
    echo json_encode([
        'error' => 'The AI assistant is not configured yet. Please add your OpenAI API key to the project .env file.'
    ]);
    exit;
}

$payload = json_decode(file_get_contents('php://input'), true);

$message = trim((string)($payload['message'] ?? ''));

if ($message === '' || mb_strlen($message) > 2000) {
    http_response_code(422);
    echo json_encode(['error' => 'Please enter a message of up to 2,000 characters.']);
    exit;
}

// Keep only a small amount of recent conversation history.
$history = $payload['history'] ?? [];
$input = [];

if (is_array($history)) {
    foreach (array_slice($history, -10) as $item) {
        if (!is_array($item)) {
            continue;
        }

        $role = $item['role'] ?? '';
        $content = trim((string)($item['content'] ?? ''));

        if (
            in_array($role, ['user', 'assistant'], true) &&
            $content !== '' &&
            mb_strlen($content) <= 2000
        ) {
            $input[] = [
                'role' => $role,
                'content' => $content
            ];
        }
    }
}

$input[] = [
    'role' => 'user',
    'content' => $message
];

$requestBody = [
    'model' => $model,
    'instructions' => 'You are KaziConnect AI, the helpful employment assistant for KaziConnect AI, a job marketplace serving Kenya and international job seekers. Help people find work, understand job requirements, prepare CVs and cover letters, and guide employers on posting vacancies. KaziConnect supports all kinds of workers including domestic workers, cleaners, farm workers, drivers, hospitality workers, tradespeople, graduates and professionals. Education is not required for every job. Give practical, clear, friendly answers. Do not invent vacancies, employers, salaries, deadlines or application links. Explain that users should verify job details on the actual vacancy listing. Never ask users for passwords, payment PINs or sensitive account credentials.',
    'input' => $input,
    'max_output_tokens' => 700
];

$ch = curl_init('https://api.openai.com/v1/responses');

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey
    ],
    CURLOPT_POSTFIELDS => json_encode($requestBody),
    CURLOPT_CONNECTTIMEOUT => 15,
    CURLOPT_TIMEOUT => 60
]);

$response = curl_exec($ch);
$curlError = curl_error($ch);
$status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($response === false) {
    http_response_code(502);
    echo json_encode(['error' => 'Could not connect to the AI service. Please try again.']);
    exit;
}

$data = json_decode($response, true);

if ($status < 200 || $status >= 300) {
    error_log('KaziConnect AI API error: ' . $response);

    http_response_code(502);
    echo json_encode([
        'error' => 'The AI service could not process your request. Please try again later.'
    ]);
    exit;
}

// Extract generated text from the Responses API output.
$answer = '';

foreach (($data['output'] ?? []) as $output) {
    if (($output['type'] ?? '') !== 'message') {
        continue;
    }

    foreach (($output['content'] ?? []) as $content) {
        if (($content['type'] ?? '') === 'output_text') {
            $answer .= $content['text'] ?? '';
        }
    }
}

$answer = trim($answer);

if ($answer === '') {
    http_response_code(502);
    echo json_encode(['error' => 'The AI returned an empty response. Please try again.']);
    exit;
}

echo json_encode([
    'reply' => $answer
], JSON_UNESCAPED_UNICODE);
