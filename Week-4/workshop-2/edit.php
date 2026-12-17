<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/upload-helper.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, ImageURL, ImageAlt, DurationWeeks,
            LevelID, CategoryID, InstructorID
     FROM course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$errors = [];
$title = $record['Title'];
$description = $record['Description'];
$imageAlt = $record['ImageAlt'] ?? '';
$duration = (string) $record['DurationWeeks'];
$levelID = (string) $record['LevelID'];
$categoryID = (string) $record['CategoryID'];
$instructorID = (string) ($record['InstructorID'] ?? '');
$currentImage = $record['ImageURL'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = courseInputFromPost();
    [
        'title' => $title, 'description' => $description, 'imageAlt' => $imageAlt,
        'duration' => $duration, 'levelID' => $levelID,
        'categoryID' => $categoryID, 'instructorID' => $instructorID,
    ] = $in;

    $errors = validateCourse($pdo, $in);

    $imageFile = null;
    if (!$errors) {
        try {
            $imageFile = uploadCourseImage($_FILES['file'] ?? null);
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE course
                 SET Title = :title,
                     Description = :description,
                     ImageURL = COALESCE(:imageURL, ImageURL),
                     ImageAlt = :imageAlt,
                     DurationWeeks = :duration,
                     LevelID = :levelID,
                     CategoryID = :categoryID,
                     InstructorID = :instructorID
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'imageURL' => $imageFile, // NULL keeps the current image
                'imageAlt' => $imageAlt !== '' ? $imageAlt : null,
                'duration' => (int) $duration,
                'levelID' => (int) $levelID,
                'categoryID' => (int) $categoryID,
                'instructorID' => $instructorID === '' ? null : (int) $instructorID,
                'id' => $id,
            ]);

            // Remove the old file only after the new one is saved
            if ($imageFile !== null) {
                removeCourseImage($record['ImageURL']);
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            removeCourseImage($imageFile);
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Edit Course';
$buttonText = 'Save changes';
require __DIR__ . '/course-form.php';
