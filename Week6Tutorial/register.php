
<?php
require 'session_config.php';
require 'connect.php';
require 'blade.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $email === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } else {

        $stmt = $pdo->prepare(
            'SELECT * FROM users WHERE username = ? OR email = ?'
        );
        $stmt->execute([$username, $email]);

        if ($stmt->fetch()) {

            $error = 'Username or email already exists.';

        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO users (username, email, password)
                 VALUES (?, ?, ?)'
            );

            $stmt->execute([$username, $email, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}

echo $blade->run('register', [
    'error' => $error,
    'success' => $success
]);
