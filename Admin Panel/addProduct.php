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
        <div class="add-product-dashbord">
            <div class="nav-bar-for-products">
                <ul>
                    <li><a href="dashboard.php">Dashborad</a></li>
                    <li><a href="staffList.php">Staff List</a></li>
                    <li><a href="promationAds.php">Promotion</a></li>
                    <li>Add Product</li>
                </ul>
            </div>
            <div class="add-product-heading">
                <h1><i class="bi bi-plus-square" style="color: rgb(255, 255, 255);"></i> New Product</h1>
            </div>
            <div class="add-dash-form-div">
                <div class="add-dash-form-contents">
                    <form class="form" action="../PHP/addProduct.php" enctype="multipart/form-data" method="POST">
                        <!-- Product Type -->
                        <div class="floating-label">
                            <select id="product-type" required name="product-type">
                                <option value="">-- Select Product Type --</option>
                                <option value="electronics">Electronics</option>
                                <option value="it">IT</option>
                                <option value="appliances">Appliances</option>
                                <option value="tvaudio">TV/Audio</option>
                                <option value="furniture">Furniture</option>
                                <option value="barnds">Brands</option>
                            </select>
                            <label for="product-type">Product Type :-</label>
                        </div>

                        <div class="floating-label" style="position: relative;">
                            <input type="text" id="product-name" placeholder="-- Select Product Name --"
                                autocomplete="off" readonly required name="product-name">
                            <!-- <label for="product-name">Product Name :-</label> -->
                            <div id="autocomplete-list" class="autocomplete-items"></div>
                        </div>


                        <div class="order-confirm-form floating-label">
                            <input id="product-code" type="text" required placeholder="" name="product-code">
                            <label for="product-code">Product Code :-</label>
                        </div>
                        <div class="order-confirm-form floating-label">
                            <input id="product-count" type="number" required placeholder="" name="product-count">
                            <label for="product-count">Product Count :-</label>
                        </div>
                        <div class="order-confirm-form floating-label">
                            <input id="product-cost" type="number" required placeholder="" name="product-cost">
                            <label for="product-cost">Product Cost (Purchase Price) :-</label>
                        </div>
                        <div class="order-confirm-form floating-label">
                            <input id="selling-price" type="number" required placeholder="" name="selling-price">
                            <label for="selling-price">Product Selling Price :-</label>
                        </div>
                        <div class="floating-label">
                            <select id="offer" required name="offer">
                                <option value="">-- Select Offer/Non-Offer --</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <label for="offer">Offer/Non-Offer :-</label>
                        </div>

                        <div class="order-confirm-form floating-label discount-section discount-box">
                            <input id="discount" type="number" placeholder="" name="discount">
                            <label for="discount">Discount % (Optional) :-</label>
                        </div>

                        <div class="order-confirm-form floating-label discount-section discount-box">
                            <input id="discount-price" type="number" name="discount-price" placeholder="" readonly>
                            <label for="discount-price">Discount Price (After Discount) :-</label>
                        </div>

                        <div class="floating-label discount-section discount-box">
                            <select id="sale" name="sale">
                                <option value="">-- Select Sale/Non-Sale --</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <label for="sale">Sale/Non-Sale :-</label>
                        </div>

                        <div class="order-confirm-form floating-label">
                            <input id="brand" type="text" required placeholder="" name="brand">
                            <label for="brand">Brand Name :-</label>
                        </div>

                        <!-- Product Images -->
                        <div class="order-confirm-form file-input-group">
                            <label for="image1">Product Image 1 :-</label>
                            <input type="file" id="image1" required name="image1">
                        </div>
                        <div class="order-confirm-form file-input-group">
                            <label for="image2">Product Image 2 :-</label>
                            <input type="file" id="image2" name="image2">
                        </div>
                        <div class="order-confirm-form file-input-group">
                            <label for="image3">Product Image 3 :-</label>
                            <input type="file" id="image3" name="image3">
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
                                                    placeholder="Ex: Arpico Electric Rice Cooker" required></td>
                                        </tr>
                                        <!-- <tr>
                                            <th>Brand</th>
                                            <td><input type="text" name="brand" placeholder="Ex: Arpico"></td>
                                        </tr> -->
                                        <tr>
                                            <th>Model Number</th>
                                            <td><input type="text" name="model_number" placeholder="Ex: ARC-1234"></td>
                                        </tr>
                                        <tr>
                                            <th>Color</th>
                                            <td><input type="text" name="color" placeholder="Ex: White + Silver"></td>
                                        </tr>
                                        <tr>
                                            <th>Material</th>
                                            <td><input type="text" name="material"
                                                    placeholder="Ex: Stainless Steel / Plastic"></td>
                                        </tr>
                                        <tr>
                                            <th>Capacity</th>
                                            <td><input type="text" name="capacity"
                                                    placeholder="Ex: 2.8 Liters / 5 kg / 12 Cups"></td>
                                        </tr>
                                        <tr>
                                            <th>Weight</th>
                                            <td><input type="text" name="weight" placeholder="Ex: 3.2 kg"></td>
                                        </tr>
                                        <tr>
                                            <th>Cord Length</th>
                                            <td><input type="text" name="cord_length" placeholder="Ex: 1.2 meters"></td>
                                        </tr>
                                        <tr>
                                            <th>Warranty</th>
                                            <td><input type="text" name="warranty" placeholder="Ex: 1 Year / 2 Years">
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Country of Origin</th>
                                            <td><input type="text" name="origin"
                                                    placeholder="Ex: Sri Lanka / China / Japan"></td>
                                        </tr>
                                        <tr>
                                            <th>Other Features</th>
                                            <td><textarea name="features"
                                                    placeholder="Ex: Energy Saving, Anti-slip Feet, Easy to Clean"></textarea>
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
                                                    <option value="In Stock">In Stock</option>
                                                    <option value="Pre-order">Pre-order</option>
                                                    <option value="Out of Stock">Out of Stock</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Can Order ?</th>
                                            <td>
                                                <select name="can_order">
                                                    <option value="">-- Select --</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="add-form-button">
                                <button name="product-add" type="submit"><i class="bi bi-plus-square"
                                        style="color: rgb(255, 255, 255);"></i> Add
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
        homeLocation();
        selectOption();
        popupStaff();
        teamMSlider();
        aosInit();
        scrollWindow();
        lightsliderOption();
        vedioScrollAutoOf();
        searchFilterWindow();
        initAdminMiniNavbar();
    </script>
</body>

</html>