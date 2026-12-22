<?php
require 'auth_check.php';
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT courseID, title, description, imagePath, imageAlt, levelName, lengthWeeks
     FROM Course
     WHERE courseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$title = $record['title'];
$description = $record['description'] ?? '';
$imageAlt = $record['imageAlt'] ?? '';
$levelName = $record['levelName'] ?? '';
$lengthWeeks = (string) ($record['lengthWeeks'] ?? '');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imageAlt = trim($_POST['imageAlt'] ?? '');
    $levelName = trim($_POST['levelName'] ?? '');
    $lengthWeeks = trim($_POST['lengthWeeks'] ?? '');
    $weeks = filter_var($lengthWeeks, FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 255) {
        $errors[] = 'Title is required and must be 255 characters or fewer.';
    }
    if (mb_strlen($imageAlt) > 255) {
        $errors[] = 'Image description must be 255 characters or fewer.';
    }
    if (!in_array($levelName, ['Beginner', 'Intermediate'], true)) {
        $errors[] = 'Choose Beginner or Intermediate.';
    }
    if ($weeks === false || $weeks < 1) {
        $errors[] = 'Length must be a whole number of 1 or more.';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET title = :title,
                     description = :description,
                     imagePath = COALESCE(:image, imagePath),
                     imageAlt = :imageAlt,
                     levelName = :levelName,
                     lengthWeeks = :lengthWeeks
                 WHERE courseID = :id'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description === '' ? null : $description,
                'image' => $imageFile,
                'imageAlt' => $imageAlt === '' ? null : $imageAlt,
                'levelName' => $levelName,
                'lengthWeeks' => $weeks,
                'id' => $id,
            ]);
            if ($imageFile !== null && !empty($record['imagePath'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['imagePath']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

require __DIR__ . '/header.php';
?>
  <div class="layout form-layout">
    <main>
      <h1>Edit course</h1>
      <?php if ($errors): ?>
          <ul class="errors">
          <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
          <?php endforeach; ?>
          </ul>
      <?php endif; ?>
      <form method="post" enctype="multipart/form-data" class="course-form">
          <label for="title">Title</label>
          <input type="text" id="title" name="title" maxlength="255"
                 value="<?= htmlspecialchars($title) ?>">

          <label for="description">Description</label>
          <textarea id="description" name="description" rows="5"><?= htmlspecialchars($description) ?></textarea>

          <label for="imageAlt">Image description</label>
          <input type="text" id="imageAlt" name="imageAlt" maxlength="255"
                 value="<?= htmlspecialchars($imageAlt) ?>">

          <label for="levelName">Level</label>
          <select id="levelName" name="levelName">
              <option value="">Choose a level</option>
              <option value="Beginner" <?= $levelName === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
              <option value="Intermediate" <?= $levelName === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
          </select>

          <label for="lengthWeeks">Length in weeks</label>
          <input type="text" id="lengthWeeks" name="lengthWeeks"
                 value="<?= htmlspecialchars($lengthWeeks) ?>">

          <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
          <input type="file" id="file" name="file"
                 accept="image/jpeg,image/png,image/webp">

          <button type="submit">Save changes</button>
      </form>
      <p><a href="index.php">Back to courses</a></p>
    </main>
  </div>
<?php require __DIR__ . '/footer.php'; ?>
