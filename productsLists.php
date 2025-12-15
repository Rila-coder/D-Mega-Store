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
    <style>
        .no-products-found {
            text-align: center;
            padding: 50px 20px;
            background: #f9f9f9;
            border-radius: 10px;
            margin: 20px 0;
        }
        
        .no-products-found i {
            font-size: 60px;
            color: #ff6b6b;
            margin-bottom: 20px;
        }
        
        .no-products-found h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 24px;
        }
        
        .no-products-found p {
            color: #666;
            margin-bottom: 20px;
            font-size: 16px;
        }
        
        .browse-products-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }
        
        .browse-products-btn:hover {
            background: #0056b3;
            color: white;
            text-decoration: none;
        }
        
        .products-count {
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 5px;
            margin: 15px 0;
            text-align: center;
            font-size: 14px;
            color: #666;
            border-left: 4px solid #007bff;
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
        $server_name = "localhost";
        $user_name = "root";
        $password = "";
        $db_name = "d_mega_store";

        $conn = new mysqli($server_name, $user_name, $password, $db_name);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT * FROM product_details WHERE 1";
        $heading = "All Products";
        $search_description = "";

        if (!empty($_GET['product_type'])) {
            $type = $conn->real_escape_string($_GET['product_type']);
            $sql .= " AND product_type='$type'";
            $heading = ucfirst($type);
            $search_description = "in " . ucfirst($type) . " category";
        }

        if (!empty($_GET['product_name'])) {
            $name = $conn->real_escape_string($_GET['product_name']);
            $sql .= " AND product_name LIKE '%$name%'";
            $heading = $name;
            $search_description = "matching '" . $name . "'";
        }

        // Get total count for the current filter
        $count_result = $conn->query($sql);
        $total_products = $count_result->num_rows;

        $result = $conn->query($sql);
        ?>
        <?php
        $server_name = "localhost";
        $user_name = "root";
        $password = "";
        $db_name = "d_mega_store";
        $conn = new mysqli($server_name, $user_name, $password, $db_name);

        // Fetch navbar products page image from database
        $sql = "SELECT file_name FROM media_management WHERE media_type = 'productdetailspageimage' AND media_name = 'product_page3'";
        $result = mysqli_query($conn, $sql);

        $imagePath = './IMG/Orange Modern Flash Sale Twitter Header.png'; // Default fallback
        
        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $imagePath = 'upload/' . $row['file_name'];

            // DEBUG
            echo "<!-- Navbar Products Page Image: $imagePath -->";
        }
        ?>

        <div class="product-list-page-banner">
            <img src="<?= $imagePath ?>" alt="Navbar Products Page Banner"
                onerror="this.src='./IMG/Orange Modern Flash Sale Twitter Header.png'">
        </div>
        <div class="main-div">
            <div class="nav-bar-for-products">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><?php echo $heading; ?></li>
                </ul>
            </div>
            <div class="product-list-all">
                <div class="product-main-list">
                    <div class="short-arrow">
                        <div class="sort-icons-products">
                            <i onclick="sortProducts('priceLowHigh')" title="Price Low → High" class="bi bi-filter"></i>
                            <i onclick="sortProducts('priceHighLow')" title="Price High → Low"
                                class="bi bi-filter-circle"></i>
                            <i onclick="sortProducts('az')" title="A-Z order" class="bi bi-sort-alpha-down"></i>
                            <i onclick="sortProducts('za')" title="Z-A order" class="bi bi-sort-alpha-up"></i>
                        </div>
                    </div>
                    <div class="product-list-main-head">
                        <h1 id="main-title"><?php echo $heading; ?> Products</h1>
                        <?php if ($total_products > 0): ?>
                            <div class="products-count">
                                Found <?php echo $total_products; ?> product<?php echo $total_products > 1 ? 's' : ''; ?> <?php echo $search_description; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="product-separate-list">
                        <div class="list-auto-scroll"></div>
                        <div class="product-list-separte-div">
                            <!-- Site Bar Products -->
                            <?php if ($total_products > 0): ?>
                            <div class="site-bar-auto">
                                <?php
                                $server_name = "localhost";
                                $user_name = "root";
                                $password = "";
                                $db_name = "d_mega_store";

                                $conn = new mysqli($server_name, $user_name, $password, $db_name);
                                if ($conn->connect_error) {
                                    die("Connection failed: " . $conn->connect_error);
                                }

                                $limit = 10;
                                $sql = "SELECT * FROM product_details WHERE 1";

                                if (!empty($_GET['product_type'])) {
                                    $type = $conn->real_escape_string($_GET['product_type']);
                                    $sql .= " AND product_type='$type'";
                                }

                                if (!empty($_GET['product_name'])) {
                                    $name = $conn->real_escape_string($_GET['product_name']);
                                    $sql .= " AND product_name LIKE '%$name%'";
                                }

                                $sql .= " ORDER BY RAND() LIMIT $limit";

                                $result = $conn->query($sql);
                                ?>
                                <div class="site-bar-products-list"  data-aos-duration="1000">
                                    <div class="site-bar-products-list-inner">
                                        <?php
                                        if ($result && mysqli_num_rows($result) > 0) {
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                echo '
                                                    <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                                        <div class="site-bar-product">
                                                            <img src="./PHP/upload/' . $row['product_img1'] . '" alt="">
                                                            <h3>' . $row['sub_product_name'] . '</h3>
                                                        </div>
                                                    </a>
                                                    ';
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Main Product List All -->
                            <div class="main-product-list-all">
                                <?php
                                $server_name = "localhost";
                                $user_name = "root";
                                $password = "";
                                $db_name = "d_mega_store";

                                $conn = new mysqli($server_name, $user_name, $password, $db_name);
                                if ($conn->connect_error) {
                                    die("Connection failed: " . $conn->connect_error);
                                }

                                $limit = 9;
                                $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
                                $offset = ($page - 1) * $limit;

                                $sql = "SELECT * FROM product_details WHERE 1";
                                $count_sql = "SELECT COUNT(*) as total FROM product_details WHERE 1";

                                if (!empty($_GET['product_type'])) {
                                    $type = $conn->real_escape_string($_GET['product_type']);
                                    $sql .= " AND product_type='$type'";
                                    $count_sql .= " AND product_type='$type'";
                                }

                                if (!empty($_GET['product_name'])) {
                                    $name = $conn->real_escape_string($_GET['product_name']);
                                    $sql .= " AND product_name LIKE '%$name%'";
                                    $count_sql .= " AND product_name LIKE '%$name%'";
                                }

                                $sql .= " LIMIT $limit OFFSET $offset";

                                $result = $conn->query($sql);

                                $total_rows = $conn->query($count_sql)->fetch_assoc()['total'];
                                $total_pages = ceil($total_rows / $limit);
                                ?>
                                
                                <?php if ($total_rows > 0): ?>
                                    <div class="product-list-divs">
                                        <!-- Product Lists -->
                                        <?php
                                        if ($result && mysqli_num_rows($result) > 0) {
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                echo '
                                                        <div class="data-asos"  data-aos-duration="1000">
                                                            <div class="product-one-details">
                                                                <div class="product-one-img">
                                                                    <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                                                        <img src="./PHP/upload/' . $row['product_img1'] . '"
                                                                            alt="">
                                                                    </a>
                                                                </div>
                                                                <div class="product-code">
                                                                    <p class="product-code-list">' . $row['product_code'] . '</p>
                                                                </div>
                                                                <div class="star-rate-div">
                                                                    <h4>&#9733;</h4>
                                                                    <h4>&#9733;</h4>
                                                                    <h4>&#9733;</h4>
                                                                    <h4>&#9733;</h4>
                                                                    <h4>&#9733;</h4>
                                                                </div>
                                                                <div class="product-name-main">
                                                                    <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                                                        <h3 class="product-name-lsit">' . $row['sub_product_name'] . '</h3>
                                                                    </a>
                                                                </div>
                                                                <div class="price-add-card">
                                                                    <div class="price-div-list">
                                                                        <h3 class="product-price-list">Rs : <span>' . $row['selling_price'] . '</span>.00</h3>
                                                                    </div>
                                                                    <div class="add-card-icon">
                                                                        <i class="bi bi-cart-plus"></i></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    ';
                                            }
                                        }
                                        ?>
                                    </div>
                                    <!-- Pagination Links -->
                                    <?php if ($total_pages > 1): ?>
                                    <div class="pagination"
                                        style="margin-top:20px; display: flex; justify-content: center; align-items: center;">
                                        <?php if ($page > 1): ?>
                                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">&laquo; Prev</a>
                                        <?php endif; ?>

                                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"
                                                style="<?php echo ($i == $page) ? 'font-weight:bold;color:red;' : ''; ?>">
                                                <?php echo $i; ?>
                                            </a>
                                        <?php endfor; ?>

                                        <?php if ($page < $total_pages): ?>
                                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">Next &raquo;</a>
                                        <?php endif; ?>
                                    </div>
                                    <?php endif; ?>
                                
                                <?php else: ?>
                                    <!-- No Products Found Message -->
                                    <div class="no-products-found">
                                        <i class="fas fa-search"></i>
                                        <h2>No Products Found</h2>
                                        <p>Sorry, we couldn't find any products <?php echo $search_description; ?>.</p>
                                        <p>Please try browsing other categories or check back later for new arrivals.</p>
                                        <a href="products.php" class="browse-products-btn">
                                            <i class="fas fa-shopping-bag"></i> Browse All Products
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Main product List End -->

    <?php if ($total_products > 0): ?>
    <div class="new-arrivel">
        <h1 class="new-arrival-heading">Related Products</h1>
        <div class="new-arrivel-content">
            <?php
            $server_name = "localhost";
            $user_name = "root";
            $password = "";
            $db_name = "d_mega_store";
            $conn = new mysqli($server_name, $user_name, $password, $db_name);

            $limit = 8;

            $product_type = "";

            if (!empty($_GET['product_type'])) {
                $product_type = $conn->real_escape_string($_GET['product_type']);
            }

            if (!empty($_GET['product_name'])) {
                $product_name = $conn->real_escape_string($_GET['product_name']);

                $row = $conn->query("SELECT product_type FROM product_details WHERE product_name='$product_name' LIMIT 1")->fetch_assoc();
                if ($row) {
                    $product_type = $row['product_type'];
                }
            }

            if (!empty($product_type)) {
                $sql = "SELECT * FROM product_details WHERE product_type='$product_type'";

                if (!empty($product_name)) {
                    $sql .= " AND product_name != '$product_name'";
                }

                $sql .= " ORDER BY RAND() LIMIT $limit";
                $result = mysqli_query($conn, $sql);
            }
            ?>
            <ul id="product-list" class="cs-hidden">
                <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '
                                    <li class="item-c"  data-aos-duration="1000">
                                        <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                            <div class="new-arrivals-deatils">
                                                <div class="arrivals-img">
                                                    <img src="./PHP/upload/' . $row['product_img1'] . '" alt="">
                                                </div>
                                                <div class="arrivale-product-name">
                                                    <h3>' . $row['sub_product_name'] . '</h3>
                                                </div>
                                                <div class="arrivales-price">
                                                    <h4>Rs: <span>' . $row['selling_price'] . '</span>.00</h4>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                ';
                    }
                } else {
                    echo '<li style="text-align:center; padding:20px; color:#666;">No related products found</li>';
                }
                ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>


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
    <script>
        updateCartCount();
        autoVerticalSlider();
        aosInit();
        scrollWindow();
        lightsliderOption();
        searchFilterWindow();
        sortProducts(type);
    </script>
</body>

</html>