<?php
session_start();
include('dbconnect.php');

function generateAutoID($table, $column, $prefix, $connection) {
    $query = "SELECT $column FROM $table ORDER BY $column DESC LIMIT 1";
    $result = mysqli_query($connection, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        $lastID = $row[$column];
        $num = intval(substr($lastID, 2)) + 1;
    } else {
        $num = 1;
    }
    return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['Signup'])) {
    // Sanitize inputs
    $username = mysqli_real_escape_string($connect, $_POST['txtuname']);
    $email = mysqli_real_escape_string($connect, $_POST['txtemail']);
    $address = mysqli_real_escape_string($connect, $_POST['txtaddress']);
    $phonenumber = mysqli_real_escape_string($connect, $_POST['txtphone']);
    $password = $_POST['txtpass'];
    $confirm_password = $_POST['txtconpass'];
    $default_avatar = "image/component-solid-48.png";
    $folder = "image/";
    $final_path = $default_avatar;

    // File upload handling
    if (isset($_FILES['txtprofile']) && $_FILES['txtprofile']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $file_type = $_FILES['txtprofile']['type'];
        
        if(in_array($file_type, $allowed_types)) {
            $icon = basename($_FILES['txtprofile']['name']);
            $path = $folder . $icon;
            
            if(move_uploaded_file($_FILES['txtprofile']['tmp_name'], $path)) {
                $final_path = $path;
            } else {
                echo "<script>alert('Error uploading file!'); window.location='index.php';</script>";
                exit();
            }
        } else {
            echo "<script>alert('Invalid file type! Only JPG, PNG, and GIF allowed.'); window.location='index.php';</script>";
            exit();
        }
    }

    // Password validation
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!'); window.location='index.php';</script>";
        exit();
    }

    if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).{5,16}$/', $password)) {
        echo "<script>alert('Password must be 5-16 characters with uppercase, lowercase, number, and special character!'); window.location='index.php';</script>";
        exit();
    }
    $checkname = $connect->prepare("SELECT * FROM Staff WHERE Username = ?");
    $checkname->bind_param("s", $username);
    $checkname->execute();
    $resultname = $checkname->get_result();

    if ($resultname->num_rows > 0) {
        echo "<script>alert('Username already exists!'); window.location='index.php';</script>";
        exit();
    }
    // Check existing email
    $checkadmin = $connect->prepare("SELECT * FROM Staff WHERE email = ?");
    $checkadmin->bind_param("s", $email);
    $checkadmin->execute();
    $resultadmin = $checkadmin->get_result();

    if ($resultadmin->num_rows > 0) {
        echo "<script>alert('Email already exists!'); window.location='index.php';</script>";
        exit();
    }

    // Determine role
    $countQuery = $connect->query("SELECT COUNT(*) AS total FROM Staff");
    $countResult = $countQuery->fetch_assoc();
    $role = ($countResult['total'] == 0) ? 'Manager' : 'Staff';

    // Generate ID and insert
    $adminID = generateAutoID("Staff", "StaffID", "S-", $connect);
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $insertadmin = $connect->prepare("INSERT INTO Staff (StaffID, profile, Username, email, Phonenumber, role, password, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $insertadmin->bind_param("ssssssss", $adminID, $final_path, $username, $email, $phonenumber, $role, $hashed_password, $address);

    if ($insertadmin->execute()) {
        echo "<script>alert('Registration successful! Your ID: $adminID'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Registration failed!'); window.location='index.php';</script>";
    }
    exit();
}

