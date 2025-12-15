<?php
ob_start();
// session_start();
require_once 'admin_auth.php';

/* -------------------- DB CONNECTION -------------------- */
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "d_mega_store";

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die("Database connection failed: " . $mysqli->connect_error);
}

// Include db.php for reorder functionality
include("../PHP/db.php");

// Handle reorder form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_reorder'])) {
    $id = (int) $_POST['product_id'];
    $reorderCount = (int) $_POST['reorder_count'];

    $res = $conn->query("SELECT product_count FROM product_details WHERE id = $id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $newCount = $row['product_count'] + $reorderCount;

        $update = $conn->query("UPDATE product_details SET product_count = $newCount WHERE id = $id");
        if ($update) {
            header("Location: " . $_SERVER['PHP_SELF'] . "?status=updated");
            exit;
        } else {
            header("Location: " . $_SERVER['PHP_SELF'] . "?status=error");
            exit;
        }
    }
}

/* -------------------- NEW HELPER FUNCTIONS -------------------- */

// Get Monthly Sales Summary
function get_monthly_sales_summary($db, $month_year = null)
{
    if ($month_year === null) {
        $month_year = date('Y-m');
    }

    $sql = "SELECT 
                COUNT(*) as total_transactions,
                COALESCE(SUM(total_amount), 0) as total_sales,
                COALESCE(AVG(total_amount), 0) as average_sale
            FROM sales 
            WHERE status = 'completed' 
            AND DATE_FORMAT(sale_date, '%Y-%m') = ?";

    $stmt = $db->prepare($sql);
    $stmt->bind_param("s", $month_year);
    $stmt->execute();
    $result = $stmt->get_result();
    $summary = $result->fetch_assoc();
    $stmt->close();

    return $summary ?: ['total_transactions' => 0, 'total_sales' => 0, 'average_sale' => 0];
}

