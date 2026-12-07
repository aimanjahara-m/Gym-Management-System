<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    header('Location: index.php');
    exit;
}

$errors = [];
$username = '';
$email = '';

try {
    $stmt = $pdo->prepare("SELECT id, username, email FROM users WHERE id = :id AND role_id = 2");
    $stmt->execute([':id' => $id]);
    $trainer = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$trainer) {
        header('Location: index.php');
        exit;
    }

    $username = $trainer['username'];
    $email = $trainer['email'];
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($username === '') {
        $errors[] = "Username is required.";
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = :email AND id != :id");
        $stmt->execute([':email' => $email, ':id' => $id]);
        if ($stmt->fetchColumn() > 0) {
            $errors[] = "Email already in use by another trainer.";
        } else {
            $update_stmt = $pdo->prepare("UPDATE users SET username = :username, email = :email WHERE id = :id");
            $success = $update_stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':id' => $id
            ]);

            if ($success) {
                header('Location: index.php?msg=Trainer updated successfully');
                exit;
            } else {
                $errors[] = "Failed to update trainer.";
            }
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main role="main" class="main-content">
    <div class="content-wrapper">
        <div class="card shadow-sm" style="border-radius:10px; overflow:hidden;">
            <div class="card-header bg-dark text-white">
                <h1 class="h5 mb-0">Edit Trainer</h1>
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

                <form method="post" action="edit.php?id=<?php echo $id; ?>" novalidate>
                    <div class="form-group">
                        <label for="username">Username <span class="text-danger">*</span></label>
                        <input type="text" id="username" name="username" class="form-control" required value="<?php echo htmlspecialchars($username); ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($email); ?>">
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary mr-2">Update Trainer</button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
