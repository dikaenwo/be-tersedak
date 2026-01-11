<?php
/**
 * Submit Quiz Answers API Endpoint
 * POST /api/quiz/submit.php
 * 
 * Headers: Authorization: Bearer <token>
 * Request: { attempt_id, answers: [{ question_id, answer }] }
 * Response: { success, message, data: { score, total_questions, correct_count, percentage } }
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
validateRequired($input, ['attempt_id', 'answers']);

$attemptId = (int) $input['attempt_id'];
$answers = $input['answers'];

if (!is_array($answers)) {
    errorResponse('Format answers tidak valid');
}

// Get database connection
$pdo = getDBConnection();

// Check if attempt exists and belongs to user
$stmt = $pdo->prepare("
    SELECT qa.*, q.title as quiz_title, q.type as quiz_type 
    FROM quiz_attempts qa 
    JOIN quizzes q ON qa.quiz_id = q.id 
    WHERE qa.id = ? AND qa.user_id = ?
");
$stmt->execute([$attemptId, $user['id']]);
$attempt = $stmt->fetch();

if (!$attempt) {
    errorResponse('Attempt tidak ditemukan', 404);
}

if ($attempt['completed_at'] !== null) {
    errorResponse('Quiz sudah diselesaikan sebelumnya');
}

// Get all questions for this quiz
$stmt = $pdo->prepare("SELECT id, correct_answer FROM questions WHERE quiz_id = ?");
$stmt->execute([$attempt['quiz_id']]);
$questions = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // id => correct_answer

$correctCount = 0;
$totalQuestions = count($questions);

// Process each answer
foreach ($answers as $answer) {
    if (!isset($answer['question_id']) || !isset($answer['answer'])) {
        continue;
    }
    
    $questionId = (int) $answer['question_id'];
    $selectedAnswer = strtolower(trim($answer['answer']));
    
    // Validate answer
    if (!in_array($selectedAnswer, ['a', 'b', 'c', 'd'])) {
        continue;
    }
    
    // Check if question belongs to this quiz
    if (!isset($questions[$questionId])) {
        continue;
    }
    
    $isCorrect = ($selectedAnswer === $questions[$questionId]) ? 1 : 0;
    
    if ($isCorrect) {
        $correctCount++;
    }
    
    // Save answer
    $stmt = $pdo->prepare("
        INSERT INTO quiz_answers (attempt_id, question_id, selected_answer, is_correct) 
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE selected_answer = VALUES(selected_answer), is_correct = VALUES(is_correct)
    ");
    $stmt->execute([$attemptId, $questionId, $selectedAnswer, $isCorrect]);
}

// Calculate score percentage
$score = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 2) : 0;

// Update attempt with results
$stmt = $pdo->prepare("
    UPDATE quiz_attempts 
    SET score = ?, correct_count = ?, completed_at = NOW() 
    WHERE id = ?
");
$stmt->execute([$score, $correctCount, $attemptId]);

successResponse('Quiz berhasil diselesaikan', [
    'attempt_id' => $attemptId,
    'quiz_title' => $attempt['quiz_title'],
    'quiz_type' => $attempt['quiz_type'],
    'score' => $score,
    'total_questions' => $totalQuestions,
    'correct_count' => $correctCount,
    'wrong_count' => $totalQuestions - $correctCount,
    'percentage' => $score . '%'
]);
