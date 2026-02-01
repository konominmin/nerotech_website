<?php
session_start();

include ('../Admin/dbconnect.php');
// include('Autogenerate.php');
function generateAutoID($table, $column, $prefix, $connection) {
    // Get last inserted ID
    $query = "SELECT $column FROM $table ORDER BY $column DESC LIMIT 1";
    $result = mysqli_query($connection, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        $lastID = $row[$column]; // Get last ID
        $num = intval(substr($lastID, 2)) + 1; // Extract number part and increment
    } else {
        $num = 1; // Start from 1 if no records exist
    }

    return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT); // Format to A-0001
}   

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['Signup'])) {
    $username = $_POST['txtuname'];
    $email = $_POST['txtemail'];
    $phonenumber = $_POST['txtphone'];
    $password = $_POST['txtpass'];
    $confirm_password = $_POST['txtconpass'];
    $default_avatar = "../Admin/image/component-solid-48.png";
    $folder = "../Admin/image/";
    
    // Check if a file was uploaded
    if (isset($_FILES['txtprofile']) && $_FILES['txtprofile']['error'] == 0) {
        $icon = $_FILES['txtprofile']['name'];
        $path = $folder . basename($icon);

        // Move the uploaded file
        if (move_uploaded_file($_FILES['txtprofile']['tmp_name'], $path)) {
            $final_path = $path;
        } else {
            echo "<p>Cannot upload Icon!</p>";
            exit();
        }
    } else {
        $final_path = $default_avatar;
    }

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match. Please try again.'); window.location='Adminregisterandlogin.php';</script>";
    } else {
         if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).{5,16}$/', $password)) {
            echo "<script>alert('Password must be 5-8 characters long, contain at least one uppercase letter, one lowercase letter, one number, and one special character.');</script>";
            echo "<script>window.location='loginregister.php';</script>";
        }
        else{
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $checkname = $connect->prepare("SELECT * FROM Customer WHERE Username = ?");
        $checkname->bind_param("s", $username);
        $checkname->execute();
        $resultname = $checkname->get_result();
    
        if ($resultname->num_rows > 0) {
            echo "<script>alert('Username already exists!'); window.location='loginregister.php';</script>";
            exit();
        }
        // Check if the email already exists
        $checkadmin = "SELECT * FROM Customer WHERE email='$email'";
        $resultadmin = mysqli_query($connect, $checkadmin);

       // Inside the Signup block after checking the email
if (mysqli_num_rows($resultadmin) > 0) {
    echo "<script>alert('Customer email already exists! Try Again'); window.location='loginregister.php';</script>";
} else {
    // Check if phone number exists
    $checkphone = "SELECT * FROM Customer WHERE Phonenumber='$phonenumber'";
    $resultphone = mysqli_query($connect, $checkphone);
    if (mysqli_num_rows($resultphone) > 0) {
        echo "<script>alert('Phone number already exists! Try Again'); window.location='loginregister.php';</script>";
        exit();
    } else {
        $adminID = generateAutoID("Customer", "CustomerID", "C-", $connect);

        // Insert new Customer with generated ID and $final_path
        $insertadmin = "INSERT INTO Customer (CustomerID, profile, Username, email, Phonenumber, password) 
                        VALUES ('$adminID', '$final_path', '$username', '$email', '$phonenumber', '$hashed_password')";

        if (mysqli_query($connect, $insertadmin)) {
            echo "<script>alert('Customer Register success! ID: $adminID'); window.location='loginregister.php';</script>";
        } else {
            echo "<script>alert('Error in registration. Please try again.'); window.location='loginregister.php';</script>";
        }
    }
}
    }
    }
}
if (isset($_POST['signin'])) {
    $euname = $_POST['txtlogine'];
    $lpassword = $_POST['txtlpginpw'];
    $checkaccount = "SELECT * FROM Customer WHERE Username = ? OR email = ?";
    $stmt = $connect->prepare($checkaccount);
    $stmt->bind_param("ss", $euname, $euname);
    $stmt->execute();
    $resultaccount = $stmt->get_result();
    if ($resultaccount->num_rows > 0) {
        $array = $resultaccount->fetch_assoc();
        if (password_verify($lpassword, $array['password'])) {
            $_SESSION['UDMINID'] = $array['CustomerID'];
            $_SESSION['Uname'] = $array['Username'];
            $_SESSION['Uicon']=$array['profile'];
            $_SESSION['Uemail']=$array['email'];
            $aid=$_SESSION['UDMINID'];
            echo "<script>window.alert('Success login: $aid')</script>";
            echo "<script>window.location='Home.php'</script>";
        } else {
            echo "<script>window.alert('Login failed: Invalid password.')</script>";
            echo "<script>window.location='loginregister.php'</script>";
        }
    } else {
        echo "<script>window.alert('Login failed: No account found with that username/email.')</script>";
        echo "<script>window.location='loginregister.php'</script>";
    }

    $stmt->close();
}
?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- BOXICONS -->
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
        <!-- CSS -->
        <link rel="stylesheet" href="user.css">
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                <title>Customer Login & Register</title>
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
            <!-- LOGIN FORM -->
    <form action="loginregister.php" class="login-form" autocomplete="off" method="POST">
        <div class="input-box">
            <input type="text" class="input-field" id="log-email" name="txtlogine" required>
            <label for="log-email" class="label">Email or Username</label>
            <i class='bx bx-envelope icon'></i>
        </div>
        <div class="input-box">
            <input type="password" class="input-field" id="log-pass" name="txtlpginpw" required>
            <label for="log-pass" class="label">Password</label>
            <i class='bx bx-lock-alt icon'></i>
        </div>
        <div class="showpassword">
                        <input type="checkbox" id="showPassword" onclick="togglePassword()">
                        <label for="showPassword">Show Password</label>
                    </div>
                    <div class="forgot-password">
    <a href="forgot_password.php">Forgot Password?</a>
