<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $member_id = $_POST['member_id'] ?? null;
    $trainer_id = $_POST['trainer_id'] ?? null;

    if ($member_id && $trainer_id) {
        $stmt = $pdo->prepare("INSERT INTO trainer_assignments (member_id, trainer_id) VALUES (:member_id, :trainer_id)");
        $stmt->execute([
            ':member_id' => $member_id,
            ':trainer_id' => $trainer_id
        ]);
        header("Location: index.php?msg=Trainer assigned successfully");
        exit;
    } else {
        $errors[] = "All fields are required.";
    }
}

// Fetch members (role_id = 3)
$members = $pdo->query("SELECT id, username FROM users WHERE role_id = 3")->fetchAll(PDO::FETCH_ASSOC);

// Fetch trainers (role_id = 2)
$trainers = $pdo->query("SELECT id, username FROM users WHERE role_id = 2")->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-wrapper">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0">Assign Trainer to Member</h3>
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
                                <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['username']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Trainer</label>
                        <select name="trainer_id" class="form-control" required>
                            <option value="">Select Trainer</option>
                            <?php foreach ($trainers as $t): ?>
                                <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['username']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Assign Trainer</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>

            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
