<?php
// Member 4: Update feature
require_once '../config/db.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'PUT') {
    header('Allow: PUT');
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$input = getJsonInput();
if (!is_array($input) || $input === []) {
    respond(['success' => false, 'message' => 'Please enter valid JSON data in the request body'], 400);
}

$rawId = $input['id'] ?? null;
if ($rawId === null || (is_string($rawId) && trim($rawId) === '')) {
    respond(['success' => false, 'message' => 'Student ID is required.'], 400);
}
$id = is_bool($rawId) ? false : filter_var($rawId, FILTER_VALIDATE_INT);
if ($id === false || $id <= 0) {
    respond(['success' => false, 'message' => 'Student ID must be a positive whole number.'], 400);
}

if (!isset($input['name'])) {
    respond(['success' => false, 'message' => 'Name is required.'], 400);
}
if (!is_string($input['name'])) {
    respond(['success' => false, 'message' => 'Name must be text.'], 400);
}
$name = trim($input['name']);
if ($name === '') {
    respond(['success' => false, 'message' => 'Name cannot be blank.'], 400);
}
if (mb_strlen($name) > 100) {
    respond(['success' => false, 'message' => 'Name cannot exceed 100 characters.'], 400);
}

if (!isset($input['course'])) {
    respond(['success' => false, 'message' => 'Course is required.'], 400);
}
if (!is_string($input['course'])) {
    respond(['success' => false, 'message' => 'Course must be text.'], 400);
}
$course = trim($input['course']);
if ($course === '') {
    respond(['success' => false, 'message' => 'Course cannot be blank.'], 400);
}
if (mb_strlen($course) > 50) {
    respond(['success' => false, 'message' => 'Course cannot exceed 50 characters.'], 400);
}

$rawYear = $input['year_level'] ?? $input['year'] ?? null;
if ($rawYear === null || (is_string($rawYear) && trim($rawYear) === '')) {
    respond(['success' => false, 'message' => 'Year level is required.'], 400);
}
$yearLevel = is_bool($rawYear) ? false : filter_var($rawYear, FILTER_VALIDATE_INT);
if ($yearLevel === false) {
    respond(['success' => false, 'message' => 'Year level must be a whole number.'], 400);
}
if ($yearLevel < 1 || $yearLevel > 5) {
    respond(['success' => false, 'message' => 'Year level must be between 1 and 5.'], 400);
}

try {
    $stmt = $pdo->prepare(
        'UPDATE students SET name = :name, course = :course, year_level = :year_level WHERE id = :id'
    );
    $stmt->execute([
        ':name' => $name,
        ':course' => $course,
        ':year_level' => $yearLevel,
        ':id' => $id,
    ]);

    // MySQL returns 0 updated rows when values do not change, so check if the student exists.
    if ($stmt->rowCount() === 0) {
        $check = $pdo->prepare('SELECT 1 FROM students WHERE id = :id');
        $check->execute([':id' => $id]);
        if (!$check->fetchColumn()) {
            respond(['success' => false, 'message' => 'Student not found.'], 404);
        }
    }
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Failed to update student.'], 500);
}

respond([
    'success' => true,
    'message' => 'Student updated.',
    'data' => [
        'id' => $id,
        'name' => $name,
        'course' => $course,
        'year_level' => $yearLevel,
    ],
]);
