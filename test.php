<?php
/**
 * API Test Script
 * Tersedak Care API
 * 
 * Access this file in browser to test all endpoints
 */

require_once __DIR__ . '/config/cors.php';
require_once __DIR__ . '/config/database.php';

echo "<h1>Tersedak Care API - Test Results</h1>";
echo "<style>body{font-family:Arial,sans-serif;padding:20px;} pre{background:#f4f4f4;padding:15px;border-radius:5px;overflow-x:auto;} .success{color:green;} .error{color:red;} h2{margin-top:30px;border-bottom:1px solid #ccc;padding-bottom:10px;}</style>";

// Base URL
$baseUrl = 'http://localhost/be-tersedak/api';

// Helper function to make API calls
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
    curl_close($ch);
    
    return [
        'code' => $httpCode,
        'response' => json_decode($response, true),
        'raw' => $response
    ];
}

// Generate unique email for testing
$testEmail = 'test_' . time() . '@example.com';
$testPassword = 'password123';
$testName = 'Test User ' . date('H:i:s');

// ========================================
// Test 1: Register
// ========================================
echo "<h2>1. POST /api/auth/register.php</h2>";
$result = apiCall('POST', $baseUrl . '/auth/register.php', [
    'name' => $testName,
    'email' => $testEmail,
    'password' => $testPassword
]);
echo "<p>Email: <code>$testEmail</code></p>";
echo "<p>Status: <span class='" . ($result['response']['success'] ? 'success' : 'error') . "'>" . $result['code'] . "</span></p>";
echo "<pre>" . json_encode($result['response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";

// ========================================
// Test 2: Login
// ========================================
echo "<h2>2. POST /api/auth/login.php</h2>";
$loginResult = apiCall('POST', $baseUrl . '/auth/login.php', [
    'email' => $testEmail,
    'password' => $testPassword
]);
$token = $loginResult['response']['data']['token'] ?? null;
echo "<p>Status: <span class='" . ($loginResult['response']['success'] ? 'success' : 'error') . "'>" . $loginResult['code'] . "</span></p>";
echo "<pre>" . json_encode($loginResult['response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";

// ========================================
// Test 3: Get Current User
// ========================================
echo "<h2>3. GET /api/auth/me.php (with token)</h2>";
if ($token) {
    $result = apiCall('GET', $baseUrl . '/auth/me.php', null, $token);
    echo "<p>Status: <span class='" . ($result['response']['success'] ? 'success' : 'error') . "'>" . $result['code'] . "</span></p>";
    echo "<pre>" . json_encode($result['response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
} else {
    echo "<p class='error'>Skipped - No token available</p>";
}

// ========================================
// Test 4: Quiz List
// ========================================
echo "<h2>4. GET /api/quiz/list.php</h2>";
$result = apiCall('GET', $baseUrl . '/quiz/list.php');
echo "<p>Status: <span class='" . ($result['response']['success'] ? 'success' : 'error') . "'>" . $result['code'] . "</span></p>";
echo "<pre>" . json_encode($result['response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";

// ========================================
// Test 5: Quiz Questions
// ========================================
echo "<h2>5. GET /api/quiz/questions.php?quiz_id=1</h2>";
$result = apiCall('GET', $baseUrl . '/quiz/questions.php?quiz_id=1');
echo "<p>Status: <span class='" . ($result['response']['success'] ? 'success' : 'error') . "'>" . $result['code'] . "</span></p>";
echo "<p>Total Questions: " . ($result['response']['data']['total_questions'] ?? 0) . "</p>";
// Only show first 3 questions to save space
$questions = $result['response']['data']['questions'] ?? [];
$displayQuestions = array_slice($questions, 0, 3);
echo "<p><em>Showing first 3 of " . count($questions) . " questions:</em></p>";
echo "<pre>" . json_encode($displayQuestions, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";

// ========================================
// Test 6: Start Quiz
// ========================================
echo "<h2>6. POST /api/quiz/start.php</h2>";
if ($token) {
    $startResult = apiCall('POST', $baseUrl . '/quiz/start.php', ['quiz_id' => 1], $token);
    $attemptId = $startResult['response']['data']['attempt_id'] ?? null;
    echo "<p>Status: <span class='" . ($startResult['response']['success'] ? 'success' : 'error') . "'>" . $startResult['code'] . "</span></p>";
    echo "<p>Attempt ID: <code>" . ($attemptId ?? 'N/A') . "</code></p>";
    echo "<pre>" . json_encode([
        'success' => $startResult['response']['success'],
        'message' => $startResult['response']['message'],
        'attempt_id' => $attemptId,
        'quiz' => $startResult['response']['data']['quiz'] ?? null,
        'total_questions' => $startResult['response']['data']['total_questions'] ?? 0
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
    
    // ========================================
    // Test 7: Submit Quiz
    // ========================================
    echo "<h2>7. POST /api/quiz/submit.php</h2>";
    if ($attemptId) {
        // Submit all answers with 'b' (which is correct for most questions)
        $answers = [];
        for ($i = 1; $i <= 10; $i++) {
            $answers[] = ['question_id' => $i, 'answer' => 'b'];
        }
        
        $submitResult = apiCall('POST', $baseUrl . '/quiz/submit.php', [
            'attempt_id' => $attemptId,
            'answers' => $answers
        ], $token);
        
        echo "<p>Status: <span class='" . ($submitResult['response']['success'] ? 'success' : 'error') . "'>" . $submitResult['code'] . "</span></p>";
        echo "<pre>" . json_encode($submitResult['response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
    } else {
        echo "<p class='error'>Skipped - No attempt ID available</p>";
    }
} else {
    echo "<p class='error'>Skipped - No token available</p>";
    echo "<h2>7. POST /api/quiz/submit.php</h2>";
    echo "<p class='error'>Skipped - No token available</p>";
}

// ========================================
// Test 8: Quiz Results
// ========================================
echo "<h2>8. GET /api/quiz/results.php</h2>";
if ($token) {
    $result = apiCall('GET', $baseUrl . '/quiz/results.php', null, $token);
    echo "<p>Status: <span class='" . ($result['response']['success'] ? 'success' : 'error') . "'>" . $result['code'] . "</span></p>";
    echo "<pre>" . json_encode($result['response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
} else {
    echo "<p class='error'>Skipped - No token available</p>";
}

echo "<hr><p><em>Test completed at " . date('Y-m-d H:i:s') . "</em></p>";
