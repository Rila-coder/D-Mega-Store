<?php
$server_name = "localhost";
$user_name   = "root";
$password    = "";
$db_name     = "d_mega_store";
$conn = new mysqli($server_name, $user_name, $password, $db_name);

if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// -------------------- HOME PAGE SEARCH --------------------
if (isset($_GET['q'])) {
    $q = $conn->real_escape_string($_GET['q']);

    $sql = "SELECT * FROM product_details 
            WHERE product_name LIKE '%$q%' 
               OR sub_product_name LIKE '%$q%' 
               OR product_type LIKE '%$q%'
            LIMIT 6";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '
            <div class="search-products-item">
                <div class="search-item-img">
                    <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                        <img src="./PHP/upload/' . $row['product_img1'] . '" alt="">
                    </a>
                </div>
                <div class="search-product-item-short">
                    <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                        <h3 class="search-product-item-type">' . ucfirst($row['product_type']) . '</h3>
                    </a>
                    <a href="ProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                        <h3 class="search-product-item-name">' . $row['sub_product_name'] . '</h3>
                    </a>
                </div>
            </div>';
        }
    } else {
        echo "<p>No products found</p>";
    }
    exit;
}

// // -------------------- SUMMARY TABLE (availablesummary) --------------------
// if (isset($_GET['summary_table'])) {
//     $limit = 10;
//     $page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
//     if ($page < 1) $page = 1;
//     $offset = ($page - 1) * $limit;

//     $search = isset($_GET['product_code']) ? $conn->real_escape_string($_GET['product_code']) : "";

//     // Count total
//     $total_sql = "SELECT COUNT(*) AS total FROM product_details WHERE available='In Stock'";
//     if ($search !== "") {
//         $total_sql .= " AND product_code LIKE '%$search%'";
//     }
//     $total_result = $conn->query($total_sql);
//     $total_row = $total_result->fetch_assoc();
//     $total_products = $total_row['total'];
//     $total_pages = ceil($total_products / $limit);

//     // Get records
//     $sql = "SELECT * FROM product_details WHERE available='In Stock'";
//     if ($search !== "") {
//         $sql .= " AND product_code LIKE '%$search%'";
//     }
//     $sql .= " LIMIT $offset,$limit";
//     $result = $conn->query($sql);

//     echo '<div class="summary-list-items"><div class="summary-item">';
//     echo '<table id="incomeTable"><thead>
//             <tr>
//                 <td>No</td>
//                 <td>Product Name</td>
//                 <td>Unit Count</td>
//                 <td>Product Code</td>
//                 <td>Entry Date</td>
//                 <td>Status</td>
//             </tr>
//           </thead><tbody>';

//     $count = $offset + 1;
//     if ($result && $result->num_rows > 0) {
//         while ($row = $result->fetch_assoc()) {
//             echo "<tr>
//                     <td>".$count."</td>
//                     <td>".$row['sub_product_name']."</td>
//                     <td>".$row['product_count']."</td>
//                     <td class='underSpecefic' style='font-weight:bold;'>
//                         <a href='DashProductDetails.php?id=" . $row['id'] . "' style='text-decoration:none; color:inherit;'>".$row['product_code']."</a>
//                     </td>
//                     <td>".$row['create_at']."</td>
//                     <td>".$row['available']."</td>
//                   </tr>";
//             $count++;
//         }
//     }
//     echo '</tbody></table>';

//     // Pagination
//     echo '<div class="pagination">';
//     if ($page > 1) {
//         echo '<a href="?summary_table=1&page='.($page-1);
//         if ($search !== "") echo "&product_code=".urlencode($search);
//         echo '">&laquo; Prev</a>';
//     }
//     for ($i = 1; $i <= $total_pages; $i++) {
//         echo '<a href="?summary_table=1&page='.$i;
//         if ($search !== "") echo "&product_code=".urlencode($search);
//         echo '" style="'.($i==$page?'font-weight:bold;color:red;':'').'">'.$i.'</a>';
//     }
//     if ($page < $total_pages) {
//         echo '<a href="?summary_table=1&page='.($page+1);
//         if ($search !== "") echo "&product_code=".urlencode($search);
//         echo '">Next &raquo;</a>';
//     }
//     echo '</div>';

//     echo '</div></div>';
//     exit;
// }


// // -------------------- ADMIN DASHBOARD SEARCH + PAGINATION --------------------
// $limit = 9;
// $page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
// if ($page < 1) $page = 1;
// $offset = ($page - 1) * $limit;

// $search = isset($_GET['product_code']) ? $conn->real_escape_string($_GET['product_code']) : "";

// // Count total products
// $total_sql = "SELECT COUNT(*) AS total FROM product_details WHERE 1";
// if ($search !== "") { 
//     $total_sql .= " AND product_code LIKE '%$search%'"; 
// }
// $total_result = mysqli_query($conn, $total_sql);
// $total_row = mysqli_fetch_assoc($total_result);
// $total_products = $total_row['total'];
// $total_pages = ceil($total_products / $limit);

// // Get products
// $sql = "SELECT * FROM product_details WHERE 1";
// if ($search !== "") { 
//     $sql .= " AND product_code LIKE '%$search%'"; 
// }
// $sql .= " LIMIT $offset, $limit";
// $result = mysqli_query($conn, $sql);

// // Output products
// echo '<div id="productsContainerDash">';
// echo '<div class="admin-dash-products">';
// if ($result && mysqli_num_rows($result) > 0) {
//     while ($row = mysqli_fetch_assoc($result)) {
//         echo '
//         <div class="dash-product-item">
//             <div class="trash-dash-pro"><i class="bi bi-trash-fill"></i></div>
//             <div class="update-dash-pro"><i class="bi bi-pencil-square"></i></div>
//             <div class="dash-product-img">
//                 <img src="../PHP/upload/'.$row['product_img1'].'" alt="">
//             </div>
//             <div class="dash-names-details">
//                 <div class="dash-pro-id-number"><h3>'.$row['id'].'</h3></div>
//                 <div class="dash-product-code"><a href="DashProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;"><h3>'.$row['product_code'].'</h3></a></div>
//                 <div class="dash-product-name"><h3>'.$row['product_name'].'</h3></div>
//             </div>
//         </div>';
//     }
// } else {
//     echo '<p style="padding:10px;">No products found.</p>';
// }
// echo '</div>';

// // Output pagination
// echo '<div class="pagination" style="margin-top:20px; display:flex; justify-content:center; align-items:center;">';
// if ($page > 1) {
//     echo '<a href="?page='.($page-1);
//     if($search !== "") echo "&product_code=".urlencode($search);
//     echo '">&laquo; Prev</a>';
// }
// for ($i = 1; $i <= $total_pages; $i++) {
//     echo '<a href="?page='.$i;
//     if($search !== "") echo "&product_code=".urlencode($search);
//     echo '" style="'.($i==$page?'font-weight:bold;color:red;':'').'">'.$i.'</a>';
// }
// if ($page < $total_pages) {
//     echo '<a href="?page='.($page+1);
//     if($search !== "") echo "&product_code=".urlencode($search);
//     echo '">Next &raquo;</a>';
// }
// echo '</div>';
// echo '</div>';
// ?>
