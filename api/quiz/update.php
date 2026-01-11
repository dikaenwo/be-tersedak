<?php
/**
 * Update Quiz API Endpoint
 * PUT /api/quiz/update.php
 * 
 * Headers: Authorization: Bearer <token>
 * Request: { quiz_id, title?, type?, description? }
 */

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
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

// Build update query
$updates = [];
$params = [];

if (isset($input['title']) && trim($input['title']) !== '') {
    $updates[] = "title = ?";
    $params[] = trim($input['title']);
}

if (isset($input['type'])) {
    $type = strtolower(trim($input['type']));
    if (!in_array($type, ['pre', 'post'])) {
        errorResponse('Type harus "pre" atau "post"');
    }
    $updates[] = "type = ?";
    $params[] = $type;
}

if (isset($input['description'])) {
    $updates[] = "description = ?";
    $params[] = trim($input['description']);
}

if (empty($updates)) {
    errorResponse('Tidak ada data yang diupdate');
}

$params[] = $quizId;
$sql = "UPDATE quizzes SET " . implode(', ', $updates) . " WHERE id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

// Get updated quiz
$stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
$stmt->execute([$quizId]);
$quiz = $stmt->fetch();

// Get question count
$stmt = $pdo->prepare("SELECT COUNT(*) FROM questions WHERE quiz_id = ?");
$stmt->execute([$quizId]);
$quiz['question_count'] = (int) $stmt->fetchColumn();

successResponse('Quiz berhasil diupdate', ['quiz' => $quiz]);
