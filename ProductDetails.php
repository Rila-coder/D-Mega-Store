<?php
session_start();
$server_name = "localhost";
$user_name = "root";
$password = "";
$db_name = "d_mega_store";

$conn = new mysqli($server_name, $user_name, $password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle AJAX POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    header("Content-Type: application/json");

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(["status" => "error", "message" => "Please login first!"]);
        exit;
    }

    $user_id = $_SESSION['user_id'];

    // Validate required fields
    $requiredFields = ['product_id', 'quantity', 'name', 'phone', 'nic', 'address'];
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            echo json_encode(["status" => "error", "message" => "Field '$field' is required."]);
            exit;
        }
    }

    // Validate uploaded files
    if (!isset($_FILES['nic_file']) || !isset($_FILES['bill_file'])) {
        echo json_encode(["status" => "error", "message" => "Both NIC and bill files are required."]);
        exit;
    }

    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $nic = trim($_POST['nic']);
    $address = trim($_POST['address']);

    // Upload files
    $uploadDir = "./upload/";
    if (!is_dir($uploadDir))
        mkdir($uploadDir, 0777, true);

    $nic_file = $uploadDir . "nic_" . time() . "_" . basename($_FILES["nic_file"]["name"]);
    $bill_file = $uploadDir . "bill_" . time() . "_" . basename($_FILES["bill_file"]["name"]);

    if (
        !move_uploaded_file($_FILES["nic_file"]["tmp_name"], $nic_file) ||
        !move_uploaded_file($_FILES["bill_file"]["tmp_name"], $bill_file)
    ) {
        echo json_encode(["status" => "error", "message" => "Failed to upload files."]);
        exit;
    }

    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders 
        (product_id, user_id, quantity, name, phone, nic, address, nic_file, bill_file, order_date) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("iiissssss", $product_id, $user_id, $quantity, $name, $phone, $nic, $address, $nic_file, $bill_file);

    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;

        // Get product info
        $product_stmt = $conn->prepare("SELECT product_name, product_code FROM product_details WHERE id = ?");
        $product_stmt->bind_param("i", $product_id);
        $product_stmt->execute();
        $product_result = $product_stmt->get_result()->fetch_assoc();

        echo json_encode([
            "status" => "success",
            "order_id" => $order_id,
            "product_name" => $product_result['product_name'],
            "product_code" => $product_result['product_code'],
            "name" => $name,
            "phone" => $phone,
            "address" => $address
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}

// Fetch product info for page display
$product_id = intval($_GET['id'] ?? 0);
$product_stmt = $conn->prepare("SELECT * FROM product_details WHERE id = ?");
$product_stmt->bind_param("i", $product_id);
$product_stmt->execute();
$product = $product_stmt->get_result()->fetch_assoc();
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/js/lightslider.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/css/lightslider.min.css">
    <link rel="stylesheet" href="./SLIDER CSS/slider.css">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <title>Document</title>
    <style>
        .login-message {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            text-align: center;
            font-size: 14px;
        }
        
        .login-message a {
            color: #007bff;
            text-decoration: underline;
            font-weight: bold;
        }
        
        .login-message a:hover {
            color: #0056b3;
        }
        
        .disabled-btn {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .popup-menu,
        .popup-menu-confirm,
        .popup-menu-letter {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .popup-menu-div,
        .popup-menu-confirm-enqury,
        .popup-menue-details-letter {
            background: white;
            padding: 20px;
            border-radius: 10px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .scroll-lock {
            overflow: hidden;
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


    <?php
    $server_name = "localhost";
    $user_name = "root";
    $password = "";
    $db_name = "d_mega_store";

    $conn = new mysqli($server_name, $user_name, $password, $db_name);

    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $sql = "SELECT * FROM product_details WHERE id = $id";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $product = mysqli_fetch_assoc($result);
        } else {
            echo "Product not found!";
            exit;
        }
    } else {
        echo "Invalid request!";
        exit;
    }
    ?>

    <!-- Main product List start -->
    <main>
        <?php
        // Add this at the top of ProductDetails.php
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

        // Get product details page image
        $productDetailsImage = getPageImage($conn, 'productdetailspageimage', 'product_page2', 'IMG/White and Navy Clean Graphic Furniture and Decor Banner.png');
        ?>

        <div class="product-list-page-banner">
            <img src="<?= $productDetailsImage ?>" alt="Product Details Page Banner"
                onerror="this.src='IMG/White and Navy Clean Graphic Furniture and Decor Banner.png'">
        </div>
        <div class="main-div">
            <div class="nav-bar-for-productsDetails">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><?php echo ucfirst($product['product_type']); ?></li>
                </ul>
                <div class="product-related-details">
                    <li><?php echo $product['product_name']; ?></li>
                    <li><?php echo $product['product_code']; ?></li>
                </div>
            </div>
            <div class="product-separate-list">
                <div class="product-list-separte-div-details">
                    <div class="product-main-photos-div"  data-aos-duration="1000">
                        <div class="manin-photo-div">
                            <div class="main-photo">
                                <img src="./PHP/upload/<?php echo $product['product_img1']; ?>" alt="">
                            </div>
                        </div>
                        <div class="sub-photo-div">
                            <div class="sub-photo-one">
                                <img src="./PHP/upload/<?php echo $product['product_img1']; ?>" alt="">
                            </div>
                            <div class="sub-photo-one">
                                <img src="./PHP/upload/<?php echo $product['product_img2']; ?>" alt="">
                            </div>
                            <div class="sub-photo-one">
                                <img src="./PHP/upload/<?php echo $product['product_img3']; ?>" alt="">
                            </div>
                        </div>
                    </div>

                    <div class="product-main-details"  data-aos-duration="1000">
                        <div class="product-main-details-div">
                            <div class="company-name">
                                <h2><span style="color: red;">D</span> MEGA <span style="color: red;">STORE</span></h2>
                            </div>
                            <div class="products-link-connection">
                                <h3><a href="products.html">DMS all products</a></h3>
                            </div>
                            <div class="products-related-name-and-code">
                                <li><?php echo $product['sub_product_name']; ?> | </li>
                                <li><?php echo $product['product_code']; ?></li>
                            </div>
                            <div class="available-and-count">
                                <div class="available-div">
                                    <?php if ($product['available'] === "In Stock") { ?>
                                        <p style="color: green;">Available <i class="bi bi-check-circle-fill"></i></p>
                                    <?php } elseif ($product['available'] === "Pre-order") { ?>
                                        <p style="color: orange;">Pre-order <i class="bi bi-hourglass-split"></i></p>
                                    <?php } elseif ($product['available'] === "Out of Stock") { ?>
                                        <p style="color: red;">Out of Stock <i class="bi bi-x-circle-fill"></i></p>
                                    <?php } else { ?>
                                        <p>-- Not Specified --</p>
                                    <?php } ?>
                                </div>
                                <div class="available-count">
                                    <p class="count-available">Left : <span
                                            style="color: red;"><?php echo $product['product_count']; ?></span></p>
                                </div>
                            </div>
                            <div class="star-rate-div">
                                <h4>&#9733;</h4>
                                <h4>&#9733;</h4>
                                <h4>&#9733;</h4>
                                <h4>&#9733;</h4>
                                <h4>&#9733;</h4>
                            </div>
                            <div class="price-section">
                                <?php if (!empty($product['discounnt_after_price']) && !empty($product['discount_percentage'])): ?>
                                    <!-- Discount exists -->
                                    <div class="offer-price">
                                        <h3 class="offer-price-value">
                                            Rs : <span><?php echo $product['discounnt_after_price']; ?></span>.00
                                        </h3>
                                    </div>
                                    <div class="custom-price">
                                        <h3 class="custom-price-value" style="text-decoration: line-through;">
                                            Rs : <span><?php echo $product['selling_price']; ?></span>.00
                                        </h3>
                                    </div>
                                    <div class="offer-percent">
                                        <h3 class="offer-percent-value">
                                            <?php echo $product['discount_percentage']; ?>%
                                        </h3>
                                    </div>
                                <?php else: ?>
                                    <!-- No discount -->
                                    <div class="offer-price">
                                        <h3 class="offer-price-value">
                                            Rs : <span><?php echo $product['selling_price']; ?></span>.00
                                        </h3>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Login Message -->
                            <?php if (!isset($_SESSION['user_id'])): ?>
                                <div class="login-message">
                                    <p>Please <a href="register.php">login</a> to order or add items to cart</p>
                                </div>
                            <?php endif; ?>
                            
                            <div class="product-order-and-add-card">
                                <div class="product-order-button-div">
                                    <div class="product-order-btn">
                                        <button class="order <?php echo !isset($_SESSION['user_id']) ? 'disabled-btn' : ''; ?>" 
                                                <?php echo !isset($_SESSION['user_id']) ? 'disabled' : ''; ?>>
                                            <?php echo isset($_SESSION['user_id']) ? 'Order' : 'Please Login'; ?>
                                        </button>
                                    </div>
                                </div>
                                <div class="add-card-div">
                                <button class="add-to-cart-btn <?php echo !isset($_SESSION['user_id']) ? 'disabled-btn' : ''; ?>" 
                                        data-product-id="<?php echo $product['id']; ?>"
                                        <?php echo !isset($_SESSION['user_id']) ? 'disabled' : ''; ?>>
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <i class="bi bi-cart-plus"></i>
                                    <?php else: ?>
                                        <i class="fas fa-sign-in-alt" style="color: #ff0000;"></i>
                                    <?php endif; ?>
                                </button>
                            </div>
                            </div>
                            <div class="credit-allow-option">
                                <div class="credite-photo">
                                    <img src="https://tse1.mm.bing.net/th/id/OIP.d0HxG6RlOB9ZdDRaGjJlBQHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                                        alt="">
                                </div>
                                <div class="credite-photo">
                                    <img src="https://tse3.mm.bing.net/th/id/OIP.vKz3S_ngRSZV4x5fz6jFZQHaEL?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                                        alt="">
                                </div>
                                <div class="credite-photo">
                                    <img src="https://th.bing.com/th/id/R.9a9ad4a0d1f617e7aea65de30d6366db?rik=tk6wzXtjAKpapg&pid=ImgRaw&r=0"
                                        alt="">
                                </div>
                                <div class="credite-photo">
                                    <img src="https://tse1.mm.bing.net/th/id/OIP.deiRaapw8IaeixVfU8sVnQHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                                        alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Specification -->
                <div class="product-specifications">
                    <div class="product-specification-heading">
                        <h1>Product Specification</h1>
                        <button id="specification-pdf" title="Specfication PDF"><i
                                class="bi bi-file-earmark-arrow-down"></i></button>
                    </div>
                    <div class="products-specfication-table-div"  data-aos-duration="1000">
                        <table class="product-specification-table">
                            <tbody class="product-specfication-tbody">
                                <tr>
                                    <th>Product Type</th>
                                    <td><?php echo ucfirst($product['product_type']); ?></td>
                                </tr>
                                <tr>
                                    <th>Product Name</th>
                                    <td><?php echo $product['sub_product_name']; ?></td>
                                </tr>
                                <tr>
                                    <th>Brand</th>
                                    <td><?php echo $product['brand_name']; ?></td>
                                </tr>
                                <tr>
                                    <th>Model Number</th>
                                    <td><?php echo $product['model_number']; ?></td>
                                </tr>
                                <tr>
                                    <th>Color</th>
                                    <td><?php echo $product['color']; ?></td>
                                </tr>
                                <tr>
                                    <th>Material</th>
                                    <td><?php echo $product['material']; ?></td>
                                </tr>
                                <tr>
                                    <th>Capacity</th>
                                    <td><?php echo $product['capacity']; ?></td>
                                </tr>
                                <tr>
                                    <th>Weight</th>
                                    <td><?php echo $product['weight']; ?></td>
                                </tr>
                                <tr>
                                    <th>Cord Length</th>
                                    <td><?php echo $product['cord_length']; ?></td>
                                </tr>
                                <tr>
                                    <th>Warranty</th>
                                    <td><?php echo $product['warrenty']; ?></td>
                                </tr>
                                <tr>
                                    <th>Country of Origin</th>
                                    <td><?php echo $product['country']; ?></td>
                                </tr>
                                <tr>
                                    <th>Other Features</th>
                                    <td><?php echo $product['other_feature']; ?></td>
                                </tr>
                                <tr>
                                    <th>Price</th>
                                    <td><?php echo $product['selling_price']; ?></td>
                                </tr>
                                <tr>
                                    <th>Availability</th>
                                    <td><?php echo $product['available']; ?></td>
                                </tr>
                                <tr>
                                    <th>Can Order ?</th>
                                    <td><?php echo $product['can_order']; ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Main product List End -->

    <!-- Pop Up Menu For Order Confirm -->
    <div class="popup-menu" id="confirmPopup">
        <div class="popup-menu-div">
            <div class="popup-menu-confirm-div">
                <p>If you want to confirm your order, please click the Confirm button. Otherwise, you can cancel.</p>
                <div class="cofirm-cancel-btn">
                    <button class="confirm">Confirm</button>
                    <button class="cancel-order-btn">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <!-- After confirm order popup menue -->
    <div class="popup-menu-confirm" id="orderFormPopup">
        <div class="popup-menu-confirm-enqury">
            <div class="popup-enqury">
                <p>Fill this form to complete your order. Please include your NIC and current water bill.</p>
                <form id="orderForm" class="form" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" name="quantity" value="1">
                    <div class="order-confirm-form floating-label">
                        <input id="name" type="text" required placeholder="" name="name">
                        <label for="name">Name :-</label>
                    </div>
                    <div class="order-confirm-form floating-label">
                        <input type="number" id="phone-number" required placeholder="" name="phone">
                        <label for="phone-number">Phone Number :-</label>
                    </div>
                    <div class="order-confirm-form floating-label">
                        <input type="text" id="nic" required placeholder="" name="nic">
                        <label for="nic">NIC :-</label>
                    </div>
                    <div class="order-confirm-form floating-label">
                        <input type="text" id="address" required placeholder="" name="address">
                        <label for="address">Address :-</label>
                    </div>
                    <div class="order-confirm-form file-input-group">
                        <label for="">NIC Copy Attached:-</label>
                        <input type="file" required name="nic_file">
                    </div>
                    <div class="order-confirm-form file-input-group">
                        <label for="">Water/Current bill current month:-</label>
                        <input type="file" required name="bill_file">
                    </div>
                    <div class="order-confirm-form floating-label">
                        <button class="order-Deatils-submit" type="submit">Submit</button>
                    </div>
                    <div class="order-confirm-form floating-label">
                        <button type="button" class="cancel-form-btn">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- After order submit -->
    <div class="popup-menu-letter" id="successPopup">
        <div class="popup-menue-details-letter">
            <div class="order-details-div">
                <h2>Thank You for Choosing D Mega Store!</h2>
                <div class="order-details">
                    <p class="order-id"><strong>Order ID:</strong> <span id="success-order-id">01</span></p>
                    <p class="order-product-name"><strong>Product Name:</strong> <span id="success-product-name">Rice Cooker</span></p>
                    <p class="order-product-code"><strong>Product Code:</strong> <span id="success-product-code">RC - 20 1020</span></p>
                    <p class="order-name"><strong>Customer Name:</strong> <span id="success-customer-name">Rila</span></p>
                    <p class="order-phone-number"><strong>Customer Phone Number:</strong> <span id="success-customer-phone">+94775483873</span></p>
                    <p class="order-address"><strong>Customer Address:</strong> <span id="success-customer-address">Kalawewa, Vijithapura</span></p>
                </div>
                <p>
                    Please download your order receipt PDF below. Visit <strong>D Mega Store</strong> to collect your
                    product.
                </p>
                <p>
                    One of our staff members will contact you after your download to confirm your order.
                </p>
                <p>
                    Once confirmed, you can either:
                <ul>
                    <li>Visit our store to collect your item</li>
                    <li>Or choose delivery (payment will be collected on delivery)</li>
                </ul>
                </p>
                <p>
                    Thank you for your trust in <strong>D Mega Store</strong>. We look forward to serving you again
                    soon!
                </p>
            </div>
            <div class="letter-download-btn">
                <button class="download-letter">Download Receipt</button>
                <button class="close-success-popup">Close</button>
            </div>
        </div>
    </div>

    <div class="new-arrivel">
        <h1 class="new-arrival-heading">Products</h1>
        <div class="new-arrivel-content">
            <?php
            include('./PHP/db.php');

            $conn = new mysqli($server_name, $user_name, $password, $db_name);

            $limit = 8;

            if (isset($_GET['id'])) {
                $id = intval($_GET['id']);

                $sql = "SELECT * FROM product_details WHERE id = $id LIMIT 1";
                $result = mysqli_query($conn, $sql);

                if ($result && mysqli_num_rows($result) > 0) {
                    $product = mysqli_fetch_assoc($result);
                    $product_type = $product['product_type'];

                    $sql_related = "SELECT * FROM product_details WHERE product_type = '$product_type' AND id != $id ORDER BY RAND() LIMIT $limit";
                    $related_result = mysqli_query($conn, $sql_related);
                } else {
                    echo "Product not found!";
                    exit;
                }
            } else {
                echo "Invalid request!";
                exit;
            }
            ?>
            <ul id="product-list" class="cs-hidden">
                <?php
                if ($related_result && mysqli_num_rows($related_result) > 0) {
                    while ($row = mysqli_fetch_assoc($related_result)) {
                        echo '
                                <li class="item-c"  data-aos-duration="1000">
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
    <script src="./JS/popup.js"></script>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    searchFilterWindow();
    updateCartCount();
    lightsliderOption();
    addToCartSystem();
    mainImageSelect();
    tabledetailsPdfGenarate();
    popupMenu(); // This will initialize all popup and order functionality
    
    AOS.init();
    scrollWindow();
    
    // Initialize additional features
    initFloatingLabels();
    initFileInputs();
    initSubscribeForm();
});

function addToCartSystem() {
    const addToCartBtn = document.querySelector('.add-to-cart-btn');
    if (addToCartBtn) {
        addToCartBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            <?php if(isset($_SESSION['user_id'])): ?>
                // User is logged in - add to cart
                const productId = this.getAttribute('data-product-id');
                addToCart(productId);
            <?php else: ?>
                // User is not logged in - show message and redirect
                alert('Please login first to add items to cart!');
                window.location.href = 'register.php';
            <?php endif; ?>
        });
    }
}

function addToCart(productId) {
    const formData = new FormData();
    formData.append('product_id', productId);
    
    fetch('addCart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        alert(data);
        updateCartCount();
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error adding product to cart!');
    });
}

