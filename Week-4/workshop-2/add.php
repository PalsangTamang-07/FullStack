<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/upload-helper.php';

$errors = [];
$title = '';
$description = '';
$imageAlt = '';
$duration = '1';
$levelID = '';
$categoryID = '';
$instructorID = '';
$currentImage = null;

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
                'INSERT INTO course
                (Title, Description, ImageURL, ImageAlt, DurationWeeks,
                 LevelID, CategoryID, InstructorID)
                VALUES
                (:title, :description, :imageURL, :imageAlt, :duration,
                 :levelID, :categoryID, :instructorID)'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'imageURL' => $imageFile, // NULL when no file was chosen
                'imageAlt' => $imageAlt !== '' ? $imageAlt : null,
                'duration' => (int) $duration,
                'levelID' => (int) $levelID,
                'categoryID' => (int) $categoryID,
                'instructorID' => $instructorID === '' ? null : (int) $instructorID,
            ]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            removeCourseImage($imageFile); // do not leave an orphan file behind
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Add Course';
$buttonText = 'Add Course';
require __DIR__ . '/course-form.php';
