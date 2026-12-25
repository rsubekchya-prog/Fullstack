<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$title = '';
$resourceType = '';
$courseId = false;

// Get courses for dropdown
$stmt = $pdo->prepare(
    'SELECT CourseID, Title FROM Course ORDER BY Title'
);

$stmt->execute();
$courses = $stmt->fetchAll();

// When form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $resourceType = trim($_POST['resource_type'] ?? '');

    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    // Validate title
    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or less.';
    }

    // Validate resource type
    if ($resourceType === '' || mb_strlen($resourceType) > 50) {
        $errors[] = 'Resource type is required and must be 50 characters or less.';
    }

    // Validate course
    if ($courseId === false || $courseId < 1) {
        $errors[] = 'Please select a valid course.';
    } else {

        $check = $pdo->prepare(
            'SELECT COUNT(*) FROM Course WHERE CourseID = :id'
        );

        $check->execute(['id' => $courseId]);

        if (!$check->fetchColumn()) {
            $errors[] = 'Please select an existing course.';
        }
    }

    // Insert resource
    if (!$errors) {

        $stmt = $pdo->prepare(
            'INSERT INTO Resource (CourseID, Title, ResourceType)
             VALUES (:course_id, :title, :resource_type)'
        );

        $stmt->execute([
            'course_id' => $courseId,
            'title' => $title,
            'resource_type' => $resourceType
        ]);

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
    <title>Add Resource - BrainBridge</title>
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

            <h2>Add New Resource</h2>

            <?php if ($errors): ?>

                <ul class="errors">

                    <?php foreach ($errors as $error): ?>

                        <li>
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">

                <label for="title">Resource Title</label>
                <br>

                <input
                    type="text"
                    id="title"
                    name="title"
                    maxlength="100"
                    value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >

                <br><br>

                <label for="resource_type">Resource Type</label>
                <br>

                <input
                    type="text"
                    id="resource_type"
                    name="resource_type"
                    maxlength="50"
                    value="<?= htmlspecialchars($resourceType, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >

                <br><br>

                <label for="course_id">Select Course</label>
                <br>

                <select id="course_id" name="course_id" required>

                    <option value="">-- Choose Course --</option>

                    <?php foreach ($courses as $course): ?>

                        <option
                            value="<?= (int)$course['CourseID'] ?>"
                            <?= (int)$course['CourseID'] === $courseId ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($course['Title'], ENT_QUOTES, 'UTF-8') ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                
<br><br>
<label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
<br>

<input
    type="file"
    id="file"
    name="file"
    accept="image/jpeg,image/png,image/webp"
>

<br><br>

                <button type="submit">Add Resource</button>

            </form>

            <br>

            <a href="index.php">Back to Home</a>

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