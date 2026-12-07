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

try {
    // Delete only if role is 'member'
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id AND role_id = (SELECT id FROM roles WHERE name = 'member')");
    $stmt->execute([':id' => $id]);
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
    header('Location: index.php?error=Failed to delete member');
    exit;
}

header('Location: index.php?msg=Member deleted successfully');
exit;