// Get Income Summary (from sold products)
function get_income_summary($db, $start_date = null, $end_date = null)
{
    if ($start_date === null) {
        $start_date = date('Y-m-01'); // First day of current month
    }
    if ($end_date === null) {
        $end_date = date('Y-m-t'); // Last day of current month
    }

    $sql = "SELECT 
                DATE(s.sold_date) as sale_date,
                COUNT(*) as transaction_count,
                SUM(s.quantity) as total_quantity,
                SUM(s.total_price) as total_income
            FROM sold s
            WHERE s.sold_date BETWEEN ? AND ?
            GROUP BY DATE(s.sold_date)
            ORDER BY sale_date DESC
            LIMIT 30";

    $stmt = $db->prepare($sql);
    $stmt->bind_param("ss", $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $income_data = [];

    while ($row = $result->fetch_assoc()) {
        $income_data[] = $row;
    }
    $stmt->close();

    return $income_data;
}

// Get Cost Summary (from expenses and product purchases)
function get_cost_summary($db, $start_date = null, $end_date = null)
{
    if ($start_date === null) {
        $start_date = date('Y-m-01');
    }
    if ($end_date === null) {
        $end_date = date('Y-m-t');
    }

    // Get expenses from expenses table
    $sql = "SELECT 
                id,
                expense_date,
                expense_type,
                description,
                amount
            FROM expenses 
            WHERE expense_date BETWEEN ? AND ?
            ORDER BY expense_date DESC";

    $stmt = $db->prepare($sql);
    $stmt->bind_param("ss", $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $cost_data = [];

    while ($row = $result->fetch_assoc()) {
        $cost_data[] = $row;
    }
    $stmt->close();

    return $cost_data;
}

// Get Profit Summary
function get_profit_summary($db, $start_date = null, $end_date = null)
{
    if ($start_date === null) {
        $start_date = date('Y-m-01');
    }
    if ($end_date === null) {
        $end_date = date('Y-m-t');
    }

    $sql = "SELECT 
                DATE(s.sold_date) as sale_date,
                SUM(s.total_price) as total_income,
                (SELECT COALESCE(SUM(amount), 0) 
                 FROM expenses 
                 WHERE expense_date = DATE(s.sold_date)) as total_cost,
                (SUM(s.total_price) - (SELECT COALESCE(SUM(amount), 0) 
                                      FROM expenses 
                                      WHERE expense_date = DATE(s.sold_date))) as profit
            FROM sold s
            WHERE s.sold_date BETWEEN ? AND ?
            GROUP BY DATE(s.sold_date)
            ORDER BY sale_date DESC
            LIMIT 30";

    $stmt = $db->prepare($sql);
    $stmt->bind_param("ss", $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $profit_data = [];

    while ($row = $result->fetch_assoc()) {
        $profit_data[] = $row;
    }
    $stmt->close();

    return $profit_data;
}

/* -------------------- HELPER FUNCTIONS -------------------- */
function recalc_sale_total($db, $sale_id)
{
    $sum = 0.0;
    $sql = "SELECT COALESCE(SUM(total_price),0) AS s FROM sale_items WHERE sale_id=?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $sale_id);
    $stmt->execute();
    $stmt->bind_result($sum);
    $stmt->fetch();
    $stmt->close();

    $sql = "UPDATE sales SET total_amount=? WHERE sale_id=?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("di", $sum, $sale_id);
    $stmt->execute();
    $stmt->close();

    return (float) $sum;
}

function get_current_sale_id()
{
    return isset($_SESSION['current_sale_id']) ? (int) $_SESSION['current_sale_id'] : null;
}

function set_current_sale_id($sale_id)
{
    if ($sale_id === null) {
        unset($_SESSION['current_sale_id']);
    } else {
        $_SESSION['current_sale_id'] = $sale_id;
    }
}

function get_daily_sales_summary($db, $date = null)
{
    if ($date === null) {
        $date = date('Y-m-d');
    }

    // First, let's debug what sales we have
    $debug_sql = "SELECT sale_id, DATE(sale_date) as sale_date, total_amount, status 
                  FROM sales 
                  WHERE DATE(sale_date) = ?";
    $debug_stmt = $db->prepare($debug_sql);
    $debug_stmt->bind_param("s", $date);
    $debug_stmt->execute();
    $debug_result = $debug_stmt->get_result();

    $today_sales = [];
    $total_amount = 0;
    $count = 0;

    while ($row = $debug_result->fetch_assoc()) {
        $today_sales[] = $row;
        if ($row['status'] === 'completed') {
            $total_amount += $row['total_amount'];
            $count++;
        }
    }
    $debug_stmt->close();

    // If we found sales for today, use them
    if ($count > 0) {
        $average = $total_amount / $count;
        return [
            'total_transactions' => $count,
            'total_sales' => $total_amount,
            'average_sale' => $average
        ];
    }

    // If no sales for today, check if we have any completed sales at all
    $fallback_sql = "SELECT COUNT(*) as total_transactions, 
                            COALESCE(SUM(total_amount), 0) as total_sales,
                            COALESCE(AVG(total_amount), 0) as average_sale
                     FROM sales 
                     WHERE status = 'completed'";

    $fallback_result = $db->query($fallback_sql);
    $fallback_summary = $fallback_result->fetch_assoc();

    return $fallback_summary ?: ['total_transactions' => 0, 'total_sales' => 0, 'average_sale' => 0];
}

// Handle AJAX requests for pagination and search
if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
    header('Content-Type: text/html');

    // Product List Pagination
    if (isset($_GET['page']) && !isset($_GET['summary_table']) && !isset($_GET['discount_table']) && !isset($_GET['user_table']) && !isset($_GET['feedback_table']) && !isset($_GET['enquiry_table']) && !isset($_GET['subscription_table'])) {
        $server_name = "localhost";
        $user_name = "root";
        $password = "";
        $db_name = "d_mega_store";
        $conn = new mysqli($server_name, $user_name, $password, $db_name);

        $limit = 9;
        $page = (int) $_GET['page'];
        $offset = ($page - 1) * $limit;
        $search = isset($_GET['product_code']) ? $conn->real_escape_string($_GET['product_code']) : "";

        $sql = "SELECT * FROM product_details";
        if ($search !== "") {
            $sql .= " WHERE product_code LIKE '%$search%'";
        }
        $sql .= " LIMIT $offset, $limit";
        $result = mysqli_query($conn, $sql);

        // Count total for pagination
        $total_sql = "SELECT COUNT(*) AS total FROM product_details";
        if ($search !== "") {
            $total_sql .= " WHERE product_code LIKE '%$search%'";
        }
        $total_result = mysqli_query($conn, $total_sql);
        $total_row = mysqli_fetch_assoc($total_result);
        $total_products = $total_row['total'];
        $total_pages = ceil($total_products / $limit);
        ?>

        <div class="admin-dash-products">
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '
                        <div class="dash-product-item">
                            <div class="trash-dash-pro">
                                <a href="../PHP/deleteProduct.php?id=' . $row['id'] . '" onclick="return confirm(\'Are you sure you want to delete this product?\');" style="text-decoration:none; color:inherit;">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </div>
                            <div class="update-dash-pro">
                                <a href="updateProduct.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </div>
                            <div class="dash-product-img">
                                <img src="../PHP/upload/' . $row['product_img1'] . '" alt="">
                            </div>
                            <div class="dash-names-details">
                                <div class="dash-pro-id-number">
                                    <h3>' . $row['id'] . '</h3>
                                </div>
                                <div class="dash-product-code">
                                    <a href="DashProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                        <h3>' . $row['product_code'] . '</h3>
                                    </a>
                                </div>
                                <div class="dash-product-name">
                                    <h3>' . $row['product_name'] . '</h3>
                                </div>
                            </div>
                        </div>
                    ';
                }
            } else {
                echo '<p style="text-align:center; color:red; grid-column:1/-1;">No products found</p>';
            }
            ?>
        </div>

        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="#" data-page="<?php echo $page - 1; ?>">&laquo; Prev</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="#" data-page="<?php echo $i; ?>" style="<?php echo ($i == $page) ? 'font-weight:bold;color:red;' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            <?php if ($page < $total_pages): ?>
                <a href="#" data-page="<?php echo $page + 1; ?>">Next &raquo;</a>
            <?php endif; ?>
        </div>

        <?php
        exit;
    }

    // Available Products Summary Pagination with Search - COMPLETE VERSION
    if (isset($_GET['summary_table'])) {
        $server_name = "localhost";
        $user_name = "root";
        $password = "";
        $db_name = "d_mega_store";
        $conn = new mysqli($server_name, $user_name, $password, $db_name);

        $limit = 10;
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        if ($page < 1)
            $page = 1;
        $offset = ($page - 1) * $limit;

        // Get search term
        $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : "";

        // Build SQL query
        $sql = "SELECT * FROM product_details WHERE available = 'In Stock'";
        if (!empty($search)) {
            $sql .= " AND (product_code LIKE '%$search%' OR product_name LIKE '%$search%')";
        }
        $sql .= " LIMIT $offset, $limit";
        $result = mysqli_query($conn, $sql);

        // Total count for pagination
        $total_sql = "SELECT COUNT(*) AS total FROM product_details WHERE available = 'In Stock'";
        if (!empty($search)) {
            $total_sql .= " AND (product_code LIKE '%$search%' OR product_name LIKE '%$search%')";
        }
        $total_result = mysqli_query($conn, $total_sql);
        $total_row = mysqli_fetch_assoc($total_result);
        $total_products = $total_row['total'];
        $total_pages = ceil($total_products / $limit);

        $count = $offset + 1;
        ?>

        <!-- SEARCH BAR -->
        <div class="admin-product-search">
            <input type="text" id="summaryTablesearch" placeholder="Search by Product Code or Name"
                value="<?php echo htmlspecialchars($search); ?>">
            <i class="bi bi-search" id="availableSearchBtn"></i>
        </div>

        <!-- TABLE CONTENT -->
        <div class="summary-list-items">
            <div class="summary-item">
                <table id="incomeTable">
                    <thead>
                        <tr>
                            <td>No</td>
                            <td>Product Name</td>
                            <td>Unit Count</td>
                            <td>Product Code</td>
                            <td>Entry Date</td>
                            <td>Status</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '
                                <tr>
                                    <td>' . $count . '</td>
                                    <td>' . $row['product_name'] . '</td>
                                    <td>' . $row['product_count'] . '</td>
                                    <td class="underSpecefic"><a href="DashProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;" class="underSpecefic">' . $row['product_code'] . '</a></td>
                                    <td>' . $row['create_at'] . '</td>
                                    <td>' . $row['available'] . '</td>
                                </tr>
                            ';
                                $count++;
                            }
                        } else {
                            echo '
                            <tr>
                                <td colspan="6" style="text-align:center; padding:10px; color:red;">
                                    No Products Found
                                </td>
                            </tr>
                        ';
                        }
                        ?>
                    </tbody>
                </table>

                <!-- PAGINATION -->
                <?php if ($total_pages > 0): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="#" class="page-link" data-page="<?php echo $page - 1; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">&laquo; Prev</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="#" class="page-link <?php echo ($i == $page) ? 'active' : ''; ?>" data-page="<?php echo $i; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="#" class="page-link" data-page="<?php echo $page + 1; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">Next &raquo;</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php
        exit;
    }

    // Discount Products Pagination with Search - COMPLETE VERSION
    if (isset($_GET['discount_table'])) {
        $server_name = "localhost";
        $user_name = "root";
        $password = "";
        $db_name = "d_mega_store";
        $conn = new mysqli($server_name, $user_name, $password, $db_name);

        $limit = 10;
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        if ($page < 1)
            $page = 1;
        $offset = ($page - 1) * $limit;

        // Get search term
        $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : "";

        $sql = "SELECT * FROM product_details WHERE discount_percentage != '' AND discount_percentage != '0'";
        if (!empty($search)) {
            $sql .= " AND (product_code LIKE '%$search%' OR product_name LIKE '%$search%')";
        }
        $sql .= " LIMIT $offset, $limit";
        $result = mysqli_query($conn, $sql);

        // Total count for pagination
        $total_sql = "SELECT COUNT(*) AS total FROM product_details WHERE discount_percentage != '' AND discount_percentage != '0'";
        if (!empty($search)) {
            $total_sql .= " AND (product_code LIKE '%$search%' OR product_name LIKE '%$search%')";
        }
        $total_result = mysqli_query($conn, $total_sql);
        $total_row = mysqli_fetch_assoc($total_result);
        $total_products = $total_row['total'];
        $total_pages = ceil($total_products / $limit);

        $count = $offset + 1;
        ?>

        <!-- SEARCH BAR -->
        <div class="admin-product-search">
            <input type="text" id="discountSearchInput" placeholder="Search by Product Code or Name"
                value="<?php echo htmlspecialchars($search); ?>">
            <i class="bi bi-search" id="discountSearchBtn"></i>
        </div>

        <!-- TABLE CONTENT -->
        <div class="summary-list-items">
            <div class="summary-item">
                <table id="incomeTable">
                    <thead>
                        <tr>
                            <td>No</td>
                            <td>Product Name</td>
                            <td>Unit Count</td>
                            <td>Product Code</td>
                            <td>Unit Price</td>
                            <td>Selling Price</td>
                            <td>Discount</td>
                            <td>Discount Price</td>
                            <td>After price</td>
                            <td>Offer/Non</td>
                            <td>Sale/Non</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $diff = $row['selling_price'] - $row['discounnt_after_price'];
                                echo '
                                <tr>
                                    <td>' . $count . '</td>
                                    <td>' . $row['product_name'] . '</td>
                                    <td>' . $row['product_count'] . '</td>
                                    <td class="underSpecefic"><a href="DashProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;" class="underSpecefic">' . $row['product_code'] . '</a></td>
                                    <td>' . $row['purchase_price'] . '.00</td>
                                    <td>' . $row['selling_price'] . '.00</td>
                                    <td>' . $row['discount_percentage'] . '%</td>
                                    <td>' . $diff . '.00</td>
                                    <td>' . $row['discounnt_after_price'] . '.00</td>
                                    <td>' . $row['offer'] . '</td>
                                    <td>' . $row['sale'] . '</td>
                                </tr>
                            ';
                                $count++;
                            }
                        } else {
                            echo '
                            <tr>
                                <td colspan="11" style="text-align:center; padding:10px; color:red;">
                                    No Products Found
                                </td>
                            </tr>
                        ';
                        }
                        ?>
                    </tbody>
                </table>

                <!-- PAGINATION -->
                <?php if ($total_pages > 0): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="#" class="page-link" data-page="<?php echo $page - 1; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">&laquo; Prev</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="#" class="page-link <?php echo ($i == $page) ? 'active' : ''; ?>" data-page="<?php echo $i; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="#" class="page-link" data-page="<?php echo $page + 1; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">Next &raquo;</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php
        exit;
    }

    // USER DETAILS AJAX HANDLER - ADD THIS SECTION
    if (isset($_GET['user_table'])) {
        $server_name = "localhost";
        $user_name = "root";
        $password = "";
        $db_name = "d_mega_store";
        $conn = new mysqli($server_name, $user_name, $password, $db_name);

        $limit = 10;
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        if ($page < 1)
            $page = 1;
        $offset = ($page - 1) * $limit;

        // Get search term
        $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : "";

        // Build SQL query
        $sql = "SELECT * FROM register WHERE 1=1";
        if (!empty($search)) {
            $sql .= " AND (name LIKE '%$search%' OR email LIKE '%$search%')";
        }
        $sql .= " ORDER BY id DESC LIMIT $offset, $limit";
        $result = mysqli_query($conn, $sql);

        // Total count for pagination
        $total_sql = "SELECT COUNT(*) AS total FROM register WHERE 1=1";
        if (!empty($search)) {
            $total_sql .= " AND (name LIKE '%$search%' OR email LIKE '%$search%')";
        }
        $total_result = mysqli_query($conn, $total_sql);
        $total_row = mysqli_fetch_assoc($total_result);
        $total_users = $total_row['total'];
        $total_pages = ceil($total_users / $limit);

        $count = $offset + 1;
        ?>

        <!-- USER DETAILS CONTENT -->
        <div class="summary-list-items">
            <h2 style="text-align:center; margin:10px 0;">Customer Details</h2>

            <!-- SEARCH BAR -->
            <div class="admin-product-search">
                <input type="text" id="userSearchInput" placeholder="Search by Name or Email"
                    value="<?php echo htmlspecialchars($search); ?>">
                <i class="bi bi-search" id="userSearchBtn"></i>
            </div>

            <div class="summary-item">
                <table id="userTable" style="width:100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa;">
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>No</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Name</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Email</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Phone</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Login Type</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Registration Date</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Action</strong></td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '
                                <tr>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . $count . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . htmlspecialchars($row['name']) . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . htmlspecialchars($row['email']) . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . (htmlspecialchars($row['phone'] ?? 'N/A')) . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . htmlspecialchars($row['login_type']) . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . ($row['created_at'] ?? 'N/A') . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">
                                        <button class="remove-btn btn btn-danger remove-user-btn" 
                                                data-user-id="' . $row['id'] . '">
                                            Remove
                                        </button>
                                    </td>
                                </tr>
                                ';
                                $count++;
                            }
                        } else {
                            echo '
                            <tr>
                                <td colspan="7" style="text-align:center; padding:20px; color:red;">
                                    No Users Found
                                </td>
                            </tr>
                            ';
                        }
                        ?>
                    </tbody>
                </table>

                <!-- PAGINATION -->
                <?php if ($total_pages > 0): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="#" class="page-link" data-page="<?php echo $page - 1; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">&laquo; Prev</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="#" class="page-link <?php echo ($i == $page) ? 'active' : ''; ?>" data-page="<?php echo $i; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="#" class="page-link" data-page="<?php echo $page + 1; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">Next &raquo;</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php
        exit;
    }

    // FEEDBACK TABLE AJAX HANDLER
    if (isset($_GET['feedback_table'])) {
        $server_name = "localhost";
        $user_name = "root";
        $password = "";
        $db_name = "d_mega_store";
        $conn = new mysqli($server_name, $user_name, $password, $db_name);

        $limit = 10;
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        if ($page < 1)
            $page = 1;
        $offset = ($page - 1) * $limit;

        // Get search term
        $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : "";

        // Build SQL query
        $sql = "SELECT * FROM feedback WHERE 1=1";
        if (!empty($search)) {
            $sql .= " AND (name LIKE '%$search%' OR phone LIKE '%$search%' OR feedback LIKE '%$search%')";
        }
        $sql .= " ORDER BY submitted_at DESC LIMIT $offset, $limit";
        $result = mysqli_query($conn, $sql);

        // Total count for pagination
        $total_sql = "SELECT COUNT(*) AS total FROM feedback WHERE 1=1";
        if (!empty($search)) {
            $total_sql .= " AND (name LIKE '%$search%' OR phone LIKE '%$search%' OR feedback LIKE '%$search%')";
        }
        $total_result = mysqli_query($conn, $total_sql);
        $total_row = mysqli_fetch_assoc($total_result);
        $total_feedbacks = $total_row['total'];
        $total_pages = ceil($total_feedbacks / $limit);

        $count = $offset + 1;
        ?>

        <!-- FEEDBACK DETAILS CONTENT -->
        <div class="summary-list-items">
            <h2 style="text-align:center; margin:10px 0;">User Feedbacks</h2>

            <!-- SEARCH BAR -->
            <div class="admin-product-search">
                <input type="text" id="feedbackSearchInput" placeholder="Search by Name, Phone or Feedback"
                    value="<?php echo htmlspecialchars($search); ?>">
                <i class="bi bi-search" id="feedbackSearchBtn"></i>
            </div>

            <div class="summary-item">
                <table id="feedbackTable" style="width:100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa;">
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>No</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Name</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Phone Number</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Feedback</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Submitted At</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Action</strong></td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '
                                <tr>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . $count . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . htmlspecialchars($row['name']) . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . htmlspecialchars($row['phone']) . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . htmlspecialchars(substr($row['feedback'], 0, 100)) . (strlen($row['feedback']) > 100 ? '...' : '') . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . date('Y-m-d H:i', strtotime($row['submitted_at'])) . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">
                                        <button class="remove-btn btn btn-danger remove-feedback-btn" 
                                                data-feedback-id="' . $row['id'] . '">
                                            Remove
                                        </button>
                                    </td>
                                </tr>
                                ';
                                $count++;
                            }
                        } else {
                            echo '
                            <tr>
                                <td colspan="6" style="text-align:center; padding:20px; color:red;">
                                    No Feedbacks Found
                                </td>
                            </tr>
                            ';
                        }
                        ?>
                    </tbody>
                </table>

                <!-- PAGINATION -->
                <?php if ($total_pages > 0): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="#" class="page-link" data-page="<?php echo $page - 1; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">&laquo; Prev</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="#" class="page-link <?php echo ($i == $page) ? 'active' : ''; ?>" data-page="<?php echo $i; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="#" class="page-link" data-page="<?php echo $page + 1; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">Next &raquo;</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php
        exit;
    }

    // ENQUIRY TABLE AJAX HANDLER
    if (isset($_GET['enquiry_table'])) {
        $server_name = "localhost";
        $user_name = "root";
        $password = "";
        $db_name = "d_mega_store";
        $conn = new mysqli($server_name, $user_name, $password, $db_name);

        $limit = 10;
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        if ($page < 1)
            $page = 1;
        $offset = ($page - 1) * $limit;

        // Get search term
        $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : "";

        // Build SQL query
        $sql = "SELECT * FROM enquiries WHERE 1=1";
        if (!empty($search)) {
            $sql .= " AND (name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%' OR message LIKE '%$search%')";
        }
        $sql .= " ORDER BY submitted_at DESC LIMIT $offset, $limit";
        $result = mysqli_query($conn, $sql);

        // Total count for pagination
        $total_sql = "SELECT COUNT(*) AS total FROM enquiries WHERE 1=1";
        if (!empty($search)) {
            $total_sql .= " AND (name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%' OR message LIKE '%$search%')";
        }
        $total_result = mysqli_query($conn, $total_sql);
        $total_row = mysqli_fetch_assoc($total_result);
        $total_enquiries = $total_row['total'];
        $total_pages = ceil($total_enquiries / $limit);

        $count = $offset + 1;
        ?>

        <!-- ENQUIRY DETAILS CONTENT -->
        <div class="summary-list-items">
            <h2 style="text-align:center; margin:10px 0;">User Enquiries</h2>

            <!-- SEARCH BAR -->
            <div class="admin-product-search">
                <input type="text" id="enquirySearchInput" placeholder="Search by Name, Email, Phone or Message"
                    value="<?php echo htmlspecialchars($search); ?>">
                <i class="bi bi-search" id="enquirySearchBtn"></i>
            </div>

            <div class="summary-item">
                <table id="enquiryTable" style="width:100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa;">
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>No</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Name</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Email</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Phone Number</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Message</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Submitted At</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Action</strong></td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '
                                <tr>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . $count . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . htmlspecialchars($row['name']) . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . htmlspecialchars($row['email']) . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . htmlspecialchars($row['phone']) . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . htmlspecialchars(substr($row['message'], 0, 100)) . (strlen($row['message']) > 100 ? '...' : '') . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . date('Y-m-d H:i', strtotime($row['submitted_at'])) . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">
                                        <button class="remove-btn btn btn-danger remove-enquiry-btn" 
                                                data-enquiry-id="' . $row['id'] . '">
                                            Remove
                                        </button>
                                    </td>
                                </tr>
                                ';
                                $count++;
                            }
                        } else {
                            echo '
                            <tr>
                                <td colspan="7" style="text-align:center; padding:20px; color:red;">
                                    No Enquiries Found
                                </td>
                            </tr>
                            ';
                        }
                        ?>
                    </tbody>
                </table>

                <!-- PAGINATION -->
                <?php if ($total_pages > 0): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="#" class="page-link" data-page="<?php echo $page - 1; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">&laquo; Prev</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="#" class="page-link <?php echo ($i == $page) ? 'active' : ''; ?>" data-page="<?php echo $i; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="#" class="page-link" data-page="<?php echo $page + 1; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">Next &raquo;</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php
        exit;
    }

    // SUBSCRIPTION TABLE AJAX HANDLER - NEW SECTION
    if (isset($_GET['subscription_table'])) {
        $server_name = "localhost";
        $user_name = "root";
        $password = "";
        $db_name = "d_mega_store";
        $conn = new mysqli($server_name, $user_name, $password, $db_name);

        $limit = 10;
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        if ($page < 1)
            $page = 1;
        $offset = ($page - 1) * $limit;

        // Get search term
        $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : "";

        // Build SQL query
        $sql = "SELECT * FROM subscriptions WHERE 1=1";
        if (!empty($search)) {
            $sql .= " AND (email LIKE '%$search%' OR status LIKE '%$search%')";
        }
        $sql .= " ORDER BY subscribed_at DESC LIMIT $offset, $limit";
        $result = mysqli_query($conn, $sql);

        // Total count for pagination
        $total_sql = "SELECT COUNT(*) AS total FROM subscriptions WHERE 1=1";
        if (!empty($search)) {
            $total_sql .= " AND (email LIKE '%$search%' OR status LIKE '%$search%')";
        }
        $total_result = mysqli_query($conn, $total_sql);
        $total_row = mysqli_fetch_assoc($total_result);
        $total_subscriptions = $total_row['total'];
        $total_pages = ceil($total_subscriptions / $limit);

        $count = $offset + 1;
        ?>

        <!-- SUBSCRIPTION DETAILS CONTENT -->
        <div class="summary-list-items">
            <h2 style="text-align:center; margin:10px 0;">Email Subscriptions</h2>

            <!-- SEARCH BAR -->
            <div class="admin-product-search">
                <input type="text" id="subscriptionSearchInput" placeholder="Search by Email or Status"
                    value="<?php echo htmlspecialchars($search); ?>">
                <i class="bi bi-search" id="subscriptionSearchBtn"></i>
            </div>

            <div class="summary-item">
                <table id="subscriptionTable" style="width:100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa;">
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>No</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Email</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Status</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Subscribed At</strong></td>
                            <td style="padding:12px; border:1px solid #dee2e6;"><strong>Action</strong></td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $status_class = $row['status'] == 'active' ? 'status-active' : 'status-inactive';
                                echo '
                                <tr>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . $count . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . htmlspecialchars($row['email']) . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">
                                        <span class="status-badge ' . $status_class . '">' . ucfirst($row['status']) . '</span>
                                    </td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">' . date('Y-m-d H:i', strtotime($row['subscribed_at'])) . '</td>
                                    <td style="padding:12px; border:1px solid #dee2e6;">
                                        <button class="remove-btn btn btn-danger remove-subscription-btn" 
                                                data-subscription-id="' . $row['id'] . '"
                                                data-email="' . htmlspecialchars($row['email']) . '">
                                            Remove
                                        </button>
                                    </td>
                                </tr>
                                ';
                                $count++;
                            }
                        } else {
                            echo '
                            <tr>
                                <td colspan="5" style="text-align:center; padding:20px; color:red;">
                                    No Subscriptions Found
                                </td>
                            </tr>
                            ';
                        }
                        ?>
                    </tbody>
                </table>

                <!-- PAGINATION -->
                <?php if ($total_pages > 0): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="#" class="page-link" data-page="<?php echo $page - 1; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">&laquo; Prev</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="#" class="page-link <?php echo ($i == $page) ? 'active' : ''; ?>" data-page="<?php echo $i; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="#" class="page-link" data-page="<?php echo $page + 1; ?>"
                                data-search="<?php echo htmlspecialchars($search); ?>">Next &raquo;</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php
        exit;
    }
}

