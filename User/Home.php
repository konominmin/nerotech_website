<?php 
session_start();
include('../Admin/dbconnect.php');

$isLoggedIn = isset($_SESSION['UDMINID']);
$userID = $isLoggedIn ? intval($_SESSION['UDMINID']) : null; 
$query = "SELECT * FROM Prebuild ORDER BY PrebuildID DESC LIMIT 10";
$result = mysqli_query($connect, $query);

// Check if the query returns results
$prebuilds = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $prebuilds[] = $row;
    }
}
// Fetch feedback data from database
$feedbackQuery = "SELECT f.feedbackid, f.feedback, f.date, c.Username, c.profile 
                  FROM feedback f
                  JOIN Customer c ON f.CustomerID = c.CustomerID
                  ORDER BY f.date DESC
                  LIMIT 3"; 

$feedbackResult = mysqli_query($connect, $feedbackQuery);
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
<div class="welcome">
   <div class="welcomecontent">
    <div class="welcometext-section">
     <h1 class="welcome text-2xl font-bold mb-4">
      Welcome from NeroTech
     </h1>
     <div class="welcomeinfo-box">
      <p>
      Welcome to NeroTech – Your Ultimate Destination for Custom PC Accessories!

Upgrade your setup with high-quality, custom PC accessories designed for performance, style, and comfort. Whether you're a gamer, streamer, or professional, we offer top-tier keycaps, RGB lighting, cooling solutions, custom cables, and more to take your rig to the next level.

🔥 Premium Quality – Handpicked accessories for durability and performance.
🎨 Fully Customizable – Personalize your setup with unique designs.
🚀 Fast & Secure Shipping – Get your gear delivered quickly and safely.

Explore our collection and build a setup that stands out! 💻✨
      </p>
     </div>
    </div>
    <div class="welcomeimage-section">
    <img alt="watercoolingPC" class="main-image" src="../Admin/image/wat.jpg"/>
    </div>
   </div>
  </div>
  <div class="drencon">
    <div class="dreambuildcon">
        <div class="dream">ULTRALABS CUSTOMISATION</div>
        <div class="dre">BUILD YOUR DREAM CUSTOM PC</div>

        <div class="dreamtabs" id="dreamtabs">
            <span class="arrow arrow-left" onclick="prevTab()">&#10094;</span>
            <span class="arrow arrow-right" onclick="nextTab()">&#10095;</span>

            

            <?php foreach ($prebuilds as $index => $prebuild): ?>
                <a href="prebuilddetail.php?PID=<?php echo urlencode($prebuild['PrebuildID']); ?>"
                   id="tab-<?php echo $index + 1; ?>"
                   class="<?php echo $index === 0 ? 'active' : ''; ?>">
                    <img src="../Admin/<?php echo htmlspecialchars($prebuild['Image']); ?>"
                         alt="<?php echo htmlspecialchars($prebuild['Name']); ?>">
                </a>
            <?php endforeach; ?>
        </div>

        <div class="button-dream">
            <button onclick="showTabs()">BUILD YOUR DREAM</button>
        </div>

    </div>
</div>
<div class="laptop">
    <div class="container">
        <h1>Latest Arrived Laptops</h1> <!-- Fixed closing tag here -->
        <?php
$query = "SELECT * FROM item WHERE RemainingItems >= 1 AND itemtypeId = 'PT-0010' ORDER BY ItemId DESC LIMIT 8";
$result = mysqli_query($connect, $query);
        
        if (mysqli_num_rows($result) > 0) {
            echo '<div class="container">';
            while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="card">
                    <img alt="<?php echo htmlspecialchars($row['Name']); ?>" src="../Admin/<?php echo htmlspecialchars($row['Itemimage']); ?>" />
                    <h3>
                        <?php echo htmlspecialchars($row['Name']); ?>
                    </h3>
                    <div class="buttons">
                        <!-- Make sure pID is correctly set -->

                        <a href="<?php echo 'laptopdetail.php?PID=' . $row['ItemId']; ?>" class="see-all" >
                             Details
                            <i class="fas fa-chevron-right"></i>
                        </a>
                      
                    </div>
                </div>
            <?php }
            echo '</div>';
        }
        ?>
    </div>
</div>

