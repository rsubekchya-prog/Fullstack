<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// Search values from the URL
$search = trim($_GET['search'] ?? '');
$courseId = (int)($_GET['course_id'] ?? 0);

$where = ' WHERE 1 = 1';
$params = [];

if ($search !== '') {
    $where .= ' AND r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($courseId > 0) {
    $where .= ' AND r.CourseID = :course_id';
    $params['course_id'] = $courseId;
}

// Courses for the dropdown
$courses = $pdo->query('SELECT CourseID, Title FROM Course ORDER BY Title')->fetchAll();

// Pagination
$perPage = 6;
$page = max(1, (int)($_GET['page'] ?? 1));

$stmt = $pdo->prepare(
    'SELECT COUNT(*)
     FROM Resource r
     INNER JOIN Course c ON r.CourseID = c.CourseID' . $where
);
$stmt->execute($params);
$total = $stmt->fetchColumn();

$totalPages = max(1, (int)ceil($total / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// Fetch resources and their related courses
$stmt = $pdo->prepare(
    'SELECT r.*,
            c.Title AS CourseName,
            c.Description AS CourseDescription,
            c.Level AS CourseLevel,
            c.Length AS CourseLength
     FROM Resource r
     INNER JOIN Course c ON r.CourseID = c.CourseID' . $where . '
     ORDER BY r.ResourceID DESC
     LIMIT :limit OFFSET :offset'
);

foreach ($params as $name => $value) {
    $stmt->bindValue($name, $value);
}
$stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue('offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrainBridge</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>BrainBridge</h1>
        <p>A free resource bridge for students</p>
    </header>

    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="add.php">Add Resource</a>
        <a href="#tips">Study Tips</a>
        <a href="#media">Media</a>
        <a href="#announcements">Announcements</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>

    <main>

        <div class="content">

            <!-- Home -->
            <section id="home">
                <h2>Welcome</h2>
                <p>
                    BrainBridge is a place for students to find notes
                    and useful study resources in one place.
                </p>
            </section>

            <!-- Courses -->
            <section id="courses">

                <h2>Learning Resources</h2>

                <!-- Search form -->
                <form method="get" action="index.php#courses">
                    <label for="search">Search Resources</label>
                    <input type="text" id="search" name="search" placeholder="Search resources"
                        value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">

                    <select name="course_id">
                        <option value="">All courses</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?= (int)$course['CourseID'] ?>"
                                <?= (int)$course['CourseID'] === $courseId ? 'selected' : '' ?>>
                                <?= htmlspecialchars($course['Title'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">Search</button>
                    <a href="index.php#courses">Clear</a>
                </form>

                <p><a href="add.php">Add New Resource</a></p>

                <div class="cards">

                    <?php if (!$resources): ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($resources as $row): ?>

                        <article>

                            <?php if (!empty($row['ThumbnailFile'])): ?>
                                <img
                                    src="uploads/<?= rawurlencode(basename($row['ThumbnailFile'])) ?>"
                                    alt="<?= htmlspecialchars($row['Title'] ?? $row['CourseName'], ENT_QUOTES, 'UTF-8') ?>"
                                >
                            <?php else: ?>
                                <img src="images/placeholder.png" alt="Course image">
                            <?php endif; ?>

                            <h3><?= htmlspecialchars($row['Title'] ?? $row['CourseName'], ENT_QUOTES, 'UTF-8') ?></h3>

                            <p><?= htmlspecialchars($row['CourseDescription'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>

                            <span><?= htmlspecialchars($row['CourseName'], ENT_QUOTES, 'UTF-8') ?></span>

                            <p>
                                <?= htmlspecialchars($row['CourseLevel'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                -
                                <?= (int)($row['CourseLength'] ?? 0) ?> weeks
                            </p>

                            <p>
                                <a href="edit.php?id=<?= (int)$row['ResourceID'] ?>">Edit</a>
                                <a href="delete.php?id=<?= (int)$row['ResourceID'] ?>">Delete</a>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

                <!-- Pagination -->
                <p>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php $link = http_build_query(['search' => $search, 'course_id' => $courseId, 'page' => $i]); ?>
                        <?php if ($i === $page): ?>
                            <strong><?= $i ?></strong>
                        <?php else: ?>
                            <a href="index.php?<?= htmlspecialchars($link) ?>#courses"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                </p>

            </section>

            <!-- Study Tips -->
            <section id="tips">
                <h2>Study Tips</h2>
                <ol>
                    <li>Read the lecture slides before the class.</li>
                    <li>Do the tutorial exercises yourself.</li>
                    <li>Practice a little code every day.</li>
                    <li>Ask your tutor when you are stuck.</li>
                </ol>
            </section>

            <!-- Media -->
            <section id="media">
                <h2>Videos and Audio</h2>
                <div class="media-row">
                    <div>
                        <h3>Video: HTML</h3>
                        <video controls>
                            <source src="videos/video.mp4" type="video/mp4">
                        </video>
                    </div>
                    <div>
                        <h3>Audio: Study Music</h3>
                        <audio controls>
                            <source src="videos/auido.mp3" type="audio/mpeg">
                        </audio>
                    </div>
                </div>
            </section>

            <!-- Announcements -->
            <section id="announcements">
                <h2>Announcements</h2>
                <ul>
                    <li>Week 2 workshop: deploy to the student server and push to the week2 branch.</li>
                    <li>Practical exam in Week 7 and viva in Week 13.</li>
                </ul>
            </section>

        </div>

        <!-- Sidebar -->
        <aside>
            <h2>Quick Info</h2>
            <p>5CS045 Full Stack Web Development</p>
            <h3>Module Calendar</h3>
            <ul>
                <li>Week 1: Module Introduction</li>
                <li>Week 2: Advanced PHP</li>
                <li>Week 3: Advanced Database</li>
            </ul>
        </aside>

    </main>

    <!-- Footer -->
    <footer>
        <div>
            <h3>BrainBridge</h3>
            <p>A Week 2 workshop project.</p>
        </div>
        <div>
            <h3>Links</h3>
            <p><a href="#courses">Courses</a></p>
            <p><a href="#tips">Study Tips</a></p>
        </div>
        <div>
            <h3>Module</h3>
            <p>Herald College Kathmandu</p>
            <p>By Subekchya Rimal L5CG12</p>
        </div>
    </footer>

</body>
</html>