<?php
session_start();
include('../Admin/dbconnect.php');

// Function to generate order ID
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

// Check if user is logged in
if (!isset($_SESSION['UDMINID'])) {
    header("Location: login.php");
    exit();
}

$customerID = $_SESSION['UDMINID'];
$errors = [];
$success = false;
$orderID = '';

// Calculate totals from cart
$totalPrice = 0;
$deliveryFee = 0;
$cartItems = [];

if (isset($_SESSION['pc-cart'])) {
    // Standard items
    if (isset($_SESSION['pc-cart']['standard-items'])) {

    foreach ($_SESSION['pc-cart']['standard-items'] as $itemId => $item) {
        $itemTotal = $item['price-value'] * $item['item-count'];
        $totalPrice += $itemTotal;
        $cartItems[] = [
            'type' => 'standard',
            'id' => str_replace('prod_', '', $itemId),
            'name' => $item['product-name'],
            'price' => $item['price-value'],
            'quantity' => $item['item-count'],
            'total' => $itemTotal,
            'image' => $item['image-path']
        ];
    }
}
    // Custom configs
   // Custom configs
   if(isset($_SESSION['pc-cart']['custom-configs'])) {

foreach ($_SESSION['pc-cart']['custom-configs'] as $buildId => $build) {
    $totalPrice += $build['configuration-total'];
    
    // Initialize an array to store all item IDs from this build
    $itemIds = [];
    $itemTotal = [];
    $totalquantity = [];
    foreach ($build['configuration-parts'] as $part) {
        if (isset($part['item-id'])) {
            $itemIds[] = $part['item-id'];  
            $itemTotal[] = $part['price'];  // Lowercase 'price'
            $totalquantity[] = $part['quantity'];
        }
    }
    
    $cartItems[] = [
        'type' => 'custom',
        'id' => str_replace('prebuild_', '', $buildId),
        'name' => $build['prebuild-name'] ?? 'Custom PC Build',
        'price' => $build['configuration-total'], // Total price for display
        'quantity' => 1, // Treat the whole build as quantity 1
        'total' => $build['configuration-total'],
        'image' => $build['prebuild-image'] ?? '../Admin/default-pc.png',
        'date' => $build['build-date'],
        'prebuild-id' => $build['prebuild-id'] ?? null,
        'parts' => $build['configuration-parts'] // Store all parts for order detail insertion
    ];
}}
    
    $deliveryFee = ($totalPrice >= 1000) ? 0 : 300;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    // Validate inputs
    $address = trim($_POST['address'] ?? '');
    $paymentType = $_POST['payment_type'] ?? '';
    $cardNumber = preg_replace('/\s+/', '', $_POST['card_number'] ?? '');
    $cardExpiry = $_POST['card_expiry'] ?? '';
    $cardCvv = $_POST['card_cvv'] ?? '';
    $cardName = trim($_POST['card_name'] ?? '');

    if (empty($address)) {
        $errors[] = "Shipping address is required";
    }
    
    if (!in_array($paymentType, ['Credit Card', 'Debit Card', 'Paypal'])) {
        $errors[] = "Please select a valid payment method";
    }
    
    if (empty($cartItems)) {
        $errors[] = "Your cart is empty";
    }
    
    // Validate payment details
    if ($paymentType === 'Paypal') {
        if (empty($_POST['paypal_email']) || !filter_var($_POST['paypal_email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Valid PayPal email is required";
        }
    } else {
        if (empty($cardNumber) || !preg_match('/^\d{16}$/', $cardNumber)) {
            $errors[] = "Valid 16-digit card number is required";
        }
        
        if (empty($cardExpiry) || !preg_match('/^(0[1-9]|1[0-2])\/?([0-9]{2})$/', $cardExpiry)) {
            $errors[] = "Valid expiry date (MM/YY) is required";
        }
        
        if (empty($cardCvv) || !preg_match('/^\d{3,4}$/', $cardCvv)) {
            $errors[] = "Valid CVV (3-4 digits) is required";
        }
        
        if (empty($cardName)) {
            $errors[] = "Cardholder name is required";
        }
    }
    
    // Process order if no errors
    if (empty($errors)) {
        $orderID = generateAutoID('`order`', 'orderid', 'ORD-', $connect);
        $orderDate = date('Y-m-d');
        $deliveryType = ($deliveryFee == 0) ? 'free' : 'paid';
        $status = 'Pending';
        
        // Simulate payment processing
        $paymentProcessed = true;
        
        if ($paymentProcessed) {
            // Insert order
            $orderQuery = "INSERT INTO `order` (orderid, CustomerID, Address, totalprice, payment, date, status, deliverytype, deliveryprice)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($connect, $orderQuery);
            mysqli_stmt_bind_param($stmt, "sssdssssd", 
                $orderID, $customerID, $address, $totalPrice, $paymentType, 
                $orderDate, $status, $deliveryType, $deliveryFee
            );
            
            if (mysqli_stmt_execute($stmt)) {
                // Insert order details
                // Insert order details
                foreach ($cartItems as $item) {
                    if ($item['type'] === 'standard') {
                        $detailQuery = "INSERT INTO orderdetail (orderid, itemid, price, quantity)
                                      VALUES (?, ?, ?, ?)";
                        $detailStmt = mysqli_prepare($connect, $detailQuery);
                        mysqli_stmt_bind_param($detailStmt, "ssdi", $orderID, $item['id'], $item['price'], $item['quantity']);
                        mysqli_stmt_execute($detailStmt);
                        mysqli_stmt_close($detailStmt);
                    } else {
                        foreach ($item['parts'] as $part) {
                            if (!isset($part['item-id'])) continue;
                
                            // Use the part's actual price and quantity
                            $detailQuery = "INSERT INTO orderdetail (orderid, itemid, PrebuildID, price, quantity)
                                          VALUES (?, ?, ?, ?, ?)";
                            $detailStmt = mysqli_prepare($connect, $detailQuery);
                            mysqli_stmt_bind_param(
                                $detailStmt,
                                "sssdi",
                                $orderID,
                                $part['item-id'],
                                $item['prebuild-id'],
                                $part['price'],
                                $part['quantity']
                            );
                            mysqli_stmt_execute($detailStmt);
                            mysqli_stmt_close($detailStmt);
                        }
                    }
                }  
                
                unset($_SESSION['pc-cart']);
                $success = true;
            } else {
                $errors[] = "Failed to place order. Please try again.";
            }
            
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = "Payment processing failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - PC Components Store</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="user.css"> 
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --text-muted: #6c757d;
        }
        
   

    </style>
</head>
<body class="mainscreen">
<?php include('nav.php'); ?>

<div class="checkout-container">
    <?php if ($success): ?>
        <div class="success-message">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>Order Placed Successfully!</h2>
            <p>Your order <strong><?= htmlspecialchars($orderID) ?></strong> has been received.</p>
            <p>We've sent a confirmation email with your order details.</p>
            <a href="products.php" class="btn-submit">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div class="checkout-form">
            <div class="checkout-header">
                <h1>Checkout Information</h1>
            </div>
            
            <?php if (!empty($errors)): ?>
                <div class="error">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <form method="post" id="checkoutForm">
                <div class="form-group">
                    <label for="address">Shipping Address</label>
                    <textarea id="address" name="address" required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="payment_type">Payment Method</label>
                    <select id="payment_type" name="payment_type" required onchange="showPaymentFields()">
                        <option value="">Select Payment Method</option>
                        <option value="Credit Card" <?= ($_POST['payment_type'] ?? '') === 'Credit Card' ? 'selected' : '' ?>>Credit Card</option>
                        <option value="Debit Card" <?= ($_POST['payment_type'] ?? '') === 'Debit Card' ? 'selected' : '' ?>>Debit Card</option>
                        <option value="Paypal" <?= ($_POST['payment_type'] ?? '') === 'Paypal' ? 'selected' : '' ?>>PayPal</option>
                    </select>
                </div>
                
                <div id="cardFields" class="payment-method <?= in_array($_POST['payment_type'] ?? '', ['Credit Card', 'Debit Card']) ? 'active' : '' ?>">
                    <div class="form-group">
                        <label for="card_name">Cardholder Name</label>
                        <input type="text" id="card_name" name="card_name" value="<?= htmlspecialchars($_POST['card_name'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="card_number">Card Number</label>
                        <input type="text" id="card_number" name="card_number" value="<?= htmlspecialchars($_POST['card_number'] ?? '') ?>" placeholder="1234 5678 9012 3456">
                    </div>
                    
                    <div class="card-input-group">
                        <div class="form-group">
                            <label for="card_expiry">Expiry Date</label>
                            <input type="text" id="card_expiry" name="card_expiry" value="<?= htmlspecialchars($_POST['card_expiry'] ?? '') ?>" placeholder="MM/YY">
                        </div>
                        
                        <div class="form-group">
                            <label for="card_cvv">CVV</label>
                            <input type="text" id="card_cvv" name="card_cvv" value="<?= htmlspecialchars($_POST['card_cvv'] ?? '') ?>" placeholder="123">
                        </div>
                    </div>
                </div>
                
                <div id="paypalFields" class="payment-method <?= ($_POST['payment_type'] ?? '') === 'Paypal' ? 'active' : '' ?>">
                    <div class="form-group">
                        <label for="paypal_email">PayPal Email</label>
                        <input type="email" id="paypal_email" name="paypal_email" value="<?= htmlspecialchars($_POST['paypal_email'] ?? '') ?>">
                    </div>
                </div>
                
                <button type="submit" name="place_order" class="btn-submit">Complete Payment</button>
            </form>
        </div>
        
        <div class="order-summary">
            <h2>Order Summary</h2>
            
            <?php foreach ($cartItems as $item): ?>
                <div class="order-item">
                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                    <div class="order-item-info">
                        <div class="order-item-name"><?= htmlspecialchars($item['name']) ?></div>
                        <div class="order-item-details">
                            <?php if ($item['type'] === 'custom'): ?>
                                Created on <?= date('M j, Y', strtotime($item['date'])) ?>
                            <?php else: ?>
                                Quantity: <?= $item['quantity'] ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="order-item-price">$<?= number_format($item['total'], 2) ?></div>
                </div>
            <?php endforeach; ?>
            
            <div class="order-totals">
                <div class="order-total-row">
                    <span>Subtotal:</span>
                    <span>$<?= number_format($totalPrice, 2) ?></span>
                </div>
                <div class="order-total-row">
                    <span>Delivery Fee:</span>
                    <span>$<?= number_format($deliveryFee, 2) ?></span>
                </div>
                <div class="order-total-row final">
                    <span>Total:</span>
                    <span>$<?= number_format($totalPrice + $deliveryFee, 2) ?></span>
                </div>
                <?php if ($deliveryFee == 0): ?>
                    <p style="color: var(--success-color); text-align: right; margin-top: 5px;">
                        <i class="fas fa-check-circle"></i> Free delivery for orders over $1000
                    </p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include('footer.php'); ?>

<script>
    function showPaymentFields() {
        const paymentType = document.getElementById('payment_type').value;
        document.getElementById('cardFields').classList.remove('active');
        document.getElementById('paypalFields').classList.remove('active');
        
        if (paymentType === 'Credit Card' || paymentType === 'Debit Card') {
            document.getElementById('cardFields').classList.add('active');
        } else if (paymentType === 'Paypal') {
            document.getElementById('paypalFields').classList.add('active');
        }
    }
    
    // Format card number input
    document.getElementById('card_number')?.addEventListener('input', function(e) {
        this.value = this.value.replace(/\s+/g, '').replace(/(\d{4})/g, '$1 ').trim();
    });
    
    // Format expiry date input
    document.getElementById('card_expiry')?.addEventListener('input', function(e) {
        this.value = this.value.replace(/\D/g, '').replace(/(\d{2})(\d{0,2})/, '$1/$2');
    });
    
    // Restrict CVV to numbers only
    document.getElementById('card_cvv')?.addEventListener('input', function(e) {
        this.value = this.value.replace(/\D/g, '');
    });
    
    // Initialize payment fields on page load
    document.addEventListener('DOMContentLoaded', function() {
        showPaymentFields();
    });
</script>
</body>
</html>