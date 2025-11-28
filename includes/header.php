<?php
/**
 * Header Include
 * Common header with navigation for all authenticated pages
 */

// Ensure user is logged in for pages that include this header
if (!Security::isLoggedIn()) {
    header('Location: login.php');
    exit();
}
?>
<header class="main-header">
    <div class="container">
        <div class="header-content">
            <div class="logo">
                <a href="dashboard.php">
                    <h1><?php echo APP_NAME; ?></h1>
                </a>
            </div>
            
            <nav class="main-nav">
                <ul class="nav-menu">
                    <li><a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a></li>
                    <li><a href="records.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'records.php' ? 'active' : ''; ?>">All Records</a></li>
                    <li><a href="add_record.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'add_record.php' ? 'active' : ''; ?>">Add Record</a></li>
                </ul>
            </nav>
            
            <div class="user-menu">
                <div class="user-info">
                    <span class="user-name">
                        <?php echo htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']); ?>
                    </span>
                    <div class="user-dropdown">
                        <button class="user-dropdown-toggle">
                            <span class="user-avatar">
                                <?php echo strtoupper(substr($_SESSION['first_name'], 0, 1)); ?>
                            </span>
                            <span class="dropdown-arrow">▼</span>
                        </button>
                        <div class="user-dropdown-menu" id="userDropdown">
                            <a href="profile.php">Profile Settings</a>
                            <a href="logout.php">Logout</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mobile menu toggle -->
            <button class="mobile-menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
    
    <!-- Mobile navigation -->
    <nav class="mobile-nav" id="mobileNav">
        <ul class="mobile-nav-menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="records.php">All Records</a></li>
            <li><a href="add_record.php">Add Record</a></li>
            <li><a href="profile.php">Profile Settings</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

