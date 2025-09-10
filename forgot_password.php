<?php
session_start();
require_once 'classes/User.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get user email
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    
    // Validate input
    if (empty($email)) {
        $message = 'Please enter your email address';
        $message_type = 'error';
    } else {
        // Check if email exists
        $user = new User();
        
        if ($user->emailExists($email)) {
            // Generate reset token
            $token = $user->generateResetToken($email);
            
            if ($token) {
                // In a real application, you would send an email with the reset link
                // For this demo, we'll just display the link
                $reset_link = "http://localhost:8000/reset_password.php?token=$token";
                $message = "A password reset link has been generated. <a href='$reset_link'>Click here to reset your password</a>";
                $message_type = 'success';
                
                // In a production environment, you would send an email like this:
                // $to = $email;
                // $subject = "Password Reset for Altiora";
                // $email_message = "Hello,\n\nYou have requested to reset your password. Click the link below to reset it:\n\n$reset_link\n\nIf you did not request this, please ignore this email.\n\nRegards,\nAltiora Team";
                // $headers = "From: noreply@altiora.com";
                // mail($to, $subject, $email_message, $headers);
            } else {
                $message = 'An error occurred. Please try again later.';
                $message_type = 'error';
            }
        } else {
            // Don't reveal that the email doesn't exist for security reasons
            $message = 'If your email is registered, you will receive a password reset link';
            $message_type = 'info';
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
    <link rel="stylesheet" href="forgot_password.css">
    <title>Altiora - Forgot Password</title>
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
<body style="background-image: url('images/backgrounds/forgot-password-bg.svg'); background-size: cover; background-position: center;">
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
                    
            
                   
                   <header>Forgot Password</header>
                   <p class="sub-text">Enter your email to receive a password reset link</p>
                   
                   <?php if (!empty($message)): ?>
                    <div class="<?php echo $message_type; ?>-message">
                        <?php echo $message; ?>
                    </div>
                   <?php endif; ?>
                   
                   <form action="forgot_password.php" method="POST">
                   <div class="input-field">
                    <input type="email" class="input" name="email" id="email" required>
                        <label for="email">Email</label> 
                    </div> 
                   <div class="input-field">
                        <input type="submit" class="submit" value="Reset Password">
                   </div> 
                   <div class="signin">
                    <span>Remember your password? <a href="login.php">Login Here</a></span>
                   </div>
                   </form>
                </div>  
            </div>
        </div>
    </div>
</div>
</body>
</html>