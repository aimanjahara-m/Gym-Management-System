<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

$msg = $_GET['msg'] ?? null;

// Fetch membership data with JOINs
$query = "
    SELECT 
        m.id, 
        u.username, 
        u.email, 
        p.name AS plan_name, 
        p.duration, 
        p.price,
        m.start_date, 
        m.end_date, 
        m.status
    FROM memberships m
    JOIN users u ON m.user_id = u.id
    JOIN plans p ON m.plan_id = p.id
    ORDER BY m.start_date DESC
";
$memberships = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-wrapper">

        <!-- Page Header -->
        <div class="pt-3 pb-2 mb-3 border-bottom d-flex justify-content-between align-items-center">
            <h1 class="h2">Memberships</h1>
            <a href="add.php" class="btn btn-primary">+ Add New Membership</a>
        </div>

        <!-- Success Message -->
        <?php if ($msg): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($msg) ?>
            </div>
        <?php endif; ?>

        <!-- Card Wrapper -->
        <div class="card shadow-sm" style="border-radius:10px; overflow:hidden;">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span><strong>Membership List</strong></span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 text-center align-middle">
                        <thead class="thead-dark">
                            <tr>
                                <th>Sr.No</th>
                                <th>Member</th>
                                <th>Email</th>
                                <th>Plan</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($memberships): ?>
                                <?php foreach ($memberships as $index => $m): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><strong><?= htmlspecialchars($m['username']) ?></strong></td>
                                        <td><?= htmlspecialchars($m['email']) ?></td>
                                        <td>
                                            <?= htmlspecialchars($m['plan_name']) ?><br>
                                            <small>₹<?= number_format($m['price'], 2) ?> / <?= $m['duration'] ?> month(s)</small>
                                        </td>
                                        <td><?= htmlspecialchars($m['start_date']) ?></td>
                                        <td><?= htmlspecialchars($m['end_date']) ?></td>
                                        <td>
                                            <span class="badge 
                                                <?= $m['status'] === 'active' ? 'bg-success' : ($m['status'] === 'expired' ? 'bg-warning' : 'bg-danger') ?>">
                                                <?= ucfirst($m['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="edit.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="delete.php?id=<?= $m['id'] ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Are you sure you want to delete this membership?');">
                                               Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No memberships found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</main>

<?php include '../includes/footer.php'; ?>
