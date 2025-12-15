<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration - UPDATE THESE WITH YOUR ACTUAL CREDENTIALS
$host = '127.0.0.1';
$dbname = 'd_mega_store';
$username = 'root'; // Usually 'root' for local development
$password = ''; // Usually empty for XAMPP/WAMP

header('Content-Type: text/plain');

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if email is provided
    if (isset($_POST['email']) && !empty($_POST['email'])) {
        $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
        
        if ($email) {
            echo "Email validated: $email. ";
            
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM subscriptions WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                echo "You're already subscribed!";
            } else {
                // Insert new subscription
                $stmt = $pdo->prepare("INSERT INTO subscriptions (email, status) VALUES (?, 'active')");
                $stmt->execute([$email]);
                
                echo "Thank you for subscribing!";
            }
        } else {
            echo "Please enter a valid email address.";
        }
    } else {
        echo "Please enter your email address.";
    }
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
} catch (Exception $e) {
    echo "General Error: " . $e->getMessage();
}
?>