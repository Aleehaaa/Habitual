
<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        header("Location: auth.html?message=All fields are required&type=error");
        exit();
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: auth.html?message=Invalid email address&type=error");
        exit();
    }
    
    if (strlen($password) < 6) {
        header("Location: auth.html?message=Password must be at least 6 characters&type=error");
        exit();
    }
    
    if ($password !== $confirm_password) {
        header("Location: auth.html?message=Passwords do not match&type=error");
        exit();
    }
    
    try {
        $conn = getConnection();
        
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            header("Location: auth.html?message=Email already registered&type=error");
            exit();
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $hashed_password]);
        
        // Auto login after signup
        $_SESSION['user_id'] = $conn->lastInsertId();
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        
        header("Location: dashboard.html");
        exit();
        
    } catch(PDOException $e) {
        header("Location: auth.html?message=Registration failed. Please try again&type=error");
        exit();
    }
} else {
    header("Location: auth.html");
    exit();
}
?>
