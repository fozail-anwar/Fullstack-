
<?php

require_once 'session_config.php';
require_once 'connect.php';
require_once 'blade.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');

    // Find the user
    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([
        $username
    ]);

    $user = $stmt->fetch();

    // Verify the password
    if (
        $user &&
        password_verify(
            $_POST['password'] ?? '',
            $user['password']
        )
    ) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        // Redirect to homepage
        header('Location: index.php');
        exit;

    } else {

        $error = 'Incorrect username or password.';

    }
}

// Render Blade view
echo $blade->run('login', [
    'error' => $error,
    'username' => $username
]);
