<?php
/**
 * Update Question API Endpoint
 * PUT /api/quiz/question/update.php
 * 
 * Headers: Authorization: Bearer <token>
 * Request: { question_id, question_text?, option_a?, option_b?, option_c?, option_d?, correct_answer? }
 */

require_once __DIR__ . '/../../../config/cors.php';
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../helpers/response.php';
require_once __DIR__ . '/../../../middleware/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method tidak diizinkan', 405);
}

$user = authenticate();
$input = getJsonInput();

validateRequired($input, ['question_id']);

$questionId = (int) $input['question_id'];

$pdo = getDBConnection();

// Check if question exists
$stmt = $pdo->prepare("SELECT * FROM questions WHERE id = ?");
$stmt->execute([$questionId]);
$question = $stmt->fetch();

if (!$question) {
    errorResponse('Pertanyaan tidak ditemukan', 404);
}

// Build update query
$updates = [];
$params = [];

$fields = ['question_text', 'option_a', 'option_b', 'option_c', 'option_d'];
foreach ($fields as $field) {
    if (isset($input[$field]) && trim($input[$field]) !== '') {
        $updates[] = "$field = ?";
        $params[] = trim($input[$field]);
    }
}

if (isset($input['correct_answer'])) {
    $correctAnswer = strtolower(trim($input['correct_answer']));
    if (!in_array($correctAnswer, ['a', 'b', 'c', 'd'])) {
        errorResponse('correct_answer harus a, b, c, atau d');
    }
    $updates[] = "correct_answer = ?";
    $params[] = $correctAnswer;
}

if (empty($updates)) {
    errorResponse('Tidak ada data yang diupdate');
}

$params[] = $questionId;
$sql = "UPDATE questions SET " . implode(', ', $updates) . " WHERE id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

// Get updated question
$stmt = $pdo->prepare("SELECT * FROM questions WHERE id = ?");
$stmt->execute([$questionId]);
$question = $stmt->fetch();

successResponse('Pertanyaan berhasil diupdate', ['question' => $question]);
