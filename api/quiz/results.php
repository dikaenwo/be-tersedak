<?php
/**
 * Get Quiz Results/History API Endpoint
 * GET /api/quiz/results.php
 * 
 * Headers: Authorization: Bearer <token>
 * Query params: ?attempt_id=1 (optional, for specific attempt detail)
 * Response: { success, message, data: { attempts, comparison } }
 */

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';

// Only allow GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    errorResponse('Method tidak diizinkan', 405);
}

// Authenticate user
$user = authenticate();

// Get database connection
$pdo = getDBConnection();

// If specific attempt_id is requested
if (isset($_GET['attempt_id']) && is_numeric($_GET['attempt_id'])) {
    $attemptId = (int) $_GET['attempt_id'];
    
    // Get attempt detail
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
    
    // Get answers with questions
    $stmt = $pdo->prepare("
        SELECT 
            ans.question_id,
            ans.selected_answer,
            ans.is_correct,
            q.question_text,
            q.option_a,
            q.option_b,
            q.option_c,
            q.option_d,
            q.correct_answer
        FROM quiz_answers ans
        JOIN questions q ON ans.question_id = q.id
        WHERE ans.attempt_id = ?
        ORDER BY q.id ASC
    ");
    $stmt->execute([$attemptId]);
    $answers = $stmt->fetchAll();
    
    successResponse('Detail hasil quiz', [
        'attempt' => [
            'id' => (int) $attempt['id'],
            'quiz_title' => $attempt['quiz_title'],
            'quiz_type' => $attempt['quiz_type'],
            'score' => (float) $attempt['score'],
            'total_questions' => (int) $attempt['total_questions'],
            'correct_count' => (int) $attempt['correct_count'],
            'started_at' => $attempt['started_at'],
            'completed_at' => $attempt['completed_at']
        ],
        'answers' => $answers
    ]);
}

// Get all attempts for user
$stmt = $pdo->prepare("
    SELECT 
        qa.id,
        qa.quiz_id,
        q.title as quiz_title,
        q.type as quiz_type,
        qa.score,
        qa.total_questions,
        qa.correct_count,
        qa.started_at,
        qa.completed_at
    FROM quiz_attempts qa
    JOIN quizzes q ON qa.quiz_id = q.id
    WHERE qa.user_id = ? AND qa.completed_at IS NOT NULL
    ORDER BY qa.completed_at DESC
");
$stmt->execute([$user['id']]);
$attempts = $stmt->fetchAll();

// Calculate comparison between pre-test and post-test
$preTestScore = null;
$postTestScore = null;

foreach ($attempts as $attempt) {
    if ($attempt['quiz_type'] === 'pre' && $preTestScore === null) {
        $preTestScore = (float) $attempt['score'];
    }
    if ($attempt['quiz_type'] === 'post' && $postTestScore === null) {
        $postTestScore = (float) $attempt['score'];
    }
}

$comparison = null;
if ($preTestScore !== null && $postTestScore !== null) {
    $improvement = $postTestScore - $preTestScore;
    $comparison = [
        'pre_test_score' => $preTestScore,
        'post_test_score' => $postTestScore,
        'improvement' => $improvement,
        'improvement_percentage' => $preTestScore > 0 ? round(($improvement / $preTestScore) * 100, 2) : 0,
        'status' => $improvement > 0 ? 'meningkat' : ($improvement < 0 ? 'menurun' : 'tetap')
    ];
}

successResponse('Riwayat quiz berhasil diambil', [
    'attempts' => $attempts,
    'total_attempts' => count($attempts),
    'comparison' => $comparison
]);
