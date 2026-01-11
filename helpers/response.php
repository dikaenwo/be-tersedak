<?php
/**
 * Response Helper
 * Tersedak Care API
 */

/**
 * Send JSON response
 * 
 * @param bool $success
 * @param string $message
 * @param array|null $data
 * @param int $statusCode
 */
function jsonResponse($success, $message, $data = null, $statusCode = 200) {
    http_response_code($statusCode);
    
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response);
    exit;
}

/**
 * Send success response
 */
function successResponse($message, $data = null, $statusCode = 200) {
    jsonResponse(true, $message, $data, $statusCode);
}

/**
 * Send error response
 */
function errorResponse($message, $statusCode = 400) {
    jsonResponse(false, $message, null, $statusCode);
}

/**
 * Get JSON input from request body
 */
function getJsonInput() {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        return [];
    }
    
    return $data;
}

/**
 * Validate required fields
 */
function validateRequired($data, $fields) {
    $missing = [];
    
    foreach ($fields as $field) {
        if (!isset($data[$field])) {
            $missing[] = $field;
        } elseif (is_string($data[$field]) && trim($data[$field]) === '') {
            $missing[] = $field;
        } elseif (is_array($data[$field]) && empty($data[$field])) {
            $missing[] = $field;
        }
    }
    
    if (!empty($missing)) {
        errorResponse('Field berikut wajib diisi: ' . implode(', ', $missing));
    }
    
    return true;
}
