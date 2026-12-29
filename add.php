
<?php

require_once 'session_config.php';
require_once 'connect.php';
require_once 'functions.php';
require_once 'auth_check.php';
require_once 'blade.php';

$errors = [];
$title = '';
$description = '';
$courseId = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    if ($title === '' || strlen($title) > 150) {
        $errors[] = 'Title is required and must not exceed 150 bytes.';
    }

    if ($courseId === false || $courseId < 1) {

        $errors[] = 'Please choose a valid course.';

    } else {

        $check = $pdo->prepare(
            'SELECT COUNT(*)
             FROM SH_Courses
             WHERE CourseID = :id'
        );

        $check->execute([
            'id' => $courseId
        ]);

        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing course.';
        }
    }

    // Image upload
    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {

            $errors[] = 'File is too large (maximum 2 MB).';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {

                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';

                $mime = null;
            }
        }
    }

    // Create uploads directory if needed
    $uploadDir = __DIR__ . '/uploads';

    if (!$errors && $mime !== null) {

        if (!is_dir($uploadDir)) {

            if (!mkdir($uploadDir, 0755, true)) {
                $errors[] = 'Could not create uploads folder.';
            }
        }
    }

    // Save uploaded image
    if (!$errors && $mime !== null) {

        $thumbnailFile =
            bin2hex(random_bytes(16))
            . '.'
            . $allowed[$mime];

        $uploadedPath =
            $uploadDir . '/' . $thumbnailFile;

        if (!move_uploaded_file(
            $file['tmp_name'],
            $uploadedPath
        )) {

            $errors[] = 'The image could not be saved.';

            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }

    // Insert resource
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO SH_Resources
                (
                    ResourceTitle,
                    Description,
                    CourseID,
                    ThumbnailFile
                )
                VALUES
                (
                    :title,
                    :description,
                    :course,
                    :thumbnail
                )'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'course' => $courseId,
                'thumbnail' => $thumbnailFile
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if (
                $uploadedPath !== null &&
                is_file($uploadedPath)
            ) {
                unlink($uploadedPath);
            }

            error_log($e->getMessage());

            $errors[] =
                'The record could not be saved. Please try again.';
        }
    }
}

// Retrieve courses
$courses = $pdo->query(
    'SELECT CourseID, CourseName
     FROM SH_Courses
     ORDER BY CourseName'
)->fetchAll();

// Send data to Blade view
echo $blade->run('add', [
    'errors' => $errors,
    'title' => $title,
    'description' => $description,
    'courseId' => $courseId,
    'courses' => $courses
]);
