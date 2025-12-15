<?php
session_start();

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "d_mega_store";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Database connection failed: " . $conn->connect_error);
}

// Helper: sanitize input
function clean($data)
{
  return htmlspecialchars(trim($data));
}

// REGISTER
if (isset($_POST['register'])) {
  $name = clean($_POST['name']);
  $email = filter_var(clean($_POST['email']), FILTER_SANITIZE_EMAIL);
  $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

  $stmt = $conn->prepare("SELECT id FROM register WHERE email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    echo "<script>alert('Email already exists! Please login.');</script>";
  } else {
    $stmt2 = $conn->prepare("INSERT INTO register (name,email,password,login_type) VALUES(?,?,?,?)");
    $login_type = 'manual';
    $stmt2->bind_param("ssss", $name, $email, $password, $login_type);
    $stmt2->execute();
    echo "<script>alert('Registered successfully! Please login.'); window.location='register.php';</script>";
  }
}

// LOGIN
if (isset($_POST['login'])) {
  $email = filter_var(clean($_POST['email']), FILTER_SANITIZE_EMAIL);
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT * FROM register WHERE email=? AND login_type='manual'");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
      $_SESSION['user_id'] = $row['id'];
      $_SESSION['user_name'] = $row['name'];
      header("Location: index.php");
      exit();
    } else {
      echo "<script>alert('Invalid password!');</script>";
    }
  } else {
    echo "<script>alert('Email not registered! Please register.');</script>";
  }
}

// RESET PASSWORD
if (isset($_POST['reset'])) {
  $email = filter_var(clean($_POST['email']), FILTER_SANITIZE_EMAIL);
  $newPassword = password_hash($_POST['password'], PASSWORD_BCRYPT);

  $stmt = $conn->prepare("SELECT id FROM register WHERE email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $stmt2 = $conn->prepare("UPDATE register SET password=? WHERE email=?");
    $stmt2->bind_param("ss", $newPassword, $email);
    $stmt2->execute();
    echo "<script>alert('Password reset successful! Please login.'); window.location='register.php';</script>";
  } else {
    echo "<script>alert('Email not found!');</script>";
  }
}

// LOGOUT
if (isset($_GET['logout'])) {
  session_destroy();
  header("Location: register.php");
  exit();
}

