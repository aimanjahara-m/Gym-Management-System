<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

$errors = [];
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php?msg=Invalid membership ID");
    exit;
}

// Fetch membership details
$stmt = $pdo->prepare("SELECT * FROM memberships WHERE id = :id");
$stmt->execute([':id' => $id]);
$membership = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$membership) {
    header("Location: index.php?msg=Membership not found");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'] ?? null;
    $plan_id = $_POST['plan_id'] ?? null;
    $start_date = $_POST['start_date'] ?? null;
    $status = $_POST['status'] ?? null;

    if ($user_id && $plan_id && $start_date && $status) {
        $plan_stmt = $pdo->prepare("SELECT duration FROM plans WHERE id = :id");
        $plan_stmt->execute([':id' => $plan_id]);
        $plan = $plan_stmt->fetch(PDO::FETCH_ASSOC);

        if ($plan) {
            $end_date = date('Y-m-d', strtotime("+{$plan['duration']} months", strtotime($start_date)));

            $update_stmt = $pdo->prepare("
                UPDATE memberships 
                SET user_id = :user_id, plan_id = :plan_id, start_date = :start_date, end_date = :end_date, status = :status 
                WHERE id = :id
            ");
            $update_stmt->execute([
                ':user_id' => $user_id,
                ':plan_id' => $plan_id,
                ':start_date' => $start_date,
                ':end_date' => $end_date,
                ':status' => $status,
                ':id' => $id
            ]);

            header("Location: index.php?msg=Membership updated successfully");
            exit;
        } else {
            $errors[] = "Invalid plan selected.";
        }
    } else {
        $errors[] = "All fields are required.";
    }
}

// Fetch members and plans
$members = $pdo->query("SELECT id, username FROM users WHERE role_id = 3")->fetchAll(PDO::FETCH_ASSOC);
$plans   = $pdo->query("SELECT id, name, duration, price FROM plans")->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-wrapper">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0">Edit Membership</h3>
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
                        <select name="user_id" class="form-control" required>
                            <option value="">Select Member</option>
                            <?php foreach ($members as $m): ?>
                                <option value="<?= $m['id'] ?>" <?= $m['id'] == $membership['user_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($m['username']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Plan</label>
                        <select name="plan_id" class="form-control" required>
                            <option value="">Select Plan</option>
                            <?php foreach ($plans as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= $p['id'] == $membership['plan_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p['name']) ?> - <?= $p['duration'] ?> Month(s) - ₹<?= number_format($p['price'], 2) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" required
                               value="<?= htmlspecialchars($membership['start_date']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control" required>
                            <?php
                            $statuses = ['active', 'expired', 'cancelled'];
                            foreach ($statuses as $statusOption):
                            ?>
                                <option value="<?= $statusOption ?>" <?= $statusOption == $membership['status'] ? 'selected' : '' ?>>
                                    <?= ucfirst($statusOption) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Update Membership</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>

            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
