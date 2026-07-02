<?php
require_once dirname(__DIR__) . '/core/Model.php';

class User extends Model {
    
    /**
     * Find user by email
     */
    public function findByEmail($email) {
        $stmt = $this->query("SELECT * FROM users WHERE email = :email", ['email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Find user by ID
     */
    public function findById($id) {
        $stmt = $this->query("SELECT * FROM users WHERE id = :id", ['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Create user account
     */
    public function create($name, $email, $password, $role = 'student') {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $this->query(
            "INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)",
            [
                'name' => $name,
                'email' => $email,
                'password' => $hashed,
                'role' => $role
            ]
        );
        return $this->db->lastInsertId();
    }

    /**
     * Update user Profile
     */
    public function updateProfile($id, $name, $bio, $profilePic = null) {
        if ($profilePic) {
            $this->query(
                "UPDATE users SET name = :name, bio = :bio, profile_pic = :pic WHERE id = :id",
                ['name' => $name, 'bio' => $bio, 'pic' => $profilePic, 'id' => $id]
            );
        } else {
            $this->query(
                "UPDATE users SET name = :name, bio = :bio WHERE id = :id",
                ['name' => $name, 'bio' => $bio, 'id' => $id]
            );
        }
    }

    /**
     * Update user password
     */
    public function updatePassword($id, $newPassword) {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->query("UPDATE users SET password = :password WHERE id = :id", ['password' => $hashed, 'id' => $id]);
    }

    /**
     * Get all users for admin list
     */
    public function getAllUsers() {
        return $this->query("SELECT id, name, email, role, created_at FROM users ORDER BY id DESC")->fetchAll();
    }

    /**
     * Delete user
     */
    public function delete($id) {
        $this->query("DELETE FROM users WHERE id = :id", ['id' => $id]);
    }

    /**
     * Count users by role
     */
    public function countByRole($role) {
        $stmt = $this->query("SELECT COUNT(*) as count FROM users WHERE role = :role", ['role' => $role]);
        return $stmt->fetch()['count'] ?? 0;
    }
}
?>
