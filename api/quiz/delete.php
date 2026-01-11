<?php
/**
 * Delete Quiz API Endpoint
 * DELETE /api/quiz/delete.php
 * 
 * Headers: Authorization: Bearer <token>
 * Request: { quiz_id }
 */

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method tidak diizinkan', 405);
}

$user = authenticate();
$input = getJsonInput();

validateRequired($input, ['quiz_id']);

$quizId = (int) $input['quiz_id'];

$pdo = getDBConnection();

// Check if quiz exists
$stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
$stmt->execute([$quizId]);
$quiz = $stmt->fetch();

if (!$quiz) {
    errorResponse('Quiz tidak ditemukan', 404);
}

// Check if quiz has attempts
$stmt = $pdo->prepare("SELECT COUNT(*) FROM quiz_attempts WHERE quiz_id = ?");
$stmt->execute([$quizId]);
$attemptCount = (int) $stmt->fetchColumn();

if ($attemptCount > 0) {
    errorResponse("Quiz tidak dapat dihapus karena sudah memiliki $attemptCount pengerjaan. Hapus history pengerjaan terlebih dahulu atau arsipkan quiz ini.");
}

// Delete quiz (questions will be deleted via CASCADE)
$stmt = $pdo->prepare("DELETE FROM quizzes WHERE id = ?");
$stmt->execute([$quizId]);

successResponse('Quiz berhasil dihapus', [
    'deleted_quiz' => $quiz
]);
