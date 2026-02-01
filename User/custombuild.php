<?php 
session_start();
include('../Admin/dbconnect.php');

$isLoggedIn = isset($_SESSION['UDMINID']);
if(!$isLoggedIn) {
    header("Location: loginregister.php");
    exit();
}
$userID = $isLoggedIn ? intval($_SESSION['UDMINID']) : null; 
// Define core component types (excluding laptops, monitors, accessories)
$coreComponents = ['CPU', 'MotherBoard', 'RAM', 'GPU', 'Storage', 'Power Supply', 'Casing', 'CPU Cooler'];

// Initialize session build with all required keys
if (!isset($_SESSION['pc_build'])) {
    $_SESSION['pc_build'] = [
        'components' => [],
        'total_price' => 0,
        'compatibility' => [
            'socket_type' => null,
            'memory_type' => null,
            'ram_slots' => null,
            'ram_used' => 0
        ]
    ];
}

// Ensure all compatibility keys exist (backward compatibility)
if (!isset($_SESSION['pc_build']['compatibility'])) {
    $_SESSION['pc_build']['compatibility'] = [
        'socket_type' => null,
        'memory_type' => null,
        'ram_slots' => null,
        'ram_used' => 0
    ];
} else {
    // Initialize any missing compatibility keys
    $_SESSION['pc_build']['compatibility'] = array_merge([
        'socket_type' => null,
        'memory_type' => null,
        'ram_slots' => null,
        'ram_used' => 0
    ], $_SESSION['pc_build']['compatibility']);
}

// Handle saving the build to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_to_cart'])) {
    if (!empty($_SESSION['pc_build']['components'])) {
        // Prepare the build data in the format expected by cart.php
        $buildData = [
            'build-date' => date('Y-m-d H:i:s'),
            'configuration-parts' => [],
            'configuration-total' => $_SESSION['pc_build']['total_price']
        ];
        
        // Convert components to the format expected by cart.php
        foreach ($_SESSION['pc_build']['components'] as $type => $component) {
            if ($type === 'RAM') {
                foreach ($component as $ram) {
                    $buildData['configuration-parts'][] = [
                        'item-id' => $ram['id'],
                        'name' => $ram['name'],
                        'price' => $ram['price'] / $ram['quantity'], // Price per unit
                        'image' => $ram['image'],
                        'type' => $type,
                        'quantity' => $ram['quantity']
                    ];
                }
            } else {
                $buildData['configuration-parts'][] = [
                    'item-id' => $component['id'],
                    'name' => $component['name'],
                    'price' => $component['price'],
                    'image' => $component['image'],
                    'type' => $type,
                    'quantity' => 1
                ];
            }
        }
        
        // Initialize cart if not exists
        if (!isset($_SESSION['pc-cart'])) {
            $_SESSION['pc-cart'] = [
                'standard-items' => [],
                'custom-configs' => []
            ];
        }
        
        // Generate unique build ID
        $buildId = uniqid('build_');
        $_SESSION['pc-cart']['custom-configs'][$buildId] = $buildData;
        
        // Clear the current build
        $_SESSION['pc_build'] = [
            'components' => [],
            'total_price' => 0,
            'compatibility' => [
                'socket_type' => null,
                'memory_type' => null,
                'ram_slots' => null,
                'ram_used' => 0
            ]
        ];
        
        // Redirect to cart page
        header("Location: cart.php");
        exit();
    }
}

