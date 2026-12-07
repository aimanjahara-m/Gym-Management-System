<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

check_login();
enforce_role('trainer'); // only trainers can access

$trainer_id = $_SESSION['user_id'] ?? null;

try {
    $stmt = $pdo->prepare("
        SELECT c.id, c.name AS class_name, c.description, c.schedule, ca.assigned_at
        FROM class_assignments ca
        JOIN classes c ON ca.class_id = c.id
        WHERE ca.trainer_id = :trainer_id
        ORDER BY c.schedule ASC
    ");
    $stmt->execute([':trainer_id' => $trainer_id]);
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    $classes = [];
}

// Layout includes
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="col-md-9 ml-sm-auto col-lg-10 px-4">
      <h1 class="h2 mt-4 border-bottom">Timetable - My Classes</h1>

      <?php if ($classes): ?>
        <div class="card mt-4 shadow-sm" style="border-radius: 10px;">
          <div class="card-header bg-primary text-white" style="border-top-left-radius: 10px; border-top-right-radius: 10px;">
            Classes List
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-bordered mb-0">
                <thead class="thead-light">
                  <tr>
                    <th>#ID</th>
                    <th>Class Name</th>
                    <th>Description</th>
                    <th>Schedule</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($classes as $cl): ?>
                    <tr>
                      <td><?= htmlspecialchars($cl['id']) ?></td>
                      <td><?= htmlspecialchars($cl['class_name']) ?></td>
                      <td><?= htmlspecialchars($cl['description']) ?></td>
                      <td><?= htmlspecialchars($cl['schedule']) ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="alert alert-info mt-4">No classes assigned to you yet.</div>
      <?php endif; ?>
    </main>

  </div>
</div>

<?php include 'includes/footer.php'; ?>