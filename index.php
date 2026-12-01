<?php

require_once "functions.php";

$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript basics.",
        "image" => "images.jpg",
        "alt" => "Web Development Course",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],

    [
        "title" => "Programming",
        "description" => "Understand coding fundamentals and logic.",
        "image" => "images.jpg",
        "alt" => "Programming Course",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 8
        ]
    ],

    [
        "title" => "Cyber Security",
        "description" => "Learn online safety and security concepts.",
        "image" => "images.jpg",
        "alt" => "Cyber Security Course",
        "category" => [
            "Level" => "Beginner",
            "Length" => 5
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header -->
    <header>
        <h1>StudyHub</h1>
        <p>Student Learning Resource Platform</p>
    </header>

    <!-- Navigation -->
    <nav>
        <ul>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#media">Media</a></li>
            <li><a href="#announcements">Announcements</a></li>
        </ul>
    </nav>

    <!-- Main Layout -->
    <main class="container">

        <div class="content">

            <!-- Courses -->

            <section id="courses">
                <h2>Popular Courses</h2>

                <div class="cards">

                    <?php foreach ($featuredCourses as $course): ?>

                    <article class="card">

                        

                        <h3><?= $course['title']; ?></h3>

                        <p><?= $course['description']; ?></p>

                        <p>
                            <strong>Level:</strong>
                            <?= $course['category']['Level']; ?>
                        </p>

                        <p>
                            <strong>Duration:</strong>
                            <?= formatDuration($course['category']['Length']); ?>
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

                        <h3><?= $course['title']; ?></h3>

                        <p><?= $course['description']; ?></p>

                        <p>
                            <?= formatDuration($course['category']['Length']); ?>
                        </p>

                    </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <!-- Course At A Glance -->

            <section>

                <h2>Course At A Glance</h2>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary; ?></li>
                    <?php endforeach; ?>

                </ul>

            </section>

            <!-- Total Study Time -->

            <section>

                <h2>Total Study Time</h2>

                <p>
                    Total study time:
                    <?= formatDuration($totalWeeks); ?>
                </p>

            </section>

            <!-- Resources -->

            <section id="resources">
                <h2>Learning Resources</h2>

                <figure>
                    <img src="images.jpg" alt="Students studying together">

                    <figcaption>
                        Students using digital learning resources.
                    </figcaption>
                </figure>

                <p>
                    StudyHub provides learning materials, notes,
                    tutorials and practice exercises for students.
                </p>

                <ul>
                    <li>Lecture Notes</li>
                    <li>Video Tutorials</li>
                    <li>Practice Questions</li>
                    <li>E-books</li>
                </ul>

            </section>

            <!-- Media -->

            <section id="media">

                <h2>Learning Media</h2>

                <video controls>
                    <source src="video-1.mp4" type="video/mp4">
                </video>

                <br><br>

                <audio controls>
                    <source src="Audio-1.mp3" type="audio/mpeg">
                </audio>

            </section>

        </div>

        <!-- Sidebar -->

        <aside id="announcements">

            <h2>Announcements</h2>

            <p>Workshop submission due this week.</p>

            <h3>Study Tips</h3>

            <ol>
                <li>Revise daily</li>
                <li>Practice coding</li>
                <li>Take short notes</li>
            </ol>

        </aside>

    </main>

    <!-- Footer -->

    <footer>
        <p>Created by Fozail Anwar | Herald College Kathmandu</p>
    </footer>

</body>
</html>