<?php
require_once 'config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $goal = intval($_POST['goal']);
    $user_id = $_SESSION['user_id'];
    
    // Validation
    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Habit name is required']);
        exit();
    }
    
    if ($goal < 1) {
        echo json_encode(['success' => false, 'message' => 'Goal must be at least 1']);
        exit();
    }
    
    try {
        $conn = getConnection();
        
        $stmt = $conn->prepare("INSERT INTO habits (user_id, name, description, goal) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $name, $description, $goal]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Habit added successfully',
            'habit_id' => $conn->lastInsertId()
        ]);
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Failed to add habit']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
