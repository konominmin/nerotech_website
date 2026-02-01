<?php
session_start();
include('dbconnect.php');

if (!isset($_SESSION['ADMINID'])) {
    echo "<script>
            alert('Login Again');
            window.location.href='index.php';
          </script>";
    exit();
}
else
{
    function generateAutoID($table, $column, $prefix, $connect) {
        // Get last inserted ID
        $query = "SELECT $column FROM $table WHERE $column LIKE '$prefix%' ORDER BY $column DESC LIMIT 1";
        $result = mysqli_query($connect, $query);
    
        if (!$result) {
            die("Error fetching last ID: " . mysqli_error($connect));
        }
    
        if ($row = mysqli_fetch_assoc($result)) {
            $lastID = $row[$column]; // Get last ID
            $num = (int)substr($lastID, strlen($prefix)) + 1; // Extract number and increment
        } else {
            $num = 1; // Start from 1 if no records exist
        }
    
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT); // Format to PT-0001
    }
    if (isset($_POST['btnpbsave'])) {
        mysqli_begin_transaction($connect);
        try {
            $orderID = generateAutoID('`order`', 'orderid', 'ORD-', $connect);
            $customerID = mysqli_real_escape_string($connect, $_POST['cbbcustomer']);
            $address = mysqli_real_escape_string($connect, $_POST['csaddress']);
            $payment = mysqli_real_escape_string($connect, $_POST['cbbpautype']);
            $totalPrice = (float)$_POST['txtPRrice'];
            $date = date('Y-m-d');
    
            // Check customer exists
            $customerCheckQuery = "SELECT * FROM customer WHERE CustomerID = '$customerID'";
            $customerCheckResult = mysqli_query($connect, $customerCheckQuery);
            if (!$customerCheckResult || mysqli_num_rows($customerCheckResult) == 0) {
                throw new Exception("CustomerID '$customerID' does not exist.");
            }
    
            // Insert into order table
            $orderQuery = "INSERT INTO `order` (orderid, CustomerID, Address, totalprice, payment, date, status, deliverytype)
                            VALUES ('$orderID', '$customerID', '$address', $totalPrice, '$payment', '$date', 'Pending', 'free')";
            if (!mysqli_query($connect, $orderQuery)) {
                throw new Exception("Order insert failed: " . mysqli_error($connect));
            }
    
            // Process Prebuild Items
            if (!empty($_POST['cobbPrebuildMain'])) {
                $prebuildID = mysqli_real_escape_string($connect, $_POST['cobbPrebuildMain']);
            
                if (!isset($orderID)) {
                    throw new Exception("Order must be created first.");
                }
            
                mysqli_begin_transaction($connect);
            
                try {
                    $detailQuery = "SELECT ItemId, quantity FROM Prebuilddetail WHERE PrebuildID = '$prebuildID'";
                    $detailResult = mysqli_query($connect, $detailQuery);
                    if (!$detailResult) throw new Exception("Prebuild query failed: " . mysqli_error($connect));
            
                    if (mysqli_num_rows($detailResult) == 0) {
                        throw new Exception("No items in this prebuild.");
                    }
            
                    while ($item = mysqli_fetch_assoc($detailResult)) {
                        $itemID = $item['ItemId'];
                        $qty = $item['quantity'];
            
                        // Get Price (corrected column case: ItemId)
                        $priceQuery = "SELECT Price FROM item WHERE ItemId = '$itemID'";
                        $priceResult = mysqli_query($connect, $priceQuery);
                        if (!$priceResult || mysqli_num_rows($priceResult) == 0) {
                            throw new Exception("Price not found for item $itemID.");
                        }
                        $priceRow = mysqli_fetch_assoc($priceResult);
                        $price = $priceRow['Price'];
            
                        // Stock Check (corrected table: item)
                        $stockQuery = "SELECT RemainingItems FROM item WHERE ItemId = '$itemID' FOR UPDATE";
                        $stockResult = mysqli_query($connect, $stockQuery);
                        $stockRow = mysqli_fetch_assoc($stockResult);
                        if ($stockRow['RemainingItems'] < $qty) {
                            throw new Exception("Insufficient stock for item $itemID.");
                        }
            
                        // Update Stock (corrected table: item)
                        $updateStock = "UPDATE item SET RemainingItems = RemainingItems - $qty WHERE ItemId = '$itemID'";
                        if (!mysqli_query($connect, $updateStock)) {
                            throw new Exception("Stock update failed: " . mysqli_error($connect));
                        }
            
                        // Insert into Order Details
                        $insertDetail = "INSERT INTO orderdetail (OrderID, ItemID, PrebuildID, price, quantity)
                                         VALUES ('$orderID', '$itemID', '$prebuildID', '$price', '$qty')";
                        if (!mysqli_query($connect, $insertDetail)) {
                            throw new Exception("Order detail insertion failed: " . mysqli_error($connect));
                        }
                    }
            
                    mysqli_commit($connect);
                } catch (Exception $e) {
                    mysqli_rollback($connect);
                    throw $e;
                }
            }
    
            // Process Additional Items (from cobbPrebuildItems[])
            if (!empty($_POST['cobbPrebuildItems']) && is_array($_POST['cobbPrebuildItems'])) {
                foreach ($_POST['cobbPrebuildItems'] as $index => $itemID) {
                    $itemID = mysqli_real_escape_string($connect, $itemID);
                    $qty = (int)$_POST['cobbcptitems_qty'][$index];
    
                    if ($qty <= 0) {
                        throw new Exception("Invalid quantity for item $itemID");
                    }
    
                    // Stock check
                    $stockQuery = "SELECT RemainingItems, Price FROM item WHERE ItemId = '$itemID' FOR UPDATE";
                    $stockResult = mysqli_query($connect, $stockQuery);
                    if (!$stockResult) throw new Exception("Stock query failed: " . mysqli_error($connect));
                    $stockData = mysqli_fetch_assoc($stockResult);
    
                    if ($stockData['RemainingItems'] < $qty) {
                        throw new Exception("Insufficient stock for item $itemID");
                    }
    
                    // Insert into orderdetail (without PrebuildID)
                    $insertDetail = "INSERT INTO orderdetail (orderid, itemid, price, quantity)
                                      VALUES ('$orderID', '$itemID', {$stockData['Price']}, $qty)";
                    if (!mysqli_query($connect, $insertDetail)) {
                        throw new Exception("Detail insert failed: " . mysqli_error($connect));
                    }
    
                    // Update stock
                    $updateStock = "UPDATE item SET RemainingItems = RemainingItems - $qty WHERE ItemId = '$itemID'";
                    if (!mysqli_query($connect, $updateStock)) {
                        throw new Exception("Stock update failed: " . mysqli_error($connect));
                    }
                }
            }
    
            mysqli_commit($connect);
            echo "<script>alert('Order created successfully!'); window.location.href = 'orderList.php';</script>";
        } catch (Exception $e) {
            mysqli_rollback($connect);
            error_log("Order creation error: " . $e->getMessage());
            echo "<script>alert('Error: " . addslashes($e->getMessage()) . "');</script>";
        }
    }
    function insertItem($connect, $orderID, $itemID, $quantity) {
        if (!empty($itemID) && $quantity > 0) {
            mysqli_begin_transaction($connect);
            
            try {
                // Lock item row for update
                $stockQuery = "SELECT Price, RemainingItems FROM item WHERE ItemId = ? FOR UPDATE";
                $stmt = mysqli_prepare($connect, $stockQuery);
                mysqli_stmt_bind_param($stmt, "s", $itemID);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                
                if ($row = mysqli_fetch_assoc($result)) {
                    $price = $row['Price'];
                    $remaining = $row['RemainingItems'];
                    
                    if ($remaining < $quantity) {
                        throw new Exception("Insufficient stock for $itemID (Available: $remaining)");
                    }
                    
                    // Insert order detail with PrebuildID as NULL
                    $detailQuery = "INSERT INTO orderdetail (orderid, itemid, PrebuildID, price, quantity) 
                                   VALUES (?, ?, NULL, ?, ?)"; // Modified line
                    $stmt = mysqli_prepare($connect, $detailQuery);
                    mysqli_stmt_bind_param($stmt, "ssdi", $orderID, $itemID, $price, $quantity); // Adjusted parameters
                    
                    if (!mysqli_stmt_execute($stmt)) {
                        throw new Exception("Failed to insert order detail for $itemID");
                    }
                    
                    // Update stock (unchanged)
                    $updateQuery = "UPDATE item SET RemainingItems = RemainingItems - ? WHERE ItemId = ?";
                    $stmtUpdate = mysqli_prepare($connect, $updateQuery);
                    mysqli_stmt_bind_param($stmtUpdate, "is", $quantity, $itemID);
                    
                    if (!mysqli_stmt_execute($stmtUpdate)) {
                        throw new Exception("Failed to update stock for $itemID");
                    }
                    
                    mysqli_commit($connect);
                    return true;
                }
                throw new Exception("Item $itemID not found");
            } catch (Exception $e) {
                mysqli_rollback($connect);
                error_log($e->getMessage());
                return false;
            }
        }
        return false;
    }
