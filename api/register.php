<?php
session_start();
header("Content-Type: application/json");
require __DIR__ . "/../includes/autoloader.inc.php";
require __DIR__ . "/../connection/db.php";
require __DIR__ . "/../admin/generate_qr.php";

$response = [
      'status' => 'error',
      'message' => ''
];

$res = new StudentController;

$res->isNotPostRequest();

$conn = (new Connection())->getConnection();

try {
      $conn->beginTransaction();

      // Declaring input fields variables
      $surname = htmlspecialchars(trim($_POST['surname'] ?? ''));
      $fname = htmlspecialchars(trim($_POST['firstName'] ?? ''));
      $other_name = htmlspecialchars(trim($_POST['otherName'] ?? ''));
      $student_id = htmlspecialchars(trim($_POST['studentId'] ?? ''));
      $class = htmlspecialchars(trim($_POST['class'] ?? ''));
      $gender = htmlspecialchars(trim($_POST['gender'] ?? ''));
      $hostel_parent = "";
      $parent_phone = htmlspecialchars(trim($_POST['parentPhone'] ?? ''));
      $hostel = (trim($_POST['hostel'] ?? ''));

      // Checking for empty input field
      $fillable = new StudentController();

      foreach ($fillable->isEmptyInput() as $field) {
            if (empty($_POST[$field])) {
                  $response['message'] = "{$field} cannot be empty";
                  echo json_encode($response);
                  exit;
            }
      };

      // Check if student already exists
      $student_check = (new StudentController())->checkUserExists('*', 'students', 'student_id', $student_id);

      foreach ($student_check as $sc) {
            // fetch student from the database
            if ($student_check) {
                  $response["message"] = "Student ID $student_id already assigned to $sc->surname $sc->first_name";
                  echo json_encode($response);
                  exit;
            }
      }

      $hostel_parent_check = $conn->prepare("SELECT * FROM hostel_staff WHERE hostel_type = :hostel");

      $hostel_parent_check->execute([
            ':hostel' => $hostel
      ]);

      $res = $hostel_parent_check->fetch(PDO::FETCH_OBJ);

      if ($res) {
            $title = ($res->gender === 'male') ? 'Mr.' : 'Ms.';
            $hostel_parent = $title . ' ' . $res->first_name . ' ' . $res->last_name;
      } else {
            $hostel_parent = "No hostel parent assigned";
      }

      // file upload processor
      $profile_photo_path = null;
      if (isset($_FILES['studentImage']) && $_FILES['studentImage']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['studentImage']['error'] !== UPLOAD_ERR_OK) {
                  $response['message'] = 'File upload error code: ' . $_FILES['studentImage']['error'];
                  echo json_encode($response);
                  exit;
            }

            $file_size = $_FILES['studentImage']['size'];
            $allowed_ext = ['jpeg', 'jpg', 'webp', 'png'];
            $file_name = $_FILES['studentImage']['name'];
            $file_tmp = $_FILES['studentImage']['tmp_name'];
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            // if studentImage not in allowed ext array
            if (!in_array($ext, $allowed_ext, true)) {
                  $response['message'] = 'Invalid image format. Only JPG, PNG, WEBP and PNG allowed.';
                  echo json_encode($response);
                  exit;
            }
            // if studentImage is > 2MB
            if ($file_size > (2 * 1024 * 1024)) {
                  $response['message'] = 'Image size exceed 2MB limit.';
                  echo json_encode($response);
                  exit;
            }

            $new_name = uniqid('profile_') . time() . '.' . $ext;
            $dest_dir = __DIR__ . '/../uploads/profile_photos/';

            // check if directory not exists then create one
            if (!is_dir($dest_dir)) {
                  if (!mkdir($dest_dir, 0777, true)) {
                        $response['message'] = 'Failed to create upload directory.';
                        echo json_encode($response);
                        exit;
                  }
            }

            if (move_uploaded_file($file_tmp, $dest_dir . $new_name)) {
                  $profile_photo_path = $new_name;
            } else {
                  $response['message'] = 'Failed to move uploaded file.';
                  echo json_encode($response);
                  exit;
            }
      }

      $stmt = $conn->prepare("INSERT INTO students (surname, first_name, other_name, student_id, class, gender, hostel, hostel_parent, parent_phone, profile_photo ) VALUES (:surname, :first_name, :other_name, :student_id, :class, :gender, :hostel, :hostel_parent, :parent_phone, :profile_photo)");

      $stmt->execute([
            ':surname' => $surname,
            ':first_name' => $fname,
            ':other_name' => $other_name,
            ':student_id' => $student_id,
            ':class' => $class,
            ':gender' => $gender,
            ':hostel' => $hostel,
            ':hostel_parent' => $hostel_parent,
            ':parent_phone' => $parent_phone,
            ':profile_photo' => $profile_photo_path
      ]);

      $conn->commit();

      // Auto-generate QR code for the new student
      generateQrCode($student_id);

      $response["status"] = "success";
      $response["message"] = "$surname $fname with student ID $student_id registered successfully";
      echo json_encode($response);
      exit;
} catch (PDOException $e) {

      $conn->rollBack();

      die("Connection Error " . $e->getMessage());
}