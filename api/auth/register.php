<?php
/**
 * Register API Endpoint
 * POST /api/auth/register.php
 * 
 * Request: { name, email, password }
 * Response: { success, message, data: { user } }
 */

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method tidak diizinkan', 405);
}


$input = getJsonInput();


validateRequired($input, ['name', 'email', 'password']);

$name = trim($input['name']);
$email = trim(strtolower($input['email']));
$password = $input['password'];


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    errorResponse('Format email tidak valid');
}


if (strlen($password) < 6) {
    errorResponse('Password minimal 6 karakter');
}


$pdo = getDBConnection();


$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->fetch()) {
    errorResponse('Email sudah terdaftar');
}


$hashedPassword = password_hash($password, PASSWORD_DEFAULT);


$stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->execute([$name, $email, $hashedPassword]);

$userId = $pdo->lastInsertId();


$stmt = $pdo->prepare("SELECT id, name, email, created_at FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

successResponse('Registrasi berhasil', ['user' => $user], 201);
