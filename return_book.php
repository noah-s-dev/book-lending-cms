<?php
/**
 * Return Book Page
 * Quick form to mark a book as returned
 */

require_once 'config/config.php';
require_once 'includes/LendingRecord.php';

// Require login
Security::requireLogin();

$recordId = intval($_GET['id'] ?? 0);

if ($recordId <= 0) {
    header('Location: records.php');
    exit();
}

$lendingModel = new LendingRecord();

// Get existing record
$record = $lendingModel->getById($recordId, $_SESSION['user_id']);

if (!$record || $record['status'] === 'returned') {
    header('Location: records.php');
    exit();
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $returnDate = $_POST['return_date'] ?? date('Y-m-d');
        
        // Validate return date
        if (empty($returnDate)) {
            $error = 'Return date is required.';
        } elseif (strtotime($returnDate) > strtotime(date('Y-m-d'))) {
            $error = 'Return date cannot be in the future.';
        } else {
            $marked = $lendingModel->markAsReturned($recordId, $_SESSION['user_id'], $returnDate);
            
            if ($marked) {
                // Redirect with success message
                header('Location: records.php?returned=1');
                exit();
            } else {
                $error = 'Failed to mark book as returned. Please try again.';
            }
        }
    }
}

$pageTitle = 'Return Book';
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
                <h1>Mark Book as Returned</h1>
                <p>Record the return of this book.</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <div class="form-container">
                <div class="record-preview">
                    <h3>Book Details</h3>
                    <div class="record-info">
                        <div class="info-row">
                            <strong>Book:</strong> <?php echo htmlspecialchars($record['book_title']); ?>
                            <?php if (!empty($record['book_author'])): ?>
                                by <?php echo htmlspecialchars($record['book_author']); ?>
                            <?php endif; ?>
                        </div>
                        <div class="info-row">
                            <strong>Borrower:</strong> <?php echo htmlspecialchars($record['borrower_name']); ?>
                        </div>
                        <div class="info-row">
                            <strong>Lend Date:</strong> <?php echo Utils::formatDate($record['lend_date']); ?>
                        </div>
                        <div class="info-row">
                            <strong>Due Date:</strong> 
                            <?php 
                            $dueDate = Utils::formatDate($record['due_date']);
                            $isOverdue = Utils::isOverdue($record['due_date']);
                            ?>
                            <span class="<?php echo $isOverdue ? 'text-danger' : ''; ?>">
                                <?php echo $dueDate; ?>
                                <?php if ($isOverdue): ?>
                                    (<?php echo Utils::daysBetween($record['due_date'], date('Y-m-d')); ?> days overdue)
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="info-row">
                            <strong>Current Status:</strong> 
                            <span class="status-badge <?php echo Utils::getStatusClass($record['status']); ?>">
                                <?php echo ucfirst($record['status']); ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <form method="POST" class="return-form">
                    <input type="hidden" name="csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
                    
                    <div class="form-group">
                        <label for="return_date">Return Date *</label>
                        <input type="date" id="return_date" name="return_date" required 
                               value="<?php echo date('Y-m-d'); ?>"
                               max="<?php echo date('Y-m-d'); ?>">
                        <small>The date when the book was actually returned</small>
                    </div>
                    
                    <?php if (Utils::isOverdue($record['due_date'])): ?>
                    <div class="alert alert-warning">
                        <strong>Note:</strong> This book is overdue. The borrower returned it 
                        <?php echo Utils::daysBetween($record['due_date'], date('Y-m-d')); ?> days late.
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">Mark as Returned</button>
                        <a href="records.php" class="btn btn-secondary">Cancel</a>
                        <a href="edit_record.php?id=<?php echo $record['id']; ?>" class="btn btn-link">Edit Record Instead</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>

