<?php
/**
 * Create Quiz API Endpoint
 * POST /api/quiz/create.php
 * 
 * Headers: Authorization: Bearer <token>
 * Request: { title, type, description, questions: [{ question_text, option_a, option_b, option_c, option_d, correct_answer }] }
 */

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method tidak diizinkan', 405);
}

$user = authenticate();
$input = getJsonInput();

validateRequired($input, ['title', 'type']);

$title = trim($input['title']);
$type = strtolower(trim($input['type']));
$description = isset($input['description']) ? trim($input['description']) : '';
$questions = $input['questions'] ?? [];

if (!in_array($type, ['pre', 'post'])) {
    errorResponse('Type harus "pre" atau "post"');
}

$pdo = getDBConnection();

try {
    $pdo->beginTransaction();

    // Insert quiz
    $stmt = $pdo->prepare("INSERT INTO quizzes (title, type, description) VALUES (?, ?, ?)");
    $stmt->execute([$title, $type, $description]);
    $quizId = $pdo->lastInsertId();

    // Insert questions if provided
    $questionCount = 0;
    if (!empty($questions) && is_array($questions)) {
        $stmt = $pdo->prepare("
            INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_answer) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        foreach ($questions as $q) {
            if (empty($q['question_text']) || empty($q['option_a']) || empty($q['option_b']) || 
                empty($q['option_c']) || empty($q['option_d']) || empty($q['correct_answer'])) {
                continue;
            }

            $correctAnswer = strtolower(trim($q['correct_answer']));
            if (!in_array($correctAnswer, ['a', 'b', 'c', 'd'])) {
                continue;
            }

            $stmt->execute([
                $quizId,
                trim($q['question_text']),
                trim($q['option_a']),
                trim($q['option_b']),
                trim($q['option_c']),
                trim($q['option_d']),
                $correctAnswer
            ]);
            $questionCount++;
        }
    }

    $pdo->commit();

    // Get created quiz
    $stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
    $stmt->execute([$quizId]);
    $quiz = $stmt->fetch();

    successResponse('Quiz berhasil dibuat', [
        'quiz' => $quiz,
        'questions_added' => $questionCount
    ], 201);

} catch (Exception $e) {
    $pdo->rollBack();
    errorResponse('Gagal membuat quiz: ' . $e->getMessage(), 500);
}
