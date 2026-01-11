<?php
/**
 * Quiz Management API Test Script
 */

require_once __DIR__ . '/config/cors.php';
require_once __DIR__ . '/config/database.php';

echo "<h1>Quiz Management API - Test</h1>";
echo "<style>body{font-family:Arial,sans-serif;padding:20px;} pre{background:#f4f4f4;padding:15px;border-radius:5px;overflow-x:auto;max-height:300px;} .success{color:green;} .error{color:red;} h2{margin-top:30px;border-bottom:1px solid #ccc;padding-bottom:10px;}</style>";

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
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    
    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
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

// Step 1: Login to get token
echo "<h2>1. Login untuk mendapatkan token</h2>";
$email = 'admin_' . time() . '@test.com';
apiCall('POST', $baseUrl . '/auth/register.php', [
    'name' => 'Admin Test',
    'email' => $email,
    'password' => 'admin123'
]);

$loginResult = apiCall('POST', $baseUrl . '/auth/login.php', [
    'email' => $email,
    'password' => 'admin123'
]);
$token = $loginResult['response']['data']['token'] ?? null;
echo "<p>Login: <span class='" . ($token ? 'success' : 'error') . "'>" . ($token ? 'OK' : 'FAILED') . "</span></p>";

if (!$token) {
    echo "<p class='error'>Cannot proceed without token</p>";
    exit;
}

// Step 2: Create Quiz
echo "<h2>2. POST /quiz/create.php - Buat Quiz Baru</h2>";
$createResult = apiCall('POST', $baseUrl . '/quiz/create.php', [
    'title' => 'Quiz Test ' . date('H:i:s'),
    'type' => 'pre',
    'description' => 'Quiz untuk testing API',
    'questions' => [
        [
            'question_text' => 'Test pertanyaan 1?',
            'option_a' => 'Opsi A',
            'option_b' => 'Opsi B',
            'option_c' => 'Opsi C',
            'option_d' => 'Opsi D',
            'correct_answer' => 'b'
        ],
        [
            'question_text' => 'Test pertanyaan 2?',
            'option_a' => 'Pilihan A',
            'option_b' => 'Pilihan B',
            'option_c' => 'Pilihan C',
            'option_d' => 'Pilihan D',
            'correct_answer' => 'c'
        ]
    ]
], $token);