if (isset($_POST['signin'])) {
    $credentials = $_POST['txtlogine'];
    $password = $_POST['txtlpginpw'];

    $stmt = $connect->prepare("SELECT * FROM Staff WHERE Username = ? OR email = ?");
    $stmt->bind_param("ss", $credentials, $credentials);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['ADMINID'] = $user['StaffID'];
            $_SESSION['Aname'] = $user['Username'];
            $_SESSION['role'] = $user['role'];
            echo "<script>window.location='dashboard.php'</script>";
        } else {
            echo "<script>alert('Invalid password!'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Account not found!'); window.location='index.php';</script>";
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="adminCSS.css">
    <title>Admin Login & Register</title>
</head>
<body>
<div class="loginandregister">
    <div class="wrapper">
        <div class="form-header">
            <div class="titles">
                <div class="title-login">Login</div>
                <div class="title-register">Register</div>
            </div>
        </div>

        <!-- Login Form -->
        <form class="login-form" method="POST">
            <div class="input-box">
                <input type="text" class="input-field" name="txtlogine" required>
                <label class="label">Email or Username</label>
                <i class='bx bx-envelope icon'></i>
            </div>
            <div class="input-box">
                <input type="password" class="input-field" name="txtlpginpw" id="log-pass" required>
                <label class="label">Password</label>
                <i class='bx bx-lock-alt icon'></i>
            </div>
            <div class="showpassword">
                <input type="checkbox" onclick="togglePassword()">
                <label>Show Password</label>
            </div>
            <div class="input-box">
                <button class="btn-submit" type="submit" name="signin">Sign In <i class='bx bx-log-in'></i></button>
            </div>
            <div class="switch-form">
                <span>Don't have an account? <a href="#" onclick="registerFunction()">Register</a></span>
            </div>
        </form>

        <!-- Register Form -->
        <form class="register-form" method="POST" enctype="multipart/form-data">
            <div class="input-box">
                <div class="Profile-section" onclick="triggerFileInput()">
                    <img alt="Preview image" id="txtprofile" src="image/component-solid-48.png" class="profile-preview" style="width: 70px; margin-left: 40%; border-radius: 50%; height: 70px;">
                </div>        
                <input accept="image/*" id="fileInput" name="txtprofile" type="file" onchange="previewImage(event)" style="display: none;">
            </div>

            <div class="input-box">
                <input type="text" class="input-field" name="txtuname" required>
                <label class="label">Username</label>
                <i class='bx bx-user icon'></i>
            </div>
            <div class="input-box">
                <input type="email" class="input-field" name="txtemail" required>
                <label class="label">Email</label>
                <i class='bx bx-envelope icon'></i>
            </div>
            <div class="input-box">
                <input type="text" class="input-field" name="txtaddress" required>
                <label class="label">Address</label>
                <i class='bx bx-home-alt icon'></i>
            </div>
            <div class="input-box">
                <input type="text" class="input-field" name="txtphone" required>
                <label class="label">PhoneNumber</label>
                <i class='bx bx-phone icon'></i>
            </div>
            <div class="input-box">
                <input type="password" class="input-field" name="txtpass" id="reg-pass" required>
                <label class="label">Password</label>
                <i class='bx bx-lock-alt icon'></i>
            </div>
            <div class="input-box">
                <input type="password" class="input-field" name="txtconpass" id="reg-confinpass" required>
                <label class="label">Confirm Password</label>
                <i class='bx bx-lock-alt icon'></i>
            </div>
            <div class="input-box">
                <button class="btn-submit" type="submit" name="Signup">Sign Up <i class='bx bx-user-plus'></i></button>
            </div>
            <div class="switch-form">
                <span>Already have an account? <a href="#" onclick="loginFunction()">Login</a></span>
            </div>
        </form>
    </div>
</div>

<script>
    // Original JavaScript functions preserved
    function loginFunction() {
        document.querySelector('.login-form').style.left = "50%";
        document.querySelector('.login-form').style.opacity = 1;
        document.querySelector('.register-form').style.left = "150%";
        document.querySelector('.register-form').style.opacity = 0;
        document.querySelector('.wrapper').style.height = "500px";
        document.querySelector('.title-login').style.top = "50%";
        document.querySelector('.title-login').style.opacity = 1;
        document.querySelector('.title-register').style.top = "50px";
        document.querySelector('.title-register').style.opacity = 0;
    }

    function registerFunction() {
        document.querySelector('.login-form').style.left = "-50%";
        document.querySelector('.login-form').style.opacity = 0;
        document.querySelector('.register-form').style.left = "50%";
        document.querySelector('.register-form').style.opacity = 1;
        document.querySelector('.wrapper').style.height = "800px";
        document.querySelector('.title-login').style.top = "-60px";
        document.querySelector('.title-login').style.opacity = 0;
        document.querySelector('.title-register').style.top = "50%";
        document.querySelector('.title-register').style.opacity = 1;
    }

    function togglePassword() {
        const passwordField = document.getElementById("log-pass");
        passwordField.type = passwordField.type === "password" ? "text" : "password";
    }

    function triggerFileInput() {
        document.getElementById("fileInput").click();
    }

    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            document.getElementById("txtprofile").src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
</body>
</html>