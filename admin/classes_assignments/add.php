<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

$errors = [];
$success = "";

// Fetch classes
try {
    $stmt = $pdo->query("SELECT id, name FROM classes ORDER BY name ASC");
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    $classes = [];
}

// Fetch trainers 
try {
    $stmt = $pdo->prepare("SELECT id, username FROM users WHERE role_id = :role_id ORDER BY username ASC");
    $stmt->execute([':role_id' => 2]);
    $trainers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    $trainers = [];
}

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_id = $_POST['class_id'] ?? '';
    $trainer_id = $_POST['trainer_id'] ?? '';

    if (!$class_id || !$trainer_id) {
        $errors[] = "Both Class and Trainer are required.";
    } else {
        try {
            // Prevent duplicate assignment
            $stmt = $pdo->prepare("SELECT 1 FROM class_assignments WHERE class_id = :class_id AND trainer_id = :trainer_id");
            $stmt->execute([':class_id' => $class_id, ':trainer_id' => $trainer_id]);
            if ($stmt->fetch()) {
                $errors[] = "This trainer is already assigned to the selected class.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO class_assignments (class_id, trainer_id) VALUES (:class_id, :trainer_id)");
                $stmt->execute([':class_id' => $class_id, ':trainer_id' => $trainer_id]);
                $success = "Trainer assigned to class successfully!";
            }
        } catch (PDOException $e) {
            error_log("DB error: " . $e->getMessage());
            $errors[] = "Failed to assign trainer.";
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main role="main" class="main-content">
    <div class="content-wrapper">
        <div class="pt-3 pb-2 mb-3 border-bottom d-flex justify-content-between align-items-center">
            <h1 class="h2">Assign Trainer to Class</h1>
            <a href="index.php" class="btn btn-secondary">Back to List</a>
        </div>

        <div class="card shadow-sm" style="border-radius:10px; overflow:hidden;">
            <div class="card-header bg-dark text-white">
                <strong>New Assignment</strong>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="form-group">
                        <label for="class_id">Select Class</label>
                        <select name="class_id" id="class_id" class="form-control" required>
                            <option value="">-- Select a Class --</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?= $class['id'] ?>" <?= (isset($_POST['class_id']) && $_POST['class_id'] == $class['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($class['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="trainer_id">Select Trainer</label>
                        <select name="trainer_id" id="trainer_id" class="form-control" required>
                            <option value="">-- Select a Trainer --</option>
                            <?php foreach ($trainers as $trainer): ?>
                                <option value="<?= $trainer['id'] ?>" <?= (isset($_POST['trainer_id']) && $_POST['trainer_id'] == $trainer['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($trainer['username']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Assign Trainer</button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
