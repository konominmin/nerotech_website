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
        $Ptype=$_POST['txtPtype'];
        $desri=$_POST['txtdes'];
        $productID = generateAutoID("itemtype", "ItemtypeId", "PT-", $connect);
        $insertquerry="insert into itemtype (ItemtypeId,ItemType,Description) values ('$productID','$Ptype','$desri')";
        $query=mysqli_query($connect,$insertquerry);
        if($query)
        {
            echo "<script>window.alert('Product Type Save')</script>";
            echo "<script>window.location='ProductType.php'</script>";
        }
        else{
            echo "<script>window.alert('Product Type Save Error')</script>";
            echo "<script>window.location='ProductType.php'</script>";
    }
    }
    if (isset($_GET['ctID'])) {
        $upcamtypeid = mysqli_real_escape_string($connect, $_GET['ctID']);
        $showquery = "SELECT * FROM itemtype WHERE ItemtypeId='$upcamtypeid'";
        $result = mysqli_query($connect, $showquery);
    
        if (!$result) {
            die("Query Failed: " . mysqli_error($connect));
        }
    
        $arr = mysqli_fetch_array($result);
    
        if (!$arr) {
            die("No results found for Product Type ID: " . $upcamtypeid);
        }
    }

    if(isset($_POST['btnupdate']))
    {
       $camTypeID=$_POST['txtcamtypeid'];
       $upcamtype=$_POST['txtcamtype'];
       $desc=$_POST['txtdes'];
       $updatequerry="update itemtype set 
   ItemType='$upcamtype',
   Description='$desc' where 
   ItemtypeId='$camTypeID'";
       $updateResult=mysqli_query($connect,$updatequerry);
       if($updateResult)
       {
        echo"<script>window.alert('Update Product Type Success')</script>"; 
        echo"<script>window.location='ProductType.php'</script>"; 
       }
       else
       {
        echo"<script>window.alert('Update Product Type fail')</script>"; 
        echo"<script>window.location='ProductType.php'</script>"; 
       }
    }
    if (isset($_GET['ctID']) && isset($_GET['action']) && $_GET['action'] == 'delete') {
        $ctID = mysqli_real_escape_string($connect, $_GET['ctID']);
        $deleteQuery = "DELETE FROM itemtype WHERE ItemtypeId='$ctID'";
        $deleteResult = mysqli_query($connect, $deleteQuery);
        
        if ($deleteResult) {
            echo "<script>window.alert('Product Type Deleted');</script>";
        } else {
            echo "<script>window.alert('Failed to Delete Product Type');</script>";
        }
        echo "<script>window.location='ProductType.php';</script>";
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
    <title>Product Type</title>
</head>
<body>
<?php include('AdminNAV.php'); ?>
<div class="MainPage">
    <h1 class="Header">Product Type</h1>
    <div class="searchandadd">
        <!-- Search Bar -->
        <form action="ProductType.php" method="POST" class="searchform">
            <input type="text" name="txtsearch" placeholder="Enter Product Type">
            <input type="submit" name="btnSearch" value="Search">
            <input type="button" id="addNewBtn"  class="addnew" value="Add New Type">
        </form>

        <!-- Add New Button -->
        
    </div>
    <div id="popupForm" class="popupform">
    <label for="" class="popupbtn" title="close">&times;</label>
    <h2>New Product Type</h2>
            <form action="ProductType.php" method="POST">
            <div class="camlabel">
                     <label> Product type</label>
                     <input type="text" name="txtPtype" required>
                     </div>
                     <div class="camlabel">
                     <label> Description</label>
                     <input type="text" name="txtdes" required>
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
    <h2>Update Product Type</h2>
    <form action="Producttype.php" method="POST">
        <div class="camlabel">
            <label>Product Type ID</label>
            <input type="text" name="txtcamtypeid" value="<?php echo isset($arr['ItemtypeId']) ? $arr['ItemtypeId'] : ''; ?>" required readonly>
        </div>
        <div class="camlabel">
            <label>Product Type</label>
            <input type="text" name="txtcamtype" value="<?php echo isset($arr['ItemType']) ? $arr['ItemType'] : ''; ?>" required>
        </div>
        <div class="camlabel">
            <label>Description</label>
            <input type="text" name="txtdes" value="<?php echo isset($arr['Description']) ? $arr['Description'] : ''; ?>" required>
        </div>
        <div class="formbtn">
            <input type="submit" class="buttom" name="btnupdate" value="Save">
        </div>
        <div class="formbtn">
            <input type="reset" name="btnclear" value="Clear">
        </div>
    </form>
</div>
    <h3>Product Type Data List</h3>
    <form action="ProductType.php" method="$_POST" class="camdatatable">
        <table class="camtable">
            <tr>
                <th>Product Type ID</th>
                <th>Product Type</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
             <?php 
              if(isset($_POST['btnSearch']))
              {
                  $searchData=$_POST['txtsearch'];
 
                  $searchquery="select * from itemtype where ItemType like '%$searchData%'";
                  $searchresult=mysqli_query($connect,$searchquery);
                  $count1=mysqli_num_rows($searchresult);
                  for($i=0;$i<$count1;$i++)
                  {
                      $agr=mysqli_fetch_array($searchresult);
                      $ctid=$agr['ItemtypeId'];
                      $ctname=$agr['ItemType'];
                      $dess= $agr['Description'];
                      echo "<tr>";
                      echo "<td>$ctid</td>";
                      echo "<td>$ctname</td>";
                      echo "<td>$dess</td>";
                      echo "<td>
                              <a href='ProductType.php?ctID=$ctid' name='btnEdit'>Edit</a> |
                      <a href='ProductType.php?ctID=$ctid&action=delete' name='btndelete' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
                            </td>"; 
                      echo "</tr>";
                  }
                 }
                 else{
             $showquery = "SELECT * FROM itemtype";
             $showdata = mysqli_query($connect, $showquery);
             $count = mysqli_num_rows($showdata);
 
             for ($i = 0; $i < $count; $i++) {
                 $aee = mysqli_fetch_array($showdata);
                 $ctid = $aee['ItemtypeId'];
                 $ctname = $aee['ItemType'];
                 $des= $aee['Description'];
                 echo "<tr>";
                 echo "<td>$ctid</td>";
                 echo "<td>$ctname</td>";
                 echo "<td><p>$des</p></td>";
                 echo "<td>
                         <a href='ProductType.php?ctID=$ctid' name='btnEdit'>Edit</a> |
                 <a href='ProductType.php?ctID=$ctid&action=delete' name='btndelete' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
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
</script>
</body>
</html>
