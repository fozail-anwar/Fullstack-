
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
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } elseif (strlen($username) > 50) {

        $error = 'Username must not exceed 50 bytes.';

    } else {

        // Check whether username already exists
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'That username is already taken.';

        } else {

            // Hash the password
            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert new user
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password)
                 VALUES (?, ?)'
            );

            $stmt->execute([$username, $hash]);

            // Redirect to login page
            header('Location: login.php');
            exit;
        }
    }
}

// Render Blade view
echo $blade->run('register', [
    'error' => $error,
    'username' => $username
]);
