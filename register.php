<?php
/**
 * Registration Page
 * Handles new user registration
 */

require_once 'config/config.php';
require_once 'includes/User.php';

$error = '';
$success = '';

// Check if user is already logged in
if (Security::isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $userData = [
            'username' => Security::sanitizeInput($_POST['username'] ?? ''),
            'email' => Security::sanitizeInput($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'confirm_password' => $_POST['confirm_password'] ?? '',
            'first_name' => Security::sanitizeInput($_POST['first_name'] ?? ''),
            'last_name' => Security::sanitizeInput($_POST['last_name'] ?? '')
        ];
        
        // Validation
        $errors = [];
        
        if (empty($userData['username'])) {
            $errors[] = 'Username is required.';
        } elseif (strlen($userData['username']) < 3) {
            $errors[] = 'Username must be at least 3 characters long.';
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $userData['username'])) {
            $errors[] = 'Username can only contain letters, numbers, and underscores.';
        }
        
        if (empty($userData['email'])) {
            $errors[] = 'Email is required.';
        } elseif (!Security::validateEmail($userData['email'])) {
            $errors[] = 'Please enter a valid email address.';
        }
        
        if (empty($userData['password'])) {
            $errors[] = 'Password is required.';
        } elseif (strlen($userData['password']) < PASSWORD_MIN_LENGTH) {
            $errors[] = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long.';
        }
        
        if ($userData['password'] !== $userData['confirm_password']) {
            $errors[] = 'Passwords do not match.';
        }
        
        if (empty($userData['first_name'])) {
            $errors[] = 'First name is required.';
        }
        
        if (empty($userData['last_name'])) {
            $errors[] = 'Last name is required.';
        }
        
        if (empty($errors)) {
            $userModel = new User();
            $userId = $userModel->create($userData);
            
            if ($userId) {
                $success = 'Registration successful! You can now log in with your credentials.';
                // Clear form data
                $userData = [];
            } else {
                $error = 'Registration failed. Username or email may already exist.';
            }
        } else {
            $error = implode('<br>', $errors);
        }
    }
}

$pageTitle = 'Register';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - ' . APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1><?php echo APP_NAME; ?></h1>
                <h2>Create Account</h2>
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
            
            <form method="POST" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" required 
                               value="<?php echo htmlspecialchars($userData['first_name'] ?? ''); ?>"
                               placeholder="Enter your first name">
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" required 
                               value="<?php echo htmlspecialchars($userData['last_name'] ?? ''); ?>"
                               placeholder="Enter your last name">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required 
                           value="<?php echo htmlspecialchars($userData['username'] ?? ''); ?>"
                           placeholder="Choose a username"
                           pattern="[a-zA-Z0-9_]+"
                           title="Username can only contain letters, numbers, and underscores">
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo htmlspecialchars($userData['email'] ?? ''); ?>"
                           placeholder="Enter your email address">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Choose a password"
                           minlength="<?php echo PASSWORD_MIN_LENGTH; ?>">
                    <small>Password must be at least <?php echo PASSWORD_MIN_LENGTH; ?> characters long.</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required 
                           placeholder="Confirm your password">
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">Create Account</button>
            </form>
            
            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
</body>
</html>

