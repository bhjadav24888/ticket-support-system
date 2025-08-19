<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> | <?= $title ?? 'Home' ?></title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="container">
                <a href="<?= BASE_PATH ?>/" class="logo"><?= APP_NAME ?></a>
                <div class="nav-links">
                    <?php if (Auth::check()): ?>
                        <?php if (Auth::isAdmin()): ?>
                            <a href="<?= APP_PATH ?>/tickets">All Tickets</a>
                        <?php else: ?>
						    <a href="<?= APP_PATH ?>/tickets?create">New Ticket</a>  
                            <a href="<?= APP_PATH ?>/tickets">My Tickets</a>                       
                        <?php endif; ?>
                        <a href="<?= APP_PATH ?>/logout">Logout</a>
                    <?php else: ?>
                        <a href="<?= APP_PATH ?>/login">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <main class="container">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?= $_SESSION['error'] ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['success'] ?>
                <?php unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= APP_NAME ?></p>
        </div>
    </footer>
</body>
</html>