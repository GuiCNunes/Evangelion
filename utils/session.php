<?php
  class Session {
    private $messages;

    public function __construct() {
      session_start();

      $this->messages = isset($_SESSION['messages']) ? $_SESSION['messages'] : [];
      unset($_SESSION['messages']);
    }

    function isLoggedIn() {
      return isset($_SESSION['id']);
    }

    function logout() {
      session_destroy();
    }

    function getId() {
      return isset($_SESSION['id']) ? $_SESSION['id'] : null;
    }

    function getName() {
      return isset($_SESSION['name']) ? $_SESSION['name'] : null;
    }

    function getRole() {
      return isset($_SESSION['role']) ? $_SESSION['role'] : null;
    }

    function setId($id) {
      $_SESSION['id'] = $id;
    }

    function setName($name) {
      $_SESSION['name'] = $name;
    }

    function setRole($role) {
      $_SESSION['role'] = $role;
    }

    function isAdmin() {
      return $this->getRole() === 'admin';
    }

    function isTrainer() {
      return $this->getRole() === 'trainer';
    }

    function generateCsrf() {
      if (!isset($_SESSION['csrf']))
        $_SESSION['csrf'] = bin2hex(openssl_random_pseudo_bytes(32));
      return $_SESSION['csrf'];
    }

    function validateCsrf($token) {
      if (!isset($_SESSION['csrf']) || $_SESSION['csrf'] !== $token) {
        $this->addMessage('error', 'Invalid request. Please try again.');
        die(header('Location: ../pages/index.php'));
      }
    }

    function addMessage($type, $text) {
      $_SESSION['messages'][] = ['type' => $type, 'text' => $text];
    }

    function getMessages() {
      return $this->messages;
    }
  }
?>
