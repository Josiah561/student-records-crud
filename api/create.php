<?php
// Member 2: Create feature
require_once '../config/db.php';

// Allow POST only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$input = getJsonInput();

$name   = trim($input['name'] ?? '');
$course = trim($input['course'] ?? '');
$year   = filter_var($input['year_level'] ?? null, FILTER_VALIDATE_INT);

// Validate
if ($name === '' || $course === '' || $year === false || $year === null) {
    respond(['success' => false, 'message' => 'Name, course, and year level are required'], 422);
}
if (mb_strlen($name) > 100) {
    respond(['success' => false, 'message' => 'Name must be 100 characters or less'], 422);
}
if (mb_strlen($course) > 50) {
    respond(['success' => false, 'message' => 'Course must be 50 characters or less'], 422);
}
if ($year < 1 || $year > 5) {
    respond(['success' => false, 'message' => 'Year level must be between 1 and 5'], 422);
}

// Insert with a prepared statement
try {
    $stmt = $pdo->prepare(
        'INSERT INTO students (name, course, year_level) VALUES (:name, :course, :year_level)'
    );
    $stmt->execute([
        ':name'       => $name,
        ':course'     => $course,
        ':year_level' => $year,
    ]);

    respond([
        'success' => true,
        'message' => 'Student added',
        'id'      => (int) $pdo->lastInsertId(),
    ], 201);
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Failed to add student'], 500);
}
