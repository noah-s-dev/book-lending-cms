<?php
/**
 * Footer Include
 * Common footer for all pages
 */
?>
<footer class="main-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3><?php echo APP_NAME; ?></h3>
                <p>Keep track of your book lending with ease.</p>
            </div>
            
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="records.php">All Records</a></li>
                    <li><a href="add_record.php">Add Record</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Account</h4>
                <ul>
                    <li><a href="profile.php">Profile Settings</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. Version <?php echo APP_VERSION; ?></p>
            
            <div class="text-center my-2">
                <div>
                    <span class="text- ">Developed by </span>
                    <a href="https://rivertheme.com" class="fw-bold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
                </div>
            </div>
        </div>
    </div>
</footer>

