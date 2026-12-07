<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../classes/trainer.php';


check_login();
enforce_role('trainer'); // ensures only trainers can access

// Get trainer info from session
$trainer_id   = $_SESSION['user_id'] ?? null;
$trainer_name = $_SESSION['username'] ?? 'Trainer';

$trainer = new Trainer();
$trainer->setId($trainer_id);

try {
    $class_count  = $trainer->countAssignedClasses($pdo);
    $member_count = $trainer->countAssignedMembers($pdo);
} catch (PDOException $e) {
    error_log("DB Error: " . $e->getMessage());
    $class_count = $member_count = 0;
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="col-md-9 ml-sm-auto col-lg-10 px-4">
    <h1 class="h2 border-bottom mt-4 b">Welcome, <?= htmlspecialchars($trainer_name); ?>!</h1>

    <h3 class="h2 border-bottom mt-4">My Classes & Members</h3>
    <div class="d-flex flex-wrap gap-3 mt-3">
        <!-- Classes Card -->
        <div class="card text-white bg-primary" style="flex: 1 1 30%; min-width: 280px; margin: 10px;">
            <div class="card-header">Your Classes</div>
            <div class="card-body">
                <h5 class="card-title"><?= $class_count ?></h5>
                <p class="card-text">Total classes assigned to you.</p>
            </div>
        </div>

        <!-- Members Card -->
        <div class="card text-white bg-success" style="flex: 1 1 30%; min-width: 280px; margin: 10px;">
            <div class="card-header">Assigned Members</div>
            <div class="card-body">
                <h5 class="card-title"><?= $member_count ?></h5>
                <p class="card-text">Members assigned under your guidance.</p>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
