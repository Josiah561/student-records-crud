<?php
// Member 3: Read feature
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

try {
    $stmt = $pdo->prepare('SELECT id, name, course, year_level FROM students ORDER BY name');
    $stmt->execute();
    respond(['success' => true, 'data' => $stmt->fetchAll()]);
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Database error'], 500);
}