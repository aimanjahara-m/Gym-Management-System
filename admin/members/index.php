<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

include '../includes/header.php';
include '../includes/sidebar.php';

try {
    $stmt = $pdo->prepare("
        SELECT id, username, email, created_at 
        FROM users 
        WHERE role_id = (SELECT id FROM roles WHERE name = 'member') 
        ORDER BY id ASC
    ");
    $stmt->execute();
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    $members = [];
}
?>

<main role="main" class="main-content">
    <div class="content-wrapper">
        <div class="pt-3 pb-2 mb-3 border-bottom d-flex justify-content-between align-items-center">
            <h1 class="h2">Members</h1>
            <a href="add.php" class="btn btn-primary">Add New Member</a>
        </div>

        <?php if ($members): ?>
            <div class="card shadow-sm" style="border-radius:10px; overflow:hidden;">
                <div class="card-header bg-primary text-white" style="font-size:1.1rem;">
                    <strong>Members List</strong>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0" style="border-radius:0;">
                            <thead class="thead-dark">
                                <tr>
                                    <th style="width:5%;">#ID</th>
                                    <th style="width:20%;">Username</th>
                                    <th style="width:25%;">Email</th>
                                    <th style="width:20%;">Joined On</th>
                                    <th style="width:20%;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($members as $member): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($member['id']); ?></td>
                                        <td><?php echo htmlspecialchars($member['username']); ?></td>
                                        <td><?php echo htmlspecialchars($member['email']); ?></td>
                                        <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($member['created_at']))); ?></td>
                                        <td>
                                            <a href="edit.php?id=<?php echo $member['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="delete.php?id=<?php echo $member['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this member?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">No members found.</div>
        <?php endif; ?>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
