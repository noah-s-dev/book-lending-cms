<?php
/**
 * Delete Lending Record Page
 * Handles deletion of lending records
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

// Get existing record to verify ownership
$record = $lendingModel->getById($recordId, $_SESSION['user_id']);

if (!$record) {
    header('Location: records.php');
    exit();
}

$error = '';
$success = '';

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $deleted = $lendingModel->delete($recordId, $_SESSION['user_id']);
        
        if ($deleted) {
            // Redirect with success message
            header('Location: records.php?deleted=1');
            exit();
        } else {
            $error = 'Failed to delete the record. Please try again.';
        }
    }
}

$pageTitle = 'Delete Record';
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
                <h1>Delete Lending Record</h1>
                <p>Are you sure you want to delete this lending record?</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <div class="confirmation-container">
                <div class="record-preview">
                    <h3>Record Details</h3>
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
                            <strong>Due Date:</strong> <?php echo Utils::formatDate($record['due_date']); ?>
                        </div>
                        <div class="info-row">
                            <strong>Status:</strong> 
                            <span class="status-badge <?php echo Utils::getStatusClass($record['status']); ?>">
                                <?php echo ucfirst($record['status']); ?>
                            </span>
                        </div>
                        <?php if (!empty($record['notes'])): ?>
                        <div class="info-row">
                            <strong>Notes:</strong> <?php echo htmlspecialchars($record['notes']); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="warning-message">
                    <div class="warning-icon">⚠️</div>
                    <div class="warning-text">
                        <strong>Warning:</strong> This action cannot be undone. The lending record will be permanently deleted from your account.
                    </div>
                </div>
                
                <form method="POST" class="confirmation-form">
                    <input type="hidden" name="csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-danger">Yes, Delete Record</button>
                        <a href="records.php" class="btn btn-secondary">Cancel</a>
                        <a href="edit_record.php?id=<?php echo $record['id']; ?>" class="btn btn-link">Edit Instead</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>

