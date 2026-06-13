<?php

class LoginController
{
      private string $username;
      private string $password;
      private array $result;
      private ?PDO $conn;

      public function __construct(?PDO $conn)
      {
            $this->conn = $conn;

            $this->result = [
                  "message" => "",
                  "status" => "error"
            ];
      }

      public function handle(): void
      {
            if (!$this->isPostRequest()) {
                  $this->respond("Invalid Request");
                  return;
            }

            if (isset($_POST['loginBtn'])) {
                  $this->username = $_POST['username'] ?? '';
                  $this->password = $_POST['password'] ?? '';
                  $this->validate();
            }
      }

      private function isPostRequest(): bool
      {
            return isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === "POST";
      }

      private function validate(): void
      {
            if ($this->conn === null) {
                  $this->respond("Database connection failed");
                  return;
            }

            if (empty($this->username) || empty($this->password)) {
                  $this->respond("All fields are required");

            } else if (strlen($this->password) < 6) {
                  $this->respond("Password cannot be less than 6");

            } else {
                  $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = :username");

                  $stmt->execute([":username" => $this->username]);

                  $user = $stmt->fetch(PDO::FETCH_OBJ);

                  if (!$user || !password_verify($this->password, $user->password)) {
                        $this->respond("Invalid username or password");
                  } else {
                        $_SESSION['login'] = true;
                        $_SESSION['username'] = $user->username;
                        $_SESSION['user_id'] = $user->id;
                        $this->respond("Login successful", "success", "./admin/index.php");
                  }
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

}