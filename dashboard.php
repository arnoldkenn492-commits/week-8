<?php
require __DIR__ . '/auth.php';

$pageTitle = "Dashboard";
require __DIR__ . '/header.php';
?>
<h1>Welcome, <?= htmlspecialchars($_SESSION["user"], ENT_QUOTES, "UTF-8") ?>!</h1>
<form method="post" action="logout.php">
    <button type="submit">Log out</button>
</form>
<?php require __DIR__ . '/footer.php'; ?>
