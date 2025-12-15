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
        <?php
        // Add this at the top of cardPayments.php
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

        // Get payments page image (you'll need to upload this first in media management)
        $paymentsImage = getPageImage($conn, 'productdetailspageimage', 'payments_page', 'IMG/Blue and Purple Gradient Laptop Sale Banner.png');
        ?>
        <div class="product-list-page-banner">
            <img src="<?= $paymentsImage ?>" alt="Payments Page Banner"
                onerror="this.src='IMG/Blue and Purple Gradient Laptop Sale Banner.png'">
        </div>
        <div class="main-div">
            <div class="nav-bar-for-products">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="aboutUs.html">About Us</a></li>
                    <li>Payments</li>
                </ul>
            </div>

            <div class="payment-section">
                <h2>Secure & Easy Payments</h2>
                <p>Choose from multiple payment options for your convenience. All transactions are safe, fast, and
                    reliable.</p>

                <div class="payment-grid">
                    <div class="payment-card">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg" alt="Visa">
                        <h3>Visa Card</h3>
                        <p>Pay easily using your Visa credit or debit card with secure encryption.</p>
                    </div>

                    <div class="payment-card">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/b/b7/MasterCard_Logo.svg"
                            alt="MasterCard">
                        <h3>MasterCard</h3>
                        <p>Fast and secure MasterCard payments accepted worldwide.</p>
                    </div>

                    <div class="payment-card">
                        <img src="https://tse4.mm.bing.net/th/id/OIP.u9gcaw7Lk6yG8-u9d2-S2wHaEc?r=0&cb=thfvnext&rs=1&pid=ImgDetMain&o=7&rm=3"
                            alt="Credit Card">
                        <h3>Credit Card</h3>
                        <p>Make payments with any major credit card, securely and instantly.</p>
                    </div>

                    <div class="payment-card">
                        <img src="https://koko-merchant.oss-ap-southeast-1.aliyuncs.com/bnpl-site-cms-dev/kokoIframeImages/MAINLogo-HD_H_21.01.05.png"
                            alt="Koko Payments">
                        <h3>Koko Payments</h3>
                        <p>Buy now and pay later with Koko's flexible payment options.</p>
                    </div>

                    <div class="payment-card">
                        <img src="https://th.bing.com/th/id/R.f367ce6c4b1c995f9bc9f93d39e5f264?rik=WOc8fSkr%2fw6bAA&pid=ImgRaw&r=0"
                            alt="Google Pay">
                        <h3>Google Pay</h3>
                        <p>Quick and easy payments via Google Pay directly from your phone.</p>
                    </div>

                    <div class="payment-card">
                        <img src="https://tse4.mm.bing.net/th/id/OIP.qIQCvbrnxG4GeQbflbCYggHaEK?r=0&cb=thfvnext&rs=1&pid=ImgDetMain&o=7&rm=3"
                            alt="Mobile Payments">
                        <h3>Mobile Payments</h3>
                        <p>Pay on the go using your mobile wallet or USSD payments.</p>
                    </div>

                    <div class="payment-card">
                        <img src="https://www.shutterstock.com/image-vector/red-stamp-text-installment-paymentvector-260nw-451404550.jpg"
                            alt="Installation Payment">
                        <h3>Installation Payments</h3>
                        <p>Pay in easy monthly installments for selected products.</p>
                    </div>

                    <div class="payment-card">
                        <img src="https://tse4.mm.bing.net/th/id/OIP.vRQZ8vcw73umQSZ0Pg45HgHaFj?r=0&cb=thfvnext&rs=1&pid=ImgDetMain&o=7&rm=3"
                            alt="Installation Payment">
                        <h3>Paypal</h3>
                        <p>Pay in easy monthly installments for selected products.</p>
                    </div>
                </div>
            </div>

            <div class="slider-footer-logo">
                <div class="slide-track">
                    <div class="slide">
                        <img src="https://tse1.mm.bing.net/th/id/OIP.d0HxG6RlOB9ZdDRaGjJlBQHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://tse3.mm.bing.net/th/id/OIP.vKz3S_ngRSZV4x5fz6jFZQHaEL?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://th.bing.com/th/id/R.9a9ad4a0d1f617e7aea65de30d6366db?rik=tk6wzXtjAKpapg&pid=ImgRaw&r=0"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://tse1.mm.bing.net/th/id/OIP.deiRaapw8IaeixVfU8sVnQHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://th.bing.com/th/id/R.0dde0a9aadcc5f622963313bda4774d2?rik=oytVP48%2bpwWg5Q&riu=http%3a%2f%2fs3.amazonaws.com%2fbizenglish%2fwp-content%2fuploads%2f2021%2f07%2f16094336%2fSampath-Bank-3.jpg&ehk=u87BQ3Bffa844zqKTRpK5GS9H0NnTEewO3UdhIksoQM%3d&risl=&pid=ImgRaw&r=0"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://static.vecteezy.com/system/resources/previews/022/100/701/large_2x/paypal-logo-transparent-free-png.png"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://tse1.mm.bing.net/th/id/OIP.2TR2HbSK43J0FcN5q6PvdwHaFj?r=0&cb=thfvnext&rs=1&pid=ImgDetMain&o=7&rm=3"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://th.bing.com/th/id/R.205013ad5e99aef05d6ca201a9ac3a31?rik=Z0cpX2RX%2bs5a9Q&riu=http%3a%2f%2fwww.pngall.com%2fwp-content%2fuploads%2f2016%2f07%2fMastercard-PNG.png&ehk=%2fudodjGiA%2fogzZwdrBgFCGA5rNzptgXW4WqBIIdvABg%3d&risl=&pid=ImgRaw&r=0"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://tse2.mm.bing.net/th/id/OIP.hvJWCiq5a73_j3s3q0h8jwHaEK?r=0&cb=thfvnext&rs=1&pid=ImgDetMain&o=7&rm=3"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://tse1.mm.bing.net/th/id/OIP.d0HxG6RlOB9ZdDRaGjJlBQHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://tse3.mm.bing.net/th/id/OIP.vKz3S_ngRSZV4x5fz6jFZQHaEL?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://th.bing.com/th/id/R.9a9ad4a0d1f617e7aea65de30d6366db?rik=tk6wzXtjAKpapg&pid=ImgRaw&r=0"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://tse1.mm.bing.net/th/id/OIP.deiRaapw8IaeixVfU8sVnQHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://th.bing.com/th/id/R.0dde0a9aadcc5f622963313bda4774d2?rik=oytVP48%2bpwWg5Q&riu=http%3a%2f%2fs3.amazonaws.com%2fbizenglish%2fwp-content%2fuploads%2f2021%2f07%2f16094336%2fSampath-Bank-3.jpg&ehk=u87BQ3Bffa844zqKTRpK5GS9H0NnTEewO3UdhIksoQM%3d&risl=&pid=ImgRaw&r=0"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://static.vecteezy.com/system/resources/previews/022/100/701/large_2x/paypal-logo-transparent-free-png.png"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://tse1.mm.bing.net/th/id/OIP.2TR2HbSK43J0FcN5q6PvdwHaFj?r=0&cb=thfvnext&rs=1&pid=ImgDetMain&o=7&rm=3"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://th.bing.com/th/id/R.205013ad5e99aef05d6ca201a9ac3a31?rik=Z0cpX2RX%2bs5a9Q&riu=http%3a%2f%2fwww.pngall.com%2fwp-content%2fuploads%2f2016%2f07%2fMastercard-PNG.png&ehk=%2fudodjGiA%2fogzZwdrBgFCGA5rNzptgXW4WqBIIdvABg%3d&risl=&pid=ImgRaw&r=0"
                            alt="">
                    </div>
                    <div class="slide">
                        <img src="https://tse2.mm.bing.net/th/id/OIP.hvJWCiq5a73_j3s3q0h8jwHaEK?r=0&cb=thfvnext&rs=1&pid=ImgDetMain&o=7&rm=3"
                            alt="">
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