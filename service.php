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
        // Add this at the top of service.php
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

        // Get services page image
        $servicesImage = getPageImage($conn, 'productdetailspageimage', 'services_page', 'IMG/Orange Modern Flash Sale Twitter Header.png');
        ?>

        <div class="product-list-page-banner">
            <img src="<?= $servicesImage ?>" alt="Services Page Banner"
                onerror="this.src='IMG/Orange Modern Flash Sale Twitter Header.png'">
        </div>
        <div class="main-div">
            <div class="nav-bar-for-products">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="aboutUs.html">About Us</a></li>
                    <li>Services</li>
                </ul>
            </div>

            <div class="services-div">
                <h1 class="ser-title">Product Warranty Support</h1>
                <div class="services-items">
                    <div class="services-item-img">
                        <img src="./IMG/DMs Logo.png" alt="">
                    </div>
                    <div class="service-details">
                        <div class="service-p">
                            <p>We provide manufacturer and store warranties for all eligible products. If your product
                                faces any manufacturing defects within the warranty period, our team will handle repairs
                                or replacements without extra cost.</p>
                        </div>
                        <div class="serive-details-list">
                            <ul>
                                <li><i class="bi bi-check-lg"></i> Covers manufacturing faults</li>
                                <li><i class="bi bi-check-lg"></i> Quick warranty claims process</li>
                                <li><i class="bi bi-check-lg"></i> Original spare parts used</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="servie-lot-div">
                <div class="service-lot-itmes">
                    <div class="service-lot-item-content">
                        <div class="ser-head">
                            <h3 class="ser-title">Repair & Maintenance Service</h3>
                        </div>
                        <div class="serive-lot-img">
                            <img src="./IMG/Minimalist Home Decor Shop Etsy Cover.png" alt="">
                        </div>
                        <div class="serive-lot-details">
                            <div class="service-p">
                                <p>Our skilled technicians repair and maintain your products to keep them in perfect
                                    working condition.</p>
                            </div>
                            <div class="serive-details-list">
                                <ul>
                                    <li><i class="bi bi-check-lg"></i> Repairs for electronics, appliances, and
                                        accessories</li>
                                    <li><i class="bi bi-check-lg"></i> Home visit repairs available</li>
                                    <li><i class="bi bi-check-lg"></i> Genuine replacement parts</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="service-lot-item-content">
                        <div class="ser-head">
                            <h3 class="ser-title">Free Service Warranty</h3>
                        </div>
                        <div class="serive-lot-img">
                            <img src="./IMG/Minimalist Home Decor Shop Etsy Cover.png" alt="">
                        </div>
                        <div class="serive-lot-details">
                            <div class="service-p">
                                <p>Many of our products come with a free service period. During this time, you can bring
                                    your product for routine checks, cleaning, or performance tuning without paying
                                    service charges.</p>
                            </div>
                            <div class="serive-details-list">
                                <ul>
                                    <li><i class="bi bi-check-lg"></i> Performance checks</li>
                                    <li><i class="bi bi-check-lg"></i> Cleaning & tune-ups</li>
                                    <li><i class="bi bi-check-lg"></i> Software updates for smart devices</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="service-lot-item-content">
                        <div class="ser-head">
                            <h3 class="ser-title">Product Health Check-Up</h3>
                        </div>
                        <div class="serive-lot-img">
                            <img src="./IMG/Minimalist Home Decor Shop Etsy Cover.png" alt="">
                        </div>
                        <div class="serive-lot-details">
                            <div class="service-p">
                                <p>We offer technical inspections for your devices to ensure they work efficiently.</p>
                            </div>
                            <div class="serive-details-list">
                                <ul>
                                    <li><i class="bi bi-check-lg"></i> Annual or seasonal check-ups</li>
                                    <li><i class="bi bi-check-lg"></i> Early fault detection</li>
                                    <li><i class="bi bi-check-lg"></i> Preventive maintenance</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="team-member-banner">
                <img src="https://th.bing.com/th/id/R.ce7078dff1694b0a2fbd2e3490dd23d7?rik=2aHcTAS0yLADIA&riu=http%3a%2f%2fmoneyworksgroup.com%2fwp-content%2fuploads%2f2023%2f10%2fFeatured-image6.jpg&ehk=j8dJMDlczgi1fhax8gguQNDDbFU%2bqLSlq3SzKXSTkfY%3d&risl=&pid=ImgRaw&r=0"
                    alt="">
            </div>

            <div class="services-div">
                <h1 class="ser-title">Technical Support</h1>
                <div class="services-items">
                    <div class="services-item-img">
                        <img src="./IMG/DMs Logo.png" alt="">
                    </div>
                    <div class="service-details">
                        <div class="service-p">
                            <p>Our friendly support team is ready to assist you with product usage, setup, or
                                troubleshooting.</p>
                        </div>
                        <div class="serive-details-list">
                            <ul>
                                <li><i class="bi bi-check-lg"></i> Phone, email & live chat support</li>
                                <li><i class="bi bi-check-lg"></i> Step-by-step guidance</li>
                                <li><i class="bi bi-check-lg"></i> Remote troubleshooting for some devices</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="servie-lot-div">
                <div class="service-lot-itmes">
                    <div class="service-lot-item-content">
                        <div class="ser-head">
                            <h3 class="ser-title">Finance & Payment Assistance</h3>
                        </div>
                        <div class="serive-lot-img">
                            <img src="./IMG/Minimalist Home Decor Shop Etsy Cover.png" alt="">
                        </div>
                        <div class="serive-lot-details">
                            <div class="service-p">
                                <p>We make purchases easier with installment plans and financial guidance.</p>
                            </div>
                            <div class="serive-details-list">
                                <ul>
                                    <li><i class="bi bi-check-lg"></i> Easy payment options</li>
                                    <li><i class="bi bi-check-lg"></i> Bank loan assistance</li>
                                    <li><i class="bi bi-check-lg"></i> Special seasonal offers</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="service-lot-item-content">
                        <div class="ser-head">
                            <h3 class="ser-title">Home Delivery & Installation</h3>
                        </div>
                        <div class="serive-lot-img">
                            <img src="./IMG/Minimalist Home Decor Shop Etsy Cover.png" alt="">
                        </div>
                        <div class="serive-lot-details">
                            <div class="service-p">
                                <p>We deliver your purchases right to your doorstep and provide installation services.
                                </p>
                            </div>
                            <div class="serive-details-list">
                                <ul>
                                    <li><i class="bi bi-check-lg"></i> Safe & quick delivery</li>
                                    <li><i class="bi bi-check-lg"></i> Professional setup at your home</li>
                                    <li><i class="bi bi-check-lg"></i> Demo on how to use your product</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="service-lot-item-content">
                        <div class="ser-head">
                            <h3 class="ser-title">Product Exchange & Buyback</h3>
                        </div>
                        <div class="serive-lot-img">
                            <img src="./IMG/Minimalist Home Decor Shop Etsy Cover.png" alt="">
                        </div>
                        <div class="serive-lot-details">
                            <div class="service-p">
                                <p>Exchange your old products for discounts on new ones or sell them back to us.</p>
                            </div>
                            <div class="serive-details-list">
                                <ul>
                                    <li><i class="bi bi-check-lg"></i> Fair market value</li>
                                    <li><i class="bi bi-check-lg"></i> Eco-friendly disposal</li>
                                    <li><i class="bi bi-check-lg"></i> Upgrade to the latest models</li>
                                </ul>
                            </div>
                        </div>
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
    </script>
</body>

</html>