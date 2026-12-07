<?php
session_start();
require_once 'includes/config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? '';

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password) || empty($role)) {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password !== $confirm_password) {
        
    } else {
        // Check if email or username already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $name]);
        if ($stmt->fetch()) {
            $error = "Email or username already registered.";
        } else {
            // Get role_id from roles table
            $stmt = $pdo->prepare("SELECT id FROM roles WHERE name = ?");//looks up the id of the selected role
            $stmt->execute([$role]);
            $role_row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$role_row) {
                $error = "Invalid role selected.";
            } else {
                $role_id = $role_row['id']; //Gets the numeric ID of the role from the DB
                $password_hashed = password_hash($password, PASSWORD_DEFAULT); //hashes the password securely — never store plain text passwords

                // Insert new user
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role_id) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $email, $password_hashed, $role_id]);

                $success = "Registration successful. You can now <a href='login.php'>login</a>.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register - Gym Management System</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
</head>
<body>
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <h2>Register</h2>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php elseif ($success): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        <form action="register.php" method="POST" novalidate>
                            <div class="form-group">
                                <label for="name">Full Name:</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email:</label>
                                <input type="email" class="form-control" id="email" name="email" required value>
                            </div>
                            <div class="form-group">
                                <label for="password">Password:</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirm Password:</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            <div class="form-group">
                                <label for="role">Register As:</label>
                                <select class="form-control" id="role" name="role" required>
                                    <option value="member" <?php echo (isset($role) && $role === 'member') ? 'selected' : ''; ?>>Member</option>
                                    <option value="trainer" <?php echo (isset($role) && $role === 'trainer') ? 'selected' : ''; ?>>Trainer</option>
                                </select>
                            </div>
                            <br>
                            <button type="submit" class="btn btn-success btn-block">Register</button>
                        </form>
                        <p class="mt-3 text-center">Already have an account? <a href="login.php">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/css/js/main.js"></script>
</body>
</html>
