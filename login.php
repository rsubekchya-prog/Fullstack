<?php
require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BrainBridge</title>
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

            <h2>Login</h2>

            <?php if ($error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="post">
                <input type="text" name="username" placeholder="Username">
                <br><br>
                <input type="password" name="password" placeholder="Password">
                <br><br>
                <button type="submit">Login</button>
            </form>

            <p>New here? <a href="register.php">Register</a></p>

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
