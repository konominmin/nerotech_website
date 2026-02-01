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

    if(isset($_POST['btnsave'])){
        $buildName   = mysqli_real_escape_string($connect, $_POST['txtProduct']);
        $description = mysqli_real_escape_string($connect, $_POST['txtCS']);
        $price       = mysqli_real_escape_string($connect, $_POST['txtPrice']);
    
        // Handle image upload
        $default_avatar = "image/component-solid-48.png";
        $icon = $_FILES['txtprofile']['name'];
        $folder = "image/";
        $path = !empty($icon) ? $folder . $icon : $default_avatar;
        
        if (!empty($icon) && !move_uploaded_file($_FILES['txtprofile']['tmp_name'], $path)) {
            die("<p>Cannot upload image!</p>");
        }
    
        // Check if build already exists
        $checkBuild = "SELECT * FROM Prebuild WHERE Name='$buildName'";
        if (mysqli_num_rows(mysqli_query($connect, $checkBuild)) > 0) {
            echo "<script>alert('Build already exists! Try Again'); window.location='PreBuilding.php';</script>";
            exit();
        }
    
        // Generate new PrebuildID
        $prebuildID = generateAutoID("Prebuild", "PrebuildID", "PB-", $connect);
    
        // Insert into Prebuild table
        $insertPrebuild = "INSERT INTO Prebuild (PrebuildID, Image, Name, Description) VALUES ('$prebuildID', '$path', '$buildName', '$description')";
        if (!mysqli_query($connect, $insertPrebuild)) {
            die("<script>alert('Error saving build details'); window.location='PreBuilding.php';</script>");
        }
    
        // Collect selected component IDs and set default quantity to 1
        $components = [];
        $singleComponents = ['cobbCPU', 'cobbMotherBoard', 'cobbGPU', 'cobbPowerSupply', 'cobbCasing', 'cobbCooler', 'cobbMonitor'];
        foreach ($singleComponents as $component) {
            if (!empty($_POST[$component])) {
                $components[$_POST[$component]] = 1;
            }
        }
    
        // Collect multi-select values (RAM & Storage with their count)
        foreach (['cobbRAM', 'cobbStorage'] as $multiSelect) {
            if (!empty($_POST[$multiSelect])) {
                foreach ($_POST[$multiSelect] as $item) {
                    $components[$item] = ($components[$item] ?? 0) + 1;
                }
            }
        }
    
        // Insert each selected component into Prebuilddetail
        foreach ($components as $compID => $quantity) {
            $insertDetail = "INSERT INTO Prebuilddetail (PrebuildID, ItemId, Quantity, TotalPrice) 
                              VALUES ('$prebuildID', '$compID', '$quantity', '$price')
                              ON DUPLICATE KEY UPDATE Quantity = Quantity + VALUES(Quantity), TotalPrice = VALUES(TotalPrice)";
            if (!mysqli_query($connect, $insertDetail)) {
                die("<script>alert('Error saving component details'); window.location='PreBuilding.php';</script>");
            }
        }
    
        echo "<script>alert('Product saved successfully'); window.location='PreBuilding.php';</script>";
    }

    if (isset($_GET['ctID']) && isset($_GET['action']) && $_GET['action'] == 'delete') {
        $ctID = mysqli_real_escape_string($connect, $_GET['ctID']);
        $deleteQuery = "DELETE FROM Prebuilddetail WHERE PrebuildID='$ctID'";
        $deleteResult = mysqli_query($connect, $deleteQuery);
        $deleteQuery = "DELETE FROM Prebuild WHERE PrebuildID='$ctID'";
        $deleteResult = mysqli_query($connect, $deleteQuery);
        
        if ($deleteResult) {
            echo "<script>window.alert('Product  Deleted');</script>";
        } else {
            echo "<script>window.alert('Failed to Delete Product ');</script>";
        }
        echo "<script>window.location='PreBuilding.php';</script>";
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
    <title>Prebuild</title>
</head>
<body>
<?php include('AdminNAV.php'); ?>
<div class="MainPage">
    <h1 class="Header">Prebuild List</h1>
    <div class="searchandadd">
        <!-- Search Bar -->
        <form action="PreBuilding.php" method="POST" class="searchform">
            <input type="text" name="txtsearch" placeholder="Enter Prebuild Name">
            <input type="submit" name="btnSearch" value="Search">
            <input type="button" id="addNewBtn"  class="addnew" value="Add NewBuild">
        </form>

        <!-- Add New Button -->
        
    </div>
    <div id="popupForm" class="popupform">
    <label for="" class="popupbtn" title="close">&times;</label>
    <h2>New Prebuild </h2>
            <form action="PreBuilding.php" method="POST" enctype="multipart/form-data">
            <div class="camlabel">
                     <label> Build image</label>
                     <div class="preview-section">
    <img alt="Preview image" id="txtprofile" src="image/component-solid-48.png" > 
   </div>        

    <div >        <input accept="image/*" id="fileInput" name="txtprofile" onchange="previewImage(event)" type="file" required     >
                    </div>
                    </div>
            <div class="camlabel">
                     <label> Build Name </label>
                     <input type="text" name="txtProduct" required>
                     </div>
                     <div class="camlabel">
                     <label> CPU</label>
                     <select name="cobbCPU" class="mediaselect" required>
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
    <select name="cobbMotherBoard" class="mediaselect" id="motherboardSelect" onchange="updateMaxRAM()" required>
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
                     <select name="cobbGPU" class="mediaselect" required>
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
    <select name="cobbRAM[]" class="mediaselect" onchange="calculateTotalPrice()" required> <!-- Added onchange event -->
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
</div>

<button type="button" class="add-product-btn" onclick="addRAM()">Add RAM</button>

<script>
// Preload all RAM options into a JavaScript array
const ramOptions = <?php
$ramQuery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0002'";
$ramResult = mysqli_query($connect, $ramQuery);
$ramData = [];
while ($ram = mysqli_fetch_array($ramResult)) {
    $ramData[] = [
        'ItemId' => $ram['ItemId'],
        'Name' => $ram['Name'],
        'Price' => $ram['Price']
    ];
}
echo json_encode($ramData);
?>;

let RAMCount = 1;

function addRAM() {
    const motherboardSelect = document.getElementById('motherboardSelect');
    if (!motherboardSelect.value) {
        alert("Please select a motherboard first!");
        return;
    }

    // Get max RAM slots from data attribute
    const maxRAM = parseInt(motherboardSelect.options[motherboardSelect.selectedIndex].dataset.ramslots) || 4;

    if (RAMCount >= maxRAM) {
        alert(`Maximum ${maxRAM} RAM modules allowed for this motherboard`);
        return;
    }

    RAMCount++;
    const ramContainer = document.getElementById("addRAM");

    const newDiv = document.createElement("div");
    newDiv.className = "ramModule";
    
    // Generate the RAM select options dynamically from the JavaScript array
    let ramOptionsHTML = `<label>RAM Module ${RAMCount}</label><select name="cobbRAM[]" class="mediaselect" onchange="calculateTotalPrice()">
        <option value="">-- Select RAM --</option>`;

    ramOptions.forEach(ram => {
        ramOptionsHTML += `<option value="${ram.ItemId}" data-price="${ram.Price}">${ram.Name}</option>`;
    });

    ramOptionsHTML += `</select>`;

    // Add the Remove button
    ramOptionsHTML += `<button type="button" class="remove-product-btn" onclick="removeRAM(this)">Remove RAM Module</button>`;

    newDiv.innerHTML = ramOptionsHTML;
    ramContainer.appendChild(newDiv);

    // Call calculateTotalPrice() after adding new RAM
    calculateTotalPrice();
}

// Function to remove a RAM module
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
    <select name="cobbStorage[]" class="mediaselect" onchange="calculateTotalPrice()" required> 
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
</div>

<button type="button" class="add-product-btn" onclick="addStorage()">Add Storage</button>

<script>
// Preload all Storage options into a JavaScript array
const storageOptions = <?php
$storageQuery = "SELECT * FROM item WHERE ItemtypeId = 'PT-0004'";
$storageResult = mysqli_query($connect, $storageQuery);
$storageData = [];
while ($storage = mysqli_fetch_array($storageResult)) {
    $storageData[] = [
        'ItemId' => $storage['ItemId'],
        'Name' => $storage['Name'],
        'Price' => $storage['Price']
    ];
}
echo json_encode($storageData);
?>; 

let storageCount = 1;

function addStorage() {
    const maxStorage = 3;  // For example, 3 is the maximum storage allowed

    if (storageCount >= maxStorage) {
        alert(`Maximum ${maxStorage} Storage modules allowed.`);
        return;
    }

    storageCount++;
    const storageContainer = document.getElementById("addStorage");

    const newDiv = document.createElement("div");
    newDiv.className = "storageModule";

    let storageOptionsHTML = `<label>Storage Module ${storageCount}</label><select name="cobbStorage[]" class="mediaselect" onchange="calculateTotalPrice()">
        <option value="">-- Select Storage --</option>`;

    storageOptions.forEach(storage => {
        storageOptionsHTML += `<option value="${storage.ItemId}" data-price="${storage.Price}">${storage.Name}</option>`;
    });

    storageOptionsHTML += `</select>`;

    storageOptionsHTML += `<button type="button" class="remove-product-btn" onclick="removeStorage(this)">Remove Storage Module</button>`;

    newDiv.innerHTML = storageOptionsHTML;
    storageContainer.appendChild(newDiv);

    // Call calculateTotalPrice() after adding new Storage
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
                     <select name="cobbPowerSupply" class="mediaselect" required>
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
                     <select name="cobbCasing" class="mediaselect" required>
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
                     <select name="cobbCooler" class="mediaselect" required>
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
                     <select name="cobbMonitor" class="mediaselect" required>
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
            
                    
                    <div class="camlabel">
                     <label> Description</label>
                     <input type="text" name="txtCS" required>
                    </div>
                    <div class="camlabel">
    <label>Total  Price</label>
    <input type="text" name="txtPrice" id="totalPrice" required value="TotalPrice" readonly>
</div>
                     <div class="formbtn">
                    <input type="submit" class="buttom" name="btnsave" value="Save">
                    </div>
                    <div class="formbtn">
                    <input type="reset" name="btnclear" value="Clear">
                 </div>
            </form>
                
    </div>

    <h3>Prebuild List</h3>
    <form action="PreBuilding.php" method="$_POST" class="camdatatable">
        <table class="camtable">
            <tr>
                <th>PrebuildID</th>
                <th>Productimage </th>
                <th>Prebuilde</th>
                <th>Description</th>
                <th>Price</th>
                <th>Delete</th>
            </tr>
            <?php 
if (isset($_POST['btnSearch'])) {
    $searchData = $_POST['txtsearch'];
    
    // Correct SQL query structure
    $searchquery = "
        SELECT i.PrebuildID, i.Image, i.Name, i.Description, 
               MAX(it.TotalPrice) AS TotalPrice
        FROM Prebuild i 
        INNER JOIN Prebuilddetail it ON i.PrebuildID = it.PrebuildID
        WHERE i.Name LIKE '%$searchData%'
        GROUP BY i.PrebuildID, i.Image, i.Name, i.Description
    ";
    
    $searchresult = mysqli_query($connect, $searchquery);

    if ($searchresult) {
        $count1 = mysqli_num_rows($searchresult);
        for ($i = 0; $i < $count1; $i++) {
            $agr = mysqli_fetch_array($searchresult);
            $ctid = $agr['PrebuildID'];
            $ctname = $agr['Name'];
            $ctimage = $agr['Image'];
            $ctCS = $agr['Description'];
            $ctPrice = $agr['TotalPrice'];
            
            echo "<tr>";
            echo "<td>$ctid</td>";
            echo "<td>$ctname</td>";
            echo "<td><img src='$ctimage' alt='CPU' style='margin-left: 40px;width: 70px;height: 70px;' ></td>";
            echo "<td>$ctCS MB</td>";
            echo "<td>$ctPrice $</td>";
            echo "<td>
                    <a href='PreBuilding.php?ctID=$ctid' name='btnEdit'>Edit</a> |
                    <a href='PreBuilding.php?ctID=$ctid&action=delete' name='btndelete' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
                  </td>"; 
            echo "</tr>";
        }
    } else {
        echo "Query Error: " . mysqli_error($connect);
    }
}

                 else{
             $showquery = "SELECT i.PrebuildID, i.Image, i.Name, i.Description, 
                     MAX(it.TotalPrice) AS TotalPrice 
              FROM Prebuild i
              INNER JOIN Prebuilddetail it ON i.PrebuildID = it.PrebuildID
              GROUP BY i.PrebuildID, i.Image, i.Name, i.Description";
             $showdata = mysqli_query($connect, $showquery);
             $count = mysqli_num_rows($showdata);
 
             for ($i = 0; $i < $count; $i++) {
                 $aee = mysqli_fetch_array($showdata);
                 $ctid = $aee['PrebuildID'];
                 $ctname = $aee['Name'];    
                 $ctimage = $aee['Image'];
                 $ctCS = $aee['Description'];
                 $ctPrice = $aee['TotalPrice'];
                 echo "<tr>";
                 echo "<td>$ctid</td>";
                 echo "<td>$ctname</td>";
                 echo"<td><img src='$ctimage' alt='CPU' style='margin-left: 40px;width: 70px;height: 70px;' ></td>";
                 echo "<td>$ctCS MB</td>";
                 echo "<td>$ctPrice $</td>";
                 echo "<td>
                 <a href='PreBuilding.php?ctID=$ctid&action=delete' name='btndelete' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
                       </td>"; 
                 echo "</tr>";
             }
            }
             ?>
</div>
<script>
document.addEventListener("change", calculateTotalPrice);

function calculateTotalPrice() {
    let totalPrice = 0;

    // Get all selected options
    const cpuSelect = document.querySelector("[name='cobbCPU']");
    const mbSelect = document.querySelector("[name='cobbMotherBoard']");
    const gpuSelect = document.querySelector("[name='cobbGPU']");
    const ramSelects = document.querySelectorAll("[name='cobbRAM[]']");
    const storageSelects = document.querySelectorAll("[name='cobbStorage[]']"); // Collect all storage selects
    const psuSelect = document.querySelector("[name='cobbPowerSupply']");
    const casingSelect = document.querySelector("[name='cobbCasing']");
    const coolerSelect = document.querySelector("[name='cobbCooler']");
    const monitorSelect = document.querySelector("[name='cobbMonitor']");
    
    // Get prices for each selected item
    totalPrice += getPrice(cpuSelect);
    totalPrice += getPrice(mbSelect);
    totalPrice += getPrice(gpuSelect);
    ramSelects.forEach(ram => totalPrice += getPrice(ram));
    storageSelects.forEach(storage => totalPrice += getPrice(storage)); // Loop through all storage selections
    totalPrice += getPrice(psuSelect);
    totalPrice += getPrice(casingSelect);
    totalPrice += getPrice(coolerSelect);
    totalPrice += getPrice(monitorSelect);

    // Set the total price to the input field
    document.getElementById("totalPrice").value = totalPrice.toFixed(2);
}

// Function to get the price of a selected item
function getPrice(selectElement) {
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    return selectedOption ? parseFloat(selectedOption.getAttribute('data-price') || 0) : 0;
}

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
