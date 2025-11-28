<?php
/**
 * LendingRecord Model Class
 * Handles lending record database operations
 */

require_once __DIR__ . '/../config/config.php';

class LendingRecord {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database;
    }
    
    /**
     * Create a new lending record
     * @param array $recordData
     * @return bool|int Returns record ID on success, false on failure
     */
    public function create($recordData) {
        try {
            // Validate required fields
            $required = ['user_id', 'book_title', 'borrower_name', 'lend_date', 'due_date'];
            foreach ($required as $field) {
                if (empty($recordData[$field])) {
                    throw new Exception("Field '$field' is required");
                }
            }
            
            // Validate email if provided
            if (!empty($recordData['borrower_email']) && !Security::validateEmail($recordData['borrower_email'])) {
                throw new Exception("Invalid borrower email format");
            }
            
            // Validate dates
            if (strtotime($recordData['lend_date']) === false) {
                throw new Exception("Invalid lend date format");
            }
            
            if (strtotime($recordData['due_date']) === false) {
                throw new Exception("Invalid due date format");
            }
            
            if (strtotime($recordData['due_date']) < strtotime($recordData['lend_date'])) {
                throw new Exception("Due date cannot be earlier than lend date");
            }
            
            // Determine initial status
            $status = 'pending';
            if (!empty($recordData['return_date'])) {
                $status = 'returned';
            } elseif (Utils::isOverdue($recordData['due_date'])) {
                $status = 'overdue';
            }
            
            $query = "INSERT INTO lending_records 
                     (user_id, book_title, book_author, book_isbn, borrower_name, borrower_email, 
                      borrower_phone, lend_date, due_date, return_date, status, notes) 
                     VALUES 
                     (:user_id, :book_title, :book_author, :book_isbn, :borrower_name, :borrower_email, 
                      :borrower_phone, :lend_date, :due_date, :return_date, :status, :notes)";
            
            $params = [
                ':user_id' => $recordData['user_id'],
                ':book_title' => Security::sanitizeInput($recordData['book_title']),
                ':book_author' => Security::sanitizeInput($recordData['book_author'] ?? ''),
                ':book_isbn' => Security::sanitizeInput($recordData['book_isbn'] ?? ''),
                ':borrower_name' => Security::sanitizeInput($recordData['borrower_name']),
                ':borrower_email' => Security::sanitizeInput($recordData['borrower_email'] ?? ''),
                ':borrower_phone' => Security::sanitizeInput($recordData['borrower_phone'] ?? ''),
                ':lend_date' => $recordData['lend_date'],
                ':due_date' => $recordData['due_date'],
                ':return_date' => $recordData['return_date'] ?? null,
                ':status' => $status,
                ':notes' => Security::sanitizeInput($recordData['notes'] ?? '')
            ];
            
            $this->db->execute($query, $params);
            return $this->db->lastInsertId();
            
        } catch (Exception $e) {
            error_log("Lending record creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get lending records for a user with optional filters
     * @param int $userId
     * @param array $filters
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getByUser($userId, $filters = [], $limit = 50, $offset = 0) {
        try {
            $whereConditions = ['user_id = :user_id'];
            $params = [':user_id' => $userId];
            
            // Apply filters
            if (!empty($filters['search'])) {
                $search = '%' . $filters['search'] . '%';
                $whereConditions[] = '(book_title LIKE :search OR borrower_name LIKE :search2 OR book_author LIKE :search3)';
                $params[':search'] = $search;
                $params[':search2'] = $search;
                $params[':search3'] = $search;
            }
            
            if (!empty($filters['status'])) {
                $whereConditions[] = 'status = :status';
                $params[':status'] = $filters['status'];
            }
            
            if (!empty($filters['overdue_only'])) {
                $whereConditions[] = 'status = "pending" AND due_date < CURDATE()';
            }
            
            $whereClause = implode(' AND ', $whereConditions);
            
            $query = "SELECT * FROM lending_records 
                     WHERE $whereClause 
                     ORDER BY created_at DESC 
                     LIMIT :limit OFFSET :offset";
            
            $params[':limit'] = $limit;
            $params[':offset'] = $offset;
            
            $stmt = $this->db->execute($query, $params);
            return $stmt->fetchAll();
            
        } catch (Exception $e) {
            error_log("Get lending records error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get a single lending record by ID
     * @param int $recordId
     * @param int $userId
     * @return array|false
     */
    public function getById($recordId, $userId) {
        try {
            $query = "SELECT * FROM lending_records WHERE id = :id AND user_id = :user_id";
            $stmt = $this->db->execute($query, [':id' => $recordId, ':user_id' => $userId]);
            return $stmt->fetch();
            
        } catch (Exception $e) {
            error_log("Get lending record error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update a lending record
     * @param int $recordId
     * @param int $userId
     * @param array $recordData
     * @return bool
     */
    public function update($recordId, $userId, $recordData) {
        try {
            $allowedFields = [
                'book_title', 'book_author', 'book_isbn', 'borrower_name', 
                'borrower_email', 'borrower_phone', 'lend_date', 'due_date', 
                'return_date', 'notes'
            ];
            
            $updateFields = [];
            $params = [':id' => $recordId, ':user_id' => $userId];
            
            foreach ($allowedFields as $field) {
                if (isset($recordData[$field])) {
                    $updateFields[] = "$field = :$field";
                    
                    if (in_array($field, ['book_title', 'book_author', 'book_isbn', 'borrower_name', 'borrower_email', 'borrower_phone', 'notes'])) {
                        $params[":$field"] = Security::sanitizeInput($recordData[$field]);
                    } else {
                        $params[":$field"] = $recordData[$field];
                    }
                }
            }
            
            if (empty($updateFields)) {
                return false;
            }
            
            // Validate email if being updated
            if (isset($recordData['borrower_email']) && !empty($recordData['borrower_email'])) {
                if (!Security::validateEmail($recordData['borrower_email'])) {
                    throw new Exception("Invalid borrower email format");
                }
            }
            
            // Update status based on return date
            if (isset($recordData['return_date'])) {
                if (!empty($recordData['return_date'])) {
                    $updateFields[] = "status = 'returned'";
                } else {
                    // Check if overdue
                    $dueDate = $recordData['due_date'] ?? null;
                    if (!$dueDate) {
                        // Get current due date
                        $current = $this->getById($recordId, $userId);
                        $dueDate = $current['due_date'];
                    }
                    
                    if (Utils::isOverdue($dueDate)) {
                        $updateFields[] = "status = 'overdue'";
                    } else {
                        $updateFields[] = "status = 'pending'";
                    }
                }
            }
            
            $query = "UPDATE lending_records SET " . implode(', ', $updateFields) . " 
                     WHERE id = :id AND user_id = :user_id";
            
            $stmt = $this->db->execute($query, $params);
            return $stmt->rowCount() > 0;
            
        } catch (Exception $e) {
            error_log("Lending record update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mark a book as returned
     * @param int $recordId
     * @param int $userId
     * @param string $returnDate
     * @return bool
     */
    public function markAsReturned($recordId, $userId, $returnDate = null) {
        try {
            if ($returnDate === null) {
                $returnDate = date('Y-m-d');
            }
            
            $query = "UPDATE lending_records 
                     SET return_date = :return_date, status = 'returned' 
                     WHERE id = :id AND user_id = :user_id";
            
            $stmt = $this->db->execute($query, [
                ':return_date' => $returnDate,
                ':id' => $recordId,
                ':user_id' => $userId
            ]);
            
            return $stmt->rowCount() > 0;
            
        } catch (Exception $e) {
            error_log("Mark as returned error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete a lending record
     * @param int $recordId
     * @param int $userId
     * @return bool
     */
    public function delete($recordId, $userId) {
        try {
            $query = "DELETE FROM lending_records WHERE id = :id AND user_id = :user_id";
            $stmt = $this->db->execute($query, [':id' => $recordId, ':user_id' => $userId]);
            return $stmt->rowCount() > 0;
            
        } catch (Exception $e) {
            error_log("Delete lending record error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get dashboard statistics for a user
     * @param int $userId
     * @return array
     */
    public function getDashboardStats($userId) {
        try {
            $stats = [];
            
            // Total books lent
            $query = "SELECT COUNT(*) as total FROM lending_records WHERE user_id = :user_id";
            $stmt = $this->db->execute($query, [':user_id' => $userId]);
            $stats['total'] = $stmt->fetch()['total'];
            
            // Currently pending
            $query = "SELECT COUNT(*) as pending FROM lending_records 
                     WHERE user_id = :user_id AND status = 'pending'";
            $stmt = $this->db->execute($query, [':user_id' => $userId]);
            $stats['pending'] = $stmt->fetch()['pending'];
            
            // Overdue books
            $query = "SELECT COUNT(*) as overdue FROM lending_records 
                     WHERE user_id = :user_id AND status = 'pending' AND due_date < CURDATE()";
            $stmt = $this->db->execute($query, [':user_id' => $userId]);
            $stats['overdue'] = $stmt->fetch()['overdue'];
            
            // Returned books
            $query = "SELECT COUNT(*) as returned FROM lending_records 
                     WHERE user_id = :user_id AND status = 'returned'";
            $stmt = $this->db->execute($query, [':user_id' => $userId]);
            $stats['returned'] = $stmt->fetch()['returned'];
            
            return $stats;
            
        } catch (Exception $e) {
            error_log("Dashboard stats error: " . $e->getMessage());
            return ['total' => 0, 'pending' => 0, 'overdue' => 0, 'returned' => 0];
        }
    }
    
    /**
     * Update overdue status for all pending records
     * @return bool
     */
    public function updateOverdueStatus() {
        try {
            $query = "UPDATE lending_records 
                     SET status = 'overdue' 
                     WHERE status = 'pending' AND due_date < CURDATE()";
            
            $this->db->execute($query);
            return true;
            
        } catch (Exception $e) {
            error_log("Update overdue status error: " . $e->getMessage());
            return false;
        }
    }
}
?>

