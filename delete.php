
<?php

require_once 'session_config.php';
require_once 'connect.php';
require_once 'functions.php';
require_once 'auth_check.php';
require_once 'blade.php';

// Validate resource ID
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

// Delete resource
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

// Render Blade view
echo $blade->run('delete', [
    'id' => $id,
    'resource' => $resource,
    'error' => $error
]);
