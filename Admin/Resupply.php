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
    if (isset($_POST['btnsave'])) {
        $staffID = $_SESSION['ADMINID']; // The logged-in staff ID
        $supplierID = $_POST['supplier']; // Supplier ID selected from the dropdown
        $description = $_POST['txtCS']; // Description from the form
        $totalPrice = $_POST['txttotalPrice']; // Calculated total price
        $resupplyDate = date('Y-m-d'); // Current date of the user’s PC
    
        // Generate a Resupply ID
        $resupplyID = generateAutoID("Resupplyed", "ResupplyID", "R-", $connect);
    
        // Insert into Resupplyed table
        $insertResupplyQuery = "INSERT INTO Resupplyed (ResupplyID, SupplierID, StaffID, Description, status, date, TotalPrice)
                               VALUES ('$resupplyID', '$supplierID', '$staffID', '$description', 'Pending', '$resupplyDate', '$totalPrice')";
        
        $insertResupplyResult = mysqli_query($connect, $insertResupplyQuery);
    
        if ($insertResupplyResult) {
            // Now loop through the products
            if (isset($_POST['cobbProduct']) && is_array($_POST['cobbProduct'])) {
                $productIDs = $_POST['cobbProduct']; // Array of selected product IDs
                $existingProducts = []; // To track duplicate products
    
                // Loop through product IDs and retrieve quantity and price
                for ($i = 0; $i < count($productIDs); $i++) {
                    $itemId = mysqli_real_escape_string($connect, $productIDs[$i]);
            
                    // Validate numeric values
                    $quantityKey = 'txtquantity_' . ($i + 1);
                    $priceKey = 'txtprice_' . ($i + 1);
                    
                    $quantity = isset($_POST[$quantityKey]) ? (int)$_POST[$quantityKey] : 0;
                    $price = isset($_POST[$priceKey]) ? (float)$_POST[$priceKey] : 0.0;
            
                    // Validate inputs
                    if ($quantity <= 0) {
                        throw new Exception("Invalid quantity for item $itemId");
                    }
                    
                    if ($price <= 0) {
                        throw new Exception("Invalid price for item $itemId");
                    }
            
                    // Duplicate check
                    if (in_array($itemId, $existingProducts)) {
                        throw new Exception("Duplicate product: $itemId");
                    }
                    $existingProducts[] = $itemId;
            
                    // Insert resupply detail
                    $insertDetailQuery = "INSERT INTO resupplyetail (ResupplyID, ItemId, quantity, Price)
                                         VALUES ('$resupplyID', '$itemId', $quantity, $price)";
                    
                    if (!mysqli_query($connect, $insertDetailQuery)) {
                        throw new Exception("Resupply detail error: " . mysqli_error($connect));
                    }
            
                    // Update stock - FIX ADDED HERE
                    $updateStockQuery = "UPDATE item 
                                        SET RemainingItems = RemainingItems + $quantity 
                                        WHERE ItemId = '$itemId'";
                                        
                    if (!mysqli_query($connect, $updateStockQuery)) {
                        throw new Exception("Stock update error: " . mysqli_error($connect));
                    }
            
                    // Verify stock was actually updated
                    if (mysqli_affected_rows($connect) === 0) {
                        throw new Exception("Item $itemId not found in inventory");
                    }
                }
            
                mysqli_commit($connect);
                echo "<script>window.alert('Resupply saved successfully')</script>";
                echo "<script>window.location='Resupply.php'</script>";
            } else {
                echo "<script>window.alert('No products selected')</script>";
            }
        } else {
            echo "<script>window.alert('Error saving resupply: " . mysqli_error($connect) . "')</script>";
        }
    }
    
    
    
    if (isset($_GET['ctID'])) {
        $upcamtypeid = mysqli_real_escape_string($connect, $_GET['ctID']);
        $showquery = "SELECT * FROM Resupplyed WHERE ResupplyID='$upcamtypeid'";
        $result = mysqli_query($connect, $showquery);
    
        if (!$result) {
            die("Query Failed: " . mysqli_error($connect));
        }
    
        $arr = mysqli_fetch_array($result);
    
        if (!$arr) {
            die("No results found for Product  ID: " . $upcamtypeid);
        }
    }
    if(isset($_POST['btnupdate']))
    {
        $PID = $_POST['txtproducteid'];
        $Ptype = $_POST['txtupproduct'];
        $brand = $_POST['txtupstatus'];    
        // Corrected SQL Query (Added missing comma)
        $updatequery = "UPDATE Resupplyed SET 
            Description='$Ptype',
            status='$brand' 
            WHERE ResupplyID='$PID'";
    
        $updateResult = mysqli_query($connect, $updatequery);
    
        if($updateResult)
        {
            echo "<script>window.alert('Update Resupply status Success');</script>"; 
            echo "<script>window.location='Resupply.php';</script>"; 
        }
        else
        {
            echo "<script>window.alert('Update Resupply status failed');</script>"; 
            echo "<script>window.location='Resupply.php';</script>"; 
        }
    }
    
    if (isset($_GET['ctID']) && isset($_GET['action']) && $_GET['action'] == 'delete') {
        $ctID = mysqli_real_escape_string($connect, $_GET['ctID']);
        $deleteQuery = "DELETE FROM item WHERE ItemId='$ctID'";
        $deleteResult = mysqli_query($connect, $deleteQuery);
        
        if ($deleteResult) {
            echo "<script>window.alert('Product  Deleted');</script>";
        } else {
            echo "<script>window.alert('Failed to Delete Product ');</script>";
        }
        echo "<script>window.location='Other.php';</script>";
        exit();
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
    <title>Resupply</title>
</head>
<body>
<?php include('AdminNAV.php'); ?>
<div class="MainPage">
    <h1 class="Header">Resupply List</h1>
    <div class="searchandadd">
        <!-- Search Bar -->
        <form action="Resupply.php" method="POST" class="searchform">
            <input type="text" name="txtsearch" placeholder="Enter Supply">
            <input type="submit" name="btnSearch" value="Search">
            <input type="button" id="addNewBtn"  class="addnew" value="Add New Supply">
        </form>

        <!-- Add New Button -->
        
    </div>
    <div id="popupForm" class="popupform">
        <label for="" class="popupbtn" title="close">&times;</label>
        <h2>Resupply</h2>
        <form action="Resupply.php" method="POST" enctype="multipart/form-data">

            <!-- Supplier Selection -->
            <div class="camlabel">
                <label>Supplier Name</label>
                <select name="supplier" class="mediaselect" required>
                    <option value="">-- Select Supplier --</option>
                    <?php
                    $smquery = "SELECT * FROM Supplier";
                    $smresult = mysqli_query($connect, $smquery);

                    while ($smdata = mysqli_fetch_array($smresult)) {
                        $mid = $smdata['SupplierID'];
                        $medianame = $smdata['Suppliername'];
                        echo "<option value='$mid'>$medianame</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Container for dynamic product fields -->

            <div class="camlabel">
                <label>Product</label>
                <select name="cobbProduct[]" class="mediaselect"  onchange="calculateTotalPrice()" required>
                    <option value="">-- Select Product --</option>
                    <?php
                    $smquery = "SELECT * FROM item";
                    $smresult = mysqli_query($connect, $smquery);

                    while ($smdata = mysqli_fetch_array($smresult)) {
                        $mid = $smdata['ItemId'];
                        $medianame = $smdata['Name'];
                        echo "<option value='$mid' >$medianame</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="camlabel">
                <label>Quantity</label>
                <input type="number" name="txtquantity_1" required>
            </div>
            <div class="camlabel">
                <label>Price</label>
                <input type="number" name="txtprice_1" required>
            </div>
            <div id="inputContainer"></div>

        <button type="button" class="add-product-btn" onclick="addStorage()">Add item</button>


            <div class="camlabel">
                <label>Description</label>
                <input type="text" name="txtCS" required>
            </div>
            <div class="camlabel">
                <label>Total Price</label>
                <input type="number" name="txttotalPrice" readonly>
            </div>

            <div class="formbtn">
                <input type="submit" class="buttom" name="btnsave" value="Save">
            </div>
            <div class="formbtn">
                <input type="reset" name="btnclear" value="Clear">
            </div>

        </form>
    </div>

    <script>
    // Fetch the data from PHP and assign it to a JavaScript variable
    let storageOptions = <?php
        $smquery = "SELECT * FROM item";
        $smresult = mysqli_query($connect, $smquery);
        $products = [];
        while ($smdata = mysqli_fetch_array($smresult)) {
            $products[] = [
                'ItemId' => $smdata['ItemId'],
                'Name' => $smdata['Name']
            ];
        }
        echo json_encode($products);
    ?>;

let count = 1; // Track number of added input groups

function addStorage() {
    count++; // Increment the counter
    const storageContainer = document.getElementById("inputContainer");

    // Create the first div (newDiv) for product selection
    const newDiv = document.createElement("div");
    newDiv.className = "camlabel";
    
    let storageOptionsHTML = `<label>Product Module ${count}</label><select name="cobbProduct[]" class="mediaselect" onchange="calculateTotalPrice()" >
        <option value="">-- Select Product --</option>`;

    // Populate the options from storageOptions
    storageOptions.forEach(Product => {
        storageOptionsHTML += `<option value="${Product.ItemId}">${Product.Name}</option>`;
    });

    storageOptionsHTML += `</select>`;

    newDiv.innerHTML = storageOptionsHTML;

    // Create the second div (new2Div) for quantity input
    const new2Div = document.createElement("div");
    new2Div.className = "camlabel";

    let storageOptions2HTML = `<label>Quantity</label><input type="number" name="txtquantity_${count}" oninput="calculateTotalPrice()">`;

    new2Div.innerHTML = storageOptions2HTML;

    // Create the third div (new3Div) for price input and remove button
    const new3Div = document.createElement("div");
    new3Div.className = "camlabel";

    let storageOptions3HTML = `<label>Price</label><input type="number" name="txtprice_${count}" oninput="calculateTotalPrice()">`;

    storageOptions3HTML += `<button type="button" class="remove-product-btn" onclick="removeStorage(this)">Remove Product Module</button>`;

    new3Div.innerHTML = storageOptions3HTML;

    // Append all three divs to the container
    storageContainer.appendChild(newDiv);
    storageContainer.appendChild(new2Div);
    storageContainer.appendChild(new3Div);

    // Store references to both divs in the button (to remove them later together)
    const removeButton = new3Div.querySelector(".remove-product-btn");
    removeButton.dataset.removeTarget = newDiv.id = `productModule_${count}`;

    // Call calculateTotalPrice() after adding new Storage
    calculateTotalPrice();
}

function removeStorage(button) {
    const new3Div = button.parentElement;
    const newDivId = button.dataset.removeTarget;
    const newDiv = document.getElementById(newDivId);
    const new2Div = new3Div.previousElementSibling;

    // Remove both the newDiv, new2Div, and new3Div
    newDiv.remove();
    new2Div.remove();
    new3Div.remove();

    count--;

    // Recalculate total price after removal
    calculateTotalPrice();
}

function calculateTotalPrice() {
    let totalPrice = 0;
    const productModules = document.querySelectorAll("select[name='cobbProduct[]']");
    const quantities = document.querySelectorAll("input[name^='txtquantity_']");
    const prices = document.querySelectorAll("input[name^='txtprice_']");

    productModules.forEach((product, index) => {
        const quantity = parseFloat(quantities[index].value) || 0;
        const price = parseFloat(prices[index].value) || 0;
        totalPrice += (quantity * price);
    });

    document.querySelector("input[name='txttotalPrice']").value = totalPrice.toFixed(2);
}

// Attach event listeners for instant calculation when DOM is ready
document.addEventListener("DOMContentLoaded", function() {
    // Attach 'input' event listeners for existing quantity and price fields
    document.querySelectorAll("input[name^='txtquantity_'], input[name^='txtprice_']").forEach(input => {
        input.addEventListener("input", calculateTotalPrice);
    });
});

</script>




    <div id="updatepopupForm" class="updatepopupform" style="display: <?php echo isset($_GET['ctID']) ? 'block' : 'none'; ?>">
    <span class="updatepopupbtn" title="close">&times;</span>
    <h2>Update Resupply status </h2>
    <form action="Resupply.php" method="POST" enctype="multipart/form-data">
        <div class="camlabel">
            <label>Resupply ID</label>
            <input type="text" name="txtproducteid" value="<?php echo isset($arr['ResupplyID']) ? $arr['ResupplyID'] : ''; ?>" required readonly>
        </div>
        <div class="camlabel">
            <label>Description </label>
            <input type="text" name="txtupproduct" value="<?php echo isset($arr['Description']) ? $arr['Description'] : ''; ?>" required> </div>
        <div class="camlabel">
            <label>status </label> 
            <select name="txtupstatus" class="mediaselect">
        <option value="Pending">Pending</option>
        <option value="Done">Done</option>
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
<h3>Pending List</h3>
<form action="Other.php" method="POST" class="camdatatable">
    <table class="camtable">
        <tr>
            <th>Supplier</th>
            <th>Last Change Staff</th>
            <th>Description</th>
            <th>Status</th>
            <th>Date</th>
            <th>Total Price</th>
            <th>Detail</th>
            <th>Action</th>
        </tr>
        <?php 
        if(isset($_POST['btnSearch'])) {
            $searchData = $_POST['txtsearch'];
            $searchquery = "SELECT s.SupplierName, st.Username, r.Description, r.status, r.date, r.TotalPrice, r.ResupplyID 
                            FROM Resupplyed r 
                            INNER JOIN Supplier s ON r.SupplierID = s.SupplierID 
                            INNER JOIN Staff st ON r.StaffID = st.StaffID 
                            WHERE r.Description LIKE '%$searchData%' AND r.status = 'Pending'";
            $searchresult = mysqli_query($connect, $searchquery);
        } else {
            $searchquery = "SELECT s.SupplierName, st.Username, r.Description, r.status, r.date, r.TotalPrice, r.ResupplyID 
                            FROM Resupplyed r 
                            INNER JOIN Supplier s ON r.SupplierID = s.SupplierID 
                            INNER JOIN Staff st ON r.StaffID = st.StaffID 
                            WHERE r.status = 'Pending'";
            $searchresult = mysqli_query($connect, $searchquery);
        }

        while ($agr = mysqli_fetch_array($searchresult)) {
            $ctid = $agr['ResupplyID']; // Using ResupplyID instead of SupplierName
            echo "<tr>";
            echo "<td>{$agr['SupplierName']}</td>";
            echo "<td>{$agr['Username']}</td>";
            echo "<td><p>{$agr['Description']}</p></td>";
            echo "<td>{$agr['status']}</td>";
            echo "<td>{$agr['date']}</td>";
            echo "<td>{$agr['TotalPrice']}</td>";
            echo "<td><a href='resupplydetail.php?ctID=$ctid'>View</a></td>";
                        echo "<td>
                    <a href='Resupply.php?ctID=$ctid'>Edit</a> |
                    <a href='Resupply.php?ctID=$ctid&action=delete' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
                </td>";
            echo "</tr>";
        }
        ?>
    </table>
</form>

<h3>Complete List</h3>
<form action="Other.php" method="POST" class="camdatatable">
    <table class="camtable">
        <tr>
            <th>Supplier</th>
            <th>Last Change Staff</th>
            <th>Description</th>
            <th>Status</th>
            <th>Date</th>
            <th>Total Price</th>
            <th>Detail</th>
        </tr>
        <?php 
        if(isset($_POST['btnSearch'])) {
            $searchData = $_POST['txtsearch'];
            $searchquery = "SELECT s.SupplierName, st.Username, r.Description, r.status, r.date, r.TotalPrice, r.ResupplyID 
                            FROM Resupplyed r 
                            INNER JOIN Supplier s ON r.SupplierID = s.SupplierID 
                            INNER JOIN Staff st ON r.StaffID = st.StaffID 
                            WHERE r.Description LIKE '%$searchData%' AND r.status = 'Done'";
            $searchresult = mysqli_query($connect, $searchquery);
        } else {
            $searchquery = "SELECT s.SupplierName, st.Username, r.Description, r.status, r.date, r.TotalPrice, r.ResupplyID 
                            FROM Resupplyed r 
                            INNER JOIN Supplier s ON r.SupplierID = s.SupplierID 
                            INNER JOIN Staff st ON r.StaffID = st.StaffID 
                            WHERE r.status = 'Done'";
            $searchresult = mysqli_query($connect, $searchquery);
        }

        while ($agr = mysqli_fetch_array($searchresult)) {
            $ctid = $agr['ResupplyID']; 
            echo "<tr>";
            echo "<td>{$agr['SupplierName']}</td>";
            echo "<td>{$agr['Username']}</td>";
            echo "<td><p>{$agr['Description']}</p></td>";
            echo "<td>{$agr['status']}</td>";
            echo "<td>{$agr['date']}</td>";
            echo "<td>{$agr['TotalPrice']}</td>";
            echo "<td><a href='resupplydetail.php?ctID=$ctid'>View</a></td>";
                        echo "</tr>";
        }
        ?>
    </table>
</form>
      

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
function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('txtprofile');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
</body>
</html>
