<?php
class User {
    protected $id;
    protected $name;
    protected $email;
    protected $password;
    protected $role_id;
    protected $created_at;

    public function __construct($id = null, $name = null, $email = null, $password = null, $role_id = null, $created_at = null) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->role_id = $role_id;
        $this->created_at = $created_at;
    }

    // Getters
    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getEmail() { return $this->email; }
    public function getPassword() { return $this->password; }
    public function getRoleId() { return $this->role_id; }
    public function getCreatedAt() { return $this->created_at; }

    // Setters
    public function setId($id) { $this->id = $id; }                    
    public function setName($name) { $this->name = $name; }
    public function setEmail($email) { $this->email = $email; }
    public function setPassword($password) {
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }
    public function setRoleId($role_id) { $this->role_id = $role_id; }
}
?>
