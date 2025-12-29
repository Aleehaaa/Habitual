<?php
require_once 'config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $habit_id = intval($_POST['habit_id']);
    $user_id = $_SESSION['user_id'];
    
    try {
        $conn = getConnection();
        
        // Delete habit (only if it belongs to the user)
        $stmt = $conn->prepare("DELETE FROM habits WHERE id = ? AND user_id = ?");
        $stmt->execute([$habit_id, $user_id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Habit deleted successfully'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Habit not found or already deleted'
            ]);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Failed to delete habit']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
