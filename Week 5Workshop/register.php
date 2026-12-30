
<?php
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/connect.php';

$error = '';
$username = '';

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

            // Hash the password before saving
            $hash = password_hash($password, PASSWORD_DEFAULT);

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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Create a StudyNest account.">

    <title>Register | StudyNest</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .form-wrap {
            max-width: 500px;
            margin: 3rem auto;
            padding: 0 1rem;
        }

        .register-form {
            display: grid;
            gap: 1rem;
            padding: 1.5rem;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .register-form label {
            display: block;
            margin-bottom: .4rem;
            font-weight: 600;
        }

        .register-form input {
            width: 100%;
            box-sizing: border-box;
            padding: .75rem;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font: inherit;
        }

        .register-form button {
            border: 0;
            cursor: pointer;
            font: inherit;
        }

        .form-error {
            padding: 1rem;
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
        }

        .register-link {
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header class="site-header">
        <div class="header-inner">

            <a href="index.php" class="brand">
                <span class="brand-mark">SN</span>
                <span class="brand-text">
                    Study<strong>Nest</strong>
                </span>
            </a>

            <nav class="main-nav" aria-label="Main navigation">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#courses">Courses</a></li>
                    <li><a href="add.php">Add Course</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php" aria-current="page">Register</a></li>
                </ul>
            </nav>

        </div>
    </header>

    <!-- Registration Form -->
    <main class="form-wrap">

        <header class="section-head">
            <h1>Create an Account</h1>
            <p>Register to join the StudyNest learning platform.</p>
        </header>

        <?php if ($error): ?>
            <p class="form-error" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form class="register-form" method="post">

            <div>
                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div>
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Register
            </button>

            <p class="register-link">
                Already have an account?
                <a href="login.php">Login here</a>
            </p>

        </form>

    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <p class="copyright">
            &copy; <?= date('Y') ?> StudyNest. All rights reserved.
        </p>
    </footer>

</body>
</html>
