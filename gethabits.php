<?php
require_once 'config.php';
requireLogin();

header('Content-Type: application/json');

try {
    $conn = getConnection();
    $user_id = $_SESSION['user_id'];
    
    // Reset completed count if it's a new day
    $stmt = $conn->prepare("
        UPDATE habits 
        SET completed = 0 
        WHERE user_id = ? 
        AND (last_completed IS NULL OR last_completed != CURDATE())
    ");
    $stmt->execute([$user_id]);
    
    // Get all habits for the user
    $stmt = $conn->prepare("
        SELECT id, name, description, goal, completed, last_completed, created_at
        FROM habits
        WHERE user_id = ?
        ORDER BY created_at DESC
    ");
    $stmt->execute([$user_id]);
    
    $habits = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'habits' => $habits
    ]);
    
} catch(PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch habits'
    ]);
}
?>
