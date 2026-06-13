<?php
class StudentController
{
      protected ?PDO $conn;

      private array $result;

      public function __construct()
      {
            $this->conn = (new Connection())->getConnection();

            $this->result = [
                  'message' => '',
                  'status' => 'error'
            ];
      }

      public function getStudentById(int $id)
      {
            $sql = "SELECT * FROM students WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':id' => $id]);

            return $stmt->fetch(PDO::FETCH_OBJ);
      }

      public function getStudentCount(?string $table, array $conditions = []): int
      {
            $allowed_tables = ['students', 'attendance', 'hostel', 'class'];

            if (!in_array($table, $allowed_tables)) {
                  throw new InvalidArgumentException("Invalid table name: $table");
            }

            $sql    = "SELECT COUNT(*) FROM $table";
            $params = [];

            if (!empty($conditions)) {
                  $clauses = [];
                  foreach ($conditions as $column => $value) {
                        $clauses[] = "$column = :$column";
                        $params[":$column"] = $value;
                  }
                  $sql .= " WHERE " . implode(" AND ", $clauses);
            }

            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);

            return (int) $stmt->fetchColumn();
      }
      public function getUser(?string $table, ?string $condition = '', ?string $conjuction = '')
      {
            $allowed_tables = ['students', 'attendance', 'hostel', 'class'];

            if (!in_array($table, $allowed_tables)) {
                  throw new InvalidArgumentException("Invalid table name: $table");
            }

            $sql = "SELECT * FROM $table";
            if (!empty($condition)) {
                  $sql .= " WHERE $condition";
            }
            if (!empty($conjuction)) {
                  $sql .= " AND $condition";
            }
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_OBJ);
      }
      public function deleteStudents(string $table, string $column, mixed $value): int
      {
            $allowed_tables = ['students', 'attendance', 'hostel', 'class'];

            if (!in_array($table, $allowed_tables)) {
                  throw new InvalidArgumentException("Invalid table name: $table");
            }

            $sql = "DELETE FROM $table WHERE $column = :value";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':value' => $value]);

            return $stmt->rowCount();
      }

      public function changeStudentStatus(?string $table, ?string $status, ?string $student_id)
      {
            $allowed_tables = ['students', 'attendance', 'hostel', 'class'];

            if (!in_array($table, $allowed_tables)) {
                  throw new InvalidArgumentException("Invalid table name: $table");
            }

            $sql = "UPDATE $table SET status = :status WHERE student_id = :student_id";

            $stmt = $this->conn->prepare($sql);

            return $stmt->execute([
                  ':status' => $status,
                  ':student_id' => $student_id
            ]);
      }

      public function checkUserExists(?string $id, ?string $table, ?string $column, mixed $value)
      {
            $allowed_tables = ['students', 'attendance', 'hostel', 'class', 'hostel_staff'];

            if (!in_array($table, $allowed_tables)) {
                  throw new InvalidArgumentException("Invalid table name: $table");
            }

            $sql = "SELECT $id FROM $table WHERE $column = :value";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                  ':value' => $value
            ]);

            switch ($id) {
                  case $id === '*':
                        return $stmt->fetchAll(PDO::FETCH_OBJ);

                  default:
                        return $stmt->fetch();
            }
      }

      public function isNotPostRequest()
      {
            if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
                  return   $this->respond('Invalid request');
            }
      }

      private function respond(string $message, string $status = "error", string $redirect = ""): void
      {
            $this->result["message"] = $message;
            $this->result["status"] = $status;

            if ($redirect !== "") {
                  $this->result["redirect"] = $redirect;
            }

            echo json_encode($this->result);
            exit;
      }

      public function isEmptyInput(): array
      {
            return [
                  'surname',
                  'firstName',
                  'studentId',
                  'class',
                  'gender',
                  'hostel',
                  'parentPhone'
            ];
      }
}