if (isset($_POST['btncbsave'])) {
    $missingFields = [];
    $requiredFields = [
        'cbbcustomer' => 'Customer',
        'csaddress' => 'Address',
        'cobbCPU' => 'CPU',
        'cobbMotherBoard' => 'Motherboard',
        'cobbPowerSupply' => 'Power Supply',
        'cobbCasing' => 'Casing'
    ];

    foreach ($requiredFields as $field => $name) {
        if (empty($_POST[$field])) $missingFields[] = $name;
    }

    if (!empty($missingFields)) {
        echo "<script>alert('Missing required fields: " . implode(", ", $missingFields) . "');</script>";
        exit();
    }

    mysqli_begin_transaction($connect);

    try {
        $orderID = generateAutoID("`order`", "orderid", "O-", $connect);
        $customerID = mysqli_real_escape_string($connect, $_POST['cbbcustomer']);
        $address = mysqli_real_escape_string($connect, $_POST['csaddress']);
        $totalPrice = (float)$_POST['txtcbPrice'];
        $deliveryType = $totalPrice > 100 ? 'free' : 'paid';
        $deliveryPrice = $deliveryType === 'free' ? 0 : 50;

        // Insert main order
        $orderQuery = "INSERT INTO `order` (orderid, CustomerID, Address, totalprice, payment, 
                        date, status, deliverytype, deliveryprice) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($connect, $orderQuery);
        $date = date('Y-m-d');
        $payment = 'Cash';
        $status = 'Pending';
        
        mysqli_stmt_bind_param($stmt, "sssdssssd", 
            $orderID, $customerID, $address, $totalPrice, 
            $payment, $date, $status, $deliveryType, $deliveryPrice
        );
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Order creation failed: " . mysqli_error($connect));
        }

        // Process components
        $components = [
            'single' => [
                'cobbCPU' => 1,
                'cobbMotherBoard' => 1,
                'cobbGPU' => 1,
                'cobbPowerSupply' => 1,
                'cobbCasing' => 1,
                'cobbCooler' => 1,
                'cobbcbMonitor' => 1
            ],
            'multi' => [
                'cobbRAM' => 4,
                'cobbStorage' => 3,
                'cobbcsitems' => 10
            ]
        ];

        // Handle single-item components (unchanged)
        foreach ($components['single'] as $field => $maxQty) {
            if (!empty($_POST[$field])) {
                $itemID = mysqli_real_escape_string($connect, $_POST[$field]);
                if (!insertItem($connect, $orderID, $itemID, 1)) {
                    throw new Exception("Failed to process $field item: $itemID");
                }
            }
        }

        // Fixed multi-item handling
        foreach ($components['multi'] as $field => $maxTotal) {
            $items = $_POST[$field] ?? [];
            $quantities = $_POST[$field . '_qty'] ?? array_fill(0, count($items), 1);
            
            if (!empty($items)) {
                // Validate array lengths match
                if (count($items) !== count($quantities)) {
                    throw new Exception("Mismatch between items and quantities for $field");
                }
                
                $totalQty = array_sum($quantities);
                if ($totalQty > $maxTotal) {
                    throw new Exception("Maximum $maxTotal items allowed for $field");
                }
                
                foreach ($items as $index => $itemID) {
                    $qty = (int)($quantities[$index] ?? 1);
                    $itemID = mysqli_real_escape_string($connect, $itemID);
                    
                    if ($qty > 0 && !insertItem($connect, $orderID, $itemID, $qty)) {
                        throw new Exception("Failed to process $field item: $itemID");
                    }
                }
            }
        }

        mysqli_commit($connect);
        echo "<script>
                alert('Order created successfully!');
                window.location.href = 'orderList.php';
              </script>";
    } catch (Exception $e) {
        mysqli_rollback($connect);
        echo "<script>
                alert('Error: " . addslashes($e->getMessage()) . "');
                window.history.back();
              </script>";
    }
}
function insertitonly($connect) {
    if (isset($_POST['btnitsave'])) {
        mysqli_begin_transaction($connect);
        
        try {
            // Generate Order ID
            $orderID = generateAutoID('`order`', 'orderid', 'ORD-', $connect);
            
            // Get form data
            $customerID = mysqli_real_escape_string($connect, $_POST['cbbcustomer']);
            $address = mysqli_real_escape_string($connect, $_POST['csaddress']);
            $paymentType = mysqli_real_escape_string($connect, $_POST['cbbpautype']);
            $date = date('Y-m-d');
            $subtotal = 0;

            // Validate required fields
            if (empty($customerID)) throw new Exception("Customer is required");
            if (!isset($_POST['cobbMonitor'])) throw new Exception("At least one item is required");

            // Process order items
            $items = $_POST['cobbMonitor'];
            $quantities = $_POST['cobbcsitems_qty'];

            // Calculate subtotal
            foreach ($items as $index => $itemID) {
                $itemID = mysqli_real_escape_string($connect, $itemID);
                $qty = intval($quantities[$index]);

                // Get item details
                $itemQuery = "SELECT Price, RemainingItems FROM item WHERE ItemId = ?";
                $stmt = mysqli_prepare($connect, $itemQuery);
                mysqli_stmt_bind_param($stmt, 's', $itemID);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $item = mysqli_fetch_assoc($result);

                if (!$item) throw new Exception("Invalid item selected");
                if ($item['RemainingItems'] < $qty) throw new Exception("Insufficient stock for item $itemID");

                $subtotal += $item['Price'] * $qty;
            }

            // Calculate delivery cost
            if ($subtotal >= 1000) {
                $deliveryType = 'free';
                $deliveryPrice = 0;
            } else {
                $deliveryType = 'paid';
                $deliveryPrice = 100;
            }
            $totalPrice = $subtotal + $deliveryPrice;

            // Insert into order table
            $status = 'Pending';
            $orderQuery = "INSERT INTO `order` (orderid, CustomerID, Address, totalprice, payment, date, status, deliverytype, deliveryprice) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($connect, $orderQuery);
            mysqli_stmt_bind_param($stmt, 'sssdssssd', 
                $orderID, 
                $customerID, 
                $address, 
                $totalPrice, 
                $paymentType, 
                $date, 
                $status, 
                $deliveryType, 
                $deliveryPrice
            );
            
            if (!mysqli_stmt_execute($stmt)) throw new Exception("Failed to create order");

            // Process items again for order details and stock update
            foreach ($items as $index => $itemID) {
                $itemID = mysqli_real_escape_string($connect, $itemID);
                $qty = intval($quantities[$index]);

                // Insert order details
                $detailQuery = "INSERT INTO orderdetail (orderid, itemid, price, quantity) 
                                SELECT ?, ItemId, Price, ? FROM item WHERE ItemId = ?";
                $stmt = mysqli_prepare($connect, $detailQuery);
                mysqli_stmt_bind_param($stmt, 'sis', $orderID, $qty, $itemID);
                if (!mysqli_stmt_execute($stmt)) throw new Exception("Failed to add order details");

                // Update remaining items
                $updateQuery = "UPDATE item SET RemainingItems = RemainingItems - ? WHERE ItemId = ?";
                $stmt = mysqli_prepare($connect, $updateQuery);
                mysqli_stmt_bind_param($stmt, 'is', $qty, $itemID);
                if (!mysqli_stmt_execute($stmt)) throw new Exception("Failed to update stock");
            }

            mysqli_commit($connect);
            echo "<script>
                window.alert('Order placed successfully! Total: $' + " . number_format($totalPrice, 2) . " + ' (Delivery: $' + " . number_format($deliveryPrice, 2) . " + ')');
                window.location.href = 'orderList.php';
            </script>";
            exit;
        } catch (Exception $e) {
            mysqli_rollback($connect);
            echo "<script>
                window.alert('Error: " . addslashes($e->getMessage()) . "');
                window.location.href = 'orderList.php';
            </script>";
            exit;
        }
    }
}

