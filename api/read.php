<?php
// Member 3: Read feature
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$search = $_GET['search'] ?? '';
if (!is_string($search)) {
    respond(['success' => false, 'message' => 'Search must be plain text.'], 400);
}

$search = trim($search);
if (mb_strlen($search) > 100) {
    respond(['success' => false, 'message' => 'Search text must be 100 characters or fewer.'], 400);
}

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
    respond(['success' => false, 'message' => 'Could not load student records. Please try again later.'], 500);
}