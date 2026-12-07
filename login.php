<?php
session_start();//Starts a new PHP session
// config.php should be included to get $pdo connection
require_once 'includes/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') { //Gets the submitted username and password from the form
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = "Please enter username/email and password.";
    } else {
        // Fetch user and role name 
        $stmt = $pdo->prepare("
        SELECT users.id, users.username, users.email, users.password, users.role_id, roles.name AS role_name 
        FROM users 
        JOIN roles ON users.role_id = roles.id 
        WHERE users.username = ? OR users.email = ?
        ");

        $stmt->execute([$username, $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) { //Checks if the user exists and if the provided password matches
            // Login success: set session variables
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['role_id']   = $user['role_id'];
            $_SESSION['role']      = $user['role_name']; //role: admin/trainer/member

            // Redirect based on role
            switch (strtolower($user['role_name'])) {
                case 'admin':
                    header("Location: " . BASE_URL . "admin/dashboard.php");
                    break;
                case 'trainer':
                    header("Location: " . BASE_URL . "trainer/dashboard.php");
                    break;
                case 'member':
                    header("Location: " . BASE_URL . "member/dashboard.php");
                    break;
                default:
                    $error = "Unknown role.";
                    session_destroy();
                    break;
            }
            exit;
        } else {
            $error = "Invalid username/email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Gym Management System</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
</head>
<body>
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <h2>Login</h2>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        <form action="login.php" method="POST" novalidate>
                            <div class="form-group">
                                <label for="username">Username/Email:</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="form-group">
                                <label for="password">Password:</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <br>
                            <button type="submit" class="btn btn-primary btn-block">Login</button>
                        </form>
                        <p class="mt-3 text-center">Don't have an account? <a href="register.php">Register here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
