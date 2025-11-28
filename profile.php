<?php
/**
 * Profile Page
 * User account settings and profile management
 */

require_once 'config/config.php';
require_once 'includes/User.php';

// Require login
Security::requireLogin();

$error = '';
$success = '';
$userModel = new User();

// Get current user data
$currentUser = $userModel->getById($_SESSION['user_id']);

if (!$currentUser) {
    header('Location: logout.php');
    exit();
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'update_profile') {
            $userData = [
                'first_name' => Security::sanitizeInput($_POST['first_name'] ?? ''),
                'last_name' => Security::sanitizeInput($_POST['last_name'] ?? ''),
                'email' => Security::sanitizeInput($_POST['email'] ?? '')
            ];
            
            // Validation
            $errors = [];
            
            if (empty($userData['first_name'])) {
                $errors[] = 'First name is required.';
            }
            
            if (empty($userData['last_name'])) {
                $errors[] = 'Last name is required.';
            }
            
            if (empty($userData['email'])) {
                $errors[] = 'Email is required.';
            } elseif (!Security::validateEmail($userData['email'])) {
                $errors[] = 'Please enter a valid email address.';
            }
            
            if (empty($errors)) {
                $updated = $userModel->update($_SESSION['user_id'], $userData);
                
                if ($updated) {
                    $success = 'Profile updated successfully!';
                    // Update session data
                    $_SESSION['first_name'] = $userData['first_name'];
                    $_SESSION['last_name'] = $userData['last_name'];
                    // Refresh user data
                    $currentUser = $userModel->getById($_SESSION['user_id']);
                } else {
                    $error = 'Failed to update profile. Email may already be in use.';
                }
            } else {
                $error = implode('<br>', $errors);
            }
            
        } elseif ($action === 'change_password') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            // Validation
            $errors = [];
            
            if (empty($currentPassword)) {
                $errors[] = 'Current password is required.';
            }
            
            if (empty($newPassword)) {
                $errors[] = 'New password is required.';
            } elseif (strlen($newPassword) < PASSWORD_MIN_LENGTH) {
                $errors[] = 'New password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long.';
            }
            
            if ($newPassword !== $confirmPassword) {
                $errors[] = 'New passwords do not match.';
            }
            
            if (empty($errors)) {
                $changed = $userModel->changePassword($_SESSION['user_id'], $currentPassword, $newPassword);
                
                if ($changed) {
                    $success = 'Password changed successfully!';
                } else {
                    $error = 'Failed to change password. Current password may be incorrect.';
                }
            } else {
                $error = implode('<br>', $errors);
            }
        }
    }
}

$pageTitle = 'Profile Settings';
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
                <h1>Profile Settings</h1>
                <p>Manage your account information and preferences.</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <div class="profile-container">
                <div class="profile-sections">
                    <!-- Profile Information -->
                    <div class="profile-section">
                        <div class="section-header">
                            <h2>Profile Information</h2>
                            <p>Update your personal information and email address.</p>
                        </div>
                        
                        <form method="POST" class="profile-form">
                            <input type="hidden" name="csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
                            <input type="hidden" name="action" value="update_profile">
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="first_name">First Name</label>
                                    <input type="text" id="first_name" name="first_name" required 
                                           value="<?php echo htmlspecialchars($currentUser['first_name']); ?>"
                                           placeholder="Enter your first name">
                                </div>
                                
                                <div class="form-group">
                                    <label for="last_name">Last Name</label>
                                    <input type="text" id="last_name" name="last_name" required 
                                           value="<?php echo htmlspecialchars($currentUser['last_name']); ?>"
                                           placeholder="Enter your last name">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" required 
                                       value="<?php echo htmlspecialchars($currentUser['email']); ?>"
                                       placeholder="Enter your email address">
                            </div>
                            
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" id="username" value="<?php echo htmlspecialchars($currentUser['username']); ?>" 
                                       disabled class="disabled-input">
                                <small>Username cannot be changed</small>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Password Change -->
                    <div class="profile-section">
                        <div class="section-header">
                            <h2>Change Password</h2>
                            <p>Update your password to keep your account secure.</p>
                        </div>
                        
                        <form method="POST" class="profile-form">
                            <input type="hidden" name="csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
                            <input type="hidden" name="action" value="change_password">
                            
                            <div class="form-group">
                                <label for="current_password">Current Password</label>
                                <input type="password" id="current_password" name="current_password" required 
                                       placeholder="Enter your current password">
                            </div>
                            
                            <div class="form-group">
                                <label for="new_password">New Password</label>
                                <input type="password" id="new_password" name="new_password" required 
                                       placeholder="Enter your new password"
                                       minlength="<?php echo PASSWORD_MIN_LENGTH; ?>">
                                <small>Password must be at least <?php echo PASSWORD_MIN_LENGTH; ?> characters long.</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="confirm_password">Confirm New Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" required 
                                       placeholder="Confirm your new password">
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-warning">Change Password</button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Account Information -->
                    <div class="profile-section">
                        <div class="section-header">
                            <h2>Account Information</h2>
                            <p>View your account details and statistics.</p>
                        </div>
                        
                        <div class="account-info">
                            <div class="info-grid">
                                <div class="info-item">
                                    <strong>Member Since</strong>
                                    <span><?php echo Utils::formatDate($currentUser['created_at'], 'F j, Y'); ?></span>
                                </div>
                                
                                <div class="info-item">
                                    <strong>Last Updated</strong>
                                    <span><?php echo Utils::formatDate($currentUser['updated_at'], 'F j, Y g:i A'); ?></span>
                                </div>
                                
                                <div class="info-item">
                                    <strong>User ID</strong>
                                    <span>#<?php echo $currentUser['id']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
    
    <style>
        .profile-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .profile-sections {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }
        
        .profile-section {
            background: white;
            padding: 2rem;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
        }
        
        .section-header {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .section-header h2 {
            color: #1f2937;
            margin-bottom: 0.5rem;
        }
        
        .section-header p {
            color: #6b7280;
            margin: 0;
        }
        
        .profile-form {
            margin: 0;
        }
        
        .disabled-input {
            background: #f9fafb !important;
            color: #6b7280 !important;
            cursor: not-allowed !important;
        }
        
        .account-info {
            background: #f9fafb;
            padding: 1.5rem;
            border-radius: 0.5rem;
            border: 1px solid #e5e7eb;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .info-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .info-item strong {
            color: #374151;
            font-weight: 600;
        }
        
        .info-item span {
            color: #6b7280;
        }
        
        @media (max-width: 768px) {
            .profile-section {
                padding: 1rem;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</body>
</html>