insertitonly($connect);
}
if (isset($_GET['ctID'])) {
        $upcamtypeid = mysqli_real_escape_string($connect, $_GET['ctID']);
        $showquery = "SELECT  o.orderid , c.Username, o.Address, c.Phonenumber,  o.totalprice,  o.payment, o.date, o.status,  o.deliverydate,  o.deliverytype,  o.deliveryprice
                  FROM  `order` o JOIN  Customer c ON o.CustomerID = c.CustomerID  WHERE o.orderid='$upcamtypeid'";
        $result = mysqli_query($connect, $showquery);
    
        if (!$result) {
            die("Query Failed: " . mysqli_error($connect));
        }
    
        $arr = mysqli_fetch_array($result);
    
        if (!$arr) {
            die("No results found for Product  ID: " . $upcamtypeid);
        }
    }
    if(isset($_POST['btnupdate'])) {
        $orderID = mysqli_real_escape_string($connect, $_POST['txtproducteid']);
        $status = mysqli_real_escape_string($connect, $_POST['txtupstatus']);
        
        if($status == 'done') {
            // If status is 'done', update both status and delivery date (current date)
            $updatequery = "UPDATE `order` SET 
                status='$status',
                deliverydate=CURDATE() 
                WHERE orderid='$orderID'";
        } else {
            // For 'pending' or 'delivering', only update status
            $updatequery = "UPDATE `order` SET 
                status='$status'
                WHERE orderid='$orderID'";
        }
    
        $updateResult = mysqli_query($connect, $updatequery);
    
        if($updateResult) {
            echo "<script>window.alert('Order status updated successfully');</script>"; 
            echo "<script>window.location='orderList.php';</script>"; 
        } else {
            echo "<script>window.alert('Failed to update order status: ".mysqli_error($connect)."');</script>"; 
            echo "<script>window.location='orderList.php';</script>"; 
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- BOXICONS -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- CSS -->
    <link rel="stylesheet" href="adminCSS.css">
    <title>Order List</title>
</head>
<body>
<?php include('AdminNAV.php'); ?>
<div class="MainPage">
    <h1 class="Header">Order List</h1>
    <div class="searchandadd">
        <!-- Search Bar -->
        <form action="orderList.php" method="POST" class="searchform">
            <input type="text" name="txtsearch" placeholder="Enter Customer Name">
            <input type="submit" name="btnSearch" value="Search">
            <input type="button" id="addNewBtn"  class="addnew" value="Order">
        </form>
        <!-- Add New Button -->
    </div>
    <div id="popupForm" class="popupform">
    <label for="" class="popupbtn" title="close">&times;</label>
    <h2>New Order </h2>
            <form action="orderList.php" method="POST" enctype="multipart/form-data" >
            <div class="camlabel"> 
    <label>Customer</label>
    <select name="cbbcustomer" class="mediaselect" >
    <option value="">-- Select Customername --</option>

<?php
$smquery = "SELECT * FROM Customer";
$smresult = mysqli_query($connect, $smquery);

while ($smdata = mysqli_fetch_array($smresult)) {
    $mid = $smdata['CustomerID'];
    $medianame = $smdata['Username'];
    $selected = (isset($arr['CustomerID']) && $mid == $arr['CustomerID']) ? 'selected' : '';
    echo "<option value='$mid'   $selected>$medianame</option>";
}
?>
    </select>
</div>
<div class="camlabel"> 
    <label>Address</label>
    <input type="text" name="csaddress" value="" placeholder="enter customer addrress" required>
</div>
<div class="camlabel"> 
    <label>Payment Type</label>
    <select name="cbbpautype" class="mediaselect">
        <option value="Cash">Cash</option>
        <option value="Credit Card">Credit Card</option>
        <option value="Debit Card">Debit Card</option>
        <option value="Paypal">Paypal</option>

    </select>
</div>
            <div class="camlabel"> 
    <label>Order Type</label>
    <select name="cbbIG" class="mediaselect" id="orderType" onchange="toggleDivs()" >
        <option value="Custom">Build Custom</option>
        <option value="Prebuild">Prebuild</option>
        <option value="item">Accessories and Other</option>
    </select>
</div>
<div class="biuld" id="customBuild">
                        <div class="camlabel">
                     <label> CPU</label>
                     <select name="cobbCPU" class="mediaselect" onchange="calculateTotalPrice()">
                     <option value="">-- Select CPU --</option>

    <?php
    $smquery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0001'";
    $smresult = mysqli_query($connect, $smquery);

    while ($smdata = mysqli_fetch_array($smresult)) {
        $mid = $smdata['ItemId'];
        $medianame = $smdata['Name'];
        $price = $smdata['Price'];
        $selected = (isset($arr['ItemId']) && $mid == $arr['ItemId']) ? 'selected' : '';
        echo "<option value='$mid' data-price='$price'  $selected>$medianame</option>";
    }
    ?>
    </select>
                    </div>

                    <div class="camlabel">
    <label>MotherBoard</label>
    <select name="cobbMotherBoard" class="mediaselect" id="motherboardSelect" onchange="updateMaxRAM(),calculateTotalPrice()" >
        <option value="">-- Select Motherboard --</option>
        <?php
        $mbQuery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0006'";
        $mbResult = mysqli_query($connect, $mbQuery);
        while ($mb = mysqli_fetch_array($mbResult)) {
            $price = $mb['Price'];
            echo "<option value='{$mb['ItemId']}' data-ramslots='{$mb['RAMSlots']}' data-price='$price' >{$mb['Name']}</option>";
        }
        ?>
    </select>
 </div>
                    <div class="camlabel">
                     <label> GPU</label>
                     <select name="cobbGPU" class="mediaselect" onchange="calculateTotalPrice()">
                     <option value="">-- Select GPU --</option>

    <?php
    $smquery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0003'";
    $smresult = mysqli_query($connect, $smquery);

    while ($smdata = mysqli_fetch_array($smresult)) {
        $mid = $smdata['ItemId'];
        $medianame = $smdata['Name'];
        $price = $smdata['Price'];
        $selected = (isset($arr['ItemId']) && $mid == $arr['ItemId']) ? 'selected' : '';
        echo "<option value='$mid' data-price='$price'  $selected>$medianame</option>";
    }
    ?>
    </select>
                    </div>
                    <div id="addRAM"></div>

                    <div class="camlabel">
    <label>RAM</label>
    <select name="cobbRAM[]" class="mediaselect" onchange="calculateTotalPrice()"> <!-- Added onchange event -->
        <option value="">-- Select RAM --</option>
        <?php
        $smquery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0002'";
        $smresult = mysqli_query($connect, $smquery);
        while ($smdata = mysqli_fetch_array($smresult)) {
            $price = $smdata['Price'];
            echo "<option value='{$smdata['ItemId']}' data-price='$price' >{$smdata['Name']}</option>";
        }
        ?>
    </select>
    <input type="number" name="cobbRAM_qty[]" class="qty-input" min="1" value="1" required onchange="calculateTotalPrice()">
    </div>

    <button type="button" class="add-product-btn" onclick="addRAM()">Add RAM</button>

    <script>

    let RAMCount = 1;

    function addRAM() {
    const motherboardSelect = document.getElementById('motherboardSelect');
    if (!motherboardSelect.value) {
        alert("Please select a motherboard first!");
        return;
    }

    const maxRAM = parseInt(motherboardSelect.options[motherboardSelect.selectedIndex].dataset.ramslots) || 4;
    const currentRAMCount = document.querySelectorAll('select[name="cobbRAM[]"]').length;

    if (currentRAMCount >= maxRAM) {
        alert(`Maximum ${maxRAM} RAM modules allowed`);
        return;
    }

    const newRAM = document.createElement('div');
    newRAM.className = 'camlabel';
    newRAM.innerHTML = `
        <label>RAM</label>
    <select name="cobbRAM[]" class="mediaselect" onchange="calculateTotalPrice()"> 
            <option value="">-- Select RAM --</option>
            <?php
            $smquery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0002'";
            $smresult = mysqli_query($connect, $smquery);
            while ($smdata = mysqli_fetch_array($smresult)) {
                echo "<option value='{$smdata['ItemId']}' data-price='{$smdata['Price']}'>{$smdata['Name']}</option>";
            }
            ?>
        </select>
   <input type="number" name="cobbRAM_qty[]" class="qty-input" 
           min="1" value="1" required onchange="calculateTotalPrice()">
                <button type="button" class="remove-product-btn" onclick="this.parentElement.remove(); calculateTotalPrice()">Remove</button>
    `;

    document.getElementById('addRAM').appendChild(newRAM);
    calculateTotalPrice();
}
function removeRAM(button) {
    const ramModule = button.parentElement;
    ramModule.remove();
    RAMCount--;

    // Recalculate total price after removal
    calculateTotalPrice();
}
</script> 
<div id="addStorage"></div>

<div class="camlabel">
    <label>Storage</label>
    <select name="cobbStorage[]" class="mediaselect" onchange="calculateTotalPrice()"> <!-- Added onchange event -->
        <option value="">-- Select Storage --</option>
        <?php
        $smquery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0004'";
        $smresult = mysqli_query($connect, $smquery);
        while ($smdata = mysqli_fetch_array($smresult)) {
            $price = $smdata['Price'];
            echo "<option value='{$smdata['ItemId']}' data-price='$price'>{$smdata['Name']}</option>";
        }
        ?>
    </select>
    <input type="number" name="cobbStorage_qty[]" class="qty-input" min="1" value="1" required onchange="calculateTotalPrice()">
</div>

<button type="button" class="add-product-btn" onclick="addStorage()">Add Storage</button>

<script>

let storageCount = 1;

function addStorage() {
    const maxStorage = 3;
    const currentCount = document.querySelectorAll('select[name="cobbStorage[]"]').length;
    
    if (currentCount >= maxStorage) {
        alert(`Maximum ${maxStorage} storage devices allowed`);
        return;
    }

    const newDiv = document.createElement('div');
    newDiv.className = 'camlabel';
    newDiv.innerHTML = `
        <label>Storage</label>
    <select name="cobbStorage[]" class="mediaselect" onchange="calculateTotalPrice()">
            <option value="">-- Select Storage --</option>
            <?php
            $smquery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0004'";
            $smresult = mysqli_query($connect, $smquery);
            while ($smdata = mysqli_fetch_array($smresult)) {
                $price = $smdata['Price'];
                echo "<option value='{$smdata['ItemId']}' data-price='$price'>{$smdata['Name']}</option>";
            }
            ?>
        </select>
<input type="number" name="cobbStorage_qty[]" class="qty-input" 
           min="1" value="1" required onchange="calculateTotalPrice()">
                   <button type="button" class="remove-product-btn" 
                onclick="this.parentElement.remove(); calculateTotalPrice()">Remove</button>
    `;
    
    document.getElementById('addStorage').appendChild(newDiv);
    calculateTotalPrice();
}

function removeStorage(button) {
    const storageModule = button.parentElement;
    storageModule.remove();
    storageCount--;

    // Recalculate total price after removal
    calculateTotalPrice();
}
</script>
                    <div class="camlabel">
                     <label> PowerSupply</label>
                     <select name="cobbPowerSupply" class="mediaselect" onchange="calculateTotalPrice()">
                     <option value="">-- Select PowerSupply --</option>

    <?php
    $smquery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0005'";
    $smresult = mysqli_query($connect, $smquery);

    while ($smdata = mysqli_fetch_array($smresult)) {
        $mid = $smdata['ItemId'];
        $medianame = $smdata['Name'];
        $price = $smdata['Price'];
        $selected = (isset($arr['ItemId']) && $mid == $arr['ItemId']) ? 'selected' : '';
        echo "<option value='$mid' data-price='$price' $selected>$medianame</option>";
    }
    ?>
</select>
                    </div>
                    <div class="camlabel">
                     <label> Casing</label>
                     <select name="cobbCasing" class="mediaselect" onchange="calculateTotalPrice()">
                     <option value="">-- Select Casing --</option>

    <?php
    $smquery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0007'";
    $smresult = mysqli_query($connect, $smquery);

    while ($smdata = mysqli_fetch_array($smresult)) {
        $mid = $smdata['ItemId'];
        $medianame = $smdata['Name'];
        $price = $smdata['Price'];
        $selected = (isset($arr['ItemId']) && $mid == $arr['ItemId']) ? 'selected' : '';
        echo "<option value='$mid' data-price='$price' $selected>$medianame</option>";

    }
    ?>
</select>
                    </div>
                    <div class="camlabel">
                     <label> CPU Cooler</label>
                     <select name="cobbCooler" class="mediaselect" onchange="calculateTotalPrice()">
                     <option value="">-- Select CPU Cooler --</option>

                     <?php
    $smquery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0008'";
    $smresult = mysqli_query($connect, $smquery);

    while ($smdata = mysqli_fetch_array($smresult)) {
        $mid = $smdata['ItemId'];
        $medianame = $smdata['Name'];
        $price = $smdata['Price'];
        $selected = (isset($arr['ItemId']) && $mid == $arr['ItemId']) ? 'selected' : '';
        echo "<option value='$mid' data-price='$price' $selected>$medianame</option>";
    }
    ?>
</select>
</div>
<div class="camlabel">
                     <label>Monitor</label>
                     <select name="cobbcbMonitor" class="mediaselect" onchange="calculateTotalPrice()">
                                             <option value="">-- Select Monitor --</option>

    <?php
    $smquery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0009'";
    $smresult = mysqli_query($connect, $smquery);

    while ($smdata = mysqli_fetch_array($smresult)) {
        $mid = $smdata['ItemId'];
        $medianame = $smdata['Name'];
        $price = $smdata['Price'];
        $selected = (isset($arr['ItemId']) && $mid == $arr['ItemId']) ? 'selected' : '';
        echo "<option value='$mid' data-price='$price' $selected>$medianame</option>";
    }
    ?>
</select>
</div>
<div id="addItem"></div>

<div class="camlabel">
    <label>Item</label>
    <select name="cobbcsitems[]" class="mediaselect" onchange="calculateTotalPrice()"> <!-- Added onchange event -->
        <option value="">-- Select Product --</option>
        <?php
        $smquery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0011'";
        $smresult = mysqli_query($connect, $smquery);
        while ($smdata = mysqli_fetch_array($smresult)) {
            $price = $smdata['Price'];
            echo "<option value='{$smdata['ItemId']}' data-price='$price'>{$smdata['Name']}</option>";
        }
        ?>
    </select>
    <input type="number" name="cobbcsitems_qty[]" class="qty-input" min="1" value="1" required onchange="calculateTotalPrice()">

</div>

<button type="button" class="add-product-btn" onclick="addItem()">Add Item</button>

<script>

let itemCount = 1;
function addItem() {
    const maxItems = 10;
    const currentCount = document.querySelectorAll('select[name="cobbcsitems[]"]').length;
    
    if (currentCount >= maxItems) {
        alert(`Maximum ${maxItems} additional items allowed`);
        return;
    }

    const newDiv = document.createElement('div');
    newDiv.className = 'camlabel';
    newDiv.innerHTML = `
        <label>Item</label>
    <select name="cobbcsitems[]" class="mediaselect" onchange="calculateTotalPrice()">
            <option value="">-- Select Product --</option>
            <?php
            $smquery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0011'";
            $smresult = mysqli_query($connect, $smquery);
            while ($smdata = mysqli_fetch_array($smresult)) {
                $price = $smdata['Price'];
                echo "<option value='{$smdata['ItemId']}' data-price='$price'>{$smdata['Name']}</option>";
            }
            ?>
        </select>
 <input type="number" name="cobbcsitems_qty[]" class="qty-input" 
           min="1" value="1" required onchange="calculateTotalPrice()">
                   <button type="button" class="remove-product-btn" 
                onclick="this.parentElement.remove(); calculateTotalPrice()">Remove</button>
    `;
    
    document.getElementById('addItem').appendChild(newDiv);
    calculateTotalPrice();
}
function removeItem(button) {
    const itemModule = button.parentElement;
    itemModule.remove();
    itemCount--;

    // Recalculate total price after removal
    calculateTotalPrice();
}
function calculateTotalPrice() {
    let total = 0;

    // Single components (CPU, Motherboard, GPU, etc.)
    const singleSelects = [
        'cobbCPU', 'cobbMotherBoard', 'cobbGPU', 
        'cobbPowerSupply', 'cobbCasing', 'cobbCooler', 'cobbcbMonitor'
    ];
    
    singleSelects.forEach(name => {
        const select = document.querySelector(`select[name="${name}"]`);
        if (select && select.value) {
            total += parseFloat(select.options[select.selectedIndex].dataset.price) || 0;
        }
    });

    // Dynamic RAM modules
    document.querySelectorAll('select[name="cobbRAM[]"]').forEach((select, index) => {
        const price = parseFloat(select.options[select.selectedIndex]?.dataset.price) || 0;
        const qty = parseInt(document.querySelectorAll('input[name="cobbRAM_qty[]"]')[index]?.value) || 0;
        total += price * qty;
    });

    // Dynamic Storage devices
    document.querySelectorAll('select[name="cobbStorage[]"]').forEach((select, index) => {
        const price = parseFloat(select.options[select.selectedIndex]?.dataset.price) || 0;
        const qty = parseInt(document.querySelectorAll('input[name="cobbStorage_qty[]"]')[index]?.value) || 0;
        total += price * qty;
    });

    // Additional Items
    document.querySelectorAll('select[name="cobbcsitems[]"]').forEach((select, index) => {
        const price = parseFloat(select.options[select.selectedIndex]?.dataset.price) || 0;
        const qty = parseInt(document.querySelectorAll('input[name="cobbcsitems_qty[]"]')[index]?.value) || 0;
        total += price * qty;
    });

    // Update total price display
    document.getElementById('totalcbPrice').value = total.toFixed(2);
}
document.addEventListener('DOMContentLoaded', () => {
    // Single components
    document.querySelectorAll('select[name^="cobb"]:not([name*="[]"])').forEach(select => {
        select.onchange = calculateTotalPrice;
    });
    
    // Dynamic components (initial elements)
    document.querySelectorAll('select[name*="[]"], input[name*="_qty[]"]').forEach(element => {
        element.onchange = calculateTotalPrice;
    });
});
</script>
<div class="camlabel">
    <label>Total  Price</label>
    <input type="text" name="txtcbPrice" id="totalcbPrice" required value="0.00" readonly></div>
<div class="formbtn">
                    <input type="submit" class="buttom" name="btncbsave" value="Save">
                    </div>
                    <div class="formbtn">
                    <input type="reset" name="btncbclear" value="Clear">
                 </div>
</div>
<div class="prebuild" id="prebuild">
    <div class="camlabel">
        <label>Prebuild</label>
        <select name="cobbPrebuildMain" class="mediaselect"  onchange="totalpricePBcaulate()">
            <option value="">-- Select Prebuild --</option>
            <?php
            // Query to fetch data from Prebuild and Prebuilddetail tables
            $smquery = "SELECT p.PrebuildID, p.Name, pd.TotalPrice 
                        FROM Prebuild p
                        JOIN Prebuilddetail pd ON p.PrebuildID = pd.PrebuildID GROUP BY p.PrebuildID"; // Adjust the join condition as needed
            $smresult = mysqli_query($connect, $smquery);

            if ($smresult && mysqli_num_rows($smresult) > 0) {
                while ($smdata = mysqli_fetch_assoc($smresult)) {
                    $mid = $smdata['PrebuildID'];
                    $medianame = $smdata['Name'];
                    $price = $smdata['TotalPrice'];
                    $selected = (isset($arr['PrebuildID']) && $mid == $arr['PrebuildID']) ? 'selected' : '';
                    echo "<option value='$mid' data-price='$price' $selected>$medianame</option>";
                }
            } else {
                echo "<option value=''>No prebuilds available</option>";
            }
            ?>
        </select>
    </div>
    <div id="adddItem"> <!-- Added container for dynamic items -->
    <div class="camlabel">
        <label>Item</label>
        <select name="cobbPrebuildItems[]" class="mediaselect"  onchange="totalpricePBcaulate()"> 
            <option value="">-- Select Product --</option>
            <?php
            if (isset($connect)) {
                $smquery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0011'";
                $smresult = mysqli_query($connect, $smquery);
                while ($smdata = mysqli_fetch_array($smresult)) {
                    $price = $smdata['Price'];
                    echo "<option value='{$smdata['ItemId']}' data-price='{$price}'>{$smdata['Name']}</option>";
                }
            }
            ?>
        </select>
        <input type="number" name="cobbcptitems_qty[]" 
       class="qty-input dynamic-qty" 
       min="1" value="1" required 
       oninput="totalpricePBcaulate()">
    </div>
</div> <!-- End of container -->
<button type="button" class="add-product-btn" onclick="adddItem()">Add Item</button>
    <script>
   let iitemCount = 0;
const mmaxItems = 10;
let itemOptionss = [];

document.addEventListener('DOMContentLoaded', () => {
    fetchItemOptions();
    totalpricePBcaulate();
    attachEventListeners();
});

function fetchItemOptions() {
    <?php
    $options = [];
    if (isset($connect)) {
        $query = "SELECT * FROM item WHERE ItemtypeId = 'PT-0011'";
        $result = mysqli_query($connect, $query);
        while ($data = mysqli_fetch_assoc($result)) {
            $options[] = $data;
        }
    }
    ?>
    itemOptionss = <?php echo json_encode($options); ?>;
}

function totalpricePBcaulate() {
    let total = 0;

    // Calculate Prebuild price
    const prebuildSelect = document.querySelector('select[name="cobbPrebuildMain"]');
    if (prebuildSelect) {
        const selectedPrebuild = prebuildSelect.options[prebuildSelect.selectedIndex];
        if (selectedPrebuild && selectedPrebuild.value) {
            total += parseFloat(selectedPrebuild.dataset.price) || 0;
        }
    }

    // Calculate dynamic items
    const dynamicItems = document.querySelectorAll('select[name="cobbPrebuildItems[]"]');
    dynamicItems.forEach(select => {
        const selectedOption = select.options[select.selectedIndex];
        if (selectedOption && selectedOption.value) {
            const price = parseFloat(selectedOption.dataset.price) || 0;
            const qtyInput = select.closest('.camlabel').querySelector('.dynamic-qty');
            const quantity = parseFloat(qtyInput.value) || 1;
            total += price * quantity;
        }
    });

    document.getElementById('totalprPrice').value = total.toFixed(2);
}

function adddItem() {
    if (iitemCount >= mmaxItems) {
        alert(`Maximum ${mmaxItems} items allowed.`);
        return;
    }
    iitemCount++;

    const newItem = document.createElement('div');
    newItem.className = 'camlabel';
    newItem.innerHTML = `
        <label>Item ${iitemCount}</label>
        <select name="cobbPrebuildItems[]" class="mediaselect">
            <option value="">-- Select Product --</option>
            ${itemOptionss.map(item => `
                <option value="${item.ItemId}" data-price="${item.Price}">${item.Name}</option>
            `).join('')}
        </select>
        <input type="number" name="cobbcptitems_qty[]" 
               class="qty-input dynamic-qty" 
               min="1" value="1" required>
        <button type="button" class="remove-product-btn">Remove Item</button>
    `;
    
    document.getElementById('adddItem').appendChild(newItem);
    attachEventListeners();
    totalpricePBcaulate();
}

function removeItem(button) {
    button.closest('.camlabel').remove();
    iitemCount--;
    totalpricePBcaulate();
}

function attachEventListeners() {
    document.querySelectorAll('select[name="cobbPrebuildMain"], select[name="cobbPrebuildItems[]"], .dynamic-qty').forEach(element => {
        element.removeEventListener('change', totalpricePBcaulate);
        element.removeEventListener('input', totalpricePBcaulate);
        element.addEventListener('change', totalpricePBcaulate);
        element.addEventListener('input', totalpricePBcaulate);
    });

    document.querySelectorAll('.remove-product-btn').forEach(button => {
        button.removeEventListener('click', () => removeItem(button));
        button.addEventListener('click', () => removeItem(button));
    });
}
    </script>
    <div class="camlabel">
        <label>Total Price</label>
        <input type="text" name="txtPRrice" id="totalprPrice" required value="0.00" readonly>
    </div>
    <div class="formbtn">
                    <input type="submit" class="buttom" name="btnpbsave" value="Save">
                    </div>
                    <div class="formbtn">
                    <input type="reset" name="btnpbclear" value="Clear">
                 </div>
</div>
<div class="laptopanddesktop" id="item">
    <div id="aitem"></div> 
    <div class="camlabel">
        <label>Item</label>
        <select name="cobbMonitor[]" class="mediaselect dynamic-select"> 
            <option value="">-- Select Product --</option>
            <?php
            $smquery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0011'";
            $smresult = mysqli_query($connect, $smquery);
            while ($smdata = mysqli_fetch_array($smresult)) {
                $price = $smdata['Price'];
                echo "<option value='{$smdata['ItemId']}' data-price='$price'>{$smdata['Name']}</option>";
            }
            ?>
        </select>
        <input type="number" name="cobbcsitems_qty[]" class="qty-input dynamic-qty" min="1" value="1" required>
    </div>
    <button type="button" class="add-product-btn" onclick="aitem()">Add Item</button>

    <div class="camlabel">
        <label>Total Price</label>
        <input type="text" name="txtitPrice" id="totalitPrice" required value="0.00" readonly>
    </div>
    <div class="formbtn">
        <input type="submit" class="buttom" name="btnitsave" value="Save">
    </div>
    <div class="formbtn">
        <input type="reset" name="btnitclear" value="Clear">
    </div>
    <!-- Script moved to the end to ensure all elements are parsed -->
    <script>
        const itemOptionsss = <?php
        $itemQuery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0011'";
        $itemResult = mysqli_query($connect, $itemQuery);
        $itemData = [];
        if (!$itemResult) {
            die("Database query failed: " . mysqli_error($connect));
        }
        while ($item = mysqli_fetch_array($itemResult)) {
            $itemData[] = [
                'ItemId' => $item['ItemId'],
                'Name' => $item['Name'],
                'Price' => $item['Price']
            ];
        }
        echo json_encode($itemData, JSON_HEX_TAG);
        ?>;
          document.addEventListener('DOMContentLoaded', function() {
            // Attach event listeners to initial selects/inputs
            document.querySelectorAll('.dynamic-select, .dynamic-qty').forEach(element => {
                element.addEventListener('change', calculateITTotalPrice);
            });
        });
        let icount = 1;
        const mcount = 10;

        function aitem() {
            if (icount >= mcount) {
                alert(`Maximum ${mcount} items allowed.`);
                return;
            }
            icount++;
            const itemContainerss = document.getElementById("aitem");
            if (!itemContainerss) {
                console.error("Element with ID 'aitem' not found!");
                return;
            }
            
            const newDivss = document.createElement("div");
            newDivss.className = "camlabel";
            
            let itemOptionsssHTML = `<label>Item ${icount}</label>
                <select name="cobbMonitor[]" class="mediaselect" onchange="calculateITTotalPrice()">
                    <option value="">-- Select Product --</option>`;
            
            itemOptionsss.forEach(item => {
                itemOptionsssHTML += `<option value="${item.ItemId}" data-price="${item.Price}">${item.Name}</option>`;
            });
            
            itemOptionsssHTML += `</select>
                <input type="number" name="cobbcsitems_qty[]" class="qty-input" min="1" value="1" required onchange="calculateITTotalPrice()">
                <button type="button" class="remove-product-btn" onclick="removeItem(this)">Remove Item</button>`;
            
            newDivss.innerHTML = itemOptionsssHTML;
            itemContainerss.appendChild(newDivss);
            calculateITTotalPrice();
            newDivss.querySelector('select').addEventListener('change', calculateITTotalPrice);
            newDivss.querySelector('input').addEventListener('change', calculateITTotalPrice);
            
            itemContainerss.appendChild(newDivss);
            calculateITTotalPrice(); // Update total after adding
        
        }

        function removeItem(button) {
            button.parentElement.remove();
            icount--;
            calculateITTotalPrice();
        }

        function calculateITTotalPrice() {
            let totalPrice = 0;
            const itemContainers = document.querySelectorAll('.camlabel');
            
            itemContainers.forEach(container => {
                const select = container.querySelector('select[name="cobbMonitor[]"]');
                const qtyInput = container.querySelector('input[name="cobbcsitems_qty[]"]');
                
                if (select && qtyInput) {
                    const selectedOption = select.options[select.selectedIndex];
                    if (selectedOption && selectedOption.value) {
                        const price = parseFloat(selectedOption.dataset.price) || 0;
                        const quantity = parseInt(qtyInput.value) || 0;
                        totalPrice += price * quantity;
                    }
                }
            });
            
            // Safely update the total price if the element exists
            const totalPriceInput = document.getElementById("totalitPrice");
            if (totalPriceInput) {
                totalPriceInput.value = totalPrice.toFixed(2);
            }
        }
    </script>
</div>               
            </form>         
    </div>
    </div>
    <div id="updatepopupForm" class="updatepopupform" style="display: <?php echo isset($_GET['ctID']) ? 'block' : 'none'; ?>">
    <span class="updatepopupbtn" title="close">&times;</span>
    <h2>Update Order  List</h2>
    <form action="orderList.php" method="POST" enctype="multipart/form-data">
        <div class="camlabel">
            <label>Order ID</label>
            <input type="text" name="txtproducteid" value="<?php echo isset($arr['orderid']) ? $arr['orderid'] : ''; ?>" required readonly>
        </div>
        <div class="camlabel">
            <label>Description </label>
            <input type="text" name="txtupproduct" value="<?php echo isset($arr['Username']) ? $arr['Username'] : ''; ?>" required> </div>
            <div class="camlabel">
    <label>status </label>
    <select name="txtupstatus" class="mediaselect">
        <?php
        $statusOptions = isset($arr['status']) ? strtolower($arr['status']) : '';
        if ($statusOptions == 'pending') {
            echo "<option value='pending' selected>Pending</option>";
            echo "<option value='delivering'>Delivering</option>";
        } else if ($statusOptions == 'delivering') {
            echo "<option value='delivering' selected>Delivering</option>";
            echo "<option value='done'>Done</option>";
        } 
        ?>
    </select>  
</div>
        <div class="formbtn">
            <input type="submit" class="buttom" name="btnupdate" value="Save">
        </div>
        <div class="formbtn">
            <input type="reset" name="btnclear" value="Clear">
        </div>
    </form>
</div>
 <h3>Order Pending List</h3>
    <form action="orderList.php" method="$_POST" class="camdatatable">
        <table class="camtable">
            <tr>
                <th>OrderId</th>
                <th>CustomerName </th>
                <th>Address</th>
                <th>PhoneNumber</th>
                <th>totalprice</th>
                <th>payment</th>
                <th>date</th>
                <th>status</th>
                <th>deliverytype</th>
                <th>deliveryprice</th>
                <th>Action</th>
            </tr>
             <?php 
              if(isset($_POST['btnSearch']))
              {
                $searchData = mysqli_real_escape_string($connect, $_POST['txtsearch']);
    $searchquery = "SELECT o.orderid, c.Username, o.Address, c.Phonenumber, o.totalprice, o.payment, o.date, o.status, o.deliverydate, o.deliverytype, o.deliveryprice
                  FROM `order` o JOIN Customer c ON o.CustomerID = c.CustomerID 
                  WHERE c.Username LIKE '%$searchData%' AND o.status='pending'";
                  $searchresult=mysqli_query($connect,$searchquery);
                  $count1=mysqli_num_rows($searchresult);
                  for($i=0;$i<$count1;$i++)
                  {
                      $agr=mysqli_fetch_array($searchresult);
                      $ctid=$agr['orderid'];
                      $ctname=$agr['Username'];
                      $ctaddress=$agr['Address'];
                        $ctphone=$agr['Phonenumber'];
                      $ctprice=$agr['totalprice'];
                      $ctpay=$agr['payment'];
                      $ctdate=$agr['date'];
                      $ctst=$agr['status'];
                      $ctDtype=$agr['deliverytype'];
                      $ctDEPrice=$agr['deliveryprice'];
                      echo "<tr>";
                      echo "<td>$ctid</td>";
                        echo "<td>$ctname</td>";
                      echo "<td>$ctaddress</td>";
                      echo "<td>$ctphone MB</td>";
                      echo "<td>$ctprice $</td>";
                      echo "<td>$ctpay $</td>";
                        echo "<td>$ctdate</td>";
                        echo "<td>$ctst</td>";
                        echo "<td>$ctDtype</td>";
                        echo "<td>$ctDEPrice $</td>";
                      echo "<td>
                              <a href='orderList.php?ctID=$ctid' name='btnEdit'>Edit</a> |
                              <a href='ordertail.php?ctID=$ctid' name='btndetail'>View</a>
                            </td>"; 
                      echo "</tr>";
                  }
                 }
                 else{
             $showquery = "SELECT  o.orderid , c.Username, o.Address, c.Phonenumber,  o.totalprice,  o.payment, o.date, o.status,  o.deliverydate,  o.deliverytype,  o.deliveryprice
                  FROM  `order` o JOIN  Customer c ON o.CustomerID = c.CustomerID where o.status='pending' ";
             $showdata = mysqli_query($connect, $showquery);
             $count = mysqli_num_rows($showdata); 
             for ($i = 0; $i < $count; $i++) {
                 $aee = mysqli_fetch_array($showdata);
                    $ctid = $aee['orderid'];
                    $ctname = $aee['Username'];
                    $ctaddress = $aee['Address'];
                    $ctphone = $aee['Phonenumber'];
                    $ctprice = $aee['totalprice'];
                    $ctpay = $aee['payment'];
                    $ctdate = $aee['date'];
                    $ctst = $aee['status'];
                    $ctDedate = $aee['deliverydate'];
                    $ctDtype = $aee['deliverytype'];
                    $ctDEPrice = $aee['deliveryprice'];
                 echo "<tr>";
                    echo "<td>$ctid</td>";
                    echo "<td>$ctname</td>";
                    echo "<td>$ctaddress</td>";
                    echo "<td>$ctphone MB</td>";
                    echo "<td>$ctprice $</td>";
                    echo "<td>$ctpay $</td>";
                    echo "<td>$ctdate</td>";
                    echo "<td>$ctst</td>";
                    echo "<td>$ctDtype</td>";
                    echo "<td>$ctDEPrice $</td>";
                    echo "<td>
                              <a href='orderList.php?ctID=$ctid' name='btnEdit'>Edit</a> |
                              <a href='ordertail.php?ctID=$ctid' name='btndetail'>View</a>
                            </td>";
                 echo "</tr>";
             }
            }
             ?>
</div>
<h3>Order Need to Deliver List</h3>
    <form action="orderList.php" method="$_POST" class="camdatatable">
        <table class="camtable">
            <tr>
                <th>OrderId</th>
                <th>CustomerName </th>
                <th>Address</th>
                <th>Phonenumber</th>
                <th>totalprice</th>
                <th>payment</th>
                <th>date</th>
                <th>status</th>
                <th>deliverytype</th>
                <th>deliveryprice</th>
                <th>Delete</th>
            </tr>
             <?php 
              if(isset($_POST['btnSearch']))
              {
                  $searchData=$_POST['txtsearch'];
                  $searchquery = "SELECT o.orderid, c.Username, o.Address, c.Phonenumber, o.totalprice, o.payment, o.date, o.status, o.deliverydate, o.deliverytype, o.deliveryprice
              FROM `order` o JOIN Customer c ON o.CustomerID = c.CustomerID 
              WHERE c.Username LIKE '%$searchData%' AND o.status='delivering'";
                  $searchresult=mysqli_query($connect,$searchquery);
                  $count1=mysqli_num_rows($searchresult);
                  for($i=0;$i<$count1;$i++)
                  {
                      $agr=mysqli_fetch_array($searchresult);
                      $ctid=$agr['orderid'];
                      $ctname=$agr['Username'];
                      $ctaddress=$agr['Address'];
                        $ctphone=$agr['Phonenumber'];
                      $ctprice=$agr['totalprice'];
                      $ctpay=$agr['payment'];
                      $ctdate=$agr['date'];
                      $ctst=$agr['status'];
                      $ctDedate=$agr['deliverydate'];
                      $ctDtype=$agr['deliverytype'];
                      $ctDEPrice=$agr['deliveryprice'];
                      echo "<tr>";
                      echo "<td>$ctid</td>";
                        echo "<td>$ctname</td>";
                      echo "<td>$ctaddress</td>";
                      echo "<td>$ctphone MB</td>";
                      echo "<td>$ctprice $</td>";
                      echo "<td>$ctpay $</td>";
                        echo "<td>$ctdate</td>";
                        echo "<td>$ctst</td>";
                        echo "<td>$ctDtype</td>";
                        echo "<td>$ctDEPrice $</td>";
                      echo "<td>
                              <a href='orderList.php?ctID=$ctid' name='btnEdit'>Edit</a> |
                              <a href='ordertail.php?ctID=$ctid' name='btndetail'>View</a>
                            </td>"; 
                      echo "</tr>";
                  }
                 }
                 else{
             $showquery = "SELECT  o.orderid , c.Username, o.Address, c.Phonenumber,  o.totalprice,  o.payment, o.date, o.status,  o.deliverydate,  o.deliverytype,  o.deliveryprice
                  FROM  `order` o JOIN  Customer c ON o.CustomerID = c.CustomerID where o.status='delivering' ";
             $showdata = mysqli_query($connect, $showquery);
             $count = mysqli_num_rows($showdata); 
             for ($i = 0; $i < $count; $i++) {
                 $aee = mysqli_fetch_array($showdata);
                    $ctid = $aee['orderid'];
                    $ctname = $aee['Username'];
                    $ctaddress = $aee['Address'];
                    $ctphone = $aee['Phonenumber'];
                    $ctprice = $aee['totalprice'];
                    $ctpay = $aee['payment'];
                    $ctdate = $aee['date'];
                    $ctst = $aee['status'];
                    $ctDedate = $aee['deliverydate'];
                    $ctDtype = $aee['deliverytype'];
                    $ctDEPrice = $aee['deliveryprice'];
                 echo "<tr>";
                    echo "<td>$ctid</td>";
                    echo "<td>$ctname</td>";
                    echo "<td>$ctaddress</td>";
                    echo "<td>$ctphone MB</td>";
                    echo "<td>$ctprice $</td>";
                    echo "<td>$ctpay $</td>";
                    echo "<td>$ctdate</td>";
                    echo "<td>$ctst</td>";
                    echo "<td>$ctDtype</td>";
                    echo "<td>$ctDEPrice $</td>";
                    echo "<td>
                              <a href='orderList.php?ctID=$ctid' name='btnEdit'>Edit</a> |
                              <a href='ordertail.php?ctID=$ctid' name='btndetail'>View</a>
                            </td>";
                 echo "</tr>";
             }
            }
             ?>
</div>
<h3>Order Need to Deliver List</h3>
    <form action="orderList.php" method="$_POST" class="camdatatable">
        <table class="camtable">
            <tr>
                <th>OrderId</th>
                <th>CustomerName </th>
                <th>Address</th>
                <th>Phonenumber</th>
                <th>totalprice</th>
                <th>payment</th>
                <th>date</th>
                <th>status</th>
                <th>deliverydate</th>
                <th>deliverytype</th>
                <th>deliveryprice</th>
                <th>Delete</th>
            </tr>
             <?php 
              if(isset($_POST['btnSearch']))
              {
                  $searchData=$_POST['txtsearch'];
                  $searchquery = "SELECT o.orderid, c.Username, o.Address, c.Phonenumber, o.totalprice, o.payment, o.date, o.status, o.deliverydate, o.deliverytype, o.deliveryprice
              FROM `order` o JOIN Customer c ON o.CustomerID = c.CustomerID 
              WHERE c.Username LIKE '%$searchData%' AND o.status='Done'";
                  $searchresult=mysqli_query($connect,$searchquery);
                  $count1=mysqli_num_rows($searchresult);
                  for($i=0;$i<$count1;$i++)
                  {
                      $agr=mysqli_fetch_array($searchresult);
                      $ctid=$agr['orderid'];
                      $ctname=$agr['Username'];
                      $ctaddress=$agr['Address'];
                        $ctphone=$agr['Phonenumber'];
                      $ctprice=$agr['totalprice'];
                      $ctpay=$agr['payment'];
                      $ctdate=$agr['date'];
                      $ctst=$agr['status'];
                      $ctDedate=$agr['deliverydate'];
                      $ctDtype=$agr['deliverytype'];
                      $ctDEPrice=$agr['deliveryprice'];
                      echo "<tr>";
                      echo "<td>$ctid</td>";
                        echo "<td>$ctname</td>";
                      echo "<td>$ctaddress</td>";
                      echo "<td>$ctphone MB</td>";
                      echo "<td>$ctprice $</td>";
                      echo "<td>$ctpay $</td>";
                        echo "<td>$ctdate</td>";
                        echo "<td>$ctst</td>";
                        echo "<td>$ctDedate</td>";
                        echo "<td>$ctDtype</td>";
                        echo "<td>$ctDEPrice $</td>";
                      echo "<td>
                              <a href='ordertail.php?ctID=$ctid' name='btndetail'>View</a>
                            </td>"; 
                      echo "</tr>";
                  }
                 }
                 else{
             $showquery = "SELECT  o.orderid , c.Username, o.Address, c.Phonenumber,  o.totalprice,  o.payment, o.date, o.status,  o.deliverydate,  o.deliverytype,  o.deliveryprice
                  FROM  `order` o JOIN  Customer c ON o.CustomerID = c.CustomerID where o.status='Done' ";
             $showdata = mysqli_query($connect, $showquery);
             $count = mysqli_num_rows($showdata); 
             for ($i = 0; $i < $count; $i++) {
                 $aee = mysqli_fetch_array($showdata);
                    $ctid = $aee['orderid'];
                    $ctname = $aee['Username'];
                    $ctaddress = $aee['Address'];
                    $ctphone = $aee['Phonenumber'];
                    $ctprice = $aee['totalprice'];
                    $ctpay = $aee['payment'];
                    $ctdate = $aee['date'];
                    $ctst = $aee['status'];
                    $ctDedate = $aee['deliverydate'];
                    $ctDtype = $aee['deliverytype'];
                    $ctDEPrice = $aee['deliveryprice'];
                 echo "<tr>";
                    echo "<td>$ctid</td>";
                    echo "<td>$ctname</td>";
                    echo "<td>$ctaddress</td>";
                    echo "<td>$ctphone MB</td>";
                    echo "<td>$ctprice $</td>";
                    echo "<td>$ctpay $</td>";
                    echo "<td>$ctdate</td>";
                    echo "<td>$ctst</td>";
                    echo "<td>$ctDedate</td>";
                    echo "<td>$ctDtype</td>";
                    echo "<td>$ctDEPrice $</td>";
                    echo "<td>
                              <a href='ordertail.php?ctID=$ctid' name='btndetail'>Edit</a>
                            </td>";
                 echo "</tr>";
             }
            }
             ?>
</div>
<script>
      document.getElementById("addNewBtn").onclick = function() {
            document.getElementById("popupForm").style.display = "block";
        }

        document.querySelector(".popupbtn").onclick = function() {
            document.getElementById("popupForm").style.display = "none";
        }

        window.onclick = function(event) {
            let popup = document.getElementById("popupForm");
            if (event.target === popup) {
                popup.style.display = "none";
            }
        }
        document.addEventListener("DOMContentLoaded", function() {
    const editLinks = document.querySelectorAll('a[name="btnEdit"]');
    const updatePopupForm = document.querySelector('.updatepopupform');
    const closeButton = document.querySelector('.updatepopupbtn');
  
    editLinks.forEach(link => {
        link.addEventListener('click', function(event) {
            event.preventDefault(); 
            const href = this.getAttribute('href');
            window.location.href = href;  
        });
    });

    closeButton.addEventListener('click', function() {
        updatePopupForm.style.display = 'none';
    });
});
        function toggleDivs() {
    // Get the selected value
    const orderType = document.getElementById('orderType').value;

    // Hide all divs initially
    document.getElementById('customBuild').style.display = 'none';
    document.getElementById('prebuild').style.display = 'none';
    document.getElementById('item').style.display = 'none';

    // Disable all input elements initially
    document.querySelectorAll('#customBuild input, #prebuild input, #item input').forEach(input => {
        input.disabled = true;
    });

    // Show the relevant div based on the selected value and enable its inputs
    if (orderType === 'Custom') {
        document.getElementById('customBuild').style.display = 'block';
        document.querySelectorAll('#customBuild input').forEach(input => {
            input.disabled = false;
        });
    } else if (orderType === 'Prebuild') {
        document.getElementById('prebuild').style.display = 'block';
        document.querySelectorAll('#prebuild input').forEach(input => {
            input.disabled = false;
        });
    } else if (orderType === 'item') {
        document.getElementById('item').style.display = 'block';
        document.querySelectorAll('#item input').forEach(input => {
            input.disabled = false;
        });
    }
}

// Call the function on page load to set the initial state
window.onload = toggleDivs;
function validateForm() {
    const requiredFields = {
        'cbbcustomer': 'Customer',
        'csaddress': 'Address',
        'cobbCPU': 'CPU',
        'cobbMotherBoard': 'Motherboard',
        'cobbPowerSupply': 'Power Supply',
        'cobbCasing': 'Casing'
    };

    let missingFields = [];

    // Check required components
    for (const [fieldId, fieldName] of Object.entries(requiredFields)) {
        const element = document.querySelector(`[name="${fieldId}"]`);
        if (element && element.value === "") {
            missingFields.push(fieldName);
        }
    }

    // Check RAM modules
    const ramSelects = document.querySelectorAll('select[name="cobbRAM[]"]');
    let ramSelected = false;
    ramSelects.forEach(select => {
        if (select.value !== "") ramSelected = true;
    });
    if (!ramSelected) missingFields.push('RAM');

    // Check Storage
    const storageSelects = document.querySelectorAll('select[name="cobbStorage[]"]');
    let storageSelected = false;
    storageSelects.forEach(select => {
        if (select.value !== "") storageSelected = true;
    });
    if (!storageSelected) missingFields.push('Storage');

    if (missingFields.length > 0) {
        alert("Please select:\n" + missingFields.join('\n'));
        return false;
    }

    return true;
}
</script>
</html>