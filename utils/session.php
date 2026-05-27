<?php
  class Session {
    private array $messages;

    public function __construct() {
      session_start();

      $this->messages = isset($_SESSION['messages']) ? $_SESSION['messages'] : array();
      unset($_SESSION['messages']);
    }

    function isLoggedIn() : bool {
      return isset($_SESSION['id']);
    }

    function logout() {
      session_destroy();
    }

    function getId() : ?int {
      return isset($_SESSION['id']) ? $_SESSION['id'] : null;
    }

    function getName() : ?string {
      return isset($_SESSION['name']) ? $_SESSION['name'] : null;
    }

    function getRole() : ?string {
      return isset($_SESSION['role']) ? $_SESSION['role'] : null;
    }

    function setId(int $id) {
      $_SESSION['id'] = $id;
    }

    function setName(string $name) {
      $_SESSION['name'] = $name;
    }

    function setRole(string $role) {
      $_SESSION['role'] = $role;
    }

    function isAdmin() : bool {
      return $this->getRole() === 'admin';
    }

    function isTrainer() : bool {
      return $this->getRole() === 'trainer';
    }

    function generateCsrf() : string {
      if (!isset($_SESSION['csrf']))
        $_SESSION['csrf'] = bin2hex(openssl_random_pseudo_bytes(32));
      return $_SESSION['csrf'];
    }

    function validateCsrf(string $token) {
      if (!isset($_SESSION['csrf']) || $_SESSION['csrf'] !== $token) {
        $this->addMessage('error', 'Invalid request. Please try again.');
        die(header('Location: ../pages/index.php'));
      }
    }

    function addMessage(string $type, string $text) {
      $_SESSION['messages'][] = array('type' => $type, 'text' => $text);
    }

    function getMessages() : array {
      return $this->messages;
    }
  }
?>
