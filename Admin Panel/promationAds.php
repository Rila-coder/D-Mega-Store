<?php
require_once 'admin_auth.php';
// Database configuration
$host = '127.0.0.1';
$dbname = 'd_mega_store';
$username = 'root';
$password = '';

// Create media_management table if it doesn't exist
function createMediaTable($pdo)
{
  $sql = "CREATE TABLE IF NOT EXISTS `media_management` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `media_type` varchar(50) NOT NULL,
        `media_name` varchar(100) NOT NULL,
        `file_path` varchar(255) NOT NULL,
        `file_name` varchar(255) NOT NULL,
        `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
        `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
        PRIMARY KEY (`id`),
        UNIQUE KEY `media_type_name` (`media_type`,`media_name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

  $pdo->exec($sql);
}

// Create brands table if it doesn't exist
function createBrandsTable($pdo)
{
  $sql = "CREATE TABLE IF NOT EXISTS `brands` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(100) NOT NULL,
        `logo_path` varchar(255) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

  $pdo->exec($sql);
}

// Handle file uploads
function handleFileUpload($mediaType, $mediaName, $file)
{
  global $pdo;

  $uploadDir = '../upload/';

  // Create upload directory if it doesn't exist
  if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
  }

  if ($file['error'] === UPLOAD_ERR_OK) {
    // Get file extension
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    // Validate file type
    $allowedImageTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $allowedVideoTypes = ['mp4', 'webm', 'mov'];

    $isImage = in_array($fileExtension, $allowedImageTypes);
    $isVideo = in_array($fileExtension, $allowedVideoTypes);

    if (!$isImage && !$isVideo) {
      return ['success' => false, 'message' => 'Invalid file type. Allowed: ' . implode(', ', array_merge($allowedImageTypes, $allowedVideoTypes))];
    }

    // Generate unique filename
    $newFileName = $mediaName . '_' . time() . '.' . $fileExtension;
    $filePath = $uploadDir . $newFileName;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
      // Check if media already exists in database
      $stmt = $pdo->prepare("SELECT id, file_path FROM media_management WHERE media_type = ? AND media_name = ?");
      $stmt->execute([$mediaType, $mediaName]);
      $existingMedia = $stmt->fetch();

      if ($existingMedia) {
        // Delete old file
        if (file_exists($existingMedia['file_path'])) {
          unlink($existingMedia['file_path']);
        }

        // Update database
        $stmt = $pdo->prepare("UPDATE media_management SET file_path = ?, file_name = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$filePath, $newFileName, $existingMedia['id']]);
      } else {
        // Insert new record
        $stmt = $pdo->prepare("INSERT INTO media_management (media_type, media_name, file_path, file_name) VALUES (?, ?, ?, ?)");
        $stmt->execute([$mediaType, $mediaName, $filePath, $newFileName]);
      }

      return ['success' => true, 'message' => 'File uploaded successfully', 'file_path' => $filePath];
    } else {
      return ['success' => false, 'message' => 'Failed to move uploaded file'];
    }
  } else {
    $errorMessages = [
      UPLOAD_ERR_INI_SIZE => 'File is too large',
      UPLOAD_ERR_FORM_SIZE => 'File is too large',
      UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
      UPLOAD_ERR_NO_FILE => 'No file was uploaded',
      UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
      UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
      UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
    ];
    return ['success' => false, 'message' => $errorMessages[$file['error']] ?? 'Unknown upload error'];
  }
}

// Handle brand upload
function handleBrandUpload($brandName, $file)
{
  global $pdo;

  $uploadDir = '../upload/brands/';

  // Create brands directory if it doesn't exist
  if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
  }

  if (empty($brandName)) {
    return ['success' => false, 'message' => 'Brand name is required'];
  }

  if ($file['error'] !== UPLOAD_ERR_OK) {
    return ['success' => false, 'message' => 'Brand logo is required'];
  }

  $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

  if (!in_array($fileExtension, $allowedTypes)) {
    return ['success' => false, 'message' => 'Invalid image format. Allowed: ' . implode(', ', $allowedTypes)];
  }

  // Generate unique filename
  $newFileName = 'brand_' . strtolower(str_replace(' ', '_', $brandName)) . '_' . time() . '.' . $fileExtension;
  $filePath = $uploadDir . $newFileName;

  if (move_uploaded_file($file['tmp_name'], $filePath)) {
    // Insert into brands table
    $stmt = $pdo->prepare("INSERT INTO brands (name, logo_path) VALUES (?, ?)");
    $stmt->execute([$brandName, $filePath]);

    return ['success' => true, 'message' => 'Brand added successfully'];
  } else {
    return ['success' => false, 'message' => 'Failed to upload brand logo'];
  }
}

// Handle brand deletion
function handleBrandDelete($brandId)
{
  global $pdo;

  // Get brand info before deleting
  $stmt = $pdo->prepare("SELECT logo_path FROM brands WHERE id = ?");
  $stmt->execute([$brandId]);
  $brand = $stmt->fetch();

  if ($brand) {
    // Delete file
    if (file_exists($brand['logo_path'])) {
      unlink($brand['logo_path']);
    }

    // Delete from database
    $stmt = $pdo->prepare("DELETE FROM brands WHERE id = ?");
    $stmt->execute([$brandId]);

    return ['success' => true, 'message' => 'Brand deleted successfully'];
  } else {
    return ['success' => false, 'message' => 'Brand not found'];
  }
}

// Get media file path
function getMediaFilePath($mediaType, $mediaName)
{
  global $pdo;

  $stmt = $pdo->prepare("SELECT file_path FROM media_management WHERE media_type = ? AND media_name = ?");
  $stmt->execute([$mediaType, $mediaName]);
  $result = $stmt->fetch();

  return $result ? $result['file_path'] : null;
}

// Get all brands
function getAllBrands()
{
  global $pdo;

  $stmt = $pdo->query("SELECT * FROM brands ORDER BY created_at DESC");
  return $stmt->fetchAll();
}

// Process AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
  try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    createMediaTable($pdo);
    createBrandsTable($pdo);

    $action = $_POST['action'];
    $response = [];

    switch ($action) {
      case 'upload_media':
        $mediaType = $_POST['media_type'] ?? '';
        $mediaName = $_POST['media_name'] ?? '';
        $fileField = $_POST['file_field'] ?? '';

        if (isset($_FILES[$fileField])) {
          $response = handleFileUpload($mediaType, $mediaName, $_FILES[$fileField]);
        } else {
          $response = ['success' => false, 'message' => 'No file uploaded'];
        }
        break;

      case 'upload_brand':
        $brandName = $_POST['brand_name'] ?? '';
        if (isset($_FILES['brand_logo'])) {
          $response = handleBrandUpload($brandName, $_FILES['brand_logo']);
        } else {
          $response = ['success' => false, 'message' => 'No logo uploaded'];
        }
        break;

      case 'delete_brand':
        $brandId = $_POST['brand_id'] ?? 0;
        $response = handleBrandDelete($brandId);
        break;

      case 'get_brands':
        $brands = getAllBrands();
        ob_start();
        foreach ($brands as $brand) {
          echo '
                    <div class="brand-card">
                        <div class="brand-image">
                            <img src="' . $brand['logo_path'] . '" alt="' . htmlspecialchars($brand['name']) . '" onerror="this.src=\'../IMG/Blue White Simple Page Border Instagram Story.png\'">
                            <div class="brand-actions">
                                <button class="action-btn edit"><i class="fas fa-edit"></i></button>
                                <button class="action-btn delete" onclick="deleteBrand(' . $brand['id'] . ')"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                        <h5>' . htmlspecialchars($brand['name']) . '</h5>
                    </div>';
        }
        $response = ['success' => true, 'html' => ob_get_clean()];
        break;

      default:
        $response = ['success' => false, 'message' => 'Invalid action'];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;

  } catch (PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
  }
}

// Initialize database connection for the main page
try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  createMediaTable($pdo);
  createBrandsTable($pdo);

  // Get current media files for display
  $mediaFiles = [];
  $stmt = $pdo->query("SELECT media_type, media_name, file_path FROM media_management");
  while ($row = $stmt->fetch()) {
    $mediaFiles[$row['media_type'] . '_' . $row['media_name']] = $row['file_path'];
  }

} catch (PDOException $e) {
  $mediaFiles = [];
  error_log("Database connection failed: " . $e->getMessage());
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
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/js/lightslider.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/css/lightslider.min.css">
  <link rel="stylesheet" href="../SLIDER CSS/slider.css">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <!-- Team Members Slider Link -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
  <title>Media Management</title>
  <style>
    .success-message {
      background: #d4edda;
      color: #155724;
      padding: 12px;
      border-radius: 4px;
      margin: 10px 0;
      border: 1px solid #c3e6cb;
      display: none;
    }

    .error-message {
      background: #f8d7da;
      color: #721c24;
      padding: 12px;
      border-radius: 4px;
      margin: 10px 0;
      border: 1px solid #f5c6cb;
      display: none;
    }

    .uploading {
      opacity: 0.6;
      pointer-events: none;
    }

    .file-input {
      display: none;
    }

    .file-selected {
      background: #4CAF50 !important;
      color: white !important;
    }

    .file-info {
      margin: 10px 0;
      padding: 8px;
      background: #f5f5f5;
      border-radius: 4px;
      display: none;
    }

    .file-name {
      font-weight: bold;
      color: #333;
    }

    .upload-btn,
    .submit-btn {
      background: linear-gradient(135deg, #ef4444, #dc2626);
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 4px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .upload-btn:hover,
    .submit-btn:hover {
      background: linear-gradient(135deg, #dc2626, #b91c1c);
    }

    .submit-btn {
      background: #28a745;
      margin-left: 10px;
    }

    .submit-btn:hover {
      background: #218838;
    }

    .page-category {
      background: #f8f9fa;
      padding: 15px;
      margin: 20px 0;
      border-radius: 8px;
      border-left: 4px solid #007bff;
    }

    .page-category h3 {
      margin: 0 0 10px 0;
      color: #333;
      font-size: 1.2em;
    }

    .brands-management {
      display: flex;
      gap: 30px;
    }

    .add-brand-form {
      flex: 1;
      max-width: 400px;
    }

    .brands-grid {
      flex: 2;
    }

    .brand-form {
      background: #f8f9fa;
      padding: 20px;
      border-radius: 8px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
      color: #333;
    }

    .form-input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
      font-size: 14px;
    }

    .file-upload-area {
      border: 2px dashed #ddd;
      padding: 30px;
      text-align: center;
      border-radius: 8px;
      cursor: pointer;
      transition: border-color 0.3s;
    }

    .file-upload-area:hover {
      border-color: #007bff;
    }

    .file-upload-area i {
      font-size: 48px;
      color: #6c757d;
      margin-bottom: 10px;
    }

    .brands-list {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .brand-card {
      text-align: center;
      background: white;
      padding: 15px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .brand-image {
      position: relative;
      margin-bottom: 10px;
    }

    .brand-image img {
      width: 100%;
      height: 100px;
      object-fit: contain;
      border-radius: 4px;
    }

    .brand-actions {
      position: absolute;
      top: 5px;
      right: 5px;
      display: flex;
      gap: 5px;
    }

    .action-btn {
      background: rgba(0, 0, 0, 0.7);
      color: white;
      border: none;
      width: 25px;
      height: 25px;
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
    }

    .brand-card h5 {
      margin: 0;
      font-size: 14px;
      color: #333;
    }

    .edit,
    .delete {
      width: 50px;
      height: 50px;
    }

    @media screen and (max-width:626px) {
      .brands-management {
        flex-direction: column;
        justify-content: center;
        /* align-items: center; */
      }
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
          <a href="adminLogin.php?action=logout" onclick="return confirm('Are you sure you want to logout?');">
            <i class="fa-solid fa-right-to-bracket" style="color: #ffffff; cursor: pointer;"></i>
          </a>
        </div>
        <div class="admin-panel-icon">
          <a href="../index.php"><i class="bi bi-house-door-fill"></i></a>
        </div>
      </div>
    </div>
  </nav>

  <main>
    <div class="nav-bar-for-products">
      <ul>
        <li><a href="dashboard.php">Dashborad</a></li>
        <li><a href="addProduct.php">Add Product</a></li>
        <li><a href="staffList.php">Staff List</a></li>
        <li>Promotion</li>
      </ul>
    </div>
    <div class="promotion-management">
      <!-- Sidebar Navigation -->
      <div class="promotion-sidebar">
        <div class="sidebar-header">
          <h3>Media Management</h3>
        </div>
        <ul class="promotion-menu">
          <li class="menu-item active" data-target="mainpageimage">
            <i class="fas fa-image"></i>
            <span>Home Page Slider</span>
          </li>
          <li class="menu-item" data-target="sidebarimage">
            <i class="fas fa-columns"></i>
            <span>Sidebar Image</span>
          </li>
          <li class="menu-item" data-target="aboutusvedio">
            <i class="fas fa-video"></i>
            <span>About Us Video</span>
          </li>
          <li class="menu-item" data-target="websiteimages">
            <i class="fas fa-cube"></i>
            <span>Website Pages</span>
          </li>
          <li class="menu-item" data-target="mainpageads">
            <i class="fas fa-ad"></i>
            <span>Popup Ads</span>
          </li>
          <li class="menu-item" data-target="logochange">
            <i class="fas fa-palette"></i>
            <span>Logo & Favicon</span>
          </li>
          <li class="menu-item" data-target="brandsimage">
            <i class="fas fa-tags"></i>
            <span>Brands Management</span>
          </li>
        </ul>
      </div>

      <!-- Content Area -->
      <div class="promotion-content">
        <!-- Success and Error Messages -->
        <div id="successMessage" class="success-message"></div>
        <div id="errorMessage" class="error-message"></div>

        <!-- Home Page Slider Images -->
        <div class="content-section active" id="mainpageimage">
          <div class="section-header">
            <h2>Home Page Slider Images</h2>
            <p>Manage your homepage slider images (5 images required)</p>
          </div>
          <div class="upload-grid">
            <?php for ($i = 1; $i <= 5; $i++):
              $currentImage = $mediaFiles['mainpageimage_slider_' . $i] ?? '../IMG/Blue White Simple Page Border Instagram Story.png';
              ?>
              <div class="upload-card">
                <div class="card-header">
                  <h4>Slider Image <?= $i ?></h4>
                </div>
                <div class="current-image">
                  <img src="<?= $currentImage ?>" alt="Current"
                    onerror="this.src='../IMG/Blue White Simple Page Border Instagram Story.png'">
                  <span class="current-badge">Current</span>
                </div>
                <div class="image-specs">
                  <p><strong>Recommended Size:</strong> 1200x600px</p>
                  <p><strong>Format:</strong> JPG, PNG, WebP</p>
                </div>
                <input type="file" id="slider_<?= $i ?>" class="file-input" accept="image/*"
                  data-media-type="mainpageimage" data-media-name="slider_<?= $i ?>">
                <button type="button" class="upload-btn" onclick="selectFile('slider_<?= $i ?>')">
                  <i class="fas fa-upload"></i> Select File
                </button>
                <div class="file-info" id="file_info_slider_<?= $i ?>">
                  <span class="file-name" id="file_name_slider_<?= $i ?>"></span>
                  <button type="button" class="submit-btn" onclick="uploadMedia('slider_<?= $i ?>')">
                    <i class="fas fa-save"></i> Upload
                  </button>
                </div>
              </div>
            <?php endfor; ?>
          </div>
        </div>

        <!-- Side Bar Image -->
        <div class="content-section" id="sidebarimage">
          <div class="section-header">
            <h2>Sidebar Promotional Image</h2>
            <p>Update the sidebar promotional image</p>
          </div>
          <div class="upload-grid single-upload">
            <div class="upload-card">
              <div class="card-header">
                <h4>Sidebar Image</h4>
              </div>
              <div class="current-image">
                <img
                  src="<?= $mediaFiles['sidebarimage_sidebar'] ?? '../IMG/Blue White Simple Page Border Instagram Story.png' ?>"
                  alt="Current" onerror="this.src='../IMG/Blue White Simple Page Border Instagram Story.png'">
                <span class="current-badge">Current</span>
              </div>
              <div class="image-specs">
                <p><strong>Recommended Size:</strong> 300x400px</p>
                <p><strong>Format:</strong> JPG, PNG, WebP</p>
              </div>
              <input type="file" id="sidebar_image" class="file-input" accept="image/*" data-media-type="sidebarimage"
                data-media-name="sidebar">
              <button type="button" class="upload-btn" onclick="selectFile('sidebar_image')">
                <i class="fas fa-upload"></i> Select File
              </button>
              <div class="file-info" id="file_info_sidebar_image">
                <span class="file-name" id="file_name_sidebar_image"></span>
                <button type="button" class="submit-btn" onclick="uploadMedia('sidebar_image')">
                  <i class="fas fa-save"></i> Upload
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- About Us Video -->
        <div class="content-section" id="aboutusvedio">
          <div class="section-header">
            <h2>About Us Video</h2>
            <p>Manage your about page promotional video</p>
          </div>
          <div class="upload-grid single-upload">
            <div class="upload-card">
              <div class="card-header">
                <h4>About Us Video</h4>
              </div>
              <div class="current-image">
                <?php if (isset($mediaFiles['aboutusvedio_about_video'])): ?>
                  <video controls style="width: 100%; max-width: 300px; border-radius: 8px;">
                    <source src="<?= $mediaFiles['aboutusvedio_about_video'] ?>" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                  <span class="current-badge">Current</span>
                <?php else: ?>
                  <div style="padding: 20px; text-align: center; color: #666;">
                    <i class="fas fa-video" style="font-size: 48px; margin-bottom: 10px;"></i>
                    <p>No video uploaded</p>
                  </div>
                <?php endif; ?>
              </div>
              <div class="image-specs">
                <p><strong>Recommended Format:</strong> MP4, WebM</p>
                <p><strong>Max Size:</strong> 50MB</p>
                <p><strong>Duration:</strong> 1-3 minutes</p>
              </div>
              <input type="file" id="about_video" class="file-input" accept="video/*" data-media-type="aboutusvedio"
                data-media-name="about_video">
              <button type="button" class="upload-btn" onclick="selectFile('about_video')">
                <i class="fas fa-upload"></i> Select File
              </button>
              <div class="file-info" id="file_info_about_video">
                <span class="file-name" id="file_name_about_video"></span>
                <button type="button" class="submit-btn" onclick="uploadMedia('about_video')">
                  <i class="fas fa-save"></i> Upload
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Website Pages Images -->
        <div class="content-section" id="websiteimages">
          <div class="section-header">
            <h2>Website Pages Images</h2>
            <p>Manage banner images for all website pages</p>
          </div>

          <!-- Product Related Pages -->
          <div class="page-category">
            <h3><i class="fas fa-shopping-bag"></i> Product Pages</h3>
          </div>
          <div class="upload-grid">
            <!-- Products Page -->
            <div class="upload-card">
              <div class="card-header">
                <h4>Products Page</h4>
              </div>
              <div class="current-image">
                <img
                  src="<?= $mediaFiles['productdetailspageimage_product_default'] ?? '../IMG/Blue White Simple Page Border Instagram Story.png' ?>"
                  alt="Current" onerror="this.src='../IMG/Blue White Simple Page Border Instagram Story.png'">
                <span class="current-badge">Current</span>
              </div>
              <div class="image-specs">
                <p><strong>Page:</strong> products.php</p>
                <p><strong>Format:</strong> JPG, PNG, WebP</p>
              </div>
              <input type="file" id="product_default" class="file-input" accept="image/*"
                data-media-type="productdetailspageimage" data-media-name="product_default">
              <button type="button" class="upload-btn" onclick="selectFile('product_default')">
                <i class="fas fa-upload"></i> Select File
              </button>
              <div class="file-info" id="file_info_product_default">
                <span class="file-name" id="file_name_product_default"></span>
                <button type="button" class="submit-btn" onclick="uploadMedia('product_default')">
                  <i class="fas fa-save"></i> Upload
                </button>
              </div>
            </div>

            <!-- Product Details Page -->
            <div class="upload-card">
              <div class="card-header">
                <h4>Product Details Page</h4>
              </div>
              <div class="current-image">
                <img
                  src="<?= $mediaFiles['productdetailspageimage_product_page2'] ?? '../IMG/Blue White Simple Page Border Instagram Story.png' ?>"
                  alt="Current" onerror="this.src='../IMG/Blue White Simple Page Border Instagram Story.png'">
                <span class="current-badge">Current</span>
              </div>
              <div class="image-specs">
                <p><strong>Page:</strong> ProductDetails.php</p>
                <p><strong>Format:</strong> JPG, PNG, WebP</p>
              </div>
              <input type="file" id="product_page2" class="file-input" accept="image/*"
                data-media-type="productdetailspageimage" data-media-name="product_page2">
              <button type="button" class="upload-btn" onclick="selectFile('product_page2')">
                <i class="fas fa-upload"></i> Select File
              </button>
              <div class="file-info" id="file_info_product_page2">
                <span class="file-name" id="file_name_product_page2"></span>
                <button type="button" class="submit-btn" onclick="uploadMedia('product_page2')">
                  <i class="fas fa-save"></i> Upload
                </button>
              </div>
            </div>

            <!-- Navbar Products Page -->
            <div class="upload-card">
              <div class="card-header">
                <h4>Navbar Products Page</h4>
              </div>
              <div class="current-image">
                <img
                  src="<?= $mediaFiles['productdetailspageimage_product_page3'] ?? '../IMG/Blue White Simple Page Border Instagram Story.png' ?>"
                  alt="Current" onerror="this.src='../IMG/Blue White Simple Page Border Instagram Story.png'">
                <span class="current-badge">Current</span>
              </div>
              <div class="image-specs">
                <p><strong>Page:</strong> Navbar Dropdown</p>
                <p><strong>Format:</strong> JPG, PNG, WebP</p>
              </div>
              <input type="file" id="product_page3" class="file-input" accept="image/*"
                data-media-type="productdetailspageimage" data-media-name="product_page3">
              <button type="button" class="upload-btn" onclick="selectFile('product_page3')">
                <i class="fas fa-upload"></i> Select File
              </button>
              <div class="file-info" id="file_info_product_page3">
                <span class="file-name" id="file_name_product_page3"></span>
                <button type="button" class="submit-btn" onclick="uploadMedia('product_page3')">
                  <i class="fas fa-save"></i> Upload
                </button>
              </div>
            </div>
          </div>

          <!-- Service & Support Pages -->
          <div class="page-category">
            <h3><i class="fas fa-concierge-bell"></i> Service & Support Pages</h3>
          </div>
          <div class="upload-grid">
            <!-- Services Page -->
            <div class="upload-card">
              <div class="card-header">
                <h4>Services Page</h4>
              </div>
              <div class="current-image">
                <img
                  src="<?= $mediaFiles['productdetailspageimage_services_page'] ?? '../IMG/Blue White Simple Page Border Instagram Story.png' ?>"
                  alt="Current" onerror="this.src='../IMG/Blue White Simple Page Border Instagram Story.png'">
                <span class="current-badge">Current</span>
              </div>
              <div class="image-specs">
                <p><strong>Page:</strong> service.html</p>
                <p><strong>Format:</strong> JPG, PNG, WebP</p>
              </div>
              <input type="file" id="services_page" class="file-input" accept="image/*"
                data-media-type="productdetailspageimage" data-media-name="services_page">
              <button type="button" class="upload-btn" onclick="selectFile('services_page')">
                <i class="fas fa-upload"></i> Select File
              </button>
              <div class="file-info" id="file_info_services_page">
                <span class="file-name" id="file_name_services_page"></span>
                <button type="button" class="submit-btn" onclick="uploadMedia('services_page')">
                  <i class="fas fa-save"></i> Upload
                </button>
              </div>
            </div>

            <!-- Contact Us Page -->
            <div class="upload-card">
              <div class="card-header">
                <h4>Contact Us Page</h4>
              </div>
              <div class="current-image">
                <img
                  src="<?= $mediaFiles['productdetailspageimage_contact_page'] ?? '../IMG/Blue White Simple Page Border Instagram Story.png' ?>"
                  alt="Current" onerror="this.src='../IMG/Blue White Simple Page Border Instagram Story.png'">
                <span class="current-badge">Current</span>
              </div>
              <div class="image-specs">
                <p><strong>Page:</strong> contactUs.html</p>
                <p><strong>Format:</strong> JPG, PNG, WebP</p>
              </div>
              <input type="file" id="contact_page" class="file-input" accept="image/*"
                data-media-type="productdetailspageimage" data-media-name="contact_page">
              <button type="button" class="upload-btn" onclick="selectFile('contact_page')">
                <i class="fas fa-upload"></i> Select File
              </button>
              <div class="file-info" id="file_info_contact_page">
                <span class="file-name" id="file_name_contact_page"></span>
                <button type="button" class="submit-btn" onclick="uploadMedia('contact_page')">
                  <i class="fas fa-save"></i> Upload
                </button>
              </div>
            </div>
          </div>

          <!-- User Account Pages -->
          <div class="page-category">
            <h3><i class="fas fa-user-circle"></i> User Account Pages</h3>
          </div>
          <div class="upload-grid">
            <!-- Register Page -->
            <div class="upload-card">
              <div class="card-header">
                <h4>Register Page</h4>
              </div>
              <div class="current-image">
                <img
                  src="<?= $mediaFiles['productdetailspageimage_register_page'] ?? '../IMG/Blue White Simple Page Border Instagram Story.png' ?>"
                  alt="Current" onerror="this.src='../IMG/Blue White Simple Page Border Instagram Story.png'">
                <span class="current-badge">Current</span>
              </div>
              <div class="image-specs">
                <p><strong>Page:</strong> register.php</p>
                <p><strong>Format:</strong> JPG, PNG, WebP</p>
              </div>
              <input type="file" id="register_page" class="file-input" accept="image/*"
                data-media-type="productdetailspageimage" data-media-name="register_page">
              <button type="button" class="upload-btn" onclick="selectFile('register_page')">
                <i class="fas fa-upload"></i> Select File
              </button>
              <div class="file-info" id="file_info_register_page">
                <span class="file-name" id="file_name_register_page"></span>
                <button type="button" class="submit-btn" onclick="uploadMedia('register_page')">
                  <i class="fas fa-save"></i> Upload
                </button>
              </div>
            </div>

            <!-- Payments Card Page -->
            <div class="upload-card">
              <div class="card-header">
                <h4>Payments Card Page</h4>
              </div>
              <div class="current-image">
                <img
                  src="<?= $mediaFiles['productdetailspageimage_payments_page'] ?? '../IMG/Blue White Simple Page Border Instagram Story.png' ?>"
                  alt="Current" onerror="this.src='../IMG/Blue White Simple Page Border Instagram Story.png'">
                <span class="current-badge">Current</span>
              </div>
              <div class="image-specs">
                <p><strong>Page:</strong> cardPayments.html</p>
                <p><strong>Format:</strong> JPG, PNG, WebP</p>
              </div>
              <input type="file" id="payments_page" class="file-input" accept="image/*"
                data-media-type="productdetailspageimage" data-media-name="payments_page">
              <button type="button" class="upload-btn" onclick="selectFile('payments_page')">
                <i class="fas fa-upload"></i> Select File
              </button>
              <div class="file-info" id="file_info_payments_page">
                <span class="file-name" id="file_name_payments_page"></span>
                <button type="button" class="submit-btn" onclick="uploadMedia('payments_page')">
                  <i class="fas fa-save"></i> Upload
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Popup Ads -->
        <div class="content-section" id="mainpageads">
          <div class="section-header">
            <h2>Popup Advertisement</h2>
            <p>Manage promotional popup ads on your main page</p>
          </div>
          <div class="upload-grid single-upload">
            <div class="upload-card">
              <div class="card-header">
                <h4>Popup Ad Image</h4>
              </div>
              <div class="current-image">
                <img
                  src="<?= $mediaFiles['mainpageads_popup_ad'] ?? '../IMG/Blue White Simple Page Border Instagram Story.png' ?>"
                  alt="Current" onerror="this.src='../IMG/Blue White Simple Page Border Instagram Story.png'">
                <span class="current-badge">Current</span>
              </div>
              <div class="image-specs">
                <p><strong>Recommended Size:</strong> 500x500px</p>
                <p><strong>Format:</strong> JPG, PNG, GIF</p>
              </div>
              <input type="file" id="popup_ad" class="file-input" accept="image/*" data-media-type="mainpageads"
                data-media-name="popup_ad">
              <button type="button" class="upload-btn" onclick="selectFile('popup_ad')">
                <i class="fas fa-upload"></i> Select File
              </button>
              <div class="file-info" id="file_info_popup_ad">
                <span class="file-name" id="file_name_popup_ad"></span>
                <button type="button" class="submit-btn" onclick="uploadMedia('popup_ad')">
                  <i class="fas fa-save"></i> Upload
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Logo & Favicon -->
        <div class="content-section" id="logochange">
          <div class="section-header">
            <h2>Logo & Favicon Management</h2>
            <p>Update your website logo and favicon across all pages</p>
          </div>
          <div class="upload-grid">
            <div class="upload-card">
              <div class="card-header">
                <h4>Main Logo</h4>
              </div>
              <div class="current-image">
                <img src="<?= $mediaFiles['logochange_main_logo'] ?? '../IMG/DMs Logo.png' ?>" alt="Current Logo"
                  onerror="this.src='../IMG/DMs Logo.png'">
                <span class="current-badge">Current</span>
              </div>
              <div class="image-specs">
                <p><strong>Recommended Size:</strong> 200x60px</p>
                <p><strong>Format:</strong> PNG (Transparent)</p>
                <p><strong>Max File Size:</strong> 100KB</p>
              </div>
              <input type="file" id="main_logo" class="file-input" accept="image/*" data-media-type="logochange"
                data-media-name="main_logo">
              <button type="button" class="upload-btn" onclick="selectFile('main_logo')">
                <i class="fas fa-upload"></i> Select File
              </button>
              <div class="file-info" id="file_info_main_logo">
                <span class="file-name" id="file_name_main_logo"></span>
                <button type="button" class="submit-btn" onclick="uploadMedia('main_logo')">
                  <i class="fas fa-save"></i> Upload
                </button>
              </div>
            </div>
            <div class="upload-card">
              <div class="card-header">
                <h4>Favicon</h4>
              </div>
              <div class="current-image">
                <img src="<?= $mediaFiles['logochange_favicon'] ?? '../IMG/DMs Logo.png' ?>" alt="Current Favicon"
                  onerror="this.src='../IMG/DMs Logo.png'">
                <span class="current-badge">Current</span>
              </div>
              <div class="image-specs">
                <p><strong>Required Size:</strong> 32x32px</p>
                <p><strong>Format:</strong> ICO, PNG</p>
                <p><strong>Max File Size:</strong> 50KB</p>
              </div>
              <input type="file" id="favicon" class="file-input" accept="image/*" data-media-type="logochange"
                data-media-name="favicon">
              <button type="button" class="upload-btn" onclick="selectFile('favicon')">
                <i class="fas fa-upload"></i> Select File
              </button>
              <div class="file-info" id="file_info_favicon">
                <span class="file-name" id="file_name_favicon"></span>
                <button type="button" class="submit-btn" onclick="uploadMedia('favicon')">
                  <i class="fas fa-save"></i> Upload
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Brands Management Section - COMPLETELY FIXED -->
        <div class="content-section" id="brandsimage">
          <div class="section-header">
            <h2>Brands Management</h2>
            <p>Add and manage your brand images</p>
          </div>
          <div class="brands-management">
            <div class="add-brand-form">
              <h4>Add New Brand</h4>
              <div class="brand-form-container">
                <form class="brand-form" id="brandForm">
                  <div class="form-group">
                    <label>Brand Name</label>
                    <input type="text" name="brand_name" class="form-input" placeholder="Enter brand name" required>
                  </div>
                  <div class="form-group">
                    <label>Brand Logo</label>
                    <!-- SIMPLE FILE INPUT WITHOUT COMPLEX STRUCTURE -->
                    <div style="margin-bottom: 15px;">
                      <input type="file" id="brand_logo" name="brand_logo" class="form-input" accept="image/*" required
                        style="padding: 10px; border: 1px solid #ddd; border-radius: 4px; width: 100%;">
                    </div>
                    <div class="file-info" id="file_info_brand_logo" style="display: none;">
                      <span class="file-name" id="file_name_brand_logo"></span>
                    </div>
                  </div>
                  <button type="button" class="submit-btn" onclick="uploadBrand()">
                    <i class="fas fa-plus"></i> Add Brand
                  </button>
                </form>
              </div>
            </div>

            <div class="brands-grid">
              <h4>Current Brands</h4>
              <div class="brands-list" id="brandsList">
                <?php
                $brands = getAllBrands();
                foreach ($brands as $brand): ?>
                  <div class="brand-card">
                    <div class="brand-image">
                      <img src="<?= $brand['logo_path'] ?>" alt="<?= htmlspecialchars($brand['name']) ?>"
                        onerror="this.src='../IMG/Blue White Simple Page Border Instagram Story.png'">
                      <div class="brand-actions">
                        <button class="action-btn edit"><i class="fas fa-edit" style="font-size: 1em;"></i></button>
                        <button class="action-btn delete" onclick="deleteBrand(<?= $brand['id'] ?>)"><i
                            class="fas fa-trash"></i></button>
                      </div>
                    </div>
                    <h5><?= htmlspecialchars($brand['name']) ?></h5>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </main>

  <!-- Rest of your HTML remains the same -->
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
    // Simple file selection function
    function selectFile(fileInputId) {
      const fileInput = document.getElementById(fileInputId);
      if (fileInput) {
        fileInput.click();
      }
    }

    // Initialize file input change handlers
    document.addEventListener('DOMContentLoaded', function () {
      console.log('DOM loaded - initializing file inputs');

      // Initialize brand logo file input
      const brandLogoInput = document.getElementById('brand_logo');
      console.log('Brand logo input on load:', brandLogoInput);

      if (brandLogoInput) {
        brandLogoInput.addEventListener('change', function () {
          if (this.files.length > 0) {
            const fileName = this.files[0].name;
            const fileInfo = document.getElementById('file_info_brand_logo');
            const fileNameSpan = document.getElementById('file_name_brand_logo');

            if (fileInfo && fileNameSpan) {
              fileNameSpan.textContent = fileName;
              fileInfo.style.display = 'block';
            }
          }
        });
      }

      // Initialize other file inputs
      const fileInputs = document.querySelectorAll('.file-input');
      fileInputs.forEach(input => {
        input.addEventListener('change', function () {
          if (this.files.length > 0) {
            const fileName = this.files[0].name;
            const fileInfoId = 'file_info_' + this.id;
            const fileNameId = 'file_name_' + this.id;

            const fileInfo = document.getElementById(fileInfoId);
            const fileNameSpan = document.getElementById(fileNameId);

            if (fileInfo && fileNameSpan) {
              fileNameSpan.textContent = fileName;
              fileInfo.style.display = 'block';
            }
          }
        });
      });
    });

    // Media upload functionality
    function uploadMedia(fileInputId) {
      const fileInput = document.getElementById(fileInputId);
      const file = fileInput.files[0];

      if (!file) {
        showMessage('Please select a file first', 'error');
        return;
      }

      const mediaType = fileInput.dataset.mediaType;
      const mediaName = fileInput.dataset.mediaName;

      const formData = new FormData();
      formData.append('action', 'upload_media');
      formData.append('media_type', mediaType);
      formData.append('media_name', mediaName);
      formData.append('file_field', fileInputId);
      formData.append(fileInputId, file);

      const uploadBtn = document.querySelector(`#file_info_${fileInputId} .submit-btn`);
      const originalText = uploadBtn.innerHTML;

      uploadBtn.disabled = true;
      uploadBtn.classList.add('uploading');
      uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';

      fetch('', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(result => {
          if (result.success) {
            showMessage(result.message, 'success');
            if (result.file_path) {
              const card = fileInput.closest('.upload-card');
              const imgElement = card.querySelector('.current-image img');
              const videoElement = card.querySelector('.current-image video source');

              if (imgElement) {
                imgElement.src = result.file_path + '?t=' + new Date().getTime();
              }
              if (videoElement) {
                videoElement.src = result.file_path + '?t=' + new Date().getTime();
                const video = card.querySelector('.current-image video');
                if (video) {
                  video.load();
                }
              }
            }
            fileInput.value = '';
            document.getElementById('file_info_' + fileInputId).style.display = 'none';
          } else {
            showMessage(result.message, 'error');
          }
        })
        .catch(error => {
          console.error('Upload error:', error);
          showMessage('Error uploading file', 'error');
        })
        .finally(() => {
          uploadBtn.disabled = false;
          uploadBtn.classList.remove('uploading');
          uploadBtn.innerHTML = originalText;
        });
    }

    // BRAND UPLOAD - SIMPLE AND GUARANTEED
    function uploadBrand() {
      console.log('=== UPLOAD BRAND START ===');

      // Debug all elements
      console.log('All inputs:', document.querySelectorAll('input'));
      console.log('All file inputs:', document.querySelectorAll('input[type="file"]'));

      const brandNameInput = document.querySelector('input[name="brand_name"]');
      const brandLogoInput = document.getElementById('brand_logo');

      console.log('Brand name input:', brandNameInput);
      console.log('Brand logo input:', brandLogoInput);

      if (!brandNameInput || !brandLogoInput) {
        console.error('Required elements not found');
        showMessage('Form elements not found. Please refresh the page.', 'error');
        return;
      }

      const brandName = brandNameInput.value.trim();
      const brandLogo = brandLogoInput.files[0];

      console.log('Brand name:', brandName);
      console.log('Brand logo file:', brandLogo);

      if (!brandName) {
        showMessage('Please enter brand name', 'error');
        return;
      }

      if (!brandLogo) {
        showMessage('Please select a brand logo', 'error');
        return;
      }

      const formData = new FormData();
      formData.append('action', 'upload_brand');
      formData.append('brand_name', brandName);
      formData.append('brand_logo', brandLogo);

      const submitBtn = document.querySelector('#brandForm .submit-btn');
      const originalText = submitBtn.innerHTML;

      submitBtn.disabled = true;
      submitBtn.classList.add('uploading');
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';

      fetch('', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(result => {
          console.log('Server response:', result);
          if (result.success) {
            showMessage(result.message, 'success');
            // Reset form
            brandNameInput.value = '';
            brandLogoInput.value = '';
            document.getElementById('file_info_brand_logo').style.display = 'none';
            loadBrands();
          } else {
            showMessage(result.message, 'error');
          }
        })
        .catch(error => {
          console.error('Brand upload error:', error);
          showMessage('Error uploading brand', 'error');
        })
        .finally(() => {
          submitBtn.disabled = false;
          submitBtn.classList.remove('uploading');
          submitBtn.innerHTML = originalText;
        });
    }

    function loadBrands() {
      const formData = new FormData();
      formData.append('action', 'get_brands');

      fetch('', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(result => {
          if (result.success) {
            document.getElementById('brandsList').innerHTML = result.html;
          } else {
            showMessage('Error loading brands', 'error');
          }
        })
        .catch(error => {
          console.error('Load brands error:', error);
          showMessage('Error loading brands', 'error');
        });
    }

    function deleteBrand(brandId) {
      if (confirm('Are you sure you want to delete this brand?')) {
        const formData = new FormData();
        formData.append('action', 'delete_brand');
        formData.append('brand_id', brandId);

        fetch('', {
          method: 'POST',
          body: formData
        })
          .then(response => response.json())
          .then(result => {
            if (result.success) {
              showMessage(result.message, 'success');
              loadBrands();
            } else {
              showMessage(result.message, 'error');
            }
          })
          .catch(error => {
            console.error('Delete brand error:', error);
            showMessage('Error deleting brand', 'error');
          });
      }
    }

    function showMessage(message, type) {
      const successMsg = document.getElementById('successMessage');
      const errorMsg = document.getElementById('errorMessage');

      if (type === 'success') {
        successMsg.textContent = message;
        successMsg.style.display = 'block';
        errorMsg.style.display = 'none';
        setTimeout(() => successMsg.style.display = 'none', 5000);
      } else {
        errorMsg.textContent = message;
        errorMsg.style.display = 'block';
        successMsg.style.display = 'none';
        setTimeout(() => errorMsg.style.display = 'none', 5000);
      }
    }

    // Initialize your other functions
    if (typeof homeLocation === 'function') homeLocation();
    if (typeof initPromotionManagement === 'function') initPromotionManagement();
    if (typeof popupStaff === 'function') popupStaff();
    if (typeof teamMSlider === 'function') teamMSlider();
    if (typeof aosInit === 'function') aosInit();
    if (typeof scrollWindow === 'function') scrollWindow();
    if (typeof lightsliderOption === 'function') lightsliderOption();
    if (typeof vedioScrollAutoOf === 'function') vedioScrollAutoOf();
    if (typeof searchFilterWindow === 'function') searchFilterWindow();
  </script>
</body>

</html>