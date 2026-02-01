<?php
session_start();
include('../Admin/dbconnect.php');

define('SECRET_KEY', 'your-strong-secret-key-here!@#$%^&*()');

$valid = false;
$email = '';
$error = '';

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    
    // Convert URL-safe base64 to regular base64
    $token = strtr($token, '-_', '+/');
    $mod4 = strlen($token) % 4;
    if ($mod4) {
        $token .= str_repeat('=', 4 - $mod4);
    }
    
    $decoded = base64_decode($token);
    $parts = explode('|', $decoded, 3);
    
    if (count($parts) === 3) {
        list($email, $expires, $signature) = $parts;
        
        // Validate signature
        $data = $email . '|' . $expires;
        $expected_signature = hash_hmac('sha256', $data, SECRET_KEY);
        
        if (hash_equals($expected_signature, $signature) && time() < $expires) {
            $valid = true;
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reset_password'])) {
    if (!$valid) {
        $error = "Invalid or expired token";
    } else {
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        if ($password !== $confirm_password) {
            $error = "Passwords do not match";
        } elseif (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).{5,16}$/', $password)) {
            $error = "Password must contain uppercase, lowercase, number, and special character";
        } else {
            // Update password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $connect->prepare("UPDATE Customer SET password = ? WHERE email = ?");
            $stmt->bind_param("ss", $hashed_password, $email);
            $stmt->execute();
            
            $_SESSION['message'] = "Password reset successfully!";
            $_SESSION['message_type'] = "success";
            header("Location: loginregister.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="user.css">
    <title>Reset Password</title>
</head>
<body>
<div class="loginandregister">
    <div class="wrapper" style="height: 600px;">
        <div class="form-header">
            <div class="titles">
                <div class="title-login" style="top: 50%; opacity: 1;">New Password</div>
            </div>
        </div>

        <form class="login-form" method="POST">
            <?php if($error): ?>
                <div class="message error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if($valid): ?>
                <div class="input-box">
                    <input type="password" class="input-field" name="password" id="password" required>
                    <label class="label">New Password</label>
                    <i class='bx bx-lock-alt icon'></i>
                </div>
                
                <div class="input-box">
                    <input type="password" class="input-field" name="confirm_password" id="confirm_password" required>
                    <label class="label">Confirm Password</label>
                    <i class='bx bx-lock-alt icon'></i>
                </div>
                
                <div class="showpassword">
                    <input type="checkbox" onclick="togglePassword()">
                    <label>Show Password</label>
                </div>
                
                <div class="input-box">
                    <button class="btn-submit" type="submit" name="reset_password">
                        Reset Password <i class='bx bx-refresh'></i>
                    </button>
                </div>
            <?php else: ?>
                <div class="message error">Invalid password reset link</div>
            <?php endif; ?>
            
            <div class="switch-form">
                <span>Back to <a href="loginregister.php">Login</a></span>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePassword() {
        const pass = document.getElementById('password');
        const confirm = document.getElementById('confirm_password');
        pass.type = pass.type === 'password' ? 'text' : 'password';
        confirm.type = confirm.type === 'password' ? 'text' : 'password';
    }
</script>
</body>
</html>