<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

check_login();

if (!check_role('trainer')) {
    header('Location: ../login.php');
    exit;
}

$trainer_id = $_SESSION['user_id'] ?? null;

// Fetch members assigned to this trainer
try {
    $stmt = $pdo->prepare("
        SELECT ta.id, u.id AS member_id, u.username, u.email, u.created_at
        FROM trainer_assignments ta
        JOIN users u ON ta.member_id = u.id
        WHERE ta.trainer_id = :trainer_id
        ORDER BY u.username ASC
    ");
    $stmt->execute([':trainer_id' => $trainer_id]);
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    $members = [];
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>
<main class="col-md-9 ml-sm-auto col-lg-10 px-4">
      <h1 class="h2 mt-4 border-bottom">My Assigned Members</h1>

      <?php if ($members): ?>
        <div class="card mt-4 shadow-sm" style="border-radius: 10px;">
          <div class="card-header bg-primary text-white" style="border-top-left-radius: 10px; border-top-right-radius: 10px;">
            Members List
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-bordered mb-0">
                <thead class="thead-light">
                  <tr>
                    <th>#ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Joined On</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($members as $m): ?>
                    <tr>
                      <td><?= htmlspecialchars($m['member_id']) ?></td>
                      <td><?= htmlspecialchars($m['username']) ?></td>
                      <td><?= htmlspecialchars($m['email']) ?></td>
                      <td><?= htmlspecialchars(date('Y-m-d', strtotime($m['created_at']))) ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="alert alert-info mt-4">No members assigned to you yet.</div>
      <?php endif; ?>
    </main>

  </div>
</div>

<?php include 'includes/footer.php'; ?>

    