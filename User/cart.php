<?php 
session_start();
include('../Admin/dbconnect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_custom_build'])) {
    if (!empty($_SESSION['pc_build']['components'])) {
        $buildId = uniqid('build_');
        $_SESSION['pc-cart']['custom-configs'][$buildId] = [
            'build-date' => date('Y-m-d H:i:s'),
            'configuration-parts' => $_SESSION['pc_build']['components'],
            'configuration-total' => $_SESSION['pc_build']['total_price']
        ];
        unset($_SESSION['pc_build']); // Clear the build after saving
    }
    header("Location: cart.php");
    exit();
}
// Ensure cart session is initialized
if (!isset($_SESSION['pc-cart'])) {
    $_SESSION['pc-cart'] = [
        'standard-items' => [],
        'custom-configs' => []
    ];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_quantity'])) {
    $productId = $_POST['product_id'];
    $newQuantity = max(1, intval($_POST['quantity']));
    
    if (isset($_SESSION['pc-cart']['standard-items'][$productId])) {
        $_SESSION['pc-cart']['standard-items'][$productId]['item-count'] = $newQuantity;
        $_SESSION['pc-cart-notification'] = 'Quantity updated successfully!';
    }
    
    header("Location: cart.php");
    exit();
}
// Function to remove items from the cart
function removeFromCart($category, $identifier) {
    if ($category === 'standard-product' && isset($_SESSION['pc-cart']['standard-items'][$identifier])) {
        unset($_SESSION['pc-cart']['standard-items'][$identifier]);
        $_SESSION['pc-cart-notification'] = 'Component removed successfully!';
    } elseif ($category === 'custom-pc' && isset($_SESSION['pc-cart']['custom-configs'][$identifier])) {
        unset($_SESSION['pc-cart']['custom-configs'][$identifier]);
        $_SESSION['pc-cart-notification'] = 'PC build removed successfully!';
    }
}

// Handle removal of items from the cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pc-remove-item'])) {
    removeFromCart($_POST['pc-item-category'], $_POST['pc-item-identifier']);
    header("Location: cart.php");
    exit();
}

// Calculate totals
$pcStandardTotal = 0;
$pcCustomTotal = 0;
if (isset($_SESSION['pc-cart']['standard-items'])) {
    foreach ($_SESSION['pc-cart']['standard-items'] as $pcProduct) {
        $pcStandardTotal += $pcProduct['price-value'] * $pcProduct['item-count'];
    }
}
if (isset($_SESSION['pc-cart']['custom-configs'])) {
    foreach ($_SESSION['pc-cart']['custom-configs'] as $pcBuild) {
        $pcCustomTotal += $pcBuild['configuration-total'];
    }
}

$pcCombinedTotal = $pcStandardTotal + $pcCustomTotal;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <title>Your PC Cart</title>
</head>
<body class="mainscreen">
<?php include('nav.php'); ?>

<div class="pc-cart-wrapper">
    <header class="pc-cart-header">
        <h1 class="pc-cart-title">Your PC Components Cart</h1>
    </header>

    <?php if (isset($_SESSION['pc-cart-notification'])): ?>
        <div class="pc-cart-alert"><?= $_SESSION['pc-cart-notification'] ?></div>
        <?php unset($_SESSION['pc-cart-notification']); ?>
    <?php endif; ?>

    <?php if (empty($_SESSION['pc-cart']['standard-items']) && empty($_SESSION['pc-cart']['custom-configs'])): ?>
        <div class="pc-empty-state">
            <h2 class="pc-section-heading">Your cart is empty</h2>
            <p>Start building your perfect PC</p>
            <a href="products.php" class="pc-checkout-action">Browse Components</a>
            <a href="custombuild.php" class="pc-checkout-action" style="margin-top: 15px; background-color: var(--pc-text-muted);">Custom PC Builder</a>
        </div>
    <?php else: ?>
        
        <!-- Standard Products Section -->
        <?php if (!empty($_SESSION['pc-cart']['standard-items'])): ?>
            <section class="pc-cart-section">
                <h2 class="pc-section-heading">Individual Components</h2>
                
                <?php foreach ($_SESSION['pc-cart']['standard-items'] as $pcProductId => $pcProduct): ?>
                    <article class="pc-cart-item">
    <img src="<?= htmlspecialchars($pcProduct['image-path']) ?>" alt="<?= htmlspecialchars($pcProduct['product-name']) ?>" class="pc-item-thumbnail">
    <div class="pc-item-content">
        <h3 class="pc-item-title"><?= htmlspecialchars($pcProduct['product-name']) ?></h3>
        <p class="pc-item-price">$<?= number_format($pcProduct['price-value'], 2) ?></p>
    </div>
    <form method="post" class="pc-quantity-form">
        <div class="pc-quantity-control">
            <button type="button" class="pc-quantity-btn minus">-</button>
            <input type="number" name="quantity" class="pc-quantity-input" 
                   value="<?= $pcProduct['item-count'] ?>" min="1" data-price="<?= $pcProduct['price-value'] ?>">
            <button type="button" class="pc-quantity-btn plus">+</button>
        </div>
        <input type="hidden" name="product_id" value="<?= $pcProductId ?>">
        <button type="submit" name="update_quantity" class="pc-update-btn" style="display:none;">Update</button>
    </form>
    <form method="post">
        <input type="hidden" name="pc-item-category" value="standard-product">
        <input type="hidden" name="pc-item-identifier" value="<?= $pcProductId ?>">
        <button type="submit" name="pc-remove-item" class="pc-remove-btn">Remove</button>
    </form>
    <div class="pc-item-total">
        $<span class="item-total"><?= number_format($pcProduct['price-value'] * $pcProduct['item-count'], 2) ?></span>
    </div>
