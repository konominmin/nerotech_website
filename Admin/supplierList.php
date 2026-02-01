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
            $lastID = $row[$column]; // Get last ID
            $num = (int)substr($lastID, strlen($prefix)) + 1; // Extract number and increment
        } else {
            $num = 1; // Start from 1 if no records exist
        }
    
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT); // Format to PT-0001
    }
    if(isset($_POST['btnsave'])){
        $username = $_POST['txtsupplier'];
        $email = $_POST['txtemail'];
        $address = $_POST['txtaddress'];
        $phonenumber = $_POST['txtphone'];
        $companyname = $_POST['txtCompany'];
        $description = $_POST['txtDS'];
            // Check if the email already exists
            $checkadmin = "SELECT * FROM Supplier WHERE email='$email'";
            $resultsupplier = mysqli_query($connect, $checkadmin);
    
            if (mysqli_num_rows($resultsupplier) > 0) {
                echo "<script>alert('Supplierz email already exists! Try Again'); window.location='supplierList.php';</script>";
            } else {
               
                $adminID = generateAutoID("Supplier", "SupplierID", "SL-", $connect);
    
                $insertadmin = "INSERT INTO Supplier (SupplierID,Suppliername, email, Phonenumber,Companyname, Description, address) 
                                VALUES ('$adminID','$username', '$email', '$phonenumber','$companyname' ,'$description', '$address')";
    
                if (mysqli_query($connect, $insertadmin)) {
                    echo "<script>alert('Supplier Register success! ID: $adminID'); window.location='supplierList.php';</script>";
                } else {
                    echo "<script>alert('Error in registration. Please try again.'); window.location='supplierList.php';</script>";
                }
            }
        }
        
    
    
    if (isset($_GET['ctID'])) {
        $upcamtypeid = mysqli_real_escape_string($connect, $_GET['ctID']);
        $showquery = "SELECT * FROM Supplier WHERE SupplierID='$upcamtypeid'";
        $result = mysqli_query($connect, $showquery);
    
        if (!$result) {
            die("Query Failed: " . mysqli_error($connect));
        }
    
        $arr = mysqli_fetch_array($result);
    
        if (!$arr) {
            die("No results found for Product  ID: " . $upcamtypeid);
        }
    }
    if(isset($_POST['btnupdate']))
    {
        $PID = $_POST['txtsupplierid'];
        $Ptype = $_POST['txtupsname'];
        $brand = $_POST['txtupemail'];
        $CS = $_POST['txtupPN'];
        $RT = $_POST['txtupCompany'];
        $Price = $_POST['txtupDes'];
        $PtypeID = $_POST['txtupaddress'];
   
    
        $updatequery = "UPDATE Supplier SET 
            Suppliername='$Ptype',
            email='$brand',
            Phonenumber='$CS',
            Companyname='$RT',
            Description='$Price',
            address='$PtypeID'
            WHERE SupplierID='$PID'";
    
        $updateResult = mysqli_query($connect, $updatequery);
    
        if($updateResult)
        {
            echo "<script>window.alert('Update supplierList Success');</script>"; 
            echo "<script>window.location='supplierList.php';</script>"; 
        }
        else
        {
            echo "<script>window.alert('Update supplierList  failed');</script>"; 
            echo "<script>window.location='supplierList.php';</script>"; 
        }
    }
    
    if (isset($_GET['ctID']) && isset($_GET['action']) && $_GET['action'] == 'delete') {
        $ctID = mysqli_real_escape_string($connect, $_GET['ctID']);
        $deleteQuery = "DELETE FROM Supplier WHERE SupplierID='$ctID'";
        $deleteResult = mysqli_query($connect, $deleteQuery);
        
        if ($deleteResult) {
            echo "<script>window.alert('Product  Deleted');</script>";
        } else {
            echo "<script>window.alert('Failed to Delete Product ');</script>";
        }
        echo "<script>window.location='supplierList.php';</script>";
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
    <title>Supplier</title>
</head>
<body>
<?php include('AdminNAV.php'); ?>
<div class="MainPage">
    <h1 class="Header">Supplier List</h1>
    <div class="searchandadd">
        <!-- Search Bar -->
        <form action="supplierList.php" method="POST" class="searchform">
            <input type="text" name="txtsearch" placeholder="Enter Product Type">
            <input type="submit" name="btnSearch" value="Search">
            <input type="button" id="addNewBtn"  class="addnew" value="Add New Type">
        </form>

        <!-- Add New Button -->
        
    </div>
    <div id="popupForm" class="popupform">
    <label for="" class="popupbtn" title="close">&times;</label>
    <h2>New Supplier </h2>
            <form action="supplierList.php" method="POST" enctype="multipart/form-data">
            <div class="camlabel">
                     <label> Suppliername </label>
                     <input type="text" name="txtsupplier" required>
                     </div>
                     <div class="camlabel">
                     <label> email</label>
                     <input type="email" name="txtemail" id="reg-email"required>
                    </div>
                    <div class="camlabel">
                     <label> Phonenumber</label>
                     <input type="text" name="txtphone" required>
                    </div>
                    <div class="camlabel">
                     <label> Companyname</label>
                     <input type="text" name="txtCompany" required>
                    </div>
                    <div class="camlabel">
                     <label> address</label>
                     <input type="text" name="txtaddress" required>
                    </div>                   
                    <div class="camlabel">
                     <label> Description</label>
                     <input type="text" name="txtDS" required>
                    </div>
                   
                     <div class="formbtn">
                    <input type="submit" class="buttom" name="btnsave" value="Save">
                    </div>
                    <div class="formbtn">
                    <input type="reset" name="btnclear" value="Clear">
                 </div>
            </form>
                
    </div>

    <div id="updatepopupForm" class="updatepopupform" style="display: <?php echo isset($_GET['ctID']) ? 'block' : 'none'; ?>">
    <span class="updatepopupbtn" title="close">&times;</span>
    <h2>Update Supplier </h2>
    <form action="supplierList.php" method="POST" enctype="multipart/form-data">
        <div class="camlabel">
            <label>Supplier  ID</label>
            <input type="text" name="txtsupplierid" value="<?php echo isset($arr['SupplierID']) ? $arr['SupplierID'] : ''; ?>" required readonly>
        </div>
        <div class="camlabel">
            <label>Suppliername </label>
            <input type="text" name="txtupsname" value="<?php echo isset($arr['Suppliername']) ? $arr['Suppliername'] : ''; ?>" required> </div>
        <div class="camlabel">
            <label>email </label>
            <input type="email" name="txtupemail" value="<?php echo isset($arr['email']) ? $arr['email'] : ''; ?>" required> </div>
      
        <div class="camlabel">
            <label>Phonenumber</label>
            <input type="text" name="txtupPN" value="<?php echo isset($arr['Phonenumber']) ? $arr['Phonenumber'] : ''; ?>" required></div>
        <div class="camlabel">
            <label>Companyname</label>
            <input type="text" name="txtupCompany" value="<?php echo isset($arr['Companyname']) ? $arr['Companyname'] : ''; ?>" required>
        </div>
        <div class="camlabel">
            <label>Description</label>
            <input type="text" name="txtupDes" value="<?php echo isset($arr['Description']) ? $arr['Description'] : ''; ?>" required>
        </div>
        <div class="camlabel">
            <label>Address</label>
            <input type="text" name="txtupaddress" value="<?php echo isset($arr['address']) ? $arr['address'] : ''; ?>" required>
        </div>
        <div class="formbtn">
            <input type="submit" class="buttom" name="btnupdate" value="Save">
        </div>
        <div class="formbtn">
            <input type="reset" name="btnclear" value="Clear">
        </div>
    </form>
</div>
    <h3>Supplier List</h3>
    <form action="supplierList.php" method="$_POST" class="camdatatable">
        <table class="camtable">
            <tr>
                <th>SupplierID</th>
                <th>Suppliername </th>
                <th>Email </th>
                <th>Phonenumber </th>
                <th>Companyname </th>
                <th>Address</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
             <?php 
              if(isset($_POST['btnSearch']))
              {
                  $searchData=$_POST['txtsearch'];
                  $searchquery="SELECT * from Supplier  where Suppliername like '%$searchData%'";
                  $searchresult=mysqli_query($connect,$searchquery);
                  $count1=mysqli_num_rows($searchresult);
                  for($i=0;$i<$count1;$i++)
                  {
                      $agr=mysqli_fetch_array($searchresult);
                      $ctid=$agr['SupplierID'];
                      $ctname=$agr['Suppliername'];
                      $ctbrand=$agr['email'];
                      $ctimage=$agr['Phonenumber'];
                      $ctrype=$agr['Companyname'];
                      $ctCS=$agr['address'];
                      $ctRT=$agr['Description'];
                      echo "<tr>";
                      echo "<td>$ctid</td>";
                      echo "<td>$ctname</td>";
                      echo "<td><p>$ctbrand</p></td>";
                      echo"<td>$ctimage/td>";
                      echo "<td>$ctrype</td>";
                      echo "<td>$ctCS </td>";
                      echo "<td>$ctRT</td>";
                      echo "<td>
                              <a href='supplierList.php?ctID=$ctid' name='btnEdit'>Edit</a> |
                      <a href='supplierList.php?ctID=$ctid&action=delete' name='btndelete' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
                            </td>"; 
                      echo "</tr>";
                  }
                 }
                 else{
             $showquery = "SELECT * from Supplier ";
             $showdata = mysqli_query($connect, $showquery);
             $count = mysqli_num_rows($showdata);
 
             for ($i = 0; $i < $count; $i++) {
                 $aee = mysqli_fetch_array($showdata);
                 $ctid = $aee['SupplierID'];
                 $ctname = $aee['Suppliername'];
                 $ctbrand = $aee['email'];
                 $ctimage = $aee['Phonenumber'];
                 $ctrype = $aee['Companyname'];
                 $ctCS = $aee['address'];
                 $ctRT = $aee['Description'];
                 echo "<tr>";
                 echo "<td>$ctid</td>";
                 echo "<td>$ctname</td>";
                 echo "<td><p>$ctbrand</p></td>";
                 echo"<td>$ctimage</td>";
                 echo "<td>$ctrype</td>";
                 echo "<td>$ctCS </td>";
                 echo "<td>$ctRT</td>";
                 echo "<td>
                         <a href='supplierList.php?ctID=$ctid' name='btnEdit'>Edit</a> |
                 <a href='supplierList.php?ctID=$ctid&action=delete' name='btndelete' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
                       </td>"; 
                 echo "</tr>";
             }
            }
             ?>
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
