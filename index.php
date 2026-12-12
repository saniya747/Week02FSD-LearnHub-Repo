
<?php
require_once 'functions.php';

// Store all courses in one PHP array
$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and website development.",
        "image" => "students.png",
        "alt" => "Students learning web development",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Database Management",
        "description" => "Learn SQL, databases and data management.",
        "image" => "students.png",
        "alt" => "Students learning database management",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "Python Programming",
        "description" => "Learn Python programming and coding basics.",
        "image" => "students.png",
        "alt" => "Students learning Python programming",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "Cybersecurity",
        "description" => "Understand online security and cyber threats.",
        "image" => "students.png",
        "alt" => "Students learning cybersecurity",
        "category" => [
            "Level" => "Advanced",
            "Length" => "4 weeks"
        ]
    ]

];

// Task 3: Use array functions

$beginnerCourses = getCoursesByLevel(
    $featuredCourses,
    "Beginner"
);

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LearnHub - Student Resources</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header>
        <h1>LearnHub</h1>
        <p>Student learning resource platform</p>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
        </nav>
    </header>

    <main id="home">

        <!-- Welcome -->
        <section class="welcome">
            <h2>Welcome to LearnHub</h2>

            <p>
                Explore learning materials, tutorials and useful
                resources to improve your knowledge and skills.
            </p>
        </section>

        <div class="layout">

            <!-- Logo -->
            <img src="logo.jpg" alt="LearnHub Logo">

            <div class="content">

                <!-- All Courses -->
                <section>
                    <h2 id="courses">Popular Courses</h2>

                    <div class="cards">

                        <?php foreach ($featuredCourses as $course): ?>

                            <article class="card">

                                <img
                                    src="<?= $course["image"] ?>"
                                    alt="<?= $course["alt"] ?>">

                                <h3><?= $course["title"] ?></h3>

                                <p><?= $course["description"] ?></p>

                                <p>
                                    Level:
                                    <?= $course["category"]["Level"] ?>
                                </p>

                                <p>
                                    Duration:
                                    <?= formatDuration(
                                        (int) $course["category"]["Length"]
                                    ) ?>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    </div>
                </section>

                <!-- Beginner Courses -->
                <section>

                    <h2>Beginner Courses</h2>

                    <div class="cards">

                        <?php foreach ($beginnerCourses as $course): ?>

                            <article class="card">

                                <h3><?= $course["title"] ?></h3>

                                <p><?= $course["description"] ?></p>

                                <p>
                                    Duration:
                                    <?= formatDuration(
                                        (int) $course["category"]["Length"]
                                    ) ?>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

                <!-- Course Summary -->
                <section>

                    <h2>Course at a Glance</h2>

                    <ul>

                        <?php foreach ($courseSummaries as $summary): ?>

                            <li><?= $summary ?></li>

                        <?php endforeach; ?>

                    </ul>

                    <p>
                        <strong>Total study time:</strong>
                        <?= $totalWeeks ?> weeks
                    </p>

                </section>

                <!-- Learning Resources -->
                <section id="resources">

                    <h2>Learning Resources</h2>

                    <ul>
                        <li>
                            <a href="https://www.w3schools.com/html/">
                                HTML Tutorials
                            </a>
                        </li>

                        <li>
                            <a href="https://www.w3schools.com/css/">
                                CSS Tutorials
                            </a>
                        </li>

                        <li>
                            <a href="https://www.w3schools.com/sql/">
                                SQL Tutorials
                            </a>
                        </li>
                    </ul>

                </section>

                <!-- Learning Media -->
                <section id="media">

                    <h2>Learning Media</h2>

                    <figure>
                        <img
                            src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800"
                            alt="Student learning programming">

                        <figcaption>
                            Learning programming and technology
                        </figcaption>
                    </figure>

                    <h3>Video Learning</h3>

                    <video controls width="100%">
                        <source src="hotairballoons.mp4" type="video/mp4">
                        Your browser does not support video.
                    </video>

                    <h3>Audio Learning</h3>

                    <audio controls>
                        <source src="audio.mp3" type="audio/mpeg">
                        Your browser does not support audio.
                    </audio>

                </section>

            </div>

            <!-- Sidebar -->
            <aside>

                <h2>Study Tips</h2>

                <ul>
                    <li>Make a daily study schedule.</li>
                    <li>Take short breaks.</li>
                    <li>Practice coding regularly.</li>
                    <li>Review your notes.</li>
                </ul>

                <h2>Announcements</h2>

                <p>
                    Keep learning and practice your skills every day!
                </p>

            </aside>

        </div>

    </main>

    <!-- Footer -->
    <footer id="about">

        <p>&copy; 2026 LearnHub Student Resources</p>

        <p>
            Created for Full Stack Web Development Workshop
        </p>

    </footer>

</body>
</html>







