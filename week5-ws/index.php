<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM course m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.Title, m.Description, m.Level, m.DurationWeeks, m.Image'
     . $fromSql . $whereSql
     . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$browseCourses = [
    ["title" => "Web Development with HTML & CSS", "link" => "https://developer.mozilla.org/en-US/docs/Learn_web_development"],
    ["title" => "Databases and SQL", "link" => "https://www.w3schools.com/sql/"],
    ["title" => "Data Structures and Algorithms", "link" => "https://www.w3schools.com/dsa/"],
    ["title" => "Introduction to Cyber Security", "link" => "https://www.w3schools.com/cybersecurity/"],
    ["title" => "Git and GitHub Essentials", "link" => "https://docs.github.com/"]
];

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
                <li><a href="#courses">Courses</a></li>
                <li><a href="#browse">External Courses</a></li>
                <li><a href="#tutors">Tutors</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="add.php">Add Course</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <div id="page-layout">
        <main>

            <section id="courses">
                <h2>Courses</h2>

                <form method="get" action="index.php">
                    <input type="search" name="q" placeholder="Search"
                           value="<?= htmlspecialchars($search) ?>">

                    <select name="filter">
                        <option value="">All</option>
                        <option value="Beginner" <?= $filter === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                        <option value="Intermediate" <?= $filter === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                        <option value="Advanced" <?= $filter === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                    </select>

                    <button type="submit">Search</button>
                    <a href="index.php">Reset</a>
                </form>

                <div class="card-group">
                    <?php if (!$rows): ?>
                        <p>No records found.</p>
                    <?php endif; ?>
                    <?php foreach ($rows as $row): ?>
                        <article class="card">
                            <?php if (!empty($row['Image'])): ?>
                                <img src="uploads/<?= rawurlencode($row['Image']) ?>" alt="">
                            <?php endif; ?>
                            <h3><?= htmlspecialchars($row['Title']) ?></h3>
                            <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>
                            <p><?= htmlspecialchars($row['Level']) ?> (<?= (int) $row['DurationWeeks'] ?> weeks)</p>
                            <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                            <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?php
                for ($i = 1; $i <= $totalPages; $i++) {
                    $linkParams = ['page' => $i];
                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }
                    if ($filter !== '') {
                        $linkParams['filter'] = $filter;
                    }
                    $url = 'index.php?' . http_build_query($linkParams);
                    echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
                }
                ?>

            </section>

            <section id="browse">
                <h2>External Courses</h2>
                <p>Want to learn more? These free courses are hosted on other websites.</p>
                <ul class="course-list">
                    <?php foreach ($browseCourses as $browseCourse): ?>
                        <li>
                            <a href="<?= $browseCourse["link"] ?>" target="_blank"><?= $browseCourse["title"] ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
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
                <li><a href="#courses">Courses</a></li>
                <li><a href="#browse">External Courses</a></li>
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
