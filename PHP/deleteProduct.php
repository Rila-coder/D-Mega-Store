<?php
$server_name = "localhost";
$user_name   = "root";
$password    = "";
$db_name     = "d_mega_store";

$conn = mysqli_connect($server_name, $user_name, $password, $db_name);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);

    // Fetch images
    $query = "SELECT product_img1, product_img2, product_img3 FROM product_details WHERE id='$product_id'";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
        $target_dir = __DIR__ . '/upload/'; // adjust if needed

        foreach (['product_img1','product_img2','product_img3'] as $img) {
            if (!empty($product[$img]) && file_exists($target_dir . $product[$img])) {
                unlink($target_dir . $product[$img]);
            }
        }
    }

    // Delete product
    $delete_sql = "DELETE FROM product_details WHERE id='$product_id'";
    if (mysqli_query($conn, $delete_sql)) {
        header("Location: ../Admin Panel/dashboard.php?status=deleted");
        exit();
    } else {
        echo "Error deleting product: " . mysqli_error($conn);
    }
} else {
    echo "No product ID specified.";
}
?>
