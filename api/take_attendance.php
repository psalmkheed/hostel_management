<?php
session_start();
date_default_timezone_set('Africa/Lagos');
header('Content-Type: application/json');
require __DIR__ . "/../includes/autoloader.inc.php";
require __DIR__ . "/../connection/db.php";


$response = [
      'message' => '',
      'status' => 'error',
      'student' => [],
      'time' => ''
];

$res = new StudentController;

$res->isNotPostRequest();


$student_id = htmlentities(trim($_POST['student_id'] ?? ''));
$action = htmlentities(trim($_POST['action'] ?? ''));
$today = date('Y-m-d');
$now = date('H:i:s');

if ($student_id === '' || $action === '') {
      $response['message'] = 'All fields are required';
      echo json_encode($response);
      exit;
}

$conn = (new Connection())->getConnection();

try {
      $conn->beginTransaction();

      // Check if attendance record exists for today
      $check = $conn->prepare("SELECT id, time_in, time_out FROM attendance 
                               WHERE student_id = :student_id AND date = :date");
      $check->execute([':student_id' => $student_id, ':date' => $today]);
      $record = $check->fetch(PDO::FETCH_OBJ);

      if ($check->rowCount() == 0) {

            $response['message'] = "Student does not exist";
            echo json_encode($response);
            exit;
      }
      
      if ($action === 'auto') {
            $check = $conn->prepare("SELECT id, time_in, time_out FROM attendance 
                               WHERE student_id = :student_id AND date = :date");
            $check->execute([':student_id' => $student_id, ':date' => $today]);
            $record = $check->fetch(PDO::FETCH_OBJ);

            if (!$record) {
                  $action = 'time_in';
            } elseif ($record->time_in && !$record->time_out) {
                  $action = 'time_out';
            } else {
                  $response['message'] = 'Attendance already fully recorded for today';
                  echo json_encode($response);
                  exit;
            }
      }

      if ($action === 'time_in') {
            if ($record && $record->time_in) {
                  $response['message'] = 'Time in already recorded';
                  echo json_encode($response);
                  exit;
            }

            if ($record) {
                  // UPDATE existing record to add time_in
                  $stmt = $conn->prepare("UPDATE attendance SET time_in = :time_in, status = 'Present' 
                                          WHERE student_id = :student_id AND date = :date");
                  $stmt->execute([
                        ':time_in' => $now,
                        ':student_id' => $student_id,
                        ':date' => $today
                  ]);
            } else {
                  // ✅ INSERT new attendance record
                  $stmt = $conn->prepare("INSERT INTO attendance (student_id, date, time_in, status) 
                                          VALUES (:student_id, :date, :time_in, 'Present')");
                  $stmt->execute([
                        ':student_id' => $student_id,
                        ':date' => $today,
                        ':time_in' => $now
                  ]);
            }

      } elseif ($action === 'time_out') {
            if (!$record || !$record->time_in) {
                  $response['message'] = 'Time in must be recorded first';
                  echo json_encode($response);
                  exit;
            }

            if ($record->time_out) {
                  $response['message'] = 'Time out already recorded';
                  echo json_encode($response);
                  exit;
            }

            // ✅ UPDATE existing record with time_out
            $stmt = $conn->prepare("UPDATE attendance SET time_out = :time_out 
                                    WHERE student_id = :student_id AND date = :date");
            $stmt->execute([
                  ':time_out' => $now,
                  ':student_id' => $student_id,
                  ':date' => $today
            ]);
      }

      $conn->commit();

      // Fetch updated student info for the card
      $info = $conn->prepare("SELECT s.surname, s.first_name, s.class, s.profile_photo, 
                                     a.time_in, a.time_out 
                              FROM students s 
                              LEFT JOIN attendance a ON s.student_id = a.student_id 
                                    AND a.date = :date
                              WHERE s.student_id = :student_id");
      $info->execute([':student_id' => $student_id, ':date' => $today]);
      $studentInfo = $info->fetch(PDO::FETCH_OBJ);

      $response['status'] = 'success';
      $response['time'] = date('h:i A');
      $response['message'] = ucfirst(str_replace('_', ' ', $action)) . ' recorded at ' . date('h:i A');
      $response['student'] = [
            'name' => "$studentInfo->surname $studentInfo->first_name",
            'student_id' => $student_id,
            'class' => $studentInfo->class,
            'profile_photo' => $studentInfo->profile_photo,
            'initials' => strtoupper(substr($studentInfo->surname, 0, 1) . substr($studentInfo->first_name, 0, 1)),
            'time_in' => $studentInfo->time_in ? date('h:i A', strtotime($studentInfo->time_in)) : null,
            'time_out' => $studentInfo->time_out ? date('h:i A', strtotime($studentInfo->time_out)) : null,
      ];

} catch (PDOException $e) {
      $conn->rollBack();
      $response['message'] = 'Error: ' . $e->getMessage();
}

echo json_encode($response);