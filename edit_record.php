<?php
/**
 * Edit Lending Record Page
 * Form to edit an existing book lending record
 */

require_once 'config/config.php';
require_once 'includes/LendingRecord.php';

// Require login
Security::requireLogin();

$error = '';
$success = '';
$recordId = intval($_GET['id'] ?? 0);

if ($recordId <= 0) {
    header('Location: records.php');
    exit();
}

$lendingModel = new LendingRecord();

// Get existing record
$record = $lendingModel->getById($recordId, $_SESSION['user_id']);

if (!$record) {
    header('Location: records.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $recordData = [
            'book_title' => Security::sanitizeInput($_POST['book_title'] ?? ''),
            'book_author' => Security::sanitizeInput($_POST['book_author'] ?? ''),
            'book_isbn' => Security::sanitizeInput($_POST['book_isbn'] ?? ''),
            'borrower_name' => Security::sanitizeInput($_POST['borrower_name'] ?? ''),
            'borrower_email' => Security::sanitizeInput($_POST['borrower_email'] ?? ''),
            'borrower_phone' => Security::sanitizeInput($_POST['borrower_phone'] ?? ''),
            'lend_date' => $_POST['lend_date'] ?? '',
            'due_date' => $_POST['due_date'] ?? '',
            'notes' => Security::sanitizeInput($_POST['notes'] ?? '')
        ];
        
        // Only include return_date if the record is being marked as returned
        if (isset($_POST['return_date']) && !empty($_POST['return_date'])) {
            $recordData['return_date'] = $_POST['return_date'];
        } elseif (isset($_POST['mark_as_pending'])) {
            $recordData['return_date'] = null;
        }
        
        // Validation
        $errors = [];
        
        if (empty($recordData['book_title'])) {
            $errors[] = 'Book title is required.';
        }
        
        if (empty($recordData['borrower_name'])) {
            $errors[] = 'Borrower name is required.';
        }
        
        if (empty($recordData['lend_date'])) {
            $errors[] = 'Lend date is required.';
        }
        
        if (empty($recordData['due_date'])) {
            $errors[] = 'Due date is required.';
        }
        
        if (!empty($recordData['borrower_email']) && !Security::validateEmail($recordData['borrower_email'])) {
            $errors[] = 'Please enter a valid email address.';
        }
        
        if (!empty($recordData['lend_date']) && !empty($recordData['due_date'])) {
            if (strtotime($recordData['due_date']) < strtotime($recordData['lend_date'])) {
                $errors[] = 'Due date cannot be earlier than lend date.';
            }
        }
        
        if (empty($errors)) {
            $updated = $lendingModel->update($recordId, $_SESSION['user_id'], $recordData);
            
            if ($updated) {
                $success = 'Lending record updated successfully!';
                // Refresh record data
                $record = $lendingModel->getById($recordId, $_SESSION['user_id']);
            } else {
                $error = 'Failed to update lending record. Please try again.';
            }
        } else {
            $error = implode('<br>', $errors);
        }
    }
}

