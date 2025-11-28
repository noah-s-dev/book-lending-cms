<?php
/**
 * Add Lending Record Page
 * Form to add a new book lending record
 */

require_once 'config/config.php';
require_once 'includes/LendingRecord.php';

// Require login
Security::requireLogin();

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $recordData = [
            'user_id' => $_SESSION['user_id'],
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
            $lendingModel = new LendingRecord();
            $recordId = $lendingModel->create($recordData);
            
            if ($recordId) {
                $success = 'Lending record added successfully!';
                // Clear form data
                $recordData = [];
            } else {
                $error = 'Failed to add lending record. Please try again.';
            }
        } else {
            $error = implode('<br>', $errors);
        }
    }
}

// Set default dates
$defaultLendDate = date('Y-m-d');
$defaultDueDate = date('Y-m-d', strtotime('+30 days'));

$pageTitle = 'Add Lending Record';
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
                <h1>Add New Lending Record</h1>
                <p>Record details of a book you're lending to someone.</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                    <a href="records.php" class="btn btn-link">View All Records</a>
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
                                   value="<?php echo htmlspecialchars($recordData['book_title'] ?? ''); ?>"
                                   placeholder="Enter the book title">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="book_author">Author</label>
                                <input type="text" id="book_author" name="book_author" 
                                       value="<?php echo htmlspecialchars($recordData['book_author'] ?? ''); ?>"
                                       placeholder="Enter the author's name">
                            </div>
                            
                            <div class="form-group">
                                <label for="book_isbn">ISBN</label>
                                <input type="text" id="book_isbn" name="book_isbn" 
                                       value="<?php echo htmlspecialchars($recordData['book_isbn'] ?? ''); ?>"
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
                                   value="<?php echo htmlspecialchars($recordData['borrower_name'] ?? ''); ?>"
                                   placeholder="Enter the borrower's name">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="borrower_email">Email</label>
                                <input type="email" id="borrower_email" name="borrower_email" 
                                       value="<?php echo htmlspecialchars($recordData['borrower_email'] ?? ''); ?>"
                                       placeholder="Enter email address (optional)">
                            </div>
                            
                            <div class="form-group">
                                <label for="borrower_phone">Phone</label>
                                <input type="tel" id="borrower_phone" name="borrower_phone" 
                                       value="<?php echo htmlspecialchars($recordData['borrower_phone'] ?? ''); ?>"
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
                                       value="<?php echo $recordData['lend_date'] ?? $defaultLendDate; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="due_date">Due Date *</label>
                                <input type="date" id="due_date" name="due_date" required 
                                       value="<?php echo $recordData['due_date'] ?? $defaultDueDate; ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea id="notes" name="notes" rows="3" 
                                      placeholder="Add any additional notes about this lending (optional)"><?php echo htmlspecialchars($recordData['notes'] ?? ''); ?></textarea>
                        </div>
                    </fieldset>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Add Lending Record</button>
                        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>

