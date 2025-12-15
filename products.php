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
        // Add this at the top of products.php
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

        // Get products page image
        $productsImage = getPageImage($conn, 'productdetailspageimage', 'product_default', 'IMG/Green and Black Vivid Bold Blocks Electronics and Appliances Banner.png');
        ?>
        <div class="product-list-page-banner">
            <img src="<?= $productsImage ?>" alt="Products Page Banner"
                onerror="this.src='IMG/Green and Black Vivid Bold Blocks Electronics and Appliances Banner.png'">
        </div>
        <div class="main-div">
            <div class="nav-bar-for-products">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li>Products</li>
                </ul>
            </div>
            <div class="product-list-all">
                <div class="product-main-list">
                    <div class="short-arrow-products">
                        <h2>Filter</h2>
                        <div class="sort-icons-products">
                            <i onclick="sortProducts('priceLowHigh')" title="Price Low → High" class="bi bi-filter"></i>
                            <i onclick="sortProducts('priceHighLow')" title="Price High → Low"
                                class="bi bi-filter-circle"></i>
                            <i onclick="sortProducts('az')" title="A-Z order" class="bi bi-sort-alpha-down"></i>
                            <i onclick="sortProducts('za')" title="Z-A order" class="bi bi-sort-alpha-up"></i>
                        </div>
                    </div>
                    <div class="product-list-main-head-block">
                        <h1><span style="color: red;">D</span> MEGA <span style="color: red;">STORE</span> PRODUCTS</h1>
                    </div>
                    <div class="product-separate-list">
                        <?php
                        // Connect to database
                        $server_name = "localhost";
                        $user_name = "root";
                        $password = "";
                        $db_name = "d_mega_store";

                        $conn = new mysqli($server_name, $user_name, $password, $db_name);
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }

                        // Get filters from URL
                        $selectedMain = isset($_GET['category']) ? $_GET['category'] : '';
                        $selectedSub = isset($_GET['sub']) ? $_GET['sub'] : '';
                        $selectedBrand = isset($_GET['brand']) ? $_GET['brand'] : '';

                        // Pagination
                        $limit = 9;
                        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
                        if ($page < 1)
                            $page = 1;
                        $offset = ($page - 1) * $limit;

                        // Build WHERE clause
                        $where = [];
                        if (!empty($selectedMain)) {
                            $main_safe = $conn->real_escape_string($selectedMain);
                            $where[] = "product_type = '$main_safe'";
                        }
                        if (!empty($selectedSub)) {
                            $sub_safe = $conn->real_escape_string($selectedSub);
                            $where[] = "product_name = '$sub_safe'";
                        }
                        if (!empty($selectedBrand)) {
                            $brand_safe = $conn->real_escape_string($selectedBrand);
                            $where[] = "brand_name = '$brand_safe'";
                        }

                        // Get total products for pagination
                        $sql_count = "SELECT COUNT(*) AS total FROM product_details";
                        if (count($where) > 0) {
                            $sql_count .= " WHERE " . implode(" AND ", $where);
                        }
                        $total_result = mysqli_query($conn, $sql_count);
                        $total_row = mysqli_fetch_assoc($total_result);
                        $total_products = $total_row['total'];
                        $total_pages = ceil($total_products / $limit);

                        // Get products
                        $sql = "SELECT * FROM product_details";
                        if (count($where) > 0) {
                            $sql .= " WHERE " . implode(" AND ", $where);
                        }
                        $sql .= " LIMIT $offset, $limit";
                        $result = mysqli_query($conn, $sql);
                        ?>

                        <div class="filtered-content-products">

                            <div class="filter-header" id="filter-button">
                                <div class="left-group">
                                    <i class="bi bi-funnel"></i>
                                    <span>by Category and Brand</span>
                                </div>
                                <i class="bi bi-chevron-down"></i>
                            </div>

                            <div class="filtered-content">
                                <!-- Category dropdown -->
                                <div class="filtered-arrow">
                                    <div class="brand-title">Category</div>

                                    <?php
                                    $categories = [
                                        'Electronics' => ['Washing Machine', 'Freezers', 'Air Conditioner', 'Air Cooler'],
                                        'IT' => ['Laptops', 'Phones', 'Tablet', 'Printers', 'Mouse', 'Keyboard', 'Hard disks'],
                                        'Appliances' => ['Iron', 'Fans', 'Alarm Clocks', 'Wall Clocks', 'Lighting Items', 'Gas Cooker', 'Rice Cooker', 'Mixer/Blender', 'Flasks', 'Electric Ovens', 'Gas Ovens', 'Water Heater'],
                                        'Tvaudio' => ['Antenna', 'Smart Home Device', 'Speakers', 'Audio System', 'Wifi Broadband', 'TV'],
                                        'Furniture' => ['Sofa Sets', 'Dining Tables', 'Study Table', 'Center Table', 'Ironing Table', 'TV Stands', 'Beds', 'Bedsheets', 'Pillows', 'Single Door Cupboard', 'Mattress', 'Cushions', 'Office Table', 'Office Chairs']
                                    ];

                                    foreach ($categories as $main => $subs) {
                                        $checked_main = ($selectedMain == $main) ? 'checked' : '';
                                        echo '<div class="categrory-list">
                                                <div class="main-category">
                                                    <input type="checkbox" value="' . $main . '" ' . $checked_main . '>
                                                    <h3>' . $main . '</h3>
                                                </div>
                                                <div class="sub-names">';
                                        foreach ($subs as $sub) {
                                            $checked_sub = ($selectedSub == $sub) ? 'checked' : '';
                                            echo '<label><input type="checkbox" value="' . $sub . '" ' . $checked_sub . '> ' . $sub . '</label>';
                                        }
                                        echo '</div></div>';
                                    }
                                    ?>
                                </div>

                                <!-- Brand dropdown -->
                                <div class="filtered-arrow">
                                    <div class="brand-title">Brand</div>
                                    <div class="list-items-brand">
                                        <?php
                                        $brands = ['Singer', 'Sony', 'Dell', 'HP', 'Samsung', 'Arpico', 'Damro', 'Sisil', 'Richsonic', 'LG', 'Acer'];
                                        foreach ($brands as $brand) {
                                            $checked_brand = ($selectedBrand == $brand) ? 'checked' : '';
                                            echo '<label><input type="checkbox" value="' . $brand . '" ' . $checked_brand . '> ' . $brand . '</label>';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <div class="main-head">
                                <h1><span style="color: red;">D</span> MEGA <span style="color: red;">STORE</span>
                                    PRODUCTS</h1>
                            </div>

                            <div class="main-product-list-all">
                                <div class="product-list-divs">
                                    <?php
                                    if ($result && mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo '<div class="data-asos" data-aos-duration="1000">
                                                    <div class="product-one-details" data-category="' . $row['product_type'] . '" data-brand="' . $row['brand_name'] . '" data-name="' . $row['product_name'] . '">
                                                        <div class="product-one-img">
                                                            <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                                                <img src="./PHP/upload/' . $row['product_img1'] . '" alt="">
                                                            </a>
                                                        </div>
                                                        <div class="product-code">
                                                            <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                                                <p class="product-code-list">' . $row['product_code'] . '</p>
                                                            </a>
                                                        </div>
                                                        <div class="star-rate-div">
                                                            <h4>&#9733;</h4><h4>&#9733;</h4><h4>&#9733;</h4><h4>&#9733;</h4><h4>&#9733;</h4>
                                                        </div>
                                                        <div class="product-name-main">
                                                            <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                                                <h3 class="product-name-lsit">' . $row['product_name'] . '</h3>
                                                            </a>
                                                        </div>
                                                        <div class="price-add-card">
                                                            <div class="price-div-list">
                                                                <h3 class="product-price-list">Rs : <span>' . $row['selling_price'] . '</span>.00</h3>
                                                            </div>
                                                            <div class="add-card-icon">
                                                                <i class="bi bi-cart-plus"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>';
                                        }
                                    } else {
                                        echo "<p>No products found.</p>";
                                    }
                                    ?>
                                </div>

                                <!-- Pagination -->
                                <div class="pagination"
                                    style="margin-top:20px; display: flex; justify-content: center; align-items: center;">
                                    <?php if ($page > 1): ?>
                                        <a href="?category=<?= $selectedMain ?>&sub=<?= $selectedSub ?>&brand=<?= $selectedBrand ?>&page=<?= $page - 1 ?>"
                                            class="pagination-link" data-page="<?= $page - 1 ?>">&laquo; Prev</a>
                                    <?php endif; ?>

                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <a href="?category=<?= $selectedMain ?>&sub=<?= $selectedSub ?>&brand=<?= $selectedBrand ?>&page=<?= $i ?>"
                                            class="pagination-link <?= ($i == $page) ? 'active' : '' ?>"
                                            data-page="<?= $i ?>">
                                            <?= $i ?>
                                        </a>
                                    <?php endfor; ?>

                                    <?php if ($page < $total_pages): ?>
                                        <a href="?category=<?= $selectedMain ?>&sub=<?= $selectedSub ?>&brand=<?= $selectedBrand ?>&page=<?= $page + 1 ?>"
                                            class="pagination-link" data-page="<?= $page + 1 ?>">Next &raquo;</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Main product List End -->


    <div class="new-arrivel">
        <h1 class="new-arrival-heading">Products</h1>
        <div class="new-arrivel-content">
            <?php
            include('./PHP/db.php');

            $conn = new mysqli($server_name, $user_name, $password, $db_name);

            $limit = 8;

            $sql = "SELECT * FROM product_details ORDER BY RAND() LIMIT $limit";
            $result = mysqli_query($conn, $sql);
            ?>
            <ul id="product-list" class="cs-hidden">
                <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '
                                <li class="item-c" data-aos-duration="1000">
                                    <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                        <div class="new-arrivals-deatils">
                                            <div class="arrivals-img">
                                                <img src="./PHP/upload/' . $row['product_img1'] . '"
                                                    alt="">
                                            </div>
                                            <div class="arrivale-product-name">
                                                <h3>' . $row['product_name'] . '</h3>
                                            </div>
                                            <div class="arrivales-price">
                                                <h4>Rs: <span>' . $row['selling_price'] . '</span>.00</h4>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            ';
                    }
                }
                ?>
            </ul>
        </div>
    </div>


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
    <script>
        // Function to filter products by brand
        function filterByBrand(brandName) {
            // Redirect to products page with brand filter
            window.location.href = 'products.php?brand=' + encodeURIComponent(brandName);
        }

        // Function to auto-check brand filter when page loads with brand parameter
        function applyBrandFilterFromURL() {
            const urlParams = new URLSearchParams(window.location.search);
            const brand = urlParams.get('brand');

            if (brand) {
                // Find and check the brand checkbox
                const brandCheckboxes = document.querySelectorAll('.list-items-brand input[type="checkbox"]');
                brandCheckboxes.forEach(checkbox => {
                    if (checkbox.value === brand) {
                        checkbox.checked = true;
                    }
                });

                // Scroll to products section
                const productsSection = document.querySelector('.product-list-all');
                if (productsSection) {
                    productsSection.scrollIntoView({ behavior: 'smooth' });
                }
            }
        }

        // Call this function when page loads
        document.addEventListener('DOMContentLoaded', function () {
            applyBrandFilterFromURL();
        });

        aosInit();
        updateCartCount();
        filter_appear();
        productDetailspage();
        scrollWindow();
        lightsliderOption();
        pagination();
        products_filter();
        searchFilterWindow();
        sortProducts(type);
    </script>
</body>

</html>