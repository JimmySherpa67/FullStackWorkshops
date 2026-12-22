<?php
require 'auth_check.php';
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT courseID, title, imagePath FROM Course WHERE courseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE courseID = :id');
        $del->execute(['id' => $id]);
        if (!empty($record['imagePath'])) {
            $path = __DIR__ . '/uploads/' . basename($record['imagePath']);
            if (is_file($path)) {
                unlink($path);
            }
        }
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}

require __DIR__ . '/header.php';
?>
  <div class="layout form-layout">
    <main>
      <h1>Delete course</h1>
      <?php if ($error): ?>
          <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>
      <p>Are you sure you want to delete
         <strong><?= htmlspecialchars($record['title']) ?></strong>?</p>
      <form method="post" class="confirm-form">
          <button type="submit">Yes, delete</button>
          <a href="index.php">Cancel</a>
      </form>
    </main>
  </div>
<?php require __DIR__ . '/footer.php'; ?>
