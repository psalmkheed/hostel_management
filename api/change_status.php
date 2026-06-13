<?php

session_start();

header('Content-Type: application/json');

require __DIR__ . "/../includes/autoloader.inc.php";
require __DIR__ . "/../connection/db.php";

$response = [
      'status' => 'error',
      'message' => ''
];

if (!isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REUEST_METHOD'] !== 'POST') {
      $response['message'] = 'Invalid request method';

      echo json_encode($response);
      exit;
}

$student_id = trim($_POST['student_id'] ?? '');
$current_status = trim($_POST['current_status'] ?? '');

if ($student_id === '' || $current_status === '') {

      $response['message'] = 'All fields are required';

      echo json_encode($response);
      exit;
}

// Toggle status
$new_status = $current_status === '1' ? '0' : '1';

$statusText = $new_status === '1'
      ? 'Active'
      : 'Inactive';

$conn = (new Connection())->getConnection();

try {

      $conn->beginTransaction();

      (new StudentController())->changeStudentStatus(
            'students',
            $new_status,
            $student_id
      );

      $conn->commit();

      $response = [
            'status' => 'success',
            'new_status' => $new_status,
            'message' => "Student status updated to {$statusText}"
      ];

} catch (PDOException $e) {

      $conn->rollBack();

      $response['message'] = $e->getMessage();
}

echo json_encode($response);
exit;