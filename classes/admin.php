<?php
require_once 'User.php';

class Admin extends User {

    public function __construct($id = null, $name = null, $email = null, $password = null, $role_id = null, $created_at = null) {
        parent::__construct($id, $name, $email, $password, $role_id, $created_at);
    }

    public function getTotalMembers($pdo) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role_id = 3");
    $stmt->execute();
    return $stmt->fetchColumn();
    }
    
    public function getTotalTrainers($pdo) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role_id = 2");
    $stmt->execute();
    return $stmt->fetchColumn();
    }

    public function getActiveMemberships($pdo) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM memberships WHERE status = 'active'");
    $stmt->execute();
    return $stmt->fetchColumn();
    }

    public function getTotalClasses($pdo) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM classes");
    $stmt->execute();
    return $stmt->fetchColumn();
    }    
}
?>