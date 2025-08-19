<?php
ob_start();
?>

<h1 class="user-cls">Welcome, <?= Auth::user()['name'] ?></h1>

<div class="dashboard-stats">
    <div class="stat-card">
        <h3>Open Tickets</h3>
        <?php
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM tickets WHERE status = 'open'");
        $stmt->execute();
        $result = $stmt->fetch();
		$open_tiket = $result['count'];
        ?>
        <p class="stat-number"><?= $result['count'] ?></p>
    </div>
    <div class="stat-card">
		<h3>Closed Tickets</h3>
        <?php
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM tickets WHERE status = 'closed'");
        $stmt->execute();
        $result = $stmt->fetch();
		$total_tiket = $result['count'];
        ?>
		<p class="stat-number"><?= $result['count'] ?></p>
	</div>
    <div class="stat-card">
        <h3>Total Tickets</h3>
        <?php
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM tickets");
        $stmt->execute();
        $result = $stmt->fetch();
		$total_tiket = $result['count'];
        ?>
        <p class="stat-number"><?= $result['count'] ?></p>
    </div>
</div>

<h1>All Tickets</h1>

<?php if (empty($tickets)): ?>
    <p>No tickets found.</p>
<?php else: ?>
    <table class="ticket-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Subject</th>
                <th>User</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tickets as $ticket): ?>
                <tr>
                    <td><?= $ticket['id'] ?></td>
                    <td>
                        <a href="<?= APP_PATH ?>/tickets?id=<?= $ticket['id'] ?>">
                            <?= $ticket['subject'] ?>
                        </a>
                    </td>
                    <td><?= $ticket['user_name'] ?></td>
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
                        <a href="<?= APP_PATH ?>/tickets?id=<?= $ticket['id'] ?>" class="btn btn-sm">View</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php
$content = ob_get_clean();
$title = "Admin Dashboard";
require VIEW_PATH . '/layout.php';