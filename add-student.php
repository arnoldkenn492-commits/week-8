<?php
session_start();

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

function field(string $key): string
{
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

$allowedSections = ["3-A", "3-B"];
$errors = [];
$old = ["name" => "", "score" => "", "section" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old["name"]    = field("name");
    $old["score"]   = field("score");
    $old["section"] = field("section");

    if ($old["name"] === "") {
        $errors["name"] = "Name is required.";
    } elseif (mb_strlen($old["name"]) > 60) {
        $errors["name"] = "Name must be 60 characters or fewer.";
    }

    if ($old["score"] === "") {
        $errors["score"] = "Score is required.";
    } elseif (filter_var($old["score"], FILTER_VALIDATE_INT) === false) {
        $errors["score"] = "Score must be a whole number.";
    } elseif ((int) $old["score"] < 0 || (int) $old["score"] > 100) {
        $errors["score"] = "Score must be between 0 and 100.";
    }

    if (!in_array($old["section"], $allowedSections, true)) {
        $errors["section"] = "Please choose section 3-A or 3-B.";
    }

    if (count($errors) === 0) {
        $_SESSION["students"][] = [
            "name"    => $old["name"],
            "score"   => (int) $old["score"],
            "section" => $old["section"],
        ];
        header("Location: class-list.php?saved=1");
        exit;   
    }
}

$pageTitle = "Add Student";
require __DIR__ . '/header.php';
?>
<h1>Add Student</h1>

<form method="post" action="add-student.php">
    <div class="field">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= e($old["name"]) ?>" required>
        <span class="error"><?= e($errors["name"] ?? "") ?></span>
    </div>

    <div class="field">
        <label for="score">Score (0-100)</label>
        <input type="number" id="score" name="score" min="0" max="100" value="<?= e($old["score"]) ?>" required>
        <span class="error"><?= e($errors["score"] ?? "") ?></span>
    </div>

    <div class="field">
        <label for="section">Section</label>
        <select id="section" name="section" required>
            <option value="">-- choose --</option>
            <?php foreach ($allowedSections as $section): ?>
                <option value="<?= e($section) ?>" <?= $old["section"] === $section ? "selected" : "" ?>><?= e($section) ?></option>
            <?php endforeach; ?>
        </select>
        <span class="error"><?= e($errors["section"] ?? "") ?></span>
    </div>

    <button type="submit">Save</button>
</form>
<?php require __DIR__ . '/footer.php'; ?>
<?php