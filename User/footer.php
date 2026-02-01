<?php
$currentPage = basename($_SERVER['PHP_SELF'], ".php");

$isLoggedIn = isset($_SESSION['UDMINID']);
if($isLoggedIn){
    $uNam= $_SESSION['Uname'];
    $uemail=$_SESSION['Uemail'];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="user.css">
    <title>Footer</title>
</head>
<body>
<footer>
    <div class="footer-wrapper">
        
        <!-- Left Column: Contact Us -->
        <div class="footer-column contact-us">
            <h4>Contact Us</h4>
            <p>Email: support@nerotech.com</p>
            <p>Phone: +123 456 7890</p>
            <p>Address: Pan Soe Dan, Silicon Road</p>
        </div>

        <!-- Center Left Column: About Us -->
        <div class="footer-column about-us">
            <h4>About Us</h4>
            <p>NeroTech is a leading tech company providing innovative solutions in AI, cloud, and software development.</p>
            <a href="aboutus.php">Learn More</a>
        </div>
        <!-- Right Column: Products -->
        <div class="footer-column product">
            <h4>Our Products</h4>
            <ul>
                <li><a href="prebuildlist.php">Prebuild</a></li>
                <li><a href="products.php">Product</a></li>
             >
            </ul>
        </div>
    </div>

    <!-- Bottom Section: Page Indicator & Social Media -->
    <div class="footer-bottom">
    <div class="user-info">
            <?php if($isLoggedIn) { ?>    
                <h4>Name</h4>
                <p><?php echo $uNam ?></p>
                <h4>Email</h4>          
                <p><?php echo $uemail ?></p>
            <?php } ?>
            
            <div id="google_translate_element"></div>
            <script>
                function googleTranslateElementInit() {
                    new google.translate.TranslateElement({
                        pageLanguage: 'en'
                    }, 'google_translate_element');
                }
            </script>
            <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

            <h1>NeroTech</h1>
            <p class="copyright">&copy; Copyright Reserved <?php echo date('Y'); ?> NeroTech. All rights reserved.</p>
        </div>
        <p class="page-indicator">You are here: <span><?php echo ucfirst($currentPage); ?></span></p>
        <div class="social-media">
            <a href="https://facebook.com/nerotech">
                <img src="../Admin/image/8cebdc15ac019cb6b20fea91103fc497.png" alt="Facebook">
            </a>
            <a href="https://twitter.com/nerotech" target="_blank" aria-label="Twitter">
                <img src="../Admin/image/587888d9276a97055dbdbf8c0c314f8f.png" alt="Twitter">
            </a>
            <a href="https://instagram.com/nerotech" target="_blank" aria-label="Instagram">
                <img src="../Admin/image/dd47e3d4c36fd56bf284ca83bf43413d.png" alt="Instagram">
            </a>
            <a href="https://linkedin.com/company/nerotech" target="_blank" aria-label="LinkedIn">
                <img src="../Admin/image/ca6b837f26d92d933111403a16a73378.png" alt="LinkedIn">
            </a>
        </div>
    </div>
</footer> 
</body>
</html>