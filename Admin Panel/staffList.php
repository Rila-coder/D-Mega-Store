<?php
require_once 'admin_auth.php';
// Database connection
$servername = "127.0.0.1";
$username = "root"; // Change if needed
$password = ""; // Change if needed
$dbname = "d_mega_store";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize error and success messages
$success_message = "";
$error_message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_staff'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $nic = trim($_POST['nic']);
    $address = trim($_POST['address']);
    $position = trim($_POST['position']);
    $description = trim($_POST['description']);

    // File upload handling
    $profile_image = '';
    $nic_copy = '';
    $upload_errors = [];

    // Validate required fields
    if (empty($name) || empty($email) || empty($phone) || empty($nic) || empty($address) || empty($position)) {
        $upload_errors[] = "All fields except description are required.";
    }

    // Validate email format
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $upload_errors[] = "Please enter a valid email address.";
    }

    // Validate phone number (basic validation)
    if (!empty($phone) && !preg_match('/^[0-9+\-\s]{10,}$/', $phone)) {
        $upload_errors[] = "Please enter a valid phone number.";
    }

    // Upload profile image
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $profile_file = $_FILES['profile_image'];
        $profile_ext = strtolower(pathinfo($profile_file['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $max_file_size = 5 * 1024 * 1024; // 5MB

        // Check file size
        if ($profile_file['size'] > $max_file_size) {
            $upload_errors[] = "Profile image size must be less than 5MB.";
        }

        // Check file type
        if (!in_array($profile_ext, $allowed_ext)) {
            $upload_errors[] = "Profile image must be JPG, JPEG, PNG, or GIF format.";
        }

        if (empty($upload_errors)) {
            $profile_filename = 'staff_profile_' . time() . '_' . uniqid() . '.' . $profile_ext;
            $profile_target = '../upload/' . $profile_filename;

            if (move_uploaded_file($profile_file['tmp_name'], $profile_target)) {
                $profile_image = $profile_target;
            } else {
                $upload_errors[] = "Failed to upload profile image. Please try again.";
            }
        }
    } else {
        $upload_errors[] = "Profile image is required.";
    }

    // Upload NIC copy
    if (isset($_FILES['nic_copy']) && $_FILES['nic_copy']['error'] == 0) {
        $nic_file = $_FILES['nic_copy'];
        $nic_ext = strtolower(pathinfo($nic_file['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
        $max_file_size = 10 * 1024 * 1024; // 10MB

        // Check file size
        if ($nic_file['size'] > $max_file_size) {
            $upload_errors[] = "NIC copy size must be less than 10MB.";
        }

        // Check file type
        if (!in_array($nic_ext, $allowed_ext)) {
            $upload_errors[] = "NIC copy must be JPG, JPEG, PNG, GIF, or PDF format.";
        }

        if (empty($upload_errors)) {
            $nic_filename = 'staff_nic_' . time() . '_' . uniqid() . '.' . $nic_ext;
            $nic_target = '../upload/' . $nic_filename;

            if (move_uploaded_file($nic_file['tmp_name'], $nic_target)) {
                $nic_copy = $nic_target;
            } else {
                $upload_errors[] = "Failed to upload NIC copy. Please try again.";
            }
        }
    } else {
        $upload_errors[] = "NIC copy is required.";
    }

    // Check if email already exists
    if (empty($upload_errors)) {
        $check_stmt = $conn->prepare("SELECT id FROM staff WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $upload_errors[] = "Email address already exists. Please use a different email.";
        }
    }

    // Insert into database if no errors
    if (empty($upload_errors)) {
        $stmt = $conn->prepare("INSERT INTO staff (name, email, phone, nic, address, position, description, profile_image, nic_copy) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $name, $email, $phone, $nic, $address, $position, $description, $profile_image, $nic_copy);

        if ($stmt->execute()) {
            $success_message = "Staff member added successfully!";

            // Clear form fields after successful submission
            echo '<script>
                document.addEventListener("DOMContentLoaded", function() {
                    document.getElementById("name").value = "";
                    document.getElementById("email").value = "";
                    document.getElementById("phone").value = "";
                    document.getElementById("nic").value = "";
                    document.getElementById("address").value = "";
                    document.getElementById("position").value = "";
                    document.getElementById("description").value = "";
                    document.getElementById("profile_image").value = "";
                    document.getElementById("nic_copy").value = "";
                });
            </script>';
        } else {
            $error_message = "Error adding staff member: " . $conn->error;

            // Clean up uploaded files if database insertion failed
            if (!empty($profile_image) && file_exists($profile_image)) {
                unlink($profile_image);
            }
            if (!empty($nic_copy) && file_exists($nic_copy)) {
                unlink($nic_copy);
            }
        }
    } else {
        $error_message = "Please fix the following errors:<br>" . implode("<br>", $upload_errors);
    }
}

// Handle staff deletion
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    // Get file paths first
    $stmt = $conn->prepare("SELECT profile_image, nic_copy FROM staff WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $staff = $result->fetch_assoc();

        // Delete files
        if (!empty($staff['profile_image']) && file_exists($staff['profile_image'])) {
            unlink($staff['profile_image']);
        }
        if (!empty($staff['nic_copy']) && file_exists($staff['nic_copy'])) {
            unlink($staff['nic_copy']);
        }

        // Delete from database
        $stmt = $conn->prepare("DELETE FROM staff WHERE id = ?");
        $stmt->bind_param("i", $delete_id);

        if ($stmt->execute()) {
            $success_message = "Staff member deleted successfully!";
        } else {
            $error_message = "Error deleting staff member: " . $conn->error;
        }
    } else {
        $error_message = "Staff member not found.";
    }
}

// Get all staff members
$staff_members = [];
$result = $conn->query("SELECT * FROM staff ORDER BY created_at DESC");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $staff_members[] = $row;
    }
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
    <title>Staff Management - D Mega Store</title>
    <style>
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 4px;
            margin: 10px 0;
            border: 1px solid #c3e6cb;
            border-left: 4px solid #28a745;
        }

        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 4px;
            margin: 10px 0;
            border: 1px solid #f5c6cb;
            border-left: 4px solid #dc3545;
        }

        .warning-message {
            background-color: #fff3cd;
            color: #856404;
            padding: 12px;
            border-radius: 4px;
            margin: 10px 0;
            border: 1px solid #ffeaa7;
            border-left: 4px solid #ffc107;
        }

        .file-info {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .required-field::after {
            content: " *";
            color: #dc3545;
        }



        .staff-list-btn-div {
            display: flex;
            gap: 10px;
        }

        .staff-list-btn-div button {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .seeMoreStaff {
            background-color: #007bff;
            color: white;
        }

        .seeMoreStaff:hover {
            background-color: #0056b3;
        }

        .deleteStaff {
            background-color: #dc3545;
            color: white;
        }

        .deleteStaff:hover {
            background-color: #c82333;
        }

        .popup-menu-staff {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .popup-menu-div {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .staff-deatils-img {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            justify-content: center;
        }

        .staff-img-div img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #ddd;
        }

        .staff-close-btn {
            text-align: center;
            margin-top: 20px;
        }

        .staff-close-btn button {
            padding: 10px 20px;
            background-color: #6c757d;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .staff-close-btn button:hover {
            background-color: #5a6268;
        }

        .file-input-group {
            position: relative;
        }

        .file-input-group input[type="file"] {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 100%;
        }

        /* Animation for messages */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success-message,
        .error-message,
        .warning-message {
            animation: slideIn 0.3s ease-out;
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

    <!-- Main product List start -->
    <main>
        <div class="maincontentStaff">
            <div class="nav-bar-for-products">
                <ul>
                    <li><a href="dashboard.php">Dashborad</a></li>
                    <li><a href="addProduct.php">Add Product</a></li>
                    <li><a href="promationAds.php">Promotion</a></li>
                    <li>Staff List</li>
                </ul>
            </div>
            <!-- Display Messages -->
            <?php if (isset($success_message) && !empty($success_message)): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error_message) && !empty($error_message)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <div class="staff-add-form">
                <div class="staff-form">
                    <h2>Staff Add Form</h2>
                    <form class="form" action="" method="POST" enctype="multipart/form-data" id="staffForm">
                        <div class="order-confirm-form floating-label">
                            <input id="name" name="name" type="text" required placeholder=""
                                value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                            <label for="name" class="required-field">Name :-</label>
                        </div>
                        <div class="order-confirm-form floating-label">
                            <input type="email" id="email" name="email" required placeholder=""
                                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            <label for="email" class="required-field">E-mail :-</label>
                        </div>
                        <div class="order-confirm-form floating-label">
                            <input type="text" id="phone" name="phone" required placeholder=""
                                value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                            <label for="phone" class="required-field">Phone Number :-</label>
                        </div>
                        <div class="order-confirm-form floating-label">
                            <input type="text" id="nic" name="nic" required placeholder=""
                                value="<?php echo isset($_POST['nic']) ? htmlspecialchars($_POST['nic']) : ''; ?>">
                            <label for="nic" class="required-field">NIC :-</label>
                        </div>
                        <div class="order-confirm-form floating-label">
                            <input type="text" id="address" name="address" required placeholder=""
                                value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>">
                            <label for="address" class="required-field">Address :-</label>
                        </div>
                        <div class="order-confirm-form floating-label">
                            <input type="text" id="position" name="position" required placeholder=""
                                value="<?php echo isset($_POST['position']) ? htmlspecialchars($_POST['position']) : ''; ?>">
                            <label for="position" class="required-field">Position :-</label>
                        </div>
                        <div class="order-confirm-form floating-label">
                            <textarea name="description" id="description"
                                placeholder="Description"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                        </div>

                        <div class="order-confirm-form file-input-group">
                            <label for="profile_image" class="required-field">Profile Image:-</label>
                            <input type="file" name="profile_image" id="profile_image" accept="image/*" required>
                            <div class="file-info">Accepted formats: JPG, JPEG, PNG, GIF | Max size: 5MB</div>
                        </div>
                        <div class="order-confirm-form file-input-group">
                            <label for="nic_copy" class="required-field">NIC/License Copy Attached:-</label>
                            <input type="file" name="nic_copy" id="nic_copy" accept="image/*,.pdf" required>
                            <div class="file-info">Accepted formats: JPG, JPEG, PNG, GIF, PDF | Max size: 10MB</div>
                        </div>

                        <div class="order-confirm-form floating-label">
                            <button class="order-Deatils-submit" type="submit" name="add_staff">Submit</button>
                        </div>
                        <div class="order-confirm-form floating-label">
                            <button type="reset" onclick="clearForm()">Clear All</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="staff-list-div">
                <div class="staff-list-div-head">
                    <h1>Staff View List (<?php echo count($staff_members); ?> staff members)</h1>
                </div>
                <div class="staff-list-items">
                    <?php if (count($staff_members) > 0): ?>
                        <?php foreach ($staff_members as $staff): ?>
                            <div class="staff-list-item">
                                <div class="staff-img">
                                    <img src="<?php echo !empty($staff['profile_image']) ? $staff['profile_image'] : 'https://via.placeholder.com/60?text=No+Image'; ?>"
                                        alt="<?php echo htmlspecialchars($staff['name']); ?>">
                                </div>
                                <div class="details-staff">
                                    <h2><?php echo htmlspecialchars($staff['name']); ?></h2>
                                    <h2><?php echo htmlspecialchars($staff['position']); ?></h2>
                                    <h2><?php echo htmlspecialchars($staff['phone']); ?></h2>
                                </div>
                                <div class="staff-list-btn-div">
                                    <button class="seeMoreStaff" onclick="showStaffDetails(<?php echo $staff['id']; ?>)">See
                                        More</button>
                                    <button class="deleteStaff"
                                        onclick="deleteStaff(<?php echo $staff['id']; ?>)">Delete</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="warning-message">
                            <i class="fas fa-info-circle"></i> No staff members found. Please add some staff members.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Staff Details Div With Popup -->
            <div class="popup-menu-staff" id="staffPopup" style="display: none;">
                <div class="popup-menu-div">
                    <div class="popup-menu-confirm-div-staff">
                        <div class="staff-details-list-des">
                            <div class="staff-deatils-img">
                                <div class="staff-img-div">
                                    <img id="popupProfileImage" src="" alt="Profile Image">
                                </div>
                                <div class="staff-img-div">
                                    <img id="popupNicCopy" src="" alt="NIC Copy" style="max-width: 200px;">
                                </div>
                            </div>
                            <div class="staff-details-down-div">
                                <div class="descrip-staff">
                                    <p id="popupDescription"></p>
                                </div>
                                <div class="descrip-staff-de">
                                    <h2 id="popupName"></h2>
                                    <h2 id="popupPosition"></h2>
                                    <h2 id="popupPhone"></h2>
                                    <h2 style="color: rgb(0, 119, 255);" id="popupEmail"></h2>
                                    <h2 id="popupNic"></h2>
                                    <h2 id="popupAddress"></h2>
                                    <h2 id="popupCreated"></h2>
                                </div>
                            </div>
                            <div class="staff-close-btn">
                                <button id="closeStaffList">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Additional details section -->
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
                <a href="../index.php"
                    style="color: white; text-decoration: none; font-size: 1em; font-weight: 600; padding: 8px 16px; border: 1px solid rgba(255,255,255,0.3); border-radius: 4px; transition: all 0.3s;">
                    <i class="bi bi-house-door-fill"></i> Home
                </a>
                <a href="./adminLogin.html"
                    style="color: white; text-decoration: none; font-size: 1em; font-weight: 600; padding: 8px 16px; border: 1px solid rgba(255,255,255,0.3); border-radius: 4px; transition: all 0.3s;">
                    <i class="fa-solid fa-right-to-bracket"></i> Logout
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
        // Staff details data (we'll populate this from PHP)
        const staffData = <?php echo json_encode($staff_members); ?>;

        // Function to show staff details in popup
        function showStaffDetails(staffId) {
            const staff = staffData.find(s => s.id == staffId);

            if (staff) {
                document.getElementById('popupName').textContent = staff.name;
                document.getElementById('popupPosition').textContent = staff.position;
                document.getElementById('popupPhone').textContent = staff.phone;
                document.getElementById('popupEmail').textContent = staff.email;
                document.getElementById('popupNic').textContent = staff.nic;
                document.getElementById('popupAddress').textContent = staff.address;
                document.getElementById('popupDescription').textContent = staff.description || 'No description provided.';
                document.getElementById('popupCreated').textContent = 'Added on: ' + new Date(staff.created_at).toLocaleDateString();

                // Set images
                const profileImg = document.getElementById('popupProfileImage');
                const nicImg = document.getElementById('popupNicCopy');

                profileImg.src = staff.profile_image || 'https://via.placeholder.com/100?text=No+Image';
                profileImg.alt = staff.name + ' Profile';

                // Check if NIC copy is an image or PDF
                if (staff.nic_copy) {
                    if (staff.nic_copy.toLowerCase().endsWith('.pdf')) {
                        nicImg.src = 'https://via.placeholder.com/200x100/FF0000/FFFFFF?text=PDF+File';
                        nicImg.alt = 'NIC PDF Document';
                        nicImg.onclick = function () {
                            window.open(staff.nic_copy, '_blank');
                        };
                        nicImg.style.cursor = 'pointer';
                    } else {
                        nicImg.src = staff.nic_copy;
                        nicImg.alt = staff.name + ' NIC Copy';
                    }
                } else {
                    nicImg.src = 'https://via.placeholder.com/200x100/CCCCCC/666666?text=No+Image';
                    nicImg.alt = 'No NIC Copy Available';
                }

                document.getElementById('staffPopup').style.display = 'flex';
            }
        }

        // Function to delete staff member
        function deleteStaff(staffId) {
            if (confirm('Are you sure you want to delete this staff member? This action cannot be undone.')) {
                window.location.href = '?delete_id=' + staffId;
            }
        }

        // Close popup when close button is clicked
        document.getElementById('closeStaffList').addEventListener('click', function () {
            document.getElementById('staffPopup').style.display = 'none';
        });

        // Close popup when clicking outside the content
        document.getElementById('staffPopup').addEventListener('click', function (e) {
            if (e.target === this) {
                this.style.display = 'none';
            }
        });

        // Auto-hide success/error messages after 5 seconds
        setTimeout(function () {
            const messages = document.querySelectorAll('.success-message, .error-message, .warning-message');
            messages.forEach(msg => {
                if (msg) {
                    msg.style.display = 'none';
                }
            });
        }, 5000);

        // Form validation before submission
        document.getElementById('staffForm').addEventListener('submit', function (e) {
            const profileImage = document.getElementById('profile_image');
            const nicCopy = document.getElementById('nic_copy');
            let isValid = true;
            let errorMessage = '';

            // Check file sizes
            if (profileImage.files.length > 0) {
                const profileFile = profileImage.files[0];
                if (profileFile.size > 5 * 1024 * 1024) { // 5MB
                    isValid = false;
                    errorMessage += 'Profile image must be less than 5MB.\n';
                }
            }

            if (nicCopy.files.length > 0) {
                const nicFile = nicCopy.files[0];
                if (nicFile.size > 10 * 1024 * 1024) { // 10MB
                    isValid = false;
                    errorMessage += 'NIC copy must be less than 10MB.\n';
                }
            }

            if (!isValid) {
                e.preventDefault();
                alert('Please fix the following errors:\n' + errorMessage);
            }
        });

        // Clear form function
        function clearForm() {
            document.getElementById('staffForm').reset();
        }

        // Show file size when user selects a file
        document.getElementById('profile_image').addEventListener('change', function (e) {
            if (this.files.length > 0) {
                const file = this.files[0];
                const fileSize = (file.size / (1024 * 1024)).toFixed(2);
                console.log(`Profile image selected: ${file.name} (${fileSize} MB)`);
            }
        });

        document.getElementById('nic_copy').addEventListener('change', function (e) {
            if (this.files.length > 0) {
                const file = this.files[0];
                const fileSize = (file.size / (1024 * 1024)).toFixed(2);
                console.log(`NIC copy selected: ${file.name} (${fileSize} MB)`);
            }
        });
    </script>
</body>

</html>