// Handle Got It button action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'gotit') {
    $server_name = "localhost";
    $user_name = "root";
    $password = "";
    $db_name = "d_mega_store";
    $conn = new mysqli($server_name, $user_name, $password, $db_name);

    if ($conn->connect_error) {
        die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]));
    }

    $order_id = intval($_POST['order_id']);

    try {
        $conn->begin_transaction();

        // 1. Get order details (including file paths)
        $select_sql = "SELECT o.*, p.selling_price, p.discounnt_after_price 
                       FROM orders o 
                       JOIN product_details p ON o.product_id = p.id 
                       WHERE o.id = ?";
        $stmt = $conn->prepare($select_sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $order_data = $stmt->get_result()->fetch_assoc();

        if (!$order_data) {
            throw new Exception("Order not found");
        }

        // 2. Insert into sold table
        $insert_sql = "INSERT INTO sold (order_id, product_id, user_id, quantity, unit_price, discount, total_price) 
                       VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_sql);

        $unit_price = floatval($order_data['selling_price']);
        $discount_amount = floatval($order_data['discounnt_after_price']);
        $quantity = intval($order_data['quantity']);
        $total_price = ($quantity * $unit_price) - $discount_amount;

        if ($discount_amount < 0)
            $discount_amount = 0;
        if ($total_price < 0)
            $total_price = 0;

        $stmt->bind_param(
            "iiiiidd",
            $order_id,
            $order_data['product_id'],
            $order_data['user_id'],
            $quantity,
            $unit_price,
            $discount_amount,
            $total_price
        );

        if (!$stmt->execute()) {
            throw new Exception("Failed to insert into sold table: " . $conn->error);
        }

        // 3. Delete physical files from upload folder
        $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/D Mega Store/PHP/upload/';

        // Debug: Check if upload directory exists
        if (!is_dir($upload_dir)) {
            throw new Exception("Upload directory not found: " . $upload_dir);
        }

        $nic_file_deleted = false;
        $bill_file_deleted = false;

        // Delete NIC file
        if (!empty($order_data['nic_file'])) {
            $nic_filename = basename($order_data['nic_file']);
            $nic_file_path = $upload_dir . $nic_filename;

            if (file_exists($nic_file_path)) {
                if (unlink($nic_file_path)) {
                    $nic_file_deleted = true;
                } else {
                    throw new Exception("Failed to delete NIC file: " . $nic_file_path);
                }
            } else {
                // File doesn't exist, but that's not a critical error
                error_log("NIC file not found: " . $nic_file_path);
            }
        }

        // Delete Bill file
        if (!empty($order_data['bill_file'])) {
            $bill_filename = basename($order_data['bill_file']);
            $bill_file_path = $upload_dir . $bill_filename;

            if (file_exists($bill_file_path)) {
                if (unlink($bill_file_path)) {
                    $bill_file_deleted = true;
                } else {
                    throw new Exception("Failed to delete bill file: " . $bill_file_path);
                }
            } else {
                // File doesn't exist, but that's not a critical error
                error_log("Bill file not found: " . $bill_file_path);
            }
        }

        // 4. Delete from orders table
        $delete_sql = "DELETE FROM orders WHERE id = ?";
        $stmt = $conn->prepare($delete_sql);
        $stmt->bind_param("i", $order_id);
        if (!$stmt->execute()) {
            throw new Exception("Failed to delete from orders table: " . $conn->error);
        }

        $conn->commit();

        // Success message
        $message = 'Order moved to sold successfully';
        if ($nic_file_deleted || $bill_file_deleted) {
            $message .= ' and files deleted';
        }

        echo json_encode(['success' => true, 'message' => $message]);

    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }

    $conn->close();
    exit;
}

// Handle Remove Sold Record action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'remove_sold') {
    $server_name = "localhost";
    $user_name = "root";
    $password = "";
    $db_name = "d_mega_store";
    $conn = new mysqli($server_name, $user_name, $password, $db_name);

    if ($conn->connect_error) {
        die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]));
    }

    $sold_id = intval($_POST['sold_id']);

    try {
        $delete_sql = "DELETE FROM sold WHERE id = ?";
        $stmt = $conn->prepare($delete_sql);
        $stmt->bind_param("i", $sold_id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Sold record removed successfully']);
        } else {
            throw new Exception("Failed to remove sold record: " . $conn->error);
        }

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }

    $conn->close();
    exit;
}

// Handle Remove User action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'remove_user') {
    $server_name = "localhost";
    $user_name = "root";
    $password = "";
    $db_name = "d_mega_store";
    $conn = new mysqli($server_name, $user_name, $password, $db_name);

    if ($conn->connect_error) {
        die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]));
    }

    $user_id = intval($_POST['user_id']);

    try {
        // First, check if user exists
        $check_sql = "SELECT id FROM register WHERE id = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("i", $user_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'User not found']);
            exit;
        }

        // Delete user
        $delete_sql = "DELETE FROM register WHERE id = ?";
        $stmt = $conn->prepare($delete_sql);
        $stmt->bind_param("i", $user_id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'User removed successfully']);
        } else {
            throw new Exception("Failed to remove user: " . $conn->error);
        }

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }

    $conn->close();
    exit;
}

// Handle Remove Feedback action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'remove_feedback') {
    $server_name = "localhost";
    $user_name = "root";
    $password = "";
    $db_name = "d_mega_store";
    $conn = new mysqli($server_name, $user_name, $password, $db_name);

    if ($conn->connect_error) {
        die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]));
    }

    $feedback_id = intval($_POST['feedback_id']);

    try {
        // First, check if feedback exists
        $check_sql = "SELECT id FROM feedback WHERE id = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("i", $feedback_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'Feedback not found']);
            exit;
        }

        // Delete feedback
        $delete_sql = "DELETE FROM feedback WHERE id = ?";
        $stmt = $conn->prepare($delete_sql);
        $stmt->bind_param("i", $feedback_id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Feedback removed successfully']);
        } else {
            throw new Exception("Failed to remove feedback: " . $conn->error);
        }

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }

    $conn->close();
    exit;
}

// Handle Remove Enquiry action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'remove_enquiry') {
    $server_name = "localhost";
    $user_name = "root";
    $password = "";
    $db_name = "d_mega_store";
    $conn = new mysqli($server_name, $user_name, $password, $db_name);

    if ($conn->connect_error) {
        die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]));
    }

    $enquiry_id = intval($_POST['enquiry_id']);

    try {
        // First, check if enquiry exists
        $check_sql = "SELECT id FROM enquiries WHERE id = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("i", $enquiry_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'Enquiry not found']);
            exit;
        }

        // Delete enquiry
        $delete_sql = "DELETE FROM enquiries WHERE id = ?";
        $stmt = $conn->prepare($delete_sql);
        $stmt->bind_param("i", $enquiry_id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Enquiry removed successfully']);
        } else {
            throw new Exception("Failed to remove enquiry: " . $conn->error);
        }

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }

    $conn->close();
    exit;
}

