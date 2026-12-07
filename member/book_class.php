<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

check_login();

if (!check_role('member')) {
    header('Location: ../login.php');
    exit;
}

$member_id = $_SESSION['user_id'] ?? null;
$errors = [];
$success = '';

// Fetch available classes
try {
    $stmt = $pdo->query("SELECT id, name, description, schedule FROM classes ORDER BY name");
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    $classes = [];
}

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_id = $_POST['class_id'] ?? '';

    if (!$class_id || !is_numeric($class_id)) {
        $errors[] = "Please select a valid class.";
    } else {
        // Check if already enrolled
        try {
            $stmt = $pdo->prepare("SELECT 1 FROM class_bookings WHERE user_id = :user_id AND class_id = :class_id AND status = 'active'");
            $stmt->execute([':user_id' => $member_id, ':class_id' => $class_id]);

            if ($stmt->fetch()) {
                $errors[] = "You are already enrolled in this class.";
            }
        } catch (PDOException $e) {
            error_log("DB error: " . $e->getMessage());
            $errors[] = "Database error while checking existing bookings.";
        }
    }

    // Insert booking if no errors
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO class_bookings (user_id, class_id, status) VALUES (:user_id, :class_id, 'active')");
            $stmt->execute([':user_id' => $member_id, ':class_id' => $class_id]);
            $success = "Successfully booked the class.";
        } catch (PDOException $e) {
            error_log("DB error: " . $e->getMessage());
            $errors[] = "Failed to book the class.";
        }
    }
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="col-md-9 ml-sm-auto col-lg-10 px-4">
    <h1 class="h2 border-bottom mt-4">Book a Class</h1>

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

    <form method="post" action="book_class.php" class="mt-3">
        <div class="form-group">
            <label for="class_id">Select Class</label>
            <select id="class_id" name="class_id" class="form-control" required>
                <option value="">-- Select a Class --</option>
                <?php foreach ($classes as $class): ?>
                    <option value="<?php echo $class['id']; ?>" 
                        <?php if (isset($_POST['class_id']) && $_POST['class_id'] == $class['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($class['name'] . ' - ' . $class['schedule']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Book Class</button>
    </form>
</main>

<?php include 'includes/footer.php'; ?>
