<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/upload-helper.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, Title, ImageURL FROM course WHERE CourseID = :id');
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

        removeCourseImage($record['ImageURL']); // after the DELETE succeeds

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Course | Learnify</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <a class="logo" href="index.php">Learnify</a>
        <nav>
            <a href="index.php">Home</a>
            <a class="nav-add" href="add.php">Add Course +</a>
        </nav>
    </header>

    <main class="form-wrap">
        <h1>Delete Course</h1>

        <?php if ($error): ?>
            <p class="errors"><?= h($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to delete <strong><?= h($record['Title']) ?></strong>?</p>

        <form method="post">
            <button class="danger" type="submit">Yes, delete</button>
            <a href="index.php">Cancel</a>
        </form>
    </main>
</body>
</html>
