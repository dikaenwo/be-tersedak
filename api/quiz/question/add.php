<?php
/**
 * Add Question to Quiz API Endpoint
 * POST /api/quiz/question/add.php
 * 
 * Headers: Authorization: Bearer <token>
 * Request: { quiz_id, question_text, option_a, option_b, option_c, option_d, correct_answer }
 * Or bulk: { quiz_id, questions: [{ question_text, option_a, option_b, option_c, option_d, correct_answer }] }
 */

require_once __DIR__ . '/../../../config/cors.php';
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../helpers/response.php';
require_once __DIR__ . '/../../../middleware/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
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

$addedQuestions = [];

// Check if bulk insert (questions array)
if (isset($input['questions']) && is_array($input['questions'])) {
    $questions = $input['questions'];
} else {
    // Single question
    $questions = [$input];
}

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

    $addedQuestions[] = [
        'id' => (int) $pdo->lastInsertId(),
        'question_text' => trim($q['question_text']),
        'correct_answer' => $correctAnswer
    ];
}

if (empty($addedQuestions)) {
    errorResponse('Tidak ada pertanyaan yang valid untuk ditambahkan');
}

successResponse('Pertanyaan berhasil ditambahkan', [
    'quiz_id' => $quizId,
    'questions_added' => count($addedQuestions),
    'questions' => $addedQuestions
], 201);
