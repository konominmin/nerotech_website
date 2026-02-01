<?php 
session_start();
include('../Admin/dbconnect.php');

$isLoggedIn = isset($_SESSION['UDMINID']);
$userID = $isLoggedIn ? $_SESSION['UDMINID'] : null;
$picon = $_SESSION['Uicon'] ?? 'default-profile.jpg';

$error = '';
$success = '';
$profileImage = $picon;

$userData = null;
if ($userID) {
    $query = "SELECT * FROM Customer WHERE CustomerID = ?";
    $stmt = mysqli_prepare($connect, $query);
    mysqli_stmt_bind_param($stmt, "s", $userID);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $userData = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($userData && !empty($userData['profile'])) {
        $profileImage = $userData['profile'];
    }
}

// Handle profile image upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_image'])) {
    $folder = "../Admin/image/";
    $uploadOk = true;

    if ($_FILES['profile_image']['error'] === 0) {
        $fileName = basename($_FILES['profile_image']['name']);
        $targetPath = $folder . $fileName;
        $relativePath = "../Admin/image/" . $fileName;

        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetPath)) {
            $updateQuery = "UPDATE Customer SET profile = ? WHERE CustomerID = ?";
            $stmt = mysqli_prepare($connect, $updateQuery);
            mysqli_stmt_bind_param($stmt, "ss", $relativePath, $userID);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['Uicon'] = $relativePath;
                $success = "Profile image updated successfully!";
                $profileImage = $relativePath;
            } else {
                $error = "Database error during image update.";
                unlink($targetPath);
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "Failed to upload profile image.";
        }
    } else {
        $error = "No valid image file uploaded.";
    }
}