// Handle Remove Subscription action - NEW
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'remove_subscription') {
    $server_name = "localhost";
    $user_name = "root";
    $password = "";
    $db_name = "d_mega_store";
    $conn = new mysqli($server_name, $user_name, $password, $db_name);

    if ($conn->connect_error) {
        die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]));
    }

    $subscription_id = intval($_POST['subscription_id']);

    try {
        // First, check if subscription exists
        $check_sql = "SELECT id FROM subscriptions WHERE id = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("i", $subscription_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'Subscription not found']);
            exit;
        }

        // Delete subscription
        $delete_sql = "DELETE FROM subscriptions WHERE id = ?";
        $stmt = $conn->prepare($delete_sql);
        $stmt->bind_param("i", $subscription_id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Subscription removed successfully']);
        } else {
            throw new Exception("Failed to remove subscription: " . $conn->error);
        }

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }

    $conn->close();
    exit;
}

/* -------------------- HANDLE ACTIONS -------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Start New Sale
    if (isset($_POST['start_sale'])) {
        $customer = trim($_POST['customer_name'] ?? "");
        $sql = "INSERT INTO sales (customer_name, status) VALUES (?, 'active')";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("s", $customer);
        $stmt->execute();
        $new_id = $stmt->insert_id;
        $stmt->close();

        set_current_sale_id($new_id);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    // Add Item to Sale
    if (isset($_POST['add_item'])) {
        $sale_id = get_current_sale_id();
        if ($sale_id === null) {
            die("No active sale. Start a new sale first.");
        }

        $unit_count = (int) ($_POST['unit_count'] ?? 0);
        $product_code = trim($_POST['product_code'] ?? "");
        $unit_price = (float) ($_POST['unit_price'] ?? 0);
        $selling_price = (float) ($_POST['selling_price'] ?? 0);
        $discount = (float) ($_POST['discount'] ?? 0);

        // Calculate total price
        $total_price = ($unit_count * $selling_price) - $discount;
        if ($total_price < 0)
            $total_price = 0;

        if ($unit_count <= 0 || $product_code === "" || $selling_price <= 0) {
            die("Invalid item details.");
        }

        $sql = "INSERT INTO sale_items (sale_id, unit_count, product_code, unit_price, selling_price, discount, total_price)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("iisdddd", $sale_id, $unit_count, $product_code, $unit_price, $selling_price, $discount, $total_price);
        $stmt->execute();
        $stmt->close();

        recalc_sale_total($mysqli, $sale_id);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    // Complete Sale
    if (isset($_POST['complete_sale'])) {
        $sale_id = get_current_sale_id();
        if ($sale_id !== null) {
            $sql = "UPDATE sales SET status = 'completed' WHERE sale_id = ?";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("i", $sale_id);
            $stmt->execute();
            $stmt->close();
        }
        set_current_sale_id(null);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    // Add Expense
    if (isset($_POST['add_expense'])) {
        $expense_date = $_POST['expense_date'];
        $expense_type = $_POST['expense_type'];
        $description = $_POST['description'];
        $amount = floatval($_POST['amount']);

        $sql = "INSERT INTO expenses (expense_date, expense_type, description, amount) 
                VALUES (?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("sssd", $expense_date, $expense_type, $description, $amount);

        if ($stmt->execute()) {
            header("Location: " . $_SERVER['PHP_SELF'] . "?status=expense_added");
            exit;
        } else {
            header("Location: " . $_SERVER['PHP_SELF'] . "?status=expense_error");
            exit;
        }
    }

    // Delete Expense
    if (isset($_POST['delete_expense'])) {
        $expense_id = intval($_POST['delete_expense']);

        $sql = "DELETE FROM expenses WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("i", $expense_id);

        if ($stmt->execute()) {
            header("Location: " . $_SERVER['PHP_SELF'] . "?status=expense_deleted");
            exit;
        } else {
            header("Location: " . $_SERVER['PHP_SELF'] . "?status=expense_delete_error");
            exit;
        }
    }
}

// Handle Returns
if (isset($_GET['return_item'])) {
    $item_id = (int) $_GET['return_item'];
    $sale_id = null;

    $stmt = $mysqli->prepare("SELECT sale_id FROM sale_items WHERE item_id=?");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $stmt->bind_result($sale_id);
    $stmt->fetch();
    $stmt->close();

    if ($sale_id !== null) {
        $stmt = $mysqli->prepare("DELETE FROM sale_items WHERE item_id=?");
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        $stmt->close();

        recalc_sale_total($mysqli, (int) $sale_id);
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Handle Sale Removal
if (isset($_GET['remove_sale'])) {
    $sale_id = (int) $_GET['remove_sale'];
    $stmt = $mysqli->prepare("DELETE FROM sales WHERE sale_id=?");
    $stmt->bind_param("i", $sale_id);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

/* -------------------- FETCH DATA -------------------- */
$current_sale_id = get_current_sale_id();
$today = date('Y-m-d');

// Get today's sales summary
$daily_summary = get_daily_sales_summary($mysqli, $today);

// Get monthly summary
$monthly_summary = get_monthly_sales_summary($mysqli, date('Y-m'));

// Get income summary
$income_data = get_income_summary($mysqli);
$total_income = array_sum(array_column($income_data, 'total_income'));

// Get cost summary
$cost_data = get_cost_summary($mysqli);
$total_cost = array_sum(array_column($cost_data, 'amount'));

// Get profit summary
$profit_data = get_profit_summary($mysqli);
$total_profit = array_sum(array_column($profit_data, 'profit'));
$total_income_profit = array_sum(array_column($profit_data, 'total_income'));
$total_cost_profit = array_sum(array_column($profit_data, 'total_cost'));

// Get active sale items
$current_items = [];
$current_total = 0.0;
if ($current_sale_id !== null) {
    $sql = "SELECT item_id, unit_count, product_code, unit_price, selling_price, discount, total_price
          FROM sale_items WHERE sale_id=? ORDER BY item_id ASC";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $current_sale_id);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $current_items[] = $row;
    }
    $stmt->close();

    // Get sale total
    $stmt = $mysqli->prepare("SELECT total_amount FROM sales WHERE sale_id=?");
    $stmt->bind_param("i", $current_sale_id);
    $stmt->execute();
    $stmt->bind_result($current_total);
    $stmt->fetch();
    $stmt->close();
}

