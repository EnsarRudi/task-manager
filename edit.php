<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'db.php';

$userId = $_SESSION['user_id'];
$taskId = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = ? AND user_id = ?');
$stmt->execute([$taskId, $userId]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title !== '' && strlen($title) <= 150) {
        // DETYRA JOTE: shkruaj komandën UPDATE mes thonjëzave
               $stmt = $pdo->prepare('UPDATE tasks SET title = ?, description = ? WHERE id = ? AND user_id = ?');
        $stmt->execute([$title, $description, $taskId, $userId]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit task | Task Manager</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="auth">
  <h1>Edit task</h1>

  <form method="POST">
    <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" maxlength="150" required>
    <input type="text" name="description" value="<?= htmlspecialchars($task['description'] ?? '') ?>">
    <button type="submit">Save</button>
  </form>

  <p><a href="index.php">Cancel</a></p>
</body>
</html>