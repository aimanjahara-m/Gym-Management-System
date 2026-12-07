<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

$assignments = $pdo->query("
    SELECT ta.id, m.username AS member, t.username AS trainer
    FROM trainer_assignments ta
    JOIN users m ON ta.member_id = m.id
    JOIN users t ON ta.trainer_id = t.id
")->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main role="main" class="main-content">
    <div class="content-wrapper">
        <div class="pt-3 pb-2 mb-3 border-bottom d-flex justify-content-between align-items-center">
            <h1 class="h2">Trainer Assignment</h1>
            <a href="add.php" class="btn btn-primary">Assign New Trainer</a>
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
                                    <th>Assignment</th>
                                    <th>Member</th>
                                    <th>Trainer</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($assignments as $a): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($a['id']); ?></td>
                                        <td><?= htmlspecialchars($a['member']); ?></td>
                                        <td><?= htmlspecialchars($a['trainer']); ?></td>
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
                        No trainer assign found.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
