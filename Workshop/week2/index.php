<?php
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "HTML Basics",
      "description" => "Tags to build the page structure.",
      "image" => "images/html.png",
      "alt" => "HTML boxes for header, nav and main",
      "link" => "https://en.wikipedia.org/wiki/HTML",
      "category" => [
        "Level" => "Beginner",
        "Length" => 3
      ]
    ],
    [
      "title" => "CSS Styling",
      "description" => "Colours, fonts, margins and padding.",
      "image" => "images/css.png",
      "alt" => "CSS colour boxes",
      "link" => "https://en.wikipedia.org/wiki/CSS",
      "category" => [
        "Level" => "Beginner",
        "Length" => 4
      ]
    ],
    [
      "title" => "Flexbox",
      "description" => "Layout in one direction.",
      "image" => "images/flexbox.png",
      "alt" => "Four flexbox boxes in a row",
      "link" => "https://en.wikipedia.org/wiki/CSS_Flexible_Box_Layout",
      "category" => [
        "Level" => "Intermediate",
        "Length" => 2
      ]
    ],
    [
      "title" => "CSS Grid",
      "description" => "Layout in rows and columns.",
      "image" => "images/cssgrid.png",
      "alt" => "Six boxes in a grid",
      "link" => "https://en.wikipedia.org/wiki/CSS_grid_layout",
      "category" => [
        "Level" => "Intermediate",
        "Length" => 3
      ]
    ]
  ];

  // using the functions from functions.php
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);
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
    <a href="#beginner">Beginner</a>
    <a href="#tips">Study Tips</a>
    <a href="#media">Media</a>
    <a href="#announcements">Announcements</a>
  </nav>

  <main>

    <div class="content">

      <section id="home">
        <h2>Welcome</h2>
        <p>BrainBridge is a place for students to find notes and useful study resources in one place.</p>
      </section>

      <section id="courses">
        <h2>Courses</h2>
        <div class="cards">
          <!-- all the courses -->
          <?php foreach ($featuredCourses as $course): ?>
            <article>
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span><?= $course["category"]["Level"] ?> - <?= formatDuration($course["category"]["Length"]) ?></span>
              <p><a href="<?= $course["link"] ?>">Read more</a></p>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="cards">
          <!-- only beginner ones -->
          <?php foreach ($beginnerCourses as $course): ?>
            <article>
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span><?= $course["category"]["Level"] ?> - <?= formatDuration($course["category"]["Length"]) ?></span>
              <p><a href="<?= $course["link"] ?>">Read more</a></p>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Courses at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= $totalWeeks ?> weeks</p>
      </section>

      <section id="tips">
        <h2>Study Tips</h2>
        <ol>
          <li>Read the lecture slides before the class.</li>
          <li>Do the tutorial exercises yourself.</li>
          <li>Practice a little code every day.</li>
          <li>Ask your tutor when you are stuck.</li>
        </ol>
      </section>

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
            <h3>Audio: study music</h3>
            <audio controls>
              <source src="videos/auido.mp3" type="audio/mpeg">
            </audio>
          </div>
        </div>
      </section>

      <section id="announcements">
        <h2>Announcements</h2>
        <ul>
          <li>Week 2 workshop: deploy to the student server and push to the week2 branch.</li>
          <li>Practical exam in Week 7 and viva in Week 13.</li>
        </ul>
      </section>

    </div>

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