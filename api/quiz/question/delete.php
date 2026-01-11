<?php
/**
 * Delete Question API Endpoint
 * DELETE /api/quiz/question/delete.php
 * 
 * Headers: Authorization: Bearer <token>
 * Request: { question_id }
 */

require_once __DIR__ . '/../../../config/cors.php';
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../helpers/response.php';
require_once __DIR__ . '/../../../middleware/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method tidak diizinkan', 405);
}

$user = authenticate();
$input = getJsonInput();

validateRequired($input, ['question_id']);

$questionId = (int) $input['question_id'];

$pdo = getDBConnection();

// Check if question exists
$stmt = $pdo->prepare("SELECT q.*, qz.title as quiz_title FROM questions q JOIN quizzes qz ON q.quiz_id = qz.id WHERE q.id = ?");
$stmt->execute([$questionId]);
$question = $stmt->fetch();

if (!$question) {
    errorResponse('Pertanyaan tidak ditemukan', 404);
}

// Delete question
$stmt = $pdo->prepare("DELETE FROM questions WHERE id = ?");
$stmt->execute([$questionId]);

successResponse('Pertanyaan berhasil dihapus', [
    'deleted_question' => [
        'id' => $question['id'],
        'question_text' => $question['question_text'],
        'quiz_title' => $question['quiz_title']
    ]
]);
