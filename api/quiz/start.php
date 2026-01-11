<?php
/**
 * Start Quiz Attempt API Endpoint
 * POST /api/quiz/start.php
 * 
 * Headers: Authorization: Bearer <token>
 * Request: { quiz_id }
 * Response: { success, message, data: { attempt_id, quiz, questions } }
 */

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method tidak diizinkan', 405);
}

// Authenticate user
$user = authenticate();

// Get input
$input = getJsonInput();

// Validate required fields
validateRequired($input, ['quiz_id']);

$quizId = (int) $input['quiz_id'];

// Get database connection
$pdo = getDBConnection();

// Check if quiz exists
$stmt = $pdo->prepare("SELECT id, title, type, description FROM quizzes WHERE id = ?");
$stmt->execute([$quizId]);
$quiz = $stmt->fetch();

if (!$quiz) {
    errorResponse('Quiz tidak ditemukan', 404);
}

// Get question count
$stmt = $pdo->prepare("SELECT COUNT(*) FROM questions WHERE quiz_id = ?");
$stmt->execute([$quizId]);
$totalQuestions = (int) $stmt->fetchColumn();

// Create new attempt
$stmt = $pdo->prepare("
    INSERT INTO quiz_attempts (user_id, quiz_id, total_questions) 
    VALUES (?, ?, ?)
");
$stmt->execute([$user['id'], $quizId, $totalQuestions]);
$attemptId = $pdo->lastInsertId();

// Get questions (without correct_answer)
$stmt = $pdo->prepare("
    SELECT id, question_text, option_a, option_b, option_c, option_d 
    FROM questions 
    WHERE quiz_id = ? 
    ORDER BY id ASC
");
$stmt->execute([$quizId]);
$questions = $stmt->fetchAll();

successResponse('Quiz dimulai', [
    'attempt_id' => (int) $attemptId,
    'quiz' => $quiz,
    'questions' => $questions,
    'total_questions' => $totalQuestions
], 201);
