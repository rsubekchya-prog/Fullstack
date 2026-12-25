<?php
require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {

        // username already taken?
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {

            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BrainBridge</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>BrainBridge</h1>
    <p>A free resource bridge for students</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="index.php#courses">Courses</a>
    <a href="register.php">Register</a>
    <a href="login.php">Login</a>
</nav>

<main>

    <div class="content">

        <section>

            <h2>Register</h2>

            <?php if ($error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="post">
                <input type="text" name="username" placeholder="Username">
                <br><br>
                <input type="password" name="password" placeholder="Password">
                <br><br>
                <button type="submit">Register</button>
            </form>

            <p>Already have an account? <a href="login.php">Login</a></p>

        </section>

    </div>

</main>

<footer>
    <div>
        <h3>BrainBridge</h3>
        <p>A Week 4 workshop project.</p>
    </div>

    <div>
        <h3>Module</h3>
        <p>Herald College Kathmandu</p>
        <p>By Subekchya Rimal L5CG12</p>
    </div>
</footer>

</body>
</html>