// Handle component actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add_component') {
        $itemId = $_POST['item_id'];
        $componentType = $_POST['component_type'];
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        
        // Get component details
        $query = "SELECT i.*, it.ItemType 
                 FROM item i
                 JOIN itemtype it ON i.ItemtypeId = it.ItemtypeId
                 WHERE i.ItemId = ? AND i.RemainingItems > 0";
        $stmt = mysqli_prepare($connect, $query);
        mysqli_stmt_bind_param($stmt, "s", $itemId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($component = mysqli_fetch_assoc($result)) {
            // Check compatibility
            if (isComponentCompatible($componentType, $component)) {
                // For RAM, handle quantity
                if ($componentType === 'RAM') {
                    $maxRam = ($_SESSION['pc_build']['compatibility']['ram_slots'] ?? PHP_INT_MAX) - 
                              ($_SESSION['pc_build']['compatibility']['ram_used'] ?? 0);
                    $quantity = min($quantity, $maxRam, $component['RemainingItems']);
                    
                    if ($quantity > 0) {
                        $_SESSION['pc_build']['components'][$componentType][] = [
                            'id' => $component['ItemId'],
                            'name' => $component['Name'],
                            'price' => $component['Price'] * $quantity,
                            'image' => $component['Itemimage'],
                            'type' => $component['ItemType'],
                            'quantity' => $quantity,
                            'memory_type' => $component['MemoryType'] ?? null
                        ];
                        $_SESSION['pc_build']['compatibility']['ram_used'] += $quantity;
                    }
                } else {
                    $_SESSION['pc_build']['components'][$componentType] = [
                        'id' => $component['ItemId'],
                        'name' => $component['Name'],
                        'price' => $component['Price'],
                        'image' => $component['Itemimage'],
                        'type' => $component['ItemType'],
                        'socket_type' => $component['SocketType'] ?? null,
                        'memory_type' => $component['MemoryType'] ?? null,
                        'ram_slots' => $component['RAMSlots'] ?? null
                    ];
                    
                    // Update compatibility rules when CPU or motherboard is selected
                    if ($componentType === 'CPU') {
                        $_SESSION['pc_build']['compatibility']['socket_type'] = $component['SocketType'] ?? null;
                    } elseif ($componentType === 'MotherBoard') {
                        $_SESSION['pc_build']['compatibility']['memory_type'] = $component['MemoryType'] ?? null;
                        $_SESSION['pc_build']['compatibility']['ram_slots'] = $component['RAMSlots'] ?? null;
                        $_SESSION['pc_build']['compatibility']['ram_used'] = 0;
                        
                        // Clear existing RAM if memory type changed
                        if (isset($_SESSION['pc_build']['components']['RAM'])) {
                            $currentRamType = $_SESSION['pc_build']['components']['RAM'][0]['memory_type'] ?? null;
                            if ($currentRamType !== $component['MemoryType']) {
                                $_SESSION['pc_build']['compatibility']['ram_used'] = 0;
                                unset($_SESSION['pc_build']['components']['RAM']);
                            }
                        }
                    }
                }
                
                updateTotalPrice();
            }
        }
    } 
    elseif (isset($_POST['action']) && $_POST['action'] === 'remove_component') {
        $componentType = $_POST['component_type'];
        $index = $_POST['index'] ?? null;
        
        if (isset($_SESSION['pc_build']['components'][$componentType])) {
            // For RAM, handle quantity and index
            if ($componentType === 'RAM' && $index !== null) {
                if (isset($_SESSION['pc_build']['components']['RAM'][$index])) {
                    $_SESSION['pc_build']['compatibility']['ram_used'] -= 
                        $_SESSION['pc_build']['components']['RAM'][$index]['quantity'];
                    unset($_SESSION['pc_build']['components']['RAM'][$index]);
                    
                    // Reindex array
                    $_SESSION['pc_build']['components']['RAM'] = array_values(
                        $_SESSION['pc_build']['components']['RAM']
                    );
                }
            } else {
                // Reset compatibility rules if removing CPU or motherboard
                if ($componentType === 'CPU') {
                    $_SESSION['pc_build']['compatibility']['socket_type'] = null;
                } elseif ($componentType === 'MotherBoard') {
                    $_SESSION['pc_build']['compatibility']['memory_type'] = null;
                    $_SESSION['pc_build']['compatibility']['ram_slots'] = null;
                    $_SESSION['pc_build']['compatibility']['ram_used'] = 0;
                }
                
                unset($_SESSION['pc_build']['components'][$componentType]);
            }
            
            updateTotalPrice();
        }
    }
}

