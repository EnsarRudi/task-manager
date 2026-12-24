<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'db.php';

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $taskId = (int) ($_POST['task_id'] ?? 0);

    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($title !== '' && strlen($title) <= 150) {
            $stmt = $pdo->prepare('INSERT INTO tasks (user_id, title, description) VALUES (?, ?, ?)');
            $stmt->execute([$userId, $title, $description]);
        }
    } elseif ($action === 'toggle') {
        $stmt = $pdo->prepare("UPDATE tasks SET status = IF(status = 'done', 'pending', 'done') WHERE id = ? AND user_id = ?");
        $stmt->execute([$taskId, $userId]);
    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = ? AND user_id = ?');
        $stmt->execute([$taskId, $userId]);
    }

    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC, id DESC');
$stmt->execute([$userId]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My tasks | Task Manager</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
  <a href="logout.php">Logout</a>

  <h2>New task</h2>
  <form method="POST">
    <input type="hidden" name="action" value="add">
    <input type="text" name="title" placeholder="Title" maxlength="150" required>
    <input type="text" name="description" placeholder="Description">
    <button type="submit">Add</button>
  </form>

  <h2>My tasks</h2>
  <?php if (!$tasks): ?>
    <p>No tasks yet.</p>
  <?php endif; ?>

  <?php foreach ($tasks as $task): ?>
    <div class="task <?= $task['status'] ?>">
      <h3><?= htmlspecialchars($task['title']) ?></h3>
      <p><?= htmlspecialchars($task['description'] ?? '') ?></p>
      <p>Status: <?= $task['status'] ?></p>

      <form method="POST">
        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
        <button type="submit" name="action" value="toggle"><?= $task['status'] === 'done' ? 'Undo' : 'Done' ?></button>
        <button type="submit" name="action" value="delete">Delete</button>
        <a href="edit.php?id=<?= $task['id'] ?>">Edit</a>
      </form>
    </div>
  <?php endforeach; ?>
</body>
</html>