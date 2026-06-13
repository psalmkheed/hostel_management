<?php
session_start();
date_default_timezone_set('Africa/Lagos');
header('Content-Type: application/json');
require __DIR__ . "/../includes/autoloader.inc.php";
require __DIR__ . "/../connection/db.php";


$response = ['status' => 'error', 'message' => ''];

$req = new StudentController;

$req->isNotPostRequest();

$student_id = htmlentities(trim($_POST['student_id'] ?? ''));
$status = htmlentities(trim($_POST['status'] ?? ''));
$today = date('Y-m-d');

$allowed_statuses = ['Present', 'Absent', 'Late', 'Excused'];

if (empty($student_id) || empty($status)) {
      $response['message'] = 'All fields are required';
      echo json_encode($response);
      exit;
}

if (!in_array($status, $allowed_statuses)) {
      $response['message'] = 'Invalid status';
      echo json_encode($response);
      exit;
}

$conn = (new Connection())->getConnection();

try {
      $conn->beginTransaction();

      // Check if record exists for today
      $check = $conn->prepare("SELECT id FROM attendance WHERE student_id = :student_id AND date = :date");
      $check->execute([':student_id' => $student_id, ':date' => $today]);
      $record = $check->fetch(PDO::FETCH_OBJ);

      if ($record) {
            // Update existing record
            $stmt = $conn->prepare("UPDATE attendance SET status = :status 
                                    WHERE student_id = :student_id AND date = :date");
      } else {
            // Insert new record
            $stmt = $conn->prepare("INSERT INTO attendance (student_id, date, status) 
                                    VALUES (:student_id, :date, :status)");
      }

      $stmt->execute([
            ':status' => $status,
            ':student_id' => $student_id,
            ':date' => $today
      ]);

      $time_in = $record ? $record->time_in : null;
      $time_out = $record ? $record->time_out : null;

      $conn->commit();
      $response['status'] = 'success';
      $response['message'] = 'Attendance status updated to ' . $status;
      $response['time_in'] = $time_in ? date('h:i A', strtotime($time_in)) : null;
      $response['time_out'] = $time_out ? date('h:i A', strtotime($time_out)) : null;

} catch (PDOException $e) {
      $conn->rollBack();
      $response['message'] = 'Error: ' . $e->getMessage();
}

echo json_encode($response);