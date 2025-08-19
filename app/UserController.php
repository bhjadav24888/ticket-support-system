<?php
class UserController {
    public function showLogin() { 
        if (Auth::check()) {
            redirect('/');
        }
        view('auth/login');
    }
    
    public function login() {
		
		if (!validate_csrf($_POST['csrf_token'] ?? '')) {
            logError("CSRF token validation failed during login attempt");
            $_SESSION['error'] = "Invalid request. Please try again.";
            redirect('/login');
        }
        
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $_SESSION['error'] = "Please fill in all fields.";
            redirect('/login');
        }
        
        if (Auth::attempt($email, $password)) {
            logAction("Login successful", "User: {$email}");
            redirect('/');
        } else {
            logAction("Login failed", "Attempt with email: {$email}");
            $_SESSION['error'] = "Invalid credentials.";
            redirect('/login');
        }
    }
    
    public function logout() {
        if (Auth::check()) {
            logAction("Logout", "User: " . Auth::user()['email']);
        }
        Auth::logout();
        redirect('/login');
    }
}