// Check component compatibility with null checks
function isComponentCompatible($componentType, $component) {
    // Always allow if no compatibility rules exist yet
    if (empty($_SESSION['pc_build']['components'])) {
        return true;
    }
    
    // Check CPU socket compatibility for motherboards
    if ($componentType === 'MotherBoard') {
        $currentSocket = $_SESSION['pc_build']['compatibility']['socket_type'] ?? null;
        return $currentSocket === null || $component['SocketType'] === $currentSocket;
    }
    
    // Check RAM memory type compatibility
    if ($componentType === 'RAM') {
        $currentMemoryType = $_SESSION['pc_build']['compatibility']['memory_type'] ?? null;
        return $currentMemoryType === null || $component['MemoryType'] === $currentMemoryType;
    }
    
    // For other components, no specific compatibility checks
    return true;
}

// Update total price in session
function updateTotalPrice() {
    $total = 0;
    if (isset($_SESSION['pc_build']['components'])) {
        foreach ($_SESSION['pc_build']['components'] as $type => $components) {
            if ($type === 'RAM') {
                foreach ($components as $ram) {
                    $total += $ram['price'];
                }
            } else {
                $total += $components['price'];
            }
        }
    }
    $_SESSION['pc_build']['total_price'] = $total;
}

// Get core component types with descriptions
$componentTypesQuery = "SELECT * FROM itemtype WHERE ItemType IN ('" . implode("','", $coreComponents) . "')";
$componentTypesResult = mysqli_query($connect, $componentTypesQuery);
$componentTypes = [];
while ($row = mysqli_fetch_assoc($componentTypesResult)) {
    $componentTypes[$row['ItemType']] = $row;
}
?>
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
<button class="pcb-toggle-sidebar">Show Build <i class='bx bx-buildings'></i></button>
<div class="pcb-container">
    <!-- Modified Sidebar with close button -->
    <div class="pcb-sidebar">
        <button class="pcb-close-sidebar">&times;</button>
            <h2 class="pcb-selected-title">Your Build</h2>
            
            <?php if (!empty($_SESSION['pc_build']['components'])): ?>
                <?php foreach ($_SESSION['pc_build']['components'] as $type => $components): ?>
                    <?php if ($type === 'RAM'): ?>
                        <?php foreach ($components as $index => $ram): ?>
                            <div class="pcb-selected-item">
                                <img src="../Admin/<?= $ram['image'] ?>" alt="<?= $ram['name'] ?>">
                                <div class="pcb-selected-details">
                                    <div class="pcb-selected-name"><?= $ram['name'] ?> (×<?= $ram['quantity'] ?>)</div>
                                    <div class="pcb-selected-type"><?= $type ?></div>
                                    <div class="pcb-selected-price">$<?= number_format($ram['price'], 2) ?></div>
                                </div>
                                <form method="post">
                                    <input type="hidden" name="action" value="remove_component">
                                    <input type="hidden" name="component_type" value="<?= $type ?>">
                                    <input type="hidden" name="index" value="<?= $index ?>">
                                    <button type="submit" class="pcb-remove-btn" title="Remove">×</button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="pcb-selected-item">
                            <img src="../Admin/<?= $components['image'] ?>" alt="<?= $components['name'] ?>">
                            <div class="pcb-selected-details">
                                <div class="pcb-selected-name"><?= $components['name'] ?></div>
                                <div class="pcb-selected-type"><?= $type ?></div>
                                <div class="pcb-selected-price">$<?= number_format($components['price'], 2) ?></div>
                            </div>
                            <form method="post">
                                <input type="hidden" name="action" value="remove_component">
                                <input type="hidden" name="component_type" value="<?= $type ?>">
                                <button type="submit" class="pcb-remove-btn" title="Remove">×</button>
                            </form>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: #7f8c8d; text-align: center; margin-top: 20px;">No components selected yet</p>
            <?php endif; ?>
            
            <div class="pcb-total-price">Total: $<?= number_format($_SESSION['pc_build']['total_price'], 2) ?></div>
            
            <!-- Modified the form to save to cart -->
            <form method="post">
                <button type="submit" name="save_to_cart" class="pcb-checkout-btn" <?= empty($_SESSION['pc_build']['components']) ? 'disabled' : '' ?>>Save to Cart</button>
            </form>
            
            <?php if ($_SESSION['pc_build']['compatibility']['ram_slots']): ?>
                <div class="pcb-compatibility-note" style="margin-top: 20px; text-align: center;">
                    RAM Slots:  <?= $_SESSION['pc_build']['compatibility']['ram_slots'] ?> Slots
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Component Selection -->
        <div class="pcb-main">
            <?php foreach ($componentTypes as $type => $typeData): ?>
                <div class="pcb-component-section">
                    <div class="pcb-section-header">
                        <h3 class="pcb-section-title"><?= $type ?></h3>
                        <p class="pcb-section-desc"><?= $typeData['Description'] ?></p>
                    </div>
                    
                    <div class="pcb-components-grid">
                        <?php
                        // Build WHERE clause based on compatibility
                        $whereClause = "WHERE i.ItemtypeId = '" . $typeData['ItemtypeId'] . "' AND i.RemainingItems > 0";
                        
                        if ($type === 'MotherBoard' && $_SESSION['pc_build']['compatibility']['socket_type']) {
                            $whereClause .= " AND i.SocketType = '" . $_SESSION['pc_build']['compatibility']['socket_type'] . "'";
                        }
                        
                       
                        
                        $query = "SELECT i.* FROM item i $whereClause";
                        $result = mysqli_query($connect, $query);
                        
                        while ($component = mysqli_fetch_assoc($result)):
                            $isSelected = false;
                            if ($type === 'RAM') {
                                if (isset($_SESSION['pc_build']['components']['RAM'])) {
                                    foreach ($_SESSION['pc_build']['components']['RAM'] as $ram) {
                                        if ($ram['id'] === $component['ItemId']) {
                                            $isSelected = true;
                                            break;
                                        }
                                    }
                                }
                            } else {
                                $isSelected = isset($_SESSION['pc_build']['components'][$type]) && 
                                              $_SESSION['pc_build']['components'][$type]['id'] === $component['ItemId'];
                            }
                            
                            // Calculate max quantity for RAM
                            $maxQuantity = 1;
                            $availableQuantity = $component['RemainingItems'];
                            if ($type === 'RAM') {
                                if ($_SESSION['pc_build']['compatibility']['ram_slots']) {
                                    $maxQuantity = min(
                                        $availableQuantity,
                                        $_SESSION['pc_build']['compatibility']['ram_slots'] - $_SESSION['pc_build']['compatibility']['ram_used']
                                    );
                                } else {
                                    $maxQuantity = $availableQuantity;
                                }
                            }
                        ?>
                            <div class="pcb-component-card <?= $isSelected ? 'selected' : '' ?>">
                                <img src="../Admin/<?= $component['Itemimage'] ?>" class="pcb-component-img" alt="<?= $component['Name'] ?>">
                                <div class="pcb-card-body">
                                    <h4 class="pcb-component-name"><?= $component['Name'] ?></h4>
                                    <div class="pcb-component-price">$<?= number_format($component['Price'], 2) ?></div>
                                    
                                    <?php if ($type === 'CPU'): ?>
                                        <div class="pcb-component-spec">Socket: <?= $component['SocketType'] ?></div>
                                    <?php elseif ($type === 'MotherBoard'): ?>
                                        <div class="pcb-component-spec">Socket: <?= $component['SocketType'] ?></div>
                                        <div class="pcb-component-spec">Slots: <?= $component['RAMSlots'] ?></div>
                                    <?php elseif ($type === 'RAM'): ?>
                                        <div class="pcb-component-spec">Type: <?= $component['MemoryType'] ?></div>
                                        <div class="pcb-component-spec">Size: <?= $component['MemorySize'] ?>GB</div>
                                        <div class="pcb-component-spec">Available: <?= $component['RemainingItems'] ?></div>
                                    <?php endif; ?>
                                    
                                    <p class="pcb-component-desc"><?= substr($component['Description'], 0, 100) ?>...</p>
                                    
                                    <?php if ($type === 'RAM'): ?>
                                        <div class="pcb-quantity-controls">
                                            <button type="button" class="pcb-quantity-btn minus">-</button>
                                            <input type="number" class="pcb-quantity-input" 
                                                   value="1" min="1" max="<?= $maxQuantity ?>" 
                                                   data-max="<?= $maxQuantity ?>">
                                            <button type="button" class="pcb-quantity-btn plus">+</button>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <form method="post">
                                        <input type="hidden" name="action" value="add_component">
                                        <input type="hidden" name="component_type" value="<?= $type ?>">
                                        <input type="hidden" name="item_id" value="<?= $component['ItemId'] ?>">
                                        <?php if ($type === 'RAM'): ?>
                                            <input type="hidden" name="quantity" value="1" class="pcb-quantity-submit">
                                        <?php endif; ?>
                                        <button type="submit" class="pcb-select-btn <?= $isSelected ? 'selected' : '' ?>"
                                                <?= $maxQuantity < 1 ? 'disabled' : '' ?>>
                                            <?= $isSelected ? 'Selected' : ($maxQuantity < 1 ? 'Out of Stock' : 'Select') ?>
                                        </button>
                                    </form>
                                    
                                    <?php if ($maxQuantity < 1): ?>
                                        <div class="pcb-compatibility-note">
                                            <?= $availableQuantity < 1 ? 'Out of stock' : 'No available slots' ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        // Quantity controls for RAM
        document.querySelectorAll('.pcb-quantity-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const isPlus = this.classList.contains('plus');
                const input = this.parentElement.querySelector('.pcb-quantity-input');
                const submitInput = this.parentElement.parentElement.querySelector('.pcb-quantity-submit');
                let value = parseInt(input.value);
                const max = parseInt(input.dataset.max);
                
                if (isPlus && value < max) {
                    value++;
                } else if (!isPlus && value > 1) {
                    value--;
                }
                
                input.value = value;
                if (submitInput) {
                    submitInput.value = value;
                }
            });
        });
        
        // Manual quantity input validation
        document.querySelectorAll('.pcb-quantity-input').forEach(input => {
            input.addEventListener('change', function() {
                let value = parseInt(this.value);
                const max = parseInt(this.dataset.max);
                
                if (isNaN(value) || value < 1) {
                    value = 1;
                } else if (value > max) {
                    value = max;
                }
                
                this.value = value;
                const submitInput = this.parentElement.parentElement.querySelector('.pcb-quantity-submit');
                if (submitInput) {
                    submitInput.value = value;
                }
            });
        });
  
    // Toggle mobile sidebar
    const toggleBtn = document.querySelector('.pcb-toggle-sidebar');
    const sidebar = document.querySelector('.pcb-sidebar');
    const closeBtn = document.querySelector('.pcb-close-sidebar');
    const overlay = document.createElement('div');
    overlay.className = 'pcb-sidebar-overlay';

    // Insert overlay after sidebar
    sidebar.parentNode.insertBefore(overlay, sidebar.nextSibling);

    toggleBtn.addEventListener('click', () => {
        sidebar.classList.add('active');
    });

    closeBtn.addEventListener('click', () => {
        sidebar.classList.remove('active');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.remove('active');
    });

    // Close sidebar when clicking outside
    document.addEventListener('click', (e) => {
        if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
            sidebar.classList.remove('active');
        }
    });
</script>
<?php include('footer.php'); ?>
</body>
</html>
