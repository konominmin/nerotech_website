<?php
session_start();
include('dbconnect.php');

if (!isset($_SESSION['ADMINID'])) {
    header("Location: login.php");
    exit();
}

$staffID = $_SESSION['ADMINID'];
$query = "SELECT * FROM Staff WHERE StaffID = ?";
$stmt = $connect->prepare($query);
$stmt->bind_param("s", $staffID);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$name = $user['Username'];
$email = $user['email'];
$phone = $user['Phonenumber'];
$address = $user['address'];
$profileImage = $user['profile'] ? $user['profile'] : 'image/user.png';
$role = $user['role'];

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $address = htmlspecialchars(trim($_POST['address']));
    
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        
        if (in_array(strtolower($ext), $allowed)) {
            $uploadDir = 'uploads/profiles/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $filename = uniqid() . '.' . $ext;
            $destination = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $destination)) {
                if ($profileImage != 'image/user.png' && file_exists($profileImage)) {
                    unlink($profileImage);
                }
                $profileImage = $destination;
            }
        } else {
            $error = "Invalid file type. Only JPG, JPEG, PNG, GIF are allowed.";
        }
    }
    
    $passwordUpdate = '';
    if (!empty($_POST['new_password'])) {
        if ($_POST['new_password'] === $_POST['confirm_password']) {
            $passwordUpdate = ", password = ?";
            $newPassword = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        } else {
            $error = "Passwords do not match.";
        }
    }
    
    if (empty($error)) {
        if (empty($passwordUpdate)) {
            $query = "UPDATE Staff SET Username = ?, email = ?, Phonenumber = ?, address = ?, profile = ? WHERE StaffID = ?";
            $stmt = $connect->prepare($query);
            $stmt->bind_param("ssssss", $name, $email, $phone, $address, $profileImage, $staffID);
        } else {
            $query = "UPDATE Staff SET Username = ?, email = ?, Phonenumber = ?, address = ?, profile = ?, password = ? WHERE StaffID = ?";
            $stmt = $connect->prepare($query);
            $stmt->bind_param("sssssss", $name, $email, $phone, $address, $profileImage, $newPassword, $staffID);
        }
        
        if ($stmt->execute()) {
            $success = "Profile updated successfully!";
            $_SESSION['Username'] = $name;
        } else {
            $error = "Error updating profile: " . $connect->error;
        }
    }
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
    <link rel="stylesheet" href="adminCSS.css">
    <title>Admin Profile</title>
   
</head>
<body class="admin-profile-body">
    <div class="admin-profile-container">
        <div class="admin-profile-header">
            <img src="<?php echo htmlspecialchars($profileImage); ?>" alt="Profile Image" class="admin-profile-image">
            <div class="admin-profile-info">
                <h2><?php echo htmlspecialchars($name); ?></h2>
                <p><?php echo htmlspecialchars($role); ?></p>
                <p>Staff ID: <?php echo htmlspecialchars($staffID); ?></p>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="admin-profile-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="admin-profile-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form action="" method="post" enctype="multipart/form-data">
            <div class="admin-profile-form-group">
                <label for="username" class="admin-profile-label">Username</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($name); ?>" class="admin-profile-input" required>
            </div>

            <div class="admin-profile-form-group">
                <label for="email" class="admin-profile-label">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" class="admin-profile-input" required>
            </div>

            <div class="admin-profile-form-group">
                <label for="phone" class="admin-profile-label">Phone Number</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" class="admin-profile-input" required>
            </div>

            <div class="admin-profile-form-group">
                <label for="address" class="admin-profile-label">Address</label>
                <textarea id="address" name="address" class="admin-profile-textarea" required><?php echo htmlspecialchars($address); ?></textarea>
            </div>

            <div class="admin-profile-form-group">
                <label for="role" class="admin-profile-label">Role</label>
                <input type="text" id="role" value="<?php echo htmlspecialchars($role); ?>" class="admin-profile-input admin-profile-role-input" disabled>
                <span class="admin-profile-small-text">Role cannot be changed</span>
            </div>

            <div class="admin-profile-form-group">
                <label for="profile_image" class="admin-profile-label">Profile Image</label>
                <input type="file" id="profile_image" name="profile_image" class="admin-profile-input" accept="image/*">
            </div>

            <div class="admin-profile-form-group">
                <label for="new_password" class="admin-profile-label">New Password (leave blank to keep current)</label>
                <input type="password" id="new_password" name="new_password" class="admin-profile-input">
            </div>

            <div class="admin-profile-form-group">
                <label for="confirm_password" class="admin-profile-label">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="admin-profile-input">
            </div>

            <button type="submit" class="admin-profile-btn">Update Profile</button>
        </form>

        <a href="dashboard.php" class="admin-profile-nav-container">
            <span class="admin-profile-nav-link">Back to Dashboard</span>
        </a>
    </div>
</body>
</html>