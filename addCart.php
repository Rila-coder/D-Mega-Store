<?php
session_start();
include './PHP/db.php';

if (!isset($_SESSION['user_id'])) {
    echo "Please login first!";
    exit;
}

$user_id = $_SESSION['user_id'];

// -------- Add to Cart --------
if (isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);

    $check = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "Product already in cart!";
    } else {
        $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $product_id);
        if ($stmt->execute()) {
            echo "Product added to cart!";
        } else {
            echo "Error adding product!";
        }
    }
    exit;
}

// -------- Remove from Cart --------
if (isset($_POST['cart_id'])) {
    $cart_id = intval($_POST['cart_id']);

    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $user_id);

    if ($stmt->execute()) {
        echo "Item removed!";
    } else {
        echo "Error removing item!";
    }
    exit;
}

// -------- Get Cart Count --------
if (isset($_POST['get_cart_count'])) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    echo $row['total'];
    exit;
}

// -------- Submit Order (FOR CART PAGE) --------
if (isset($_POST['submit_order'])) {
    header('Content-Type: application/json');

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $nic = trim($_POST['nic'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $cartItems = json_decode($_POST['cart_items'] ?? '[]', true);

    if (!$name || !$phone || !$nic || !$address) {
        echo json_encode(["status" => "error", "message" => "Please fill all fields!"]);
        exit;
    }

    if (!$cartItems || count($cartItems) === 0) {
        echo json_encode(["status" => "error", "message" => "Cart is empty!"]);
        exit;
    }

    // Handle uploaded files
    $nic_file = '';
    $bill_file = '';
    $uploadDir = "./upload/";
    if (!is_dir($uploadDir))
        mkdir($uploadDir, 0777, true);

    if (isset($_FILES['nic_file']) && $_FILES['nic_file']['error'] === 0) {
        $nic_file = $uploadDir . "nic_" . time() . "_" . basename($_FILES["nic_file"]["name"]);
        if (!move_uploaded_file($_FILES["nic_file"]["tmp_name"], $nic_file)) {
            echo json_encode(["status" => "error", "message" => "Failed to upload NIC file."]);
            exit;
        }
    } else {
        echo json_encode(["status" => "error", "message" => "NIC file is required."]);
        exit;
    }

    if (isset($_FILES['bill_file']) && $_FILES['bill_file']['error'] === 0) {
        $bill_file = $uploadDir . "bill_" . time() . "_" . basename($_FILES["bill_file"]["name"]);
        if (!move_uploaded_file($_FILES["bill_file"]["tmp_name"], $bill_file)) {
            echo json_encode(["status" => "error", "message" => "Failed to upload bill file."]);
            exit;
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Bill file is required."]);
        exit;
    }

    // Begin transaction
    $conn->begin_transaction();

    try {
        $order_ids = [];
        $product_names = [];

        foreach ($cartItems as $item) {
            $product_id = $item['product_id'];
            $quantity = isset($item['quantity']) ? intval($item['quantity']) : 1;

            // Check if the product still exists
            $checkProduct = $conn->prepare("SELECT id, product_name, product_code FROM product_details WHERE id = ?");
            $checkProduct->bind_param("i", $product_id);
            $checkProduct->execute();
            $productResult = $checkProduct->get_result();

            if ($productResult->num_rows === 0) {
                error_log("Order failed: Invalid product_id " . $product_id . " for user " . $user_id);
                continue;
            }

            $productData = $productResult->fetch_assoc();

            $stmtOrder = $conn->prepare("
                INSERT INTO orders 
                (user_id, product_id, name, phone, nic, address, quantity, nic_file, bill_file, order_date) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmtOrder->bind_param(
                "iissssiss",
                $user_id,
                $product_id,
                $name,
                $phone,
                $nic,
                $address,
                $quantity,
                $nic_file,
                $bill_file
            );

            if (!$stmtOrder->execute()) {
                throw new Exception("Order insert failed: " . $stmtOrder->error);
            }

            $order_ids[] = $stmtOrder->insert_id;
            $product_names[] = $productData['product_name'];
        }

        if (empty($order_ids)) {
            throw new Exception("No valid products in cart.");
        }

        // Clear cart after successful order
        $stmtClear = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmtClear->bind_param("i", $user_id);
        $stmtClear->execute();

        $conn->commit();

        // Return success with order details
        echo json_encode([
            "status" => "success",
            "message" => "Order placed successfully!",
            "order_ids" => $order_ids,
            "product_names" => $product_names,
            "name" => $name,
            "phone" => $phone,
            "address" => $address
        ]);

    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }

    exit;
}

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
    <!-- Team Members Slider Link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
    <title>Cart - D Mega Store</title>
    <style>
        .popup-menu-confirm {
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

        .popup-menu-confirm-enqury {
            background: white;
            padding: 20px;
            border-radius: 10px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }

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

        .popup-menue-details-letter {
            background: white;
            padding: 20px;
            border-radius: 10px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }

        .quantity-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px 0;
        }

        .qty-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #ddd;
            background: #f5f5f5;
            cursor: pointer;
            border-radius: 4px;
        }

        .qtyInput {
            width: 50px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 5px;
        }

        .order-summary {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .price-content {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
        }

        .order-btn-process {
            margin-top: 20px;
        }

        .order-btn-process button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .order-btn-process button:hover {
            background: #0056b3;
        }

        .login-message {
            background: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            margin: 20px 0;
            border: 1px solid #ffcdd2;
        }

        .scroll-lock {
            overflow: hidden;
        }

        .floating-label {
            position: relative;
            margin-bottom: 20px;
        }

        .floating-label input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        .floating-label label {
            position: absolute;
            top: 50%;
            left: 10px;
            transform: translateY(-50%);
            background: white;
            padding: 0 5px;
            transition: all 0.3s ease;
            color: #666;
        }

        .floating-label input:focus+label,
        .floating-label input:not(:placeholder-shown)+label {
            top: 0;
            font-size: 12px;
            color: #007bff;
        }

        .file-input-group {
            margin-bottom: 20px;
        }

        .file-input-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        .file-input-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .letter-download-btn {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .letter-download-btn button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .download-letter {
            background: #28a745;
            color: white;
        }

        .download-letter:hover {
            background: #218838;
        }

        .download-letter:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }

        .close-success-popup {
            background: #dc3545;
            color: white;
        }

        .close-success-popup:hover {
            background: #c82333;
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
        <div class="main-div">
            <div class="nav-bar-for-products">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li>Cart</li>
                </ul>
            </div>

            <!-- Login Check Message -->
            <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="login-message">
                    <h3>Please Login First</h3>
                    <p>You need to be logged in to view your cart and place orders.</p>
                    <a href="login.php" style="color: #007bff; text-decoration: underline;">Click here to login</a>
                </div>
            <?php else: ?>

                <div class="add-card-order-divs">
                    <div class="add-cart-products-div" id="cart-items">
                        <?php
                        $server_name = "localhost";
                        $user_name = "root";
                        $password = "";
                        $db_name = "d_mega_store";

                        $conn = new mysqli($server_name, $user_name, $password, $db_name);

                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }

                        if (!isset($_SESSION['user_id'])) {
                            echo "Please login first!";
                            exit;
                        }

                        $user_id = $_SESSION['user_id'];

                        // Fetch cart items joined with product details (quantity removed)
                        $sql = "SELECT cart.id AS cart_id, 
                                    product_details.id AS product_id, 
                                    product_details.product_type, 
                                    product_details.product_code, 
                                    product_details.product_name, 
                                    product_details.selling_price, 
                                    product_details.discount_percentage, 
                                    product_details.discounnt_after_price, 
                                    product_details.product_count, 
                                    product_details.product_img1
                                FROM cart
                                JOIN product_details ON cart.product_id = product_details.id
                                WHERE cart.user_id = ?";

                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("i", $user_id);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        ?>
                        <div class="add-cart-itmes">
                            <?php
                            $stars = '';
                            for ($i = 0; $i < 5; $i++) {
                                $stars .= '<h4>&#9733;</h4>';
                            }

                            $totalPrice = 0;
                            $totalDiscount = 0;
                            $finalTotal = 0;

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $originalPrice = $row['selling_price'];
                                    $discountPrice = !empty($row['discounnt_after_price']) ? $row['discounnt_after_price'] : $row['selling_price'];
                                    $discountAmount = $originalPrice - $discountPrice;

                                    $totalPrice += $originalPrice;
                                    $totalDiscount += $discountAmount;
                                    $finalTotal += $discountPrice;

                                    echo '<div class="add-cart-item" data-price="' . $row['selling_price'] . '" 
                                        data-discount-price="' . $discountPrice . '"
                                        data-product-id="' . $row['product_id'] . '">
                                        <div class="add-cart-photo">
                                            <img src="./PHP/upload/' . $row['product_img1'] . '" alt="">
                                        </div>

                                        <div class="add-cart-details">
                                            <div class="name-type">
                                                <h3>' . ucfirst($row['product_type']) . ' | <span>' . $row['product_code'] . '</span></h3>
                                            </div>
                                            <div class="name-type">
                                                <h3>' . $row['product_name'] . '</h3>
                                            </div>';

                                    // Price & discount condition
                                    if (!empty($row['discounnt_after_price']) && !empty($row['discount_percentage'])) {
                                        echo '<h4 class="pricedis" style="text-decoration: line-through;">RS: <span>' . $row['selling_price'] . '</span>.00</h4>
                                                    <div class="dis-add">
                                                        <h4 style="color: red;">' . $row['discount_percentage'] . '%</h4>
                                                        <h4 style="color: rgb(114, 114, 114);">
                                                            RS: <span style="color: rgb(1, 208, 1);">' . $row['discounnt_after_price'] . '</span>.00
                                                        </h4>
                                                    </div>';
                                    } else {
                                        echo '<h4 class="pricedis">RS: <span>' . $row['selling_price'] . '</span>.00</h4>';
                                    }

                                    echo '  <h4 style="color: rgb(0, 255, 0);">Available: <span>' . $row['product_count'] . '</span></h4>

                                            <div class="star-rate-div">
                                                ' . $stars . '
                                            </div>
                                        </div>

                                        <div class="add-cart-object">
                                            <div class="quantity-wrapper">
                                                <button class="decBtn qty-btn">−</button>
                                                <input type="number" class="qtyInput" value="1" min="1" />
                                                <button class="incBtn qty-btn">+</button>
                                            </div>

                                            <div class="see-details-btn">
                                                <form action="">
                                                    <button>See More</button>
                                                </form>
                                            </div>

                                            <div class="remove-item-btn">
                                                <form action="">
                                                    <button class="remove-btn" data-cart-id="' . $row['cart_id'] . '">
                                                        <i class="bi bi-trash-fill"></i> 
                                                        Remove
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                ';
                                }
                            } else {
                                echo '<p style="text-align:center; color: #555; padding: 20px;">Your cart is empty</p>';
                            }
                            ?>
                        </div>

                        <?php if ($result->num_rows > 0): ?>
                            <div class="add-order-proccess-div">
                                <div class="order-proccess-div-add">
                                    <h2>Order Summary</h2>
                                    <div class="price-content">
                                        <h3>Total price</h3>
                                        <h3 style="color: black;">RS : <span
                                                id="total-price"><?= number_format($totalPrice, 2) ?></span></h3>
                                    </div>
                                    <div class="price-content">
                                        <h3>Discount price</h3>
                                        <h3 style="color: black;">RS : <span
                                                id="total-discount"><?= number_format($totalDiscount, 2) ?></span></h3>
                                    </div>
                                    <div class="price-content">
                                        <h3>Total</h3>
                                        <h3 style="color: black;">RS : <span
                                                id="final-total"><?= number_format($finalTotal, 2) ?></span></h3>
                                    </div>
                                    <div class="order-btn-process">
                                        <button class="order">Place Order</button>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
    <!-- Main product List End -->

    <!-- Order Form Popup -->
    <div class="popup-menu-confirm" id="orderFormPopup">
        <div class="popup-menu-confirm-enqury">
            <div class="popup-enqury">
                <p>Fill this form to complete your order. Please include your NIC and current water bill.</p>
                <form id="orderForm" class="form" method="POST" enctype="multipart/form-data">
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
                        <input type="file" required name="nic_file" accept=".jpg,.jpeg,.png,.pdf">
                    </div>
                    <div class="order-confirm-form file-input-group">
                        <label for="">Water/Current bill current month:-</label>
                        <input type="file" required name="bill_file" accept=".jpg,.jpeg,.png,.pdf">
                    </div>
                    <div class="order-confirm-form floating-label">
                        <button class="order-Deatils-submit" type="submit">Submit Order</button>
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
                    <p class="order-id"><strong>Order ID:</strong> <span id="success-order-id">-</span></p>
                    <p class="order-product-name"><strong>Products:</strong> <span id="success-product-names">-</span>
                    </p>
                    <p class="order-name"><strong>Customer Name:</strong> <span id="success-customer-name">-</span></p>
                    <p class="order-phone-number"><strong>Customer Phone Number:</strong> <span
                            id="success-customer-phone">-</span></p>
                    <p class="order-address"><strong>Customer Address:</strong> <span
                            id="success-customer-address">-</span></p>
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
        <!-- Your existing footer code -->
        <div class="footer-div">
            <!-- Footer content remains the same -->
        </div>
    </footer>

    <script src="./JS/script.js"></script>
    <script src="./JS/popup.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
    <!-- Team Members Silder -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1️⃣ Initialize all functions
            adddeleteCart();
            inputIncDec();
            updateCartCount();
            setupOrderButton();
            setupOrderForm();
            setupPopupEvents();
            initFloatingLabels();
            aosInit();

            // 2️⃣ Other scripts
            scrollWindow();
            searchFilterWindow();
        });

        function setupOrderButton() {
            const orderBtn = document.querySelector('.order');
            if (orderBtn) {
                orderBtn.addEventListener('click', function (e) {
                    e.preventDefault();

                    <?php if (isset($_SESSION['user_id'])): ?>
                        // User is logged in - show order form
                        document.getElementById('orderFormPopup').style.display = 'flex';
                        document.body.classList.add('scroll-lock');
                    <?php else: ?>
                        // User is not logged in - show message
                        alert('Please login first to place an order!');
                        window.location.href = 'login.php';
                    <?php endif; ?>
                });
            }
        }

        function setupOrderForm() {
            const orderForm = document.getElementById('orderForm');
            const cancelBtn = document.querySelector('.cancel-form-btn');

            if (cancelBtn) {
                cancelBtn.addEventListener('click', function () {
                    document.getElementById('orderFormPopup').style.display = 'none';
                    document.body.classList.remove('scroll-lock');
                });
            }

            if (orderForm) {
                orderForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    // Show loading state
                    const submitBtn = orderForm.querySelector('.order-Deatils-submit');
                    const originalText = submitBtn.textContent;
                    submitBtn.textContent = "Processing...";
                    submitBtn.disabled = true;

                    // Get cart items with quantities
                    const cartItems = [];
                    document.querySelectorAll('.add-cart-item').forEach(item => {
                        const productId = item.getAttribute('data-product-id');
                        const quantity = parseInt(item.querySelector('.qtyInput').value);

                        cartItems.push({
                            product_id: productId,
                            quantity: quantity
                        });
                    });

                    if (cartItems.length === 0) {
                        alert('Your cart is empty!');
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                        return;
                    }

                    // Validate file sizes (optional - add if needed)
                    const nicFile = orderForm.querySelector('[name="nic_file"]').files[0];
                    const billFile = orderForm.querySelector('[name="bill_file"]').files[0];

                    if (nicFile && nicFile.size > 5 * 1024 * 1024) { // 5MB limit
                        alert('NIC file is too large. Maximum size is 5MB.');
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                        return;
                    }

                    if (billFile && billFile.size > 5 * 1024 * 1024) { // 5MB limit
                        alert('Bill file is too large. Maximum size is 5MB.');
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                        return;
                    }

                    const formData = new FormData(this);
                    formData.append('submit_order', 'true');
                    formData.append('cart_items', JSON.stringify(cartItems));

                    fetch('addCart.php', {
                        method: 'POST',
                        body: formData
                    })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok: ' + response.status);
                            }
                            return response.json();
                        })
                        .then(data => {
                            submitBtn.textContent = originalText;
                            submitBtn.disabled = false;

                            if (data.status === 'success') {
                                // Update display with order data
                                document.getElementById('success-order-id').textContent = data.order_ids.join(', ');
                                document.getElementById('success-product-names').textContent = data.product_names.join(', ');
                                document.getElementById('success-customer-name').textContent = data.name;
                                document.getElementById('success-customer-phone').textContent = data.phone;
                                document.getElementById('success-customer-address').textContent = data.address;

                                // Show success popup
                                document.getElementById('orderFormPopup').style.display = 'none';
                                document.getElementById('successPopup').style.display = 'flex';

                            } else {
                                alert('Error: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            submitBtn.textContent = originalText;
                            submitBtn.disabled = false;

                            // More specific error messages
                            if (error.message.includes('Network response was not ok')) {
                                alert('Server error! Please try again later.');
                            } else if (error.message.includes('Failed to fetch')) {
                                alert('Network error! Please check your internet connection.');
                            } else {
                                alert('Error placing order! Please try again.');
                            }
                        });
                });
            }
        }

        function setupPopupEvents() {
            const closePopupBtn = document.querySelector('.close-success-popup');
            const downloadBtn = document.querySelector('.download-letter');

            if (closePopupBtn) {
                closePopupBtn.addEventListener('click', function () {
                    document.getElementById('successPopup').style.display = 'none';
                    document.body.classList.remove('scroll-lock');
                    window.location.reload(); // Reload to clear cart
                });
            }

            if (downloadBtn) {
                downloadBtn.addEventListener('click', function () {
                    // Create a clean HTML for PDF without buttons
                    const orderId = document.getElementById('success-order-id').textContent;
                    const productNames = document.getElementById('success-product-names').textContent;
                    const customerName = document.getElementById('success-customer-name').textContent;
                    const customerPhone = document.getElementById('success-customer-phone').textContent;
                    const customerAddress = document.getElementById('success-customer-address').textContent;

                    const today = new Date();
                    const formattedDate = `${today.getDate().toString().padStart(2, "0")}-${(
                        today.getMonth() + 1
                    ).toString().padStart(2, "0")}-${today.getFullYear()}`;

                    const pdfHTML = `
                <div style="padding:25px;font-family:Arial,sans-serif;background:white;max-width:600px;margin:0 auto;">
                    <div style="text-align:center;margin-bottom:20px;border-bottom:2px solid #e74c3c;padding-bottom:15px;">
                        <h1 style="margin:0;color:#333;font-size:28px;">
                            <span style="color:#e74c3c;">D</span> MEGA 
                            <span style="color:#e74c3c;">STORE</span>
                        </h1>
                        <p style="margin:5px 0 0 0;color:#666;font-size:14px;">Your Trusted Home Appliance Partner</p>
                    </div>
                    
                    <h2 style="text-align:center;color:#2c3e50;margin-bottom:20px;font-size:22px;">Order Confirmation Receipt</h2>
                    
                    <div style="background:#f8f9fa;padding:15px;border-radius:8px;margin-bottom:20px;border-left:4px solid #3498db;">
                        <h3 style="margin-top:0;color:#2c3e50;font-size:18px;">Order Details</h3>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:14px;">
                            <div><strong>Order ID:</strong> ${orderId}</div>
                            <div><strong>Date:</strong> ${formattedDate}</div>
                            <div><strong>Products:</strong> ${productNames}</div>
                        </div>
                    </div>

                    <div style="background:#f8f9fa;padding:15px;border-radius:8px;margin-bottom:20px;border-left:4px solid #27ae60;">
                        <h3 style="margin-top:0;color:#2c3e50;font-size:18px;">Customer Information</h3>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:14px;">
                            <div><strong>Name:</strong> ${customerName}</div>
                            <div><strong>Phone:</strong> ${customerPhone}</div>
                            <div style="grid-column:1/-1;"><strong>Address:</strong> ${customerAddress}</div>
                        </div>
                    </div>

                    <div style="background:#e8f5e8;padding:15px;border-radius:8px;margin-bottom:20px;border-left:4px solid #27ae60;">
                        <h3 style="margin-top:0;color:#27ae60;font-size:16px;">Next Steps</h3>
                        <ul style="margin:0;padding-left:20px;font-size:14px;color:#555;">
                            <li>Our team will contact you within 24 hours to confirm your order</li>
                            <li>Please keep your NIC and bill documents ready for verification</li>
                            <li>You can collect your product from our store or choose delivery</li>
                            <li>Payment will be collected upon delivery/collection</li>
                        </ul>
                    </div>

                    <div style="text-align:center;margin-top:25px;padding-top:15px;border-top:1px solid #ddd;">
                        <p style="margin:0;color:#666;font-size:14px;">
                            Thank you for choosing <strong style="color:#e74c3c;">D Mega Store</strong>!<br>
                            For any queries, contact us at <strong>+94 111454545</strong>
                        </p>
                        <p style="margin:10px 0 0 0;color:#999;font-size:12px;">
                            Generated on: ${formattedDate}
                        </p>
                    </div>
                </div>
            `;

                    const tempDiv = document.createElement("div");
                    tempDiv.innerHTML = pdfHTML;
                    document.body.appendChild(tempDiv);
                    document.body.classList.add("scroll-lock");

                    // Show loading for PDF
                    const originalText = downloadBtn.textContent;
                    downloadBtn.textContent = "Generating PDF...";
                    downloadBtn.disabled = true;

                    const options = {
                        margin: 0.5,
                        filename: `DMS_Order_${orderId.replace(/,/g, '_')}.pdf`,
                        html2canvas: {
                            scale: 2,
                            useCORS: true,
                            logging: false
                        },
                        jsPDF: {
                            unit: "mm",
                            format: "a4",
                            orientation: "portrait"
                        }
                    };

                    html2pdf()
                        .set(options)
                        .from(tempDiv)
                        .save()
                        .then(() => {
                            document.body.removeChild(tempDiv);
                            document.body.classList.remove("scroll-lock");
                            downloadBtn.textContent = originalText;
                            downloadBtn.disabled = false;

                            // Close popup after successful download
                            document.getElementById('successPopup').style.display = 'none';
                            document.body.classList.remove('scroll-lock');
                            window.location.reload();
                        })
                        .catch(err => {
                            console.error('PDF Error:', err);
                            document.body.removeChild(tempDiv);
                            document.body.classList.remove("scroll-lock");
                            downloadBtn.textContent = originalText;
                            downloadBtn.disabled = false;
                            alert('Error generating PDF. Please try again.');
                        });
                });
            }

            // Close popups when clicking outside
            document.addEventListener('click', function (e) {
                if (e.target.classList.contains('popup-menu-confirm')) {
                    e.target.style.display = 'none';
                    document.body.classList.remove('scroll-lock');
                }
                if (e.target.classList.contains('popup-menu-letter')) {
                    e.target.style.display = 'none';
                    document.body.classList.remove('scroll-lock');
                    window.location.reload();
                }
            });
        }

        function initFloatingLabels() {
            const floatingInputs = document.querySelectorAll('.floating-label input');

            floatingInputs.forEach(input => {
                // Check if input has value on load
                if (input.value) {
                    input.parentElement.classList.add('focused');
                }

                // Add focus event
                input.addEventListener('focus', function () {
                    this.parentElement.classList.add('focused');
                });

                // Add blur event
                input.addEventListener('blur', function () {
                    if (!this.value) {
                        this.parentElement.classList.remove('focused');
                    }
                });
            });
        }

        function adddeleteCart() {
            // Remove from cart functionality
            document.querySelectorAll('.remove-btn').forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    const cartId = this.getAttribute('data-cart-id');

                    if (confirm('Are you sure you want to remove this item from cart?')) {
                        const formData = new FormData();
                        formData.append('cart_id', cartId);

                        fetch('addCart.php', {
                            method: 'POST',
                            body: formData
                        })
                            .then(response => response.text())
                            .then(data => {
                                alert(data);
                                location.reload();
                            })
                            .catch(error => console.error('Error:', error));
                    }
                });
            });
        }

        function inputIncDec() {
            // Quantity increment/decrement
            document.querySelectorAll('.quantity-wrapper').forEach(wrapper => {
                const decBtn = wrapper.querySelector('.decBtn');
                const incBtn = wrapper.querySelector('.incBtn');
                const qtyInput = wrapper.querySelector('.qtyInput');

                decBtn.addEventListener('click', () => {
                    let value = parseInt(qtyInput.value);
                    if (value > 1) {
                        qtyInput.value = value - 1;
                        updateOrderSummary();
                    }
                });

                incBtn.addEventListener('click', () => {
                    let value = parseInt(qtyInput.value);
                    qtyInput.value = value + 1;
                    updateOrderSummary();
                });

                qtyInput.addEventListener('change', () => {
                    if (qtyInput.value < 1) qtyInput.value = 1;
                    updateOrderSummary();
                });
            });
        }

        function updateOrderSummary() {
            let totalPrice = 0;
            let totalDiscount = 0;
            let finalTotal = 0;

            document.querySelectorAll('.add-cart-item').forEach(item => {
                const quantity = parseInt(item.querySelector('.qtyInput').value);
                const originalPrice = parseFloat(item.getAttribute('data-price'));
                const discountPrice = parseFloat(item.getAttribute('data-discount-price'));

                totalPrice += originalPrice * quantity;

                if (discountPrice < originalPrice) {
                    totalDiscount += (originalPrice - discountPrice) * quantity;
                }
            });

            finalTotal = totalPrice - totalDiscount;

            // Update summary display
            document.getElementById('total-price').textContent = totalPrice.toFixed(2);
            document.getElementById('total-discount').textContent = totalDiscount.toFixed(2);
            document.getElementById('final-total').textContent = finalTotal.toFixed(2);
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

        function aosInit() {
            AOS.init();
        }

        function scrollWindow() {
            window.addEventListener('scroll', function () {
                const navbar = document.getElementById('navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
        }

        function searchFilterWindow() {
            // Your existing search functionality
            console.log('Search filter loaded');
        }
    </script>

</body>

</html>