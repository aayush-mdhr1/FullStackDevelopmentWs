<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('SELECT CourseID, Title, Image FROM course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM course WHERE CourseID = :id');
        $del->execute(['id' => $id]);
        if (!empty($record['Image'])) {
            $path = __DIR__ . '/uploads/'
                . basename($record['Image']);
            if (is_file($path)) {
                unlink($path);
            }
        }      
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Delete Course</title>
</head>
<body>

    <header>
        <nav>
            <h1 id="main-title">Learn with Gugu</h1>
            <ul id="main-nav-links">
                <li><a href="index.php">Courses</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Delete Course</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to delete
           <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>

        <form method="post">
            <button type="submit">Delete</button>
            <a href="index.php" style="text-decoration: none;">Cancel</a>
        </form>
    </main>

</body>
</html>