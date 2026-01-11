<?php
/**
 * Auth Middleware
 * Tersedak Care API
 */

require_once __DIR__ . '/../helpers/jwt.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../config/database.php';

/**
 * Authenticate user from JWT token
 * Returns user data if authenticated, exits with error otherwise
 * 
 * @return array User data
 */
function authenticate() {
    $token = getBearerToken();
    
    if (!$token) {
        errorResponse('Token tidak ditemukan. Silakan login terlebih dahulu.', 401);
    }
    
    $payload = validateJWT($token);
    
    if (!$payload) {
        errorResponse('Token tidak valid atau sudah kadaluarsa.', 401);
    }
    
    // Get user from database
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT id, name, email, created_at FROM users WHERE id = ?");
    $stmt->execute([$payload['user_id']]);
    $user = $stmt->fetch();
    
    if (!$user) {
        errorResponse('User tidak ditemukan.', 401);
    }
    
    return $user;
}

/**
 * Optional authentication - returns user if token exists and valid, null otherwise
 * 
 * @return array|null User data or null
 */
function optionalAuth() {
    $token = getBearerToken();
    
    if (!$token) {
        return null;
    }
    
    $payload = validateJWT($token);
    
    if (!$payload) {
        return null;
    }
    
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT id, name, email, created_at FROM users WHERE id = ?");
    $stmt->execute([$payload['user_id']]);
    
    return $stmt->fetch() ?: null;
}
