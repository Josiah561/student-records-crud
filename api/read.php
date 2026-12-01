<?php
// Member 3: Read feature
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$search = trim($_GET['search'] ?? '');

try {
    if ($search !== '') {
        $like = '%' . $search . '%';
        $stmt = $pdo->prepare('SELECT id, name, course, year_level FROM students WHERE name LIKE ? OR course LIKE ? ORDER BY name');
        $stmt->execute([$like, $like]);
    } else {
        $stmt = $pdo->prepare('SELECT id, name, course, year_level FROM students ORDER BY name');
        $stmt->execute();
    }
    respond(['success' => true, 'data' => $stmt->fetchAll()]);
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Database error'], 500);
}