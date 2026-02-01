<?php 
session_start();
include('../Admin/dbconnect.php');

$isLoggedIn = isset($_SESSION['UDMINID']);
$userID = $isLoggedIn ? intval($_SESSION['UDMINID']) : null; 
$PID = isset($_GET['PID']) ? $_GET['PID'] : null;
if (!$PID) {
    echo "No product selected.";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_prebuild_to_cart'])) {
    if ($isLoggedIn) {
        // Get Prebuild details
        $query = "SELECT Name, Image FROM Prebuild WHERE PrebuildID = ?";
        $stmt = mysqli_prepare($connect, $query);
        mysqli_stmt_bind_param($stmt, "s", $PID);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $prebuild = mysqli_fetch_assoc($result);

        // Get all items in this prebuild
        $query = "SELECT item.ItemId, item.Name, item.Itemimage, item.Price, Prebuilddetail.quantity 
                 FROM Prebuilddetail 
                 JOIN item ON Prebuilddetail.ItemId = item.ItemId 
                 WHERE Prebuilddetail.PrebuildID = ?";
        $stmt = mysqli_prepare($connect, $query);
        mysqli_stmt_bind_param($stmt, "s", $PID);
        mysqli_stmt_execute($stmt);
        $items = mysqli_stmt_get_result($stmt);

        // Prepare the prebuild configuration data
    // In prebuilddetail.php, modify the cart addition code:
// In the POST handler where we add prebuild to cart
$configurationParts = [];
$totalPrice = 0;

while ($item = mysqli_fetch_assoc($items)) {
    $itemTotal = $item['Price'] * $item['quantity'];
    $totalPrice += $itemTotal;
    
    $configurationParts[] = [
        'type' => $item['Name'], // You might want to use the actual component type here if available
        'name' => $item['Name'],
        'image' => $item['Itemimage'],
        'price' => $item['Price'],
        'quantity' => $item['quantity'],
        'item-id' => $item['ItemId']  
    ];
}

// Add prebuild to custom configs
$buildId = 'prebuild_' . $PID;
$_SESSION['pc-cart']['custom-configs'][$buildId] = [
    'build-date' => date('Y-m-d H:i:s'),
    'configuration-parts' => $configurationParts,
    'configuration-total' => $totalPrice,
    'prebuild-image' => '../Admin/' . $prebuild['Image'],
    'prebuild-name' => $prebuild['Name'],
    'prebuild-id' => $PID
];

        $_SESSION['pc-cart-notification'] = 'Prebuild added to cart successfully!';
        header("Location: prebuilddetail.php?PID=$PID");
        exit();
    }
}
// Get Prebuild details from the database
$query = "SELECT  Prebuild.Name AS PrebuildName, Prebuild.Description AS PrebuildDescription, Prebuild.Image 
          FROM Prebuild WHERE PrebuildID = ?";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "s", $PID);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    $prebuildName = $row['PrebuildName'];
    $prebuildDescription = $row['PrebuildDescription'];
    $prebuildImage = $row['Image'];
} else {
    echo "Product not found.";
    exit;
}

// Get the PrebuildDetail information (items included in the Prebuild)
$query2 = "SELECT  item.Name AS ItemName, Prebuilddetail.quantity, Prebuilddetail.TotalPrice 
           FROM Prebuilddetail 
           JOIN item ON Prebuilddetail.ItemId = item.ItemId 
           WHERE Prebuilddetail.PrebuildID = ?";
$stmt2 = mysqli_prepare($connect, $query2);
mysqli_stmt_bind_param($stmt2, "s", $PID);
mysqli_stmt_execute($stmt2);
$result2 = mysqli_stmt_get_result($stmt2);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="user.css"> 
    <title>Prebuild details</title>
</head>
<body class="mainscreen">
<?php include('nav.php'); ?>
<?php if (isset($_SESSION['pc-cart-notification'])): ?>
    <div class="pc-cart-alert"><?= $_SESSION['pc-cart-notification'] ?></div>
    <?php unset($_SESSION['pc-cart-notification']); ?>
<?php endif; ?>
<div class="prebuildcontainer">
   <img alt="Product Image" class="product-image" height="400" src="../Admin/<?php echo $prebuildImage; ?>" width="600"/>
   <div class="details">
    <h1>
     <?php echo $prebuildName; ?>
    </h1>
    <div class="prebuildtabs">
     <div class="tab active" onclick="showTab('specifications')">
      SPECIFICATIONS
     </div>
     <div class="tab" onclick="showTab('description')">
      DESCRIPTION
     </div>
    </div>
    <div class="specifications active">
     <ul>
      <?php 
      while ($item = mysqli_fetch_assoc($result2)) {
          echo '<li><i class="fas fa-cogs"></i>' . $item['ItemName'] . ' - Quantity: ' . $item['quantity'] . ' - Total Price: ' . number_format($item['TotalPrice'], 2) . '</li>';
      }
      ?>
     </ul>
    </div>
    <div class="description">
     <p>
      <?php echo $prebuildDescription; ?>
     </p>
    </div>
    <?php if ($isLoggedIn): ?>
       <form method="post">
           <input type="hidden" name="prebuild_id" value="<?= $PID ?>">
           <button type="submit" name="add_prebuild_to_cart" class="prebuildadd-to-cart">
               ADD TO CART
           </button>
       </form>
   <?php else: ?>
       <button class="prebuildadd-to-cart" disabled>
           Please log in to add to cart
       </button>
   <?php endif; ?>
   </div>
</div>
  <?php include('footer.php'); ?>

  <script>
    function showTab(tabName) {
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.specifications, .description').forEach(content => {
                content.classList.remove('active');
            });
            document.querySelector(`.${tabName}`).classList.add('active');
            document.querySelector(`.tab[onclick="showTab('${tabName}')"]`).classList.add('active');
        }
  </script>
</body>
</html>