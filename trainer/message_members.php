<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

check_login();

if (!check_role('trainer')) {
    header('Location: ../login.php');
    exit;
}

$trainer_id = $_SESSION['user_id'] ?? null;
$errors = [];
$success = '';

// Handle delete specific message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_message_id'])) {
    $delete_id = $_POST['delete_message_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM messages WHERE id = :id AND sender_id = :trainer_id");
        $stmt->execute([':id' => $delete_id, ':trainer_id' => $trainer_id]);
        $success = "Message deleted successfully.";
    } catch (PDOException $e) {
        error_log("DB error: " . $e->getMessage());
        $errors[] = "Failed to delete the message.";
    }
}

// Handle form submission to send a message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['delete_message_id'])) {
    $member_id = $_POST['member_id'] ?? '';
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$member_id || $subject === '' || $message === '') {
        $errors[] = "All fields are required.";
    } else {
        try {
            $stmt = $pdo->prepare("
                SELECT 1 FROM trainer_assignments
                WHERE member_id = :member_id AND trainer_id = :trainer_id
            ");
            $stmt->execute([
                ':member_id' => $member_id,
                ':trainer_id' => $trainer_id
            ]);
            if (!$stmt->fetch()) {
                $errors[] = "Invalid member selection.";
            }
        } catch (PDOException $e) {
            error_log("DB error: " . $e->getMessage());
            $errors[] = "Database error occurred.";
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO messages (sender_id, receiver_id, subject, message, sent_at)
                VALUES (:sender_id, :receiver_id, :subject, :message, NOW())
            ");
            $stmt->execute([
                ':sender_id' => $trainer_id,
                ':receiver_id' => $member_id,
                ':subject' => $subject,
                ':message' => $message
            ]);
            $success = "Message sent successfully.";
        } catch (PDOException $e) {
            error_log("DB error: " . $e->getMessage());
            $errors[] = "Failed to send message.";
        }
    }
}

// Fetch members
try {
    $stmt = $pdo->prepare("
        SELECT DISTINCT u.id, u.username AS name
        FROM users u
        JOIN trainer_assignments ta ON u.id = ta.member_id
        WHERE ta.trainer_id = :trainer_id
        ORDER BY u.username
    ");
    $stmt->execute([':trainer_id' => $trainer_id]);
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    $members = [];
}

// Fetch messages
try {
    $stmt = $pdo->prepare("
        SELECT m.id, m.subject, m.message, m.sent_at, u.username AS member_name
        FROM messages m
        JOIN users u ON m.receiver_id = u.id
        WHERE m.sender_id = :trainer_id
        ORDER BY m.sent_at DESC
        LIMIT 1
    ");
    $stmt->execute([':trainer_id' => $trainer_id]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    $messages = [];
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
    <h1 class="h2 mt-4 border-bottom">Message Members</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card mt-4" style="max-width: 100%;">
    <div class="card-header bg-primary text-white border-bottom">
        Send New Message
    </div>
    <div class="card-body">
        <form method="post" action="message_members.php">
            <div class="form-group">
                <label for="member_id">Member</label>
                <select id="member_id" name="member_id" class="form-control" required>
                    <option value="">Select Member</option>
                    <?php foreach ($members as $member): ?>
                        <option value="<?php echo $member['id']; ?>" <?php if (isset($_POST['member_id']) && $_POST['member_id'] == $member['id']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($member['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="subject">Subject</label>
                <input id="subject" name="subject" type="text" class="form-control" required value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" class="form-control" rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
            </div>

            <div class="text-right">
                <button type="submit" class="btn btn-success">Send Message</button>
            </div>
        </form>
    </div>
</div>


    <h3 class="border-bottom">Recent Messages Sent</h3>

    <div class="card mt-3" style="max-width: 100%;">
        <div class="card-header bg-primary text-white">
            Recent Messages
        </div>
        <div class="card-body">
            <?php if ($messages): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#ID</th>
                                <th>Member</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Sent At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $msg): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($msg['id']); ?></td>
                                    <td><?php echo htmlspecialchars($msg['member_name']); ?></td>
                                    <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                                    <td><?php echo nl2br(htmlspecialchars($msg['message'])); ?></td>
                                    <td><?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($msg['sent_at']))); ?></td>
                                    <td>
                                        <form method="post" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                            <input type="hidden" name="delete_message_id" value="<?php echo $msg['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-success">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted">No messages sent yet.</p>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
