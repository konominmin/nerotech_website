<?php
session_start();
include('dbconnect.php');

header('Content-Type: application/json');

// Get new orders count
$newOrdersQuery = "SELECT COUNT(*) AS new_orders 
                   FROM `order` 
                   WHERE status = 'Pending' 
                   AND date >= DATE_SUB(NOW(), INTERVAL 1 DAY)";
$newOrdersResult = mysqli_query($connect, $newOrdersQuery);
$newOrdersData = mysqli_fetch_assoc($newOrdersResult);

// Get low stock count
$lowStockQuery = "SELECT COUNT(*) AS low_stock 
                  FROM item 
                  WHERE RemainingItems < 5 AND RemainingItems > 0";
$lowStockResult = mysqli_query($connect, $lowStockQuery);
$lowStockData = mysqli_fetch_assoc($lowStockResult);

echo json_encode([
    'new_orders' => $newOrdersData['new_orders'] ?? 0,
    'low_stock' => $lowStockData['low_stock'] ?? 0
]);
?>