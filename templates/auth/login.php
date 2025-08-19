<?php
ob_start();
?>

<div class="auth-form">
    <h2>Login</h2>
    <form action="<?= APP_PATH ?>/login" method="POST">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        
        <button type="submit" class="btn">Login</button>
    </form>
</div>

<?php
$content = ob_get_clean();
$title = "Login";
require VIEW_PATH . '/layout.php';