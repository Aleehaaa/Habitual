
<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validation
    if (empty($email) || empty($password)) {
        header("Location: auth.html?message=Email and password are required&type=error");
        exit();
    }
    
    try {
        $conn = getConnection();
        
        // Get user by email
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() === 0) {
            header("Location: auth.html?message=Invalid email or password&type=error");
            exit();
        }
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            
            header("Location: dashboard.html");
            exit();
        } else {
            header("Location: auth.html?message=Invalid email or password&type=error");
            exit();
        }
        
    } catch(PDOException $e) {
        header("Location: auth.html?message=Login failed. Please try again&type=error");
        exit();
    }
} else {
    header("Location: auth.html");
    exit();
}
?>