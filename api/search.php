<?php
declare(strict_types=1);
require __DIR__ . "/../connection/db.php";

header('Content-Type: application/json');

$q = trim($_GET['q'] ?? '');

if (strlen($q) < 2) {
    echo json_encode(['status' => 'error', 'message' => 'Query too short']);
    exit;
}

try {
    $conn = (new Connection())->getConnection();
    $term = "%$q%";

    $stmt = $conn->prepare("
        SELECT id, student_id, surname, first_name, other_name,
               class, gender, hostel, status, profile_photo
        FROM students
        WHERE (
            CONCAT(surname, ' ', first_name) LIKE :term1
            OR CONCAT(first_name, ' ', surname) LIKE :term2
            OR student_id LIKE :term3
            OR surname LIKE :term4
            OR first_name LIKE :term5
        )
        ORDER BY surname ASC
        LIMIT 20
    ");

    $stmt->execute([
        ':term1' => $term,
        ':term2' => $term,
        ':term3' => $term,
        ':term4' => $term,
        ':term5' => $term,
    ]);

    $students = $stmt->fetchAll(PDO::FETCH_OBJ);

    echo json_encode(['status' => 'success', 'data' => $students, 'count' => count($students)]);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Search failed']);
}