
<?php

require_once "session_config.php";
require_once "connect.php";
require_once "functions.php";

// Check login status
$isLoggedIn = isset($_SESSION['user_id']);

// Pagination
$perPage = 4;

$page = max(1, (int) ($_GET['page'] ?? 1));

$totalResources = (int) $pdo->query(
    'SELECT COUNT(*)
     FROM SH_Resources r
     INNER JOIN SH_Courses c
     ON r.CourseID = c.CourseID'
)->fetchColumn();

$totalPages = max(1, (int) ceil(
    $totalResources / $perPage
));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

// Retrieve resources
$stmt = $pdo->prepare(
    'SELECT r.ResourceID,
            r.ResourceTitle,
            r.Description,
            r.ThumbnailFile,
            c.CourseName
     FROM SH_Resources r
     INNER JOIN SH_Courses c
            ON r.CourseID = c.CourseID
     ORDER BY r.ResourceID DESC
     LIMIT :limit OFFSET :offset'
);

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$resources = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>StudyHub</title>

    <link rel="stylesheet" href="style.css?v=2">

</head>
<body>

    <!-- Header -->
    <header>

        <h1>StudyHub</h1>

        <p>Student Learning Resource Platform</p>

        <?php if ($isLoggedIn): ?>

            <p>
                Welcome,
                <?= htmlspecialchars($_SESSION['username']) ?>
            </p>

        <?php endif; ?>

    </header>

    <!-- Navigation -->
    <nav>
        <ul>

            <li><a href="#courses">Courses</a></li>

            <li><a href="#resources">Resources</a></li>

            <li><a href="#media">Media</a></li>

            <li>
                <a href="#announcements">Announcements</a>
            </li>

            <?php if ($isLoggedIn): ?>

                <li>
                    <a href="add.php">Add Resource</a>
                </li>

                <li>
                    <a href="course.php">Manage Courses</a>
                </li>

                <li>
                    <a href="logout.php">Logout</a>
                </li>

            <?php else: ?>

                <li>
                    <a href="login.php">Login</a>
                </li>

                <li>
                    <a href="register.php">Register</a>
                </li>

            <?php endif; ?>

        </ul>
    </nav>

    <!-- Main Layout -->
    <main class="container">

        <div class="content">

            <!-- Courses -->
            <section id="courses">

                <h2>Popular Courses</h2>

                <div class="cards">

                    <?php if (!$resources): ?>

                        <p>No records found.</p>

                    <?php endif; ?>

                    <?php foreach ($resources as $row): ?>

                        <article class="card">

                            <!-- Resource Image -->
                            <?php

                            $thumbnail = basename(
                                $row['ThumbnailFile'] ?? ''
                            );

                            $imagePath = 'learning-resources.png';

                            if (
                                $thumbnail !== '' &&
                                is_file(
                                    __DIR__ . '/uploads/' . $thumbnail
                                )
                            ) {

                                $imagePath = 'uploads/' .
                                    rawurlencode($thumbnail);

                            }

                            ?>

                            <img
                                src="<?= htmlspecialchars($imagePath) ?>"
                                alt="<?= htmlspecialchars($row['ResourceTitle']) ?>"
                            >

                            <!-- Resource Title -->
                            <h3>
                                <?= htmlspecialchars($row['ResourceTitle']) ?>
                            </h3>

                            <!-- Description -->
                            <p>
                                <?= htmlspecialchars($row['Description'] ?? '') ?>
                            </p>

                            <!-- Course Name -->
                            <p>

                                <strong>Course:</strong>

                                <?= htmlspecialchars($row['CourseName']) ?>

                            </p>

                            <!-- Edit and Delete Links -->
                            <?php if ($isLoggedIn): ?>

                                <p>

                                    <a href="edit.php?id=<?= (int)$row['ResourceID'] ?>">
                                        Edit
                                    </a>

                                    <a href="delete.php?id=<?= (int)$row['ResourceID'] ?>">
                                        Delete
                                    </a>

                                </p>

                            <?php endif; ?>

                        </article>

                    <?php endforeach; ?>

                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>

                    <div class="pagination">

                        <?php if ($page > 1): ?>

                            <a href="?page=<?= $page - 1 ?>#courses">
                                Previous
                            </a>

                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                            <a
                                href="?page=<?= $i ?>#courses"
                                class="<?= $i === $page ? 'active' : '' ?>"
                            >
                                <?= $i ?>
                            </a>

                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>

                            <a href="?page=<?= $page + 1 ?>#courses">
                                Next
                            </a>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

                <p class="page-info">

                    Page <?= $page ?> of <?= $totalPages ?>

                    | Total Resources: <?= $totalResources ?>

                </p>

                <?php if ($isLoggedIn): ?>

                    <p>
                        <a href="add.php">Add New Resource</a>
                    </p>

                <?php endif; ?>

            </section>

            <!-- Learning Resources -->
            <section id="resources">

                <h2>Learning Resources</h2>

                <figure>

                    <img
                        src="learning-resources.png"
                        alt="Digital Learning Resources"
                    >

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

            <!-- Learning Media -->
            <section id="media">

                <h2>Learning Media</h2>

                <video controls preload="metadata">

                    <source
                        src="video-1.mp4"
                        type="video/mp4"
                    >

                    Your browser does not support video.

                </video>

                <br><br>

                <audio controls preload="metadata">

                    <source
                        src="Audio-1.mp3"
                        type="audio/mpeg"
                    >

                    Your browser does not support audio.

                </audio>

            </section>

        </div>

        <!-- Sidebar -->
        <aside id="announcements">

            <h2>Announcements</h2>

            <p>
                Workshop submission due this week.
            </p>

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

        <p>
            Created by Fozail Anwar |
            Herald College Kathmandu
        </p>

    </footer>

</body>
</html>
