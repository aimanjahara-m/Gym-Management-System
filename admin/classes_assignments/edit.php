<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

$errors = [];
$success = "";

// Fetch classes
$stmt = $pdo->query("SELECT id, name FROM classes ORDER BY name ASC");
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch trainers
$stmt = $pdo->prepare("SELECT id, username FROM users WHERE role_id = :role_id ORDER BY username ASC");
$stmt->execute([':role_id' => 2]); // adjust if trainer role_id is different
$trainers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch current assignment
$stmt = $pdo->prepare("SELECT * FROM class_assignments WHERE id = :id");
$stmt->execute([':id' => $id]);
$assignment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$assignment) {
    header('Location: index.php');
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_id = $_POST['class_id'] ?? '';
    $trainer_id = $_POST['trainer_id'] ?? '';

    if (!$class_id || !$trainer_id) {
        $errors[] = "Both Class and Trainer are required.";
    } else {
        try {
            // Check duplicate 
            $stmt = $pdo->prepare("SELECT 1 FROM class_assignments WHERE class_id = :class_id AND trainer_id = :trainer_id AND id != :id");
            $stmt->execute([':class_id' => $class_id, ':trainer_id' => $trainer_id, ':id' => $id]);
            if ($stmt->fetch()) {
                $errors[] = "This trainer is already assigned to the selected class.";
            } else {
                $stmt = $pdo->prepare("UPDATE class_assignments SET class_id = :class_id, trainer_id = :trainer_id WHERE id = :id");
                $stmt->execute([':class_id' => $class_id, ':trainer_id' => $trainer_id, ':id' => $id]);
                $success = "Assignment updated successfully!";
                $assignment['class_id'] = $class_id;
                $assignment['trainer_id'] = $trainer_id;
            }
        } catch (PDOException $e) {
            error_log("DB error: " . $e->getMessage());
            $errors[] = "Failed to update assignment.";
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main role="main" class="main-content">
    <div class="content-wrapper">
        <div class="pt-3 pb-2 mb-3 border-bottom d-flex justify-content-between align-items-center">
            <h1 class="h2">Edit Class Assignment</h1>
            <a href="index.php" class="btn btn-secondary">Back to List</a>
        </div>

        <div class="card shadow-sm" style="border-radius:10px; overflow:hidden;">
            <div class="card-header bg-dark text-white">
                <strong>Edit Assignment</strong>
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
                                <option value="<?= $class['id'] ?>" <?= ($assignment['class_id'] == $class['id']) ? 'selected' : '' ?>>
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
                                <option value="<?= $trainer['id'] ?>" <?= ($assignment['trainer_id'] == $trainer['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($trainer['username']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Assignment</button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
