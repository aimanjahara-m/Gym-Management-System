<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

$errors = [];
$name = '';
$email = '';
$password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate inputs
    if ($name === '') {
        $errors[] = "Name is required.";
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    if ($password === '' || strlen($password) < 6) {
        $errors[] = "Password is required and must be at least 6 characters.";
    }

    if (empty($errors)) {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetchColumn() > 0) {
            $errors[] = "Email already exists.";
        } else {
            // Fetch the role_id for 'member'
            $role_stmt = $pdo->prepare("SELECT id FROM roles WHERE name = 'member'");
            $role_stmt->execute();
            $role_id = $role_stmt->fetchColumn();

            if (!$role_id) {
                $errors[] = "Role 'member' not found.";
            } else {
                // Insert new member
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $insert_stmt = $pdo->prepare("INSERT INTO users (username, email, password, role_id, created_at) VALUES (:username, :email, :password, :role_id, NOW())");
                $success = $insert_stmt->execute([
                    ':username' => $name,
                    ':email' => $email,
                    ':password' => $hashed_password,
                    ':role_id' => $role_id
                ]);

                if ($success) {
                    header('Location: index.php?msg=Member added successfully');
                    exit;
                } else {
                    // Debugging: show error details if insert fails
                    $errors[] = "Failed to add member: " . implode(' ', $insert_stmt->errorInfo());
                }
            }
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main role="main" class="main-content">
    <div class="content-wrapper">
        <div class="pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Add New Member</h1>
        </div>

        <div class="card shadow-sm" style="border-radius:10px; overflow:hidden; max-width:700px; margin:auto;">
            <div class="card-header bg-primary text-white" style="font-size:1.1rem;">
                <strong>Member Details</strong>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="name">Username</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>

                    <div class="form-group mt-3">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>

                    <div class="form-group mt-3">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-success">Add Member</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
