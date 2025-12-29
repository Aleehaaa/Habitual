<?php
require_once 'config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $habit_id = intval($_POST['habit_id']);
    $user_id = $_SESSION['user_id'];
    
    try {
        $conn = getConnection();
        
        // Verify habit belongs to user
        $stmt = $conn->prepare("SELECT id, goal, completed, last_completed FROM habits WHERE id = ? AND user_id = ?");
        $stmt->execute([$habit_id, $user_id]);
        
        if ($stmt->rowCount() === 0) {
            echo json_encode(['success' => false, 'message' => 'Habit not found']);
            exit();
        }
        
        $habit = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Increment completed count
        $new_completed = $habit['completed'] + 1;
        
        // Update habit
        $stmt = $conn->prepare("
            UPDATE habits 
            SET completed = ?, last_completed = CURDATE() 
            WHERE id = ?
        ");
        $stmt->execute([$new_completed, $habit_id]);
        
        // Record completion in history
        $stmt = $conn->prepare("
            INSERT INTO habit_completions (habit_id, user_id, completion_date) 
            VALUES (?, ?, CURDATE())
            ON DUPLICATE KEY UPDATE created_at = CURRENT_TIMESTAMP
        ");
        $stmt->execute([$habit_id, $user_id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Habit marked as complete',
            'completed' => $new_completed
        ]);
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Failed to complete habit']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
