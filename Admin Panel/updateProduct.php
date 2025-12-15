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

    <?php
    include('../PHP/db.php');

    if (isset($_POST['update_product_btn'])) {

        $product_id = $_POST['product-update-id'];
        $target_dir = __DIR__ . '/../PHP/upload/';

        // Check if folder exists and is writable
        if (!is_dir($target_dir)) {
            die("Upload folder not found: $target_dir");
        }

        if (!is_writable($target_dir)) {
            die("Upload folder is not writable: $target_dir");
        }

        // Then continue with fetching product info and handling images
    

        // Fetch current product info
        $query = "SELECT * FROM product_details WHERE id='$product_id'";
        $result = mysqli_query($conn, $query);
        if (!$result || mysqli_num_rows($result) == 0) {
            echo "<script>alert('Product not found'); window.location.href = '../Admin Panel/editProduct.html';</script>";
            exit();
        }
        $product = mysqli_fetch_assoc($result);

        // Time-based unique filename function
        function generateUniqueFilename($originalName)
        {
            $extension = pathinfo($originalName, PATHINFO_EXTENSION);
            return time() . '_' . rand(1000, 9999) . '.' . $extension;
        }

        // Handle images
        $image_fields = [
            'image1' => 'product_img1',
            'image2' => 'product_img2',
            'image3' => 'product_img3'
        ];

        foreach ($image_fields as $form_field => $db_field) {
            if (isset($_FILES[$form_field]) && $_FILES[$form_field]['error'] == 0) {
                // Delete old image if exists
                if (!empty($product[$db_field]) && file_exists($target_dir . $product[$db_field])) {
                    unlink($target_dir . $product[$db_field]);
                }

                // Upload new image
                $ext = pathinfo($_FILES[$form_field]['name'], PATHINFO_EXTENSION);
                $newName = time() . '_' . rand(1000, 9999) . '.' . $ext;
                move_uploaded_file($_FILES[$form_field]['tmp_name'], $target_dir . $newName);

                // Save new name for database
                ${$db_field} = $newName;
            } else {
                // Keep old image if no new file uploaded
                ${$db_field} = $product[$db_field];
            }
        }

        // Fetch form fields
        $product_type = $_POST['product-type'];
        $product_name = $_POST['product-name'];
        $product_code = $_POST['product-code'];
        $product_count = $_POST['product-count'];
        $product_cost = $_POST['product-cost'];
        $selling_price = $_POST['selling-price'];
        $discount = $_POST['discount'];
        $discount_price = $_POST['discount-price'];
        $brand = $_POST['brand'];
        $sub_product_name = $_POST['sub_product_name'];
        $model_number = $_POST['model_number'];
        $color = $_POST['color'];
        $material = $_POST['material'];
        $capacity = $_POST['capacity'];
        $weight = $_POST['weight'];
        $cord_length = $_POST['cord_length'];
        $warranty = $_POST['warranty'];
        $country = $_POST['origin'];
        $features = $_POST['features'];
        $sale = $_POST['sale'];
        $offer = $_POST['offer'];
        $available = $_POST['availability'];
        $can_order = $_POST['can_order'];

        // Prepare update query
        $update_fields = [
            "product_type='$product_type'",
            "product_name='$product_name'",
            "product_code='$product_code'",
            "product_count='$product_count'",
            "purchase_price='$product_cost'",
            "selling_price='$selling_price'",
            "brand_name='$brand'",
            "sub_product_name='$sub_product_name'",
            "model_number='$model_number'",
            "color='$color'",
            "material='$material'",
            "capacity='$capacity'",
            "weight='$weight'",
            "cord_length='$cord_length'",
            "warrenty='$warranty'",
            "country='$country'",
            "other_feature='$features'",
            "available='$available'",
            "can_order='$can_order'",
            "product_img1='$product_img1'",
            "product_img2='$product_img2'",
            "product_img3='$product_img3'",
            "offer='$offer'"
        ];

        // Only update sale and discount if offer = Yes
        if ($offer === "Yes") {
            $update_fields[] = "sale='$sale'";
            $update_fields[] = "discount_percentage='$discount'";
            $update_fields[] = "discounnt_after_price='$discount_price'";
        }

        $update_sql = "UPDATE product_details SET " . implode(", ", $update_fields) . " WHERE id='$product_id'";
        $result = mysqli_query($conn, $update_sql);

        if ($result) {
            // Redirect to the same page with success message
            header("Location: dashboard.php?id=$product_id&status=success");
            exit();
        } else {
            $message = "Error updating product details: " . mysqli_error($conn);
            $message_class = "error";
        }
    }
    ?>

    <!-- Main product List start -->

    <main>
        <div class="add-product-dashbord">
            <div class="nav-bar-for-products">
                <ul>
                    <li><a href="dashboard.php">Dashborad</a></li>
                    <li><a href="addProduct.php">Add Product</a></li>
                    <li><a href="staffList.php">Staff List</a></li>
                    <li><a href="promationAds.php">Promotion</a></li>
                    <li>Update Product</li>
                </ul>
            </div>
            <div class="add-product-heading">
                <h1><i class="bi bi-pencil-square" style="color: rgb(82, 82, 82);"></i> Update Product</h1>
            </div>

            <div class="add-dash-form-div">
                <div class="add-dash-form-contents">
                    <?php
                    $server_name = "localhost";
                    $user_name = "root";
                    $password = "";
                    $db_name = "d_mega_store";
                    $conn = new mysqli($server_name, $user_name, $password, $db_name);

                    if ($conn->connect_error)
                        die("Connection failed: " . $conn->connect_error);

                    // Check for product ID in URL
                    if (!isset($_GET['id']))
                        die("No product selected.");

                    $product_id = intval($_GET['id']);

                    // Fetch product data
                    $sql = "SELECT * FROM product_details WHERE id=$product_id";
                    $result = $conn->query($sql);
                    if ($result->num_rows === 0)
                        die("Product not found.");

                    $product = $result->fetch_assoc();
                    ?>
                    <form class="form" action="" enctype="multipart/form-data" method="post">
                        <input type="hidden" name="product-update-id" value="<?php echo $product['id']; ?>">
                        <!-- Product Type -->
                        <div class="floating-label">
                            <select id="product-type" name="product-type" required>
                                <option value="">-- Select Product Type --</option>
                                <option value="electronics" <?php if ($product['product_type'] == 'electronics')
                                    echo 'selected'; ?>>Electronics</option>
                                <option value="it" <?php if ($product['product_type'] == 'it')
                                    echo 'selected'; ?>>IT
                                </option>
                                <option value="appliances" <?php if ($product['product_type'] == 'appliances')
                                    echo 'selected'; ?>>Appliances</option>
                                <option value="tvaudio" <?php if ($product['product_type'] == 'tvaudio')
                                    echo 'selected'; ?>>TV/Audio</option>
                                <option value="furniture" <?php if ($product['product_type'] == 'furniture')
                                    echo 'selected'; ?>>Furniture</option>
                                <option value="barnds" <?php if ($product['product_type'] == 'brands')
                                    echo 'selected'; ?>>
                                    Brands</option>
                            </select>
                            <label for="product-type">Product Type :-</label>
                        </div>

                        <div class="floating-label" style="position: relative;">
                            <input type="text" id="product-name" placeholder="-- Select Product Name --"
                                name="product-name" autocomplete="off" readonly required
                                value="<?php echo $product['product_name']; ?>">
                            <!-- <label for="product-name">Product Name :-</label> -->
                            <div id="autocomplete-list" class="autocomplete-items"></div>
                        </div>


                        <div class="order-confirm-form floating-label">
                            <input id="product-code" type="text" required placeholder="" name="product-code"
                                value="<?php echo $product['product_code']; ?>">
                            <label for="product-code">Product Code :-</label>
                        </div>
                        <div class="order-confirm-form floating-label">
                            <input id="product-count" type="number" required placeholder="" name="product-count"
                                value="<?php echo $product['product_count']; ?>">
                            <label for="product-count">Product Count :-</label>
                        </div>
                        <div class="order-confirm-form floating-label">
                            <input id="product-cost" type="number" required placeholder="" name="product-cost"
                                value="<?php echo $product['purchase_price']; ?>">
                            <label for="product-cost">Product Cost (Purchase Price) :-</label>
                        </div>
                        <div class="order-confirm-form floating-label">
                            <input id="selling-price" type="number" required placeholder="" name="selling-price"
                                value="<?php echo $product['selling_price']; ?>">
                            <label for="selling-price">Product Selling Price :-</label>
                        </div>
                        <div class="floating-label">
                            <select id="offer" required name="offer">
                                <option value="">-- Select Offer/Non-Offer --</option>
                                <option value="Yes" <?php if ($product['offer'] == 'Yes')
                                    echo 'selected'; ?>>Yes</option>
                                <option value="No" <?php if ($product['offer'] == 'No')
                                    echo 'selected'; ?>>No</option>
                            </select>
                            <label for="offer">Offer/Non-Offer :-</label>
                        </div>

                        <div class="order-confirm-form floating-label discount-section discount-box">
                            <input id="discount" type="number" placeholder="" name="discount"
                                value="<?php echo $product['discount_percentage']; ?>">
                            <label for="discount">Discount % (Optional) :-</label>
                        </div>
                        <div class="order-confirm-form floating-label discount-section discount-box">
                            <input id="discount-price" type="number" placeholder="" name="discount-price"
                                value="<?php echo $product['discounnt_after_price']; ?>" readonly>
                            <label for="discount-price">Discount Price (After Discount) :-</label>
                        </div>

                        <div class="floating-label discount-section discount-box">
                            <select id="sale" required name="sale">
                                <option value="">-- Select Sale/Non-Sale --</option>
                                <option value="Yes" <?php if ($product['sale'] == 'Yes')
                                    echo 'selected'; ?>>Yes</option>
                                <option value="No" <?php if ($product['sale'] == 'No')
                                    echo 'selected'; ?>>No</option>
                            </select>
                            <label for="offer">Sale/Non-Sale :-</label>
                        </div>

                        <div class="order-confirm-form floating-label">
                            <input id="brand" type="text" required placeholder="" name="brand"
                                value="<?php echo $product['brand_name']; ?>">
                            <label for="brand">Brand Name :-</label>
                        </div>

                        <!-- Product Images -->
                        <div class="order-confirm-form file-input-group">
                            <label for="image1">Product Image 1 :-</label>
                            <input type="file" id="image1" name="image1">
                            <?php if (!empty($product['product_img1'])): ?>
                                <div class="current-image">
                                    <p>Current Image 1:</p>
                                    <img src="../PHP/upload/<?php echo $product['product_img1']; ?>" alt="Image 1">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="order-confirm-form file-input-group">
                            <label for="image2">Product Image 2 :-</label>
                            <input type="file" id="image2" name="image2">
                            <?php if (!empty($product['product_img2'])): ?>
                                <div class="current-image">
                                    <p>Current Image 2:</p>
                                    <img src="../PHP/upload/<?php echo $product['product_img2']; ?>" alt="Image 2">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="order-confirm-form file-input-group">
                            <label for="image3">Product Image 3 :-</label>
                            <input type="file" id="image3" name="image3">
                            <?php if (!empty($product['product_img3'])): ?>
                                <div class="current-image">
                                    <p>Current Image 3:</p>
                                    <img src="../PHP/upload/<?php echo $product['product_img3']; ?>" alt="Image 3">
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Product Specifications -->
                        <div class="product-specification-heading">
                            <h1>Product Specification</h1>

                            <div class="products-specfication-add-form">
                                <table class="product-specification-add-table">
                                    <tbody class="product-specfication-add-table-body">
                                        <!-- <tr>
                                            <th>Product Type</th>
                                            <td><input type="text" name="product_type" placeholder="Ex: Home Appliance"
                                                    required></td>
                                        </tr> -->
                                        <tr>
                                            <th>Sub Product Name</th>
                                            <td><input type="text" name="sub_product_name"
                                                    placeholder="Ex: Arpico Electric Rice Cooker" required
                                                    value="<?php echo $product['sub_product_name']; ?>">
                                            </td>
                                        </tr>
                                        <!-- <tr>
                                            <th>Brand</th>
                                            <td><input type="text" name="brand" placeholder="Ex: Arpico"></td>
                                        </tr> -->
                                        <tr>
                                            <th>Model Number</th>
                                            <td>
                                                <input type="text" name="model_number" placeholder="Ex: ARC-1234"
                                                    value="<?php echo $product['model_number']; ?>">
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Color</th>
                                            <td>
                                                <input type="text" name="color" placeholder="Ex: White + Silver"
                                                    value="<?php echo $product['color']; ?>">
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Material</th>
                                            <td><input type="text" name="material"
                                                    placeholder="Ex: Stainless Steel / Plastic"
                                                    value="<?php echo $product['material']; ?>">
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Capacity</th>
                                            <td><input type="text" name="capacity"
                                                    placeholder="Ex: 2.8 Liters / 5 kg / 12 Cups"
                                                    value="<?php echo $product['capacity']; ?>">
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Weight</th>
                                            <td>
                                                <input type="text" name="weight" placeholder="Ex: 3.2 kg"
                                                    value="<?php echo $product['weight']; ?>">
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Cord Length</th>
                                            <td>
                                                <input type="text" name="cord_length" placeholder="Ex: 1.2 meters"
                                                    value="<?php echo $product['cord_length']; ?>">
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Warranty</th>
                                            <td>
                                                <input type="text" name="warranty" placeholder="Ex: 1 Year / 2 Years"
                                                    value="<?php echo $product['warrenty']; ?>">
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Country of Origin</th>
                                            <td><input type="text" name="origin"
                                                    placeholder="Ex: Sri Lanka / China / Japan"
                                                    value="<?php echo $product['country']; ?>">
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Other Features</th>
                                            <td>
                                                <textarea name="features"
                                                    placeholder="Ex: Energy Saving, Anti-slip Feet, Easy to Clean"><?php echo $product['other_feature']; ?></textarea>
                                            </td>
                                        </tr>
                                        <!-- <tr>
                                            <th>Sale/Non Sale</th>
                                            <td>
                                                <select name="sale">
                                                    <option value="">-- Select --</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </td>
                                        </tr> -->
                                        <!-- <tr>
                                            <th>Offer/Non Offer</th>
                                            <td>
                                                <select name="offer">
                                                    <option value="">-- Select --</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </td>
                                        </tr> -->
                                        <tr>
                                            <th>Availability</th>
                                            <td>
                                                <select name="availability">
                                                    <option value="">-- Select --</option>
                                                    <option value="In Stock" <?php if ($product['available'] == 'In Stock')
                                                        echo 'selected'; ?>>In Stock</option>
                                                    <option value="Pre-order" <?php if ($product['available'] == 'Pre-order')
                                                        echo 'selected'; ?>>
                                                        Pre-order</option>
                                                    <option value="Out of Stock" <?php if ($product['available'] == 'Out of Stock')
                                                        echo 'selected'; ?>>Out of Stock</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Can Order ?</th>
                                            <td>
                                                <select name="can_order">
                                                    <option value="">-- Select --</option>
                                                    <option value="Yes" <?php if ($product['can_order'] == 'Yes')
                                                        echo 'selected'; ?>>Yes</option>
                                                    <option value="No" <?php if ($product['can_order'] == 'No')
                                                        echo 'selected'; ?>>No</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="add-form-button">
                                <button type="submit" name="update_product_btn"><i class="bi bi-pencil-square"
                                        style="color: rgb(255, 255, 255);"></i> Update
                                    Product</button>
                            </div>
                        </div>
                    </form>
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
        discountDisplay();
        adminLocation();
        homeLocation();
        selectOption();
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