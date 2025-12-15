<?php
session_start();
// Add this at the top of your page (if not already there)
$server_name = "localhost";
$user_name = "root";
$password = "";
$db_name = "d_mega_store";
$conn = new mysqli($server_name, $user_name, $password, $db_name);

// Function to get logo from database
function getLogo($conn, $default_logo)
{
    $sql = "SELECT file_name FROM media_management WHERE media_type = 'logochange' AND media_name = 'main_logo'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return 'upload/' . $row['file_name'];
    }
    return $default_logo;
}

// Get logo image
$logoImage = getLogo($conn, './IMG/DMs Logo.png');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "d_mega_store";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize message variables
$feedbackMessage = "";
$enquiryMessage = "";

// Handle Feedback Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['feedback_submit'])) {
    
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        $feedbackMessage = '<div class="message error">Please login first to submit feedback!</div>';
    } else {
        $name = trim($_POST['name']);
        $phone = trim($_POST['phone']);
        $feedback = trim($_POST['feedback']);

        // Basic validation
        if (empty($name) || empty($phone) || empty($feedback)) {
            $feedbackMessage = '<div class="message error">All fields are required</div>';
        } else {
            // Insert into database
            $stmt = $conn->prepare("INSERT INTO feedback (name, phone, feedback, user_id) VALUES (?, ?, ?, ?)");
            $user_id = $_SESSION['user_id'];
            $stmt->bind_param("sssi", $name, $phone, $feedback, $user_id);

            if ($stmt->execute()) {
                $feedbackMessage = '<div class="message success">Thank you for your feedback!</div>';
                // Clear form fields
                $_POST['name'] = $_POST['phone'] = $_POST['feedback'] = '';
            } else {
                $feedbackMessage = '<div class="message error">Failed to submit feedback. Please try again.</div>';
            }

            $stmt->close();
        }
    }
}

