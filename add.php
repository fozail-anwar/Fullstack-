
<?php
require_once "connect.php";
require_once "functions.php";
require_once 'auth_check.php';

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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Resource</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>StudyHub</h1>
    <p>Add Learning Resource</p>
</header>

<nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="add.php">Add Resource</a></li>
        <li><a href="courses.php">Manage Courses</a></li>
    </ul>
</nav>

<main class="form-container">

    <h2>Add Resource</h2>

    <?php if ($errors): ?>

        <ul class="errors">

            <?php foreach ($errors as $error): ?>

                <li><?= htmlspecialchars($error) ?></li>

            <?php endforeach; ?>

        </ul>

    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <p>
            <label for="title">Title</label><br>

            <input
                type="text"
                id="title"
                name="title"
                maxlength="150"
                value="<?= htmlspecialchars($title) ?>"
                required>
        </p>

        <p>
            <label for="description">Description</label><br>

            <textarea
                id="description"
                name="description"
                rows="4"><?= htmlspecialchars($description) ?></textarea>
        </p>

        <p>
            <label for="course_id">Course</label><br>

            <select id="course_id" name="course_id" required>

                <option value="">
                    -- Choose a course --
                </option>

                <?php foreach ($courses as $c): ?>

                    <option
                        value="<?= (int)$c['CourseID'] ?>"
                        <?= (int)$c['CourseID'] === (int)$courseId ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($c['CourseName']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <a href="courses.php">Add or Edit Course</a>

        </p>

        <p>
            <label for="file">
                Image (JPG, PNG or WEBP, maximum 2 MB)
            </label>
            <br>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp">
        </p>

        <button type="submit">
            Add Resource
        </button>

        <a href="index.php">Cancel</a>

    </form>

</main>

<footer>
    <p>
        Created by Fozail Anwar | Herald College Kathmandu
    </p>
</footer>

</body>
</html>
