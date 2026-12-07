<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

include '../includes/header.php';
include '../includes/sidebar.php';

try {
    $stmt = $pdo->prepare("SELECT id, name, duration, price, description FROM plans ORDER BY id ASC");
    $stmt->execute();
    $plans = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    $plans = [];
}
?>

<main role="main" class="main-content">
    <div class="content-wrapper">
        <div class="pt-3 pb-2 mb-3 border-bottom d-flex justify-content-between align-items-center">
            <h1 class="h2">Membership</h1>
            <a href="add.php" class="btn btn-primary">Add New Membership</a>
        </div>

        <?php if ($plans): ?>
            <div class="card shadow-sm" style="border-radius:10px; overflow:hidden;">
                <div class="card-header bg-dark text-white" style="font-size:1.1rem;">
                    <strong>Membership List</strong>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>#ID</th>
                                    <th>Plan Name</th>
                                    <th>Duration (Months)</th>
                                    <th>Price (₹)</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($plans as $plan): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($plan['id']); ?></td>
                                        <td><strong><?= htmlspecialchars($plan['name']); ?></strong></td>
                                        <td><?= htmlspecialchars($plan['duration']); ?></td>
                                        <td><strong>₹<?= number_format($plan['price'], 2); ?></strong></td>
                                        <td><?= htmlspecialchars($plan['description']); ?></td>
                                        <td>
                                            <a href="edit.php?id=<?= $plan['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="delete.php?id=<?= $plan['id']; ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Delete this plan?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center mb-0">
                        No membership plans found.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