// GOOGLE LOGIN with JWT
if (isset($_POST['token'])) {
  $token = $_POST['token'];
  $client_id = "786849626525-59aqnpokqplknha95dflfekn2sc825aq.apps.googleusercontent.com";

  $jwt_parts = explode('.', $token);
  if (count($jwt_parts) !== 3) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid token']);
    exit;
  }

  $payload = json_decode(base64_decode(strtr($jwt_parts[1], '-_', '+/')), true);
  if (!$payload || $payload['aud'] != $client_id) {
    echo json_encode(['status' => 'error', 'message' => 'Token not for this app']);
    exit;
  }

  $name = clean($payload['name']);
  $email = filter_var($payload['email'], FILTER_SANITIZE_EMAIL);

  // Check user
  $stmt = $conn->prepare("SELECT * FROM register WHERE email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows == 0) {
    $stmt2 = $conn->prepare("INSERT INTO register (name,email,login_type) VALUES(?,?,?)");
    $login_type = 'google';
    $stmt2->bind_param("sss", $name, $email, $login_type);
    $stmt2->execute();
    $user_id = $conn->insert_id;
  } else {
    $user = $result->fetch_assoc();
    $user_id = $user['id'];
  }

  $_SESSION['user_id'] = $user_id;
  $_SESSION['user_name'] = $name;
  $_SESSION['user_email'] = $email;

  echo json_encode(['status' => 'success']);
  exit();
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
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/css/lightslider.min.css">
  <link rel="stylesheet" href="./SLIDER CSS/slider.css">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/js/lightslider.min.js"></script>
  <script src="https://accounts.google.com/gsi/client" async defer></script>
  <script src="https://cdn.jsdelivr.net/npm/jwt-decode@3.1.2/build/jwt-decode.min.js"></script>
  <title>D Mega Store - Register/Login</title>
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
          <li>Register</li>
        </ul>
      </div>
      <div class="login-page">
        <div class="login-page-divs">
          <div class="login-page-contents">
            <?php
            // Add this at the top of register.php (if not already there)
            $server_name = "localhost";
            $user_name = "root";
            $password = "";
            $db_name = "d_mega_store";
            $conn = new mysqli($server_name, $user_name, $password, $db_name);

            // Function to get image from database
            function getPageImage($conn, $media_type, $media_name, $default_image)
            {
              $sql = "SELECT file_name FROM media_management WHERE media_type = ? AND media_name = ?";
              $stmt = $conn->prepare($sql);
              $stmt->bind_param("ss", $media_type, $media_name);
              $stmt->execute();
              $result = $stmt->get_result();

              if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                return 'upload/' . $row['file_name'];
              }
              return $default_image;
            }

            // Get register page image
            $registerImage = getPageImage($conn, 'productdetailspageimage', 'register_page', 'IMG/Regiister & Login.png');
            ?>

            <div class="login-page-img">
              <img src="<?= $registerImage ?>" alt="Register Page Image" onerror="this.src='IMG/Regiister & Login.png'">
            </div>
            <div class="login-register-content">

              <?php if (isset($_SESSION['user_name'])): ?>
                <div class="welcome-user">
                  <h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
                </div>
              <?php endif; ?>

              <!-- LOGIN FORM -->
              <div class="login-form">
                <form action="" method="post">
                  <h2>Sign In</h2>
                  <div class="login-content">
                    <div class="order-confirm-form floating-label">
                      <input id="email" type="email" name="email" required placeholder="">
                      <label for="email">Email :-</label>
                    </div>
                    <div class="order-confirm-form floating-label">
                      <input type="password" id="password" name="password" required placeholder="">
                      <label for="password">Password :-</label>
                    </div>
                    <div class="logout-forget">
                      <?php if (isset($_SESSION['user_name'])): ?>
                        <a href="register.php?logout=1">Logout</a>
                      <?php endif; ?>
                      <h3 id="forgetPassword">Forget Password</h3>
                    </div>
                    <div class="login-register-btn-div">
                      <button type="submit" name="login">Login</button>
                    </div>
                  </div>
                  <div class="not-account">
                    <h3 id="register-link">Not have an <span style="color: red;">Account ?</span></h3>
                  </div>
                </form>
              </div>

              <!-- REGISTER FORM -->
              <div class="register-form">
                <form action="" method="post">
                  <h2>Register</h2>
                  <div class="register-content">
                    <div class="order-confirm-form floating-label">
                      <input id="name" type="text" name="name" required placeholder="">
                      <label for="name">Name :-</label>
                    </div>
                    <div class="order-confirm-form floating-label">
                      <input id="email" type="email" name="email" required placeholder="">
                      <label for="email">Email :-</label>
                    </div>
                    <div class="order-confirm-form floating-label">
                      <input type="password" id="password" name="password" required placeholder="">
                      <label for="password">Password :-</label>
                    </div>
                    <div class="login-register-btn-div">
                      <button type="submit" name="register" id="rigister">Register</button>
                    </div>
                  </div>
                  <div class="login-back-already">
                    <h3 id="already-account">Already have <span style="color: red;">Account</span> ?</h3>
                  </div>
                </form>
              </div>

              <!-- RESET PASSWORD FORM -->
              <div class="forget-form">
                <form action="" method="post">
                  <h2>Reset Password</h2>
                  <div class="register-content">
                    <div class="order-confirm-form floating-label">
                      <input id="email" name="email" type="email" required placeholder="">
                      <label for="email">Email :-</label>
                    </div>
                    <div class="order-confirm-form floating-label">
                      <input type="password" name="password" id="password" required placeholder="">
                      <label for="password">New Password :-</label>
                    </div>
                    <div class="login-register-btn-div">
                      <button type="submit" name="reset" id="reset">Reset</button>
                    </div>
                  </div>
                </form>
                <div class="login-back-already">
                  <h3 id="already-account">I know <span style="color: red;">Password.</span> Back to Login.</h3>
                </div>
              </div>

              <!-- GOOGLE SIGN IN -->
              <div class="other-account">
                <h3>or</h3>
                <?php if (!isset($_SESSION['user_name'])): ?>
                  <div class="other-account-divs">
                    <!-- Google Sign-In -->
                    <div class="account-divs">
                      <div id="g_id_onload"
                        data-client_id="786849626525-59aqnpokqplknha95dflfekn2sc825aq.apps.googleusercontent.com"
                        data-callback="handleGoogleSignIn">
                      </div>

                      <div class="g_id_signin" data-type="standard">
                      </div>
                    </div>
                  </div>
                <?php endif; ?>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
  <!-- Main product List End -->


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
    <div class="footer-div">
      <div class="footer-main-content">
        <div class="footer-top">
          <div class="dmegastore-name">
            <img src="<?= $logoImage ?>" alt="D Mega Store Logo" onerror="this.src='./IMG/DMs Logo.png'">
            <h1><strong style="color:rgb(255, 255, 255);">D</strong> MEGA <strong
                style="color:rgb(255, 255, 255);">STORE</strong></h1>
          </div>

          <div class="suscribe-div">
            <form action="./PHP/subscribe.php" method="POST" class="subscribe-form" id="subscribeForm">
              <input type="email" name="email" placeholder="Enter your email..." required>
              <button type="submit">Subscribe</button>
            </form>
            <div id="subscribeMessage" style="display: none; margin-top: 10px; padding: 10px; border-radius: 5px;">
            </div>
          </div>
        </div>

        <div class="footer-items">
          <!-- Column 1 - D Mega Store -->
          <div class="footer-details">
            <h2>D Mega Store</h2>
            <ul>
              <li><a href="./aboutUs.php">About DMS</a></li>
              <li><a href="./aboutUs.php#career-section">Careers</a></li>
              <li><a href="./service.php">Services</a></li>
              <li><a href="./privacyPolicy.php">Privacy Policy</a></li>
            </ul>
          </div>

          <!-- Column 2 - Quick Links -->
          <div class="footer-details">
            <h2>Quick Links</h2>
            <ul>
              <li><a href="./contactUs.php">Contact us</a></li>
              <li><a href="./contactUs.php#feedback-content-div">Feed Back</a></li>
              <li><a href="mailto:info@dms.com">info@dms.com</a></li>
              <li><a href="tel:+94111454545">+94 111454545</a></li>
            </ul>
          </div>

          <!-- Column 3 - Support -->
          <div class="footer-details">
            <h2>Support</h2>
            <ul>
              <li><a href="./contactUs.php">Help Center</a></li>
              <li><a href="./cardPayments.php">Card Payments</a></li>
              <li><a href="./service.php">Warranty</a></li>
              <li><a href="./register.php">Register & Login</a></li>
            </ul>
          </div>

          <!-- Column 4 - Follow Us & Payment -->
          <div class="footer-details">
            <h2>Follow Us</h2>
            <ul class="social-links">
              <li><a href="#"><i class="fab fa-whatsapp"></i></a></li>
              <li><a href="#"><i class="fab fa-facebook"></i></a></li>
              <li><a href="#"><i class="fab fa-instagram"></i></a></li>
              <li><a href="#"><i class="fab fa-tiktok"></i></a></li>
              <li><a href="#"><i class="fab fa-youtube"></i></a></li>
            </ul>

            <!-- Compact Payment Logos Section -->
            <div class="payment-logos-container">
              <h3>We Accept</h3>
              <div class="payment-scroller">
                <div class="payment-slide">
                  <img
                    src="https://tse1.mm.bing.net/th/id/OIP.d0HxG6RlOB9ZdDRaGjJlBQHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                    alt="Visa">
                </div>
                <div class="payment-slide">
                  <img
                    src="https://tse3.mm.bing.net/th/id/OIP.vKz3S_ngRSZV4x5fz6jFZQHaEL?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                    alt="Mastercard">
                </div>
                <div class="payment-slide">
                  <img
                    src="https://th.bing.com/th/id/R.9a9ad4a0d1f617e7aea65de30d6366db?rik=tk6wzXtjAKpapg&pid=ImgRaw&r=0"
                    alt="American Express">
                </div>
                <div class="payment-slide">
                  <img
                    src="https://tse1.mm.bing.net/th/id/OIP.deiRaapw8IaeixVfU8sVnQHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                    alt="Discover">
                </div>
                <div class="payment-slide">
                  <img
                    src="https://th.bing.com/th/id/R.0dde0a9aadcc5f622963313bda4774d2?rik=oytVP48%2bpwWg5Q&riu=http%3a%2f%2fs3.amazonaws.com%2fbizenglish%2fwp-content%2fuploads%2f2021%2f07%2f16094336%2fSampath-Bank-3.jpg&ehk=u87BQ3Bffa844zqKTRpK5GS9H0NnTEewO3UdhIksoQM%3d&risl=&pid=ImgRaw&r=0"
                    alt="Sampath Bank">
                </div>
                <div class="payment-slide">
                  <img
                    src="https://static.vecteezy.com/system/resources/previews/022/100/701/large_2x/paypal-logo-transparent-free-png.png"
                    alt="PayPal">
                </div>
                <!-- Duplicate for seamless infinite scroll -->
                <div class="payment-slide">
                  <img
                    src="https://tse1.mm.bing.net/th/id/OIP.d0HxG6RlOB9ZdDRaGjJlBQHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                    alt="Visa">
                </div>
                <div class="payment-slide">
                  <img
                    src="https://tse3.mm.bing.net/th/id/OIP.vKz3S_ngRSZV4x5fz6jFZQHaEL?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                    alt="Mastercard">
                </div>
                <div class="payment-slide">
                  <img
                    src="https://th.bing.com/th/id/R.9a9ad4a0d1f617e7aea65de30d6366db?rik=tk6wzXtjAKpapg&pid=ImgRaw&r=0"
                    alt="American Express">
                </div>
                <div class="payment-slide">
                  <img
                    src="https://tse1.mm.bing.net/th/id/OIP.deiRaapw8IaeixVfU8sVnQHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                    alt="Discover">
                </div>
                <div class="payment-slide">
                  <img
                    src="https://th.bing.com/th/id/R.0dde0a9aadcc5f622963313bda4774d2?rik=oytVP48%2bpwWg5Q&riu=http%3a%2f%2fs3.amazonaws.com%2fbizenglish%2fwp-content%2fuploads%2f2021%2f07%2f16094336%2fSampath-Bank-3.jpg&ehk=u87BQ3Bffa844zqKTRpK5GS9H0NnTEewO3UdhIksoQM%3d&risl=&pid=ImgRaw&r=0"
                    alt="Sampath Bank">
                </div>
                <div class="payment-slide">
                  <img
                    src="https://static.vecteezy.com/system/resources/previews/022/100/701/large_2x/paypal-logo-transparent-free-png.png"
                    alt="PayPal">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <div class="footer-p">
          <div class="footer-c">
            <p>&copy; 2024 D Mega Store (Degitel Mega Store PVT LTD). All rights reserved.</p>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script src="./JS/script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jsrsasign/10.5.25/jsrsasign-all-min.js"></script>
  <script>
    function handleGoogleSignIn(response) {
      const data = jwt_decode(response.credential);
      console.log(data + "Rila");
      $.post("register.php", { token: response.credential }, function (res) {
        try {
          const result = JSON.parse(res);
          if (result.status === "success") {
            window.location.href = "index.php";
          } else {
            alert(result.message);
          }
        } catch (e) {
          console.error("Invalid response", e);
        }
      });
    }

    updateCartCount();
    // Initialize your other scripts if they exist
    if (typeof register === "function") register();
    if (typeof aosInit === "function") aosInit();
    if (typeof scrollWindow === "function") scrollWindow();
    if (typeof searchFilterWindow === "function") searchFilterWindow();
  </script>
</body>

</html>