function updateCartCount() {
    const formData = new FormData();
    formData.append('get_cart_count', 'true');
    
    fetch('addCart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(count => {
        document.getElementById('cart-count').textContent = count;
    })
    .catch(error => console.error('Error:', error));
}

function scrollWindow() {
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}

function tabledetailsPdfGenarate() {
    const specPdfBtn = document.getElementById("specification-pdf");
    if (specPdfBtn) {
        specPdfBtn.addEventListener("click", function () {
            const element = document.querySelector(".products-specfication-table-div");

            // Show element in case it's hidden
            element.style.display = "block";

            // Remove AOS attributes from element and children
            element.removeAttribute("data-aos");
            element.removeAttribute("data-aos-duration");
            element.removeAttribute("data-aos-delay");

            element.querySelectorAll("[data-aos]").forEach((el) => {
                el.removeAttribute("data-aos");
                el.removeAttribute("data-aos-duration");
                el.removeAttribute("data-aos-delay");
            });

            // Scroll to top
            window.scrollTo(0, 0);

            // Create a wrapper div with heading + table
            let wrapper = document.createElement("div");
            wrapper.style.padding = "20px";
            wrapper.style.fontFamily = "Arial, sans-serif";

            // Heading
            let heading = document.createElement("h2");
            heading.innerHTML = "<span style='color: red;'>D</span> <span style='color: black;'>Mega</span> <span style='color: red;'>Store</span> Product Details";
            heading.style.textAlign = "center";
            heading.style.marginBottom = "20px";

            wrapper.appendChild(heading);
            wrapper.appendChild(element.cloneNode(true)); // clone table

            // Generate PDF
            setTimeout(() => {
                html2pdf()
                    .set({
                        margin: 0.5,
                        filename: "Product-Specification.pdf",
                        html2canvas: { scale: 2, useCORS: true },
                        jsPDF: { unit: "in", format: "a4", orientation: "portrait" },
                    })
                    .from(wrapper)
                    .save();
            }, 100);
        });
    }
}

