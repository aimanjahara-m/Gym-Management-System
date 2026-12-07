<?php
require_once 'User.php';

class Trainer extends User {
    

    public function __construct($id = null, $name = null, $email = null, $password = null, $role_id = 2, $created_at = null) {
        parent::__construct($id, $name, $email, $password, $role_id, $created_at);
    }

    public function countAssignedClasses(PDO $pdo): int {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM class_assignments WHERE trainer_id = :trainer_id");
    $stmt->execute([':trainer_id' => $this->id]);
    return  $stmt->fetchColumn();
    }

    public function countAssignedMembers(PDO $pdo): int {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM trainer_assignments WHERE trainer_id = :trainer_id");
    $stmt->execute([':trainer_id' => $this->id]);
    return  $stmt->fetchColumn();
    }
}
?>
