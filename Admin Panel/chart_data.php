<?php
session_start();

// Database configuration
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "d_mega_store";

// Set header first
header('Content-Type: application/json');

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

$chart_type = $_GET['chart_type'] ?? 'sales';

switch($chart_type) {
    case 'sales':
        getSalesData($mysqli);
        break;
    case 'inventory':
        getInventoryData($mysqli);
        break;
    case 'products':
        getProductsData($mysqli);
        break;
    case 'revenue':
        getRevenueData($mysqli);
        break;
    default:
        echo json_encode(['error' => 'Invalid chart type']);
}

function getSalesData($db) {
    // Get sales data from sales table
    $sql = "SELECT 
                DATE_FORMAT(sale_date, '%b') as month,
                SUM(total_amount) as total_sales,
                COUNT(*) as transaction_count
            FROM sales 
            WHERE status = 'completed'
            GROUP BY DATE_FORMAT(sale_date, '%Y-%m'), month
            ORDER BY sale_date DESC 
            LIMIT 6";
    
    $result = $db->query($sql);
    $data = [
        'labels' => [],
        'sales' => [],
        'transactions' => []
    ];
    
    if ($result && $result->num_rows > 0) {
        $rows = [];
        while($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        // Reverse to show chronological order
        $rows = array_reverse($rows);
        
        foreach($rows as $row) {
            $data['labels'][] = $row['month'];
            $data['sales'][] = (float)$row['total_sales'];
            $data['transactions'][] = (int)$row['transaction_count'];
        }
    } else {
        // Demo data if no sales
        $data = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            'sales' => [120000, 190000, 150000, 180000, 220000, 250000],
            'transactions' => [15, 22, 18, 25, 30, 28]
        ];
    }
    
    echo json_encode($data);
}

function getInventoryData($db) {
    // Get inventory from product_details table
    $sql = "SELECT 
                product_type,
                SUM(product_count) as total_quantity
            FROM product_details 
            WHERE available = 'In Stock'
            GROUP BY product_type
            ORDER BY total_quantity DESC";
    
    $result = $db->query($sql);
    $data = [
        'labels' => [],
        'quantities' => []
    ];
    
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $data['labels'][] = ucfirst($row['product_type']);
            $data['quantities'][] = (int)$row['total_quantity'];
        }
    } else {
        // Demo data if no products
        $data = [
            'labels' => ['Electronics', 'Furniture', 'IT', 'Appliances', 'TV/Audio'],
            'quantities' => [45, 32, 28, 50, 22]
        ];
    }
    
    echo json_encode($data);
}

function getProductsData($db) {
    // Get product performance from product_details and sold tables
    $sql = "SELECT 
                p.product_name,
                p.product_count as in_stock,
                COALESCE(SUM(s.quantity), 0) as total_sold,
                p.selling_price
            FROM product_details p
            LEFT JOIN sold s ON p.id = s.product_id
            GROUP BY p.id, p.product_name, p.product_count, p.selling_price
            ORDER BY total_sold DESC, in_stock DESC 
            LIMIT 8";
    
    $result = $db->query($sql);
    $data = [
        'labels' => [],
        'sold' => [],
        'revenue' => []
    ];
    
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $data['labels'][] = substr($row['product_name'], 0, 15) . '...';
            $data['sold'][] = (int)$row['total_sold'];
            $data['revenue'][] = (float)$row['selling_price'] * (int)$row['total_sold'];
        }
    } else {
        // Demo data if no products
        $data = [
            'labels' => ['Laptop Dell', 'Sofa Set', 'TV Sony', 'Washing Mach', 'Mobile'],
            'sold' => [25, 18, 15, 12, 8],
            'revenue' => [450000, 270000, 345000, 180000, 120000]
        ];
    }
    
    echo json_encode($data);
}

function getRevenueData($db) {
    // Get revenue data from sales and expenses tables
    $sql = "SELECT 
                DATE_FORMAT(s.sale_date, '%b') as month,
                SUM(s.total_amount) as total_income,
                COALESCE(SUM(e.amount), 0) as total_cost
            FROM sales s
            LEFT JOIN expenses e ON DATE(e.expense_date) = DATE(s.sale_date)
            WHERE s.status = 'completed'
            GROUP BY DATE_FORMAT(s.sale_date, '%Y-%m'), month
            ORDER BY s.sale_date DESC 
            LIMIT 6";
    
    $result = $db->query($sql);
    $data = [
        'labels' => [],
        'income' => [],
        'cost' => [],
        'profit' => []
    ];
    
    if ($result && $result->num_rows > 0) {
        $rows = [];
        while($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        // Reverse to show chronological order
        $rows = array_reverse($rows);
        
        foreach($rows as $row) {
            $income = (float)$row['total_income'];
            $cost = (float)$row['total_cost'];
            $profit = $income - $cost;
            
            $data['labels'][] = $row['month'];
            $data['income'][] = $income;
            $data['cost'][] = $cost;
            $data['profit'][] = $profit;
        }
    } else {
        // Demo data if no revenue data
        $data = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            'income' => [450000, 520000, 480000, 550000, 620000, 580000],
            'cost' => [270000, 312000, 288000, 330000, 372000, 348000],
            'profit' => [180000, 208000, 192000, 220000, 248000, 232000]
        ];
    }
    
    echo json_encode($data);
}

$mysqli->close();
?>