
<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and create beautiful websites.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=600&q=80",
        "alt" => "Laptop used for web development",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],
    [
        "title" => "Computer Science",
        "description" => "Understand programming concepts and logic.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=600&q=80",
        "alt" => "Computer programming on a laptop",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 8
        ]
    ],
    [
        "title" => "Study Skills",
        "description" => "Develop better learning and exam preparation habits.",
        "image" => "https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=600&q=80",
        "alt" => "Books and notebooks for studying",
        "category" => [
            "Level" => "Beginner",
            "Length" => 3
        ]
    ],
    [
        "title" => "Database Systems",
        "description" => "Learn database concepts and SQL fundamentals.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=600&q=80",
        "alt" => "Computer screen displaying technical work",
        "category" => [
            "Level" => "Advanced",
            "Length" => 5
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

require_once 'functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Learnify | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="header">
    <div class="logo">Learnify</div>

    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#beginner">Beginners</a>
        <a href="#resources">Resources</a>
        <a href="#about">About</a>
    </nav>
</header>

<main id="home">

<section class="hero">

    <div class="hero-text">
        <p class="tag">YOUR LEARNING JOURNEY</p>

        <h1>Learn Today.<br>Lead Tomorrow.</h1>

        <p>
            Explore educational resources, improve your skills
            and discover something new every day.
        </p>

        <a href="#courses" class="btn">Explore Courses →</a>
    </div>

    <figure class="hero-image">
        <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=900&q=80"
             alt="Books and study materials">

        <figcaption>Your next chapter starts here.</figcaption>
    </figure>

</section>

<section id="courses" class="section">

    <div class="section-heading">
        <p class="tag">EXPLORE</p>
        <h2>Popular Learning Courses</h2>
        <p>Choose a subject and start learning.</p>
    </div>

    <div class="course-grid">

        <?php foreach ($featuredCourses as $course): ?>

        <article class="course-card">

            <img src="<?= htmlspecialchars($course["image"]) ?>"
                 alt="<?= htmlspecialchars($course["alt"]) ?>">

            <div class="card-content">

                <span class="category">
                    <?= htmlspecialchars($course["category"]["Level"]) ?>
                </span>

                <h3><?= htmlspecialchars($course["title"]) ?></h3>

                <p><?= htmlspecialchars($course["description"]) ?></p>

                <p>
                    Duration:
                    <?= formatDuration($course["category"]["Length"]) ?>
                </p>

                <a href="#resources">Explore Resources →</a>

            </div>

        </article>

        <?php endforeach; ?>

    </div>

</section>

<section id="beginner" class="section">

    <div class="section-heading">
        <p class="tag">START LEARNING</p>
        <h2>Beginner Courses</h2>
        <p>Courses suitable for beginners.</p>
    </div>

    <div class="course-grid">

        <?php foreach ($beginnerCourses as $course): ?>

        <article class="course-card">

            <img src="<?= htmlspecialchars($course["image"]) ?>"
                 alt="<?= htmlspecialchars($course["alt"]) ?>">

            <div class="card-content">

                <span class="category">
                    <?= htmlspecialchars($course["category"]["Level"]) ?>
                </span>

                <h3><?= htmlspecialchars($course["title"]) ?></h3>

                <p><?= htmlspecialchars($course["description"]) ?></p>

                <p>
                    Duration:
                    <?= formatDuration($course["category"]["Length"]) ?>
                </p>

            </div>

        </article>

        <?php endforeach; ?>

    </div>

</section>

<section class="section resource-layout" id="resources">

    <div class="resource-main">

        <p class="tag">COURSE INFORMATION</p>

        <h2>Course at a Glance</h2>

        <ul>
            <?php foreach ($courseSummaries as $summary): ?>

                <li><?= htmlspecialchars($summary) ?></li>

            <?php endforeach; ?>
        </ul>

        <h3 style="margin-top:25px">
            Total study time: <?= $totalWeeks ?> weeks
        </h3>

    </div>

    <aside class="sidebar">

        <h3>Learning Tips</h3>

        <p>Practice every day.</p>
        <p>Take organized notes.</p>
        <p>Review your lessons regularly.</p>

    </aside>

</section>

<section class="about-section" id="about">

    <h2>Learning Never Stops</h2>

    <p>
        Learnify is a student learning platform designed to make
        educational resources accessible, organized and enjoyable.
    </p>

</section>

</main>

<footer class="footer">

    <div>
        <h3>Learnify</h3>
        <p>Your companion for academic success.</p>
    </div>

    <div>
        <p>Quick Navigation</p>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
    </div>

    <p class="copyright">
        © 2026 Learnify | Student Learning Resource Platform
    </p>

</footer>

</body>
</html>