// Handle Enquiry Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enquiry_submit'])) {
    
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        $enquiryMessage = '<div class="message error">Please login first to submit enquiry!</div>';
    } else {
        $name = trim($_POST['enquiry_name']);
        $phone = trim($_POST['enquiry_phone']);
        $email = trim($_POST['enquiry_email']);
        $message = trim($_POST['enquiry_message']);

        // Basic validation
        if (empty($name) || empty($phone) || empty($email) || empty($message)) {
            $enquiryMessage = '<div class="message error">All fields are required</div>';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $enquiryMessage = '<div class="message error">Please enter a valid email address</div>';
        } else {
            // Insert into database
            $stmt = $conn->prepare("INSERT INTO enquiries (name, phone, email, message, user_id) VALUES (?, ?, ?, ?, ?)");
            $user_id = $_SESSION['user_id'];
            $stmt->bind_param("ssssi", $name, $phone, $email, $message, $user_id);

            if ($stmt->execute()) {
                $enquiryMessage = '<div class="message success">Your enquiry has been submitted successfully!</div>';
                // Clear form fields
                $_POST['enquiry_name'] = $_POST['enquiry_phone'] = $_POST['enquiry_email'] = $_POST['enquiry_message'] = '';
            } else {
                $enquiryMessage = '<div class="message error">Failed to submit enquiry. Please try again.</div>';
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="./CSS/style.css">
    <link rel="stylesheet" href="./CSS/style2.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/js/lightslider.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/css/lightslider.min.css">
    <link rel="stylesheet" href="./SLIDER CSS/slider.css">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Team Members Slider Link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
    <title>Contact Us - D Mega Store</title>
    <style>
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            font-weight: bold;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .login-message {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            text-align: center;
        }
        
        .login-message a {
            color: #007bff;
            text-decoration: underline;
            font-weight: bold;
        }
        
        .login-message a:hover {
            color: #0056b3;
        }
    </style>
</head>

<body>
    <nav id="navbar">
        <div class="searchbar">
            <div class="serach-contents">
                <div class="logo-name">
                    <img src="<?= $logoImage ?>" alt="D Mega Store Logo" onerror="this.src='./IMG/DMs Logo.png'">
                    <h1>D MEGA STORE</h1>
                </div>
                <div class="searchbar-i">
                    <div class="search-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="search-filter" placeholder="Search product...">
                    </div>
                </div>
                <div class="admin-panel-icon">
                    <a href="./Admin Panel/dashboard.php"><i class="fa-solid fa-user-tie"></i></a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Search Product List Page -->
    <div class="search-filter-list-demo-div">
        <div class="serach-product-list">
            <div class="serach-item-head">
                <h2>Search Product List</h2>
            </div>
            <div class="search-products-list-div" id="search-results"></div>
        </div>
    </div>

    <!-- Main product List start -->
    <main>
        <?php
        // Add this at the top of contactUs.php
        $server_name = "localhost";
        $user_name = "root";
        $password = "";
        $db_name = "d_mega_store";
        $conn = new mysqli($server_name, $user_name, $password, $db_name);

        // Function to get image from database
        function getPageImage($conn, $media_type, $media_name, $default_image)
        {
            $sql = "SELECT file_name FROM media_management WHERE media_type = ? AND media_name = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $media_type, $media_name);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                return 'upload/' . $row['file_name'];
            }
            return $default_image;
        }

        // Get contact us page image
        $contactImage = getPageImage($conn, 'productdetailspageimage', 'contact_page', 'https://cdn.vectorstock.com/i/500p/58/14/mega-sale-banner-for-your-online-store-in-3d-vector-42935814.jpg');
        ?>

        <div class="product-list-page-banner">
            <div class="contactus-page-banner">
                <img src="<?= $contactImage ?>" alt="Contact Us Banner"
                    onerror="this.src='https://cdn.vectorstock.com/i/500p/58/14/mega-sale-banner-for-your-online-store-in-3d-vector-42935814.jpg'">
                <div class="black-gradient-overlay"></div>
                <div class="banner-content">
                    <h1>How Can I Help You</h1>
                    <button>Chat With Us</button>
                </div>
            </div>
        </div>
        <div class="main-div">
            <div class="nav-bar-for-products">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="aboutUs.html">About Us</a></li>
                    <li>Contact Us</li>
                </ul>
            </div>
        </div>

        <div class="contact-us-first-div">
            <h1>Contact with us</h1>
            <div class="contact-us-items-div">
                <div class="contact-us-item">
                    <div class="contact-icon">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <h3>Mobile Number</h3>
                    <h4>+94 111545454</h4>
                </div>
                <div class="contact-us-item">
                    <div class="contact-icon">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <h3>E - Mail</h3>
                    <h4>info@dmegastore.com</h4>
                </div>
                <div class="contact-us-item">
                    <div class="contact-icon">
                        <i class="bi bi-chat-left-dots-fill"></i>
                    </div>
                    <h3>Chat</h3>
                    <h4>Online Chat</h4>
                </div>
            </div>
        </div>

        <div class="feedback-content-div" id="feedback-content-div">
            <div class="feedback-div">
                <div class="feedback-content-form">
                    <div class="feedback-content">
                        <h2>Feed Back</h2>
                        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Incidunt, dolorum unde. Accusantium
                            maxime beatae minus ea, consectetur culpa temporibus eius error perspiciatis aspernatur
                            delectus sit dicta illum assumenda quam iusto. Ratione aliquid cum reiciendis! Quia voluptas
                            praesentium sit sequi delectus nostrum temporibus ipsum eveniet atque? Magnam sapiente esse
                            qui modi! Neque rerum quam reiciendis exercitationem beatae praesentium corrupti sint in.
                        </p>
                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Perferendis doloremque rerum magni
                            consectetur tenetur ratione amet, corporis nam nostrum maxime!</p>
                        
                        <!-- Login Message for Feedback -->
                        <?php if (!isset($_SESSION['user_id'])): ?>
                            <div class="login-message">
                                <h3>Login Required</h3>
                                <p>You need to be logged in to submit feedback. Please <a href="register.php">login or register</a> to continue.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="feedback-form">
                        <h2>Give your feed back</h2>
                        <?php echo $feedbackMessage; ?>
                        <form method="POST" action="">
                            <label for="name">Name :-</label>
                            <input type="text" name="name" placeholder="Name"
                                value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                                <?php echo !isset($_SESSION['user_id']) ? 'disabled' : 'required'; ?>>
                            <label for="phone">Phone Number :-</label>
                            <input type="text" name="phone" placeholder="Phone Number"
                                value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                                <?php echo !isset($_SESSION['user_id']) ? 'disabled' : 'required'; ?>>
                            <label for="feedback">Feed Back :-</label>
                            <textarea name="feedback" placeholder="Give Your Feed Back..."
                                <?php echo !isset($_SESSION['user_id']) ? 'disabled' : 'required'; ?>><?php echo isset($_POST['feedback']) ? htmlspecialchars($_POST['feedback']) : ''; ?></textarea>
                            <button type="submit" name="feedback_submit" id="feedbacksend" 
                                <?php echo !isset($_SESSION['user_id']) ? 'disabled' : ''; ?>>
                                <?php echo isset($_SESSION['user_id']) ? 'Send' : 'Please Login'; ?>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="feedback-img-div">
                    <div class="feedback-img">
                        <img src="./IMG/feed back img.png" alt="">
                    </div>
                </div>
            </div>
        </div>

        <div class="enquery-template" id="enquery-template">
            <div class="enquery-form-div">
                <div class="enquery-banner-img">
                    <div class="enquery-form-and-details">
                        <div class="enquery-form-details">
                            <h2>Enquiry</h2>
                            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Expedita officiis mollitia
                                laudantium ducimus nulla ipsa, placeat quam, rem similique possimus in beatae,
                                accusantium deserunt. Quidem doloremque non dolorem odio aperiam dolores inventore
                                perferendis veritatis veniam optio? Laborum, praesentium, fuga vel minima nisi molestiae
                                ipsum ullam impedit repudiandae aliquam facere quisquam?</p>
                                
                            <!-- Login Message for Enquiry -->
                            <?php if (!isset($_SESSION['user_id'])): ?>
                                <div class="login-message">
                                    <h3>Login Required</h3>
                                    <p>You need to be logged in to submit an enquiry. Please <a href="register.php">login or register</a> to continue.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="enquery-form">
                            <h3>Get In Touch</h3>
                            <?php echo $enquiryMessage; ?>
                            <form method="POST" action="">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" name="enquiry_name" placeholder="Your full name"
                                        value="<?php echo isset($_POST['enquiry_name']) ? htmlspecialchars($_POST['enquiry_name']) : ''; ?>"
                                        <?php echo !isset($_SESSION['user_id']) ? 'disabled' : 'required'; ?>>
                                </div>
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <input type="tel" name="enquiry_phone" placeholder="Your phone number"
                                        value="<?php echo isset($_POST['enquiry_phone']) ? htmlspecialchars($_POST['enquiry_phone']) : ''; ?>"
                                        <?php echo !isset($_SESSION['user_id']) ? 'disabled' : 'required'; ?>>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="enquiry_email" placeholder="Your email address"
                                        value="<?php echo isset($_POST['enquiry_email']) ? htmlspecialchars($_POST['enquiry_email']) : ''; ?>"
                                        <?php echo !isset($_SESSION['user_id']) ? 'disabled' : 'required'; ?>>
                                </div>
                                <div class="form-group">
                                    <label>Message</label>
                                    <textarea name="enquiry_message" placeholder="How can we help you?"
                                        <?php echo !isset($_SESSION['user_id']) ? 'disabled' : 'required'; ?>><?php echo isset($_POST['enquiry_message']) ? htmlspecialchars($_POST['enquiry_message']) : ''; ?></textarea>
                                </div>
                                <button type="submit" name="enquiry_submit" 
                                    <?php echo !isset($_SESSION['user_id']) ? 'disabled' : ''; ?>>
                                    <?php echo isset($_SESSION['user_id']) ? 'Send Message' : 'Please Login'; ?>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="help-div">
            <div class="help-center-div">
                <h2>How Can I Help You ?</h2>
                <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Rem animi earum ad! Quibusdam pariatur
                    similique doloribus aspernatur, autem reiciendis nulla molestias officiis quas et blanditiis aliquid
                    illo dolore ab illum voluptatum harum. Tempora deserunt dolorum, quaerat debitis, nostrum
                    exercitationem necessitatibus cumque commodi praesentium sit maxime saepe asperiores reprehenderit
                    aliquid. Ratione nulla recusandae eveniet inventore veritatis, fuga quidem qui quis. Voluptatibus!
                </p>
            </div>
        </div>

        <div class="location-div">
            <div class="location-details-div">
                <div class="location-img">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126796.14504645794!2d80.3708484!3d7.4786531!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae34100772ce6ff%3A0xc2e0004e316fb788!2sWebtezza%20(PVT)%20LTD!5e0!3m2!1sen!2slk!4v1699542729673!5m2!1sen!2slk"
                        style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <div class="location-details">
                    <h2>Location <i class="bi bi-geo-alt-fill"></i></h2>
                    <p>We are located in the heart of Parakadheniya. Visit us for more details or contact us through the
                        information provided below.</p>
                    <p>Parakadheniya,</p>
                    <p>Kurunegal</p>
                    <p>+94 111545454</p>
                    <ul>
                        <li><a href=""><i class="bi bi-facebook" style="color: rgb(0, 153, 255);"></i></a></li>
                        <li><a href=""><i class="bi bi-linkedin" style="color: rgb(8, 0, 255);"></i></a></li>
                        <li><a href=""><i class="bi bi-telegram" style="color: rgb(0, 200, 255);"></i></a></li>
                        <li><a href=""><i class="bi bi-whatsapp" style="color: rgb(13, 255, 0);"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="slider-footer-logo">
            <div class="slide-track">
                <div class="slide">
                    <a href=""><i class="bi bi-facebook" style="color: rgb(0, 191, 255);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-instagram" style="color: rgb(255, 0, 76);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-linkedin" style="color: rgb(0, 72, 255);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-messenger" style="color: rgb(132, 0, 255);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-snapchat" style="color: rgb(255, 251, 0);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-telegram" style="color: rgb(0, 191, 255);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-tiktok" style="color: rgb(0, 0, 0);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-twitter-x" style="color: rgb(0, 0, 0);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-whatsapp" style="color: rgb(0, 255, 42);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-youtube" style="color: rgb(255, 0, 0);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-telephone-fill" style="color: rgb(88, 88, 88);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-chat-dots-fill" style="color: rgb(123, 123, 123);"></i></a>
                </div>

                <div class="slide">
                    <a href=""><i class="bi bi-facebook" style="color: rgb(0, 191, 255);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-instagram" style="color: rgb(255, 0, 76);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-linkedin" style="color: rgb(0, 72, 255);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-messenger" style="color: rgb(132, 0, 255);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-snapchat" style="color: rgb(255, 251, 0);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-telegram" style="color: rgb(0, 191, 255);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-tiktok" style="color: rgb(0, 0, 0);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-twitter-x" style="color: rgb(0, 0, 0);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-whatsapp" style="color: rgb(0, 255, 42);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-youtube" style="color: rgb(255, 0, 0);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-telephone-fill" style="color: rgb(88, 88, 88);"></i></a>
                </div>
                <div class="slide">
                    <a href=""><i class="bi bi-chat-dots-fill" style="color: rgb(123, 123, 123);"></i></a>
                </div>
            </div>
        </div>

    </main>
    <!-- Main product List End -->


    <div class="additional-details-content">
        <div class="additional-content-div">
            <div class="additonal-item"  data-aos-duration="1000" data-aos-delay="500">
                <div class="add-icon-div">
                    <i class="fa-solid fa-truck"></i>
                </div>
                <div class="add-name">
                    <h1>Island-Wide-Delivery</h1>
                </div>
            </div>

            <div class="additonal-item"  data-aos-duration="1000" data-aos-delay="500">
                <div class="add-icon-div">
                    <i class="fa-solid fa-award"></i>
                </div>
                <div class="add-name">
                    <h1>Trusted Warrenty</h1>
                </div>
            </div>

            <div class="additonal-item"  data-aos-duration="1000" data-aos-delay="500">
                <div class="add-icon-div">
                    <i class="fa-solid fa-phone-volume"></i>
                </div>
                <div class="add-name">
                    <h1>After Sales Service</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="add-to-cart"  data-aos-duration="1000" data-aos-delay="500">
        <h4 id="cart-count">0</h4>
        <a href="addCart.php"><i class="fa-solid fa-cart-plus"></i></a>
    </div>

    <footer>
        <div class="footer-div">
            <div class="footer-main-content">
                <div class="footer-top">
                    <div class="dmegastore-name">
                        <img src="<?= $logoImage ?>" alt="D Mega Store Logo" onerror="this.src='./IMG/DMs Logo.png'">
                        <h1><strong style="color:rgb(255, 255, 255);">D</strong> MEGA <strong
                                style="color:rgb(255, 255, 255);">STORE</strong></h1>
                    </div>

                    <div class="suscribe-div">
                        <form action="./PHP/subscribe.php" method="POST" class="subscribe-form" id="subscribeForm">
                            <input type="email" name="email" placeholder="Enter your email..." required>
                            <button type="submit">Subscribe</button>
                        </form>
                        <div id="subscribeMessage"
                            style="display: none; margin-top: 10px; padding: 10px; border-radius: 5px;"></div>
                    </div>
                </div>

                <div class="footer-items">
                    <!-- Column 1 - D Mega Store -->
                    <div class="footer-details">
                        <h2>D Mega Store</h2>
                        <ul>
                            <li><a href="./aboutUs.php">About DMS</a></li>
                            <li><a href="./aboutUs.php#career-section">Careers</a></li>
                            <li><a href="./service.php">Services</a></li>
                            <li><a href="./privacyPolicy.php">Privacy Policy</a></li>
                        </ul>
                    </div>

                    <!-- Column 2 - Quick Links -->
                    <div class="footer-details">
                        <h2>Quick Links</h2>
                        <ul>
                            <li><a href="./contactUs.php">Contact us</a></li>
                            <li><a href="./contactUs.php#feedback-content-div">Feed Back</a></li>
                            <li><a href="mailto:info@dms.com">info@dms.com</a></li>
                            <li><a href="tel:+94111454545">+94 111454545</a></li>
                        </ul>
                    </div>

                    <!-- Column 3 - Support -->
                    <div class="footer-details">
                        <h2>Support</h2>
                        <ul>
                            <li><a href="./contactUs.php">Help Center</a></li>
                            <li><a href="./cardPayments.php">Card Payments</a></li>
                            <li><a href="./service.php">Warranty</a></li>
                            <li><a href="./register.php">Register & Login</a></li>
                        </ul>
                    </div>

                    <!-- Column 4 - Follow Us & Payment -->
                    <div class="footer-details">
                        <h2>Follow Us</h2>
                        <ul class="social-links">
                            <li><a href="#"><i class="fab fa-whatsapp"></i></a></li>
                            <li><a href="#"><i class="fab fa-facebook"></i></a></li>
                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="#"><i class="fab fa-tiktok"></i></a></li>
                            <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                        </ul>

                        <!-- Compact Payment Logos Section -->
                        <div class="payment-logos-container">
                            <h3>We Accept</h3>
                            <div class="payment-scroller">
                                <div class="payment-slide">
                                    <img src="https://tse1.mm.bing.net/th/id/OIP.d0HxG6RlOB9ZdDRaGjJlBQHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                                        alt="Visa">
                                </div>
                                <div class="payment-slide">
                                    <img src="https://tse3.mm.bing.net/th/id/OIP.vKz3S_ngRSZV4x5fz6jFZQHaEL?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                                        alt="Mastercard">
                                </div>
                                <div class="payment-slide">
                                    <img src="https://th.bing.com/th/id/R.9a9ad4a0d1f617e7aea65de30d6366db?rik=tk6wzXtjAKpapg&pid=ImgRaw&r=0"
                                        alt="American Express">
                                </div>
                                <div class="payment-slide">
                                    <img src="https://tse1.mm.bing.net/th/id/OIP.deiRaapw8IaeixVfU8sVnQHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                                        alt="Discover">
                                </div>
                                <div class="payment-slide">
                                    <img src="https://th.bing.com/th/id/R.0dde0a9aadcc5f622963313bda4774d2?rik=oytVP48%2bpwWg5Q&riu=http%3a%2f%2fs3.amazonaws.com%2fbizenglish%2fwp-content%2fuploads%2f2021%2f07%2f16094336%2fSampath-Bank-3.jpg&ehk=u87BQ3Bffa844zqKTRpK5GS9H0NnTEewO3UdhIksoQM%3d&risl=&pid=ImgRaw&r=0"
                                        alt="Sampath Bank">
                                </div>
                                <div class="payment-slide">
                                    <img src="https://static.vecteezy.com/system/resources/previews/022/100/701/large_2x/paypal-logo-transparent-free-png.png"
                                        alt="PayPal">
                                </div>
                                <!-- Duplicate for seamless infinite scroll -->
                                <div class="payment-slide">
                                    <img src="https://tse1.mm.bing.net/th/id/OIP.d0HxG6RlOB9ZdDRaGjJlBQHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                                        alt="Visa">
                                </div>
                                <div class="payment-slide">
                                    <img src="https://tse3.mm.bing.net/th/id/OIP.vKz3S_ngRSZV4x5fz6jFZQHaEL?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                                        alt="Mastercard">
                                </div>
                                <div class="payment-slide">
                                    <img src="https://th.bing.com/th/id/R.9a9ad4a0d1f617e7aea65de30d6366db?rik=tk6wzXtjAKpapg&pid=ImgRaw&r=0"
                                        alt="American Express">
                                </div>
                                <div class="payment-slide">
                                    <img src="https://tse1.mm.bing.net/th/id/OIP.deiRaapw8IaeixVfU8sVnQHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                                        alt="Discover">
                                </div>
                                <div class="payment-slide">
                                    <img src="https://th.bing.com/th/id/R.0dde0a9aadcc5f622963313bda4774d2?rik=oytVP48%2bpwWg5Q&riu=http%3a%2f%2fs3.amazonaws.com%2fbizenglish%2fwp-content%2fuploads%2f2021%2f07%2f16094336%2fSampath-Bank-3.jpg&ehk=u87BQ3Bffa844zqKTRpK5GS9H0NnTEewO3UdhIksoQM%3d&risl=&pid=ImgRaw&r=0"
                                        alt="Sampath Bank">
                                </div>
                                <div class="payment-slide">
                                    <img src="https://static.vecteezy.com/system/resources/previews/022/100/701/large_2x/paypal-logo-transparent-free-png.png"
                                        alt="PayPal">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-p">
                    <div class="footer-c">
                        <p>&copy; 2024 D Mega Store (Degitel Mega Store PVT LTD). All rights reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="./JS/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
    <!-- Team Members Silder -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script>
        updateCartCount();
        searchFilterWindow();
        teamMSlider();
        aosInit();
        scrollWindow();
        lightsliderOption();
        vedioScrollAutoOf();

        // Auto-hide messages after 5 seconds
        setTimeout(function () {
            const messages = document.querySelectorAll('.message');
            messages.forEach(function (message) {
                message.style.display = 'none';
            });
        }, 5000);
        
        // Add click event for disabled buttons to show login message
        document.addEventListener('DOMContentLoaded', function() {
            const disabledButtons = document.querySelectorAll('button[disabled]');
            disabledButtons.forEach(function(button) {
                if (button.textContent.includes('Please Login')) {
                    button.addEventListener('click', function(e) {
                        e.preventDefault();
                        alert('Please login first to use this feature!');
                        window.location.href = 'register.php';
                    });
                }
            });
        });
    </script>
</body>

</html>

<?php
// Close database connection
$conn->close();
?>