// Add these additional functions that are called but not defined
function searchFilterWindow() {
    const searchFilter = document.getElementById('search-filter');
    const searchResults = document.getElementById('search-results');
    const searchListPage = document.querySelector('.search-filter-list-demo-div');

    if (searchFilter && searchResults && searchListPage) {
        searchFilter.addEventListener('input', function() {
            const searchTerm = this.value.trim();
            
            if (searchTerm.length > 2) {
                // Show search results page
                searchListPage.style.display = 'block';
                
                // Fetch search results
                fetch(`./PHP/search.php?term=${encodeURIComponent(searchTerm)}`)
                    .then(response => response.text())
                    .then(data => {
                        searchResults.innerHTML = data;
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                        searchResults.innerHTML = '<p>Error loading search results</p>';
                    });
            } else {
                searchListPage.style.display = 'none';
                searchResults.innerHTML = '';
            }
        });

        // Close search when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchListPage.contains(e.target) && e.target !== searchFilter) {
                searchListPage.style.display = 'none';
            }
        });
    }
}

function mainImageSelect() {
    const subPhotos = document.querySelectorAll('.sub-photo-one img');
    const mainPhoto = document.querySelector('.main-photo img');
    
    if (subPhotos && mainPhoto) {
        subPhotos.forEach(photo => {
            photo.addEventListener('click', function() {
                // Update main photo
                mainPhoto.src = this.src;
                
                // Update active state
                subPhotos.forEach(p => p.parentElement.classList.remove('active'));
                this.parentElement.classList.add('active');
            });
        });
    }
}