<div class="slideshow-container" id="slideshow-container">
    <h1 class="three-d-text">Most Lastest Prebuilds</h1>

    <?php
    $query = "SELECT * FROM Prebuild LIMIT 5";
    $result = mysqli_query($connect, $query);

    if (!$result) {
        die("Query failed: " . mysqli_error($connect));
    }

    while ($row = mysqli_fetch_assoc($result)) {
        $img = htmlspecialchars($row['Image']);
        $name = htmlspecialchars($row['Name']);
        $dec = htmlspecialchars($row['Description']);
        $pID = htmlspecialchars($row['PrebuildID']);
    ?>
        <div class="slide">
            <img src="<?php echo '../Admin/'.$img; ?>" alt="<?php echo $name; ?> Image" />
            <div class="slide-info">
                <h2><?php echo $name; ?></h2>
                <p><?php echo $dec; ?></p>
                <div class="slinks">
                    <a href="<?php echo 'prebuilddetail.php?PID=' . $pID; ?>">View Product</a>
                </div>
            </div>
        </div>
    <?php
    }
    ?>

    <a class="prev" onclick="plusSlides(-1)">❮</a>
    <a class="next" onclick="plusSlides(1)">❯</a>
</div>
<div class="collabandpartnership-container">
<section class="collabandpartnership">
        <h2>Trusted by gamers, creators, scientists & corporations alike.</h2>
        <div class="logos">
            <img alt="ASUS ROG logo" src="../Admin/image/ROG logo_red.png"/>
            <img alt="NVIDIA logo" src="../Admin/image/nvidia-logo-brandlogos.net_.png"/>
            <img alt="AMD logo" src="../Admin/image/amd7686.jpg"/>
            <img alt="Intel logo" src="../Admin/image/7c731632a7fcce8fb305df97433cf32c.png  "/>
            <img alt="Corsair logo" src="../Admin/image/CORSAIRLogo2020_stack_K.png"/>
            <img alt="Logitech logo" src="../Admin/image/df1330693e3577f2d59c2cb6cc2dd83a.png"/>
            <img alt="MSI logo" src="../Admin/image/5c668a1eb2f072656e7abef8125dc9f4 (2).png"/>
            <img alt="Razer logo" src="../Admin/image/c0ee4dace393e203c995cd973955ee55.png"/>
            <img alt="Samsung logo" src="../Admin/image/55d50257a201986cdbb4d0000c503eb5.png"/>
            <img alt="Western Digital logo" src="../Admin/image/7886cfd396943cc7ba7f192e30f5b1e6.png"/>
            <img alt="Seagate logo" src="../Admin/image/7bd982c0e3e6202abeb14d86e3e866fa.png"/>
            <img alt="Gigabyte logo" src="../Admin/image/910f9fb7abf12f34b134f463bc0ca84b.png"/>
            <img alt="EVGA logo" src="../Admin/image/16232a6a9c1e956cefb440c24a50edd0.png"/>
            <img alt="Cooler Master logo" src="../Admin/image/b0dc174e126c8e9b91766553fddbeb73.png"/>
            <img alt="HyperX logo" src="../Admin/image/27c7c544b89f83ae21827e385c15f95e.png"/>
        </div>
    </section>
    <?php if ($isLoggedIn) { ?>
       
   <section class="testimonials">
   <?php 
if (mysqli_num_rows($feedbackResult) > 0) {
    while ($row = mysqli_fetch_assoc($feedbackResult)): 
?>
    <div class="testimonial">
        <img alt="Person with PC"  src="<?php echo htmlspecialchars($row['profile']); ?>"/>
        <p class="username">
            <?php echo htmlspecialchars($row['Username']); ?>
        </p>
        <p>
            <?php echo htmlspecialchars($row['feedback']); ?>
        </p>
    </div>
<?php 
    endwhile;
} else {
    // Display nothing if no testimonials exist
    // (Maintaining your original design where empty state shows nothing)
}?>
   </section>
   <?php }?>

  </div>
<?php include('footer.php'); ?>
<script>
   
    let currentTab = 1;
    let totalTabs = <?php echo count($prebuilds); ?>;

    function prevTab() {
        currentTab = (currentTab > 1) ? currentTab - 1 : totalTabs;
        changeTab(currentTab);
    }

    function nextTab() {
        currentTab = (currentTab < totalTabs) ? currentTab + 1 : 1;
        changeTab(currentTab);
    }
    let slideIndex = 0;
        showSlides();

        function showSlides() {
            let slides = document.getElementsByClassName("slide");
            for (let i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }
            slideIndex++;
            if (slideIndex > slides.length) { slideIndex = 1 }
            slides[slideIndex - 1].style.display = "flex";
            setTimeout(showSlides, 5000); 
        }

        function plusSlides(n) {
            let slides = document.getElementsByClassName("slide");
            slideIndex += n;
            if (slideIndex > slides.length) { slideIndex = 1 }
            if (slideIndex < 1) { slideIndex = slides.length }
            for (let i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }
            slides[slideIndex - 1].style.display = "flex";
        }

</script>
</body>
</html>