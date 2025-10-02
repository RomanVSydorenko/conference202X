<?php
class Conference extends BaseModel {
    protected $table = 'conferences';

    public function create($data) {
        $data = $this->sanitize($data);
        
        $query = "INSERT INTO " . $this->table . " 
                  (title, organizer_email, status, visibility, description, logo, start_date, end_date, submission_deadline, location, max_participants, created_by) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['title'],
            $data['organizer_email'],
            $data['status'] ?? 'draft',
            $data['visibility'] ?? 'hidden',
            $data['description'] ?? '',
            $data['logo'] ?? null,
            !empty($data['start_date']) ? $data['start_date'] : null,
            !empty($data['end_date']) ? $data['end_date'] : null,
            !empty($data['submission_deadline']) ? $data['submission_deadline'] : null,
            $data['location'] ?? '',
            $data['max_participants'] ?? null,
            $data['created_by']
        ];

        $stmt = $this->execute($query, $params);
        return $stmt ? $this->conn->lastInsertId() : false;
    }

    public function update($id, $data) {
        $data = $this->sanitize($data);
        
        // Include logo field if it exists in data
        if (isset($data['logo'])) {
            $query = "UPDATE " . $this->table . " 
                      SET title = ?, organizer_email = ?, status = ?, visibility = ?, 
                          description = ?, logo = ?, start_date = ?, end_date = ?, submission_deadline = ?, location = ?, 
                          max_participants = ?, updated_at = NOW() 
                      WHERE id = ?";
            
            $params = [
                $data['title'],
                $data['organizer_email'],
                $data['status'],
                $data['visibility'],
                $data['description'],
                $data['logo'],
                !empty($data['start_date']) ? $data['start_date'] : null,
                !empty($data['end_date']) ? $data['end_date'] : null,
                !empty($data['submission_deadline']) ? $data['submission_deadline'] : null,
                $data['location'] ?? '',
                $data['max_participants'] ?? null,
                $id
            ];
        } else {
            $query = "UPDATE " . $this->table . " 
                      SET title = ?, organizer_email = ?, status = ?, visibility = ?, 
                          description = ?, start_date = ?, end_date = ?, submission_deadline = ?, location = ?, 
                          max_participants = ?, updated_at = NOW() 
                      WHERE id = ?";
            
            $params = [
                $data['title'],
                $data['organizer_email'],
                $data['status'],
                $data['visibility'],
                $data['description'],
                !empty($data['start_date']) ? $data['start_date'] : null,
                !empty($data['end_date']) ? $data['end_date'] : null,
                !empty($data['submission_deadline']) ? $data['submission_deadline'] : null,
                $data['location'] ?? '',
                $data['max_participants'] ?? null,
                $id
            ];
        }

        $stmt = $this->execute($query, $params);
        return $stmt && $stmt->rowCount() > 0;
    }
    
    public function updateBasicInfo($id, $data) {
        $data = $this->sanitize($data);
        
        $query = "UPDATE " . $this->table . " 
                  SET title = ?, organizer_email = ?, updated_at = NOW() 
                  WHERE id = ?";
        
        $params = [
            $data['title'],
            $data['organizer_email'],
            $id
        ];

        $stmt = $this->execute($query, $params);
        return $stmt && $stmt->rowCount() > 0;
    }

    public function getAllWithOrganizer() {
        $query = "SELECT c.*, u.first_name as organizer_first_name, u.last_name as organizer_last_name 
                  FROM " . $this->table . " c 
                  LEFT JOIN users u ON c.organizer_email = u.email 
                  ORDER BY c.created_at DESC";
        $stmt = $this->execute($query);
        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    }

    public function findByOrganizer($organizerEmail) {
        $query = "SELECT * FROM " . $this->table . " WHERE organizer_email = ? ORDER BY created_at DESC";
        $stmt = $this->execute($query, [$organizerEmail]);
        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    }

    public function findByStatus($status) {
        $query = "SELECT * FROM " . $this->table . " WHERE status = ? ORDER BY created_at DESC";
        $stmt = $this->execute($query, [$status]);
        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    }

    public function findPublic() {
        $query = "SELECT * FROM " . $this->table . " WHERE visibility = 'public' AND status = 'active' ORDER BY start_date ASC";
        $stmt = $this->execute($query);
        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    }

    public function updateStatus($id, $status) {
        $allowedStatuses = ['draft', 'active', 'completed', 'cancelled'];
        if (!in_array($status, $allowedStatuses)) {
            return false;
        }

        $query = "UPDATE " . $this->table . " SET status = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $this->execute($query, [$status, $id]);
        return $stmt && $stmt->rowCount() > 0;
    }

    public function updateVisibility($id, $visibility) {
        $allowedVisibility = ['public', 'hidden'];
        if (!in_array($visibility, $allowedVisibility)) {
            return false;
        }

        $query = "UPDATE " . $this->table . " SET visibility = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $this->execute($query, [$visibility, $id]);
        return $stmt && $stmt->rowCount() > 0;
    }

    public function getStatistics() {
        $query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft,
                    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                    SUM(CASE WHEN visibility = 'public' THEN 1 ELSE 0 END) as public_count,
                    SUM(CASE WHEN visibility = 'hidden' THEN 1 ELSE 0 END) as hidden_count
                  FROM " . $this->table;
        
        $stmt = $this->execute($query);
        return $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : [];
    }

    public function search($searchTerm) {
        $query = "SELECT c.*, u.first_name as organizer_first_name, u.last_name as organizer_last_name 
                  FROM " . $this->table . " c 
                  LEFT JOIN users u ON c.organizer_email = u.email 
                  WHERE c.title LIKE ? OR c.description LIKE ? OR c.location LIKE ?
                  ORDER BY c.created_at DESC";
        
        $searchParam = '%' . $searchTerm . '%';
        $stmt = $this->execute($query, [$searchParam, $searchParam, $searchParam]);
        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    }

    public function updateLogo($id, $logoPath) {
        $query = "UPDATE " . $this->table . " SET logo = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $this->execute($query, [$logoPath, $id]);
        return $stmt && $stmt->rowCount() > 0;
    }

    public function updateSubmissionDeadline($id, $deadline) {
        $query = "UPDATE " . $this->table . " SET submission_deadline = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $this->execute($query, [$deadline, $id]);
        return $stmt && $stmt->rowCount() > 0;
    }
}
?>