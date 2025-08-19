<?php
ob_start();
?>

<h1>Tickets</h1>

<?php if (Auth::isAdmin()): ?>
    <p>Viewing all tickets</p>
<?php else: ?>
    <a href="<?= APP_PATH ?>/tickets?create" class="btn">Create New Ticket</a>
    <p>Viewing your tickets</p>
<?php endif; ?>

<?php if (empty($tickets)): ?>
    <div class="alert alert-info">
        <?= Auth::isAdmin() ? 'No tickets found in the system.' : 'You haven\'t created any tickets yet.' ?>
    </div>
<?php else: ?>
    <table class="ticket-table">
        <thead>
            <tr>
                <?php if (Auth::isAdmin()): ?>
                    <th>User</th>
                <?php endif; ?>
                <th>ID</th>
                <th>Subject</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tickets as $ticket): ?>
                <tr>
                    <?php if (Auth::isAdmin()): ?>
                        <td><?= $ticket['user_name'] ?></td>
                    <?php endif; ?>
                    <td><?= $ticket['id'] ?></td>
                    <td>
                        <a href="<?= BASE_PATH ?>/tickets?id=<?= $ticket['id'] ?>">
                            <?= $ticket['subject'] ?>
                        </a>
                    </td>
                    <td>
                        <span class="priority-<?= $ticket['priority'] ?>">
                            <?= ucfirst($ticket['priority']) ?>
                        </span>
                    </td>
                    <td>
                        <span class="status-<?= $ticket['status'] ?>">
                            <?= ucfirst($ticket['status']) ?>
                        </span>
                    </td>
                    <td><?= date('M j, Y H:i', strtotime($ticket['created_at'])) ?></td>
                    <td>
                        <a href="<?= BASE_PATH ?>/tickets?id=<?= $ticket['id'] ?>" class="btn btn-sm">View</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php
$content = ob_get_clean();
$title = Auth::isAdmin() ? "All Tickets" : "My Tickets";
require VIEW_PATH . '/layout.php';