<?php
ob_start();
?>

<div class="ticket-header">
    <h1><?= $ticket['subject'] ?></h1>
    <div class="ticket-meta">
        <span class="priority-<?= $ticket['priority'] ?>">
            <?= ucfirst($ticket['priority']) ?> priority
        </span>
        <span class="status-<?= $ticket['status'] ?>">
            <?= ucfirst($ticket['status']) ?>
        </span>
        <span>Created by <?= $ticket['user_name'] ?> on <?= date('M j, Y H:i', strtotime($ticket['created_at'])) ?></span>
        
        <?php if ($ticket['status'] === 'open' && Auth::isAdmin()): ?>
            <form action="<?= APP_PATH ?>/tickets&action=close?id=<?= $ticket['id'] ?>" method="POST" class="inline-form">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <button type="submit" class="btn btn-sm btn-danger">Close Ticket</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="ticket-message">
    <p><?= nl2br($ticket['message']) ?></p>
</div>

<div class="ticket-replies">
    <h2>Replies</h2>
    
    <?php if (empty($replies)): ?>
        <p>No replies yet.</p>
    <?php else: ?>
        <?php foreach ($replies as $reply): ?>
            <div class="reply <?= $reply['user_role'] === 'admin' ? 'admin-reply' : '' ?>">
                <div class="reply-header">
                    <strong><?= $reply['user_name'] ?></strong>
                    <span>(<?= ucfirst($reply['user_role']) ?>)</span>
                    <span class="reply-date"><?= date('M j, Y H:i', strtotime($reply['created_at'])) ?></span>
                </div>
                <div class="reply-body">
                    <?= nl2br($reply['message']) ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php if ($ticket['status'] === 'open'): ?>
    <div class="reply-form">
        <h3>Add Reply</h3>
        <form action="<?= APP_PATH ?>/tickets&action=reply?id=<?= $ticket['id'] ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            
            <div class="form-group">
                <textarea name="message" rows="4" required></textarea>
            </div>
            
            <button type="submit" class="btn">Submit Reply</button>
        </form>
    </div>
<?php else: ?>
    <div class="alert alert-info">
        This ticket is closed. No further replies can be added.
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
$title = $ticket['subject'];
require VIEW_PATH . '/layout.php';