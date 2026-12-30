
<?php
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/connect.php';

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get username and password
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Find the user
    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Verify password
    if ($user && password_verify($password, $user['password'])) {

        // Generate a new session ID
        session_regenerate_id(true);

        // Store login information
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        // Redirect to home page
        header('Location: index.php');
        exit;

    } else {
        $error = 'Incorrect username or password.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Login to your StudyNest account.">

    <title>Login | StudyNest</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .form-wrap {
            max-width: 500px;
            margin: 3rem auto;
            padding: 0 1rem;
        }

        .login-form {
            display: grid;
            gap: 1rem;
            padding: 1.5rem;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .login-form label {
            display: block;
            margin-bottom: .4rem;
            font-weight: 600;
        }

        .login-form input {
            width: 100%;
            box-sizing: border-box;
            padding: .75rem;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font: inherit;
        }

        .login-form button {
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

        .login-link {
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
                    <li><a href="login.php" aria-current="page">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                </ul>
            </nav>

        </div>
    </header>

    <!-- Login Form -->
    <main class="form-wrap">

        <header class="section-head">
            <h1>Welcome Back</h1>
            <p>Login to access your StudyNest account.</p>
        </header>

        <?php if ($error): ?>
            <p class="form-error" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form class="login-form" method="post">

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
                Login
            </button>

            <p class="login-link">
                Don't have an account?
                <a href="register.php">Register here</a>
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
