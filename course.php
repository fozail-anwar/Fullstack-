
<?php
require_once "connect.php";
require_once "functions.php";
require_once 'auth_check.php';
$errors = [];

$courseName = '';
$description = '';
$courseLevel = '';
$durationWeeks = '';

$levels = [
    'Beginner',
    'Intermediate',
    'Advanced'
];

// Check whether editing a course
$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

$isEditing = $id !== false && $id > 0;

// Retrieve existing course
if ($isEditing) {

    $stmt = $pdo->prepare(
        'SELECT CourseID,
                CourseName,
                Description,
                CourseLevel,
                DurationWeeks
         FROM SH_Courses
         WHERE CourseID = :id'
    );

    $stmt->execute([
        'id' => $id
    ]);

    $course = $stmt->fetch();

    if (!$course) {
        header('Location: courses.php');
        exit;
    }

    $courseName = $course['CourseName'];
    $description = $course['Description'] ?? '';
    $courseLevel = $course['CourseLevel'] ?? '';
    $durationWeeks = $course['DurationWeeks'] ?? '';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseName = trim($_POST['course_name'] ?? '');

    $description = trim($_POST['description'] ?? '');

    $courseLevel = trim($_POST['course_level'] ?? '');

    $durationWeeks = filter_var(
        $_POST['duration_weeks'] ?? '',
        FILTER_VALIDATE_INT
    );

    // Validate course name
    if ($courseName === '' || strlen($courseName) > 100) {

        $errors[] =
            'Course name is required and must not exceed 100 bytes.';
    }

    // Validate description
    if ($description === '') {

        $errors[] = 'Description is required.';
    }

    // Validate course level
    if (!in_array($courseLevel, $levels, true)) {

        $errors[] = 'Please choose a valid course level.';
    }

    // Validate duration
    if ($durationWeeks === false || $durationWeeks < 1) {

        $errors[] = 'Duration must be at least 1 week.';
    }

    // Check duplicate course name
    if (!$errors) {

        $check = $pdo->prepare(
            'SELECT COUNT(*)
             FROM SH_Courses
             WHERE CourseName = :name
             AND CourseID != :id'
        );

        $check->execute([
            'name' => $courseName,
            'id' => $isEditing ? $id : 0
        ]);

        if ($check->fetchColumn() > 0) {

            $errors[] = 'This course already exists.';
        }
    }

    // Save course
    if (!$errors) {

        try {

            if ($isEditing) {

                // Update existing course
                $stmt = $pdo->prepare(
                    'UPDATE SH_Courses
                     SET CourseName = :name,
                         Description = :description,
                         CourseLevel = :level,
                         DurationWeeks = :duration
                     WHERE CourseID = :id'
                );

                $stmt->execute([
                    'name' => $courseName,
                    'description' => $description,
                    'level' => $courseLevel,
                    'duration' => $durationWeeks,
                    'id' => $id
                ]);

            } else {

                // Insert new course
                $stmt = $pdo->prepare(
                    'INSERT INTO SH_Courses
                    (
                        CourseName,
                        Description,
                        CourseLevel,
                        DurationWeeks
                    )
                    VALUES
                    (
                        :name,
                        :description,
                        :level,
                        :duration
                    )'
                );

                $stmt->execute([
                    'name' => $courseName,
                    'description' => $description,
                    'level' => $courseLevel,
                    'duration' => $durationWeeks
                ]);
            }

            header('Location: courses.php');
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $errors[] = 'The course could not be saved.';
        }
    }
}

// Retrieve all courses
$courses = $pdo->query(
    'SELECT CourseID,
            CourseName,
            Description,
            CourseLevel,
            DurationWeeks
     FROM SH_Courses
     ORDER BY CourseName'
)->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Courses</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<header>

    <h1>StudyHub</h1>

    <p>Manage Courses</p>

</header>

<nav>

    <ul>

        <li>
            <a href="index.php">Home</a>
        </li>

        <li>
            <a href="add.php">Add Resource</a>
        </li>

        <li>
            <a href="courses.php">Manage Courses</a>
        </li>

    </ul>

</nav>

<main class="form-container">

    <h2>
        <?= $isEditing ? 'Edit Course' : 'Add Course' ?>
    </h2>

    <!-- Display validation errors -->

    <?php if ($errors): ?>

        <ul class="errors">

            <?php foreach ($errors as $error): ?>

                <li>
                    <?= htmlspecialchars($error) ?>
                </li>

            <?php endforeach; ?>

        </ul>

    <?php endif; ?>

    <!-- Course Form -->

    <form method="post">

        <!-- Course Name -->

        <p>

            <label for="course_name">
                Course Name
            </label>

            <br>

            <input
                type="text"
                id="course_name"
                name="course_name"
                maxlength="100"
                value="<?= htmlspecialchars($courseName) ?>"
                required>

        </p>

        <!-- Description -->

        <p>

            <label for="description">
                Description
            </label>

            <br>

            <textarea
                id="description"
                name="description"
                rows="4"
                required><?= htmlspecialchars($description) ?></textarea>

        </p>

        <!-- Course Level -->

        <p>

            <label for="course_level">
                Course Level
            </label>

            <br>

            <select
                id="course_level"
                name="course_level"
                required>

                <option value="">
                    -- Choose Course Level --
                </option>

                <?php foreach ($levels as $level): ?>

                    <option
                        value="<?= htmlspecialchars($level) ?>"
                        <?= $courseLevel === $level ? 'selected' : '' ?>
                    >

                        <?= htmlspecialchars($level) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </p>

        <!-- Duration -->

        <p>

            <label for="duration_weeks">
                Duration (Weeks)
            </label>

            <br>

            <input
                type="number"
                id="duration_weeks"
                name="duration_weeks"
                min="1"
                value="<?= htmlspecialchars((string)$durationWeeks) ?>"
                required>

        </p>

        <!-- Submit Button -->

        <button type="submit">

            <?= $isEditing ? 'Save Changes' : 'Add Course' ?>

        </button>

        <?php if ($isEditing): ?>

            <a href="courses.php">Cancel</a>

        <?php endif; ?>

    </form>

    <!-- Existing Courses -->

    <h2 class="course-heading">
        Existing Courses
    </h2>

    <table class="course-table">

        <thead>

            <tr>

                <th>ID</th>

                <th>Course Name</th>

                <th>Description</th>

                <th>Level</th>

                <th>Duration</th>

                <th>Action</th>

            </tr>

        </thead>

        <tbody>

            <?php if (!$courses): ?>

                <tr>

                    <td colspan="6">
                        No courses found.
                    </td>

                </tr>

            <?php endif; ?>

            <?php foreach ($courses as $c): ?>

                <tr>

                    <td>
                        <?= (int)$c['CourseID'] ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($c['CourseName']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($c['Description'] ?? '') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($c['CourseLevel'] ?? '') ?>
                    </td>

                    <td>

                        <?php if ($c['DurationWeeks'] !== null): ?>

                            <?= (int)$c['DurationWeeks'] ?>

                            <?= (int)$c['DurationWeeks'] === 1 ? 'week' : 'weeks' ?>

                        <?php else: ?>

                            Not specified

                        <?php endif; ?>

                    </td>

                    <td>

                        <a href="courses.php?id=<?= (int)$c['CourseID'] ?>">

                            Edit

                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</main>

<footer>

    <p>
        Created by Fozail Anwar | Herald College Kathmandu
    </p>

</footer>

</body>

</html>
