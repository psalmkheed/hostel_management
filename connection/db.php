<?php
if (!class_exists('Connection')) {
class Connection
{

      private string $host = "localhost";
      private string $user = "root";
      private string $password = "";
      private string $database = "hostel_management";

      protected ?PDO $conn = null;

      public function __construct()
      {
            try {
                  $dsn = "mysql:host={$this->host};dbname={$this->database};charset=utf8mb4";
                  $options = [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                        PDO::ATTR_EMULATE_PREPARES => false,
                  ];

                  $this->conn = new PDO($dsn, $this->user, $this->password, $options);

                  // auto seeding: check if user not exists create new admin
                  $check_users = $this->conn->query("SELECT COUNT(*) FROM users");

                  if($check_users->fetchColumn() == 0){
                        $default_pass = password_hash("123456", PASSWORD_DEFAULT);

                        $seed_stmt = $this->conn->prepare("INSERT INTO users(username, password) VALUES (:username, :password)");

                        $seed_stmt->execute([
                              ':username' => 'admin',
                              ':password' => $default_pass
                        ]);
                  }


            } catch (PDOException $e) {
                  die("Database Connection Failed: " . $e->getMessage());
            }
      }

      public function getConnection(): ?PDO
      {
            return $this->conn;
      }
}

}