<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'] ?? null;
    $plan_id = $_POST['plan_id'] ?? null;
    $start_date = $_POST['start_date'] ?? null;

    if ($user_id && $plan_id && $start_date) {
        $plan_stmt = $pdo->prepare("SELECT duration FROM plans WHERE id = :id");
        $plan_stmt->execute([':id' => $plan_id]);
        $plan = $plan_stmt->fetch(PDO::FETCH_ASSOC);

        if ($plan) {
            $end_date = date('Y-m-d', strtotime("+{$plan['duration']} months", strtotime($start_date)));

            $stmt = $pdo->prepare("INSERT INTO memberships (user_id, plan_id, start_date, end_date, status) 
                                   VALUES (:user_id, :plan_id, :start_date, :end_date, 'active')");
            $stmt->execute([
                ':user_id'    => $user_id,
                ':plan_id'    => $plan_id,
                ':start_date' => $start_date,
                ':end_date'   => $end_date
            ]);

            header("Location: index.php?msg=Membership added successfully");
            exit;
        } else {
            $errors[] = "Invalid plan selected.";
        }
    } else {
        $errors[] = "All fields are required.";
    }
}

$members = $pdo->query("SELECT id, username FROM users WHERE role_id = 3")->fetchAll(PDO::FETCH_ASSOC);
$plans   = $pdo->query("SELECT id, name, duration, price FROM plans")->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-wrapper">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0">Add Membership</h3>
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
                                <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['username']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Plan</label>
                        <select name="plan_id" class="form-control" required>
                            <option value="">Select Plan</option>
                            <?php foreach ($plans as $p): ?>
                                <option value="<?= $p['id'] ?>">
                                    <?= htmlspecialchars($p['name']) ?> - <?= $p['duration'] ?> Month(s) - ₹<?= number_format($p['price'], 2) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-success">Add Membership</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>

            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
