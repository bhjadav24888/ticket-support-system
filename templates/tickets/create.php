<?php
ob_start();
?>

<h1>Create New Ticket</h1>

<form action="<?= APP_PATH ?>/tickets?action=store" method="POST">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    
    <div class="form-group">
        <label for="subject">Subject</label>
        <input type="text" name="subject" id="subject" required>
    </div>
    
    <div class="form-group">
        <label for="priority">Priority</label>
        <select name="priority" id="priority">
            <option value="low">Low</option>
            <option value="medium" selected>Medium</option>
            <option value="high">High</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="message">Message</label>
        <textarea name="message" id="message" rows="5" required></textarea>
    </div>
    
    <button type="submit" class="btn">Submit Ticket</button>
</form>

<?php
$content = ob_get_clean();
$title = "Create Ticket";
require VIEW_PATH . '/layout.php';