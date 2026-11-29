<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? "WST" ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; }
        nav { background: #1f3a5f; padding: 12px 20px; }
        nav a { color: #fff; margin-right: 16px; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        main { padding: 20px; }
        footer { padding: 12px 20px; border-top: 1px solid #ccc; color: #555; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px 12px; text-align: left; }
        .failing { background: #f8d7da; color: #842029; }
        .field { margin-bottom: 14px; }
        .field label { display: block; font-weight: bold; margin-bottom: 4px; }
        .error { color: #b00020; margin-left: 8px; }
        .saved { background: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; padding: 8px 12px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <nav>
        <a href="home.php">Home</a>
        <a href="class-list.php">Class List</a>
        <a href="add-student.php">Add Student</a>
    </nav>
    <main>
