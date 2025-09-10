<?php
session_start();
require_once 'classes/User.php';

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get user input
    $first_name = isset($_POST['firstName']) ? trim($_POST['firstName']) : '';
    $last_name = isset($_POST['lastName']) ? trim($_POST['lastName']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $birthday = isset($_POST['birthday']) ? trim($_POST['birthday']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    // Validate input
    if (empty($first_name) || empty($last_name) || empty($phone) || empty($birthday) || empty($email) || empty($password)) {
        $error_message = 'Please fill in all fields';
    } else {
        // Check if email already exists
        $user = new User();
        
        if ($user->emailExists($email)) {
            $error_message = 'Email already exists. Please use a different email.';
        } else {
            // Register new user
            $user->first_name = $first_name;
            $user->last_name = $last_name;
            $user->phone = $phone;
            $user->birthday = $birthday;
            $user->email = $email;
            $user->password = $password;
            
            if ($user->register()) {
                $success_message = 'Registration successful! Please login.';
                // Redirect to login page after 3 seconds
                header('refresh:3;url=login.php');
            } else {
                $error_message = 'Registration failed. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Altiora - Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="registration.css">
  </head>

  <body>
    <div class="container registration-container">
      <div class="side-image">
        <div class="text-overlay">
          <p><strong><i>Join us to</i></strong></p>
          <p>A flight experience that feels like poetry in motion</p>
        </div>
      </div>

      <div class="form-section">
        <div class="form-container">
          <div class="form-logo">
            <img src="images/altiora-logo-blue.png" alt="Altiora Logo">
          </div>
          <div class="form-header">
            <h1>Create account</h1>
          </div>
          <p class="sub-text">Join thousands of travelers and start your journey today</p>

          <?php if (!empty($error_message)): ?>
            <div class="message error-message">
                <?php echo $error_message; ?>
            </div>
          <?php endif; ?>
          
          <?php if (!empty($success_message)): ?>
            <div class="message success-message">
                <?php echo $success_message; ?>
            </div>
          <?php endif; ?>

          <form id="signupForm" method="POST" action="registration.php">
            <!-- Name fields (side by side) -->
            <div class="form-row">
              <div class="input-group">
                <input type="text" class="form-input" name="firstName" id="firstName" placeholder=" " required>
                <label for="firstName" class="form-label">First Name</label>
              </div>
              <div class="input-group">
                <input type="text" class="form-input" name="lastName" id="lastName" placeholder=" " required>
                <label for="lastName" class="form-label">Last Name</label>
              </div>
            </div>

            <!-- Phone -->
            <div class="input-group">
              <input type="tel" class="form-input" name="phone" id="phone" pattern="[0-9]{11}" placeholder=" " required>
              <label for="phone" class="form-label">Phone</label>
            </div>

            <!-- Birthday -->
            <div class="input-group">
              <input type="date" class="form-input" name="birthday" id="birthday" placeholder=" " required>
              <label for="birthday" class="form-label">Birthday</label>
            </div>

            <!-- Email -->
            <div class="input-group">
              <input type="email" class="form-input" name="email" id="email" placeholder=" " required>
              <label for="email" class="form-label">Email</label>
            </div>

            <!-- Password -->
            <div class="input-group">
              <input type="password" class="form-input" name="password" id="password" placeholder=" " required>
              <label for="password" class="form-label">Password</label>
            </div>

            <button type="submit" class="submit-btn">Sign Up</button>

            <div class="signin-link">
              Already have an account? <a href="login.php">Sign In Here</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </body>
</html>