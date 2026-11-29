<?php
session_start();
$pageTitle = "Class List";

function transmute(int $score): string
{
    if ($score >= 90) {
        return "Excellent";
    } elseif ($score >= 85) {
        return "Very Good";
    } elseif ($score >= 80) {
        return "Good";
    } elseif ($score >= 75) {
        return "Passed";
    }
    return "Failed";
}

function countPassing(array $rows): int
{
    $count = 0;
    foreach ($rows as $row) {
        if ($row["score"] >= 75) {
            $count++;
        }
    }
    return $count;
}

$baseStudents = [
    ["name" => "Geahid Agao", "score" => 92, "section" => "3-A"],
    ["name" => "Johaira Lumenda",   "score" => 81, "section" => "3-A"],
    ["name" => "Kheir Tahir",  "score" => 75, "section" => "3-B"],
    ["name" => "Mikee Rose Garrigues",     "score" => 68, "section" => "3-B"],
    ["name" => "Kristine Selgas",   "score" => 0,  "section" => "3-B"],
];
$students = array_merge($baseStudents, $_SESSION["students"] ?? []);

$saved   = ($_GET["saved"] ?? "") === "1";
$passing = countPassing($students);
$average = array_sum(array_column($students, "score")) / count($students);

require __DIR__ . '/header.php';
?>
<h1>Class List</h1>

<?php if ($saved): ?>
    <div class="saved">Saved! The student was added to the list.</div>
<?php endif; ?>

<table>
    <tr>
        <th>Name</th>
        <th>Section</th>
        <th>Score</th>
        <th>Remarks</th>
    </tr>
    <?php foreach ($students as $student): ?>
        <tr class="<?= $student["score"] < 75 ? "failing" : "" ?>">
            <td><?= htmlspecialchars($student["name"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($student["section"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= $student["score"] ?></td>
            <td><?= transmute($student["score"]) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<p>Passing (75 and above): <?= $passing ?> of <?= count($students) ?></p>
<p>Class average: <?= number_format($average, 2) ?></p>
<p><a href="add-student.php">Add another student</a></p>
<?php require __DIR__ . '/footer.php'; ?>
