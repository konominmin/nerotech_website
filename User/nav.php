<?php
include('../Admin/dbconnect.php');
if (!isset($_SESSION['UDMINID'])) {
    $isLoggedIn = false;
} else {
    $isLoggedIn = true;
    $uid = $_SESSION['UDMINID']; 
    $name = $_SESSION['Uname']; 
    $icon = $_SESSION['Uicon']; 
    
    // Ensure the profile image path is correct
    if (!empty($icon) && !file_exists($icon)) {
        // If stored path is relative, prepend the base path
        if (strpos($icon, '../Admin/image/') === false) {
            $icon = '../Admin/image/' . $icon;
        }
    }
}
$cartCount = 0;

if (isset($_SESSION['pc-cart'])) {
    // Count standard items
    if (isset($_SESSION['pc-cart']['standard-items'])) {
        $standardCount = count($_SESSION['pc-cart']['standard-items']);
    } else {  
        $standardCount = 0;
    }
    if(isset($_SESSION['pc-cart']['custom-configs'])) {
        // Count custom configurations
        $customCount = count($_SESSION['pc-cart']['custom-configs']);
    } else {
        $customCount = 0;
    }
    $cartCount = $standardCount + $customCount;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="user.css">
    <title>User Navigation</title>
</head>
<body>

<header>
    <div class="navbar">
        <div class="navlogo" onclick="toggleDropdown()">
            <span>NeroTech</span>
        </div>
        <div class="links">
            <a href="Home.php">Home</a>
            <a href="custombuild.php" class="nav-link">Build your Dream</a>
            <a href="infomation.php" class="nav-link">Information</a>
            <a href="contentus.php" class="nav-link">Contact Us</a>
            <div class="dropdown">
                <a href="products.php" class="nav-link">Products</a>
                <div class="dropdown-content">
                    <a href="prebuildlist.php" class="nav-link">Prebuild</a>
                    <a href="cpulist.php" class="nav-link">CPU</a>
                    <a href="ramlist.php" class="nav-link">RAM</a>
                    <a href="graphriccardlist.php" class="nav-link">Graphhric card</a>
                    <a href="storagelist.php" class="nav-link">Storage</a>
                    <a href="cpucoolerlist.php" class="nav-link">CPU cooler</a>
                    <a href="motherboardlist.php" class="nav-link">Motherboard</a>
                    <a href="PSUlist.php" class="nav-link">Power supply</a>
                    <a href="casing.php" class="nav-link">Casing</a>
                    <a href="monitor.php" class="nav-link">Monitor</a>
                    <a href="laptop.php" class="nav-link">laptop</a>
                    <a href="other.php" class="nav-link">Assories and Other</a>
                </div>
            </div>
        </div>
        <div class="buttons">
            <?php if ($isLoggedIn): ?>
                <a href="cart.php" class="cart-btn">
                    <i class='bx bx-cart-alt'></i>
                    <span class="cart-text">Cart</span>
                    <?php if ($cartCount > 0): ?>
                        <span class="cart-count"><?= htmlspecialchars($cartCount) ?></span>
                    <?php endif; ?>
                </a>  
                <!-- Display user info and logout button if logged in -->
                <div class="usinfo">
                    <a href="userprofile.php">
                        <?php if (!empty($icon)): ?>
                            <img src="<?php echo htmlspecialchars($icon); ?>" alt="Profile Image" onerror="this.src='../Admin/image/component-solid-48.png'">
                        <?php else: ?>
                            <img src="../Admin/image/component-solid-48.png" alt="Default Profile">
                        <?php endif; ?>
                        <p><?php echo htmlspecialchars($name); ?></p>
                    </a>
                </div>
                <a class="logout" href="logout.php">Logout</a>
            <?php else: ?>
                <!-- Display login link if not logged in -->
                <a class="create-account" href="loginregister.php">Login Here</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Dropdown menu for mobile -->
    <div id="dropdownMenu" class="dropdown-toggle" style="display: none;">
        <a href="Home.php">Home</a>
        <a href="infomation.php" class="nav-link">Information</a>
        <a href="prebuildlist.php" class="nav-link">Prebuild</a>
        <div class="dropdown">
                <a href="#" class="nav-link">Products List</a>
                <div class="dropdown-content">
                    <a href="products.php" class="nav-link">Products</a>
                    <a href="cpulist.php" class="nav-link">CPU</a>
                    <a href="ramlist.php" class="nav-link">RAM</a>
                    <a href="graphriccardlist.php" class="nav-link">Graphhric card</a>
                    <a href="storagelist.php" class="nav-link">Storage</a>
                    <a href="cpucoolerlist.php" class="nav-link">CPU cooler</a>
                    <a href="motherboardlist.php" class="nav-link">Motherboard</a>
                    <a href="PSUlist.php" class="nav-link">Power supply</a>
                    <a href="casing.php" class="nav-link">Casing</a>
                    <a href="monitor.php" class="nav-link">Monitor</a>
                    <a href="laptop.php" class="nav-link">laptop</a>
                    <a href="other.php" class="nav-link">Assories and Other</a>
                </div>
            </div>
        <?php if ($isLoggedIn): ?>
            <a href="custombuild.php" class="nav-link">Build your Dream</a>
           
            <a href="Contentus.php" class="nav-link">Contact Us</a>
            <a href="cart.php" class="cart-btn">
                <i class='bx bx-cart-alt'></i>
                <span class="cart-text">Cart</span>
                <?php if ($cartCount > 0): ?>
                    <span class="cart-count"><?= htmlspecialchars($cartCount) ?></span>
                <?php endif; ?>
            </a>
            
            <a class="logins" href="userprofile.php"> <p><?php echo htmlspecialchars($name); ?></p> </a>
            <a class="logout" href="logout.php">Logout</a>
        <?php else: ?>
            <a class="create-account" href="loginregister.php">Login Here</a>
        <?php endif; ?>
    </div>
</header>

<script>
    function toggleDropdown() {
        var dropdown = document.getElementById('dropdownMenu');
        var screenWidth = window.innerWidth;

        if (screenWidth <= 1200) {
            if (dropdown.style.display === 'none' || dropdown.style.display === '') {
                dropdown.style.display = 'flex';
            } else {
                dropdown.style.display = 'none';
            }
        }
    }

    window.addEventListener('resize', function() {
        var dropdown = document.getElementById('dropdownMenu');
        var navLogo = document.querySelector('.navlogo');

        if (window.innerWidth > 1200) {
            dropdown.style.display = 'none';
            navLogo.classList.add('disabled'); 
        } else {
            navLogo.classList.remove('disabled'); 
        }
    });
</script>
</body>
</html>