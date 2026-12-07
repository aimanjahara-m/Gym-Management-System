<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

// Fetch assignments
$stmt = $pdo->query("
    SELECT ca.id, c.name AS class_name, u.username AS trainer_name, ca.assigned_at
    FROM class_assignments ca
    JOIN classes c ON ca.class_id = c.id
    JOIN users u ON ca.trainer_id = u.id
    ORDER BY ca.assigned_at DESC
");
$assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
include '../includes/sidebar.php';
?>


<main role="main" class="main-content">
    <div class="content-wrapper">
        <div class="pt-3 pb-2 mb-3 border-bottom d-flex justify-content-between align-items-center">
            <h1 class="h2">Class-Trainer Assignments</h1>
            <a href="add.php" class="btn btn-primary">Assign Trainer to Class</a>
        </div>

        <?php if ($assignments): ?>
            <div class="card shadow-sm" style="border-radius:10px; overflow:hidden;">
                <div class="card-header bg-dark text-white" style="font-size:1.1rem;">
                    <strong>Assigned Trainers List</strong>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Class</th>
                                    <th>Trainer</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($assignments as $a): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($a['id']); ?></td>
                                        <td><?= htmlspecialchars($a['class_name']); ?></td>
                                        <td><?= htmlspecialchars($a['trainer_name']); ?></td>
                                        <td>
                                            <a href="edit.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="delete.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center mb-0">
                        No trainer assign yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>


