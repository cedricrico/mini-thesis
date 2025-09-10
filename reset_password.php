<?php
session_start();
require_once 'classes/User.php';

$message = '';
$message_type = '';
$token_valid = false;
$token = '';

// Check if token is provided in URL
if (isset($_GET['token']) && !empty($_GET['token'])) {
    $token = $_GET['token'];
    
    // Verify token
    $user = new User();
    if ($user->verifyResetToken($token)) {
        $token_valid = true;
    } else {
        $message = 'Invalid or expired token. Please request a new password reset.';
        $message_type = 'error';
    }
} else {
    $message = 'No reset token provided. Please request a password reset from the forgot password page.';
    $message_type = 'error';
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $token_valid) {
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    
    // Validate passwords
    if (empty($password) || empty($confirm_password)) {
        $message = 'Please enter both password fields';
        $message_type = 'error';
    } elseif ($password !== $confirm_password) {
        $message = 'Passwords do not match';
        $message_type = 'error';
    } elseif (strlen($password) < 8) {
        $message = 'Password must be at least 8 characters long';
        $message_type = 'error';
    } else {
        // Reset password
        $user = new User();
        if ($user->resetPassword($token, $password)) {
            $message = 'Your password has been reset successfully. You can now <a href="login.php">login</a> with your new password.';
            $message_type = 'success';
            $token_valid = false; // Prevent further password changes with this token
        } else {
            $message = 'An error occurred while resetting your password. Please try again.';
            $message_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="reset_password.css">
    <title>Altiora - Reset Password</title>

    <link rel="stylesheet" href="style.css">
    <style>
        .success-message {
            color: green;
            background-color: #e8f5e9;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .error-message {
            color: red;
            background-color: #ffebee;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .info-message {
            color: #0288d1;
            background-color: #e1f5fe;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body style="background-image: url('images/backgrounds/reset-password-bg.svg'); background-size: cover; background-position: center;">
  <div class="wrapper">
    <div class="container main">
        <div class="row">
            <div class="col-md-6 col-sm-12 side-image">
                       
                <!-------------      image     ------------->                
                
                <div class="text">
                    <p>We don't just fly. <i>We lift stories into the sky</i></p>
                </div>
                
            </div>

            <div class="col-md-6 col-sm-12 right">
                
                <div class="input-box">
                   
                    <img src="images/altiora-logo-blue.png" alt="" class="form-logo">
                    
            
                   
                   <header>Reset Password</header>
                   <p class="sub-text">Enter your new password</p>
                   
                   <?php if (!empty($message)): ?>
                    <div class="<?php echo $message_type; ?>-message">
                        <?php echo $message; ?>
                    </div>
                   <?php endif; ?>
                   
                   <?php if ($token_valid): ?>
                   <form action="reset_password.php?token=<?php echo htmlspecialchars($token); ?>" method="POST">
                   <div class="input-field">
                        <input type="password" class="input" id="password" name="password" required>
                        <label for="password">New Password</label>
                    </div> 
                   <div class="input-field">
                        <input type="password" class="input" id="confirm_password" name="confirm_password" required>
                        <label for="confirm_password">Confirm Password</label>
                    </div> 
                   <div class="input-field">
                        <input type="submit" class="submit" value="Reset Password">
                   </div> 
                   </form>
                   <?php else: ?>
                   <div class="signin">
                    <span><a href="forgot_password.php">Request a new password reset</a></span>
                   </div>
                   <?php endif; ?>
                   <div class="signin">
                    <span><a href="login.php">Back to Login</a></span>
                   </div>
                </div>  
            </div>
        </div>
    </div>
</div>
</body>
</html>