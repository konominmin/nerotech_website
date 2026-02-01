<?php
session_start();
include('../Admin/dbconnect.php');

define('SECRET_KEY', 'your-strong-secret-key-here!@#$%^&*()');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reset_request'])) {
    $email = mysqli_real_escape_string($connect, $_POST['email']);
    
    $stmt = $connect->prepare("SELECT * FROM Customer WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $expires = time() + 3600;
        $data = $email . '|' . $expires;
        $signature = hash_hmac('sha256', $data, SECRET_KEY);
        
        // Generate URL-safe token
        $token = base64_encode($data . '|' . $signature);
        $token = strtr($token, '+/', '-_');  // Make URL-safe
        $token = rtrim($token, '=');         // Remove padding
        
        $_SESSION['message'] = "Reset link: <a href='reset_password.php?token=$token'>Click here</a>";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "No account found with that email";
        $_SESSION['message_type'] = "error";
    }
    header("Location: forgot_password.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="user.css">
    <title>Forgot Password</title>
</head>
<body>
<div class="loginandregister">
    <div class="wrapper" style="height: 500px;">
        <div class="form-header">
            <div class="titles">
                <div class="title-login" style="top: 50%; opacity: 1;">Reset Password</div>
            </div>
        </div>

        <form class="login-form" method="POST">
        <?php
if (isset($_SESSION['message'])) {
    echo "<div class='alert alert-{$_SESSION['message_type']}'>";
    echo $_SESSION['message']; // No htmlspecialchars() here!
    echo "</div>";
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}
?>

            
            <div class="input-box">
                <input type="email" class="input-field" name="email" required>
                <label class="label">Email Address</label>
                <i class='bx bx-envelope icon'></i>
            </div>
            
            <div class="input-box">
                <button class="btn-submit" type="submit" name="reset_request">
                    Send Reset Link <i class='bx bx-send'></i>
                </button>
            </div>
            
            <div class="switch-form">
                <span>Remember password? <a href="loginregister.php">Login</a></span>
            </div>
        </form>
    </div>
</div>
</body>
</html>