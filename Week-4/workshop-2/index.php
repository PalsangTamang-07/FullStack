<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/upload-helper.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(c.Title LIKE :searchTitle OR c.Description LIKE :searchDescription)';
    $params['searchTitle'] = '%' . $search . '%';
    $params['searchDescription'] = '%' . $search . '%';
}

if ($filter !== '' && ctype_digit($filter)) {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = (int) $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM course c
    INNER JOIN level l ON c.LevelID = l.LevelID
    INNER JOIN category cat ON c.CategoryID = cat.CategoryID
    LEFT JOIN instructor i ON c.InstructorID = i.InstructorID';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT
            c.CourseID,
            c.Title,
            c.Description,
            c.ImageURL,
            c.ImageAlt,
            c.DurationWeeks,
            c.LevelID,
            l.LevelName,
            cat.CategoryName,
            i.FullName'
    . $fromSql
    . $whereSql
    . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(
        ':' . $key,
        $value,
        is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR
    );
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$levels = $pdo->query(
    'SELECT LevelID, LevelName FROM level ORDER BY LevelID'
)->fetchAll();

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Learnify | Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <a class="logo" href="index.php">Learnify</a>

    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#tutorials">Tutorials</a>
        <a href="#about">About</a>
        <a class="nav-add" href="add.php">Add Course +</a>
    </nav>
</header>

<main id="home">

    <section class="hero">
        <div class="hero-text">
            <p class="eyebrow">YOUR LEARNING JOURNEY</p>
            <h1>Learn Today.<br>Lead Tomorrow.</h1>
            <p>
                Explore educational resources, improve your skills
                and discover something new every day.
            </p>
            <a href="#courses" class="primary">Explore Courses &rarr;</a>
        </div>

        <figure class="hero-image">
            <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=900&q=80"
                 alt="Books and study materials on a table">
            <figcaption>Your next chapter starts here.</figcaption>
        </figure>
    </section>

    <section id="courses" class="section">
        <div class="section-heading">
            <div>
                <p class="eyebrow">EXPLORE</p>
                <h2>Popular Learning Courses</h2>
                <p>Choose a subject and start learning.</p>
            </div>
            <a class="text-link" href="add.php">Add a course +</a>
        </div>

            <form method="get" action="index.php" class="search-form">
                <input
                    type="search"
                    name="q"
                    placeholder="Search courses..."
                    value="<?= h($search) ?>"
                >

                <select name="filter">
                    <option value="">All levels</option>
                    <?php foreach ($levels as $level): ?>
                        <option
                            value="<?= (int) $level['LevelID'] ?>"
                            <?= $filter === (string) $level['LevelID'] ? 'selected' : '' ?>
                        >
                            <?= h($level['LevelName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button class="primary" type="submit">Search</button>
                <a class="reset-link" href="index.php">Reset</a>
            </form>

            <p class="result-count"><?= $totalRecords ?> course(s) found</p>

            <div class="course-grid">
                <?php if (!$rows): ?>
                    <p>No courses found. Try another search or filter.</p>
                <?php endif; ?>

                <?php foreach ($rows as $row): ?>
                    <article class="card">
                        <?php if (!empty($row['ImageURL'])): ?>
                            <img
                                class="course-image"
                                src="<?= h(courseImageUrl($row['ImageURL'])) ?>"
                                alt="<?= h($row['ImageAlt'] ?? '') ?>"
                            >
                        <?php else: ?>
                            <div class="image-placeholder">Learnify</div>
                        <?php endif; ?>

                        <div class="card-content">
                            <span class="tag">
                                <?= h($row['CategoryName']) ?> · <?= h($row['LevelName']) ?>
                            </span>
                            <h3><?= h($row['Title']) ?></h3>
                            <p><?= h($row['Description']) ?></p>
                            <div class="meta">
                                <?= (int) $row['DurationWeeks'] ?> weeks ·
                                <?= h($row['FullName'] ?? 'Instructor not assigned') ?>
                            </div>
                            <div class="actions">
                                <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                                <a
                                    class="delete-link"
                                    href="delete.php?id=<?= (int) $row['CourseID'] ?>"
                                >Delete</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav class="pagination" aria-label="Course pages">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php
                        $linkParams = ['page' => $i];

                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }

                        if ($filter !== '') {
                            $linkParams['filter'] = $filter;
                        }

                        $url = 'index.php?' . http_build_query($linkParams);
                        ?>
                        <a
                            class="<?= $i === $page ? 'active' : '' ?>"
                            href="<?= h($url) ?>"
                        >
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                </nav>
            <?php endif; ?>
    </section>

    <section id="resources" class="section resource-layout">

        <div class="resource-main">
            <p class="eyebrow">LEARNING MATERIALS</p>
            <h2>Study Resources</h2>
            <p>Helpful materials to support your academic journey.</p>

            <div class="resource-list">
                <article class="resource-item">
                    <div class="resource-icon"></div>
                    <div>
                        <h3>Lecture Notes</h3>
                        <p>Organized notes for different subjects.</p>
                    </div>
                    <a href="https://www.khanacademy.org/" target="_blank" rel="noopener">Visit &rarr;</a>
                </article>

                <article class="resource-item">
                    <div class="resource-icon"></div>
                    <div>
                        <h3>Video Tutorials</h3>
                        <p>Learn concepts through educational videos.</p>
                    </div>
                    <a href="https://www.youtube.com/education" target="_blank" rel="noopener">Visit &rarr;</a>
                </article>

                <article class="resource-item">
                    <div class="resource-icon"></div>
                    <div>
                        <h3>Practice Exercises</h3>
                        <p>Test your understanding with exercises.</p>
                    </div>
                    <a href="https://www.w3schools.com/" target="_blank" rel="noopener">Visit &rarr;</a>
                </article>
            </div>
        </div>

        <aside class="sidebar">
            <h3>Announcements</h3>
            <div class="announcement">
                <span>DEC 05</span>
                <p>New learning materials are available this week.</p>
            </div>
            <div class="announcement">
                <span>DEC 08</span>
                <p>Remember to complete your weekly practice tasks.</p>
            </div>

            <h3>Quick Links</h3>
            <ul>
                <li><a href="#tutorials">Learning Tutorials</a></li>
                <li><a href="#courses">Available Courses</a></li>
                <li><a href="#about">About Learnify</a></li>
            </ul>
        </aside>

    </section>

    <section id="tutorials" class="section media-section">
        <div class="section-heading">
            <div>
                <p class="eyebrow">MULTIMEDIA LEARNING</p>
                <h2>Learn Through Media</h2>
                <p>Explore video and audio learning materials.</p>
            </div>
        </div>

        <div class="media-grid">
            <article class="media-card">
                <h3>HTML Introduction</h3>
                <video controls poster="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80">
                    <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
                    Your browser does not support video.
                </video>
                <p>Video demonstration using an HTML5 video player.</p>
            </article>

            <article class="media-card">
                <h3>Audio Learning</h3>
                <audio controls>
                    <source src="Audio/audio.mp3" type="audio/mpeg">
                    Your browser does not support audio.
                </audio>
                <p>Listen to an audio sample using HTML5 audio controls.</p>
            </article>
        </div>
    </section>

    <section id="about" class="about">
        <h2>Learning Never Stops</h2>
        <p>
            Learnify is a student learning platform designed to make
            educational resources accessible, organized and enjoyable.
        </p>
    </section>

</main>

<footer>
    &copy; <?= date('Y') ?> Learnify | Student Learning Resource Platform
</footer>

</body>
</html>