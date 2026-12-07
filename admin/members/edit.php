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
    $stmt = $pdo->prepare("SELECT id, username, email FROM users WHERE id = :id AND role_id = (SELECT id FROM roles WHERE name = 'member')");
    $stmt->execute([':id' => $id]);
    $member = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$member) {
        header('Location: index.php?error=Member not found');
        exit;
    }

    $username = $member['username'];
    $email = $member['email'];
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    header('Location: index.php?error=DB error');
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
        // Check if email is already used by another user
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = :email AND id != :id");
        $stmt->execute([':email' => $email, ':id' => $id]);
        if ($stmt->fetchColumn() > 0) {
            $errors[] = "Email already in use by another member.";
        } else {
            $update_stmt = $pdo->prepare("UPDATE users SET username = :username, email = :email, created_at = NOW() WHERE id = :id");
            $success = $update_stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':id' => $id
            ]);

            if ($success) {
                header('Location: index.php?msg=Member updated successfully');
                exit;
            } else {
                $errors[] = "Failed to update member.";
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
            <h1 class="h2">Edit Member</h1>
        </div>

        <?php if ($errors): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo htmlspecialchars($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm" style="border-radius:10px; overflow:hidden; max-width:700px; margin:auto;">
            <div class="card-header bg-warning text-dark" style="font-size:1.1rem;">
                <strong>Edit Member Details</strong>
            </div>
            <div class="card-body">
                <form method="post" action="edit.php?id=<?php echo $id; ?>" novalidate>
                    <div class="form-group">
                        <label for="username">Username <span class="text-danger">*</span></label>
                        <input type="text" id="usernam" name="username" class="form-control" required value="<?php echo htmlspecialchars($username); ?>">       
                    </div>

                    <div class="form-group mt-3">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" class="form-control"  required value="<?php echo htmlspecialchars($email); ?>">
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-success">Update Member</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>


<?php include '../includes/footer.php'; ?>
