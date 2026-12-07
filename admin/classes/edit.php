<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    header('Location: index.php');
    exit;
}

$errors = [];
$class_name = '';
$description = '';
$schedule = '';

try {
    $stmt = $pdo->prepare("SELECT * FROM classes WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $class = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$class) {
        header('Location: index.php');
        exit;
    }

    $class_name = $class['name']; 
    $description = $class['description'];
    $schedule = $class['schedule'];
} catch (PDOException $e) {
    error_log("DB error (fetch): " . $e->getMessage());
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_name = trim($_POST['class_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $schedule = trim($_POST['schedule'] ?? '');

    if ($class_name === '') {
        $errors[] = "Class name is required.";
    }
    if ($schedule === '') {
        $errors[] = "Schedule is required.";
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                UPDATE classes 
                SET name = :name, description = :description, schedule = :schedule, created_at= NOW() 
                WHERE id = :id
            ");
            $success = $stmt->execute([
                ':name' => $class_name,
                ':description' => $description,
                ':schedule' => $schedule,
                ':id' => $id
            ]);

            if ($success) {
                header('Location: index.php?msg=Class updated successfully');
                exit;
            } else {
                $errors[] = "Failed to update class.";
            }
        } catch (PDOException $e) {
            error_log("DB error (update): " . $e->getMessage());
            $errors[] = "Database error occurred.";
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main role="main" class="main-content">
    <div class="content-wrapper">
        <div class="card shadow-sm" style="border-radius:10px; overflow:hidden;">
            <div class="card-header bg-dark text-white">
                <h1 class="h5 mb-0">Edit Class</h1>
            </div>
            <div class="card-body">
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="edit.php?id=<?= $id ?>" novalidate>
                    <div class="form-group">
                        <label for="class_name">Class Name <span class="text-danger">*</span></label>
                        <input type="text" id="class_name" name="class_name" class="form-control" required value="<?= htmlspecialchars($class_name) ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" class="form-control"><?= htmlspecialchars($description) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="schedule">Schedule <span class="text-danger">*</span></label>
                        <input type="text" id="schedule" name="schedule" class="form-control" required value="<?= htmlspecialchars($schedule) ?>">
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary mr-2">Update Class</button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
