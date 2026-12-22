<?php
require_once "connect.php";
require_once "functions.php";
require_once 'auth_check.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT ResourceID,
            ResourceTitle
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

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $delete = $pdo->prepare(
            'DELETE FROM SH_Resources
             WHERE ResourceID = :id'
        );

        $delete->execute([
            'id' => $id
        ]);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error =
            'This record could not be deleted. It may still be in use.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Resource</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Delete Resource</h1>

<?php if ($error): ?>
<p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<p>
Are you sure you want to delete
<strong><?= htmlspecialchars($resource['ResourceTitle']) ?></strong>?
</p>

<form method="post">
    <button type="submit">
        Yes, Delete
    </button>

    <a href="index.php">
        Cancel
    </a>
</form>

</body>
</html>