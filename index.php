
<?php
//  the functions file
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS, JavaScript and PHP to create websites.",
        "image" => "https://t4.ftcdn.net/jpg/03/14/34/87/360_F_314348719_6CxqaGP9rfDJwnB1RjntD6V7C6K0Ou6K.jpg",
        "alt" => "Student learning computer programming",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Programming",
        "description" => "Develop and understand programming concepts.",
        "image" => "https://i.pinimg.com/1200x/f7/f9/31/f7f931d5d6e26dfa06c9610376b07b61.jpg",
        "alt" => "Programming code on computer screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Study Skills",
        "description" => "Develop and learn new skills and become a better learner.",
        "image" => "https://i.pinimg.com/736x/9a/b4/69/9ab4693cde7d1b7e72f84163aae636ae.jpg",
        "alt" => "Study materials arranged on a desk",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ]
];

// Task 5
require_once 'functions.php';

// Task 4

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="StudyHub is a student learning resource platform with courses, study guides and multimedia resources.">
  <title>StudyHub | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header" id="home">
  <h1>Study</h1>
  <p>Your Journey Begins Here</p>
</header>

<nav class="navbar">
    <a href="#home">Home</a>
    <a href="#course">Course</a>
    <a href="#resources">Resources</a>
    <a href="#media">Media</a>
    <a href="#contact">Contact</a>
</nav>

<main>

  <section class="Welcome">
    <h1>Welcome to the Studyspace!</h1>
    <p>Welcome to the Student learning resource platform. Which is made for Your Space To Learn. Explore, Improve your skills and discover new opportunities to learn.</p>
  </section>

  <!-- Task 2 -->

  <section id="course">
    <h3>Popular Course</h3>

    <div class="course-container">

      <?php foreach ($featuredCourses as $course): ?>

        <article class="course-card">
          <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
          <h3><?= $course["title"] ?></h3>
          <p><?= $course["description"] ?></p>
          <span><?= $course["category"]["Level"] ?></span>
        </article>

      <?php endforeach; ?>

    </div>
  </section>

  <!-- Task 3 and 4 -->

  <section>
    <h3>Beginner Courses</h3>

    <?php foreach ($beginnerCourses as $course): ?>
      <p><?= $course["title"] ?></p>
    <?php endforeach; ?>

    <h3>Course Summaries</h3>

    <?php foreach ($courseSummaries as $summary): ?>
      <p><?= $summary ?></p>
    <?php endforeach; ?>

    <h3>Total Course Duration</h3>
    <p><?= formatDuration($totalWeeks) ?></p>
  </section>

  <section id="resources">
    <h3>Study Materials</h3>
    <ul>
      <li><a href="https://www.w3schools.com/html/" target="_blank">HTML Tutorials</a></li>
      <li><a href="https://www.w3schools.com/css/" target="_blank">CSS Tutorials</a></li>
      <li><a href="https://www.w3schools.com/js/" target="_blank">JavaScript Tutorials</a></li>
      <li><a href="https://www.geeksforgeeks.org/" target="_blank">Programming Resources</a></li>
    </ul>
  </section>

  <section class="Study-section">
    <h2>Study Inspiration</h2>

    <figure>
      <img src="https://i.pinimg.com/1200x/07/5a/f8/075af898a8cf4c02beab8bbcafec39ba.jpg" alt="Books and laptop study materials on a table">
      <figcaption>Keep learning and growing every day!</figcaption>
    </figure>
  </section>

  <section id="media">
    <h2>Learning Multimedia</h2>

    <h3>Video Lessons</h3>
    <video controls width="500">
      <source src="media/lesson.mp4" type="video/mp4">
      Your browser does not support video.
    </video>

    <h3>Study Audio</h3>
    <audio controls>
      <source src="media/study-audio.mp3" type="audio/mpeg">
      Your browser does not support audio.
    </audio>
  </section>

</main>

<aside>
    <h2>Study Tips</h2>
    <p>Small habits makes a big difference in your learning journey.</p>
    <ul>
        <li>Make a daily study plan.</li>
        <li>Take regular breaks.</li>
        <li>Practise what you learn.</li>
        <li>Stay organised.</li>
    </ul>
</aside>

<footer id="contact">
    <h3>StudySpace</h3>
    <p>Learn Today, Succeed Tomorrow!</p>
    <p>&copy; 2026 StudySpace. All rights reserved.</p>
</footer>

</body>
</html>
