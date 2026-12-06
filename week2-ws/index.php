<?php

require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Machine Learning Course",
        "description" => "Learn machine learning fundamentals and build predictive models.",
        "image" => "assets/machine-learning.svg",
        "alt" => "Neural network diagram",
        "category" => [
            "Level" => "Beginner",
            "Length" => 8
        ]
    ],
    [
        "title" => "Python Programming",
        "description" => "Learn Python, loops, lists, functions and APIs.",
        "image" => "assets/python.svg",
        "alt" => "Python code on a screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript.",
        "image" => "assets/resources.svg",
        "alt" => "Web development illustration",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 5
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Learn with Gugu</title>
</head>
<body>

    <header>
        <nav>
            <h1 id="main-title">Learn with Gugu</h1>
            <ul id="main-nav-links">
                <li><a href="#courses">Enrolled courses</a></li>
                <li><a href="#browse">Browse Courses</a></li>
                <li><a href="#tutors">Tutors</a></li>
                <li><a href="#resources">Resources</a></li>
            </ul>
        </nav>
    </header>

    <div id="page-layout">
        <main>

            <!-- Featured Courses -->
            <section id="courses">
                <h2>Courses</h2>
                <div class="card-group">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                            <h3><?= $course["title"] ?></h3>
                            <p><?= $course["description"] ?></p>
                            <span><?= $course["category"]["Level"] ?></span>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>


            <section id="beginner-courses">
                <h2>Beginner Courses</h2>
                <div class="card-group">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                            <h3><?= $course["title"] ?></h3>
                            <p><?= $course["description"] ?></p>
                            <span><?= $course["category"]["Level"] ?></span>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>


            <section id="course-glance">
                <h2>Course at a Glance</h2>
                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <p>Total study time: <?= $totalWeeks ?> weeks</p>


            <section id="browse">
                <h2>Browse Courses</h2>
                <ul class="course-list">
                    <li>Web Development with HTML &amp; CSS</li>
                    <li>Databases and SQL</li>
                    <li>Data Structures and Algorithms</li>
                    <li>Introduction to Cyber Security</li>
                    <li>Git and GitHub Essentials</li>
                </ul>
            </section>


            <section id="tutors">
                <h2>Tutors</h2>
                <figure>
                    <img src="assets/tutors.svg" alt="Two illustrated tutors with a chat bubble between them">
                    <figcaption>Our tutors are available for live sessions and one-to-one doubt clearing.</figcaption>
                </figure>
            </section>


            <section id="resources">
                <h2>Resources</h2>
                <div class="media-grid">
                    <figure>
                        <video src="assets/intro.mp4" controls></video>
                        <figcaption>Welcome video: how to get started on the platform.</figcaption>
                    </figure>
                    <figure>
                        <img src="assets/resources.svg" alt="A stack of colourful study books">
                        <figcaption>Study materials and e-books.</figcaption>
                        <audio src="assets/lesson-audio.mp3" controls></audio>
                    </figure>
                </div>
                <ul>
                    <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
                    <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
                    <li><a href="https://docs.python.org/3/" target="_blank" rel="noopener">Python Documentation</a></li>
                </ul>
            </section>

        </main>

        <aside>
            <h2>Announcements</h2>
            <ul>
                <li>New Python batch starts next Sunday.</li>
                <li>Machine Learning quiz on Friday.</li>
                <li>Tutor office hours: 4 PM – 6 PM.</li>
            </ul>

            <h2>Quick Links</h2>
            <ul>
                <li><a href="#courses">My courses</a></li>
                <li><a href="#browse">Course catalogue</a></li>
                <li><a href="#resources">Study resources</a></li>
            </ul>
        </aside>
    </div>

    <footer>
        <div>
            <h3>Learn with Gugu</h3>
            <p>Learning made simple, for every student.</p>
        </div>

        <div>
            <h3>Explore</h3>
            <ul>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#tutors">Tutors</a></li>
                <li><a href="#resources">Resources</a></li>
            </ul>
        </div>

        <div>
            <h3>Contact</h3>
            <p>support@learnwithgugu.example</p>
        </div>

        <p id="copyright">&copy; 2026 Learn with Gugu. All rights reserved.</p>
    </footer>

</body>
</html>
