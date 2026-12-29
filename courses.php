
<?php

require_once 'session_config.php';
require_once 'connect.php';
require_once 'functions.php';
require_once 'auth_check.php';
require_once 'blade.php';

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

// Render Blade view
echo $blade->run('courses', [
    'id' => $id,
    'isEditing' => $isEditing,
    'errors' => $errors,
    'courseName' => $courseName,
    'description' => $description,
    'courseLevel' => $courseLevel,
    'durationWeeks' => $durationWeeks,
    'levels' => $levels,
    'courses' => $courses
]);
