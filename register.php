
<?php

require_once 'session_config.php';
require_once 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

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

            header('Location: login.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Register | StudyHub</title>

    <link rel="stylesheet" href="style.css">

</head>
<body>

    <header>
        <h1>StudyHub</h1>
        <p>Student Learning Resource Platform</p>
    </header>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
        </ul>
    </nav>

    <main class="form-container">

        <h2>Create Account</h2>

        <?php if ($error): ?>

            <p class="errors">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php endif; ?>

        <form method="post">

            <p>
                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter username"
                    maxlength="50"
                    required
                >
            </p>

            <p>
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter password"
                    required
                >
            </p>

            <p>
                <button type="submit">Register</button>
            </p>

            <p>
                Already have an account?
                <a href="login.php">Login here</a>
            </p>

        </form>

    </main>

    <footer>
        <p>
            Created by Fozail Anwar |
            Herald College Kathmandu
        </p>
    </footer>

</body>
</html>
