<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// Get resource ID from URL
$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get resource details
$stmt = $pdo->prepare(
    'SELECT ResourceID, Title
     FROM Resource
     WHERE ResourceID = :id'
);

$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

$error = '';

// Delete only when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $stmt = $pdo->prepare(
            'DELETE FROM Resource
             WHERE ResourceID = :id'
        );

        $stmt->execute(['id' => $id]);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = 'This resource could not be deleted.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Resource - BrainBridge</title>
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
    <a href="add.php">Add Resource</a>
    <a href="logout.php">Logout</a>
</nav>

<main>

    <div class="content">

        <section>

            <h2>Delete Resource</h2>

            <?php if ($error): ?>

                <p class="error">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </p>

            <?php endif; ?>

            <p>
                Are you sure you want to delete

                <strong>
                    <?= htmlspecialchars($resource['Title'], ENT_QUOTES, 'UTF-8') ?>
                </strong>
                ?
            </p>

            <form method="post">

                <button type="submit">
                    Yes, Delete
                </button>

                <a href="index.php">
                    Cancel
                </a>

            </form>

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