// Handle profile data update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (empty($username) || empty($email) || empty($phone)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        $checkEmail = "SELECT CustomerID FROM Customer WHERE email = ? AND CustomerID != ?";
        $stmt = mysqli_prepare($connect, $checkEmail);
        mysqli_stmt_bind_param($stmt, "ss", $email, $userID);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = "Email is already used.";
        } else {
            mysqli_stmt_close($stmt);
            $checkPhone = "SELECT CustomerID FROM Customer WHERE Phonenumber = ? AND CustomerID != ?";
            $stmt = mysqli_prepare($connect, $checkPhone);
            mysqli_stmt_bind_param($stmt, "ss", $phone, $userID);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {
                $error = "Phone number already exists.";
            } else {
                mysqli_stmt_close($stmt);
                $updateQuery = "UPDATE Customer SET Username = ?, email = ?, Phonenumber = ? WHERE CustomerID = ?";
                $stmt = mysqli_prepare($connect, $updateQuery);
                mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $phone, $userID);
                if (mysqli_stmt_execute($stmt)) {
                    $success = "Profile updated successfully!";
                    echo "<script>window.location='userprofile.php'</script>";
                } else {
                    $error = "Failed to update profile.";
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = "All password fields are required.";
    } elseif ($new_password !== $confirm_password) {
        $error = "New passwords do not match.";
    } elseif (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[!@#$%^&*()_+]).{5,16}$/', $new_password)) {
        $error = "Password format is invalid.";
    } else {
        $stmt = mysqli_prepare($connect, "SELECT password FROM Customer WHERE CustomerID = ?");
        mysqli_stmt_bind_param($stmt, "s", $userID);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($current_password, $user['password'])) {
            $newHashed = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($connect, "UPDATE Customer SET password = ? WHERE CustomerID = ?");
            mysqli_stmt_bind_param($stmt, "ss", $newHashed, $userID);
            if (mysqli_stmt_execute($stmt)) {
                $success = "Password changed successfully!";
                echo "<script>window.location='userprofile.php'</script>";
            } else {
                $error = "Failed to update password.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "Current password is incorrect.";
        }
    }
}

// Load user campaigns/orders
$campaigns = [];
if ($userID) {
    $stmt = mysqli_prepare($connect, "SELECT * FROM `order` WHERE CustomerID = ?");
    mysqli_stmt_bind_param($stmt, "s", $userID);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $campaigns[] = $row;
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="user.css"> 
    <title>User Profile</title>
  
    <script>
        function enableEditMode() {
            document.body.classList.add('edit-mode');
        }

        function cancelEdit() {
            document.body.classList.remove('edit-mode');
        }

        function showImageForm() {
            const form = document.querySelector('.profile-image-form');
            form.style.display = 'flex';
        }

        function hideImageForm() {
            const form = document.querySelector('.profile-image-form');
            form.style.display = 'none';
        }

        function triggerFileInput() {
            document.getElementById('profile_image_input').click();
        }

        function previewImage(event) {
    const input = event.target;
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('.profile-image').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
        hideImageForm();
        
        // Submit the form after preview
        setTimeout(function() {
            document.getElementById('imageUploadForm').submit();
        }, 500);
    }
}
    </script>
</head>
<body class="mainscreen">
    <?php include('nav.php'); ?>
    
    <div class="profile-container">
        <?php if ($error): ?>
            <div class="message error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="message success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" action="userprofile.php" enctype="multipart/form-data">
            <div class="profile-header">
                <div class="profile-image-container">
                <img src="<?php echo htmlspecialchars($profileImage); ?>" alt="Profile Image" class="profile-image">     
                           
                    <div class="profile-image-edit" onclick="showImageForm()">
                        <i class="fas fa-camera"></i>
                    </div>
                    <div class="profile-image-form">
                        <label onclick="triggerFileInput()">Upload New</label>
                        <button onclick="hideImageForm()">Cancel</button>
                    </div>
                </div>
                
                <div class="profile-info">
                    <div>
                        <h1 class="view-mode"><?php echo $userData ? htmlspecialchars($userData['Username']) : 'Guest'; ?></h1>
                        <input type="text" name="username" class="edit-form" value="<?php echo $userData ? htmlspecialchars($userData['Username']) : ''; ?>" required>
                        
                        <h2 class="view-mode"><?php echo $userData ? htmlspecialchars($userData['email']) : ''; ?></h2>
                        <input type="email" name="email" class="edit-form" value="<?php echo $userData ? htmlspecialchars($userData['email']) : ''; ?>" required>
                    </div>
                </div>
                
                <div class="view-mode">
                    <button type="button" class="edit-btn" onclick="enableEditMode()">Edit</button>
                </div>
                
                <div class="edit-form form-actions">
                    <button type="submit" name="update_profile" class="save-btn">Save</button>
                    <button type="button" class="cancel-btn" onclick="cancelEdit()">Cancel</button>
                </div>
            </div>

            <form id="imageUploadForm" method="POST" enctype="multipart/form-data" style="display: none;">
            <input type="file" id="profile_image_input" name="profile_image" onchange="previewImage(event)">
            </form>

            <div class="profile-section">
                <h3>Phone Number</h3>
                <p class="view-mode"><?php echo $userData ? htmlspecialchars($userData['Phonenumber']) : 'Not available'; ?></p>
                <input type="text" name="phone" class="edit-form" value="<?php echo $userData ? htmlspecialchars($userData['Phonenumber']) : ''; ?>" required>            </div>

          
        </form>

        <div class="profile-section">
            <h3>Change Password</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" required>
                    <small>Password must be 5-16 characters with at least one uppercase, one lowercase, one number, and one special character</small>
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" name="change_password" class="save-btn">Change Password</button>
            </form>
        </div>

        <div class="profile-section">
            <h3>Order List</h3>
            <div class="campaigns-container">
                <?php if (!empty($campaigns)): ?>
                    <?php foreach ($campaigns as $campaign): ?>
                        <div class="campaign-item">
                            <div>
                                <h4><?php echo htmlspecialchars($campaign['status']); ?></h4>
                                <p>Order ID: <?php echo htmlspecialchars($campaign['orderid']); ?></p>
                            </div>
                            <a href="orderdetail.php?orderid=<?php echo htmlspecialchars($campaign['orderid']); ?>" class="more-detail-btn">More Detail</a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Don't have any order.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include('footer.php'); ?>
</body>
</html>