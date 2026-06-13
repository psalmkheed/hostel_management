<?php
session_start();
header('Content-Type: application/json');
require __DIR__ . "/../includes/autoloader.inc.php";
require __DIR__ . "/../connection/db.php";

$conn = (new Connection())->getConnection();
$response = ['status' => 'error', 'message' => ''];


$method_check = (new StudentController())->isNotPostRequest();

$student_id = htmlentities(trim($_POST['student_id'] ?? ''));

if (empty($student_id)) {
      $response['message'] = 'Student ID is required';
      echo json_encode($response);
      exit;
}


try {

      $conn->beginTransaction();
      $stmt = $conn->prepare("SELECT profile_photo FROM students WHERE student_id = :student_id");
      $stmt->execute([':student_id' => $student_id]);
      $student = $stmt->fetch(PDO::FETCH_OBJ);

      if (!$student) {
            $response['message'] = 'Student not found';
            echo json_encode($response);
            exit;
      }

      // Delete student from DB
      $db = new StudentController();
      $deleted = $db->deleteStudents('students', 'student_id', $student_id);

      if ($deleted) {
            // Unlink photo if it exists
            if (!empty($student->profile_photo)) {
                  $photo_path = __DIR__ . '/../uploads/profile_photos/' . $student->profile_photo;

                  if (file_exists($photo_path)) {
                        unlink($photo_path);
                  }
            }

            $conn->commit();
            $response['status'] = 'success';
            $response['message'] = 'Student deleted successfully';
      } else {
            $conn->rollBack();
            $response['message'] = 'Failed to delete student';
      }

} catch (Exception $e) {
      $conn->rollBack();
      $response['message'] = 'Error: ' . $e->getMessage();
}

echo json_encode($response);