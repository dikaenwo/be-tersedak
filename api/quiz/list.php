<?php
/**
 * List Quizzes API Endpoint
 * GET /api/quiz/list.php
 * 
 * Query params: ?type=pre|post (optional)
 * Response: { success, message, data: { quizzes } }
 */

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';

// Only allow GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    errorResponse('Method tidak diizinkan', 405);
}

// Get database connection
$pdo = getDBConnection();

// Build query
$sql = "SELECT id, title, type, description, created_at FROM quizzes";
$params = [];

// Filter by type if provided
if (isset($_GET['type']) && in_array($_GET['type'], ['pre', 'post'])) {
    $sql .= " WHERE type = ?";
    $params[] = $_GET['type'];
}

$sql .= " ORDER BY type ASC, id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$quizzes = $stmt->fetchAll();

// Add question count for each quiz
foreach ($quizzes as &$quiz) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM questions WHERE quiz_id = ?");
    $stmt->execute([$quiz['id']]);
    $quiz['question_count'] = (int) $stmt->fetchColumn();
}

successResponse('Daftar quiz berhasil diambil', ['quizzes' => $quizzes]);
