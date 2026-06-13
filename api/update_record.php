<?php

require __DIR__ . "/../includes/autoloader.inc.php";
require __DIR__ . "/../connection/db.php";

header('Content-Type: application/json');

$conn = (new Connection())->getConnection();

try {
      $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

      if (!$id) {
            echo json_encode([
                  'status' => 'error',
                  'message' => 'Invalid or missing ID'
            ]);
            exit;
      }

      $surname = htmlspecialchars(trim($_POST['surname'] ?? ''));
      $first_name = htmlspecialchars(trim($_POST['first_name'] ?? ''));
      $other_name = htmlspecialchars(trim($_POST['other_name'] ?? ''));
      $class = htmlspecialchars(trim($_POST['student_class'] ?? ''));
      $gender = htmlspecialchars(trim($_POST['gender'] ?? ''));
      $hostel = trim($_POST['hostel'] ?? '');
      $hostel_parent= "" ;

      

      if (empty($surname) || empty($first_name) || empty($class) || empty($gender) || empty($hostel)) {
            echo json_encode([
                  'status' => 'error',
                  'message' => 'All required fields (Surname, First Name, Class, Gender, Hostel) must be filled.'
            ]);
            exit;
      }

      // Handle profile photo upload
      $profile_photo_path = null;
      $upload_new_photo = isset($_FILES['studentImage']) && $_FILES['studentImage']['error'] !== UPLOAD_ERR_NO_FILE;

      if ($upload_new_photo) {
            if ($_FILES['studentImage']['error'] !== UPLOAD_ERR_OK) {
                  echo json_encode([
                        'status' => 'error',
                        'message' => 'File upload error code: ' . $_FILES['studentImage']['error']
                  ]);
                  exit;
            }

            $file_size = $_FILES['studentImage']['size'];
            $allowed_ext = ['jpeg', 'jpg', 'webp', 'png'];
            $file_name = $_FILES['studentImage']['name'];
            $file_tmp = $_FILES['studentImage']['tmp_name'];
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed_ext)) {
                  echo json_encode([
                        'status' => 'error',
                        'message' => 'Invalid image format. Only JPG, JPEG, WEBP and PNG allowed.'
                  ]);
                  exit;
            }

            if ($file_size > (2 * 1024 * 1024)) {
                  echo json_encode([
                        'status' => 'error',
                        'message' => 'Image size exceeds 2MB limit.'
                  ]);
                  exit;
            }

            $new_name = uniqid('profile_') . time() . '.' . $ext;
            $dest_dir = __DIR__ . '/../uploads/profile_photos/';

            if (!is_dir($dest_dir)) {
                  mkdir($dest_dir, 0777, true);
            }

            if (move_uploaded_file($file_tmp, $dest_dir . $new_name)) {
                  $profile_photo_path = $new_name;

                  // Get existing photo to delete from disk
                  $stmt_old = $conn->prepare("SELECT profile_photo FROM students WHERE id = ?");
                  $stmt_old->execute([$id]);
                  $old_photo = $stmt_old->fetchColumn();
                  if ($old_photo && file_exists($dest_dir . $old_photo)) {
                        @unlink($dest_dir . $old_photo);
                  }
            } else {
                  echo json_encode([
                        'status' => 'error',
                        'message' => 'Failed to save uploaded image.'
                  ]);
                  exit;
            }
      }
      $hostel_parent_check = $conn->prepare("SELECT * FROM hostel_staff WHERE hostel_type = :hostel");

      $hostel_parent_check->execute([
            ':hostel' => $hostel
      ]);

      $res = $hostel_parent_check->fetch(PDO::FETCH_OBJ);

      if ($res) {
            $title = ($res->gender === 'male') ? 'Mr.' : 'Mrs.';
            $hostel_parent = $title . ' ' . $res->surname . ' ' . $res->first_name;
      } else {
            $hostel_parent = "No hostel parent assigned";
      }
      
      if ($profile_photo_path) {
            $sql = "UPDATE students 
                  SET surname = ?, first_name = ?, other_name = ?, class = ?, gender = ?, hostel = ?, hostel_parent = ?, profile_photo = ?
                  WHERE id = ?";
            $params = [$surname, $first_name, $other_name, $class, $gender, $hostel, $hostel_parent, $profile_photo_path, $id];
      } else {
            $sql = "UPDATE students 
                  SET surname = ?, first_name = ?, other_name = ?, class = ?, gender = ?, hostel = ?, hostel_parent = ?
                  WHERE id = ?";
            $params = [$surname, $first_name, $other_name, $class, $gender, $hostel, $hostel_parent, $id];
      }

      $stmt = $conn->prepare($sql);
      $stmt->execute($params);

      echo json_encode([
            'status' => 'success',
            'message' => 'Student updated successfully'
      ]);
} catch (PDOException $e) {
      echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
      ]);
}