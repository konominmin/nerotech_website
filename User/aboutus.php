<?php
session_start();
include('../Admin/dbconnect.php');
if (!isset($_SESSION['UDMINID'])) {
    $isLoggedIn = false;
} else {
    $isLoggedIn = true;
    $uid= $_SESSION['UDMINID']; 
    $name = $_SESSION['Uname']; 
    $icon = $_SESSION['Uicon']; 
    $uemail = $_SESSION['Uemail'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="user.css">
    <title>About Us - NeroTech</title>
    <style>

    </style>
</head>
<body>
    <?php include('nav.php'); ?>
        <div class="about">
    <div class="about-header">
        <h1>About NeroTech</h1>
        <p>Your trusted partner in custom PC building and electronics</p>
    </div>

    <div class="about-section">
        <h2>Our Story</h2>
        <p>NeroTech began as a small electronics store in Yangon in 2016, founded by the passionate entrepreneur <strong>Htet Phyo Aung</strong>. What started as a modest shop with just two staff members quickly grew into a beloved destination for tech enthusiasts.</p>
        
    
        
        <div class="highlight-box">
            <p>In 2018, responding to customer demand, we launched our custom PC building service - a turning point that established NeroTech as a leader in personalized computer solutions nationwide.</p>
        </div>
        
        <p>Today, NeroTech is recognized for our extensive selection of PC components, exceptional cable management, and expert part recommendations that help customers build their perfect systems.</p>
    </div>

    <div class="stats-container">
        <div class="stat-item">
            <div class="stat-number">7+</div>
            <div>Years in Business</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">5000+</div>
            <div>Custom PCs Built</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">98%</div>
            <div>Customer Satisfaction</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">50+</div>
            <div>Brand Partnerships</div>
        </div>
    </div>

    <div class="about-section">
        <h2>Our Journey</h2>
        <div class="timeline">
            <div class="timeline-item left">
                <div class="timeline-content">
                    <h3>2016</h3>
                    <p>NeroTech opens its doors in Yangon as a small electronics store with just 2 staff members</p>
                </div>
            </div>
            <div class="timeline-item right">
                <div class="timeline-content">
                    <h3>2017</h3>
                    <p>Moves to Pan Soe Dan location to accommodate growing customer base, expanding to 10 staff</p>
                </div>
            </div>
            <div class="timeline-item left">
                <div class="timeline-content">
                    <h3>2018</h3>
                    <p>Launches custom PC building service, becoming a national leader in personalized computer solutions</p>
                </div>
            </div>
            <div class="timeline-item right">
                <div class="timeline-content">
                    <h3>2025</h3>
                    <p>Begins digital transformation with development of e-commerce platform to serve customers nationwide</p>
                </div>
            </div>
        </div>
    </div>


    <div class="about-section">
        <h2>Why Choose NeroTech?</h2>
        <div class="values-list">
            <ul>
                <li><strong>Expert Recommendations:</strong> Our team helps you select the perfect components for your needs</li>
                <li><strong>Quality Assurance:</strong> We work only with reputable brands and suppliers</li>
                <li><strong>Impeccable Cable Management:</strong> Attention to detail in every build</li>
                <li><strong>After-Sale Support:</strong> Comprehensive warranty and support services</li>
                <li><strong>Custom Solutions:</strong> Tailored builds for gaming, workstations, and more</li>
                <li><strong>Competitive Pricing:</strong> Right price-to-performance ratio for every budget</li>
            </ul>
        </div>
    </div>

    <div class="about-section">
        <h2>Our Mission</h2>
        <p>To provide exceptional custom PC building services and quality electronics through expert knowledge, personalized recommendations, and outstanding customer service. We aim to make technology accessible and enjoyable for everyone, from first-time builders to seasoned enthusiasts.</p>
        
        <div class="highlight-box">
            <p>As we transition to our new online platform, we remain committed to maintaining the personal touch and expertise that made our physical store successful, while reaching customers across the country.</p>
        </div>
    </div>

    <div class="about-section">
        <h2>Meet Our Team</h2>
        <div class="team-grid">
            <div class="team-member">
                <h3>Htet Phyo Aung</h3>
                <p>Founder & CEO</p>
                <p>With a passion for technology since childhood, Htet founded NeroTech to share his expertise with the community.</p>
            </div>
            <div class="team-member">
                <h3>Aung Ko</h3>
                <p>Technical Leader</p>
                <p>Specializing in high-performance systems, Aung has built over 1,000 custom PCs for satisfied customers.</p>
            </div>
            <div class="team-member">
                <h3>Nilar Win</h3>
                <p>Assitant Manager</p>
                <p>Ensuring every customer receives personalized attention and after-sales support.</p>
            </div>
            <div class="team-member">
                    <h3>Zaw Min</h3>
                <p>Sale Leader</p>
                <p>Keeping our shelves stocked with the latest components from top manufacturers and to support the customer to choose the items.</p>
            </div>
        </div>
    </div>

    <div class="about-section">
        <h2>Our Future</h2>
        <p>With our new e-commerce platform, we're excited to:</p>
        <ul>
            <li>Expand our reach to customers across the country</li>
            <li>Provide an immersive online shopping experience</li>
            <li>Offer comprehensive product information and compatibility guides</li>
            <li>Streamline the custom PC ordering process</li>
            <li>Maintain our reputation for quality and service in the digital space</li>
        </ul>
        
       
        
        <p>We invite you to join us on this exciting journey as we bring the NeroTech experience online while staying true to the values that made us successful.</p>
    </div>
    </div>
    <?php include('footer.php'); ?>
</body>
</html>