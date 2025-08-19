<?php
class TicketController {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function dashboard() {
        Auth::validateSession();
        
        if (!Auth::check()) {
            redirect('/login');
        }
        
        if (Auth::isAdmin()) {
            $this->index();
        } else {
            $this->index();
        }
    }
    
    public function index() {
        Auth::validateSession();
        
        if (!Auth::check()) {
            redirect('/login');
        }
        
        $user = Auth::user();
        
        if (Auth::isAdmin()) {
            $stmt = $this->db->prepare("SELECT tickets.*, users.name as user_name 
			FROM tickets 
			LEFT JOIN users ON tickets.user_id = users.id");
            $stmt->execute();
            $tickets = $stmt->fetchAll();
            
            view('dashboard/admin', ['tickets' => $tickets]);
        } else {
            $stmt = $this->db->prepare("SELECT * FROM tickets WHERE user_id = :user_id ORDER BY created_at DESC");
            $stmt->bindParam(':user_id', $user['id']);
            $stmt->execute();
            $tickets = $stmt->fetchAll();
            
            view('dashboard/user', ['tickets' => $tickets]);
        }
    }
    
    public function create() { 
        Auth::validateSession();
        
        if (!Auth::check()) {
            redirect('/login');
        }
        
        view('tickets/create');
    }
    
    public function store() { 
        Auth::validateSession();
        
        if (!Auth::check()) {
            redirect('/login');
        }
        
        if (!validate_csrf($_POST['csrf_token'] ?? '')) {
            logError("CSRF token validation failed during ticket creation");
            $_SESSION['error'] = "Invalid request. Please try again.";
            redirect('/tickets?create');
        }
        
        $subject = sanitize($_POST['subject'] ?? '');
        $message = sanitize($_POST['message'] ?? '');
        $priority = sanitize($_POST['priority'] ?? 'medium');
        
        if (empty($subject) || empty($message)) {
            $_SESSION['error'] = "Subject and message are required.";
            redirect('/tickets?create');
        }
        
        $user = Auth::user();
        
        try {
            $stmt = $this->db->prepare("
                INSERT INTO tickets (user_id, subject, message, priority, status, created_at)
                VALUES (:user_id, :subject, :message, :priority, 'open', NOW())
            ");
            
            $stmt->bindParam(':user_id', $user['id']);
            $stmt->bindParam(':subject', $subject);
            $stmt->bindParam(':message', $message);
            $stmt->bindParam(':priority', $priority);
            
            $stmt->execute();
            
            $ticketId = $this->db->lastInsertId();
            logAction("Ticket created", "Ticket ID: {$ticketId}");
            
            $_SESSION['success'] = "Ticket created successfully!";
            redirect("/");

        } catch (PDOException $e) {
            logError("Ticket creation failed: " . $e->getMessage());
            $_SESSION['error'] = "Failed to create ticket. Please try again.";
            redirect('/tickets?create');
        }
    }
    
    public function show($id) {
        Auth::validateSession();
        
        if (!Auth::check()) {
            redirect('/login');
        }
        
        $user = Auth::user();
        $ticket = $this->getTicket($id, $user);
        
        if (!$ticket) {
            $_SESSION['error'] = "Ticket not found.";
            redirect('/tickets');
        }
        
        $replies = $this->getReplies($id);
        
        view('tickets/view', [
            'ticket' => $ticket,
            'replies' => $replies
        ]);
    }
    
    public function reply($id) {
        Auth::validateSession();
        
        if (!Auth::check()) {
            redirect('/login');
        }
        
        if (!validate_csrf($_POST['csrf_token'] ?? '')) {
            logError("CSRF token validation failed during ticket reply");
            $_SESSION['error'] = "Invalid request. Please try again.";
            redirect("/tickets?id={$id}");
        }
        
        $message = sanitize($_POST['message'] ?? '');
        
        if (empty($message)) {
            $_SESSION['error'] = "Message cannot be empty.";
            redirect("/tickets?id={$id}");
        }
        
        $user = Auth::user();
        $ticket = $this->getTicket($id, $user);
        
        if (!$ticket) {
            $_SESSION['error'] = "Ticket not found.";
            redirect('/tickets');
        }
        
        try {
            $stmt = $this->db->prepare("
                INSERT INTO replies (ticket_id, user_id, message, user_role, created_at)
                VALUES (:ticket_id, :user_id, :message, :user_role, NOW())
            ");
            
            $stmt->bindParam(':ticket_id', $id);
            $stmt->bindParam(':user_id', $user['id']);
            $stmt->bindParam(':message', $message);
            $stmt->bindValue(':user_role', $user['role']);
            
            $stmt->execute();
            
            logAction("Ticket replied", "Ticket ID: {$id}");
            
            $_SESSION['success'] = "Reply added successfully!";
            redirect("/");
        } catch (PDOException $e) {
            logError("Ticket reply failed: " . $e->getMessage());
            $_SESSION['error'] = "Failed to add reply. Please try again.";
            redirect("/tickets?id={$id}");
        }
    }
    
    public function close($id) {
        Auth::validateSession();
        
        if (!Auth::check() || !Auth::isAdmin()) {
            $_SESSION['error'] = "Unauthorized access.";
            redirect('/login');
        }
        
        if (!validate_csrf($_POST['csrf_token'] ?? '')) {
            logError("CSRF token validation failed during ticket closure");
            $_SESSION['error'] = "Invalid request. Please try again.";
            redirect("/tickets?id={$id}");
        }
        
        try {
            $stmt = $this->db->prepare("
                UPDATE tickets SET status = 'closed', closed_at = NOW() 
                WHERE id = :id AND status = 'open'
            ");
            
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                logAction("Ticket closed", "Ticket ID: {$id}");
                $_SESSION['success'] = "Ticket closed successfully!";
            } else {
                $_SESSION['error'] = "Ticket already closed or not found.";
            }
            
            redirect("/");
        } catch (PDOException $e) {
            logError("Ticket closure failed: " . $e->getMessage());
            $_SESSION['error'] = "Failed to close ticket. Please try again.";
            redirect("/tickets?id={$id}");
        }
    }
    
    private function getTicket($id, $user) {
        if (Auth::isAdmin()) {
            $stmt = $this->db->prepare("
                SELECT t.*, u.name as user_name, u.email as user_email 
                FROM tickets t
                JOIN users u ON t.user_id = u.id
                WHERE t.id = :id
            ");
        } else {
            $stmt = $this->db->prepare("
                SELECT t.*, u.name as user_name, u.email as user_email 
                FROM tickets t
                JOIN users u ON t.user_id = u.id
                WHERE t.id = :id AND t.user_id = :user_id
            ");
            $stmt->bindParam(':user_id', $user['id']);
        }
        
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    private function getReplies($ticketId) {
        $stmt = $this->db->prepare("
            SELECT r.*, u.name as user_name, u.email as user_email
            FROM replies r
            JOIN users u ON r.user_id = u.id
            WHERE r.ticket_id = :ticket_id
            ORDER BY r.created_at ASC
        ");
        
        $stmt->bindParam(':ticket_id', $ticketId);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
	
}