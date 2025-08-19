<?php
ob_start();
?>

<div class="error-page">
    <h1>404 Not Found</h1>
    <p>The page you requested could not be found.</p>
    <a href="<?= BASE_PATH ?>/" class="btn">Return to Dashboard</a>
</div>

<?php
$content = ob_get_clean();
$title = "Page Not Found";
require VIEW_PATH . '/layout.php';