$pageTitle = 'Edit Lending Record';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - ' . APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1>Edit Lending Record</h1>
                <p>Update the details of this lending record.</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                    <a href="records.php" class="btn btn-link">Back to Records</a>
                </div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" class="record-form">
                    <input type="hidden" name="csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
                    
                    <!-- Book Information -->
                    <fieldset class="form-section">
                        <legend>Book Information</legend>
                        
                        <div class="form-group">
                            <label for="book_title">Book Title *</label>
                            <input type="text" id="book_title" name="book_title" required 
                                   value="<?php echo htmlspecialchars($record['book_title']); ?>"
                                   placeholder="Enter the book title">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="book_author">Author</label>
                                <input type="text" id="book_author" name="book_author" 
                                       value="<?php echo htmlspecialchars($record['book_author']); ?>"
                                       placeholder="Enter the author's name">
                            </div>
                            
                            <div class="form-group">
                                <label for="book_isbn">ISBN</label>
                                <input type="text" id="book_isbn" name="book_isbn" 
                                       value="<?php echo htmlspecialchars($record['book_isbn']); ?>"
                                       placeholder="Enter the ISBN (optional)">
                            </div>
                        </div>
                    </fieldset>
                    
                    <!-- Borrower Information -->
                    <fieldset class="form-section">
                        <legend>Borrower Information</legend>
                        
                        <div class="form-group">
                            <label for="borrower_name">Borrower Name *</label>
                            <input type="text" id="borrower_name" name="borrower_name" required 
                                   value="<?php echo htmlspecialchars($record['borrower_name']); ?>"
                                   placeholder="Enter the borrower's name">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="borrower_email">Email</label>
                                <input type="email" id="borrower_email" name="borrower_email" 
                                       value="<?php echo htmlspecialchars($record['borrower_email']); ?>"
                                       placeholder="Enter email address (optional)">
                            </div>
                            
                            <div class="form-group">
                                <label for="borrower_phone">Phone</label>
                                <input type="tel" id="borrower_phone" name="borrower_phone" 
                                       value="<?php echo htmlspecialchars($record['borrower_phone']); ?>"
                                       placeholder="Enter phone number (optional)">
                            </div>
                        </div>
                    </fieldset>
                    
                    <!-- Lending Details -->
                    <fieldset class="form-section">
                        <legend>Lending Details</legend>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="lend_date">Lend Date *</label>
                                <input type="date" id="lend_date" name="lend_date" required 
                                       value="<?php echo $record['lend_date']; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="due_date">Due Date *</label>
                                <input type="date" id="due_date" name="due_date" required 
                                       value="<?php echo $record['due_date']; ?>">
                            </div>
                        </div>
                        
                        <!-- Return Status -->
                        <div class="form-group">
                            <label>Return Status</label>
                            <div class="status-controls">
                                <div class="current-status">
                                    Current Status: 
                                    <span class="status-badge <?php echo Utils::getStatusClass($record['status']); ?>">
                                        <?php echo ucfirst($record['status']); ?>
                                    </span>
                                </div>
                                
                                <?php if ($record['status'] === 'pending'): ?>
                                    <div class="return-date-group">
                                        <label for="return_date">Mark as Returned (optional)</label>
                                        <input type="date" id="return_date" name="return_date" 
                                               value="<?php echo date('Y-m-d'); ?>">
                                        <small>Leave empty to keep as pending</small>
                                    </div>
                                <?php elseif ($record['status'] === 'returned'): ?>
                                    <div class="return-date-group">
                                        <label for="return_date">Return Date</label>
                                        <input type="date" id="return_date" name="return_date" 
                                               value="<?php echo $record['return_date']; ?>">
                                        <div class="checkbox-group">
                                            <input type="checkbox" id="mark_as_pending" name="mark_as_pending" value="1">
                                            <label for="mark_as_pending">Mark as pending (not returned)</label>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea id="notes" name="notes" rows="3" 
                                      placeholder="Add any additional notes about this lending (optional)"><?php echo htmlspecialchars($record['notes']); ?></textarea>
                        </div>
                    </fieldset>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Record</button>
                        <a href="records.php" class="btn btn-secondary">Cancel</a>
                        <a href="delete_record.php?id=<?php echo $record['id']; ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Are you sure you want to delete this record?')">Delete Record</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
    <script>
        // Handle return status checkbox
        document.getElementById('mark_as_pending')?.addEventListener('change', function() {
            const returnDateInput = document.getElementById('return_date');
            if (this.checked) {
                returnDateInput.disabled = true;
                returnDateInput.value = '';
            } else {
                returnDateInput.disabled = false;
                returnDateInput.value = '<?php echo $record['return_date']; ?>';
            }
        });
    </script>
</body>
</html>

