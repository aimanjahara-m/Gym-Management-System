<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

include '../includes/header.php';
include '../includes/sidebar.php';

try {
    $stmt = $pdo->prepare("SELECT id, username, email, created_at FROM users WHERE role_id = 2 ORDER BY id ASC");
    $stmt->execute();
    $trainers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    $trainers = [];
}
?>

<main role="main" class="main-content">
    <div class="content-wrapper">
        <div class="pt-3 pb-2 mb-3 border-bottom d-flex justify-content-between align-items-center">
            <h1 class="h2">Trainers</h1>
            <a href="add.php" class="btn btn-primary">Add New Trainer</a>
        </div>

        <?php if ($trainers): ?>
            <div class="card shadow-sm" style="border-radius:10px; overflow:hidden;">
                <div class="card-header bg-dark text-white" style="font-size:1.1rem;">
                    <strong>Trainer List</strong>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#ID</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Joined On</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($trainers as $trainer): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($trainer['id']); ?></td>
                                        <td><?php echo htmlspecialchars($trainer['username']); ?></td>
                                        <td><?php echo htmlspecialchars($trainer['email']); ?></td>
                                        <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($trainer['created_at']))); ?></td>
                                        <td>
                                            <a href="edit.php?id=<?php echo $trainer['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="delete.php?id=<?php echo $trainer['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this trainer?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">No trainers found.</div>
        <?php endif; ?>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
