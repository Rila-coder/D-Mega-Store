<?php
include ('db.php');

if (isset($_POST['product-add'])) {
    function generateUniqueFilename($originalName) {
        $extension = pathinfo($originalName, PATHINFO_EXTENSION); 
        $uniqueName = time() . '_' . rand(1000, 9999) . '.' . $extension;
        return $uniqueName;
    }

    // Upload images
    $img1 = generateUniqueFilename($_FILES['image1']['name']);
    $img2 = generateUniqueFilename($_FILES['image2']['name']);
    $img3 = generateUniqueFilename($_FILES['image3']['name']);

    $target_dir = "./upload/";
    move_uploaded_file($_FILES['image1']['tmp_name'], $target_dir . $img1);
    move_uploaded_file($_FILES['image2']['tmp_name'], $target_dir . $img2);
    move_uploaded_file($_FILES['image3']['tmp_name'], $target_dir . $img3);

    // Product details from form
    $product_type   = $_POST['product-type'];
    $product_name   = $_POST['product-name'];
    $product_code   = $_POST['product-code'];
    $product_count   = $_POST['product-count'];
    $product_cost   = $_POST['product-cost'];
    $selling_price  = $_POST['selling-price'];
    $discount_percentage = $_POST['discount'];
    $discounnt_after_price = $_POST['discount-price'];
    $brand          = $_POST['brand'];
    $sub_product_name = $_POST['sub_product_name'];
    $model_number   = $_POST['model_number'];
    $color          = $_POST['color'];
    $material       = $_POST['material'];
    $capacity       = $_POST['capacity'];
    $weight         = $_POST['weight'];
    $cord_length    = $_POST['cord_length'];
    $warranty       = $_POST['warranty'];
    $country         = $_POST['origin'];
    $features       = $_POST['features'];
    $sale           = $_POST['sale'];
    $offer          = $_POST['offer'];
    $available      = $_POST['availability'];
    $can_order      = $_POST['can_order'];

    // Insert query (only valid columns)
    $sql = "INSERT INTO product_details
    (
        product_type, product_name, product_code, product_count,
        purchase_price, selling_price, discount_percentage, discounnt_after_price,
        brand_name, product_img1, product_img2, product_img3, sub_product_name, 
        model_number, color, material, capacity, weight, cord_length,
        warrenty, country, other_feature, sale, offer, available, can_order
    ) VALUES (
        '$product_type', '$product_name', '$product_code', '$product_count',
        '$product_cost', '$selling_price', '$discount_percentage', '$discounnt_after_price',
        '$brand', '$img1', '$img2', '$img3', '$sub_product_name',
        '$model_number', '$color', '$material', '$capacity', '$weight', '$cord_length',
        '$warranty', '$country', '$features', '$sale', '$offer', '$available', '$can_order'
    )";


    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('Product Details Added'); window.location.href = '../Admin Panel/dashboard.php';</script>";
    } else {
        echo "<script>alert('Error adding product details: " . mysqli_error($conn) . "'); window.location.href = '../Admin Panel/addProduct.php';</script>";
    }
}
?>
