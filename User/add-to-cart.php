<?php
// add-to-cart.php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_custom_build') {
    
    // Initialize cart if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [
            'products' => [],
            'custom_builds' => []
        ];
    }

    // Verify we have components
    if (!empty($_SESSION['pc_build']['components'])) {
        
        // Generate unique build ID
        $buildId = 'build_' . uniqid();
        
        // Save to cart
        $_SESSION['cart']['custom_builds'][$buildId] = [
            'components' => $_SESSION['pc_build']['components'],
            'total' => $_SESSION['pc_build']['total_price'],
            'created_at' => date('Y-m-d H:i:s')
        ];

        // Clear builder session (optional)
        // unset($_SESSION['pc_build']);

        // Redirect with success
        $_SESSION['message'] = "Custom build added to cart!";
        header("Location: cart.php");
        exit();
    }
}

// If no components, redirect back
header("Location: pc-builder.php");
exit();
?>