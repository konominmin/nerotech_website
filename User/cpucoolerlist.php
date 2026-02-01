<?php 
session_start();
include('../Admin/dbconnect.php');
$isLoggedIn = isset($_SESSION['UDMINID']);
$userID = $isLoggedIn ? intval($_SESSION['UDMINID']) : null; 
// Handle add to cart action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $itemId = $_POST['item_id']; // Get the actual clicked item ID
    $quantity = isset($_POST['quantity']) ? max(1, intval($_POST['quantity'])) : 1;
    
    // Debug: Check what item ID we're receiving
    error_log("Adding to cart - Item ID: " . $itemId);
    
    // Fetch product details from database USING THE ACTUAL ITEM ID
    $query = "SELECT * FROM item WHERE ItemId = '$itemId' LIMIT 1";
    $result = mysqli_query($connect, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
        
        // Debug: Check what product we found
        error_log("Product found: " . print_r($product, true));
        
        // Initialize cart if not exists
        if (!isset($_SESSION['pc-cart'])) {
            $_SESSION['pc-cart'] = [
                'standard-items' => [],
                'custom-configs' => []
            ];
        }
        
        // Create cart ID using THE ACTUAL ITEM ID
        $cartId = 'prod_' . $itemId;
        
        // Debug: Check cart ID being generated
        error_log("Generated cart ID: " . $cartId);
        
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
                'item-id' => $itemId // Store the actual item ID
            ];
        }
        
        // Debug: Check final cart contents
        error_log("Cart contents: " . print_r($_SESSION['pc-cart'], true));
        
        $_SESSION['pc-cart-notification'] = 'Product added to cart successfully!';
        header("Location: products.php");
        exit();
    } else {
        // Debug: Product not found
        error_log("Product not found for ID: " . $itemId);
    }
}
?>

<!-- Rest of your products.php remains the same -->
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
<?php if (isset($_SESSION['pc-cart-notification'])): ?>
    <div class="pc-cart-alert"><?= $_SESSION['pc-cart-notification'] ?></div>
    <?php unset($_SESSION['pc-cart-notification']); ?>
<?php endif; ?>

<div class="laptop">
    <div class="container">
        <h1>Cpu Cooler List </h1>
        <?php
$query = "SELECT * FROM item WHERE RemainingItems >= 1 AND itemtypeId = 'PT-0008' ORDER BY ItemId DESC";
$result = mysqli_query($connect, $query);

if (mysqli_num_rows($result) > 0) {
    echo '<div class="container">';
    while ($row = mysqli_fetch_assoc($result)) { ?>
      <div class="card">
    <img alt="<?php echo htmlspecialchars($row['Name']); ?>" src="../Admin/<?php echo htmlspecialchars($row['Itemimage']); ?>" />
    <h3><?php echo htmlspecialchars($row['Name']); ?></h3>
    <h4>$<?php echo number_format(floatval($row['Price']), 2); ?></h4>
    <form method="post">
        <div class="quantity-control">
            <button type="button" class="quantity-btn minus">-</button>
            <input type="number" name="quantity" class="quantity-input" value="1" min="1">
            <button type="button" class="quantity-btn plus">+</button>
        </div>
        <div class="buttons">
            <a href="<?php echo 'laptopdetail.php?PID=' . $row['ItemId']; ?>" class="see-all">
            Details <i class="fas fa-chevron-right"></i>
            </a>
            <form method="post">
    <input type="hidden" name="item_id" value="<?= $row['ItemId'] ?>">
    <!-- Make sure this is using $row['ItemId'] and not hardcoded -->
     <?php if($isLoggedIn){ ?>
    <button type="submit" name="add_to_cart">Add to Cart</button>
    <?php } else { ?>
    <button type="button" onclick="alert('Please log in to add items to your cart.');">Add to Cart</button>
    <?php } ?>
           
</form>
        </div>
    </form> 
</div>
    <?php }
    echo '</div>';
}
?>
    </div>
</div>
<script>
    // Quantity controls for product cards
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