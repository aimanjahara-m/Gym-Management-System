<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

$errors = [];
$name = '';
$description = '';
$schedule = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['class_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $schedule = trim($_POST['schedule'] ?? '');

    if ($name === '') {
        $errors[] = "Class name is required.";
    }
    if ($schedule === '') {
        $errors[] = "Schedule is required.";
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO classes (name, description, schedule, created_at) VALUES (:name, :description, :schedule, NOW())");
            $success = $stmt->execute([
                ':name' => $name,
                ':description' => $description,
                ':schedule' => $schedule
            ]);

            if ($success) {
                header('Location: index.php?msg=Class added successfully');
                exit;
            } else {
                $errors[] = "Failed to add class.";
            }
        } catch (PDOException $e) {
            error_log("DB error: " . $e->getMessage());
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
                <h1 class="h5 mb-0">Add New Class</h1>
            </div>
            <div class="card-body">
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php foreach ($errors as $err): ?>
                                <li><?php echo htmlspecialchars($err); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="add.php" novalidate>
                    <div class="form-group">
                        <label for="class_name">Class Name <span class="text-danger">*</span></label>
                        <input type="text" id="class_name" name="class_name" class="form-control" required value="<?php echo htmlspecialchars($name); ?>">
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" class="form-control"><?php echo htmlspecialchars($description); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="schedule">Schedule <span class="text-danger">*</span></label>
                        <input type="text" id="schedule" name="schedule" class="form-control" required placeholder="e.g. Mon/Wed/Fri 6-7 PM" value="<?php echo htmlspecialchars($schedule); ?>">
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary mr-2">Add Class</button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
