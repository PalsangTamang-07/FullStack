<?php
// Shared helpers used by every page.

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Lists for the Level / Category / Instructor drop-downs.
function loadFormOptions(PDO $pdo): array
{
    return [
        'levels' => $pdo->query('SELECT LevelID, LevelName FROM level ORDER BY LevelID')->fetchAll(),
        'categories' => $pdo->query('SELECT CategoryID, CategoryName FROM category ORDER BY CategoryName')->fetchAll(),
        'instructors' => $pdo->query('SELECT InstructorID, FullName FROM instructor ORDER BY FullName')->fetchAll(),
    ];
}

// True when $id is a whole number and a row with that id exists in $table.
// $table and $column are fixed strings written in this file, never user input.
function recordExists(PDO $pdo, string $table, string $column, $id): bool
{
    if (filter_var($id, FILTER_VALIDATE_INT) === false) {
        return false;
    }
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM $table WHERE $column = :id");
    $stmt->execute(['id' => (int) $id]);
    return (bool) $stmt->fetchColumn();
}

// Validates the text fields of the course form. Returns a list of error messages.
function validateCourse(PDO $pdo, array $in): array
{
    $errors = [];

    if ($in['title'] === '' || mb_strlen($in['title']) > 100) {
        $errors[] = 'Title is required (maximum 100 characters).';
    }
    if ($in['description'] === '' || mb_strlen($in['description']) > 255) {
        $errors[] = 'Description is required (maximum 255 characters).';
    }
    if (mb_strlen($in['imageAlt']) > 150) {
        $errors[] = 'Image alt text must be 150 characters or fewer.';
    }

    $d = filter_var($in['duration'], FILTER_VALIDATE_INT);
    if ($d === false || $d < 1 || $d > 255) {
        $errors[] = 'Duration must be a whole number from 1 to 255.';
    }

    if (!recordExists($pdo, 'level', 'LevelID', $in['levelID'])) {
        $errors[] = 'Please choose a valid level.';
    }
    if (!recordExists($pdo, 'category', 'CategoryID', $in['categoryID'])) {
        $errors[] = 'Please choose a valid category.';
    }
    if ($in['instructorID'] !== '' && !recordExists($pdo, 'instructor', 'InstructorID', $in['instructorID'])) {
        $errors[] = 'Please choose a valid instructor.';
    }

    return $errors;
}

// Reads the course form fields from $_POST.
function courseInputFromPost(): array
{
    return [
        'title' => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'imageAlt' => trim($_POST['imageAlt'] ?? ''),
        'duration' => trim($_POST['duration'] ?? ''),
        'levelID' => trim($_POST['levelID'] ?? ''),
        'categoryID' => trim($_POST['categoryID'] ?? ''),
        'instructorID' => trim($_POST['instructorID'] ?? ''),
    ];
}
