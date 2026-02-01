<?php
session_start();
include('dbconnect.php');

if (!isset($_SESSION['ADMINID'])) {
    header('Location: index.php');
    exit();
}

// Get order ID from URL
if (!isset($_GET['ctID'])) {
    die("Order ID not provided");
}
$orderId = mysqli_real_escape_string($connect, $_GET['ctID']);

// Fetch order details
$orderQuery = "SELECT o.*, c.Username, c.email, c.Phonenumber 
               FROM `order` o 
               JOIN Customer c ON o.CustomerID = c.CustomerID 
               WHERE o.orderid = '$orderId'";
$orderResult = mysqli_query($connect, $orderQuery);

if (!$orderResult || mysqli_num_rows($orderResult) == 0) {
    die("Order not found");
}
$order = mysqli_fetch_assoc($orderResult);

// Fetch order items
$itemsQuery = "SELECT od.*, i.Name as itemName, p.Name as prebuildName 
               FROM orderdetail od 
               LEFT JOIN item i ON od.itemid = i.ItemId 
               LEFT JOIN Prebuild p ON od.PrebuildID = p.PrebuildID 
               WHERE od.orderid = '$orderId'";
$itemsResult = mysqli_query($connect, $itemsQuery);
$items = [];
while ($row = mysqli_fetch_assoc($itemsResult)) {
    $items[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - <?php echo htmlspecialchars($order['orderid']); ?></title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="adminCSS.css">

</head>
<body >
    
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
            <button class="back-btn" onclick="window.location.href='orderList.php'">
                <i class="fas fa-arrow-left"></i> Back to Profile
            </button>
        </div>
    </div>

</body>
</html>