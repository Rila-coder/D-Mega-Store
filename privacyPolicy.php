<?php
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
    <title>Document</title>
    <style>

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
        <div class="main-div">
            <div class="nav-bar-for-products">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="contactUs.html">Contact Us</a></li>
                    <li>Privacy Policy</li>
                </ul>
            </div>

            <div class="privacy-policy-div">
                <div class="privacy-policy-contents">
                    <div class="privacy-policy-item">
                        <h2>Information We Collect</h2>
                        <p>We may collect the following information:</p>
                        <ul>
                            <li>Personal Information: Name, email address, phone number, delivery address, etc.</li>
                            <li>Account Information: Username, password (encrypted), and order history.</li>
                            <li>Payment Information: Only payment-related details necessary to process your order (we do
                                not store your full card details).</li>
                            <li>Browsing Data: IP address, browser type, device type, and pages visited.</li>
                        </ul>
                    </div>

                    <div class="privacy-policy-item">
                        <h2>How We Use Your Information</h2>
                        <p>We use your information to:</p>
                        <ul>
                            <li>Process and deliver your orders.</li>
                            <li>Communicate with you about your purchases or inquiries.</li>
                            <li>Improve our website, products, and services.</li>
                            <li>Send promotional offers (only if you choose to receive them).</li>
                        </ul>
                    </div>

                    <div class="privacy-policy-item">
                        <h2>Sharing Your Information</h2>
                        <p>We do not sell or rent your personal data to third parties.
                            We may share your information only with:</p>
                        <ul>
                            <li>Delivery partners (to deliver your products).</li>
                            <li>Payment gateways (to process payments securely).</li>
                            <li>Legal authorities (if required by law).</li>
                        </ul>
                    </div>

                    <div class="privacy-policy-item">
                        <h2>Data Security</h2>
                        <p>We use secure systems to protect your personal data.</p>
                        <ul>
                            <li>Passwords are encrypted.</li>
                            <li>Payments are processed through secure payment gateways.</li>
                            <li>We take steps to prevent unauthorized access to your data.</li>
                        </ul>
                    </div>

                    <div class="privacy-policy-item">
                        <h2>Cookies</h2>
                        <p>Our website uses cookies to improve your browsing experience. You can disable cookies in your
                            browser settings, but some features may not work properly.</p>
                    </div>

                    <div class="privacy-policy-item">
                        <h2>Your Rights</h2>
                        <p>You have the right to:</p>
                        <ul>
                            <li>Access the personal data we store about you.</li>
                            <li>Request corrections to your information.</li>
                            <li>Request deletion of your account.</li>
                            <li>Opt-out of marketing emails at any time.</li>
                        </ul>
                    </div>

                    <div class="privacy-policy-item">
                        <h2>Changes to This Policy</h2>
                        <p>We may update this Privacy Policy from time to time. The updated policy will be posted on
                            this page with the date of the latest revision.</p>
                    </div>
                </div>
            </div>

        </div>
    </main>
    <!-- Main product List End -->


    <div class="additional-details-content">
        <div class="additional-content-div">
            <div class="additonal-item" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="500">
                <div class="add-icon-div">
                    <i class="fa-solid fa-truck"></i>
                </div>
                <div class="add-name">
                    <h1>Island-Wide-Delivery</h1>
                </div>
            </div>

            <div class="additonal-item" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="500">
                <div class="add-icon-div">
                    <i class="fa-solid fa-award"></i>
                </div>
                <div class="add-name">
                    <h1>Trusted Warrenty</h1>
                </div>
            </div>

            <div class="additonal-item" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="500">
                <div class="add-icon-div">
                    <i class="fa-solid fa-phone-volume"></i>
                </div>
                <div class="add-name">
                    <h1>After Sales Service</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="add-to-cart" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="500">
        <h4 id="cart-count">0</h4>
        <a href="addCart.html"><i class="fa-solid fa-cart-plus"></i></a>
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
        teamMSlider();
        aosInit();
        scrollWindow();
        lightsliderOption();
        vedioScrollAutoOf();
        searchFilterWindow();
    </script>
</body>

</html>