<?php
session_start();

$users = [
    "student" => ["name" => "Student", "hash" => '$2y$10$11Kd.0.7fJEN5W0sgUK/D.F/Qhuzs8Ep4D/Ie.ar3WnahOwkfaCOC'],   // password: student123
];

$username = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = is_string($_POST["username"] ?? null) ? trim($_POST["username"]) : "";
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $user = $users[$username] ?? null;

    if ($username === "" || $password === "" || $user === null || !password_verify($password, $user["hash"])) {
        $error = "Invalid username or password.";
    } else {
        session_regenerate_id(true);   
        $_SESSION["user"] = $user["name"];
        header("Location: dashboard.php");
        exit;
    }
}

$pageTitle = "Login";
require __DIR__ . '/header.php';
?>
<h1>Login</h1>
<?php if ($error !== ""): ?><p class="error"><?= $error ?></p><?php endif; ?>
<form method="post" action="login.php">
    <div class="field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= htmlspecialchars($username, ENT_QUOTES, "UTF-8") ?>" required>
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>
    <button type="submit">Log in</button>
</form>
<?php require __DIR__ . '/footer.php'; ?>