$quizId = $createResult['response']['data']['quiz']['id'] ?? null;
echo "<p>Status: <span class='" . ($createResult['response']['success'] ? 'success' : 'error') . "'>" . $createResult['code'] . "</span></p>";
echo "<p>Quiz ID: <code>" . ($quizId ?? 'N/A') . "</code></p>";
echo "<pre>" . json_encode($createResult['response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";

// Step 3: Update Quiz
echo "<h2>3. PUT /quiz/update.php - Update Quiz</h2>";
if ($quizId) {
    $updateResult = apiCall('PUT', $baseUrl . '/quiz/update.php', [
        'quiz_id' => $quizId,
        'title' => 'Quiz Updated ' . date('H:i:s'),
        'description' => 'Deskripsi yang sudah diupdate'
    ], $token);
    
    echo "<p>Status: <span class='" . ($updateResult['response']['success'] ? 'success' : 'error') . "'>" . $updateResult['code'] . "</span></p>";
    echo "<pre>" . json_encode($updateResult['response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
} else {
    echo "<p class='error'>Skipped - No quiz ID</p>";
}

// Step 4: Add Question
echo "<h2>4. POST /quiz/question/add.php - Tambah Pertanyaan</h2>";
if ($quizId) {
    $addResult = apiCall('POST', $baseUrl . '/quiz/question/add.php', [
        'quiz_id' => $quizId,
        'questions' => [
            [
                'question_text' => 'Pertanyaan tambahan 1?',
                'option_a' => 'A1',
                'option_b' => 'B1',
                'option_c' => 'C1',
                'option_d' => 'D1',
                'correct_answer' => 'a'
            ],
            [
                'question_text' => 'Pertanyaan tambahan 2?',
                'option_a' => 'A2',
                'option_b' => 'B2',
                'option_c' => 'C2',
                'option_d' => 'D2',
                'correct_answer' => 'd'
            ]
        ]
    ], $token);
    
    $addedQuestions = $addResult['response']['data']['questions'] ?? [];
    $questionIdToUpdate = $addedQuestions[0]['id'] ?? null;
    $questionIdToDelete = $addedQuestions[1]['id'] ?? null;
    
    echo "<p>Status: <span class='" . ($addResult['response']['success'] ? 'success' : 'error') . "'>" . $addResult['code'] . "</span></p>";
    echo "<pre>" . json_encode($addResult['response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
} else {
    echo "<p class='error'>Skipped - No quiz ID</p>";
}

// Step 5: Update Question
echo "<h2>5. PUT /quiz/question/update.php - Update Pertanyaan</h2>";
if (isset($questionIdToUpdate)) {
    $updateQResult = apiCall('PUT', $baseUrl . '/quiz/question/update.php', [
        'question_id' => $questionIdToUpdate,
        'question_text' => 'Pertanyaan yang sudah diupdate?',
        'correct_answer' => 'c'
    ], $token);
    
    echo "<p>Status: <span class='" . ($updateQResult['response']['success'] ? 'success' : 'error') . "'>" . $updateQResult['code'] . "</span></p>";
    echo "<pre>" . json_encode($updateQResult['response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
} else {
    echo "<p class='error'>Skipped - No question ID</p>";
}

// Step 6: Delete Question
echo "<h2>6. DELETE /quiz/question/delete.php - Hapus Pertanyaan</h2>";
if (isset($questionIdToDelete)) {
    $deleteQResult = apiCall('DELETE', $baseUrl . '/quiz/question/delete.php', [
        'question_id' => $questionIdToDelete
    ], $token);
    
    echo "<p>Status: <span class='" . ($deleteQResult['response']['success'] ? 'success' : 'error') . "'>" . $deleteQResult['code'] . "</span></p>";
    echo "<pre>" . json_encode($deleteQResult['response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
} else {
    echo "<p class='error'>Skipped - No question ID</p>";
}

// Step 7: Delete Quiz
echo "<h2>7. DELETE /quiz/delete.php - Hapus Quiz</h2>";
if ($quizId) {
    $deleteResult = apiCall('DELETE', $baseUrl . '/quiz/delete.php', [
        'quiz_id' => $quizId
    ], $token);
    
    echo "<p>Status: <span class='" . ($deleteResult['response']['success'] ? 'success' : 'error') . "'>" . $deleteResult['code'] . "</span></p>";
    echo "<pre>" . json_encode($deleteResult['response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
} else {
    echo "<p class='error'>Skipped - No quiz ID</p>";
}

// Summary
echo "<hr><h2>📊 Ringkasan Test</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse:collapse;'>";
echo "<tr><th>Endpoint</th><th>Status</th></tr>";
echo "<tr><td>Create Quiz</td><td class='" . (($createResult['response']['success'] ?? false) ? 'success' : 'error') . "'>" . (($createResult['response']['success'] ?? false) ? '✅ OK' : '❌ FAIL') . "</td></tr>";
echo "<tr><td>Update Quiz</td><td class='" . (($updateResult['response']['success'] ?? false) ? 'success' : 'error') . "'>" . (($updateResult['response']['success'] ?? false) ? '✅ OK' : '❌ FAIL') . "</td></tr>";
echo "<tr><td>Add Question</td><td class='" . (($addResult['response']['success'] ?? false) ? 'success' : 'error') . "'>" . (($addResult['response']['success'] ?? false) ? '✅ OK' : '❌ FAIL') . "</td></tr>";
echo "<tr><td>Update Question</td><td class='" . (($updateQResult['response']['success'] ?? false) ? 'success' : 'error') . "'>" . (($updateQResult['response']['success'] ?? false) ? '✅ OK' : '❌ FAIL') . "</td></tr>";
echo "<tr><td>Delete Question</td><td class='" . (($deleteQResult['response']['success'] ?? false) ? 'success' : 'error') . "'>" . (($deleteQResult['response']['success'] ?? false) ? '✅ OK' : '❌ FAIL') . "</td></tr>";
echo "<tr><td>Delete Quiz</td><td class='" . (($deleteResult['response']['success'] ?? false) ? 'success' : 'error') . "'>" . (($deleteResult['response']['success'] ?? false) ? '✅ OK' : '❌ FAIL') . "</td></tr>";
echo "</table>";

echo "<p><em>Test selesai pada " . date('Y-m-d H:i:s') . "</em></p>";