function lightsliderOption() {
    if (typeof jQuery !== 'undefined' && jQuery().lightSlider) {
        jQuery("#product-list").lightSlider({
            item: 4,
            autoWidth: false,
            slideMove: 1,
            slideMargin: 10,
            addClass: '',
            mode: "slide",
            useCSS: true,
            cssEasing: 'ease',
            easing: 'linear',
            speed: 400,
            auto: false,
            loop: true,
            slideEndAnimation: true,
            pause: 2000,
            keyPress: true,
            controls: true,
            prevHtml: '',
            nextHtml: '',
            rtl: false,
            adaptiveHeight: false,
            vertical: false,
            verticalHeight: 500,
            vThumbWidth: 100,
            thumbItem: 10,
            pager: true,
            gallery: false,
            galleryMargin: 5,
            thumbMargin: 5,
            currentPagerPosition: 'middle',
            enableTouch: true,
            enableDrag: true,
            freeMove: true,
            swipeThreshold: 40,
            responsive: [
                {
                    breakpoint: 800,
                    settings: {
                        item: 3,
                        slideMove: 1,
                        slideMargin: 6
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        item: 2,
                        slideMove: 1
                    }
                }
            ]
        });
    }
}

// Initialize floating labels for form inputs
function initFloatingLabels() {
    const floatingInputs = document.querySelectorAll('.floating-label input');
    
    floatingInputs.forEach(input => {
        // Check if input has value on load
        if (input.value) {
            input.parentElement.classList.add('focused');
        }
        
        // Add focus event
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        // Add blur event
        input.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });
    });
}

