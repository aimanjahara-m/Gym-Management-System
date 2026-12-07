<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

include '../includes/header.php';
include '../includes/sidebar.php';

try {
    $stmt = $pdo->prepare("SELECT id, name, description, schedule FROM classes ORDER BY id ASC");
    $stmt->execute();
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    $classes = [];
}
?>

<main role="main" class="main-content">
    <div class="content-wrapper">
        <div class="pt-3 pb-2 mb-3 border-bottom d-flex justify-content-between align-items-center">
            <h1 class="h2">Classes</h1>
            <a href="add.php" class="btn btn-primary">Add New Class</a>
        </div>

        <?php if ($classes): ?>
            <div class="card shadow-sm" style="border-radius:10px; overflow:hidden;">
                <div class="card-header bg-dark text-white" style="font-size:1.1rem;">
                    <strong>Class List</strong>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#ID</th>
                                    <th>Class Name</th>
                                    <th>Description</th>
                                    <th>Schedule</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($classes as $class): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($class['id']); ?></td>
                                        <td><?php echo htmlspecialchars($class['name']); ?></td>
                                        <td><?php echo htmlspecialchars($class['description']); ?></td>
                                        <td><?php echo htmlspecialchars($class['schedule']); ?></td>
                                        <td>
                                            <a href="edit.php?id=<?php echo $class['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="delete.php?id=<?php echo $class['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this class?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">No classes found.</div>
        <?php endif; ?>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
