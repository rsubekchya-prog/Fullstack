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

// Get existing resource from database
$stmt = $pdo->prepare(
    'SELECT ResourceID, CourseID, Title, ResourceType
     FROM Resource
     WHERE ResourceID = :id'
);

$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

// Get courses for dropdown
$stmt = $pdo->prepare(
    'SELECT CourseID, Title
     FROM Course
     ORDER BY Title'
);

$stmt->execute();
$courses = $stmt->fetchAll();

// Existing values
$errors = [];

$title = $resource['Title'];
$resourceType = $resource['ResourceType'];
$courseId = (int)$resource['CourseID'];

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
    if ($courseId === false || $courseId === null || $courseId < 1) {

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

    // Update resource
    if (!$errors) {

        $stmt = $pdo->prepare(
            'UPDATE Resource
             SET Title = :title,
                 ResourceType = :resource_type,
                 CourseID = :course_id
             WHERE ResourceID = :id'
        );

        $stmt->execute([
            'title' => $title,
            'resource_type' => $resourceType,
            'course_id' => $courseId,
            'id' => $id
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
    <title>Edit Resource - BrainBridge</title>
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

            <h2>Edit Resource</h2>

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

                <!-- Resource Title -->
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

                <!-- Resource Type -->
                <label for="resource_type">Resource Type</label>

                <br>

                <input
                    type="text"
                    id="resource_type"
                    name="resource_type"
                    maxlength="50"
                    value="<?= htmlspecialchars($resourceType ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required
                >

                <br><br>

                <!-- Select Course -->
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


                <button type="submit">
                    Save Changes
                </button>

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