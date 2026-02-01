<?php
include('dbconnect.php');

// Logout logic
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

// Check if session variables are set
if (!isset($_SESSION['ADMINID']) || !isset($_SESSION['Aname']) || !isset($_SESSION['role'])) {
    echo "<script>
            alert('Login Again');
            window.location.href = 'index.php';
          </script>";
    exit();
}

$aid = $_SESSION['ADMINID'];
$name = $_SESSION['Aname'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Navigation</title>
</head>
<body>
    <div class="navbody">
        <nav class="navbar">
            <div class="ADlogo">
                <img class="amenuicon" src="image/joomla-logo-36.png" alt="">
                <span class="ADlogoname amenuicon">NeroTech</span>
            </div>
            <div class="navsidebar">
                <div class="ADlogo">
                    <img class="amenuicon" src="image/joomla-logo-36.png" alt="">
                    <span class="ADlogoname amenuicon">NeroTech</span>
                </div>
                <div class="sidebarinfo">
                    <ul class="ainfolists">
                        <li class="ainfolist">
                            <a href="dashboard.php" class="anavlink">
                                <img class="aicon" src="image/dashboard-solid-48.png" alt="">
                                <span class="Alink">Dashboard</span>
                            </a>
                        </li>
                        <li class="ainfolist">
                            <a href="#" class="anavlink">
                                <img class="aicon" src="image/cube-alt-solid-48.png" alt="">
                                <span class="Alink">Products</span>
                            </a>
                            <div class="dropdown-content">
                                <a href="ProductType.php" class="nav-link">Product Type</a>
                                <a href="CPU.php" class="nav-link">CPU</a>
                                <a href="GPU.php" class="nav-link">GPU</a>
                                <a href="RAM.php" class="nav-link">RAM</a>
                                <a href="Storage.php" class="nav-link">Storage</a>
                                <a href="Motherboard.php" class="nav-link">MotherBoard</a>
                                <a href="PowerSupply.php" class="nav-link">Power Supply</a>
                                <a href="Casing.php" class="nav-link">Casing</a>
                                <a href="Monitor.php" class="nav-link">Monitor</a>
                                <a href="Laptop.php" class="nav-link">Laptop</a>
                                <a href="Other.php" class="nav-link">Other</a>
                            </div>
                        </li>
                        <li class="ainfolist">
                            <a href="PreBuilding.php" class="anavlink">
                                <img class="aicon" src="image/component-solid-48.png" alt="">
                                <span class="Alink">Prebuilding</span>
                            </a>
                        </li>                       
                        <li class="ainfolist">
                            <a href="orderList.php" class="anavlink">
                                <img class="aicon" src="image/list-ul-regular-48.png" alt="">
                                <span class="Alink">Orderlist</span>
                            </a>
                        </li>
                        <li class="ainfolist">
                            <a href="Resupply.php" class="anavlink">
                                <img class="aicon" src="image/component-solid-48.png" alt="">
                                <span class="Alink">Supplied List</span>
                            </a>
                        </li>
                        <li class="ainfolist">
                            <a href="CustomerList.php" class="anavlink">
                                <img class="aicon" src="image/male-female-regular-48.png" alt="">
                                <span class="Alink">Customer List</span>
                            </a>
                        </li>
                        <li class="ainfolist">
                            <a href="supplierList.php" class="anavlink">
                                <img class="aicon" src="image/icons8-supplier-100.png" alt="">
                                <span class="Alink">Supplier List</span>
                            </a>
                        </li>
                        <?php if ($role == 'Manager' || $role == 'Assitant Manager'): ?>
                        <li class="ainfolist">
                            <a href="staffrolemange.php" class="anavlink">
                                <img class="aicon" src="image/icons8-supplier-100.png" alt="">
                                <span class="Alink">Staff List</span>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                    <div class="bottoninfo">
                        <li class="ainfolist">
                            <a href="profile.php" class="anavlink">
                                <img class="aicon" src="image/user.png" alt="">
                                <span class="Alink"><?php echo htmlspecialchars($name); ?></span>
                             </a>
                        </li>
                        <li class="ainfolist">
                            <a href="?action=logout" class="anavlink">
                                <img class="aicon" src="image/log-in-circle-solid-48.png" alt="">
                                <span class="Alink">Logout</span>
                            </a>
                        </li>
                    </div>
                </div>
            </div>
        </nav>
        <section class="anavoverlay"></section>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const dropdownLinks = document.querySelectorAll(".anavlink");

                dropdownLinks.forEach(link => {
                    const dropdown = link.nextElementSibling;
                    if (dropdown && dropdown.classList.contains("dropdown-content")) {
                        link.addEventListener("click", function (event) {
                            event.preventDefault();
                            dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
                        });
                    }
                });

                // Close dropdown when clicking outside
                document.addEventListener("click", function (event) {
                    if (!event.target.closest(".ainfolist")) {
                        document.querySelectorAll(".dropdown-content").forEach(dropdown => {
                            dropdown.style.display = "none";
                        });
                    }
                });

                // Mobile menu toggle
                const ANAvBar = document.querySelector(".navbar"),
                      AMenubtns = document.querySelectorAll(".amenuicon"),
                      Aoverlay = document.querySelector(".anavoverlay");

                AMenubtns.forEach(AMenubtn => {
                    AMenubtn.addEventListener("click", () => {
                        ANAvBar.classList.toggle("open");
                    });
                });

                Aoverlay.addEventListener("click", () => {
                    ANAvBar.classList.remove("open");
                });
            });
        </script>
    </div>
</body>
</html>