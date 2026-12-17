<?php
// Shared layout + form for add.php and edit.php.
// Expects: $pageTitle, $buttonText, $errors, $title, $description, $imageAlt,
// $duration, $levelID, $categoryID, $instructorID, $currentImage (or null).
$options = loadFormOptions($pdo);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> | Learnify</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <a class="logo" href="index.php">Learnify</a>
        <nav>
            <a href="index.php">Home</a>
            <a href="index.php#courses">Courses</a>
            <a class="nav-add" href="add.php">Add Course +</a>
        </nav>
    </header>

    <main class="form-wrap">
        <h1><?= h($pageTitle) ?></h1>

        <?php if ($errors): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= h($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="course-form">
            <label for="title">Title
                <input type="text" id="title" name="title" maxlength="100" value="<?= h($title) ?>">
            </label>

            <label for="description">Description
                <textarea id="description" name="description" maxlength="255"><?= h($description) ?></textarea>
            </label>

            <label for="duration">Duration (weeks)
                <input type="number" id="duration" name="duration" min="1" max="255" value="<?= h($duration) ?>">
            </label>

            <label for="levelID">Level
                <select id="levelID" name="levelID">
                    <option value="">Choose a level</option>
                    <?php foreach ($options['levels'] as $o): ?>
                        <option value="<?= (int) $o['LevelID'] ?>" <?= (string) $o['LevelID'] === (string) $levelID ? 'selected' : '' ?>>
                            <?= h($o['LevelName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label for="categoryID">Category
                <select id="categoryID" name="categoryID">
                    <option value="">Choose a category</option>
                    <?php foreach ($options['categories'] as $o): ?>
                        <option value="<?= (int) $o['CategoryID'] ?>" <?= (string) $o['CategoryID'] === (string) $categoryID ? 'selected' : '' ?>>
                            <?= h($o['CategoryName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label for="instructorID">Instructor (optional)
                <select id="instructorID" name="instructorID">
                    <option value="">Not assigned</option>
                    <?php foreach ($options['instructors'] as $o): ?>
                        <option value="<?= (int) $o['InstructorID'] ?>" <?= (string) $o['InstructorID'] === (string) $instructorID ? 'selected' : '' ?>>
                            <?= h($o['FullName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <?php if (!empty($currentImage)): ?>
                <div>
                    <p class="muted">Current image (upload a new one to replace it):</p>
                    <img class="course-image" src="<?= h(courseImageUrl($currentImage)) ?>" alt="" style="max-width:220px">
                </div>
            <?php endif; ?>

            <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)
                <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
            </label>

            <label for="imageAlt">Image alt text
                <input type="text" id="imageAlt" name="imageAlt" maxlength="150" value="<?= h($imageAlt) ?>">
            </label>

            <button class="primary" type="submit"><?= h($buttonText) ?></button>
        </form>
    </main>
</body>
</html>
