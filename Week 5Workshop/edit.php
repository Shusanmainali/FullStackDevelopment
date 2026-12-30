<?php
require 'auth_check.php';
require_once __DIR__ . '/connect.php';

$errors = [];
$courseName = '';
$description = '';
$maxImageSize = 5 * 1024 * 1024; // 5 MB
$allowedImageTypes = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/gif'  => 'gif',
    'image/webp' => 'webp',
];

// Validate the course ID from the URL.
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

// Load the existing course.
$stmt = $pdo->prepare(
    'SELECT course_id, course_name, description, image
     FROM courses
     WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    http_response_code(404);
    exit('Course not found.');
}

$courseName = $course['course_name'];
$description = $course['description'] ?? '';
$currentImage = $course['image'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseName = trim($_POST['course_name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // course_name is VARCHAR(100).
    $nameLength = function_exists('mb_strlen')
        ? mb_strlen($courseName, 'UTF-8')
        : strlen($courseName);

    if ($courseName === '') {
        $errors[] = 'Course name is required.';
    } elseif ($nameLength > 100) {
        $errors[] = 'Course name must not exceed 100 characters.';
    }

    // Keep the current image unless a valid replacement is uploaded.
    $newImageFileName = null;
    $newImagePath = null;
    $oldImageToDelete = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadError = $_FILES['image']['error'];

        if ($uploadError !== UPLOAD_ERR_OK) {
            $errors[] = 'The image could not be uploaded. Please try again.';
        } elseif ($_FILES['image']['size'] > $maxImageSize) {
            $errors[] = 'Image size must be 5 MB or less.';
        } else {
            $tmpPath = $_FILES['image']['tmp_name'];
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($tmpPath);

            if (!isset($allowedImageTypes[$mimeType])) {
                $errors[] = 'Please upload a JPG, PNG, GIF, or WEBP image.';
            } else {
                $extension = $allowedImageTypes[$mimeType];
                $newImageFileName = bin2hex(random_bytes(16)) . '.' . $extension;
                $uploadDirectory = __DIR__ . '/uploads';

                if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {
                    $errors[] = 'The uploads folder is missing or is not writable.';
                    $newImageFileName = null;
                }
            }
        }
    }

    if (!$errors) {
        try {
            // Save a replacement image first, if one was uploaded.
            if ($newImageFileName !== null) {
                $newImagePath = __DIR__ . '/uploads/' . $newImageFileName;

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $newImagePath)) {
                    $errors[] = 'The image could not be saved. Check the uploads folder permissions.';
                }
            }

            if (!$errors) {
                $imageToSave = $newImageFileName !== null
                    ? $newImageFileName
                    : $currentImage;

                $update = $pdo->prepare(
                    'UPDATE courses
                     SET course_name = :course_name,
                         description = :description,
                         image = :image
                     WHERE course_id = :id'
                );

                $update->execute([
                    'course_name' => $courseName,
                    'description' => $description !== '' ? $description : null,
                    'image' => $imageToSave,
                    'id' => $id,
                ]);

                // Delete the previous image only after the database update succeeds.
                if ($newImageFileName !== null && !empty($currentImage)) {
                    $oldImageName = basename($currentImage);
                    $oldImagePath = __DIR__ . '/uploads/' . $oldImageName;

                    if (is_file($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }

                header('Location: index.php');
                exit;
            }
        } catch (PDOException $e) {
            // Remove a newly uploaded file if the database update fails.
            if ($newImagePath !== null && is_file($newImagePath)) {
                unlink($newImagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The course could not be updated. Please check the database and try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Edit a course on the StudyNest learning platform.">
    <title>Edit Course | StudyNest</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-wrap { max-width: 720px; margin: 2rem auto; padding: 0 1rem; }
        .course-form { display: grid; gap: 1rem; padding: 1.5rem; background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; }
        .course-form label { display: block; margin-bottom: .4rem; font-weight: 600; }
        .course-form input[type="text"], .course-form textarea, .course-form input[type="file"] { width: 100%; box-sizing: border-box; padding: .75rem; border: 1px solid #cbd5e1; border-radius: 7px; font: inherit; }
        .course-form textarea { min-height: 140px; resize: vertical; }
        .form-actions { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
        .form-actions button { border: 0; cursor: pointer; font: inherit; }
        .form-errors { margin-bottom: 1rem; padding: 1rem 1rem 1rem 2.25rem; color: #991b1b; background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; }
        .help-text { display: block; margin-top: .35rem; color: #64748b; font-size: .9rem; }
        .current-image { display: block; max-width: 220px; max-height: 160px; object-fit: contain; margin-top: .5rem; border-radius: 8px; }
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
            <h1>Edit Course</h1>
            <p>Update the course details below.</p>
        </header>

        <?php if ($errors): ?>
            <ul class="form-errors" role="alert">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form class="course-form" method="post" enctype="multipart/form-data">
            <div>
                <label for="course_name">Course name</label>
                <input
                    type="text"
                    id="course_name"
                    name="course_name"
                    maxlength="100"
                    value="<?= htmlspecialchars($courseName, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div>
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                ><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div>
                <label for="image">Replace course image (optional)</label>
                <?php if (!empty($currentImage)): ?>
                    <span class="help-text">Current image:</span>
                    <img
                        class="current-image"
                        src="uploads/<?= rawurlencode(basename($currentImage)) ?>"
                        alt="Current course image"
                    >
                <?php else: ?>
                    <span class="help-text">No image is currently saved for this course.</span>
                <?php endif; ?>
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp"
                >
                <span class="help-text">Allowed formats: JPG, PNG, GIF, WEBP. Maximum size: 5 MB. Leave empty to keep the current image.</span>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="index.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </main>

    <footer class="site-footer">
        <p class="copyright">&copy; <?= date('Y') ?> StudyNest. All rights reserved.</p>
    </footer>
</body>
</html>
