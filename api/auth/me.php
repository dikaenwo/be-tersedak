<?php
/**
 * Get Current User API Endpoint
 * GET /api/auth/me.php
 * 
 * Headers: Authorization: Bearer <token>
 * Response: { success, message, data: { user } }
 */

require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';


if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    errorResponse('Method tidak diizinkan', 405);
}


$user = authenticate();

successResponse('Data user berhasil diambil', ['user' => $user]);
