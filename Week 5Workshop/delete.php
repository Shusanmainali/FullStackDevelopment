<?php
require 'auth_check.php';
require_once __DIR__ . '/connect.php';

// Validate the course ID supplied in the URL.
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

// Load the course so the user can confirm exactly what will be deleted.
$stmt = $pdo->prepare(
    'SELECT course_id, course_name, image
     FROM courses
     WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    http_response_code(404);
    exit('Course not found.');
}

$error = '';

// Delete only after the user submits the confirmation form using POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $delete = $pdo->prepare(
            'DELETE FROM courses WHERE course_id = :id'
        );
        $delete->execute(['id' => $id]);

        if ($delete->rowCount() === 1) {
            // Remove the course image only after the database row is deleted.
            if (!empty($course['image'])) {
                $imageName = basename($course['image']);
                $imagePath = __DIR__ . '/uploads/' . $imageName;

                if (is_file($imagePath)) {
                    unlink($imagePath);
                }
            }

            header('Location: index.php');
            exit;
        }

        $error = 'The course was not deleted. It may have already been removed.';
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted. It may be linked to existing learning resources.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Confirm deletion of a course from the StudyNest learning platform.">
    <title>Delete Course | StudyNest</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-wrap { max-width: 720px; margin: 2rem auto; padding: 0 1rem; }
        .confirm-card { padding: 1.5rem; background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; }
        .form-actions { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; margin-top: 1.25rem; }
        .form-actions button { border: 0; cursor: pointer; font: inherit; }
        .form-error { margin-bottom: 1rem; padding: 1rem; color: #991b1b; background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; }
        .delete-button { background: #b91c1c; color: #fff; padding: .7rem 1rem; border-radius: 7px; }
        .delete-button:hover { background: #991b1b; }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="index.php" class="brand">
                <span class="brand-mark">SN</span>
                <span class="brand-text">Study<strong>Nest</strong></span>
            </a>
            <nav class="main-nav" aria-label="Main navigation">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#courses">Courses</a></li>
                    <li><a href="add.php">Add Course</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="form-wrap">
        <header class="section-head">
            <h1>Delete Course</h1>
            <p>Please confirm before deleting this course.</p>
        </header>

        <?php if ($error !== ''): ?>
            <p class="form-error" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <section class="confirm-card">
            <p>
                Are you sure you want to delete
                <strong><?= htmlspecialchars($course['course_name'], ENT_QUOTES, 'UTF-8') ?></strong>?
            </p>
            <p>This action cannot be undone.</p>

            <form method="post">
                <div class="form-actions">
                    <button type="submit" class="delete-button">Yes, delete course</button>
                    <a href="index.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </section>
    </main>

    <footer class="site-footer">
        <p class="copyright">&copy; <?= date('Y') ?> StudyNest. All rights reserved.</p>
    </footer>
</body>
</html>