</article>
                <?php endforeach; ?>
                
                <div class="pc-section-total">
                    Components Subtotal: $<?= number_format($pcStandardTotal, 2) ?>
                </div>
            </section>
        <?php endif; ?>
        
<!-- Custom PC Builds Section -->
<?php if (!empty($_SESSION['pc-cart']['custom-configs'])): ?>
    <section class="pc-cart-section">
        <h2 class="pc-section-heading">Custom PC Configurations</h2>
        
        <?php foreach ($_SESSION['pc-cart']['custom-configs'] as $pcBuildId => $pcBuild): ?>
            <article class="pc-cart-item">
                <?php if (isset($pcBuild['prebuild-name'])): ?>
                    <img src="<?= htmlspecialchars($pcBuild['prebuild-image']) ?>" alt="<?= htmlspecialchars($pcBuild['prebuild-name']) ?>" class="pc-item-thumbnail">
                    <div class="pc-item-content">
                        <h3 class="pc-item-title"><?= htmlspecialchars($pcBuild['prebuild-name']) ?></h3>
                        <p class="pc-item-category">Prebuilt PC</p>
                <?php else: ?>
                    <div class="pc-item-content">
                        <h3 class="pc-item-title">Custom PC Build</h3>
                        <p class="pc-item-category">Created on <?= date('M j, Y', strtotime($pcBuild['build-date'])) ?></p>
                <?php endif; ?>
                
                <div class="pc-build-components">
                    <?php foreach ($pcBuild['configuration-parts'] as $component): ?>
                        <div class="pc-cart-item" style="border-bottom: none; padding: 10px 0;">
                            <img src="../Admin/<?= htmlspecialchars($component['image']) ?>" alt="<?= htmlspecialchars($component['name']) ?>" class="pc-item-thumbnail" style="width: 60px; height: 60px;">
                            <div class="pc-item-content">
                                <h4 class="pc-item-title"><?= htmlspecialchars($component['name']) ?> (×<?= $component['quantity'] ?>)</h4>
                                <p class="pc-item-category"><?= $component['type'] ?></p>
                                <input type="hidden" name="item_ids[]" value="<?= $component['item-id'] ?>">
                            </div>
                            <p class="pc-item-price">$<?= number_format($component['price'], 2) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
                </div>
                <form method="post">
                    <input type="hidden" name="pc-item-category" value="custom-pc">
                    <input type="hidden" name="pc-item-identifier" value="<?= $pcBuildId ?>">
                    <button type="submit" name="pc-remove-item" class="pc-remove-btn">Remove Build</button>
                </form>
                <div class="pc-item-total">
                    $<?= number_format($pcBuild['configuration-total'], 2) ?>
                </div>
            </article>
        <?php endforeach; ?>
        
        <div class="pc-section-total">
            Configurations Subtotal: $<?= number_format($pcCustomTotal, 2) ?>
        </div>
    </section>
<?php endif; ?>
        
        <!-- Grand Total and Checkout -->
        <div class="pc-grand-total">
            Combined Total: $<?= number_format($pcCombinedTotal, 2) ?>
        </div>
        
        <a href="checkout.php" class="pc-checkout-action">Proceed to Secure Checkout</a>
    <?php endif; ?>
</div>

<?php include('footer.php'); ?>
<script>
    // Quantity controls functionality
    document.querySelectorAll('.pc-quantity-control').forEach(control => {
        const minus = control.querySelector('.minus');
        const plus = control.querySelector('.plus');
        const input = control.querySelector('.pc-quantity-input');
        const form = control.closest('.pc-quantity-form');
        const updateBtn = form.querySelector('.pc-update-btn');
        const price = parseFloat(input.dataset.price);
        const totalElement = control.closest('.pc-cart-item').querySelector('.item-total');
        
        function updateTotal() {
            const quantity = parseInt(input.value);
            const total = (price * quantity).toFixed(2);
            totalElement.textContent = total;
            
            // Trigger form submission after a brief delay
            clearTimeout(window.updateTimeout);
            updateBtn.style.display = 'none';
            window.updateTimeout = setTimeout(() => {
                updateBtn.click();
            }, 1000);
        }
        
        minus.addEventListener('click', () => {
            let value = parseInt(input.value);
            if (value > 1) {
                input.value = value - 1;
                updateTotal();
            }
        });
        
        plus.addEventListener('click', () => {
            let value = parseInt(input.value);
            input.value = value + 1;
            updateTotal();
        });
        
        input.addEventListener('change', () => {
            input.value = Math.max(1, parseInt(input.value) || 1);
            updateTotal();
        });
    });
    
    // Recalculate totals when page loads (in case of back navigation)
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.pc-quantity-input').forEach(input => {
            const price = parseFloat(input.dataset.price);
            const quantity = parseInt(input.value);
            const totalElement = input.closest('.pc-cart-item').querySelector('.item-total');
            totalElement.textContent = (price * quantity).toFixed(2);
        });
    });
</script>
</body>
</html>
