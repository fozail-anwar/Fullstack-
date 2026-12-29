
<?php

require_once 'session_config.php';
require_once 'connect.php';
require_once 'functions.php';
require_once 'auth_check.php';
require_once 'blade.php';

$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Retrieve existing resource
$stmt = $pdo->prepare(
    'SELECT ResourceID,
            ResourceTitle,
            Description,
            CourseID,
            ThumbnailFile
     FROM SH_Resources
     WHERE ResourceID = :id'
);

$stmt->execute([
    'id' => $id
]);

$resource = $stmt->fetch();

if (!$resource) {
    exit('Record not found.');
}

$errors = [];

$title = $resource['ResourceTitle'];
$description = $resource['Description'] ?? '';
$courseId = (int)$resource['CourseID'];
$thumbnailFile = $resource['ThumbnailFile'];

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

    // Save new image
    if (!$errors && $mime !== null) {

        $newThumbnail =
            bin2hex(random_bytes(16))
            . '.'
            . $allowed[$mime];

        $uploadedPath =
            $uploadDir . '/' . $newThumbnail;

        if (!move_uploaded_file(
            $file['tmp_name'],
            $uploadedPath
        )) {

            $errors[] = 'The image could not be saved.';

            $uploadedPath = null;

        } else {

            $thumbnailFile = $newThumbnail;
        }
    }

    // Update resource
    if (!$errors) {

        try {

            $update = $pdo->prepare(
                'UPDATE SH_Resources
                 SET ResourceTitle = :title,
                     Description = :description,
                     CourseID = :course,
                     ThumbnailFile = :thumbnail
                 WHERE ResourceID = :id'
            );

            $update->execute([
                'title' => $title,
                'description' => $description,
                'course' => $courseId,
                'thumbnail' => $thumbnailFile,
                'id' => $id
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

            $thumbnailFile = $resource['ThumbnailFile'];

            error_log($e->getMessage());

            $errors[] = 'The resource could not be updated.';
        }
    }
}

// Retrieve courses
$courses = $pdo->query(
    'SELECT CourseID, CourseName
     FROM SH_Courses
     ORDER BY CourseName'
)->fetchAll();

// Prepare current image
$thumbnail = basename($thumbnailFile ?? '');

$imagePath = 'learning-resources.png';

if (
    $thumbnail !== '' &&
    is_file(__DIR__ . '/uploads/' . $thumbnail)
) {
    $imagePath = 'uploads/' . rawurlencode($thumbnail);
}

// Send data to Blade view
echo $blade->run('edit', [
    'id' => $id,
    'errors' => $errors,
    'title' => $title,
    'description' => $description,
    'courseId' => $courseId,
    'courses' => $courses,
    'imagePath' => $imagePath
]);
