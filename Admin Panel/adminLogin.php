<?php
session_start();

// Database configuration
$host = '127.0.0.1';
$dbname = 'd_mega_store';
$username = 'root'; // Change as per your DB config
$password = ''; // Change as per your DB config

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Check if admin table exists, if not create it
function createAdminTable($pdo) {
    $checkTable = $pdo->query("SHOW TABLES LIKE 'admin_users'")->rowCount();
    
    if ($checkTable == 0) {
        $createTableSQL = "
        CREATE TABLE `admin_users` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `username` varchar(100) NOT NULL,
          `email` varchar(150) NOT NULL,
          `password` varchar(255) NOT NULL,
          `role` enum('super_admin','admin','moderator') DEFAULT 'admin',
          `is_active` tinyint(1) DEFAULT 1,
          `last_login` timestamp NULL DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          UNIQUE KEY `email` (`email`),
          UNIQUE KEY `username` (`username`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
        ";
        $pdo->exec($createTableSQL);
        
        // Insert default admin user (password: AsRi@2002)
        $hashedPassword = password_hash('AsRi@2002', PASSWORD_DEFAULT);
        $insertAdminSQL = "
        INSERT INTO `admin_users` (`username`, `email`, `password`, `role`) VALUES 
        ('admindmegastore', 'admindmegastore@gmail.com', '$hashedPassword', 'super_admin')
        ";
        $pdo->exec($insertAdminSQL);
    }
}

// Create admin table if it doesn't exist
createAdminTable($pdo);

// Handle logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    unset($_SESSION['admin_logged_in']);
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_email']);
    unset($_SESSION['admin_role']);
    unset($_SESSION['admin_username']);
    $success = "You have been successfully logged out.";
}

// Handle login form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    // Validate inputs
    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password";
    } else {
        // Check admin credentials
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE email = ? AND is_active = 1");
        $stmt->execute([$email]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin && password_verify($password, $admin['password'])) {
            // Admin login successful
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_role'] = $admin['role'];
            $_SESSION['admin_username'] = $admin['username'];
            
            // Update last login
            $update_stmt = $pdo->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?");
            $update_stmt->execute([$admin['id']]);
            
            // Redirect to admin dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password";
        }
    }
}

// Check if admin is already logged in, redirect to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
    exit();
}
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
    <title>Admin Login - D Mega Store</title>
    <style>
        .error-message {
            color: red;
            background: #ffe6e6;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid red;
            text-align: center;
        }
        
        .success-message {
            color: green;
            background: #e6ffe6;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid green;
            text-align: center;
        }
        
        .admin-login-title {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            position: relative;
        }
        
        .admin-login-title:after {
            content: '';
            display: block;
            width: 50px;
            height: 3px;
            background: red;
            margin: 10px auto;
        }
        
        .security-notice {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 15px;
            text-align: center;
            font-size: 0.9em;
            color: #856404;
        }
        
        .security-notice i {
            color: #f39c12;
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <nav id="navbar" style="margin-bottom: 5px;">
        <div class="searchbar">
            <div class="serach-contents">
                <div class="logo-name">
                    <img src="../IMG/DMs Logo.png" alt="">
                    <h1>D MEGA STORE</h1>
                </div>
                <div class="searchbar-i">
                    <div class="searchbar-i">
                        <i class="bi bi-house-door-fill" style="color: #ffffff; font-size: 2.2em; cursor: pointer;" onclick="window.location.href='../index.php'"></i>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <div class="login-page">
            <div class="login-page-divs">
                <div class="login-page-contents">
                    <div class="login-page-img">
                        <img src="https://static.vecteezy.com/system/resources/previews/020/101/791/non_2x/admin-login-blue-gradient-concept-icon-administrator-account-learning-management-system-access-abstract-idea-thin-line-illustration-isolated-outline-drawing-vector.jpg" alt="Admin Login">
                    </div>
                    <div class="login-register-content">
                        <div class="login-form">
                            <form action="" method="POST">
                                <h2 class="admin-login-title">Admin Login</h2>
                                
                                <!-- Security Notice -->
                                <div class="security-notice">
                                    <i class="fas fa-shield-alt"></i>
                                    Restricted Access - Authorized Personnel Only
                                </div>
                                
                                <?php if (isset($error) && !empty($error)): ?>
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (isset($success) && !empty($success)): ?>
                                    <div class="success-message">
                                        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="login-content">
                                    <div class="order-confirm-form floating-label">
                                        <input type="email" id="email" name="email" required placeholder="" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                        <label for="email">Admin Email :-</label>
                                    </div>
                                    <div class="order-confirm-form floating-label">
                                        <input type="password" id="password" name="password" required placeholder="">
                                        <label for="password">Password :-</label>
                                    </div>
                                    <div class="login-register-btn-div">
                                        <button type="submit" name="login">Login to Admin Panel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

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
            <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 12px;">
                <img src="../IMG/DMs Logo.png" alt="" style="height: 28px; width: auto;">
                <h1 style="margin: 0; font-size: 1.3em; font-weight: bold; letter-spacing: 0.5px;">
                    D MEGA STORE <span style="font-size: 0.9em; opacity: 0.9;">| Admin Panel</span>
                </h1>
            </div>
            <div style="display: flex; justify-content: center; gap: 40px; margin-bottom: 12px;">
                <a href="../index.php" style="color: white; text-decoration: none; font-size: 1em; font-weight: 600; padding: 8px 16px; border: 1px solid rgba(255,255,255,0.3); border-radius: 4px; transition: all 0.3s;">
                    <i class="bi bi-house-door-fill"></i> Home
                </a>
            </div>
            <div style="text-align: center; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 10px;">
                <p style="margin: 0; font-size: 0.75em; color: white; opacity: 0.8;">
                    &copy; 2024 D Mega Store | Digital Mega Store PVT LTD
                </p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Admin Login Page Loaded - Secure Access');
            
            // Clear any pre-filled values for security
            document.getElementById('email').value = '';
            document.getElementById('password').value = '';
            
            // Add security features
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;
                
                // Basic client-side validation
                if (!email || !password) {
                    e.preventDefault();
                    alert('Please enter both email and password');
                    return false;
                }
            });
        });
    </script>
</body>
</html>