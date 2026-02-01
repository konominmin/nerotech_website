<?php
session_start();
include('dbconnect.php');

if (!isset($_SESSION['ADMINID'])) {
    echo "<script>
            alert('Login Again');
            window.location.href='index.php';
          </script>";
    exit();
}
else
{
    function generateAutoID($table, $column, $prefix, $connect) {
        // Get last inserted ID
        $query = "SELECT $column FROM $table WHERE $column LIKE '$prefix%' ORDER BY $column DESC LIMIT 1";
        $result = mysqli_query($connect, $query);
    
        if (!$result) {
            die("Error fetching last ID: " . mysqli_error($connect));
        }
    
        if ($row = mysqli_fetch_assoc($result)) {
            $lastID = $row[$column];
            $num = (int)substr($lastID, strlen($prefix)) + 1;
        } else {
            $num = 1;
        }
    
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    if(isset($_POST['btnsave'])){
        $username = $_POST['txtUsername'];
        $email = $_POST['txtEmail'];
        $phone = $_POST['txtPhone'];
        $role = $_POST['cbbRole'];
        $password = password_hash($_POST['txtPassword'], PASSWORD_DEFAULT);
        $address = $_POST['txtAddress'];
        
        $default_avatar = "image/component-solid-48.png";
        $profile = $_FILES['txtprofile']['name'];
        $folder = "image/";
        $path = $folder . $profile;

        if (!empty($profile)) {
            $copy = copy($_FILES['txtprofile']['tmp_name'], $path);
            if (!$copy) {
                echo "<p>Cannot upload profile image!</p>";
                exit();
            }
        } else {
            $path = $default_avatar;
        }
        
        $checkemail = "SELECT * FROM Staff WHERE email='$email'";
        $resultemail = mysqli_query($connect, $checkemail);
        $row = mysqli_num_rows($resultemail);

        if ($row > 0) {
            echo "<script>alert('Email already exists! Try Again');</script>";
            echo "<script>window.location='staffrolemange.php';</script>";
            exit();
        } else {
            $staffID = generateAutoID("Staff", "StaffID", "ST-", $connect);
            $insertquery = "INSERT INTO Staff (StaffID, profile, Username, email, Phonenumber, role, password, address) 
                            VALUES ('$staffID', '$path', '$username', '$email', '$phone', '$role', '$password', '$address')";
            $query = mysqli_query($connect, $insertquery);
            
            if($query) {
                echo "<script>window.alert('Staff Saved')</script>";
                echo "<script>window.location='staffrolemange.php'</script>";
            } else {
                echo "<script>window.alert('Staff Save Error')</script>";
                echo "<script>window.location='staffrolemange.php'</script>";
            }
        }
    }

    if (isset($_GET['stID'])) {
        $upstaffid = mysqli_real_escape_string($connect, $_GET['stID']);
        $showquery = "SELECT * FROM Staff WHERE StaffID='$upstaffid'";
        $result = mysqli_query($connect, $showquery);
    
        if (!$result) {
            die("Query Failed: " . mysqli_error($connect));
        }
    
        $arr = mysqli_fetch_array($result);
    
        if (!$arr) {
            die("No results found for Staff ID: " . $upstaffid);
        }
    }

    if(isset($_POST['btnupdate'])) {
        $staffID = $_POST['txtstaffid'];
        $username = $_POST['txtupUsername'];
        $email = $_POST['txtupEmail'];
        $phone = $_POST['txtupPhone'];
        $role = $_POST['txtupRole'];
        $address = $_POST['txtupAddress'];
        
        $default_avatar = "image/component-solid-48.png";
        $folder = "image/";
        
        if (isset($_FILES['txtsicon']) && $_FILES['txtsicon']['error'] == 0) {
            $profile = $_FILES['txtsicon']['name'];
            $path = $folder . basename($profile);
    
            if (move_uploaded_file($_FILES['txtsicon']['tmp_name'], $path)) {
                $final_path = $path;
            } else {
                echo "<p>Cannot upload profile image!</p>";
                exit();
            }
        } else {
            $final_path = $arr['profile'];
        }
    
        $updatequery = "UPDATE Staff SET 
                        Username='$username',
                        email='$email',
                        Phonenumber='$phone',
                        role='$role',
                        address='$address',
                        profile='$final_path' 
                        WHERE StaffID='$staffID'";
    
        $updateResult = mysqli_query($connect, $updatequery);
    
        if($updateResult) {
            echo "<script>window.alert('Update Staff Success');</script>"; 
            echo "<script>window.location='staffrolemange.php';</script>"; 
        } else {
            echo "<script>window.alert('Update Staff failed');</script>"; 
            echo "<script>window.location='staffrolemange.php';</script>"; 
        }
    }
    
    if (isset($_GET['stID']) && isset($_GET['action']) && $_GET['action'] == 'delete') {
        $stID = mysqli_real_escape_string($connect, $_GET['stID']);
        $deleteQuery = "DELETE FROM Staff WHERE StaffID='$stID'";
        $deleteResult = mysqli_query($connect, $deleteQuery);
        
        if ($deleteResult) {
            echo "<script>window.alert('Staff Deleted');</script>";
        } else {
            echo "<script>window.alert('Failed to Delete Staff');</script>";
        }
        echo "<script>window.location='staffrolemange.php';</script>";
        exit();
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
    <title>Staff Management</title>
</head>
<body>
<?php include('AdminNAV.php'); ?>
<div class="MainPage">
    <h1 class="Header">Staff List</h1>
    <div class="searchandadd">
        <!-- Search Bar -->
        <form action="staffrolemange.php" method="POST" class="searchform">
            <input type="text" name="txtsearch" placeholder="Enter Staff Name">
            <input type="submit" name="btnSearch" value="Search">
            <input type="button" id="addNewBtn" class="addnew" value="Add New Staff">
        </form>
    </div>
    
    <div id="popupForm" class="popupform">
        <label for="" class="popupbtn" title="close">&times;</label>
        <h2>New Staff</h2>
        <form action="staffrolemange.php" method="POST" enctype="multipart/form-data">
            <div class="camlabel">
                <label>Username</label>
                <input type="text" name="txtUsername" required>
            </div>
            <div class="camlabel">
                <label>Email</label>
                <input type="email" name="txtEmail" required>
            </div>
            <div class="camlabel">
                <label>Phone Number</label>
                <input type="text" name="txtPhone" required>
            </div>
            <div class="camlabel">
                <label>Role</label>
                <select name="cbbRole" class="mediaselect" required>
                    <option value="Manager">Manager</option>
                    <option value="Assitant Manager">Assistant Manager</option>
                    <option value="Sale Leader">Sale Leader</option>
                    <option value="Technical Leader">Technical Leader</option>
                    <option value="Sale Staff">Sale Staff</option>
                    <option value="Technical Staff">Technical Staff</option>
                    <option value="Intenship">Internship</option>
                    <option value="Unrole">Unrole</option>
                </select>
            </div>
            <div class="camlabel">
                <label>Password</label>
                <input type="password" name="txtPassword" required>
            </div>
            <div class="camlabel">
                <label>Address</label>
                <input type="text" name="txtAddress" required>
            </div>
            <div class="camlabel">
                <label>Profile Image</label>
                <div class="preview-section">
                    <img alt="Preview image" id="txtprofile" src="image/component-solid-48.png">
                </div>
                <div>
                    <input accept="image/*" id="fileInput" name="txtprofile" onchange="previewImage(event)" type="file">
                </div>
            </div>
            <div class="formbtn">
                <input type="submit" class="buttom" name="btnsave" value="Save">
            </div>
            <div class="formbtn">
                <input type="reset" name="btnclear" value="Clear">
            </div>
        </form>
    </div>
    
    <div id="updatepopupForm" class="updatepopupform" style="display: <?php echo isset($_GET['stID']) ? 'block' : 'none'; ?>">
        <span class="updatepopupbtn" title="close">&times;</span>
        <h2>Update Staff</h2>
        <form action="staffrolemange.php" method="POST" enctype="multipart/form-data">
            <div class="camlabel">
                <label>Staff ID</label>
                <input type="text" name="txtstaffid" value="<?php echo isset($arr['StaffID']) ? $arr['StaffID'] : ''; ?>" required readonly>
            </div>
            <div class="camlabel">
                <label>Username</label>
                <input type="text" name="txtupUsername" value="<?php echo isset($arr['Username']) ? $arr['Username'] : ''; ?>" required>
            </div>
            <div class="camlabel">
                <label>Email</label>
                <input type="email" name="txtupEmail" value="<?php echo isset($arr['email']) ? $arr['email'] : ''; ?>" required>
            </div>
            <div class="camlabel">
                <label>Phone Number</label>
                <input type="text" name="txtupPhone" value="<?php echo isset($arr['Phonenumber']) ? $arr['Phonenumber'] : ''; ?>" required>
            </div>
            <div class="camlabel">
                <label>Role</label>
                <select name="txtupRole" class="mediaselect" required>
                    <option value="Manager" <?php echo (isset($arr['role']) && $arr['role'] == 'Manager' ? 'selected' : ''); ?>>Manager</option>
                    <option value="Assitant Manager" <?php echo (isset($arr['role']) && $arr['role'] == 'Assitant Manager' ? 'selected' : ''); ?>>Assistant Manager</option>
                    <option value="Sale Leader" <?php echo (isset($arr['role']) && $arr['role'] == 'Sale Leader' ? 'selected' : ''); ?>>Sale Leader</option>
                    <option value="Technical Leader" <?php echo (isset($arr['role']) && $arr['role'] == 'Technical Leader' ? 'selected' : ''); ?>>Technical Leader</option>
                    <option value="Sale Staff" <?php echo (isset($arr['role']) && $arr['role'] == 'Sale Staff' ? 'selected' : ''); ?>>Sale Staff</option>
                    <option value="Technical Staff" <?php echo (isset($arr['role']) && $arr['role'] == 'Technical Staff' ? 'selected' : ''); ?>>Technical Staff</option>
                    <option value="Intenship" <?php echo (isset($arr['role']) && $arr['role'] == 'Intenship' ? 'selected' : ''); ?>>Internship</option>
                    <option value="Unrole" <?php echo (isset($arr['role']) && $arr['role'] == 'Unrole' ? 'selected' : ''); ?>>Unrole</option>
                </select>
            </div>
            <div class="camlabel">
                <label>Address</label>
                <input type="text" name="txtupAddress" value="<?php echo isset($arr['address']) ? $arr['address'] : ''; ?>" required>
            </div>
            <div class="camlabel">
                <label>Profile Image</label>
                <div class="preview-section">
                    <img src="<?php echo isset($arr['profile']) ? $arr['profile'] : ''; ?>" id="outpoticon" onchange="loadFile1(event)">
                </div>
                <input type="file" name="txtsicon" onchange="loadFile1(event)">
                <script>
                    var loadFile1=function(event) {
                        var img=document.getElementById('outpoticon');
                        img.src = URL.createObjectURL(event.target.files[0]);
                    }
                </script>
            </div>
            <div class="formbtn">
                <input type="submit" class="buttom" name="btnupdate" value="Save">
            </div>
            <div class="formbtn">
                <input type="reset" name="btnclear" value="Clear">
            </div>
        </form>
    </div>
    
    <h3>Staff List</h3>
    <form action="staffrolemange.php" method="POST" class="camdatatable">
        <table class="camtable">
            <tr>
                <th>Staff ID</th>
                <th>Profile</th>
                <th>Username</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
            <?php 
            if(isset($_POST['btnSearch'])) {
                $searchData = $_POST['txtsearch'];
                $searchquery = "SELECT * FROM Staff WHERE Username LIKE '%$searchData%'";
                $searchresult = mysqli_query($connect, $searchquery);
                $count1 = mysqli_num_rows($searchresult);
                
                for($i=0; $i<$count1; $i++) {
                    $agr = mysqli_fetch_array($searchresult);
                    $stid = $agr['StaffID'];
                    $stprofile = $agr['profile'];
                    $stusername = $agr['Username'];
                    $stemail = $agr['email'];
                    $stphone = $agr['Phonenumber'];
                    $strole = $agr['role'];
                    $staddress = $agr['address'];
                    
                    echo "<tr>";
                    echo "<td>$stid</td>";
                    echo "<td><img src='$stprofile' alt='Profile' style='margin-left: 40px;width: 70px;height: 70px;'></td>";
                    echo "<td>$stusername</td>";
                    echo "<td>$stemail</td>";
                    echo "<td>$stphone</td>";
                    echo "<td>$strole</td>";
                    echo "<td>$staddress</td>";
                    echo "<td>
                            <a href='staffrolemange.php?stID=$stid' name='btnEdit'>Edit</a> |
                            <a href='staffrolemange.php?stID=$stid&action=delete' name='btndelete' onclick=\"return confirm('Are you sure you want to delete this staff?');\">Delete</a>
                          </td>"; 
                    echo "</tr>";
                }
            } else {
                $showquery = "SELECT * FROM Staff";
                $showdata = mysqli_query($connect, $showquery);
                $count = mysqli_num_rows($showdata);
                
                for ($i = 0; $i < $count; $i++) {
                    $aee = mysqli_fetch_array($showdata);
                    $stid = $aee['StaffID'];
                    $stprofile = $aee['profile'];
                    $stusername = $aee['Username'];
                    $stemail = $aee['email'];
                    $stphone = $aee['Phonenumber'];
                    $strole = $aee['role'];
                    $staddress = $aee['address'];
                    
                    echo "<tr>";
                    echo "<td>$stid</td>";
                    echo "<td><img src='$stprofile' alt='Profile' style='margin-left: 40px;width: 70px;height: 70px;'></td>";
                    echo "<td>$stusername</td>";
                    echo "<td>$stemail</td>";
                    echo "<td>$stphone</td>";
                    echo "<td>$strole</td>";
                    echo "<td>$staddress</td>";
                    echo "<td>
                            <a href='staffrolemange.php?stID=$stid' name='btnEdit'>Edit</a> |
                            <a href='staffrolemange.php?stID=$stid&action=delete' name='btndelete' onclick=\"return confirm('Are you sure you want to delete this staff?');\">Delete</a>
                          </td>"; 
                    echo "</tr>";
                }
            }
            ?>
        </table>
    </form>
</div>

<script>
    document.getElementById("addNewBtn").onclick = function() {
        document.getElementById("popupForm").style.display = "block";
    }

    document.querySelector(".popupbtn").onclick = function() {
        document.getElementById("popupForm").style.display = "none";
    }

    window.onclick = function(event) {
        let popup = document.getElementById("popupForm");
        if (event.target === popup) {
            popup.style.display = "none";
        }
    }
    
    document.addEventListener("DOMContentLoaded", function() {
        const editLinks = document.querySelectorAll('a[name="btnEdit"]');
        const updatePopupForm = document.querySelector('.updatepopupform');
        const closeButton = document.querySelector('.updatepopupbtn');
      
        editLinks.forEach(link => {
            link.addEventListener('click', function(event) {
                event.preventDefault(); 
                const href = this.getAttribute('href');
                window.location.href = href;  
            });
        });

        closeButton.addEventListener('click', function() {
            updatePopupForm.style.display = 'none';
        });
    });
    
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('txtprofile');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
</body>
</html>