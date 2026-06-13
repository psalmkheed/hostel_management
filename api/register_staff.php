<?php
session_start();
header("Content-Type: application/json");
require __DIR__ . "/../includes/autoloader.inc.php";
require __DIR__ . "/../connection/db.php";

$response = [
      'status' => "error",
      'message' => ""
];

$method_check = new StudentController;

$method_check->isNotPostRequest();

$conn = (new Connection())->getConnection();

try{
      $conn->beginTransaction();

      $surname = htmlspecialchars(trim($_POST['surname'] ?? ''));
      $fname = htmlspecialchars(trim($_POST['firstName'] ?? ''));
      $other_name = htmlspecialchars(trim($_POST['otherName'] ?? ''));
      $gender = htmlspecialchars(trim($_POST['gender'] ?? ''));
      $hostel = trim($_POST['hostel'] ?? '');
      $phone = htmlspecialchars(trim($_POST['staffPhone'] ?? ''));

      $fillable = new StaffController();

      foreach ($fillable->isEmptyInput() as $field) {
            if (empty($_POST[$field])) {
                  $response['message'] = "{$field} cannot be empty";
                  echo json_encode($response);
                  exit;
            }
      };

      // Check if staff already exists
      $staff_check = (new StudentController())->checkUserExists('*', 'hostel_staff', 'phone', $phone);

      foreach ($staff_check as $sc) {
            // fetch staff from the database
            if ($staff_check) {
                  $response["message"] = "Phone number $phone already assigned to $sc->surname $sc->first_name";
                  echo json_encode($response);
                  exit;
            }
      }

      // file upload processor
      $profile_photo_path = null;
      if (isset($_FILES['staffImage']) && $_FILES['staffImage']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['staffImage']['error'] !== UPLOAD_ERR_OK) {
                  $response['message'] = 'File upload error code: ' . $_FILES['staffImage']['error'];
                  echo json_encode($response);
                  exit;
            }

            $file_size = $_FILES['staffImage']['size'];
            $allowed_ext = ['jpeg', 'jpg', 'webp', 'png'];
            $file_name = $_FILES['staffImage']['name'];
            $file_tmp = $_FILES['staffImage']['tmp_name'];
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            // if staffImage not in allowed ext array
            if (!in_array($ext, $allowed_ext, true)) {
                  $response['message'] = 'Invalid image format. Only JPG, PNG, WEBP and PNG allowed.';
                  echo json_encode($response);
                  exit;
            }
            // if staffImage is > 2MB
            if ($file_size > (2 * 1024 * 1024)) {
                  $response['message'] = 'Image size exceed 2MB limit.';
                  echo json_encode($response);
                  exit;
            }

            $new_name = uniqid('staff_') . time() . '.' . $ext;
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
      $stmt = $conn->prepare(
            "INSERT INTO hostel_staff (surname, first_name, other_name, phone, gender, hostel_type, photo ) 
            VALUES (
            :surname, :first_name, :other_name, :phone, :gender, :hostel_type, :photo
            )"
      );

      $stmt->execute([
            ':surname' => $surname,
            ':first_name' => $fname,
            ':other_name' => $other_name,
            ':phone' => $phone,
            ':gender' => $gender,
            ':hostel_type' => $hostel,
            ':photo' => $profile_photo_path
      ]);

      $conn->commit();

      $response["status"] = "success";
      $response["message"] = "$surname $fname with phone number $phone registered successfully";
      echo json_encode($response);
      exit;

} catch(PDOException $e){
      $conn->rollBack();
      die("Error registering staff to the database " . $e->getMessage());
}