<?php 
session_start();
include('../Admin/dbconnect.php');

$isLoggedIn = isset($_SESSION['UDMINID']);
$userID = $isLoggedIn ? intval($_SESSION['UDMINID']) : null; 

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <title>Home</title>
</head>
<body class="mainscreen">
<?php include('nav.php'); ?>
<div class="laptop">
    <div class="container">
        <h1>Latest Arrived Product</h1> 
        <?php
$query = "SELECT p.PrebuildID , p.Image, p.Name , pd.TotalPrice FROM  Prebuild p JOIN Prebuilddetail pd ON p.PrebuildID = pd.PrebuildID GROUP BY  p.PrebuildID, p.Name ORDER BY p.PrebuildID DESC";
$result = mysqli_query($connect, $query);
if (mysqli_num_rows($result) > 0) {
    echo '<div class="container">';
    while ($row = mysqli_fetch_assoc($result)) { ?>
       <div class="card">
    <img alt="<?php echo htmlspecialchars($row['Name']); ?>" src="../Admin/<?php echo htmlspecialchars($row['Image']); ?>" />
    <h3>
        <?php echo htmlspecialchars($row['Name']); ?>
    </h3>

    <div class="buttons">
        <a href="<?php echo 'prebuilddetail.php?PID=' . $row['PrebuildID']; ?>" class="see-all">
Details         
   <i class="fas fa-chevron-right"></i>
        </a>
    </div>
</div>
    <?php }
    echo '</div>';
}
?>
    </div>
</div>
<?php include('footer.php'); ?>
</body>
</html> 