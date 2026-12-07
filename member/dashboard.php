<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../classes/member.php';

check_login();
enforce_role('member');

$member = new Member();
$member->setName($_SESSION['username'] ?? 'Member');
$member->setId($_SESSION['user_id'] ?? null); 

$member_name = $member->getName();


try {
    $memberships = $member->getMemberships($pdo);
} catch (PDOException $e) {
    error_log("Membership fetch error: " . $e->getMessage());
    $memberships = [];
}

try {
    $booked_classes = $member->getBookedClasses($pdo);
} catch (PDOException $e) {
    error_log("Class fetch error: " . $e->getMessage());
    $booked_classes = [];
}

//Merge memberships + classes
$items = array_merge($memberships, $booked_classes);

//Sorts all items by most recent date(start_date or booked_at)
usort($items, function ($a, $b) {
    $dateA = $a['type'] === 'membership' ? $a['start_date'] : $a['booked_at'];
    $dateB = $b['type'] === 'membership' ? $b['start_date'] : $b['booked_at'];
    return strtotime($dateB) <=> strtotime($dateA);
});

include 'includes/header.php';
include 'includes/sidebar.php'; 
?>

<main class="col-md-9 ml-sm-auto col-lg-10 px-4">
    <h1 class="h2 border-bottom mt-4 b">Welcome, <?= htmlspecialchars($member_name); ?>!</h1>

    <h3 class="h2 border-bottom mt-4">My Memberships & Booked Classes</h3>
    <div class="d-flex flex-wrap gap-3 mt-3">
        <?php if ($items): //Checks if there are any memberships or classes to display?> 
            <?php foreach ($items as $item): ?>
                <?php if ($item['type'] === 'membership'): ?>
                    <?php
                        $bgClass = match($item['status']) {
                            'active' => 'bg-success',
                            'expired' => 'bg-secondary',
                            'cancelled' => 'bg-danger',
                            default => 'bg-info',
                        };
                    ?>
                    <div class="card text-white <?= $bgClass ?>" style="flex: 1 1 30%; min-width: 280px; margin: 10px;">
                        <div class="card-header"><?= ucfirst($item['status']) ?> Membership</div>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($item['plan_name'] ?? 'N/A') ?></h5>
                            <p class="card-text">
                                <strong>Price:</strong> $<?= number_format($item['price'], 2) ?><br>
                                <strong>Duration:</strong> <?= $item['duration'] ?> months<br>
                                <strong>Start:</strong> <?= htmlspecialchars($item['start_date']) ?><br>
                                <strong>End:</strong> <?= htmlspecialchars($item['end_date']) ?><br>
                                <?php if (!empty($item['description'])): ?>
                                    <strong>Description:</strong> <?= htmlspecialchars($item['description']) ?>
                                <?php endif; ?>
                            </p>
                    
                        </div>
                    </div>
                <?php elseif ($item['type'] === 'class'): ?>
                    <?php
                        $bgClass = $item['status'] === 'active' ? 'bg-primary' : 'bg-secondary';
                    ?>
                    <div class="card text-white <?= $bgClass ?>" style="flex: 1 1 30%; min-width: 280px; margin: 10px;">
                        <div class="card-header"><?= ucfirst($item['status']) ?> Class</div>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($item['class_name']) ?></h5>
                            <p class="card-text">
                                <strong>Schedule:</strong> <?= htmlspecialchars($item['schedule']) ?><br>
                                <?php if (!empty($item['description'])): ?>
                                    <strong>Description:</strong> <?= htmlspecialchars($item['description']) ?><br>
                                <?php endif; ?>
                                <strong>Booked At:</strong> <?= htmlspecialchars($item['booked_at']) ?>
                            </p>
                            
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info w-100">No memberships or classes found.</div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
