<?php
class AccessController
{
      private string $accessCode;
      private string $correctCode = "123456";
      private array $result;

      public function __construct() {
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

            if (isset($_POST['accessBtn'])) {
                  $this->accessCode = $_POST['accessInput'] ?? '';
                  $this->validate();
            }
      }

      private function isPostRequest(): bool
      {
            return isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === "POST";
      }

      // validating access code
      private function validate(): void
      {
            if (empty($this->accessCode)) {
                  $this->respond("Input field cannot be empty");

            } else if (!ctype_digit($this->accessCode)) {
                  $this->respond("Access code cannot contain letters");

            } else if (strlen($this->accessCode) !== 6) {
                  $this->respond("Access code must be exactly 6 digits");

            } else if ($this->accessCode !== $this->correctCode) {
                  $this->respond("Invalid Access Code");

            } else {
                  $_SESSION['access_granted'] = true;
                  $this->respond("Access granted", "success", "./login.php");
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