<?php
session_start();
include('../Admin/dbconnect.php');

// Check if user is logged in
if (!isset($_SESSION['UDMINID'])) {
    header('Location: login.php');
    exit();
}

// Check if order ID is provided
if (!isset($_GET['orderid'])) {
    header('Location: userprofile.php');
    exit();
}

$orderId = $_GET['orderid'];
$userId = $_SESSION['UDMINID'];

// Fetch order details
$orderQuery = "SELECT o.*, c.Username, c.email, c.Phonenumber 
               FROM `order` o 
               JOIN Customer c ON o.CustomerID = c.CustomerID 
               WHERE o.orderid = ? AND o.CustomerID = ?";
$stmt = mysqli_prepare($connect, $orderQuery);
if (!$stmt) {
    die('Error preparing statement: ' . mysqli_error($connect));
}
mysqli_stmt_bind_param($stmt, "ss", $orderId, $userId);
if (!mysqli_stmt_execute($stmt)) {
    die('Error executing statement: ' . mysqli_stmt_error($stmt));
}
$result = mysqli_stmt_get_result($stmt);
if (!$result) {
    die('Error getting result set: ' . mysqli_stmt_error($stmt));
}
$order = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$order) {
    // Order doesn't exist or doesn't belong to this user
    header('Location: userprofile.php');
    exit();
}

// Fetch order items
$itemsQuery = "SELECT od.*, i.Name as itemName, p.Name as prebuildName 
               FROM orderdetail od 
               LEFT JOIN item i ON od.itemid = i.ItemId 
               LEFT JOIN Prebuild p ON od.PrebuildID = p.PrebuildID 
               WHERE od.orderid = ?";
$stmt = mysqli_prepare($connect, $itemsQuery);
if (!$stmt) {
    die('Error preparing statement: ' . mysqli_error($connect));
}
mysqli_stmt_bind_param($stmt, "s", $orderId);
if (!mysqli_stmt_execute($stmt)) {
    die('Error executing statement: ' . mysqli_stmt_error($stmt));
}
$result = mysqli_stmt_get_result($stmt);
if (!$result) {
    die('Error getting result set: ' . mysqli_stmt_error($stmt));
}
$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - <?php echo htmlspecialchars($order['orderid']); ?></title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="user.css">
    <link rel="stylesheet" href="print.css" media="print">
</head>
<body class="mainscreen">
    <?php include('nav.php'); ?>
    
    <div class="order-detail-container">
        <div class="order-header">
            <h1>Order #<?php echo htmlspecialchars($order['orderid']); ?></h1>
            <p>Date: <?php echo date('F j, Y', strtotime($order['date'])); ?></p>
            <p>Status: <span style="color: <?php echo $order['status'] == 'Done' ? 'green' : ($order['status'] == 'Pending' ? 'orange' : 'blue'); ?>">
                <?php echo htmlspecialchars($order['status']); ?>
            </span></p>
        </div>

        <div class="order-section">
            <h2>Customer Information</h2>
            <div class="info-grid">
                <div class="info-item">
                    <strong>Name:</strong>
                    <span><?php echo htmlspecialchars($order['Username']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Email:</strong>
                    <span><?php echo htmlspecialchars($order['email']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Phone:</strong>
                    <span><?php echo htmlspecialchars($order['Phonenumber']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Address:</strong>
                    <span><?php echo htmlspecialchars($order['Address']); ?></span>
                </div>
            </div>
        </div>

        <div class="order-section">
            <h2>Payment & Delivery</h2>
            <div class="info-grid">
                <div class="info-item">
                    <strong>Payment Method:</strong>
                    <span><?php echo htmlspecialchars($order['payment']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Delivery Type:</strong>
                    <span><?php echo htmlspecialchars($order['deliverytype']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Delivery Price:</strong>
                    <span>$<?php echo number_format($order['deliveryprice'], 2); ?></span>
                </div>
                <?php if ($order['deliverydate']): ?>
                <div class="info-item">
                    <strong>Delivery Date:</strong>
                    <span><?php echo date('F j, Y', strtotime($order['deliverydate'])); ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="order-section">
            <h2>Order Items</h2>
            <table class="order-items">
    <thead>
        <tr>
            <th>Item</th>
            <th>Type</th>
            <th>Unit Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($items as $item): ?>
        <tr>
            <td data-label="Item"><?php echo htmlspecialchars($item['itemName'] ?? $item['prebuildName']); ?></td>
            <td data-label="Type"><?php echo $item['itemid'] ? 'Individual Item' : 'Prebuilt PC'; ?></td>
            <td data-label="Unit Price">$<?php echo number_format($item['price'], 2); ?></td>
            <td data-label="Quantity"><?php echo htmlspecialchars($item['quantity']); ?></td>
            <td data-label="Subtotal">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
            <div class="order-total">
                <p><strong>Delivery Fee:</strong> $<?php echo number_format($order['deliveryprice'], 2); ?></p>
                <p><strong>Total Amount:</strong> $<?php echo number_format($order['totalprice'], 2); ?></p>
            </div>
        </div>

        <div class="action-buttons no-print">
            <button class="print-btn" onclick="window.print()">
                <i class="fas fa-print"></i> Print Receipt
            </button>
            <button class="back-btn" onclick="window.location.href='userprofile.php'">
                <i class="fas fa-arrow-left"></i> Back to Profile
            </button>
        </div>
    </div>

    <?php include('footer.php'); ?>
</body>
</html>