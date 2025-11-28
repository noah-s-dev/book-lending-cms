<?php
/**
 * Records Page
 * Display all lending records with search and filter functionality
 */

require_once 'config/config.php';
require_once 'includes/LendingRecord.php';

// Require login
Security::requireLogin();

$lendingModel = new LendingRecord();

// Update overdue status
$lendingModel->updateOverdueStatus();

// Handle success messages
$success = '';
if (isset($_GET['deleted'])) {
    $success = 'Lending record deleted successfully.';
} elseif (isset($_GET['returned'])) {
    $success = 'Book marked as returned successfully.';
}

// Get filters from URL parameters
$filters = [];
$search = Security::sanitizeInput($_GET['search'] ?? '');
$status = Security::sanitizeInput($_GET['status'] ?? '');
$overdueOnly = isset($_GET['filter']) && $_GET['filter'] === 'overdue';

if (!empty($search)) {
    $filters['search'] = $search;
}

if (!empty($status)) {
    $filters['status'] = $status;
}

if ($overdueOnly) {
    $filters['overdue_only'] = true;
}

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

// Get records
$records = $lendingModel->getByUser($_SESSION['user_id'], $filters, $limit, $offset);

// Get total count for pagination (simplified - in production you'd want a separate count query)
$hasMore = count($records) === $limit;

$pageTitle = 'All Records';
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
                <h1>Lending Records</h1>
                <div class="page-actions">
                    <a href="add_record.php" class="btn btn-primary">Add New Record</a>
                </div>
            </div>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <!-- Search and Filter -->
            <div class="search-filter-section">
                <form method="GET" class="search-form">
                    <div class="search-row">
                        <div class="search-group">
                            <input type="text" name="search" placeholder="Search by book title, author, or borrower..." 
                                   value="<?php echo htmlspecialchars($search); ?>" class="search-input">
                        </div>
                        
                        <div class="filter-group">
                            <select name="status" class="filter-select">
                                <option value="">All Status</option>
                                <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="returned" <?php echo $status === 'returned' ? 'selected' : ''; ?>>Returned</option>
                                <option value="overdue" <?php echo $status === 'overdue' ? 'selected' : ''; ?>>Overdue</option>
                            </select>
                        </div>
                        
                        <div class="search-actions">
                            <button type="submit" class="btn btn-secondary">Search</button>
                            <a href="records.php" class="btn btn-link">Clear</a>
                        </div>
                    </div>
                </form>
                
                <!-- Quick Filters -->
                <div class="quick-filters">
                    <a href="records.php" class="filter-link <?php echo empty($filters) ? 'active' : ''; ?>">All</a>
                    <a href="records.php?status=pending" class="filter-link <?php echo $status === 'pending' ? 'active' : ''; ?>">Pending</a>
                    <a href="records.php?filter=overdue" class="filter-link <?php echo $overdueOnly ? 'active' : ''; ?>">Overdue</a>
                    <a href="records.php?status=returned" class="filter-link <?php echo $status === 'returned' ? 'active' : ''; ?>">Returned</a>
                </div>
            </div>
            
            <!-- Records Table -->
            <?php if (!empty($records)): ?>
            <div class="records-section">
                <div class="records-table-container">
                    <table class="records-table">
                        <thead>
                            <tr>
                                <th>Book Information</th>
                                <th>Borrower</th>
                                <th>Contact</th>
                                <th>Lend Date</th>
                                <th>Due Date</th>
                                <th>Return Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($records as $record): ?>
                            <tr class="<?php echo $record['status'] === 'overdue' ? 'row-overdue' : ''; ?>">
                                <td>
                                    <div class="book-info">
                                        <strong><?php echo htmlspecialchars($record['book_title']); ?></strong>
                                        <?php if (!empty($record['book_author'])): ?>
                                            <br><small>by <?php echo htmlspecialchars($record['book_author']); ?></small>
                                        <?php endif; ?>
                                        <?php if (!empty($record['book_isbn'])): ?>
                                            <br><small>ISBN: <?php echo htmlspecialchars($record['book_isbn']); ?></small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($record['borrower_name']); ?></td>
                                <td>
                                    <div class="contact-info">
                                        <?php if (!empty($record['borrower_email'])): ?>
                                            <div><a href="mailto:<?php echo htmlspecialchars($record['borrower_email']); ?>"><?php echo htmlspecialchars($record['borrower_email']); ?></a></div>
                                        <?php endif; ?>
                                        <?php if (!empty($record['borrower_phone'])): ?>
                                            <div><a href="tel:<?php echo htmlspecialchars($record['borrower_phone']); ?>"><?php echo htmlspecialchars($record['borrower_phone']); ?></a></div>
                                        <?php endif; ?>
                                        <?php if (empty($record['borrower_email']) && empty($record['borrower_phone'])): ?>
                                            <small class="text-muted">No contact info</small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><?php echo Utils::formatDate($record['lend_date']); ?></td>
                                <td>
                                    <?php 
                                    $dueDate = Utils::formatDate($record['due_date']);
                                    $isOverdue = Utils::isOverdue($record['due_date']) && $record['status'] === 'pending';
                                    ?>
                                    <span class="<?php echo $isOverdue ? 'text-danger' : ''; ?>">
                                        <?php echo $dueDate; ?>
                                        <?php if ($isOverdue): ?>
                                            <br><small>(<?php echo Utils::daysBetween($record['due_date'], date('Y-m-d')); ?> days overdue)</small>
                                        <?php endif; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($record['return_date'])): ?>
                                        <?php echo Utils::formatDate($record['return_date']); ?>
                                    <?php else: ?>
                                        <span class="text-muted">Not returned</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status-badge <?php echo Utils::getStatusClass($record['status']); ?>">
                                        <?php echo ucfirst($record['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons-small">
                                        <a href="edit_record.php?id=<?php echo $record['id']; ?>" 
                                           class="btn btn-sm btn-secondary" title="Edit">✏️</a>
                                        <?php if ($record['status'] === 'pending'): ?>
                                            <a href="return_book.php?id=<?php echo $record['id']; ?>" 
                                               class="btn btn-sm btn-success" title="Mark as Returned">✅</a>
                                        <?php endif; ?>
                                        <a href="delete_record.php?id=<?php echo $record['id']; ?>" 
                                           class="btn btn-sm btn-danger" title="Delete"
                                           onclick="return confirm('Are you sure you want to delete this record?')">🗑️</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($page > 1 || $hasMore): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>" 
                           class="btn btn-secondary">← Previous</a>
                    <?php endif; ?>
                    
                    <span class="page-info">Page <?php echo $page; ?></span>
                    
                    <?php if ($hasMore): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>" 
                           class="btn btn-secondary">Next →</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📚</div>
                <?php if (!empty($filters)): ?>
                    <h3>No records found</h3>
                    <p>No lending records match your search criteria.</p>
                    <a href="records.php" class="btn btn-secondary">Clear Filters</a>
                <?php else: ?>
                    <h3>No lending records yet</h3>
                    <p>Start by adding your first book lending record.</p>
                    <a href="add_record.php" class="btn btn-primary">Add Your First Record</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>

