<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/database.php';
require_once __DIR__ . '/../app/Auth.php';

// Include the controllers
require_once __DIR__ . '/../app/UserController.php';
require_once __DIR__ . '/../app/TicketController.php';

// Initialize Auth
$auth = new Auth();

// Get the requested path
$path = $_GET['url'] ?? '/';
$path = trim($path, '/');
$path = $path ?: 'dashboard';

// Add this before the switch statement

// Route handling
switch ($path) {
    case 'login':
        $controller = new UserController();
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $controller->showLogin();
        } else {
            $controller->login();
        }
        break;
        
    case 'logout':
        $controller = new UserController();
        $controller->logout();
        break;
        
    case 'dashboard':
        $controller = new TicketController();
        $controller->dashboard();
        break;
        
    case 'tickets':
        $controller = new TicketController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action'])) {
            switch ($_GET['action']) {
                case 'store':
                    $controller->store();
                    break;
                case 'reply':
                    if (isset($_GET['id'])) {
                        $controller->reply($_GET['id']);
                    }
                    break;
                case 'close':
                    if (isset($_GET['id'])) {
                        $controller->close($_GET['id']);
                    }
                    break;
                default:
                    $controller->index();
            }
        } else {
            if (isset($_GET['id'])) {
                $controller->show($_GET['id']);
            } elseif (isset($_GET['create'])) {
                $controller->create();
            } else {
                $controller->index();
            }
        }
        break;
        
    default:
        //http_response_code(404);
        view('auth/login');
}