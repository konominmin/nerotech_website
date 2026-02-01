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
{ if (isset($_GET['smID']) && isset($_GET['action']) && $_GET['action'] == 'delete') {
    $smID = mysqli_real_escape_string($connect, $_GET['smID']);
    $deleteQuery = "DELETE FROM Customer WHERE CustomerID='$smID'";
    $deleteResult = mysqli_query($connect, $deleteQuery);
    
    if ($deleteResult) {
        echo "<script>window.alert('Member is successfully remove');</script>";
    } else {
        echo "<script>window.alert('Failed to remove Member');</script>";
    }
    echo "<script>window.location='CustomerList.php';</script>";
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
    <title>Customer</title>
</head>
<body>
<?php include('AdminNAV.php'); ?>
<div class="MainPage">
    <h1 class="Header">Customemr List</h1>
    <div class="searchandadd">
        <!-- Search Bar -->
        <form action="CustomerList.php" method="POST" class="searchform">
            <input type="text" name="txtsearch" placeholder="Enter Customername ">
            <input type="submit" name="btnSearch" value="Search">
        </form>

        <!-- Add New Button -->
        
    </div>
    <h3>Member Data List</h3>
        <form action="CustomerList.php" method="$_POST" class="mediadatatable" enctype="multipart/form-data">
        <table class="camtable">
            <tr>
                <th>MemberID</th>
                <th>Profile image</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Action</th>
            </tr>
             <?php 
             if(isset($_POST['btnSearch']))
             {
                 $searchData=$_POST['txtsearch'];

                 $searchquery="select * from Customer where Username like '%$searchData%'";
                 $searchresult=mysqli_query($connect,$searchquery);
                 $count1=mysqli_num_rows($searchresult);
                 for($i=0;$i<$count1;$i++)
                 {
                     $agr=mysqli_fetch_array($searchresult);
                     $mid=$agr['CustomerID'];
                     $micon= $agr['profile'];
                     $mname=$agr['Username'];
                     $email= $agr['email'];
                     $mphone= $agr['Phonenumber'];

                     echo "<tr>";
                     echo "<td>$mid</td>";
                     echo "<td><img src='../User/".$micon."' alt='media'></td>";
                     echo "<td>$mname</td>";
                     echo "<td>$email</td>";
                     echo "<td>$mphone</td>";
                     echo "<td>
                     <a href='CustomerList.php?smID=$mid&action=delete' name='btndelete' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
                           </td>"; 
                     echo "</tr>";
                 }
                }
                else{
            $showquery = "SELECT * FROM Customer";
            $showdata = mysqli_query($connect, $showquery);
            $count = mysqli_num_rows($showdata);

            for ($i = 0; $i < $count; $i++) {
                $aee = mysqli_fetch_array($showdata);
                $mid=$aee['CustomerID'];
                $micon= $aee['profile'];
                $mname=$aee['Username'];
                $email= $aee['email'];
                $mphone= $aee['Phonenumber'];
                     echo "<tr>";
                     echo "<td>$mid</td>";
                     echo "<td><img src='../User/".$micon."' alt='media'></td>";
                     echo "<td>$mname</td>";
                     echo "<td>$email</td>";
                     echo "<td>$mphone</td>";
                echo "<td>
                <a href='CustomerList.php?smID=$mid&action=delete' name='btndelete' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
                      </td>"; 
                echo "</tr>";
            }
        }
            ?>
        </table>
        </form>
  
            </div>

</body>
</html>