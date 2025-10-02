<?php
class User extends BaseModel {
    protected $table = 'users';

    public function create($data) {
        $data = $this->sanitize($data);
        
        $query = "INSERT INTO " . $this->table . " 
                  (first_name, last_name, email, password, workplace, roles) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        
        $hashedPassword = password_hash($data['password'], HASH_ALGORITHM, ['cost' => HASH_COST]);
        
        $params = [
            $data['first_name'],
            $data['last_name'], 
            $data['email'],
            $hashedPassword,
            $data['workplace'],
            $data['roles'] ?? 'user'
        ];

        $stmt = $this->execute($query, $params);
        return $stmt ? $this->conn->lastInsertId() : false;
    }

    public function update($id, $data) {
        $data = $this->sanitize($data);
        
        // Include photo field if it exists in data
        if (isset($data['photo'])) {
            $query = "UPDATE " . $this->table . " 
                      SET first_name = ?, last_name = ?, email = ?, workplace = ?, photo = ?, roles = ?, updated_at = NOW() 
                      WHERE id = ?";
            
            $params = [
                $data['first_name'],
                $data['last_name'],
                $data['email'],
                $data['workplace'],
                $data['photo'],
                $data['roles'],
                $id
            ];
        } else {
            $query = "UPDATE " . $this->table . " 
                      SET first_name = ?, last_name = ?, email = ?, workplace = ?, roles = ?, updated_at = NOW() 
                      WHERE id = ?";
            
            $params = [
                $data['first_name'],
                $data['last_name'],
                $data['email'],
                $data['workplace'],
                $data['roles'],
                $id
            ];
        }

        $stmt = $this->execute($query, $params);
        return $stmt && $stmt->rowCount() > 0;
    }

    public function findByEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = ?";
        $stmt = $this->execute($query, [$email]);
        return $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : null;
    }

    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    public function updatePassword($id, $newPassword) {
        $hashedPassword = password_hash($newPassword, HASH_ALGORITHM, ['cost' => HASH_COST]);
        
        $query = "UPDATE " . $this->table . " SET password = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $this->execute($query, [$hashedPassword, $id]);
        
        return $stmt && $stmt->rowCount() > 0;
    }
    
    public function updatePhoto($id, $photoPath) {
        $query = "UPDATE " . $this->table . " SET photo = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $this->execute($query, [$photoPath, $id]);
        
        return $stmt && $stmt->rowCount() > 0;
    }

    public function generateResetToken($email) {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        $query = "UPDATE " . $this->table . " SET reset_token = ?, reset_expires = ? WHERE email = ?";
        $stmt = $this->execute($query, [$token, $expires, $email]);
        
        return $stmt && $stmt->rowCount() > 0 ? $token : false;
    }

    public function resetPassword($token, $newPassword) {
        $query = "SELECT id FROM " . $this->table . " WHERE reset_token = ? AND reset_expires > NOW()";
        $stmt = $this->execute($query, [$token]);
        $user = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : null;
        
        if (!$user) {
            return false;
        }

        $hashedPassword = password_hash($newPassword, HASH_ALGORITHM, ['cost' => HASH_COST]);
        
        $query = "UPDATE " . $this->table . " 
                  SET password = ?, reset_token = NULL, reset_expires = NULL, updated_at = NOW() 
                  WHERE id = ?";
        $stmt = $this->execute($query, [$hashedPassword, $user['id']]);
        
        return $stmt && $stmt->rowCount() > 0;
    }

    public function hasRole($userId, $role) {
        $user = $this->findById($userId);
        if (!$user) {
            return false;
        }
        
        $userRoles = explode(',', $user['roles']);
        return in_array($role, $userRoles);
    }

    public function isActive($userId) {
        $user = $this->findById($userId);
        return $user && $user['is_active'] == 1;
    }

    public function getFullName($user) {
        if (is_array($user)) {
            return $user['first_name'] . ' ' . $user['last_name'];
        }
        $userData = $this->findById($user);
        return $userData ? $userData['first_name'] . ' ' . $userData['last_name'] : '';
    }

    public function getAllWithRoles() {
        $query = "SELECT id, first_name, last_name, email, workplace, photo, roles, is_active, created_at 
                  FROM " . $this->table . " ORDER BY last_name, first_name";
        $stmt = $this->execute($query);
        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    }

    public function toggleActive($id) {
        $query = "UPDATE " . $this->table . " SET is_active = 1 - is_active WHERE id = ?";
        $stmt = $this->execute($query, [$id]);
        return $stmt && $stmt->rowCount() > 0;
    }
}
?>