// Get recent completed sales
$recent_sales = $mysqli->query("
  SELECT sale_id, customer_name, sale_date, total_amount 
  FROM sales 
  WHERE status = 'completed' 
  ORDER BY sale_date DESC 
  LIMIT 10
");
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Document</title>
    <style>
        .daily-summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .summary-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
            border-left: 4px solid #007bff;
        }

        .summary-card h4 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #666;
        }

        .summary-card .value {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
        }

        .add-expense-form {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .add-expense-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #495057;
        }

        .add-expense-form input,
        .add-expense-form select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .profit-positive {
            color: #28a745;
            font-weight: bold;
        }

        .profit-negative {
            color: #dc3545;
            font-weight: bold;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            z-index: 10000;
            transition: opacity 0.3s;
        }

        .notification.success {
            background-color: #28a745;
        }

        .notification.error {
            background-color: #dc3545;
        }

        .notification.info {
            background-color: #17a2b8;
        }

        /* User Details Table Styling */
        #userDetails table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        #userDetails table thead {
            background: #f8f9fa;
        }

        #userDetails table td {
            padding: 12px;
            border: 1px solid #dee2e6;
            text-align: left;
        }

        #userDetails table tbody tr:hover {
            background: #f8f9fa;
        }

        /* Subscription Status Badges */
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-active {
            background-color: #d4edda;
            color: #155724;
        }

        .status-inactive {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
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


    <!-- Dashborad Media query Icon -->
    <div class="dash-media-icon-div">
        <div class="media-dash-icon">
            <div class="icon-dash">
                <i class="bi bi-list" id="dash-icon"></i>
                <i class="bi bi-x-square" style="display: none;" id="dash-icon-close"></i>
            </div>
        </div>
    </div>

    <!-- Update Delete Success Message -->
    <?php
    if (isset($_GET['status'])) {
        $message = '';
        $bgColor = '';
        $textColor = '';

        if ($_GET['status'] === 'success') {
            $message = "✅ Product added successfully!";
            $bgColor = "#d4edda";
            $textColor = "#155724";
        } elseif ($_GET['status'] === 'deleted') {
            $message = "🗑️ Product deleted successfully!";
            $bgColor = "#f8d7da";
            $textColor = "#721c24";
        } elseif ($_GET['status'] === 'updated') {
            $message = "🔄 Product count updated successfully!";
            $bgColor = "#d1ecf1";
            $textColor = "#0c5460";
        } elseif ($_GET['status'] === 'expense_added') {
            $message = "✅ Expense added successfully!";
            $bgColor = "#d4edda";
            $textColor = "#155724";
        } elseif ($_GET['status'] === 'expense_deleted') {
            $message = "🗑️ Expense deleted successfully!";
            $bgColor = "#f8d7da";
            $textColor = "#721c24";
        }

        if ($message) {
            echo '
                <div class="success" id="status-message" style="
                    padding:10px; 
                    margin-bottom:15px; 
                    border-radius:5px; 
                    background-color:' . $bgColor . '; 
                    color:' . $textColor . '; 
                    position:relative;
                ">
                    ' . $message . '
                    <span id="close-status" style="
                        position:absolute; 
                        top:5px; 
                        right:10px; 
                        cursor:pointer; 
                        font-weight:bold;
                    ">&times;</span>
                </div>

                <script>
                    const msg = document.getElementById("status-message");
                    const closeBtn = document.getElementById("close-status");

                    closeBtn.onclick = function() {
                        if(msg) msg.style.display = "none";
                    }

                    setTimeout(function() {
                        if(msg) msg.style.display = "none";
                    }, 5000);
                </script>
                ';
        }
    }
    ?>


    <!-- Main product List start -->
    <main>
        <div class="maincontent-dash">
            <div class="sidebar-dash">
                <div class="site-bar-content">
                    <div class="logo-and-name-dash">
                        <div class="dash-logo">
                            <img src="../IMG/DMs Logo.png" alt="">
                            <h2><span style="color: red;">D</span> MEGA <span style="color: red;">STORE</span></h2>
                        </div>
                        <div class="dash-name">
                            <h4>Dashboard</h4>
                        </div>
                    </div>
                    <ul class="side-bar-items">
                        <li class="item-dash new-product"><i class="bi bi-plus-square" style="color: black;"></i> New
                            Product</li>
                        <li class="item-dash productList"><i class="bi bi-view-list"
                                style="color: rgb(255, 15, 55);"></i> View
                            Product List</li>
                        <li class="item-dash availablesummary"><i class="bi bi-check-circle-fill"
                                style="color: rgb(0, 255, 51);"></i>
                            Available Products List</li>
                        <li class="item-dash soldSummary"><i class="bi bi-tag" style="color: rgb(255, 0, 0);"></i> Sold
                            Product</li>
                        <li class="item-dash orderedSummary"><i class="bi bi-gear" style="color: rgb(0, 47, 255);"></i>
                            Ordered
                            products</li>

                        <li class="item-dash alertSummary"><i class="bi bi-exclamation-octagon-fill"
                                style="color: red;"></i> Stock
                            Alert</li>
                        <li class="item-dash discountSummary"><i class="bi bi-percent" style="color: red;"></i> Discount
                            Products</li>
                        <li class="item-dash returnSummary"><i class="bi bi-arrow-return-left text-primary fs-3"
                                style="color: rgb(1, 111, 28);"></i> Return Products</li>
                        <li class="item-dash todaySummary"><i class="bi bi-bar-chart"></i> Today's Sales Summary</li>
                        <li class="item-dash monthlySummary"><i class="bi bi-bar-chart"
                                style="color: rgb(3, 153, 28);"></i> Monthly
                            Sales Summary</li>
                        <li class="item-dash incomeSummary"><i class="fa-solid fa-sack-dollar"
                                style="color: rgb(255, 225, 1);"></i>
                            Income Summary</li>

                        <li class="item-dash costSummary"><i class="bi bi-wallet" style="color: rgb(67, 38, 0);"></i>
                            Cost Summary
                        </li>
                        <li class="item-dash profitSummary"><i class="bi bi-cash-coin"
                                style="color: rgb(1, 111, 28);"></i> Profit
                            Summary</li>
                        <li class="item-dash userDetails"><i class="bi bi-person-fill" style="color: rgb(0, 0, 0);"></i>
                            Customer
                            Details</li>
                        <li class="item-dash promotionLink"><i class="fa-solid fa-rectangle-ad"
                                style="color: rgb(0, 255, 229);"></i>
                            Prmotion Ads</li>
                        <li class="item-dash userFeedback"><i class="bi bi-chat-fill" style="color: rgb(0, 65, 5);"></i>
                            User Feed
                            Back</li>

                        <li class="item-dash userEnquery"><i class="bi bi-envelope-paper-fill"
                                style="color: rgb(0, 7, 65);"></i>
                            User Enquery</li>
                        <li class="item-dash userSuscription"><i class="bi bi-chat-square-dots"
                                style="color: rgb(199, 123, 0);"></i>
                            Suscription List</li>
                    </ul>
                </div>
            </div>

            <div class="dashboard-display">
                <div class="dashboard-display-content">

                    <!-- Top Boxes -->
                    <div class="dashboard-boxes-items">
                        <div class="dashboard-boxes" id="growth">
                            <div class="dashboard-item">
                                <img src="https://th.bing.com/th/id/OIP.hPiSz-Bv50zc_Se06HhCpwHaHa?r=0&o=7rm=3&rs=1&pid=ImgDetMain&o=7&rm=3"
                                    alt="">
                                <h3 class="dash-item-name">Growth</h3>
                            </div>
                        </div>

                        <div class="dashboard-boxes">
                            <div class="dashboard-item" id="staffPage">
                                <img src="https://tse2.mm.bing.net/th/id/OIP.5qzVwLf1vybCkVRNK0OBcQHaHa?r=0&w=1920&h=1920&rs=1&pid=ImgDetMain&o=7&rm=3"
                                    alt="">
                                <h3 class="dash-item-name">Staff List</h3>
                            </div>
                        </div>

                        <div class="dashboard-boxes">
                            <div class="dashboard-item" id="partener">
                                <img src="https://tse3.mm.bing.net/th/id/OIP.dPkYAhGcB6kPnG-6aWEsrQHaDt?cb=ucfimg2&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3"
                                    alt="">
                                <h3 class="dash-item-name">Partners</h3>
                            </div>
                        </div>
                    </div>

                    <!-- Barchart For Dashboard -->
                    <div class="barchart-div" style="display: none;">
                        <div class="chart-controls">
                            <button class="chart-btn active" data-chart="sales">
                                <i class="fas fa-chart-bar"></i>
                                <span>Sales</span>
                            </button>
                            <button class="chart-btn" data-chart="inventory">
                                <i class="fas fa-boxes"></i>
                                <span>Inventory</span>
                            </button>
                            <button class="chart-btn" data-chart="products">
                                <i class="fas fa-star"></i>
                                <span>Products</span>
                            </button>
                            <button class="chart-btn" data-chart="revenue">
                                <i class="fas fa-money-bill-wave"></i>
                                <span>Revenue</span>
                            </button>
                        </div>

                        <div class="chart-container">
                            <canvas id="salesChart"></canvas>
                            <canvas id="inventoryChart" style="display: none;"></canvas>
                            <canvas id="productsChart" style="display: none;"></canvas>
                            <canvas id="revenueChart" style="display: none;"></canvas>
                        </div>
                    </div>

                    <!-- Partners For D Mega Store -->
                    <div class="partners-section" style="display: none;">
                        <h2>🤝 Partners & Suppliers</h2>
                        <div class="partners-list">
                            <h3>🌍 Our Partners</h3>
                            <div class="partner-list-item">
                                <div class="partner-card">
                                    <img src="https://tse2.mm.bing.net/th/id/OIP.huIc0Zd-Q2Rf6NslI7LBDgHaHa?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                                        alt="Partner 1 Logo">
                                    <p>Partner 1</p>
                                </div>
                                <div class="partner-card">
                                    <img src="https://th.bing.com/th/id/R.3f7fb760dd8cb5b9cfc250cf7015772a?rik=s9kxn2U4gcBxug&riu=http%3a%2f%2fbizenglish.adaderana.lk%2fwp-content%2fuploads%2far.jpg&ehk=5O9Doqo5twTNHQDAgLyLzQod3XkdXdgnyLxkuF7%2fNKs%3d&risl=&pid=ImgRaw&r=0"
                                        alt="Partner 2 Logo">
                                    <p>Partner 2</p>
                                </div>
                                <div class="partner-card">
                                    <img src="https://th.bing.com/th/id/R.c38455d4d938c984ef6afb0f2a65e49f?rik=VAbbujAkRWn1ug&pid=ImgRaw&r=0"
                                        alt="Partner 3 Logo">
                                    <p>Partner 3</p>
                                </div>
                            </div>
                        </div>

                        <!-- Supplier Management -->
                        <div class="supplier-management">
                            <h3>📦 Supplier Management</h3>
                            <div class="partner-list-item">
                                <div class="supplier-card">
                                    <h4>Supplier 1</h4>
                                    <p>Email: supplier1@email.com</p>
                                    <p>Phone: +94 77 123 4567</p>
                                    <p>Products: Electronics, Accessories</p>
                                </div>
                                <div class="supplier-card">
                                    <h4>Supplier 2</h4>
                                    <p>Email: supplier2@email.com</p>
                                    <p>Phone: +94 77 987 6543</p>
                                    <p>Products: Home Appliances</p>
                                </div>
                                <div class="supplier-card">
                                    <h4>Supplier 2</h4>
                                    <p>Email: supplier2@email.com</p>
                                    <p>Phone: +94 77 987 6543</p>
                                    <p>Products: Home Appliances</p>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="admin-dashboard-product-list" id="productCardList" style="display: none;">
                        <h1 id="listOfProduct"></h1>

                        <div class="admin-product-search">
                            <input type="text" id="productSearchInput" placeholder="Enter Product Code">
                            <i class="bi bi-search"></i>
                        </div>

                        <?php
                        $server_name = "localhost";
                        $user_name = "root";
                        $password = "";
                        $db_name = "d_mega_store";
                        $conn = new mysqli($server_name, $user_name, $password, $db_name);

                        $limit = 9;
                        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
                        $offset = ($page - 1) * $limit;
                        $search = isset($_GET['product_code']) ? $conn->real_escape_string($_GET['product_code']) : "";

                        $sql = "SELECT * FROM product_details";
                        if ($search !== "") {
                            $sql .= " WHERE product_code LIKE '%$search%'";
                        }
                        $sql .= " LIMIT $offset, $limit";
                        $result = mysqli_query($conn, $sql);

                        // Count total for pagination
                        $total_sql = "SELECT COUNT(*) AS total FROM product_details";
                        if ($search !== "") {
                            $total_sql .= " WHERE product_code LIKE '%$search%'";
                        }
                        $total_result = mysqli_query($conn, $total_sql);
                        $total_row = mysqli_fetch_assoc($total_result);
                        $total_products = $total_row['total'];
                        $total_pages = ceil($total_products / $limit);
                        ?>
                        <div id="productsContainerDash">
                            <div class="admin-dash-products">
                                <?php
                                if ($result && mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo '
                                                <div class="dash-product-item">
                                                    <div class="trash-dash-pro">
                                                        <a href="../PHP/deleteProduct.php?id=' . $row['id'] . '" onclick="return confirm(\'Are you sure you want to delete this product?\');" style="text-decoration:none; color:inherit;">
                                                            <i class="bi bi-trash-fill"></i>
                                                        </a>
                                                    </div>
                                                    <div class="update-dash-pro">
                                                        <a href="updateProduct.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                    </div>
                                                    <div class="dash-product-img">
                                                        <img src="../PHP/upload/' . $row['product_img1'] . '" alt="">
                                                    </div>
                                                    <div class="dash-names-details">
                                                        <div class="dash-pro-id-number">
                                                            <h3>' . $row['id'] . '</h3>
                                                        </div>
                                                        <div class="dash-product-code">
                                                            <a href="DashProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;">
                                                                <h3>' . $row['product_code'] . '</h3>
                                                            </a>
                                                        </div>
                                                        <div class="dash-product-name">
                                                            <h3>' . $row['product_name'] . '</h3>
                                                        </div>
                                                    </div>
                                                </div>
                                            ';
                                    }
                                } else {
                                    echo '<p style="text-align:center; color:red; grid-column:1/-1;">No products found</p>';
                                }
                                ?>
                            </div>

                            <div class="pagination">
                                <?php if ($page > 1): ?>
                                    <a href="#" data-page="<?php echo $page - 1; ?>">&laquo; Prev</a>
                                <?php endif; ?>
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <a href="#" data-page="<?php echo $i; ?>"
                                        style="<?php echo ($i == $page) ? 'font-weight:bold;color:red;' : ''; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endfor; ?>
                                <?php if ($page < $total_pages): ?>
                                    <a href="#" data-page="<?php echo $page + 1; ?>">Next &raquo;</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>


                    <!-- Discount Products Section -->
                    <div class="summary-list-div" id="discountSummary" style="display: none;">
                        <!-- Content will be loaded by AJAX -->
                    </div>

                    <!-- Sold Products -->
                    <div class="summary-list-div" id="soldSummary" style="display: none;">
                        <div class="admin-product-search">
                            <input type="text" placeholder="Enter Product Code" id="soldSearchInput">
                            <i class="bi bi-search"></i>
                        </div>
                        <?php
                        $conn = new mysqli("localhost", "root", "", "d_mega_store");
                        if ($conn->connect_error)
                            die("Connection failed: " . $conn->connect_error);

                        $limit = 10;
                        $page = isset($_GET['sold_page']) ? (int) $_GET['sold_page'] : 1;
                        if ($page < 1)
                            $page = 1;
                        $offset = ($page - 1) * $limit;

                        // Optional search
                        $search = $_GET['sold_product_code'] ?? '';
                        $search_sql = $search ? " AND p.product_code LIKE CONCAT('%', ?, '%')" : "";

                        // Fetch sold products
                        $sql = "SELECT s.id AS sold_id, s.sold_date, s.quantity, s.unit_price, s.discount, s.total_price,
                            p.product_name, p.product_code, p.id AS product_id
                        FROM sold s
                        JOIN product_details p ON s.product_id = p.id
                        WHERE 1=1 $search_sql
                        ORDER BY s.sold_date DESC
                        LIMIT ?, ?";

                        $stmt = $conn->prepare($sql);
                        if ($search) {
                            $stmt->bind_param("sii", $search, $offset, $limit);
                        } else {
                            $stmt->bind_param("ii", $offset, $limit);
                        }
                        $stmt->execute();
                        $result = $stmt->get_result();

                        // Total pages
                        $count_sql = "SELECT COUNT(*) AS total FROM sold s JOIN product_details p ON s.product_id = p.id WHERE 1=1 $search_sql";
                        $count_stmt = $conn->prepare($count_sql);
                        if ($search)
                            $count_stmt->bind_param("s", $search);
                        $count_stmt->execute();
                        $total_result = $count_stmt->get_result()->fetch_assoc();
                        $total_sold = $total_result['total'];
                        $total_pages = ceil($total_sold / $limit);
                        $count = $offset + 1;

                        // Render table only
                        ?>
                        <div class="summary-list-items">
                            <div class="summary-item">
                                <table id="soldTable">
                                    <thead>
                                        <tr>
                                            <td>No</td>
                                            <td>Product Name</td>
                                            <td>Quantity Sold</td>
                                            <td>Product Code</td>
                                            <td>Sold Date</td>
                                            <td>Unit Price</td>
                                            <td>Discount</td>
                                            <td>Total Price</td>
                                            <td>Action</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($result && $result->num_rows > 0): ?>
                                            <?php while ($row = $result->fetch_assoc()): ?>
                                                <tr>
                                                    <td><?= $count++ ?></td>
                                                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                                                    <td><?= htmlspecialchars($row['quantity']) ?></td>
                                                    <td class="underSpecefic">
                                                        <a href="DashProductDetails.php?id=<?= intval($row['product_id'] ?? 0) ?>"
                                                            style="text-decoration:none; color:inherit;">
                                                            <?= htmlspecialchars($row['product_code']) ?>
                                                        </a>
                                                    </td>
                                                    <td><?= date("Y.m.d H:i", strtotime($row['sold_date'])) ?></td>
                                                    <td>Rs. <?= number_format($row['unit_price'], 2) ?></td>
                                                    <td>Rs. <?= number_format($row['discount'], 2) ?></td>
                                                    <td>Rs. <?= number_format($row['total_price'], 2) ?></td>
                                                    <td>
                                                        <button class="remove-btn btn btn-danger" id="remove"
                                                            data-sold-id="<?= $row['sold_id'] ?>">
                                                            Remove
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="9" style="text-align:center; color:red;">No sold products
                                                    found.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>

                                <!-- Pagination -->
                                <?php if ($total_pages > 1): ?>
                                    <div class="pagination">
                                        <?php if ($page > 1): ?>
                                            <a href="#" data-page="<?= $page - 1 ?>" data-type="sold">&laquo; Prev</a>
                                        <?php endif; ?>
                                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                            <a href="#" data-page="<?= $i ?>" data-type="sold"
                                                style="<?= ($i == $page) ? 'font-weight:bold;color:red;' : '' ?>">
                                                <?= $i ?>
                                            </a>
                                        <?php endfor; ?>
                                        <?php if ($page < $total_pages): ?>
                                            <a href="#" data-page="<?= $page + 1 ?>" data-type="sold">Next &raquo;</a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>


                    <!-- Available Products Section -->
                    <div class="summary-list-div" id="availablesummary" style="display: none;">
                        <!-- Content will be loaded by AJAX -->
                    </div>



                    <!-- Return product List -->
                    <div class="summary-list-div" id="returnSummary" style="display: none;">
                        <div class="admin-product-search">
                            <input type="text" placeholder="Enter Product Code">
                            <i class="bi bi-search"></i>
                        </div>
                        <div class="summary-list-items">
                            <div class="summary-item">
                                <table id="incomeTable">
                                    <thead>
                                        <tr>
                                            <td>No</td>
                                            <td>Product Name</td>
                                            <td>Unit Count</td>
                                            <td>Product Code</td>
                                            <td>Return Date</td>
                                            <td>Status</td>
                                            <td>Action</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>Rice Cooker</td>
                                            <td>4</td>
                                            <td class="underSpecefic">RC 2002</td>
                                            <td>2025.08.23</td>
                                            <td>Pending</td>
                                            <td><button id="remove">Remove</button></td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rice Cooker</td>
                                            <td>4</td>
                                            <td class="underSpecefic">RC 2002</td>
                                            <td>2025.08.23</td>
                                            <td>Pending</td>
                                            <td><button id="remove">Remove</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Stock Alert Summary -->
                    <div class="summary-list-div" id="alertSummary" style="display: none;">
                        <div class="summary-list-items">
                            <?php
                            $server_name = "localhost";
                            $user_name = "root";
                            $password = "";
                            $db_name = "d_mega_store";
                            $conn = new mysqli($server_name, $user_name, $password, $db_name);

                            $limit = 10;
                            $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
                            if ($page < 1)
                                $page = 1;
                            $offset = ($page - 1) * $limit;

                            // Select products with low stock (0–3) ordered by product_count ASC
                            $sql = "SELECT * FROM product_details WHERE product_count <= 3 ORDER BY product_count ASC LIMIT $offset, $limit";
                            $result = mysqli_query($conn, $sql);

                            // Total count for pagination
                            $total_sql = "SELECT COUNT(*) AS total FROM product_details WHERE product_count <= 3";
                            $total_result = mysqli_query($conn, $total_sql);
                            $total_row = mysqli_fetch_assoc($total_result);
                            $total_products = $total_row['total'];
                            $total_pages = ceil($total_products / $limit);

                            $count = $offset + 1; // numbering for table rows
                            ?>
                            <div class="summary-item">
                                <table id="incomeTable">
                                    <thead>
                                        <tr>
                                            <td>No</td>
                                            <td>Product Type</td>
                                            <td>Product Name</td>
                                            <td>Product Code</td>
                                            <td>Left</td>
                                            <td>Available</td>
                                            <td>Action</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($result && mysqli_num_rows($result) > 0) {
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                echo '
                                                        <tr>
                                                            <td>' . $count . '</td>
                                                            <td>' . $row['product_type'] . '</td>
                                                            <td>' . $row['product_name'] . '</td>
                                                            <td class="underSpecefic"><a href="DashProductDetails.php?id=' . $row['id'] . '" style="text-decoration:none; color:inherit;" class="underSpecefic">' . $row['product_code'] . '</a></td>
                                                            <td>' . $row['product_count'] . '</td>
                                                            <td>' . $row['available'] . '</td>
                                                            <td>
                                                            <button class="reOrder" id="reOrder"
                                                                data-id="' . $row['id'] . '"
                                                                data-type="' . ucfirst($row['product_type']) . '"
                                                                data-name="' . $row['product_name'] . '"
                                                                data-code="' . $row['product_code'] . '"
                                                                data-available="' . $row['product_count'] . '">
                                                                Re Order
                                                            </button>
                                                        </td>
                                                        </tr>
                                                    ';
                                                $count++;
                                            }
                                        } else {
                                            echo '
                                                    <tr>
                                                        <td colspan="7" style="text-align:center; color:red; padding:10px;">
                                                            No products in stock alert
                                                        </td>
                                                    </tr>
                                                ';
                                        }
                                        ?>
                                    </tbody>
                                </table>

                                <div class="pagination">
                                    <?php if ($page > 1): ?>
                                        <a href="#" data-page="<?php echo $page - 1; ?>">&laquo; Prev</a>
                                    <?php endif; ?>
                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <a href="#" data-page="<?php echo $i; ?>"
                                            style="<?php echo ($i == $page) ? 'font-weight:bold;color:red;' : ''; ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    <?php endfor; ?>
                                    <?php if ($page < $total_pages): ?>
                                        <a href="#" data-page="<?php echo $page + 1; ?>">Next &raquo;</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ordered product List -->
                    <div class="summary-list-div" id="orderedSummary" style="display: none;">
                        <div class="admin-product-search">
                            <input type="text" placeholder="Enter Product Code" id="orderedSearchInput">
                            <i class="bi bi-search"></i>
                        </div>
                        <div class="summary-list-items">
                            <?php
                            $server_name = "localhost";
                            $user_name = "root";
                            $password = "";
                            $db_name = "d_mega_store";
                            $conn = new mysqli($server_name, $user_name, $password, $db_name);
                            if ($conn->connect_error)
                                die("Connection failed: " . $conn->connect_error);

                            $limit = 10;
                            $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
                            if ($page < 1)
                                $page = 1;
                            $offset = ($page - 1) * $limit;

                            // Optional search
                            $search = $_GET['product_code'] ?? '';
                            $search_sql = $search ? " AND p.product_code LIKE CONCAT('%', ?, '%')" : "";

                            // Fetch orders for admin (all users)
                            $sql = "SELECT o.id AS order_id, o.order_date, o.name, o.phone, o.user_id, 
                                o.nic_file, o.bill_file,
                                p.id AS product_id, p.product_name, p.product_code, o.quantity, 
                                p.selling_price AS unit_price, p.discounnt_after_price AS discount,
                                (o.quantity * p.selling_price - p.discounnt_after_price) AS total_price
                            FROM orders o
                            JOIN product_details p ON o.product_id = p.id
                            WHERE 1=1 $search_sql
                            ORDER BY o.order_date DESC
                            LIMIT ?, ?";


                            $stmt = $conn->prepare($sql);
                            if ($search) {
                                $stmt->bind_param("sii", $search, $offset, $limit);
                            } else {
                                $stmt->bind_param("ii", $offset, $limit);
                            }
                            $stmt->execute();
                            $result = $stmt->get_result();

                            // Total rows for pagination
                            $count_sql = "SELECT COUNT(*) AS total
                                        FROM orders o
                                        JOIN product_details p ON o.product_id = p.id
                                        WHERE 1=1 $search_sql";
                            $count_stmt = $conn->prepare($count_sql);
                            if ($search) {
                                $count_stmt->bind_param("s", $search);
                            }
                            $count_stmt->execute();
                            $total_result = $count_stmt->get_result()->fetch_assoc();
                            $total_orders = $total_result['total'];
                            $total_pages = ceil($total_orders / $limit);

                            $count = $offset + 1;
                            ?>
                            <div class="summary-item">
                                <table id="incomeTable">
                                    <thead>
                                        <tr>
                                            <td>No</td>
                                            <td>Order ID</td>
                                            <td>Order Date</td>
                                            <td>Customer Name</td>
                                            <td>Contact</td>
                                            <td>NIC</td>
                                            <td>Water Bill</td>
                                            <td>Product Name</td>
                                            <td>Product Code</td>
                                            <td>Quantity</td>
                                            <td>Unit Price</td>
                                            <td>Discount</td>
                                            <td>Total Price</td>
                                            <td>Action</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($result->num_rows > 0): ?>
                                            <?php while ($row = $result->fetch_assoc()): ?>
                                                <tr>
                                                    <td><?= $count++ ?></td>
                                                    <td><?= htmlspecialchars($row['order_id']) ?></td>
                                                    <td><?= date("Y.m.d", strtotime($row['order_date'])) ?></td>
                                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                                    <td><?= htmlspecialchars($row['phone']) ?></td>
                                                    <td>
                                                        <?php if (!empty($row['nic_file'])): ?>
                                                            <?php 
                                                            $baseUrl = "http://" . $_SERVER['HTTP_HOST'] . "/D%20Mega%20Store%20New/upload/";
                                                            $fileUrl = $baseUrl . basename($row['nic_file']);
                                                            ?>
                                                            <a href="<?= $fileUrl ?>" target="_blank">View NIC</a>
                                                        <?php else: ?>
                                                            N/A
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if (!empty($row['bill_file'])): ?>
                                                            <?php 
                                                            $baseUrl = "http://" . $_SERVER['HTTP_HOST'] . "/D%20Mega%20Store%20New/upload/";
                                                            $fileUrl = $baseUrl . basename($row['bill_file']);
                                                            ?>
                                                            <a href="<?= $fileUrl ?>" target="_blank">View Bill</a>
                                                        <?php else: ?>
                                                            N/A
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                                                    <td class="underSpecefic">
                                                        <a href="DashProductDetails.php?id=<?= intval($row['product_id']) ?>"
                                                            style="text-decoration:none; color:inherit;">
                                                            <?= htmlspecialchars($row['product_code'] ?? 'N/A') ?>
                                                        </a>
                                                    </td>
                                                    <td><?= htmlspecialchars($row['quantity']) ?></td>
                                                    <td><?= htmlspecialchars($row['unit_price']) ?></td>
                                                    <td><?= htmlspecialchars($row['discount']) ?></td>
                                                    <td><?= htmlspecialchars($row['total_price']) ?></td>
                                                    <td>
                                                        <button class="gotit btn btn-success gotit-btn"
                                                            data-order-id="<?= $row['order_id'] ?>">
                                                            Got It
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="14" style="text-align:center; color:red;">No orders found.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                                <div class="pagination">
                                    <?php if ($page > 1): ?>
                                        <a href="#" data-page="<?= $page - 1 ?>">&laquo; Prev</a>
                                    <?php endif; ?>
                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <a href="#" data-page="<?= $i ?>"
                                            style="<?= ($i == $page) ? 'font-weight:bold;color:red;' : '' ?>"><?= $i ?></a>
                                    <?php endfor; ?>
                                    <?php if ($page < $total_pages): ?>
                                        <a href="#" data-page="<?= $page + 1 ?>">Next &raquo;</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Today's Summary -->
                    <div class="summary-list-div" id="todaySummary" style="display: none; margin-top: 20px;">
                        <div class="summary-list-items">
                            <h2 style="text-align:center; margin:10px 0;">Today's Summary - <?= date('F j, Y') ?></h2>

                            <!-- Daily Summary Cards -->
                            <div class="daily-summary-cards">
                                <div class="summary-card">
                                    <h4>Today's Revenue</h4>
                                    <div class="value">₹<?= number_format($daily_summary['total_sales'], 2) ?></div>
                                </div>
                                <div class="summary-card">
                                    <h4>Transactions</h4>
                                    <div class="value"><?= $daily_summary['total_transactions'] ?></div>
                                </div>
                                <div class="summary-card">
                                    <h4>Average Sale</h4>
                                    <div class="value">₹<?= number_format($daily_summary['average_sale'], 2) ?></div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="salesatartFinish">
                                <form method="post" style="display: inline;">
                                    <input type="text" name="customer_name" placeholder="Customer Name (Optional)"
                                        style="padding: 8px; margin-right: 10px;">
                                    <button type="submit" name="start_sale">Start New Sale</button>
                                </form>

                                <?php if ($current_sale_id !== null): ?>
                                    <form method="post" style="display: inline;">
                                        <button type="submit" name="complete_sale">Complete Current Sale</button>
                                    </form>
                                <?php endif; ?>
                            </div>

                            <!-- Active Sale -->
                            <?php if ($current_sale_id !== null): ?>
                                <div class="summary-item">
                                    <h3 style="text-align:center;">Active Sale No: <?= $current_sale_id ?></h3>
                                    <table>
                                        <thead>
                                            <tr>
                                                <td>No</td>
                                                <td>Unit Count</td>
                                                <td>Product Code</td>
                                                <td>Per Unit Price</td>
                                                <td>Selling Price</td>
                                                <td>Discount</td>
                                                <td>Total Price</td>
                                                <td>Action</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (count($current_items) > 0): ?>
                                                <?php foreach ($current_items as $index => $item): ?>
                                                    <tr>
                                                        <td><?= $index + 1 ?></td>
                                                        <td><?= $item['unit_count'] ?></td>
                                                        <td class="underSpecefic"><?= htmlspecialchars($item['product_code']) ?>
                                                        </td>
                                                        <td>₹<?= number_format($item['unit_price'], 2) ?></td>
                                                        <td>₹<?= number_format($item['selling_price'], 2) ?></td>
                                                        <td>₹<?= number_format($item['discount'], 2) ?></td>
                                                        <td>₹<?= number_format($item['total_price'], 2) ?></td>
                                                        <td>
                                                            <a href="?return_item=<?= $item['item_id'] ?>">
                                                                <button id="return">Return</button>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="8" style="text-align: center;">No items added yet</td>
                                                </tr>
                                            <?php endif; ?>

                                            <!-- Total Row -->
                                            <tr style="font-weight:bold; background:#f9f9f9;">
                                                <td colspan="6" style="text-align:right;">Total for Sale No
                                                    <?= $current_sale_id ?>:
                                                </td>
                                                <td>₹<?= number_format($current_total, 2) ?></td>
                                                <td></td>
                                            </tr>

                                            <!-- Add Product Row -->
                                            <tr>
                                                <form method="post">
                                                    <input type="hidden" name="add_item" value="1">
                                                    <td></td>
                                                    <td><input type="number" name="unit_count" placeholder="Unit Count"
                                                            min="1" required></td>
                                                    <td><input type="text" name="product_code" placeholder="Product Code"
                                                            required></td>
                                                    <td><input type="number" name="unit_price" placeholder="Per Unit Price"
                                                            step="0.01" required></td>
                                                    <td><input type="number" name="selling_price"
                                                            placeholder="Selling Price" step="0.01" required></td>
                                                    <td><input type="number" name="discount" placeholder="Discount"
                                                            step="0.01" value="0"></td>
                                                    <td colspan="2"><button type="submit" id="addBtn">Add</button></td>
                                                </form>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>

                            <!-- Recent Sales -->
                            <div class="summary-item" style="margin-top:25px;">
                                <h3 style="text-align:center;">Recent Sales</h3>
                                <table>
                                    <thead>
                                        <tr>
                                            <td>Sale No</td>
                                            <td>Customer</td>
                                            <td>Date</td>
                                            <td>Total Amount</td>
                                            <td>Action</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($recent_sales && $recent_sales->num_rows > 0): ?>
                                            <?php while ($sale = $recent_sales->fetch_assoc()): ?>
                                                <tr>
                                                    <td><?= $sale['sale_id'] ?></td>
                                                    <td><?= htmlspecialchars($sale['customer_name'] ?: 'Walk-in') ?></td>
                                                    <td><?= date('Y-m-d', strtotime($sale['sale_date'])) ?></td>
                                                    <td>₹<?= number_format($sale['total_amount'], 2) ?></td>
                                                    <td>
                                                        <a href="?remove_sale=<?= $sale['sale_id'] ?>"
                                                            onclick="return confirm('Are you sure you want to remove this sale?')">
                                                            <button id="remove">Remove</button>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" style="text-align: center;">No recent sales</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                    <!-- Monthly Summary -->
                    <div class="summary-list-div" id="monthlySummary" style="display: none;">
                        <div class="summary-list-items">
                            <h2 style="text-align:center; margin:10px 0;">Monthly Sales Summary - <?= date('F Y') ?>
                            </h2>

                            <!-- Monthly Summary Cards -->
                            <div class="daily-summary-cards">
                                <div class="summary-card">
                                    <h4>Monthly Revenue</h4>
                                    <div class="value">₹<?= number_format($monthly_summary['total_sales'], 2) ?></div>
                                </div>
                                <div class="summary-card">
                                    <h4>Monthly Transactions</h4>
                                    <div class="value"><?= $monthly_summary['total_transactions'] ?></div>
                                </div>
                                <div class="summary-card">
                                    <h4>Average Sale</h4>
                                    <div class="value">₹<?= number_format($monthly_summary['average_sale'], 2) ?></div>
                                </div>
                            </div>

                            <div class="summary-item">
                                <table id="incomeTable">
                                    <thead>
                                        <tr>
                                            <td>No</td>
                                            <td>Sale ID</td>
                                            <td>Customer</td>
                                            <td>Date</td>
                                            <td>Total Amount</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $month_sales = $mysqli->query("
                                            SELECT sale_id, customer_name, sale_date, total_amount 
                                            FROM sales 
                                            WHERE status = 'completed' 
                                            AND DATE_FORMAT(sale_date, '%Y-%m') = '" . date('Y-m') . "'
                                            ORDER BY sale_date DESC
                                        ");

                                        $count = 1;
                                        if ($month_sales && $month_sales->num_rows > 0):
                                            while ($sale = $month_sales->fetch_assoc()):
                                                ?>
                                                <tr>
                                                    <td><?= $count++ ?></td>
                                                    <td><?= $sale['sale_id'] ?></td>
                                                    <td><?= htmlspecialchars($sale['customer_name'] ?: 'Walk-in') ?></td>
                                                    <td><?= date('Y-m-d', strtotime($sale['sale_date'])) ?></td>
                                                    <td>₹<?= number_format($sale['total_amount'], 2) ?></td>
                                                </tr>
                                            <?php endwhile; else: ?>
                                            <tr>
                                                <td colspan="5" style="text-align: center;">No sales for this month</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" style="text-align:right; font-weight:bold;">Total Monthly
                                                Income</td>
                                            <td style="font-weight:bold;">
                                                ₹<?= number_format($monthly_summary['total_sales'], 2) ?></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Income Summary -->
                    <div class="summary-list-div" id="incomeSummary" style="display: none;">
                        <div class="summary-list-items">
                            <h2 style="text-align:center; margin:10px 0;">Income Summary - Last 30 Days</h2>

                            <div class="summary-item">
                                <table id="incomeSummaryTable">
                                    <thead>
                                        <tr>
                                            <td>No</td>
                                            <td>Date</td>
                                            <td>Transactions</td>
                                            <td>Units Sold</td>
                                            <td>Total Income</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($income_data)): ?>
                                            <?php $count = 1; ?>
                                            <?php foreach ($income_data as $income): ?>
                                                <tr>
                                                    <td><?= $count++ ?></td>
                                                    <td><?= $income['sale_date'] ?></td>
                                                    <td><?= $income['transaction_count'] ?></td>
                                                    <td><?= $income['total_quantity'] ?></td>
                                                    <td class="totalpriceOfincome">
                                                        ₹<?= number_format($income['total_income'], 2) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" style="text-align: center;">No income data available</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" style="text-align:right; font-weight:bold;">Total Net Income
                                            </td>
                                            <td style="font-weight:bold;" id="totalIncome">
                                                ₹<?= number_format($total_income, 2) ?></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Cost Summary -->
                    <div class="summary-list-div" id="costSummary" style="display: none;">
                        <div class="summary-list-items">
                            <h2 style="text-align:center; margin:10px 0;">Cost Summary - <?= date('F Y') ?></h2>

                            <!-- Add Expense Form -->
                            <div class="add-expense-form">
                                <h3 style="margin-top: 0;">Add New Expense</h3>
                                <form method="post">
                                    <div
                                        style="display: grid; grid-template-columns: 1fr 1fr 2fr 1fr auto; gap: 10px; align-items: end;">
                                        <div>
                                            <label>Date:</label>
                                            <input type="date" name="expense_date" value="<?= date('Y-m-d') ?>"
                                                required>
                                        </div>
                                        <div>
                                            <label>Type:</label>
                                            <select name="expense_type" required>
                                                <option value="">Select Type</option>
                                                <option value="Product Purchase">Product Purchase</option>
                                                <option value="Rent">Rent</option>
                                                <option value="Utilities">Utilities</option>
                                                <option value="Salaries">Salaries</option>
                                                <option value="Marketing">Marketing</option>
                                                <option value="Maintenance">Maintenance</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label>Description:</label>
                                            <input type="text" name="description" placeholder="Expense description"
                                                required>
                                        </div>
                                        <div>
                                            <label>Amount (₹):</label>
                                            <input type="number" name="amount" step="0.01" min="0" placeholder="0.00"
                                                required>
                                        </div>
                                        <div>
                                            <button type="submit" name="add_expense"
                                                style="padding: 8px 15px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                                                Add Expense
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="summary-item">
                                <table id="costTabeleSummary">
                                    <thead>
                                        <tr>
                                            <td>No</td>
                                            <td>Date</td>
                                            <td>Expense Type</td>
                                            <td>Description</td>
                                            <td>Amount (₹)</td>
                                            <td>Action</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($cost_data)): ?>
                                            <?php $count = 1; ?>
                                            <?php foreach ($cost_data as $cost): ?>
                                                <tr>
                                                    <td><?= $count++ ?></td>
                                                    <td><?= $cost['expense_date'] ?></td>
                                                    <td><?= $cost['expense_type'] ?></td>
                                                    <td><?= htmlspecialchars($cost['description']) ?></td>
                                                    <td class="totalCostOfType">₹<?= number_format($cost['amount'], 2) ?></td>
                                                    <td>
                                                        <form method="post" style="display: inline;">
                                                            <input type="hidden" name="delete_expense"
                                                                value="<?= $cost['id'] ?>">
                                                            <button type="submit" onclick="return confirm('Are you sure?')"
                                                                style="padding: 5px 10px; background: #dc3545; color: white; border: none; border-radius: 3px; cursor: pointer;">
                                                                Remove
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" style="text-align: center;">No expenses recorded</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" style="text-align:right; font-weight:bold;">Total Cost</td>
                                            <td style="font-weight:bold;" id="totalCost">
                                                ₹<?= number_format($total_cost, 2) ?></td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Profit Summary -->
                    <div class="summary-list-div" id="profitSummary" style="display: none;">
                        <div class="summary-list-items">
                            <h2 style="text-align:center; margin:10px 0;">Profit Summary - Last 30 Days</h2>

                            <!-- Profit Overview Cards -->
                            <div class="daily-summary-cards">
                                <div class="summary-card">
                                    <h4>Total Income</h4>
                                    <div class="value" style="color: #28a745;">
                                        ₹<?= number_format($total_income_profit, 2) ?></div>
                                </div>
                                <div class="summary-card">
                                    <h4>Total Cost</h4>
                                    <div class="value" style="color: #dc3545;">
                                        ₹<?= number_format($total_cost_profit, 2) ?></div>
                                </div>
                                <div class="summary-card">
                                    <h4>Net Profit</h4>
                                    <div class="value" style="color: #ffc107;">₹<?= number_format($total_profit, 2) ?>
                                    </div>
                                </div>
                            </div>

                            <div class="summary-item">
                                <table id="profitTable">
                                    <thead>
                                        <tr>
                                            <td>No</td>
                                            <td>Date</td>
                                            <td>Total Income (₹)</td>
                                            <td>Total Cost (₹)</td>
                                            <td>Profit (₹)</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($profit_data)): ?>
                                            <?php $count = 1; ?>
                                            <?php foreach ($profit_data as $profit): ?>
                                                <tr>
                                                    <td><?= $count++ ?></td>
                                                    <td><?= $profit['sale_date'] ?></td>
                                                    <td class="income">₹<?= number_format($profit['total_income'], 2) ?></td>
                                                    <td class="cost">₹<?= number_format($profit['total_cost'], 2) ?></td>
                                                    <td
                                                        class="profit <?= $profit['profit'] >= 0 ? 'profit-positive' : 'profit-negative' ?>">
                                                        ₹<?= number_format($profit['profit'], 2) ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" style="text-align: center;">No profit data available</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" style="text-align:right; font-weight:bold;">Total Profit
                                            </td>
                                            <td style="font-weight:bold; color: <?= $total_profit >= 0 ? '#28a745' : '#dc3545' ?>"
                                                id="totalProfit">
                                                ₹<?= number_format($total_profit, 2) ?>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- USER DETAILS SECTION - UPDATED -->
                    <div class="summary-list-div" id="userDetails" style="display: none;">
                        <div class="summary-list-items">
                            <h2 style="text-align:center; margin:10px 0;">Customer Details</h2>

                            <div class="admin-product-search">
                                <input type="text" placeholder="Search by Name or Email" id="userNameInput">
                                <i class="bi bi-search" id="userSearchBtn"></i>
                            </div>

                            <div class="summary-item">
                                <div id="userTableContainer">
                                    <!-- User table will be loaded here via AJAX -->
                                    <p style="text-align:center; padding:20px;">Loading user data...</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Feedback Details -->
                    <div class="user-list-div" id="userFeedback" style="display: none;">
                        <div class="user-list-items">
                            <div class="user-item">
                                <div id="feedbackTableContainer">
                                    <!-- Feedback table will be loaded here via AJAX -->
                                    <p style="text-align:center; padding:20px;">Loading feedback data...</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Enquery Details -->
                    <div class="user-list-div" id="userEnquery" style="display: none;">
                        <div class="user-list-items">
                            <div class="user-item">
                                <div id="enquiryTableContainer">
                                    <!-- Enquiry table will be loaded here via AJAX -->
                                    <p style="text-align:center; padding:20px;">Loading enquiry data...</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Subscription List Details - UPDATED -->
                    <div class="user-list-div" id="userSuscription" style="display: none;">
                        <div class="user-list-items">
                            <div class="user-item">
                                <div id="subscriptionTableContainer">
                                    <!-- Subscription table will be loaded here via AJAX -->
                                    <p style="text-align:center; padding:20px;">Loading subscription data...</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <!-- Main product List End -->


    <!-- Pop Up For Reorder Form Fill -->
    <div class="popup-for-reorder" style="display: none;">
        <div class="popup-reorder-form">
            <div class="pop-up-form-order">
                <div class="close-popup-reorder-form">
                    <i class="bi bi-x-square"></i>
                </div>
                <form class="form" method="post" action="">
                    <input type="hidden" name="product_id" id="popup-product-id">

                    <div class="order-confirm-form floating-label">
                        <input id="product-type" type="text" readonly>
                        <label for="product-type">Product Type :-</label>
                    </div>

                    <div class="order-confirm-form floating-label">
                        <input id="product-name" type="text" readonly>
                        <label for="product-name">Product Name :-</label>
                    </div>

                    <div class="order-confirm-form floating-label">
                        <input id="product-code" type="text" readonly>
                        <label for="product-code">Product Code :-</label>
                    </div>

                    <div class="order-confirm-form floating-label">
                        <input type="number" name="reorder_count" id="reorder-count" required>
                        <label for="reorder-count">Reorder Count :-</label>
                        <h3 id="available-count"></h3>
                    </div>

                    <div class="order-confirm-form floating-label">
                        <button class="order-Deatils-submit" type="submit" name="submit_reorder">Submit</button>
                    </div>
                    <div class="order-confirm-form floating-label">
                        <button type="reset">Clear All</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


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
                <a href="adminLogin.php?action=logout"
                    style="color: white; text-decoration: none; font-size: 1em; font-weight: 600; padding: 8px 16px; border: 1px solid rgba(255,255,255,0.3); border-radius: 4px; transition: all 0.3s;"
                    onclick="return confirm('Are you sure you want to logout?');">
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
        // All JavaScript is now in admin.js
        // The initDashboard() function will automatically initialize everything

        // Enhanced initialization with error handling and debugging
        document.addEventListener('DOMContentLoaded', function () {
            console.log('🔄 Dashboard initialization starting...');

            // Check if admin.js is properly loaded
            if (typeof initDashboard === 'function') {
                console.log('✅ initDashboard function found, initializing dashboard...');
                try {
                    initDashboard();
                    console.log('✅ Dashboard initialization completed successfully!');
                } catch (error) {
                    console.error('❌ Error during dashboard initialization:', error);
                    showErrorNotification('Dashboard initialization failed: ' + error.message);
                }
            } else {
                console.error('❌ initDashboard function not found!');
                console.log('🔍 Checking for admin.js script...');

                // Check if admin.js is loaded
                const scripts = Array.from(document.getElementsByTagName('script'));
                const adminScript = scripts.find(script => script.src && script.src.includes('admin.js'));

                if (!adminScript) {
                    console.error('❌ admin.js script not found in the page!');
                    showErrorNotification('Critical error: admin.js not loaded. Please check the file path.');
                } else {
                    console.log('✅ admin.js found at:', adminScript.src);
                    console.log('⚠️ But initDashboard function is not available. Possible JavaScript errors in admin.js');
                    showErrorNotification('JavaScript errors detected in admin.js. Please check browser console.');
                }

                // Attempt fallback initialization
                attemptFallbackInitialization();
            }
        });

        // Fallback initialization if main init fails
        function attemptFallbackInitialization() {
            console.log('🔄 Attempting fallback initialization...');

            try {
                // Try to initialize basic navigation
                if (typeof initDashboardSections === 'function') {
                    initDashboardSections();
                    console.log('✅ Basic navigation initialized');
                }

                // Try to initialize calculations
                if (typeof updateMonthlyTotal === 'function') updateMonthlyTotal();
                if (typeof updateIncomeTotal === 'function') updateIncomeTotal();
                if (typeof updateCostTotal === 'function') updateCostTotal();
                if (typeof updateProfits === 'function') updateProfits();

                // Try to initialize basic navigation functions
                if (typeof initStaffPage === 'function') initStaffPage();
                if (typeof initPromotionLink === 'function') initPromotionLink();
                if (typeof initNewProduct === 'function') initNewProduct();
                if (typeof partnerDisplay === 'function') partnerDisplay();
                if (typeof homeLocation === 'function') homeLocation();

                console.log('✅ Fallback initialization completed');
            } catch (fallbackError) {
                console.error('❌ Fallback initialization also failed:', fallbackError);
            }
        }

        // Error notification function
        function showErrorNotification(message) {
            // Remove any existing error notifications
            const existingNotifications = document.querySelectorAll('.error-notification');
            existingNotifications.forEach(notification => notification.remove());

            const notification = document.createElement('div');
            notification.className = 'error-notification';
            notification.innerHTML = `
            <div style="
                position: fixed;
                top: 20px;
                right: 20px;
                background: #dc3545;
                color: white;
                padding: 15px 20px;
                border-radius: 5px;
                font-weight: bold;
                z-index: 10000;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                max-width: 400px;
                border-left: 4px solid #ff6b6b;
            ">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 18px;">⚠️</span>
                    <span>${message}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" style="
                    background: none;
                    border: none;
                    color: white;
                    font-size: 18px;
                    cursor: pointer;
                    margin-left: auto;
                ">×</button>
            </div>
        `;
            document.body.appendChild(notification);

            // Auto-remove after 10 seconds
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 10000);
        }

        // Success notification function
        function showSuccessNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'success-notification';
            notification.innerHTML = `
            <div style="
                position: fixed;
                top: 20px;
                right: 20px;
                background: #28a745;
                color: white;
                padding: 15px 20px;
                border-radius: 5px;
                font-weight: bold;
                z-index: 10000;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                max-width: 400px;
                border-left: 4px solid #51cf66;
            ">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 18px;">✅</span>
                    <span>${message}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" style="
                    background: none;
                    border: none;
                    color: white;
                    font-size: 18px;
                    cursor: pointer;
                    margin-left: auto;
                ">×</button>
            </div>
        `;
            document.body.appendChild(notification);

            // Auto-remove after 5 seconds
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 5000);
        }

        // Global error handler for better debugging
        window.addEventListener('error', function (e) {
            console.group('🚨 JavaScript Error Detected');
            console.error('Error:', e.error);
            console.error('File:', e.filename);
            console.error('Line:', e.lineno, 'Column:', e.colno);
            console.error('Message:', e.message);
            console.groupEnd();

            // Show user-friendly error message for critical errors
            if (e.error && e.error.message && e.error.message.includes('admin.js')) {
                showErrorNotification('JavaScript error in admin.js. Please refresh the page.');
            }
        });

        // Handle page unload to clean up
        window.addEventListener('beforeunload', function () {
            console.log('🧹 Cleaning up dashboard...');
            // Add any cleanup logic here if needed
        });

        // Additional initialization for dynamically loaded content
        window.addEventListener('load', function () {
            console.log('📄 Page fully loaded, performing final checks...');

            // Re-run calculations after all content is loaded
            setTimeout(function () {
                if (typeof updateMonthlyTotal === 'function') {
                    updateMonthlyTotal();
                    console.log('📊 Monthly totals recalculated');
                }
                if (typeof updateIncomeTotal === 'function') {
                    updateIncomeTotal();
                    console.log('💰 Income totals recalculated');
                }
                if (typeof updateCostTotal === 'function') {
                    updateCostTotal();
                    console.log('📉 Cost totals recalculated');
                }
                if (typeof updateProfits === 'function') {
                    updateProfits();
                    console.log('📈 Profit totals recalculated');
                }

                // Show success message if everything loaded properly
                if (typeof initDashboard === 'function') {
                    showSuccessNotification('Dashboard loaded successfully!');
                }
            }, 1000);
        });

        // Debug function to check available functions (can be called from browser console)
        window.debugDashboard = function () {
            console.group('🔧 Dashboard Debug Information');
            console.log('initDashboard:', typeof initDashboard);
            console.log('initDashboardSections:', typeof initDashboardSections);
            console.log('updateMonthlyTotal:', typeof updateMonthlyTotal);
            console.log('updateIncomeTotal:', typeof updateIncomeTotal);
            console.log('updateCostTotal:', typeof updateCostTotal);
            console.log('updateProfits:', typeof updateProfits);

            // Check if essential elements exist
            console.log('sidebarDash:', document.querySelector('.sidebar-dash') ? '✅ Found' : '❌ Missing');
            console.log('dashboard sections:', document.querySelectorAll('.summary-list-div').length + ' found');
            console.log('product list:', document.querySelector('.admin-dashboard-product-list') ? '✅ Found' : '❌ Missing');
            console.groupEnd();
        };

        // Export functions to global scope for debugging
        window.showErrorNotification = showErrorNotification;
        window.showSuccessNotification = showSuccessNotification;

        console.log('🎯 Dashboard script loaded. Waiting for DOMContentLoaded...');
        initDashboardChartsSystem();
    </script>
</body>

</html>

<?php
// Close database connection
$mysqli->close();
ob_end_flush();
?>`