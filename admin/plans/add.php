<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

// Initialize variables
$errors = [];
$plan_name = '';
$duration_months = '';
$price = '';
$description = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plan_name = trim($_POST['plan_name'] ?? '');
    $duration_months = trim($_POST['duration_months'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validation
    if ($plan_name === '') {
        $errors[] = "Plan name is required.";
    }
    if ($duration_months === '' || !ctype_digit($duration_months) || (int)$duration_months <= 0) {
        $errors[] = "Duration must be a positive integer.";
    }
    if ($price === '' || !is_numeric($price) || (float)$price < 0) {
        $errors[] = "Price must be a non-negative number.";
    }

    // Insert into database
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO plans (name, duration, price, description, created_at)
                VALUES (:name, :duration, :price, :description, NOW())
            ");
            $success = $stmt->execute([
                ':name' => $plan_name,
                ':duration' => (int)$duration_months,
                ':price' => (float)$price,
                ':description' => $description
            ]);

            if ($success) {
                header('Location: index.php?msg=Plan added successfully');
                exit;
            } else {
                $errors[] = "Failed to add plan.";
            }
        } catch (PDOException $e) {
            error_log("DB error: " . $e->getMessage());
            $errors[] = "Database error occurred.";
        }
    }
}

// Include layout
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main role="main" class="main-content">
    <div class="content-wrapper">
        <div class="card shadow-sm" style="border-radius:10px; overflow:hidden;">
            <div class="card-header bg-dark text-white">
                <h1 class="h5 mb-0">Add New Membership Plan</h1>
            </div>
            <div class="card-body">
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php foreach ($errors as $err): ?>
                                <li><?php echo htmlspecialchars($err); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="add.php" novalidate>
                    <div class="form-group">
                        <label for="plan_name">Plan Name <span class="text-danger">*</span></label>
                        <input type="text" id="plan_name" name="plan_name" class="form-control" required value="<?php echo htmlspecialchars($plan_name); ?>">
                    </div>
                    <div class="form-group">
                        <label for="duration_months">Duration (Months) <span class="text-danger">*</span></label>
                        <input type="number" id="duration_months" name="duration_months" class="form-control" min="1" required value="<?php echo htmlspecialchars($duration_months); ?>">
                    </div>
                    <div class="form-group">
                        <label for="price">Price (Rs) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" id="price" name="price" class="form-control" required value="<?php echo htmlspecialchars($price); ?>">
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" class="form-control"><?php echo htmlspecialchars($description); ?></textarea>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary mr-2">Add Plan</button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
