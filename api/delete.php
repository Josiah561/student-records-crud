<?php
// Member 5: Delete feature
require_once '../config/db.php';

// Allow DELETE only
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$input = getJsonInput();
$id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);

// A missing or invalid id cannot match any record
if ($id === false) {
    respond(['success' => false, 'message' => 'Student not found'], 404);
}

try {
    $stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {
        respond(['success' => false, 'message' => 'Student not found'], 404);
    }

    respond(['success' => true]);
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Could not delete student'], 500);
}