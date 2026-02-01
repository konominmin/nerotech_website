<?php 
session_start();
include('../Admin/dbconnect.php');
if (!isset($_SESSION['UDMINID'])) {
    $isLoggedIn = false;
    header("Location: loginregister.php");
    exit();
} else {
    $isLoggedIn = true;
    $uid= $_SESSION['UDMINID']; 
    $name = $_SESSION['Uname']; 
    $icon = $_SESSION['Uicon']; 
    $uemail = $_SESSION['Uemail'];
}

// Handle feedback submission
if (isset($_POST['btnfeedback'])) {
    $feedback = mysqli_real_escape_string($connect, $_POST['txtfeedback']);
    $date = date('Y-m-d');
    
    // Generate a unique feedback ID
    $feedbackid = 'FB' . uniqid();
    
    $sql = "INSERT INTO feedback (feedbackid, CustomerID, feedback, date) 
            VALUES ('$feedbackid', '$uid', '$feedback', '$date')";
    
    $result = mysqli_query($connect, $sql);
    
    if ($result) {
        echo "<script>alert('Thank you for your feedback!');</script>";
    } else {
        echo "<script>alert('Error submitting feedback. Please try again.');</script>";
    }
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
    <title>Home</title>
</head>
<body class="mainscreen">
<?php include('nav.php'); ?>
<div class="maincontentus">
    <div class="contentusheader">
        <h1>Contact Us</h1>
        <div class="breadcrumb">CONTACT US <br><br>From Here To Share Your Thoughts</div>
    </div>
    <div class="contetuscontainer">
        <div class="contact-info">
            <h2>Contact Information</h2>
            <div class="info-box">
                <i class="fas fa-envelope"></i>
                <div>
                    <h4>Email Address</h4>
                    <p>support@nerotech.com</p>
                </div>
            </div>
            <div class="info-box">
                <i class="fas fa-clock"></i>
                <div>
                    <h4>Working Time</h4>
                    <p>Mon - Fri<br>10AM - 6PM</p>
                </div>
            </div>
        </div>
        <div class="appointment-form">
            <h2>Contact Us Form</h2>
            <form action="Contentus.php" method="POST">
                <h4>Name</h4>
                <p><?php echo $name ?></p>
                <h4>Email</h4>
                <p><?php echo $uemail ?></p>
                <input type="text" name="txtsubject" placeholder="Select Subject" required>
                <textarea name="txtmessage" placeholder="Write Message..." required></textarea>
                <div class="privacy-policy">
                <input type="text" name="txtuid" class="id" value="<?php echo htmlspecialchars($uid); ?>" hidden>
                    <input type="checkbox" id="privacy-policy" required disabled>
                    <label for="privacy-policy">I agree to the <a id="privacy-link">Privacy Policy</a></label>
                </div>
                <button type="submit" name="btnsave" disabled>Submit</button>
            </form>
        </div>
    </div>
    
    <!-- Feedback Section -->
    <div class="feedback-section">
        <h2>Share Your Feedback</h2>
        <form class="feedback-form" method="POST" action="">
            <input type="hidden" name="txtuid" value="<?php echo htmlspecialchars($uid); ?>">
            <textarea name="txtfeedback" placeholder="We'd love to hear your thoughts about our service..." required></textarea>
            <button type="submit" name="btnfeedback">Submit Feedback</button>
        </form>
    </div>
</div>

<div id="privacyModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Privacy Policy</h2>
        <p>Personal Data Collection: We collect basic personal information such as your name and email.</p>
        <p>Non-Personal Data: We may also collect non-personal data like IP addresses and browser types for analytics.</p>
        <p>Access Rights: You have the right to request access to your data at any time.</p>
        <p>Legal Compliance: We comply with applicable data protection laws and regulations.</p>
        <p>Content Quality: All content on the site is thoroughly reviewed for accuracy and relevance.</p>
        <p>Reporting Violations: Users can report any content they find inappropriate or harmful.</p>
        <p>Respectful Engagement: Users are expected to engage respectfully in all forums and comment sections.</p>
        <p>Educational Focus: Content is designed to educate users on social media safety and responsible online behavior.</p>
        <p>Content Removal: Inappropriate content will be removed, and repeat offenders may be banned.</p>
        <p>Community Standards: We foster a community based on respect, kindness, and inclusivity.</p>
    </div>
</div>
<?php include('footer.php'); ?>
<script>
const modal = document.getElementById("privacyModal");
const privacyLink = document.getElementById("privacy-link");
const closeBtn = document.getElementsByClassName("close")[0];

privacyLink.onclick = function() {
    modal.style.display = "flex";
};
     
document.getElementById('privacy-policy').addEventListener('change', toggleSubmitButton);

function toggleSubmitButton() {
    const checkbox = document.getElementById('privacy-policy');
    const submitButton = document.querySelector('button[name="btnsave"]');
    submitButton.disabled = !checkbox.checked; 
}
closeBtn.onclick = function() {
    modal.style.display = "none";
};

window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
};
document.getElementById('privacy-link').addEventListener('click', function (event) {
    event.preventDefault(); 
    const checkbox = document.getElementById('privacy-policy');
    checkbox.disabled = false;
    checkbox.checked = false; 
});
</script>
</body>
</html>