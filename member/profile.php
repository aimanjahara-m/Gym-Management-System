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
$pwd_errors = [];
$pwd_success = '';

// Fetch current profile info
try {
    $stmt = $pdo->prepare("SELECT username, email, password FROM users WHERE id = :id");
    $stmt->execute([':id' => $member_id]);
    $profile = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$profile) {
        die("Profile not found.");
    }
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    die("Database error.");
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');

    if ($username === '' || $email === '') {
        $errors[] = "Username and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE users SET username = :username, email = :email WHERE id = :id");
            $stmt->execute([
                ':username' => $username,
                ':email'    => $email,
                ':id'       => $member_id
            ]);
            $success = "Profile updated successfully.";
            $_SESSION['username'] = $username; // Update session
            $profile['username'] = $username;
            $profile['email'] = $email;
        } catch (PDOException $e) {
            error_log("DB error: " . $e->getMessage());
            $errors[] = "Failed to update profile.";
        }
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!$current_password || !$new_password || !$confirm_password) {
        $pwd_errors[] = "All password fields are required.";
    } elseif (!password_verify($current_password, $profile['password'])) {
        $pwd_errors[] = "Current password is incorrect.";
    } elseif ($new_password !== $confirm_password) {
        $pwd_errors[] = "New password and confirm password do not match.";
    } else {
        // Hash new password and update
        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("UPDATE users SET password = :password WHERE id = :id");
            $stmt->execute([
                ':password' => $new_hash,
                ':id'       => $member_id
            ]);
            $pwd_success = "Password changed successfully.";
            // Update current profile password hash for further operations
            $profile['password'] = $new_hash;
        } catch (PDOException $e) {
            error_log("DB error: " . $e->getMessage());
            $pwd_errors[] = "Failed to update password.";
        }
    }
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="col-md-9 ml-sm-auto col-lg-10 px-4">
    <h1 class="h2 border-bottom mt-4">My Profile</h1>

    <div class="row mt-4">
        <!-- Profile Update Card -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    Update Your Profile
                </div>
                <div class="card-body">
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                    <?php endif; ?>
                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <ul>
                                <?php foreach ($errors as $err): ?>
                                    <li><?= htmlspecialchars($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="profile.php">
                        <input type="hidden" name="update_profile" value="1">
                        <div class="form-group mb-3">
                            <label for="username">Username *</label>
                            <input id="username" name="username" type="text" class="form-control" required value="<?= htmlspecialchars($profile['username']) ?>">
                        </div>
                        <div class="form-group mb-3">
                            <label for="email">Email *</label>
                            <input id="email" name="email" type="email" class="form-control" required value="<?= htmlspecialchars($profile['email']) ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Change Password Card -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    Change Password
                </div>
                <div class="card-body">
                    <?php if ($pwd_success): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($pwd_success) ?></div>
                    <?php endif; ?>
                    <?php if ($pwd_errors): ?>
                        <div class="alert alert-danger">
                            <ul>
                                <?php foreach ($pwd_errors as $err): ?>
                                    <li><?= htmlspecialchars($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="profile.php">
                        <input type="hidden" name="change_password" value="1">
                        <div class="form-group mb-3">
                            <label for="current_password">Current Password *</label>
                            <input id="current_password" name="current_password" type="password" class="form-control" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="new_password">New Password *</label>
                            <input id="new_password" name="new_password" type="password" class="form-control" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="confirm_password">Confirm New Password *</label>
                            <input id="confirm_password" name="confirm_password" type="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-warning">Change Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
