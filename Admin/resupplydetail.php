<?php
session_start();
include('dbconnect.php');

if (!isset($_SESSION['ADMINID'])) {
    header('Location: index.php');
    exit();
}

// Get resupply ID from URL
if (!isset($_GET['ctID'])) {
    die("Resupply ID not provided");
}
$resupplyId = mysqli_real_escape_string($connect, $_GET['ctID']);

// Fetch resupply header details
$resupplyQuery = "SELECT r.*, s.Suppliername, s.Companyname, s.email as supplierEmail, 
                  s.Phonenumber as supplierPhone, s.address as supplierAddress,
                  st.Username as staffName, st.email as staffEmail
               FROM Resupplyed r 
               JOIN Supplier s ON r.SupplierID = s.SupplierID 
               JOIN Staff st ON r.StaffID = st.StaffID 
               WHERE r.ResupplyID = '$resupplyId'";
$resupplyResult = mysqli_query($connect, $resupplyQuery);

if (!$resupplyResult || mysqli_num_rows($resupplyResult) == 0) {
    die("Resupply order not found");
}
$resupply = mysqli_fetch_assoc($resupplyResult);

// Fetch resupply items
$itemsQuery = "SELECT rd.*, i.Name as itemName 
               FROM resupplyetail rd 
               JOIN item i ON rd.ItemId = i.ItemId 
               WHERE rd.ResupplyID = '$resupplyId'";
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
    <title>Resupply Details - <?php echo htmlspecialchars($resupply['ResupplyID']); ?></title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="adminCSS.css">

<body>
    <?php include('AdminNAV.php'); ?>
    <div class="MainPage">
    <div class="rsd-container">
        <div class="rsd-header">
            <h1>Resupply Order #<?php echo htmlspecialchars($resupply['ResupplyID']); ?></h1>
            <p>Date: <?php echo date('F j, Y', strtotime($resupply['date'])); ?></p>
            <p>Status: 
                <span class="rsd-status-badge rsd-status-<?php echo strtolower($resupply['status']); ?>">
                    <?php echo htmlspecialchars($resupply['status']); ?>
                </span>
            </p>
        </div>

        <div class="rsd-section">
            <h2>Supplier Information</h2>
            <div class="rsd-info-grid">
                <div class="rsd-info-item">
                    <strong>Supplier Name:</strong>
                    <span><?php echo htmlspecialchars($resupply['Suppliername']); ?></span>
                </div>
                    <div class="info-item">
                        <strong>Company:</strong>
                        <span><?php echo htmlspecialchars($resupply['Companyname']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Email:</strong>
                        <span><?php echo htmlspecialchars($resupply['supplierEmail']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Phone:</strong>
                        <span><?php echo htmlspecialchars($resupply['supplierPhone']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Address:</strong>
                        <span><?php echo htmlspecialchars($resupply['supplierAddress']); ?></span>
                    </div>
                </div>
            </div>

            <div class="resupply-section">
                <h2>Staff Information</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Staff Name:</strong>
                        <span><?php echo htmlspecialchars($resupply['staffName']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Staff Email:</strong>
                        <span><?php echo htmlspecialchars($resupply['staffEmail']); ?></span>
                    </div>
                </div>
            </div>

            <div class="resupply-section">
                <h2>Order Description</h2>
                <div class="info-item">
                    <p><?php echo htmlspecialchars($resupply['Description']); ?></p>
                </div>
            </div>

            <div class="rsd-section">
            <h2>Resupply Items</h2>
            <table class="rsd-items-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Unit Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td data-label="Item"><?php echo htmlspecialchars($item['itemName']); ?></td>
                            <td data-label="Unit Price">$<?php echo number_format($item['Price'], 2); ?></td>
                            <td data-label="Quantity"><?php echo htmlspecialchars($item['quantity']); ?></td>
                            <td data-label="Subtotal">$<?php echo number_format($item['Price'] * $item['quantity'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    </table>
            <div class="rsd-total">
                <p><strong>Total Amount:</strong> $<?php echo number_format($resupply['TotalPrice'], 2); ?></p>
            </div>
        </div>

        <div class="rsd-action-buttons rsd-no-print">
            <button class="rsd-print-btn" onclick="window.print()">
                <i class="fas fa-print"></i> Print Receipt
            </button>
            <button class="rsd-back-btn" onclick="window.location.href='Resupply.php'">
                <i class="fas fa-arrow-left"></i> Back to Resupply List
            </button>
        </div>
    </div>
</div>
</body>
</html>