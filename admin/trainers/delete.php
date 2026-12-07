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
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id AND role_id = 2");
    $stmt->execute([':id' => $id]);
} catch (PDOException $e) {
    error_log("DB error: " . $e->getMessage());
}

header('Location: index.php?msg=Trainer deleted successfully');
exit;
