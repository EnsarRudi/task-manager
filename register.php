<?php
require 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$username, $email, $hash]);
            $success = 'Account created! You can log in now.';
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = 'Username or email already exists.';
            } else {
                $error = 'Something went wrong. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | Task Manager</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="auth">
  <h1>Create account</h1>

  <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <?php if ($success): ?><p class="success"><?= htmlspecialchars($success) ?></p><?php endif; ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Username" maxlength="50" required>
    <input type="email" name="email" placeholder="Email" maxlength="100" required>
    <input type="password" name="password" placeholder="Password" minlength="8" required>
    <button type="submit">Register</button>
  </form>

  <p>Already registered? <a href="login.php">Login</a></p>
</body>
</html>