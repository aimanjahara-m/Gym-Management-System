<?php
// Include configuration and authentication
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../classes/Admin.php';

// Check if user is logged in and has admin role
check_login();
check_role('admin');

// Include header and sidebar
include 'includes/header.php';
include 'includes/sidebar.php';

$admin = new Admin();


try {
    $total_members        = $admin->getTotalMembers($pdo);
    $total_trainers       = $admin->getTotalTrainers($pdo);
    $active_memberships   = $admin->getActiveMemberships($pdo);
    $total_classes        = $admin->getTotalClasses($pdo);
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    $total_members = $total_trainers = $active_memberships = $total_classes = 0;
}
?>

<main role="main" class="main-content">
    <div class="content-wrapper">
        <div class="pt-3 pb-2 mb-3 border-bottom d-flex justify-content-between align-items-center">
            <h1 class="h2">Dashboard</h1>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-lg-3">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-header">Total Members</div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($total_members); ?></h5>
                            <p class="card-text">Registered gym members</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-header">Total Trainers</div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($total_trainers); ?></h5>
                            <p class="card-text">Active trainers</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-header">Active Memberships</div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($active_memberships); ?></h5>
                            <p class="card-text">Currently active memberships</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="card text-white bg-info mb-3">
                        <div class="card-header">Total Classes</div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($total_classes); ?></h5>
                            <p class="card-text">Available gym classes</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
// Include footer
include 'includes/footer.php';
?>
