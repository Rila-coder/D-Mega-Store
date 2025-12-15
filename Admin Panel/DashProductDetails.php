<?php
require_once 'admin_auth.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="stylesheet" href="../CSS/style2.css">
    <link rel="stylesheet" href="../CSS/admin.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/js/lightslider.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/css/lightslider.min.css">
    <link rel="stylesheet" href="../SLIDER CSS/slider.css">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Team Members Slider Link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
    <title>Document</title>
</head>

<body>
    <nav id="navbar" style="margin-bottom: 5px;">
        <div class="searchbar">
            <div class="serach-contents" style="justify-content: space-around;">
                <div class="logo-name">
                    <img src="../IMG/DMs Logo.png" alt="">
                    <h1>D MEGA STORE</h1>
                </div>
                <div class="searchbar-i">
                    <a href="adminLogin.php?action=logout"
                        onclick="return confirm('Are you sure you want to logout?');">
                        <i class="fa-solid fa-right-to-bracket" style="color: #ffffff; cursor: pointer;"></i>
                    </a>
                </div>
                <div class="admin-panel-icon">
                    <a href="../index.php"><i class="bi bi-house-door-fill"></i></a>
                </div>
            </div>
        </div>
    </nav>


    <!-- Main product List start -->

    <main>
        <div class="product-card">
            <div class="nav-bar-for-products">
                <ul>
                    <li><a href="dashboard.php">Dashborad</a></li>
                    <li><a href="addProduct.php">Add Product</a></li>
                    <li><a href="staffList.php">Staff List</a></li>
                    <li><a href="promationAds.php">Promotion</a></li>
                    <li>Product Details</li>
                </ul>
            </div>
            <?php
            $server_name = "localhost";
            $user_name = "root";
            $password = "";
            $db_name = "d_mega_store";
            $conn = new mysqli($server_name, $user_name, $password, $db_name);

            if ($conn->connect_error)
                die("Connection failed: " . $conn->connect_error);

            if (!isset($_GET['id'])) {
                echo "No product selected.";
                exit;
            }

            $id = (int) $_GET['id'];

            $sql = "SELECT * FROM product_details WHERE id = $id";
            $result = $conn->query($sql);

            if ($result->num_rows == 0) {
                echo "Product not found.";
                exit;
            }

            $row = $result->fetch_assoc();
            ?>
            <div class="product-card-inner">
                <!-- Images Section -->
                <div class="product-images">
                    <img src="../PHP/upload/<?php echo $row['product_img1']; ?>" alt="Product Image 1">
                    <img src="../PHP/upload/<?php echo $row['product_img2']; ?>" alt="Product Image 2">
                    <img src="../PHP/upload/<?php echo $row['product_img3']; ?>" alt="Product Image 3">
                </div>

                <!-- Details Section -->
                <div class="product-info">
                    <!-- Name and Code -->
                    <div class="product-name-code">
                        <h3 class="product-name"><?php echo $row['product_name']; ?></h3>
                        <h3 class="product-code"><?php echo $row['product_code']; ?></h3>
                    </div>

                    <!-- Count / Stock -->
                    <div class="product-counts">
                        <h4>Price: <span><?php echo $row['purchase_price']; ?></span>.00</h4>
                        <h4>Selling Price: <span><?php echo $row['selling_price']; ?></span>.00</h4>
                        <h4>Available Count: <span><?php echo $row['product_count']; ?></span></h4>
                        <h4>Left Count: <span>0</span></h4>
                        <h4>Discount: <span><?php echo $row['discount_percentage']; ?></span>%</h4>
                    </div>

                    <!-- Product Specification Table -->
                    <div class="product-specs">
                        <table class="specs-table">
                            <tbody>
                                <tr>
                                    <th>Product Type</th>
                                    <td><?php echo ucfirst($row['product_type']); ?></td>
                                </tr>
                                <tr>
                                    <th>Product Name</th>
                                    <td><?php echo $row['sub_product_name']; ?></td>
                                </tr>
                                <tr>
                                    <th>Purchase Price</th>
                                    <td><?php echo $row['purchase_price']; ?>.00</td>
                                </tr>
                                <tr>
                                    <th>Price</th>
                                    <td><?php echo $row['selling_price']; ?>.00</td>
                                </tr>
                                <tr>
                                    <th>Discount</th>
                                    <td><?php echo $row['discount_percentage']; ?> %</td>
                                </tr>
                                <tr>
                                    <th>Price After Discount</th>
                                    <td><?php echo $row['discounnt_after_price']; ?>.00</td>
                                </tr>
                                <tr>
                                    <th>Brand</th>
                                    <td><?php echo $row['brand_name']; ?></td>
                                </tr>
                                <tr>
                                    <th>Model Number</th>
                                    <td><?php echo $row['model_number']; ?></td>
                                </tr>
                                <tr>
                                    <th>Color</th>
                                    <td><?php echo $row['color']; ?></td>
                                </tr>
                                <tr>
                                    <th>Material</th>
                                    <td><?php echo $row['material']; ?></td>
                                </tr>
                                <tr>
                                    <th>Capacity</th>
                                    <td><?php echo $row['capacity']; ?></td>
                                </tr>
                                <tr>
                                    <th>Weight</th>
                                    <td><?php echo $row['weight']; ?></td>
                                </tr>
                                <tr>
                                    <th>Cord Length</th>
                                    <td><?php echo $row['cord_length']; ?></td>
                                </tr>
                                <tr>
                                    <th>Warranty</th>
                                    <td><?php echo $row['warrenty']; ?></td>
                                </tr>
                                <tr>
                                    <th>Country of Origin</th>
                                    <td><?php echo $row['country']; ?></td>
                                </tr>
                                <tr>
                                    <th>Other Features</th>
                                    <td><?php echo $row['other_feature']; ?></td>
                                </tr>
                                <tr>
                                    <th>Sale/None</th>
                                    <td><?php echo $row['sale']; ?></td>
                                </tr>
                                <tr>
                                    <th>Offer/Non</th>
                                    <td><?php echo $row['offer']; ?></td>
                                </tr>
                                <tr>
                                    <th>Availability</th>
                                    <td><?php echo $row['available']; ?></td>
                                </tr>
                                <tr>
                                    <th>Can Order?</th>
                                    <td><?php echo $row['can_order']; ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Main product List End -->




    <div class="additional-details-content" style="margin-top: 5px;">
        <div class="additional-content-div">
            <div class="additonal-item">
                <div class="add-icon-div">
                    <i class="fa-solid fa-truck"></i>
                </div>
                <div class="add-name">
                    <h1>Island-Wide-Delivery</h1>
                </div>
            </div>

            <div class="additonal-item">
                <div class="add-icon-div">
                    <i class="fa-solid fa-award"></i>
                </div>
                <div class="add-name">
                    <h1>Trusted Warrenty</h1>
                </div>
            </div>

            <div class="additonal-item">
                <div class="add-icon-div">
                    <i class="fa-solid fa-phone-volume"></i>
                </div>
                <div class="add-name">
                    <h1>After Sales Service</h1>
                </div>
            </div>
        </div>
    </div>



    <footer style="background: red; color: white; padding: 12px 0; margin-top: auto;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <!-- Logo and name in one line, properly centered -->
            <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 12px;">
                <img src="../IMG/DMs Logo.png" alt="" style="height: 28px; width: auto;">
                <h1 style="margin: 0; font-size: 1.3em; font-weight: bold; letter-spacing: 0.5px;">
                    D MEGA STORE <span style="font-size: 0.9em; opacity: 0.9;">| Admin Panel</span>
                </h1>
            </div>

            <!-- Home and Logout buttons with better styling -->
            <div style="display: flex; justify-content: center; gap: 40px; margin-bottom: 12px;">
                <a href="../index.php"
                    style="color: white; text-decoration: none; font-size: 1em; font-weight: 600; padding: 8px 16px; border: 1px solid rgba(255,255,255,0.3); border-radius: 4px; transition: all 0.3s;">
                    <i class="bi bi-house-door-fill"></i> Home
                </a>
                <a href="./adminLogin.html"
                    style="color: white; text-decoration: none; font-size: 1em; font-weight: 600; padding: 8px 16px; border: 1px solid rgba(255,255,255,0.3); border-radius: 4px; transition: all 0.3s;">
                    <i class="fa-solid fa-right-to-bracket"></i> Logout
                </a>
            </div>

            <!-- Clean copyright -->
            <div style="text-align: center; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 10px;">
                <p style="margin: 0; font-size: 0.75em; color: white; opacity: 0.8;">
                    &copy; 2024 D Mega Store | Digital Mega Store PVT LTD
                </p>
            </div>
        </div>
    </footer>

    <script src="../JS/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
    <!-- Team Members Silder -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <!-- Admin Dashborad Js -->
    <script src="../JS/admin.js"></script>
    <script>
        homeLocation();
        popupStaff();
        teamMSlider();
        aosInit();
        scrollWindow();
        lightsliderOption();
        vedioScrollAutoOf();
        searchFilterWindow();
    </script>
</body>

</html>