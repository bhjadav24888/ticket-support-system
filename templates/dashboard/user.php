<?php
ob_start();
?>

<h1 class="user-cls">Welcome, <?= Auth::user()['name'] ?></h1>

<div class="dashboard-stats">
    <div class="stat-card">
        <h3>Open Tickets</h3>
        <?php
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM tickets WHERE user_id = :user_id AND status = 'open'");
        $stmt->bindParam(':user_id', Auth::user()['id']);
        $stmt->execute();
        $result = $stmt->fetch();
		$open_tiket = $result['count'];
        ?>
        <p class="stat-number"><?= $result['count'] ?></p>
    </div>
    <div class="stat-card">
		<h3>Closed Tickets</h3>
        <?php
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM tickets WHERE user_id = :user_id AND status = 'closed'");
        $stmt->bindParam(':user_id', Auth::user()['id']);
        $stmt->execute();
        $result = $stmt->fetch();
		$total_tiket = $result['count'];
        ?>
		<p class="stat-number"><?= $result['count'] ?></p>
	</div>
    <div class="stat-card">
        <h3>Total Tickets</h3>
        <?php
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM tickets WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', Auth::user()['id']);
        $stmt->execute();
        $result = $stmt->fetch();
		$total_tiket = $result['count'];
        ?>
        <p class="stat-number"><?= $result['count'] ?></p>
    </div>
</div>

<h2>My Tickets</h2>

<?php if (empty($tickets)): ?>
    <p>You haven't created any tickets yet.</p>
    <a href="<?= APP_PATH ?>/tickets?create" class="btn">Create Your First Ticket</a>
<?php else: ?>
    <div class="recent-tickets">
        <?php foreach (array_slice($tickets, 0, 5) as $ticket): ?>
            <div class="ticket-card">
                <h4>
                    <a href="<?= APP_PATH ?>/tickets?id=<?= $ticket['id'] ?>">
                        <?= $ticket['subject'] ?>
                    </a>
                </h4>
                <div class="ticket-meta">
                    <span class="priority-<?= $ticket['priority'] ?>">
                        <?= ucfirst($ticket['priority']) ?>
                    </span>
                    <span class="status-<?= $ticket['status'] ?>">
                        <?= ucfirst($ticket['status']) ?>
                    </span>
                    <span><?= date('M j, Y', strtotime($ticket['created_at'])) ?></span>
					<a href="<?= APP_PATH ?>/tickets?id=<?= $ticket['id'] ?>" class="btn btn-sm btn-view">View Ticket</a>
				</div>
				
            </div>
        <?php endforeach; ?>
    </div>
    <!-- <a href="<?= APP_PATH ?>/tickets" class="btn">View All Tickets</a>-->
<?php endif; ?>

<?php
$content = ob_get_clean();
$title = "User Dashboard";
require VIEW_PATH . '/layout.php';