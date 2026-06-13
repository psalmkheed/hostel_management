<?php
class StaffController
{
      private ?PDO $conn = null;
      public function __construct()
      {
            $this->conn = (new Connection())->getConnection();
      }
      public function getAllStaff()
      {

            $sql = 'SELECT * FROM hostel_staff';

            $stmt = $this->conn->prepare($sql);

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_OBJ);
      }

      public function isEmptyInput(): array
      {
            return [
                  'surname',
                  'firstName',
                  'gender',
                  'hostel',
                  'staffPhone'
            ];
      }

      
}