// Initialize file input styling
function initFileInputs() {
    const fileInputs = document.querySelectorAll('input[type="file"]');
    
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const fileName = this.files[0] ? this.files[0].name : 'No file chosen';
            const label = this.previousElementSibling;
            
            if (label && label.tagName === 'LABEL') {
                label.textContent = fileName;
                label.style.color = '#4CAF50';
                label.style.fontWeight = 'bold';
            }
        });
    });
}

// Initialize subscribe form
function initSubscribeForm() {
    const subscribeForm = document.getElementById('subscribeForm');
    const subscribeMessage = document.getElementById('subscribeMessage');
    
    if (subscribeForm && subscribeMessage) {
        subscribeForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('./PHP/subscribe.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    subscribeMessage.style.display = 'block';
                    subscribeMessage.style.backgroundColor = '#d4edda';
                    subscribeMessage.style.color = '#155724';
                    subscribeMessage.textContent = data.message;
                    subscribeForm.reset();
                } else {
                    subscribeMessage.style.display = 'block';
                    subscribeMessage.style.backgroundColor = '#f8d7da';
                    subscribeMessage.style.color = '#721c24';
                    subscribeMessage.textContent = data.message;
                }
                
                // Hide message after 5 seconds
                setTimeout(() => {
                    subscribeMessage.style.display = 'none';
                }, 5000);
            })
            .catch(error => {
                console.error('Subscribe error:', error);
                subscribeMessage.style.display = 'block';
                subscribeMessage.style.backgroundColor = '#f8d7da';
                subscribeMessage.style.color = '#721c24';
                subscribeMessage.textContent = 'Error subscribing. Please try again.';
            });
        });
    }
}
</script>
</body>
</html>