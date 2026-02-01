<?php 
session_start();
include('../Admin/dbconnect.php');

// Check if the user is logged in
$isLoggedIn = isset($_SESSION['UDMINID']);
$userID = $isLoggedIn ? intval($_SESSION['UDMINID']) : null; 

// Handle add to cart action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $itemId = $_POST['item_id'];
    $quantity = isset($_POST['quantity']) ? max(1, intval($_POST['quantity'])) : 1;
    
    // Fetch product details from database
    $query = "SELECT * FROM item WHERE ItemId = '$itemId' LIMIT 1";
    $result = mysqli_query($connect, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
        
        // Initialize cart if not exists
        if (!isset($_SESSION['pc-cart'])) {
            $_SESSION['pc-cart'] = [
                'standard-items' => [],
                'custom-configs' => []
            ];
        }
        
        // Create cart ID using the item ID
        $cartId = 'prod_' . $itemId;
        
        if (isset($_SESSION['pc-cart']['standard-items'][$cartId])) {
            // If exists, increment quantity
            $_SESSION['pc-cart']['standard-items'][$cartId]['item-count'] += $quantity;
        } else {
            // If new, add to cart
            $_SESSION['pc-cart']['standard-items'][$cartId] = [
                'product-name' => $product['Name'],
                'price-value' => floatval($product['Price']),
                'image-path' => '../Admin/' . $product['Itemimage'],
                'item-count' => $quantity,
                'item-id' => $itemId
            ];
        }
        
        $_SESSION['pc-cart-notification'] = 'Product added to cart successfully!';
        header("Location: laptopdetail.php?PID=$itemId");
        exit();
    }
}

// Get the item ID from URL
$ItemID = isset($_GET['PID']) ? $_GET['PID'] : null;
if (!$ItemID) {
    echo "No item selected.";
    exit;
}

// Get Item details from the database
$query = "SELECT Name AS ItemName, Description, Itemimage, Price 
          FROM item WHERE ItemId = ?";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "s", $ItemID);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    $itemName = $row['ItemName'];
    $itemDescription = $row['Description'];
    $itemImage = $row['Itemimage'];
    $itemprice = $row['Price'];
} else {
    echo "Item not found.";
    exit;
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
    <title>Item Details</title>
</head>
<body class="mainscreen">
<?php include('nav.php'); ?>

<?php if (isset($_SESSION['pc-cart-notification'])): ?>
    <div class="pc-cart-alert"><?= $_SESSION['pc-cart-notification'] ?></div>
    <?php unset($_SESSION['pc-cart-notification']); ?>
<?php endif; ?>

<div class="prebuildcontainer">
    <!-- Item Image -->
    <img alt="Item Image" class="product-image" height="400" src="../Admin/<?php echo $itemImage; ?>" width="600"/>

    <div class="details">
        <!-- Item Name -->
        <h1><?php echo $itemName; ?></h1>

        <div class="itemtabs">
            <div class="tab" onclick="showTab('description')">DESCRIPTION</div>
        </div>
        
        <div class="lpdescription">
            <p><?php echo $itemDescription; ?></p>
        </div>
        
        <div class="itemtabs">
            <div class="tab" onclick="showTab('description')">Price</div>
        </div>
        
        <div class="lpdescription">
            <p>$<?php echo number_format($itemprice, 2); ?></p>
        </div>
        
        <!-- Add to Cart Form -->
        <?php if ($isLoggedIn): ?>
            <form method="post">
                <input type="hidden" name="item_id" value="<?php echo $ItemID; ?>">
                <div class="quantity-control" style="margin: 15px 0;">
                    <button type="button" class="quantity-btn minus">-</button>
                    <input type="number" name="quantity" class="quantity-input" value="1" min="1">
                    <button type="button" class="quantity-btn plus">+</button>
                </div>
                <button type="submit" name="add_to_cart" class="prebuildadd-to-cart">ADD TO CART</button>
            </form>
        <?php else: ?>
            <button class="prebuildadd-to-cart" disabled>Please log in to add to cart</button>
        <?php endif; ?>
    </div>
</div>

<script>
    // Quantity controls
    document.querySelectorAll('.quantity-control').forEach(control => {
        const minus = control.querySelector('.minus');
        const plus = control.querySelector('.plus');
        const input = control.querySelector('.quantity-input');
        
        minus.addEventListener('click', () => {
            let value = parseInt(input.value);
            if (value > 1) {
                input.value = value - 1;
            }
        });
        
        plus.addEventListener('click', () => {
            let value = parseInt(input.value);
            input.value = value + 1;
        });
    });
</script>

<?php include('footer.php'); ?>
</body>
</html>