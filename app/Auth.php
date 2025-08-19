<?php
class Auth {
    public static function attempt($email, $password) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $user = $stmt->fetch();
		
        if ($user && password_verify($password, $user['password'])) {	
            self::login($user);
            return true;
        }
        
        return false;
    }
    
    public static function login($user) {
        // Regenerate session ID to prevent fixation
        session_regenerate_id(true);
        
        // Store user in session
        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'name' => $user['name'],
            'role' => $user['role'],
            'ip' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT']
        ];
    }
    
    public static function logout() {
        // Clear session
        $_SESSION = [];
        
        // Destroy session
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
    }
    
    public static function check() {
        return isset($_SESSION['user']);
    }
    
    public static function user() {
        return $_SESSION['user'] ?? null;
    }
    
    public static function isAdmin() {
        return self::check() && $_SESSION['user']['role'] === 'admin';
    }
    
    public static function validateSession() {
        if (!self::check()) return false;
        
        $user = $_SESSION['user'];
        
        // Check IP and User Agent for session hijacking
        if ($user['ip'] !== $_SERVER['REMOTE_ADDR'] || $user['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
            self::logout();
            return false;
        }
        
        return true;
    }
}