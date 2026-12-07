<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

check_login();
enforce_role('member');

$member_id = $_SESSION['user_id'] ?? null;
$notifications = [];
$errors = [];

// Fetch messages sent to this member from trainers
try {
    $stmt = $pdo->prepare("
        SELECT m.id, m.subject AS title, m.message, m.sent_at AS created_at, u.username AS sender_name
        FROM messages m
        INNER JOIN users u ON m.sender_id = u.id
        WHERE m.receiver_id = :member_id
        ORDER BY m.sent_at DESC
        LIMIT 5
    ");
    $stmt->execute([':member_id' => $member_id]);
    $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    $errors[] = "Database error occurred.";
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="col-md-9 ml-sm-auto col-lg-10 px-4">
    <h1 class="h2 border-bottom mt-4">Messages from Trainers</h1>

    <?php if ($errors): ?>
        <div class="alert alert-danger mt-3">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row mt-3">
        <?php if ($notifications): ?>
            <?php foreach ($notifications as $note): ?>
                <div class="col-md-6 mb-3">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between">
                            <span class="fw-bold"><?= htmlspecialchars($note['title']); ?></span>
                            <small class="text-muted"><?= htmlspecialchars(date('Y-m-d H:i', strtotime($note['created_at']))); ?></small>
                        </div>
                        <div class="card-body">
                            <p class="card-text"><?= nl2br(htmlspecialchars($note['message'])); ?></p>
                            <p class="text-muted small mb-0">From Trainer: <?= htmlspecialchars($note['sender_name'] ?? 'Unknown'); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">You have no messages from your trainers.</div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
