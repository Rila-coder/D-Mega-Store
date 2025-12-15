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
        $server_name = "localhost";
        $user_name = "root";
        $password = "";
        $db_name = "d_mega_store";
        $conn = new mysqli($server_name, $user_name, $password, $db_name);

        // Fetch About Us video from database
        $sql = "SELECT file_name FROM media_management WHERE media_type = 'aboutusvedio' AND media_name = 'about_video'";
        $result = mysqli_query($conn, $sql);

        $videoPath = './IMG/Vedio/D Mega Store Experience-VEED.mp4'; // Default fallback
        
        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $videoPath = 'upload/' . $row['file_name'];

            // DEBUG
            echo "<!-- About Us Video: $videoPath -->";
        }
        ?>

        <div class="product-list-page-banner">
            <div class="video-wrapper">
                <video id="myVideo" autoplay muted loop controls width="100%">
                    <source src="<?= $videoPath ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
        <div class="main-div">
            <div class="nav-bar-for-products">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li>About Us</li>
                </ul>
            </div>

            <div class="founder-div">
                <div class="founder-details-div">
                    <div class="founder-img">
                        <div class="founder-tag">
                            <h3>Founder & CEO</h3>
                        </div>
                        <img src="https://th.bing.com/th/id/OIP.1qvyXaKAhvv1lIFQ7d9PjgHaHa?r=0&o=7rm=3&rs=1&pid=ImgDetMain&o=7&rm=3"
                            alt="">
                    </div>
                    <div class="founder-dtails">
                        <h2 class="founder-name">A. M. Rila</h2>
                        <p class="founder-description">
                            A. M. Rila is the visionary behind D Mega Store, an innovative e-commerce platform that
                            brings high-quality mobile products and accessories to customers with ease. With a passion
                            for technology and entrepreneurship, he established D Mega Store to provide a trusted,
                            customer-friendly online shopping experience.
                        </p>
                        <p class="founder-description">
                            Under A. M. Rila’s leadership, D Mega Store has grown rapidly by focusing on customer
                            satisfaction, fast delivery, and quality products. His dedication to innovation and digital
                            technology has helped build a strong online presence and a trusted brand among young and
                            tech-savvy customers.
                        </p>
                        <button id="seeMore-Founder">See More</button>
                    </div>
                </div>
            </div>

            <div class="statement">
                <div class="statement-content">
                    <div class="statemnet-div">
                        <div class="statement-img">
                            <img src="https://th.bing.com/th/id/R.e18a426aba17f9db7e1c5ad5e63821fe?rik=qzhdBTLLBEEaNw&pid=ImgRaw&r=0"
                                alt="">
                        </div>
                        <div class="statement-details">
                            <h2>Vision</h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minus esse consequatur beatae
                                aliquid dolores quia architecto dolorum eveniet quisquam veniam!</p>
                            <button id="seeMore-statement">See More</button>
                        </div>
                    </div>

                    <div class="statemnet-div">
                        <div class="statement-img">
                            <img src="https://th.bing.com/th/id/OIP.WTDABnW5JZPWcKpUK8sB1QHaE8?r=0&o=7rm=3&rs=1&pid=ImgDetMain&o=7&rm=3"
                                alt="">
                        </div>
                        <div class="statement-details">
                            <h2>Mission</h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minus esse consequatur beatae
                                aliquid dolores quia architecto dolorum eveniet quisquam veniam!</p>
                            <button id="seeMore-statement">See More</button>
                        </div>
                    </div>

                    <div class="statemnet-div">
                        <div class="statement-img">
                            <img src="https://tse2.mm.bing.net/th/id/OIP.GgKkzq9bO6s4dET11AhuFwHaFj?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                                alt="">
                        </div>
                        <div class="statement-details">
                            <h2>Object</h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minus esse consequatur beatae
                                aliquid dolores quia architecto dolorum eveniet quisquam veniam!</p>
                            <button id="seeMore-statement">See More</button>
                        </div>
                    </div>

                    <div class="statemnet-div">
                        <div class="statement-img">
                            <img src="https://tse4.mm.bing.net/th/id/OIP.iGQd3WuBGfSLpnIix2D1WQHaHa?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                                alt="">
                        </div>
                        <div class="statement-details">
                            <h2>Goal</h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minus esse consequatur beatae
                                aliquid dolores quia architecto dolorum eveniet quisquam veniam!</p>
                            <button id="seeMore-statement">See More</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="who-we-are">
                <div class="who-we-are-tag">
                    <div class="who-we-head-tag">
                        <h1>Who We Are</h1>
                    </div>
                    <div class="who-we-are-details">
                        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Accusamus id nobis eligendi,
                            similique accusantium quas inventore magni dolores tempore, corporis, quibusdam doloremque
                            veniam sit placeat. Minima unde facere nemo optio, obcaecati cupiditate aperiam molestiae
                            esse illo. Cumque quas rem obcaecati, hic animi voluptatem, omnis harum esse est et
                            doloribus optio quod ab rerum aliquid modi quibusdam minus nostrum! Ex optio aliquam, harum
                            sunt doloribus beatae consectetur, quasi, voluptates quos excepturi unde. Accusantium ea
                            nulla exercitationem perspiciatis fuga sint dolorem possimus, quisquam neque quibusdam
                            sapiente magnam veniam alias quaerat est quae incidunt perferendis nostrum id sit similique
                            dolorum at modi? Quaerat!</p>
                        <button id="seeMore-whoArewe">See More</button>
                    </div>

                </div>
            </div>

            <div class="team-member-banner">
                <img src="https://th.bing.com/th/id/R.ce7078dff1694b0a2fbd2e3490dd23d7?rik=2aHcTAS0yLADIA&riu=http%3a%2f%2fmoneyworksgroup.com%2fwp-content%2fuploads%2f2023%2f10%2fFeatured-image6.jpg&ehk=j8dJMDlczgi1fhax8gguQNDDbFU%2bqLSlq3SzKXSTkfY%3d&risl=&pid=ImgRaw&r=0"
                    alt="">
            </div>

            <div class="our-team">
                <div class="our-team-head">
                    <h1>Our Team Members</h1>
                </div>
                <div class="our-team-members">
                    <div class="our-team-member-div">
                        <div class="member-photo">
                            <div class="position">
                                <h2>Director</h2>
                            </div>
                            <img src="https://tse2.mm.bing.net/th/id/OIP.kBEzzHfw4ReyAte27PkAVAHaLG?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                                alt="">
                        </div>
                        <div class="member-details">
                            <div class="member-name">
                                <h2>Jhone keels</h2>
                            </div>
                            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Veniam quos expedita fugit.
                                Iure facilis soluta qui, distinctio earum ipsa, nemo doloribus culpa nihil, aliquam
                                officiis similique fuga assumenda eveniet quo animi sit minus fugit at porro a
                                voluptatum reiciendis? Assumenda, quia corporis perferendis iure ullam unde corrupti.
                                Magnam, esse minus.</p>
                            <button id="seeMore-teamMember">See More</button>
                        </div>
                    </div>

                    <div class="our-team-member-div">
                        <div class="member-photo">
                            <div class="position">
                                <h2>Manager</h2>
                            </div>
                            <img src="https://tse3.mm.bing.net/th/id/OIP.9MmRgCvXqb4D2YIVFVZkpAHaIT?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                                alt="">
                        </div>
                        <div class="member-details">
                            <div class="member-name">
                                <h2>Jhone keels</h2>
                            </div>
                            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Veniam quos expedita fugit.
                                Iure facilis soluta qui, distinctio earum ipsa, nemo doloribus culpa nihil, aliquam
                                officiis similique fuga assumenda eveniet quo animi sit minus fugit at porro a
                                voluptatum reiciendis? Assumenda, quia corporis perferendis iure ullam unde corrupti.
                                Magnam, esse minus.</p>
                            <button id="seeMore-teamMember">See More</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Slider -->
            <div class="swiper team-slider">
                <div class="swiper-wrapper">
                    <?php
                    // Fetch staff members from database
                    $staff_query = "SELECT name, position, profile_image FROM staff ORDER BY created_at DESC LIMIT 6";
                    $staff_result = mysqli_query($conn, $staff_query);

                    if ($staff_result && mysqli_num_rows($staff_result) > 0) {
                        while ($staff = mysqli_fetch_assoc($staff_result)) {
                            // Fix the image path - remove ../ since upload folder is at root
                            $profile_image = !empty($staff['profile_image']) ?
                                str_replace('../upload/', 'upload/', $staff['profile_image']) :
                                'https://via.placeholder.com/300x300?text=No+Image';

                            $name = htmlspecialchars($staff['name']);
                            $position = htmlspecialchars($staff['position']);
                            ?>
                            <div class="swiper-slide team-member">
                                <img src="<?php echo $profile_image; ?>" alt="<?php echo $name; ?>"
                                    onerror="this.src='https://via.placeholder.com/300x300?text=Image+Not+Found'">
                                <h3><?php echo $name; ?></h3>
                                <p><?php echo $position; ?></p>
                            </div>
                            <?php
                        }
                    } else {
                        // Fallback to static data if no staff members found
                        ?>
                        <div class="swiper-slide team-member">
                            <img
                                src="https://tse3.mm.bing.net/th/id/OIP._mSCZ_oy_8nyUsfRvUTdHAHaLH?r=0&cb=thfvnext&rs=1&pid=ImgDetMain&o=7&rm=3">
                            <h3>Rila</h3>
                            <p>CEO</p>
                        </div>
                        <div class="swiper-slide team-member">
                            <img
                                src="https://tse2.mm.bing.net/th/id/OIP.kH8mF5oqj6caV_mtwhMz1QHaE8?r=0&cb=thfvnext&rs=1&pid=ImgDetMain&o=7&rm=3">
                            <h3>Asma</h3>
                            <p>Manager</p>
                        </div>
                        <div class="swiper-slide team-member">
                            <img
                                src="https://tse4.mm.bing.net/th/id/OIP.Ez7AYlOBWvgs8mHYKEtJhQHaFk?r=0&cb=thfvnext&rs=1&pid=ImgDetMain&o=7&rm=3">
                            <h3>Sara</h3>
                            <p>Sales</p>
                        </div>
                        <?php
                    }
                    ?>
                </div>

                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>

            <!-- Career Section -->
            <section class="career-section" id="career-section">
                <div class="career-container">
                    <h2>Careers at D Mega Store</h2>
                    <p>Join our team and be part of a fast-growing e-commerce business. We value creativity, dedication,
                        and teamwork.</p>

                    <div class="career-cards">
                        <div class="career-card">
                            <img src="./IMG/sales excute hir img.png" alt="Sales Executive">
                            <h3>Sales Executive</h3>
                            <p>Drive sales and connect with customers to grow our business.</p>
                            <button class="apply-btn">Apply Now</button>
                        </div>

                        <div class="career-card">
                            <img src="./IMG/web developer hire img.png"
                                alt="Web Developer">
                            <h3>Web Developer</h3>
                            <p>Build and maintain our online platform with the latest technologies.</p>
                            <button class="apply-btn">Apply Now</button>
                        </div>

                        <div class="career-card">
                            <img src="./IMG/customer support hire img.png" alt="Customer Support">
                            <h3>Customer Support</h3>
                            <p>Help customers with their orders and inquiries promptly.</p>
                            <button class="apply-btn">Apply Now</button>
                        </div>
                    </div>
                </div>
            </section>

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
        teamMSlider();
        aosInit();
        scrollWindow();
        lightsliderOption();
        vedioScrollAutoOf();
        searchFilterWindow();
    </script>
</body>

</html>