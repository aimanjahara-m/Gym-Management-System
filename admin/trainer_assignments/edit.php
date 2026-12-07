<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

$errors = [];
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php?msg=Invalid assignment ID");
    exit;
}

// Fetch assignment
$stmt = $pdo->prepare("SELECT * FROM trainer_assignments WHERE id = :id");
$stmt->execute([':id' => $id]);
$assignment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$assignment) {
    header("Location: index.php?msg=Assignment not found");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $member_id = $_POST['member_id'] ?? null;
    $trainer_id = $_POST['trainer_id'] ?? null;

    if ($member_id && $trainer_id) {
        $update_stmt = $pdo->prepare("
            UPDATE trainer_assignments 
            SET member_id = :member_id, trainer_id = :trainer_id
            WHERE id = :id
        ");
        $update_stmt->execute([
            ':member_id' => $member_id,
            ':trainer_id' => $trainer_id,
            ':id' => $id
        ]);

        header("Location: index.php?msg=Trainer assignment updated successfully");
        exit;
    } else {
        $errors[] = "All fields are required.";
    }
}

// Fetch members and trainers
$members = $pdo->query("SELECT id, username FROM users WHERE role_id = 3")->fetchAll(PDO::FETCH_ASSOC);
$trainers = $pdo->query("SELECT id, username FROM users WHERE role_id = 2")->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-wrapper">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0">Edit Trainer Assignment</h3>
            </div>
            <div class="card-body">

                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Member</label>
                        <select name="member_id" class="form-control" required>
                            <option value="">Select Member</option>
                            <?php foreach ($members as $m): ?>
                                <option value="<?= $m['id'] ?>" <?= $m['id'] == $assignment['member_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($m['username']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Trainer</label>
                        <select name="trainer_id" class="form-control" required>
                            <option value="">Select Trainer</option>
                            <?php foreach ($trainers as $t): ?>
                                <option value="<?= $t['id'] ?>" <?= $t['id'] == $assignment['trainer_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($t['username']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Update Assignment</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>

            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
