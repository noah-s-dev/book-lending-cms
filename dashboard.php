<?php
/**
 * Dashboard Page
 * Main page after user login showing overview and navigation
 */

require_once 'config/config.php';
require_once 'includes/User.php';
require_once 'includes/LendingRecord.php';

// Require login
Security::requireLogin();

$lendingModel = new LendingRecord();

// Update overdue status
$lendingModel->updateOverdueStatus();

// Get dashboard statistics
$stats = $lendingModel->getDashboardStats($_SESSION['user_id']);

// Get recent lending records
$recentRecords = $lendingModel->getByUser($_SESSION['user_id'], [], 5, 0);

$pageTitle = 'Dashboard';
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
                <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</h1>
                <p>Here's an overview of your book lending activity.</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📚</div>
                    <div class="stat-content">
                        <h3><?php echo $stats['total']; ?></h3>
                        <p>Total Books Lent</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-content">
                        <h3><?php echo $stats['pending']; ?></h3>
                        <p>Currently Pending</p>
                    </div>
                </div>
                
                <div class="stat-card <?php echo $stats['overdue'] > 0 ? 'stat-warning' : ''; ?>">
                    <div class="stat-icon">⚠️</div>
                    <div class="stat-content">
                        <h3><?php echo $stats['overdue']; ?></h3>
                        <p>Overdue Books</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-content">
                        <h3><?php echo $stats['returned']; ?></h3>
                        <p>Books Returned</p>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="action-buttons">
                    <a href="add_record.php" class="btn btn-primary">
                        <span class="btn-icon">➕</span>
                        Add New Lending Record
                    </a>
                    <a href="records.php" class="btn btn-secondary">
                        <span class="btn-icon">📋</span>
                        View All Records
                    </a>
                    <a href="records.php?filter=overdue" class="btn btn-warning">
                        <span class="btn-icon">⚠️</span>
                        View Overdue Books
                    </a>
                </div>
            </div>
            
            <!-- Recent Records -->
            <?php if (!empty($recentRecords)): ?>
            <div class="recent-records">
                <div class="section-header">
                    <h2>Recent Lending Records</h2>
                    <a href="records.php" class="btn btn-link">View All</a>
                </div>
                
                <div class="records-table-container">
                    <table class="records-table">
                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Borrower</th>
                                <th>Lend Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentRecords as $record): ?>
                            <tr>
                                <td>
                                    <div class="book-info">
                                        <strong><?php echo htmlspecialchars($record['book_title']); ?></strong>
                                        <?php if (!empty($record['book_author'])): ?>
                                            <br><small>by <?php echo htmlspecialchars($record['book_author']); ?></small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($record['borrower_name']); ?></td>
                                <td><?php echo Utils::formatDate($record['lend_date']); ?></td>
                                <td>
                                    <?php 
                                    $dueDate = Utils::formatDate($record['due_date']);
                                    $isOverdue = Utils::isOverdue($record['due_date']) && $record['status'] === 'pending';
                                    ?>
                                    <span class="<?php echo $isOverdue ? 'text-danger' : ''; ?>">
                                        <?php echo $dueDate; ?>
                                    </span>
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
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📚</div>
                <h3>No lending records yet</h3>
                <p>Start by adding your first book lending record.</p>
                <a href="add_record.php" class="btn btn-primary">Add Your First Record</a>
            </div>
            <?php endif; ?>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>

