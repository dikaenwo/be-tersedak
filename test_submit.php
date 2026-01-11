<?php
/**
 * Direct Submit Test
 */
require_once __DIR__ . '/config/cors.php';
require_once __DIR__ . '/config/database.php';

$baseUrl = 'http://localhost/be-tersedak/api';

function apiCall($method, $url, $data = null, $token = null) {
    $ch = curl_init();
    
    $headers = ['Content-Type: application/json'];
    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    return [
        'code' => $httpCode,
        'response' => $response,
        'error' => $error
    ];
}

echo "<h1>Submit Test</h1>";

// Step 1: Register new user
$email = 'submit_test_' . time() . '@test.com';
echo "<h2>1. Register</h2>";
$result = apiCall('POST', $baseUrl . '/auth/register.php', [
    'name' => 'Submit Test',
    'email' => $email,
    'password' => 'test123'
]);
echo "<pre>" . $result['response'] . "</pre>";

// Step 2: Login
echo "<h2>2. Login</h2>";
$result = apiCall('POST', $baseUrl . '/auth/login.php', [
    'email' => $email,
    'password' => 'test123'
]);
echo "<pre>" . $result['response'] . "</pre>";
$data = json_decode($result['response'], true);
$token = $data['data']['token'] ?? null;
echo "<p>Token: " . ($token ? 'OK' : 'FAILED') . "</p>";

// Step 3: Start Quiz
echo "<h2>3. Start Quiz</h2>";
$result = apiCall('POST', $baseUrl . '/quiz/start.php', ['quiz_id' => 1], $token);
echo "<pre>" . $result['response'] . "</pre>";
$data = json_decode($result['response'], true);
$attemptId = $data['data']['attempt_id'] ?? null;
echo "<p>Attempt ID: " . ($attemptId ?? 'FAILED') . "</p>";

// Step 4: Submit (minimal - just 1 answer)
echo "<h2>4. Submit Quiz (1 answer)</h2>";
$result = apiCall('POST', $baseUrl . '/quiz/submit.php', [
    'attempt_id' => $attemptId,
    'answers' => [
        ['question_id' => 1, 'answer' => 'b']
    ]
], $token);
echo "<p>HTTP Code: " . $result['code'] . "</p>";
echo "<p>CURL Error: " . ($result['error'] ?: 'none') . "</p>";
echo "<p>Raw Response:</p>";
echo "<pre>" . htmlspecialchars($result['response']) . "</pre>";

// Step 5: Results
echo "<h2>5. Results</h2>";
$result = apiCall('GET', $baseUrl . '/quiz/results.php', null, $token);
echo "<pre>" . $result['response'] . "</pre>";
