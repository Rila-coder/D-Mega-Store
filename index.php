<?php
// session_start();
// if(!isset($_SESSION['user_name'])){
//     header("Location: register.php");
//     exit();
// }
?>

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
    <div class="navbar-head-contents-all">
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

        <div class="nav-2">
            <div class="nav-items">
                <div class="query-list">
                    <i class="fa-solid fa-bars"></i>
                </div>
                <div class="query-list-close">
                    <i class="fa-regular fa-rectangle-xmark"></i>
                </div>
                <div class="sign-up-link">
                    <i class="fa-solid fa-question"></i>
                </div>
                <ul class="ul-tag">
                    <!-- Electronics -->
                    <li><a href="productsLists.php?product_type=electronics"
                            style="text-decoration:none; color:inherit;">Electronics</a> <i
                            class="fas fa-caret-down"></i>
                        <div class="dropdown_menu">
                            <ul>
                                <li><a href="productsLists.php?product_name=Washing Machine"
                                        style="text-decoration:none; color:inherit;">Washing Machine</a></li>
                                <li><a href="productsLists.php?product_name=Freezers"
                                        style="text-decoration:none; color:inherit;">Freezers</a></li>
                                <li><a href="productsLists.php?product_name=Air Conditioner"
                                        style="text-decoration:none; color:inherit;">Air Conditioner</a></li>
                                <li><a href="productsLists.php?product_name=Air Cooler"
                                        style="text-decoration:none; color:inherit;">Air Cooler</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- IT Products -->
                    <li><a href="productsLists.php?product_type=it" style="text-decoration:none; color:inherit;">IT
                            Products</a><i class="fas fa-caret-down"></i>
                        <div class="dropdown_menu">
                            <ul>
                                <li><a href="productsLists.php?product_name=Laptops"
                                        style="text-decoration:none; color:inherit;">Laptops</a></li>
                                <li><a href="productsLists.php?product_name=Phones"
                                        style="text-decoration:none; color:inherit;">Phones</a></li>
                                <li><a href="productsLists.php?product_name=Printers"
                                        style="text-decoration:none; color:inherit;">Printers</a></li>
                                <li><a href="productsLists.php?product_name=Hard disks"
                                        style="text-decoration:none; color:inherit;">Hard disks</a></li>
                                <li><a href="productsLists.php?product_name=Mouse"
                                        style="text-decoration:none; color:inherit;">Mouse</a></li>
                                <li><a href="productsLists.php?product_name=Keyboard"
                                        style="text-decoration:none; color:inherit;">Keyboard</a></li>
                                <li><a href="productsLists.php?product_name=Tablet"
                                        style="text-decoration:none; color:inherit;">Tablet</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Home Appliances -->
                    <li><a href="productsLists.php?product_type=appliances"
                            style="text-decoration:none; color:inherit;">Home Appliances</a> <i
                            class="fas fa-caret-down"></i>
                        <div class="dropdown_menu">
                            <ul>
                                <li>Home Appliances <i class="fas fa-caret-right"></i><i
                                        class="fas fa-caret-down down"></i>
                                    <div class="dropdown_menu-1">
                                        <ul>
                                            <li><a href="productsLists.php?product_name=Iron"
                                                    style="text-decoration:none; color:inherit;">Iron</a></li>
                                            <li><a href="productsLists.php?product_name=Fans"
                                                    style="text-decoration:none; color:inherit;">Fans</a></li>
                                            <li><a href="productsLists.php?product_name=Alarm Clocks"
                                                    style="text-decoration:none; color:inherit;">Alarm Clocks</a></li>
                                            <li><a href="productsLists.php?product_name=Wall Clocks"
                                                    style="text-decoration:none; color:inherit;">Wall Clocks</a></li>
                                            <li><a href="productsLists.php?product_name=Ligthing Items"
                                                    style="text-decoration:none; color:inherit;">Lighting Items</a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li>Kitchen Appliances <i class="fas fa-caret-right"></i><i
                                        class="fas fa-caret-down down"></i>
                                    <div class="dropdown_menu-1">
                                        <ul>
                                            <li><a href="productsLists.php?product_name=Gas Cooker"
                                                    style="text-decoration:none; color:inherit;">Gas Cooker</a></li>
                                            <li><a href="productsLists.php?product_name=Rice Cooker"
                                                    style="text-decoration:none; color:inherit;">Rice Cooker</a></li>
                                            <li><a href="productsLists.php?product_name=Mixer/Blender"
                                                    style="text-decoration:none; color:inherit;">Mixer/Blender</a></li>
                                            <li><a href="productsLists.php?product_name=Flasks"
                                                    style="text-decoration:none; color:inherit;">Flasks</a></li>
                                            <li><a href="productsLists.php?product_name=Electric Ovens"
                                                    style="text-decoration:none; color:inherit;">Electric Ovens</a></li>
                                            <li><a href="productsLists.php?product_name=Gas Ovens"
                                                    style="text-decoration:none; color:inherit;">Gas Ovens</a></li>
                                            <li><a href="productsLists.php?product_name=Water Heater"
                                                    style="text-decoration:none; color:inherit;">Water Heater</a></li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- TV, Audio & Video -->
                    <li><a href="productsLists.php?product_type=tvaudio"
                            style="text-decoration:none; color:inherit;">TV, Audio & Video</a> <i
                            class="fas fa-caret-down"></i>
                        <div class="dropdown_menu">
                            <ul>
                                <li><a href="productsLists.php?product_name=TV"
                                        style="text-decoration:none; color:inherit;">TV</a></li>
                                <li><a href="productsLists.php?product_name=Speakers"
                                        style="text-decoration:none; color:inherit;">Speakers</a></li>
                                <li><a href="productsLists.php?product_name=Audio System"
                                        style="text-decoration:none; color:inherit;">Audio System</a></li>
                                <li><a href="productsLists.php?product_name=Antenna"
                                        style="text-decoration:none; color:inherit;">Antenna</a></li>
                                <li><a href="productsLists.php?product_name=Smart Home Device"
                                        style="text-decoration:none; color:inherit;">Smart Home Device</a></li>
                                <li><a href="productsLists.php?product_name=Wifi Broadband"
                                        style="text-decoration:none; color:inherit;">Wifi Broadband</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Furniture -->
                    <li><a href="productsLists.php?product_type=furniture"
                            style="text-decoration:none; color:inherit;">Furniture</a> <i class="fas fa-caret-down"></i>
                        <div class="dropdown_menu frdr">
                            <ul>
                                <li><a href="productsLists.php?product_name=Sofa Sets"
                                        style="text-decoration:none; color:inherit;">Sofa Sets</a></li>
                                <li>Tables <i class="fas fa-caret-right"></i><i class="fas fa-caret-down down"></i>
                                    <div class="dropdown_menu-1 frta">
                                        <ul>
                                            <li><a href="productsLists.php?product_name=Dining Tables"
                                                    style="text-decoration:none; color:inherit;">Dining Tables</a></li>
                                            <li><a href="productsLists.php?product_name=Study Tables"
                                                    style="text-decoration:none; color:inherit;">Study Tables</a></li>
                                            <li><a href="productsLists.php?product_name=Center Tables"
                                                    style="text-decoration:none; color:inherit;">Center Tables</a></li>
                                            <li><a href="productsLists.php?product_name=Ironing Tables"
                                                    style="text-decoration:none; color:inherit;">Ironing Tables</a></li>
                                            <li><a href="productsLists.php?product_name=Office Table"
                                                    style="text-decoration:none; color:inherit;">Office Table</a></li>
                                            <li><a href="productsLists.php?product_name=Plastic Table"
                                                    style="text-decoration:none; color:inherit;">Plastic Table</a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li><a href="productsLists.php?product_name=TV Stands"
                                        style="text-decoration:none; color:inherit;">TV Stands</a></li>
                                <li>Bedroom Items <i class="fas fa-caret-right"></i><i
                                        class="fas fa-caret-down down"></i>
                                    <div class="dropdown_menu-1 frb">
                                        <ul>
                                            <li><a href="productsLists.php?product_name=Beds"
                                                    style="text-decoration:none; color:inherit;">Beds</a></li>
                                            <li><a href="productsLists.php?product_name=Bedsheets"
                                                    style="text-decoration:none; color:inherit;">Bedsheets</a></li>
                                            <li><a href="productsLists.php?product_name=Pillows"
                                                    style="text-decoration:none; color:inherit;">Pillows</a></li>
                                            <li>Cupboard <i class="fas fa-caret-right"></i><i
                                                    class="fas fa-caret-down down"></i>
                                                <div class="dropdown_menu-1-2 frc">
                                                    <ul>
                                                        <li><a href="productsLists.php?product_name=Single Door Cupboard"
                                                                style="text-decoration:none; color:inherit;">Single
                                                                Door</a></li>
                                                        <li><a href="productsLists.php?product_name=Double Door Cupboard"
                                                                style="text-decoration:none; color:inherit;">Double
                                                                Door</a></li>
                                                        <li><a href="productsLists.php?product_name=Thiribble Door Cupboard"
                                                                style="text-decoration:none; color:inherit;">Triple
                                                                Door</a></li>
                                                    </ul>
                                                </div>
                                            </li>
                                            <li><a href="productsLists.php?product_name=Mattress"
                                                    style="text-decoration:none; color:inherit;">Mattress</a></li>
                                            <li><a href="productsLists.php?product_name=Cusions"
                                                    style="text-decoration:none; color:inherit;">Cushions</a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li>Office Furniture <i class="fas fa-caret-right"></i><i
                                        class="fas fa-caret-down down"></i>
                                    <div class="dropdown_menu-1 frof">
                                        <ul>
                                            <li><a href="productsLists.php?product_name=Office Table"
                                                    style="text-decoration:none; color:inherit;">Office Table</a></li>
                                            <li><a href="productsLists.php?product_name=Office Chairs"
                                                    style="text-decoration:none; color:inherit;">Office Chairs</a></li>
                                            <li><a href="productsLists.php?product_name=Office Cupboard"
                                                    style="text-decoration:none; color:inherit;">Office Cupboard</a>
                                            </li>
                                            <li><a href="productsLists.php?product_name=Office Materials"
                                                    style="text-decoration:none; color:inherit;">Office Materials</a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li><a href="productsLists.php?product_name=Plastic Chairs Sets"
                                        style="text-decoration:none; color:inherit;">Plastic Chairs Sets</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Services -->
                    <li><a href="productsLists.php?product_type=services"
                            style="text-decoration:none; color:inherit;">Services</a> <i class="fas fa-caret-down"></i>
                        <div class="dropdown_menu">
                            <ul>
                                <li><a href="service.php"
                                        style="text-decoration:none; color:inherit;">Warranty Clients</a></li>
                                <li><a href="service.php"
                                        style="text-decoration:none; color:inherit;">Repair Service</a></li>
                                <li><a href="service.php"
                                        style="text-decoration:none; color:inherit;">Free Service Warranty</a></li>
                                <li><a href="service.php"
                                        style="text-decoration:none; color:inherit;">Checks</a></li>
                                <li><a href="service.php"
                                        style="text-decoration:none; color:inherit;">Technical Support</a></li>
                                <li><a href="service.php"
                                        style="text-decoration:none; color:inherit;">Finance Problems</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Card Payments -->
                    <li><a href="cardPayments.php" style="text-decoration:none; color:inherit;">Card Payments</a></li>
                </ul>
            </div>
        </div>
    </div>
    <?php
    // Add this at the top of your home page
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
    ?>
    <div class="slide-imager">
        <div class="slide-container">
            <div class="slides" class="fade-down" class-duration="1000" class-delay="200">
                <?php
                for ($i = 1; $i <= 5; $i++) {
                    $imagePath = getPageImage($conn, 'mainpageimage', 'slider_' . $i, 'IMG/slide ' . $i . '.png');
                    echo '<img src="' . $imagePath . '" alt="Slider Image ' . $i . '" class="' . ($i === 1 ? 'active' : '') . '" onerror="this.src=\'IMG/Blue White Simple Page Border Instagram Story.png\'">';
                }
                ?>
            </div>
            <div class="buttons">
                <span class="next">&#10095;</span>
                <span class="prev">&#10094;</span>
            </div>
            <div class="dotsContainer">
                <div class="dot active" attr="0"></div>
                <div class="dot" attr="1"></div>
                <div class="dot" attr="2"></div>
                <div class="dot" attr="3"></div>
                <div class="dot" attr="4"></div>
            </div>
        </div>
    </div>

    <!-- Search Product List Page -->
    <div class="search-filter-list-demo-div">
        <div class="serach-product-list">
            <div class="serach-item-head">
                <h2>Search Product List</h2>
            </div>
            <div class="search-products-list-div" id="search-results"></div>
        </div>
    </div>

    <div class="deals-content-container">
        <div class="nav-bar-for-products">
            <ul>
                <li><a href="products.php">Products</a></li>
                <li><a href="register.php">Sign In</a></li>
                <li>Home</li>
            </ul>
        </div>
        <h1 class="deals-heading">Today Deals</h1>
        <div class="deals-contrainer" class="zoom-in-up" class-duration="1000" class-delay="200">
            <?php
            $server_name = "localhost";
            $user_name = "root";
            $password = "";
            $db_name = "d_mega_store";
            $conn = new mysqli($server_name, $user_name, $password, $db_name);

            $limit = 5;

            $sql = "SELECT * FROM product_details WHERE sale='Yes' ORDER BY RAND() LIMIT $limit";
            $result = mysqli_query($conn, $sql);
            ?>
            <ul id="autoWidth" class="cs-hidden">
                <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '
                                <li class="item-a" class="fade-left" class-duration="1000" class-delay="200">
                                    <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                        <div class="deals-box">
                                            <div class="sale-div">
                                                <div class="sale-head">
                                                    <h2>SALE</h2>
                                                </div>
                                            </div>
                                            <div class="sale-percentgae">
                                                <h3 class="percent-sale"><span>' . $row['discount_percentage'] . '</span>%</h3>
                                            </div>
                                            <div class="deals-details-div">
                                                <h2>' . $row['product_name'] . '</h2>
                                                <p>Rs: <span>' . $row['selling_price'] . '</span>.00</p>
                                                <h3>Rs: <span>' . $row['discounnt_after_price'] . '</span>.00</h3>
                                            </div>
                                            <img src="./PHP/upload/' . $row['product_img1'] . '"
                                                alt="" class="model">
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


    <div class="new-arrivel">
        <h1 class="new-arrival-heading">New Arrivals</h1>
        <div class="new-arrivel-content">
            <?php
            $server_name = "localhost";
            $user_name = "root";
            $password = "";
            $db_name = "d_mega_store";
            $conn = new mysqli($server_name, $user_name, $password, $db_name);

            $limit = 8;

            $sql = "SELECT * FROM product_details ORDER BY id DESC LIMIT $limit";
            $result = mysqli_query($conn, $sql);
            ?>
            <ul id="newArrivals" class="cs-hidden">
                <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '
                                <li class="item-b" class="fade-left" class-duration="1000">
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

    <div class="exclusive-offer">
        <h1 class="exculusive-heading">Exclusive Offers</h1>
        <div class="exclusive-content">
            <div class="product-sale-photo" class="zoom-in-up" class-duration="1000">
                <img src="./IMG/sale verticle.png" alt="">
            </div>
            <div class="exculusive-products" id="exclusive-container">
                <?php
                $server_name = "localhost";
                $user_name = "root";
                $password = "";
                $db_name = "d_mega_store";
                $conn = new mysqli($server_name, $user_name, $password, $db_name);

                $limit = 12;

                $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
                if ($page < 1) {
                    $page = 0;
                }

                $offset = ($page - 1) * $limit;

                $total_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM product_details");
                $total_row = mysqli_fetch_assoc($total_result);
                $total_products = $total_row['total'];

                $total_pages = ceil($total_products / $limit);

                $sql = "SELECT * FROM product_details WHERE offer = 'Yes' ORDER BY RAND() LIMIT $limit";
                $result = mysqli_query($conn, $sql);
                ?>
                <div class="exculusive-products-items">
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '
                                    <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                        <div class="exculusive-items" class="zoom-in" class-duration="1000">
                                            <div class="sale-percentgae-exc">
                                                <h3 class="percent-sale-exc"><span>' . $row['discount_percentage'] . '</span>%</h3>
                                            </div>
                                            <div class="exculusive-img">
                                                <img src="./PHP/upload/' . $row['product_img1'] . '"
                                                    alt="">
                                            </div>
                                            <div class="exculusive-name">
                                                <h3>' . $row['product_name'] . '</h3>
                                            </div>
                                            <div class="exculasive-price">
                                                <h4>Rs : <span>' . $row['discounnt_after_price'] . '</span>.00</h4>
                                            </div>
                                        </div>
                                    </a>
                                ';
                        }
                    }
                    ?>
                </div>
                <div class="pagination"
                    style="margin-top:20px; display: flex; justify-content: center; align-items: center;">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>">&laquo; Prev</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>"
                            style="<?php echo ($i == $page) ? 'font-weight:bold;color:red;' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="video-container-custom">
        <video id="myEcomVideo" loop playsinline>
            <source src="./IMG/Vedio/E_commerce_About_Us_Video_Script.mp4">
            Your browser does not support the video tag.
        </video>
        <div class="sound-toggle">
            <button id="soundToggle" style="display: none;">
                <i class="fa-solid fa-volume-up"></i>
            </button>
        </div>
    </div>

    <div class="advertice-photo" class="fade-right" class-duration="1000" class-delay="300">
        <img src="./IMG/home applies 1.png" alt="">
        <img src="./IMG/home applies 2.png" alt="">
        <img src="./IMG/home applies 3.png" alt="">
        <img src="./IMG/home applies 3.png" alt="">
    </div>

    <div class="products-items">
        <h1>Freezers</h1>
        <?php
        $server_name = "localhost";
        $user_name = "root";
        $password = "";
        $db_name = "d_mega_store";
        $conn = new mysqli($server_name, $user_name, $password, $db_name);

        $limit = 6;

        $sql = "SELECT * FROM product_details WHERE product_name = 'freezers' ORDER BY RAND() LIMIT $limit";
        $result = mysqli_query($conn, $sql);
        ?>
        <div class="products-items-container">
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '
                            <div class="products-items-details" class="zoom-in-up" class-duration="1000">
                                <div class="product-itmes-img">
                                    <img src="./PHP/upload/' . $row['product_img1'] . '" alt="">
                                </div>
                                <div class="product-items-extra-details">
                                    <div class="products-itmes-name">
                                        <h3>' . $row['sub_product_name'] . '</h3>
                                    </div>
                                    <div class="products-itmes-price">
                                        <h4>RS : <span>' . $row['selling_price'] . '</span>.00</h4>
                                    </div>
                                    <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                        <div class="sale-diver">
                                            <h2>See More</h2>
                                        </div>
                                    </a>
                                </div>
                            </div>
                       ';
                }
            }
            ?>
        </div>
    </div>

    <?php
    // Add this at the top of your page (if not already there)
    $server_name = "localhost";
    $user_name = "root";
    $password = "";
    $db_name = "d_mega_store";
    $conn = new mysqli($server_name, $user_name, $password, $db_name);

    // Function to get random brands from database
    function getRandomBrands($conn, $limit = 8)
    {
        $brands = [];
        $sql = "SELECT name, logo_path FROM brands ORDER BY RAND() LIMIT $limit";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $brands[] = [
                    'name' => $row['name'],
                    'logo_path' => $row['logo_path']
                ];
            }
        }
        return $brands;
    }

    // Get 8 random brands
    $brands = getRandomBrands($conn, 8);
    ?>

    <div class="new-arrivel">
        <h1 class="new-arrival-heading">Brands</h1>
        <div class="new-arrivel-content">
            <ul id="brands" class="cs-hidden">
                <?php if (!empty($brands)): ?>
                    <?php foreach ($brands as $brand):
                        // Fix the path if it starts with ../
                        $logoPath = $brand['logo_path'];
                        if (strpos($logoPath, '../') === 0) {
                            $logoPath = substr($logoPath, 3); // Remove ../
                        }
                        ?>
                        <li class="item-d" class="fade-left" class-duration="1000">
                            <div class="new-arrivals-deatils">
                                <div class="arrivals-img">
                                    <a href="javascript:void(0);"
                                        onclick="filterByBrand('<?= htmlspecialchars($brand['name']) ?>')"
                                        style="text-decoration: none; display: block;">
                                        <img src="<?= $logoPath ?>" alt="<?= htmlspecialchars($brand['name']) ?>"
                                            onerror="this.src='https://th.bing.com/th/id/R.c2d7b0bfd66fd5e65beaa3384b16de56?rik=hTN8pphVChjhEw&riu=http%3a%2f%2flofrev.net%2fwp-content%2fphotos%2f2016%2f06%2fdell-logo-2.jpg&ehk=K5lSgM6k2895Lx1EDKLytAn8KLve2zLXCLit6dG44N4%3d&risl=&pid=ImgRaw&r=0'">
                                    </a>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback brands if no brands in database -->
                    <li class="item-d" class="fade-left" class-duration="1000">
                        <div class="new-arrivals-deatils">
                            <div class="arrivals-img">
                                <a href="javascript:void(0);" onclick="filterByBrand('Singer')"
                                    style="text-decoration: none; display: block;">
                                    <img src="https://th.bing.com/th/id/R.c2d7b0bfd66fd5e65beaa3384b16de56?rik=hTN8pphVChjhEw&riu=http%3a%2f%2flofrev.net%2fwp-content%2fphotos%2f2016%2f06%2fdell-logo-2.jpg&ehk=K5lSgM6k2895Lx1EDKLytAn8KLve2zLXCLit6dG44N4%3d&risl=&pid=ImgRaw&r=0"
                                        alt="Singer">
                                </a>
                            </div>
                        </div>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="products-items">
        <h1>Phones</h1>
        <?php
        $server_name = "localhost";
        $user_name = "root";
        $password = "";
        $db_name = "d_mega_store";
        $conn = new mysqli($server_name, $user_name, $password, $db_name);

        $limit = 6;

        $sql = "SELECT * FROM product_details WHERE product_name = 'phones' ORDER BY RAND() LIMIT $limit";
        $result = mysqli_query($conn, $sql);
        ?>
        <div class="products-items-container">
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '
                            <div class="products-items-details" class="zoom-in-up" class-duration="1000">
                                <div class="product-itmes-img">
                                    <img src="./PHP/upload/' . $row['product_img1'] . '" alt="">
                                </div>
                                <div class="product-items-extra-details">
                                    <div class="products-itmes-name">
                                        <h3>' . $row['sub_product_name'] . '</h3>
                                    </div>
                                    <div class="products-itmes-price">
                                        <h4>RS : <span>' . $row['selling_price'] . '</span>.00</h4>
                                    </div>
                                    <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                        <div class="sale-diver">
                                            <h2>See More</h2>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        ';
                }
            }
            ?>
        </div>
    </div>

    <div class="advertice-photo" class="fade-left" class-duration="1000" class-delay="300">
        <img src="./IMG/it1.png" alt="">
        <img src="./IMG/refre1.png" alt="">
        <img src="./IMG/smh1.png" alt="">
        <img src="./IMG/tel1.png" alt="">
    </div>

    <div class="new-arrivel">
        <h1 class="new-arrival-heading">Home & Kitchen Appliances</h1>
        <div class="new-arrivel-content">
            <?php
            $server_name = "localhost";
            $user_name = "root";
            $password = "";
            $db_name = "d_mega_store";
            $conn = new mysqli($server_name, $user_name, $password, $db_name);

            $limit = 8;

            $sql = "SELECT * FROM product_details WHERE product_type = 'appliances' ORDER BY RAND() LIMIT $limit";
            $result = mysqli_query($conn, $sql);
            ?>
            <ul id="appliances" class="cs-hidden">
                <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '
                                <li class="item-c" class="fade-right" class-duration="1000">
                                    <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                        <div class="new-arrivals-deatils">
                                            <div class="arrivals-img">
                                                <img src="./PHP/upload/' . $row['product_img1'] . '"
                                                    alt="">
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
                }
                ?>
            </ul>
        </div>
    </div>

    <div class="advertice-photo" class="fade-left" class-duration="1000" class-delay="300">
        <img src="./IMG/fur 1.png" alt="">
        <img src="./IMG/fur 2.png" alt="">
        <img src="./IMG/fur 3.png" alt="">
        <img src="./IMG/fur 4.png" alt="">
    </div>

    <div class="new-arrivel">
        <h1 class="new-arrival-heading">Furnitures</h1>
        <div class="new-arrivel-content">
            <?php
            $server_name = "localhost";
            $user_name = "root";
            $password = "";
            $db_name = "d_mega_store";
            $conn = new mysqli($server_name, $user_name, $password, $db_name);

            $limit = 8;

            $sql = "SELECT * FROM product_details WHERE product_type = 'furniture' ORDER BY RAND() LIMIT $limit";
            $result = mysqli_query($conn, $sql);
            ?>
            <ul id="furniture" class="cs-hidden">
                <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '
                                <li class="item-c" class="fade-left" class-duration="1000" class-delay="200">
                                    <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                        <div class="new-arrivals-deatils">
                                            <div class="arrivals-img">
                                                <img src="./PHP/upload/' . $row['product_img1'] . '"
                                                    alt="">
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
                }
                ?>
            </ul>
        </div>
    </div>

    <div class="advertice-photo" class="fade-right" class-duration="1000" class-delay="500">
        <img src="./IMG/service icon.png" alt="">
        <img src="./IMG/warrenty icon.png" alt="">
        <img src="./IMG/ts icon.png" alt="">
        <img src="./IMG/rp icon.png" alt="">
    </div>

    <?php
    // Add this at the top of your page (if not already there)
    $server_name = "localhost";
    $user_name = "root";
    $password = "";
    $db_name = "d_mega_store";
    $conn = new mysqli($server_name, $user_name, $password, $db_name);

    // Function to get image from database
    function getPageImagePop($conn, $media_type, $media_name, $default_image)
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

    // Get popup ad image
    $popupAdImage = getPageImagePop($conn, 'mainpageads', 'popup_ad', 'IMG/main advertisment.jpg');
    ?>

    <div class="sale-advertisment-banner">
        <div class="sale-adver-banner-img">
            <div class="close-banner-img">
                <i class="fa-regular fa-circle-xmark"></i>
            </div>
            <div class="banner-sale-img">
                <img src="<?= $popupAdImage ?>" alt="Special Offer" onerror="this.src='./IMG/main advertisment.jpg'">
            </div>
        </div>
    </div>

    <div class="additional-details-content">
        <div class="additional-content-div">
            <div class="additonal-item" class="fade-left" class-duration="1000" class-delay="500">
                <div class="add-icon-div">
                    <i class="fa-solid fa-truck"></i>
                </div>
                <div class="add-name">
                    <h1>Island-Wide-Delivery</h1>
                </div>
            </div>

            <div class="additonal-item" class="fade-left" class-duration="1000" class-delay="500">
                <div class="add-icon-div">
                    <i class="fa-solid fa-award"></i>
                </div>
                <div class="add-name">
                    <h1>Trusted Warrenty</h1>
                </div>
            </div>

            <div class="additonal-item" class="fade-left" class-duration="1000" class-delay="500">
                <div class="add-icon-div">
                    <i class="fa-solid fa-phone-volume"></i>
                </div>
                <div class="add-name">
                    <h1>After Sales Service</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="add-to-cart" class="fade-left" class-duration="1000" class-delay="500">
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

    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
    <script src="./JS/script.js"></script>
    <script>
        // Function to filter products by brand
        function filterByBrand(brandName) {
            // Redirect to products page with brand filter
            window.location.href = 'products.php?brand=' + encodeURIComponent(brandName);
        }

        updateCartCount();
        saleBannerAds();
        searchFilterWindow();
        indexPagination();
        function initVideoScrollAutoplay() {
            const video = document.getElementById('myEcomVideo');
            const soundToggle = document.getElementById('soundToggle');
            const soundIcon = soundToggle.querySelector('i');

            if (!video) return;

            // Initially mute the video to comply with autoplay policies
            video.muted = true;

            // Intersection Observer to detect when video is in viewport
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // Video is in viewport - try to play with sound
                        video.play().then(() => {
                            // If autoplay with sound is allowed, unmute
                            video.muted = false;
                            soundIcon.className = 'fa-solid fa-volume-up';
                        }).catch(error => {
                            // If autoplay with sound is blocked, keep muted
                            console.log('Autoplay with sound blocked:', error);
                            video.muted = true;
                            soundIcon.className = 'fa-solid fa-volume-mute';
                        });
                    } else {
                        // Video is out of viewport - pause to save resources
                        video.pause();
                    }
                });
            }, {
                threshold: 0.5 // Trigger when 50% of video is visible
            });

            observer.observe(video);

            // Sound toggle functionality
            soundToggle.addEventListener('click', function () {
                if (video.muted) {
                    video.muted = false;
                    soundIcon.className = 'fa-solid fa-volume-up';
                } else {
                    video.muted = true;
                    soundIcon.className = 'fa-solid fa-volume-mute';
                }
            });

            // Handle video loading
            video.addEventListener('loadeddata', function () {
                console.log('Video loaded and ready');
            });

            video.addEventListener('error', function () {
                console.error('Error loading video');
            });
        }

        // Call this function in your main script
        initVideoScrollAutoplay();

        document.addEventListener('DOMContentLoaded', function () {
            const subscribeForm = document.getElementById('subscribeForm');
            const subscribeMessage = document.getElementById('subscribeMessage');

            if (subscribeForm) {
                subscribeForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const formData = new FormData(this);
                    const submitButton = this.querySelector('button[type="submit"]');
                    const originalText = submitButton.textContent;

                    // Show loading state
                    submitButton.textContent = 'Subscribing...';
                    submitButton.disabled = true;

                    fetch('./PHP/subscribe.php', {
                        method: 'POST',
                        body: formData
                    })
                        .then(response => response.text())
                        .then(data => {
                            // Show message
                            subscribeMessage.textContent = data;
                            subscribeMessage.style.display = 'block';

                            if (data.includes('Thank you') || data.includes('already subscribed')) {
                                subscribeMessage.style.backgroundColor = '#d4edda';
                                subscribeMessage.style.color = '#155724';
                                subscribeMessage.style.border = '1px solid #c3e6cb';
                                this.reset();
                            } else {
                                subscribeMessage.style.backgroundColor = '#f8d7da';
                                subscribeMessage.style.color = '#721c24';
                                subscribeMessage.style.border = '1px solid #f5c6cb';
                            }

                            // Hide message after 5 seconds
                            setTimeout(() => {
                                subscribeMessage.style.display = 'none';
                            }, 5000);
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            subscribeMessage.textContent = 'Sorry, there was an error. Please try again.';
                            subscribeMessage.style.display = 'block';
                            subscribeMessage.style.backgroundColor = '#f8d7da';
                            subscribeMessage.style.color = '#721c24';
                            subscribeMessage.style.border = '1px solid #f5c6cb';
                        })
                        .finally(() => {
                            // Reset button
                            submitButton.textContent = originalText;
                            submitButton.disabled = false;
                        });
                });
            }
        });
    </script>
</body>

</html>