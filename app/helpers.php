<?php
function view($path, $data = []) {
    extract($data);
    require VIEW_PATH . "/{$path}.php";
}

function redirect($path) {
    header("Location: " . BASE_PATH . $path);
    exit();
}

function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function logAction($action, $details = '') {
    $log = "[" . date('Y-m-d H:i:s') . "] ";
    $log .= "User: " . (Auth::check() ? Auth::user()['email'] : 'Guest') . " - ";
    $log .= "Action: {$action} - ";
    $log .= "Details: {$details}\n";
    
    file_put_contents(LOG_PATH, $log, FILE_APPEND);
}

function logError($message) {
    $log = "[" . date('Y-m-d H:i:s') . "] ERROR: {$message}\n";
    file_put_contents(LOG_PATH, $log, FILE_APPEND);
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validate_csrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}