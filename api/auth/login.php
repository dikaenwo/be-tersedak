<?php
/**
 * Login API Endpoint
 * POST /api/auth/login.php
 * 
 * Request: { email, password }
 * Response: { success, message, data: { user, token } }
 */

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/jwt.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method tidak diizinkan', 405);
}


$input = getJsonInput();


validateRequired($input, ['email', 'password']);

$email = trim(strtolower($input['email']));
$password = $input['password'];


$pdo = getDBConnection();


$stmt = $pdo->prepare("SELECT id, name, email, password, created_at FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    errorResponse('Email atau password salah', 401);
}


if (!password_verify($password, $user['password'])) {
    errorResponse('Email atau password salah', 401);
}


$token = generateJWT([
    'user_id' => $user['id'],
    'email' => $user['email']
]);


unset($user['password']);

successResponse('Login berhasil', [
    'user' => $user,
    'token' => $token,
    'expires_in' => JWT_EXPIRY
]);
