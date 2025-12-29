<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    // Validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        header("Location: contact.html?message=All fields are required&type=error");
        exit();
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: contact.html?message=Invalid email address&type=error");
        exit();
    }
    
    try {
        $conn = getConnection();
        
        // Insert contact message
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);
        
        header("Location: contact.html?message=Message sent successfully! We'll get back to you soon.&type=success");
        exit();
        
    } catch(PDOException $e) {
        header("Location: contact.html?message=Failed to send message. Please try again&type=error");
        exit();
    }
} else {
    header("Location: contact.html");
    exit();
}
?>