<?php
// Member 4: Update feature
require_once '../config/db.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'PUT') {
    header('Allow: PUT');
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$input = getJsonInput();
if (!is_array($input)) {
    respond(['success' => false, 'message' => 'Invalid JSON payload'], 400);
}

$rawId = $input['id'] ?? null;
$id = is_bool($rawId) ? false : filter_var($rawId, FILTER_VALIDATE_INT);
if ($id === false || $id <= 0) {
    respond(['success' => false, 'message' => 'Student ID must be a positive whole number.'], 400);
}

$name = is_string($input['name'] ?? null) ? trim($input['name']) : '';
if ($name === '' || mb_strlen($name) > 100) {
    respond(['success' => false, 'message' => 'Enter a name with 1 to 100 characters.'], 400);
}

$course = is_string($input['course'] ?? null) ? trim($input['course']) : '';
if ($course === '' || mb_strlen($course) > 50) {
    respond(['success' => false, 'message' => 'Enter a course with 1 to 50 characters.'], 400);
}

$rawYear = $input['year_level'] ?? $input['year'] ?? null;
$yearLevel = is_bool($rawYear) ? false : filter_var($rawYear, FILTER_VALIDATE_INT);
if ($yearLevel === false || $yearLevel < 1 || $yearLevel > 5) {
    respond(['success' => false, 'message' => 'Year level must be a whole number from 1 to 5.'], 400);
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
