<?php
session_start();
require_once 'classes/User.php';

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get user input
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['pass']) ? $_POST['pass'] : '';
    
    // Validate input
    if (empty($email) || empty($password)) {
        $error_message = 'Please enter both email and password';
    } else {
        // Attempt to login
        $user = new User();
        
        if ($user->login($email, $password)) {
            // Set session variables
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->first_name . ' ' . $user->last_name;
            $_SESSION['user_email'] = $user->email;
            $_SESSION['logged_in'] = true;
            
            // Redirect to landing page
            header('Location: landing.php');
            exit;
        } else {
            $error_message = 'Invalid email or password';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Altiora - Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="login.css">
</head>
<body>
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
                    
            
                   
                   <header>Welcome Back!</header>
                   <p class="sub-text">Sign in to continue your journey with Altiora</p>
                   
                   <?php if (!empty($error_message)): ?>
                    <div class="error-message">
                        <?php echo $error_message; ?>
                    </div>
                   <?php endif; ?>
                   
                   <form action="login.php" method="POST">
                   <div class="input-field">
                    <input type="email" class="input" name="email" id="email" required>
                        <label for="email">Email</label> 
                    </div> 
                   <div class="input-field">
                        <input type="password" class="input" id="pass" name="pass" required>
                        <label for="pass">Password</label>
                    </div> 
                   <div class="input-field">
                        
                        <input type="submit" class="submit" value="Login">
                   </div> 
                   <div class="signin">
                    <span>Don't Have an account? <a href="registration.php">Sign Up Here</a></span>
                   </div>
                   <div class="signin">
                    <span><a href="forgot_password.php">Forgot Password?</a></span>
                   </div>
                   </form>
                </div>  
            </div>
        </div>
    </div>
</div>
</body>
</html>