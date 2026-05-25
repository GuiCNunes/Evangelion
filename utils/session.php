<?php
  class Session {
    private array $messages;

    public function __construct() {
      session_start();

      $this->messages = isset($_SESSION['messages']) ? $_SESSION['messages'] : array();
      unset($_SESSION['messages']);
    }

    public function isLoggedIn() : bool {
      return isset($_SESSION['id']);
    }

    public function logout() {
      session_destroy();
    }

    public function getId() : ?int {
      return isset($_SESSION['id']) ? $_SESSION['id'] : null;
    }

    public function getName() : ?string {
      return isset($_SESSION['name']) ? $_SESSION['name'] : null;
    }

    public function getRole() : ?string {
      return isset($_SESSION['role']) ? $_SESSION['role'] : null;
    }

    public function setId(int $id) {
      $_SESSION['id'] = $id;
    }

    public function setName(string $name) {
      $_SESSION['name'] = $name;
    }

    public function setRole(string $role) {
      $_SESSION['role'] = $role;
    }

    public function isAdmin() : bool {
      return $this->getRole() === 'admin';
    }

    public function isTrainer() : bool {
      return $this->getRole() === 'trainer';
    }

    public function generateCsrf() : string {
      if (!isset($_SESSION['csrf']))
        $_SESSION['csrf'] = bin2hex(openssl_random_pseudo_bytes(32));
      return $_SESSION['csrf'];
    }

    public function validateCsrf(string $token) {
      if (!isset($_SESSION['csrf']) || $_SESSION['csrf'] !== $token) {
        $this->addMessage('error', 'Invalid request. Please try again.');
        die(header('Location: ../pages/index.php'));
      }
    }

    public function addMessage(string $type, string $text) {
      $_SESSION['messages'][] = array('type' => $type, 'text' => $text);
    }

    public function getMessages() : array {
      return $this->messages;
    }
  }
?>
