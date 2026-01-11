<?php
/**
 * Get Quiz Questions API Endpoint
 * GET /api/quiz/questions.php?quiz_id=1
 * 
 * Response: { success, message, data: { quiz, questions } }
 */

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';

// Only allow GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    errorResponse('Method tidak diizinkan', 405);
}

// Validate quiz_id
if (!isset($_GET['quiz_id']) || !is_numeric($_GET['quiz_id'])) {
    errorResponse('Parameter quiz_id wajib diisi');
}

$quizId = (int) $_GET['quiz_id'];

// Get database connection
$pdo = getDBConnection();

// Get quiz
$stmt = $pdo->prepare("SELECT id, title, type, description FROM quizzes WHERE id = ?");
$stmt->execute([$quizId]);
$quiz = $stmt->fetch();

if (!$quiz) {
    errorResponse('Quiz tidak ditemukan', 404);
}

// Get questions (without correct_answer for security)
$stmt = $pdo->prepare("
    SELECT id, question_text, option_a, option_b, option_c, option_d 
    FROM questions 
    WHERE quiz_id = ? 
    ORDER BY id ASC
");
$stmt->execute([$quizId]);
$questions = $stmt->fetchAll();

successResponse('Pertanyaan quiz berhasil diambil', [
    'quiz' => $quiz,
    'questions' => $questions,
    'total_questions' => count($questions)
]);