</div>
                    <div class="g-recaptcha" 
                     data-sitekey="6LdRq0sqAAAAAK6BoMcCIK7fdjFnl3kizLOz2p9k"
                     data-callback="enableLoginButton"
                     data-expired-callback="disableLoginButton"
                     style="margin: 15px 0; transform:scale(0.85); transform-origin:0 0">
                </div>

                <div class="input-box">
                    <button class="btn-submit" id="SignInBtn" type="submit" name="signin" disabled>
                        Sign In <i class='bx bx-log-in'></i>
                    </button>
                </div>

                <script>
        // Add reCAPTCHA validation
        function enableLoginButton() {
            document.getElementById("SignInBtn").disabled = false;
        }

        function disableLoginButton() {
            document.getElementById("SignInBtn").disabled = true;
        }
    </script>
    </script>
        <div class="switch-form">
            <span>Don't have an account? <a href="#" onclick="registerFunction()">Register</a></span>
        </div>
    </form>
        <!-- REGISTER FORM -->
    <form action="loginregister.php" class="register-form" autocomplete="off" method="POST" enctype="multipart/form-data">
    <div class="input-box">
    <div class="Profile-section" onclick="triggerFileInput()">
    <label for="reg-name" class="label">Profile Image</label>
        <img alt="Preview image" id="txtprofile" src="../Admin/image/component-solid-48.png" style="width: 70px; margin-left: 40%; border-radius: 50%; height: 70px;">
    </div>        

    <input accept="image/*" id="fileInput" name="txtprofile" type="file" onchange="previewImage(event)" style=" display: none;">
    </div>
        <div class="input-box">
            <input type="text" class="input-field" id="reg-name"  name="txtuname" required>
            <label for="reg-name" class="label">Username</label>
            <i class='bx bx-user icon'></i>
        </div>
        <div class="input-box">
        <input type="email" class="input-field" id="reg-email" name="txtemail" required oninput="validateEmail()">
        <label for="reg-email" class="label">Email</label>
            <i class='bx bx-envelope icon'></i>
        </div>
       
        <div class="input-box">
            <input type="text" class="input-field" id="reg-phone" name="txtphone" required>
            <label for="reg-phone" class="label">PhoneNumber</label>
            <i class='bx bx-phone icon'></i>
        </div>
        <div class="input-box">
            <input type="password" class="input-field" id="reg-pass" name="txtpass" required>
            <label for="reg-pass" class="label">Password</label>
            <i class='bx bx-lock-alt icon'></i>
        </div>
        <div class="input-box">
            <input type="password" class="input-field" id="reg-confinpass" name="txtconpass" required>
            <label for="reg-confinpass" class="label">ConfinePassword</label>
            <i class='bx bx-lock-alt icon'></i>
        </div>

        <div class="input-box">
            <button class="btn-submit" id="SignUpBtn" type="submit" name="Signup">Sign Up <i class='bx bx-user-plus' ></i></button>
        </div>
        <div class="switch-form">
            <span>Already have an account? <a href="#" onclick="loginFunction()">Login</a></span>
        </div>
    </form>
        </div>
        </div>
        <script>
            const loginForm = document.querySelector(".login-form");
    const registerForm = document.querySelector(".register-form");
    const wrapper = document.querySelector(".wrapper");
    const loginTitle = document.querySelector(".title-login");
    const registerTitle = document.querySelector(".title-register");
    const signUpBtn = document.querySelector("#SignUpBtn");
    const signInBtn = document.querySelector("#SignInBtn");

    function loginFunction(){
        loginForm.style.left = "50%";
        loginForm.style.opacity = 1;
        registerForm.style.left = "150%";
        registerForm.style.opacity = 0;
        wrapper.style.height = "600px";
        loginTitle.style.top = "50%";
        loginTitle.style.opacity = 1;
        registerTitle.style.top = "50px";
        registerTitle.style.opacity = 0;
    }

    function registerFunction(){
        loginForm.style.left = "-50%";
        loginForm.style.opacity = 0;
        registerForm.style.left = "50%";
        registerForm.style.opacity = 1;
        wrapper.style.height = "800px";
        loginTitle.style.top = "-60px";
        loginTitle.style.opacity = 0;
        registerTitle.style.top = "50%";
        registerTitle.style.opacity = 1;
    }
    function togglePassword() {
                var passwordField = document.getElementById("log-pass");
                if (passwordField.type === "password") {
                    passwordField.type = "text";
                } else {
                    passwordField.type = "password";
                }
            }
            function triggerFileInput() {
            document.getElementById("fileInput").click();
        }

        function previewImage(event) {
            let reader = new FileReader();
            reader.onload = function () {
                let output = document.getElementById("txtprofile");
                output.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
        function validateEmail() {
    var emailInput = document.getElementById("reg-email");
    var emailError = document.getElementById("email-error");
    var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    if (!emailPattern.test(emailInput.value)) {
        emailError.textContent = "Please enter a valid email address!";
        emailInput.style.borderColor = "red";
    } else {
        emailError.textContent = "";
        emailInput.style.borderColor = "";
    }
}
        </script>
    </body>
    </html>