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
        $Ptype = $_POST['txtProduct'];
        $brand = $_POST['txtbrand'];
        $CS = $_POST['txtCS'];
        $RT = $_POST['txtRT'];
        $Price = $_POST['txtPrice'];
    
        // Correctly get the selected Product Type ID
        $PtypeID = $_POST['txtPtypeID'];  
    
        // Default image setup
        $default_avatar = "image/component-solid-48.png";
        $icon = $_FILES['txtprofile']['name'];
        $folder = "image/";
        $path = $folder . $icon;
    
        if (!empty($icon)) {
            $copy = copy($_FILES['txtprofile']['tmp_name'], $path);
            if (!$copy) {
                echo "<p>Cannot upload Icon!</p>";
                exit();
            }
        } else {
            $path = $default_avatar;
        }
    
        // Check if the product already exists
        $checkadminname = "SELECT * FROM item WHERE Name='$Ptype'";
        $resultadminame = mysqli_query($connect, $checkadminname);
        $row = mysqli_num_rows($resultadminame);
    
        if ($row > 0) {
            echo "<script>alert('Product already exists! Try Again');</script>";
            echo "<script>window.location='Other.php';</script>";
            exit();
        } else {
            // Generate Product ID
            $productID = generateAutoID("item", "ItemId", "P-", $connect);
    
            // Insert query with correct values
            $insertquery = "INSERT INTO item (ItemId, ItemtypeId, Name, Itemimage, Brand, Description, RemainingItems, Price)
                            VALUES ('$productID', '$PtypeID', '$Ptype', '$path', '$brand', '$CS', '$RT', '$Price')";
    
            $query = mysqli_query($connect, $insertquery);
    
            if ($query) {
                echo "<script>window.alert('Product Saved')</script>";
                echo "<script>window.location='Other.php'</script>";
            } else {
                echo "<script>window.alert('Product Save Error: " . mysqli_error($connect) . "')</script>";
            }
        }
    }
    
    if (isset($_GET['ctID'])) {
        $upcamtypeid = mysqli_real_escape_string($connect, $_GET['ctID']);
        $showquery = "SELECT * FROM item WHERE ItemId='$upcamtypeid'";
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
        $PID = $_POST['txtproducteid'];
        $Ptype = $_POST['txtupproduct'];
        $brand = $_POST['txtupbrand'];
        $CS = $_POST['txtupCS'];
        $RT = $_POST['txtupRT'];
        $Price = $_POST['txtupPrice'];
        $PtypeID = $_POST['cobbmedia'];        
        $default_avatar = "image/component-solid-48.png";
        $folder = "image/";
        
        // Check if a file was uploaded
        if (isset($_FILES['txtsicon']) && $_FILES['txtsicon']['error'] == 0) {
            $icon = $_FILES['txtsicon']['name'];
            $path = $folder . basename($icon);
    
            // Move the uploaded file
            if (move_uploaded_file($_FILES['txtsicon']['tmp_name'], $path)) {
                $final_path = $path;
            } else {
                echo "<p>Cannot upload Icon!</p>";
                exit();
            }
        } else {
            $final_path = $default_avatar;
        }
    
        // Corrected SQL Query (Added missing comma)
        $updatequery = "UPDATE item SET 
            ItemtypeId='$PtypeID',
            Name='$Ptype',
            Itemimage='$final_path',
            Brand='$brand',
            Description='$CS',
            RemainingItems='$RT',
            Price='$Price' 
            WHERE ItemId='$PID'";
    
        $updateResult = mysqli_query($connect, $updatequery);
    
        if($updateResult)
        {
            echo "<script>window.alert('Update Product Success');</script>"; 
            echo "<script>window.location='Other.php';</script>"; 
        }
        else
        {
            echo "<script>window.alert('Update Product Type failed');</script>"; 
            echo "<script>window.location='Other.php';</script>"; 
        }
    }
    
    if (isset($_GET['ctID']) && isset($_GET['action']) && $_GET['action'] == 'delete') {
        $ctID = mysqli_real_escape_string($connect, $_GET['ctID']);
        
        // Start transaction for atomic operations
        mysqli_begin_transaction($connect);
        
        try {
            // Delete from all related tables
            $tables = ['orderdetail', 'Prebuilddetail', 'resupplyetail'];
            foreach ($tables as $table) {
                $deleteQuery = "DELETE FROM $table WHERE itemid='$ctID'";
                if (!mysqli_query($connect, $deleteQuery)) {
                    throw new Exception("Failed to delete from $table: " . mysqli_error($connect));
                }
            }
            
            // Delete main item
            $deleteItem = "DELETE FROM item WHERE ItemId='$ctID'";
            if (!mysqli_query($connect, $deleteItem)) {
                throw new Exception("Item deletion failed: " . mysqli_error($connect));
            }
            
            // Commit transaction if all successful
            mysqli_commit($connect);
            echo "<script>
                window.alert('Product and all related data deleted successfully');
                window.location='CPU.php';
            </script>";
            
        } catch (Exception $e) {
            // Rollback on any error
            mysqli_rollback($connect);
            echo "<script>
                window.alert('Deletion failed: " . addslashes($e->getMessage()) . "');
                window.location='CPU.php';
            </script>";
        }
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
    <title>Other</title>
</head>
<body>
<?php include('AdminNAV.php'); ?>
<div class="MainPage">
    <h1 class="Header">Other List</h1>
    <div class="searchandadd">
        <!-- Search Bar -->
        <form action="Other.php" method="POST" class="searchform">
            <input type="text" name="txtsearch" placeholder="Enter Product ">
            <input type="submit" name="btnSearch" value="Search">
            <input type="button" id="addNewBtn"  class="addnew" value="Add New Item">
        </form>

        <!-- Add New Button -->
        
    </div>
    <div id="popupForm" class="popupform">
    <label for="" class="popupbtn" title="close">&times;</label>
    <h2>New Product </h2>
            <form action="Other.php" method="POST" enctype="multipart/form-data">
            <div class="camlabel">
                     <label> Product </label>
                     <input type="text" name="txtProduct" required>
                     </div>
                     <div class="camlabel">
                     <label> Brand</label>
                     <input type="text" name="txtbrand" required>
                    </div>
                    <div class="camlabel">
                     <label> Productimage</label>
                     <div class="preview-section">
    <img alt="Preview image" id="txtprofile" src="image/component-solid-48.png" > 
   </div>        

    <div >        <input accept="image/*" id="fileInput" name="txtprofile" onchange="previewImage(event)" type="file" required> 
                    </div>
            
                    <div class="camlabel">
                    <label> Product Type</label>
<select name="txtPtypeID" class="mediaselect">
    <?php
    $smquery = "SELECT * FROM itemtype WHERE ItemtypeId IN ('PT-0008', 'PT-0011')";
    $smresult = mysqli_query($connect, $smquery);

    while ($smdata = mysqli_fetch_array($smresult)) {
        $mid = $smdata['ItemtypeId'];
        $medianame = $smdata['ItemType'];
        $selected = (isset($_POST['txtPtypeID']) && $mid == $_POST['txtPtypeID']) ? 'selected' : '';
        echo "<option value='$mid' $selected>$medianame</option>";
    }
    ?>
</select>
    
                    </div>
                    <div class="camlabel">
                     <label> Description</label>
                     <input type="text" name="txtCS" required>
                    </div>
                    <div class="camlabel">
                     <label> RemainingItems</label>
                     <input type="text" name="txtRT" required>
                    </div>
                    <div class="camlabel">
                     <label> Price</label>
                     <input type="text" name="txtPrice " required>
                    </div>
                     <div class="formbtn">
                    <input type="submit" class="buttom" name="btnsave" value="Save">
                    </div>
                    <div class="formbtn">
                    <input type="reset" name="btnclear" value="Clear">
                 </div>
            </form>
                
    </div>
    </div>

    <div id="updatepopupForm" class="updatepopupform" style="display: <?php echo isset($_GET['ctID']) ? 'block' : 'none'; ?>">
    <span class="updatepopupbtn" title="close">&times;</span>
    <h2>Update Product </h2>
    <form action="Other.php" method="POST" enctype="multipart/form-data">
        <div class="camlabel">
            <label>Product  ID</label>
            <input type="text" name="txtproducteid" value="<?php echo isset($arr['ItemId']) ? $arr['ItemId'] : ''; ?>" required readonly>
        </div>
        <div class="camlabel">
            <label>Product </label>
            <input type="text" name="txtupproduct" value="<?php echo isset($arr['Name']) ? $arr['Name'] : ''; ?>" required> </div>
        <div class="camlabel">
            <label>Brand </label>
            <input type="text" name="txtupbrand" value="<?php echo isset($arr['Brand']) ? $arr['Brand'] : ''; ?>" required> </div>
        <div class="camlabel">
            <label>Productimage</label>
            <div class="preview-section">
            <img src="<?php echo isset($arr['Itemimage']) ? $arr['Itemimage'] : ''; ?>" id="outpoticon" onchange="loadFile1(event)"></p> </div>
            <input type="file" name="txtsicon" onchange="loadFile1(event)" required>
            <script>
            var loadFile1=function(event)
            {
            var img=document.getElementById('outpoticon');
            img.src = URL.createObjectURL(event.target.files[0]);
            }
            </script>
        </div>
       
        <div class="camlabel">
            <label>Product Type</label>
            <select name="cobbmedia" class="mediaselect">
            <?php
            $smquery = "SELECT * FROM itemtype where ItemtypeId IN ('PT-0008', 'PT-0011') ";
            $smresult = mysqli_query($connect, $smquery);
            while ($smdata = mysqli_fetch_array($smresult)) {
                $mid = $smdata['ItemtypeId'];
                $medianame = $smdata['ItemType'];
                $selected = ($mid == $arr['ItemtypeId']) ? 'selected' : '';
                echo "<option value='$mid' $selected>$medianame</option>";
            }
            ?>
        </select>
        </div>
        <div class="camlabel">
            <label>Description</label>
            <input type="text" name="txtupCS" value="<?php echo isset($arr['Description']) ? $arr['Description'] : ''; ?>" required></div>
        <div class="camlabel">
            <label>RemainingItems</label>
            <input type="text" name="txtupRT" value="<?php echo isset($arr['RemainingItems']) ? $arr['RemainingItems'] : ''; ?>" required>
        </div>
        <div class="camlabel">
            <label>Price</label>
            <input type="number" name="txtupPrice" value="<?php echo isset($arr['Price']) ? $arr['Price'] : ''; ?>" required>
        </div>
        <div class="formbtn">
            <input type="submit" class="buttom" name="btnupdate" value="Save">
        </div>
        <div class="formbtn">
            <input type="reset" name="btnclear" value="Clear">
        </div>
    </form>
</div>
    <h3>Other List</h3>
    <form action="Other.php" method="$_POST" class="camdatatable">
        <table class="camtable">
            <tr>
                <th>ProductID</th>
                <th>Product </th>
                <th>Brand </th>
                <th>Productimage </th>
                <th>ProductType </th>
                <th>Description</th>
                <th>RemainingItems</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
             <?php 
              if(isset($_POST['btnSearch']))
              {
                  $searchData=$_POST['txtsearch'];
                  $searchquery="SELECT i.ItemId,i.Name,i.Brand,i.Itemimage,it.ItemType,i.Description,i.RemainingItems,i.Price FROM item i
             INNER JOIN itemtype it ON i.ItemtypeId = it.ItemtypeId  WHERE i.Name LIKE '%$searchData%' AND it.ItemType = 'other'";
                  $searchresult=mysqli_query($connect,$searchquery);
                  $count1=mysqli_num_rows($searchresult);
                  for($i=0;$i<$count1;$i++)
                  {
                      $agr=mysqli_fetch_array($searchresult);
                      $ctid=$agr['ItemId'];
                      $ctname=$agr['Name'];
                      $ctbrand=$agr['Brand'];
                      $ctimage=$agr['Itemimage'];
                      $ctrype=$agr['ItemType'];
                      $ctCS=$agr['Description'];
                      $ctRT=$agr['RemainingItems'];
                      $ctPrice=$agr['Price'];
                      echo "<tr>";
                      echo "<td>$ctid</td>";
                      echo "<td>$ctname</td>";
                      echo "<td><p>$ctbrand</p></td>";
                      echo"<td><img src='$ctimage' alt='CPU' style='margin-left: 40px;width: 70px;height: 70px;' ></td>";
                      echo "<td>$ctrype</td>";
                      echo "<td>$ctCS MB</td>";
                      echo "<td>$ctRT</td>";
                      echo "<td>$ctPrice $</td>";
                      echo "<td>
                              <a href='Other.php?ctID=$ctid' name='btnEdit'>Edit</a> |
                      <a href='Other.php?ctID=$ctid&action=delete' name='btndelete' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
                            </td>"; 
                      echo "</tr>";
                  }
                 }
                 else{
             $showquery = "SELECT i.ItemId,i.Name,i.Brand,i.Itemimage,it.ItemType,i.Description,i.RemainingItems,i.Price FROM item i
             INNER JOIN itemtype it ON i.ItemtypeId = it.ItemtypeId where it.ItemType ='Accessories and other'";
             $showdata = mysqli_query($connect, $showquery);
             $count = mysqli_num_rows($showdata);
 
             for ($i = 0; $i < $count; $i++) {
                 $aee = mysqli_fetch_array($showdata);
                 $ctid = $aee['ItemId'];
                 $ctname = $aee['Name'];
                 $ctbrand = $aee['Brand'];
                 $ctimage = $aee['Itemimage'];
                 $ctrype = $aee['ItemType'];
                 $ctCS = $aee['Description'];
                 $ctRT = $aee['RemainingItems'];
                 $ctPrice = $aee['Price'];
                 echo "<tr>";
                 echo "<td>$ctid</td>";
                 echo "<td>$ctname</td>";
                 echo "<td><p>$ctbrand</p></td>";
                 echo"<td><img src='$ctimage' alt='CPU' style='margin-left: 40px;width: 70px;height: 70px;' ></td>";
                 echo "<td>$ctrype</td>";
                 echo "<td>$ctCS MB</td>";
                 echo "<td>$ctRT</td>";
                 echo "<td>$ctPrice $</td>";
                 echo "<td>
                         <a href='Other.php?ctID=$ctid' name='btnEdit'>Edit</a> |
                 <a href='Other.php?ctID=$ctid&action=delete' name='btndelete' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
                       </td>"; 
                 echo "</tr>";
             }
            }
             ?>
</div>

    <form action="Other.php" method="$_POST" class="camdatatable">
        <table class="camtable">
            <tr>
                <th>ProductID</th>
                <th>Product </th>
                <th>Brand </th>
                <th>Productimage </th>
                <th>ProductType </th>
                <th>Description</th>
                <th>RemainingItems</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
             <?php 
              if(isset($_POST['btnSearch']))
              {
                  $searchData=$_POST['txtsearch'];
                  $searchquery="SELECT i.ItemId,i.Name,i.Brand,i.Itemimage,it.ItemType,i.Description,i.RemainingItems,i.Price FROM item i
             INNER JOIN itemtype it ON i.ItemtypeId = it.ItemtypeId  WHERE i.Name LIKE '%$searchData%' AND it.ItemType = 'CPU Cooler'";
                  $searchresult=mysqli_query($connect,$searchquery);
                  $count1=mysqli_num_rows($searchresult);
                  for($i=0;$i<$count1;$i++)
                  {
                      $agr=mysqli_fetch_array($searchresult);
                      $ctid=$agr['ItemId'];
                      $ctname=$agr['Name'];
                      $ctbrand=$agr['Brand'];
                      $ctimage=$agr['Itemimage'];
                      $ctrype=$agr['ItemType'];
                      $ctCS=$agr['Description'];
                      $ctRT=$agr['RemainingItems'];
                      $ctPrice=$agr['Price'];
                      echo "<tr>";
                      echo "<td>$ctid</td>";
                      echo "<td>$ctname</td>";
                      echo "<td><p>$ctbrand</p></td>";
                      echo"<td><img src='$ctimage' alt='CPU' style='margin-left: 40px;width: 70px;height: 70px;' ></td>";
                      echo "<td>$ctrype</td>";
                      echo "<td>$ctCS MB</td>";
                      echo "<td>$ctRT</td>";
                      echo "<td>$ctPrice $</td>";
                      echo "<td>
                              <a href='Other.php?ctID=$ctid' name='btnEdit'>Edit</a> |
                      <a href='Other.php?ctID=$ctid&action=delete' name='btndelete' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
                            </td>"; 
                      echo "</tr>";
                  }
                 }
                 else{
             $showquery = "SELECT i.ItemId,i.Name,i.Brand,i.Itemimage,it.ItemType,i.Description,i.RemainingItems,i.Price FROM item i
             INNER JOIN itemtype it ON i.ItemtypeId = it.ItemtypeId where it.ItemType ='CPU Cooler'";
             $showdata = mysqli_query($connect, $showquery);
             $count = mysqli_num_rows($showdata);
 
             for ($i = 0; $i < $count; $i++) {
                 $aee = mysqli_fetch_array($showdata);
                 $ctid = $aee['ItemId'];
                 $ctname = $aee['Name'];
                 $ctbrand = $aee['Brand'];
                 $ctimage = $aee['Itemimage'];
                 $ctrype = $aee['ItemType'];
                 $ctCS = $aee['Description'];
                 $ctRT = $aee['RemainingItems'];
                 $ctPrice = $aee['Price'];
                 echo "<tr>";
                 echo "<td>$ctid</td>";
                 echo "<td>$ctname</td>";
                 echo "<td><p>$ctbrand</p></td>";
                 echo"<td><img src='$ctimage' alt='CPU' style='margin-left: 40px;width: 70px;height: 70px;' ></td>";
                 echo "<td>$ctrype</td>";
                 echo "<td>$ctCS MB</td>";
                 echo "<td>$ctRT</td>";
                 echo "<td>$ctPrice $</td>";
                 echo "<td>
                         <a href='Other.php?ctID=$ctid' name='btnEdit'>Edit</a> |
                 <a href='Other.php?ctID=$ctid&action=delete' name='btndelete' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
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
