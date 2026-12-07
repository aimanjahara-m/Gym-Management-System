<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

check_login();
check_role('admin');

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM trainer_assignments WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header("Location: index.php?msg=Trainer assignment deleted successfully");
    exit;
} else {
    header("Location: index.php?msg=Invalid assignment ID");
    exit;
}
