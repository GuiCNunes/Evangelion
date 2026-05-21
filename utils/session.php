<?php
  class Session {
    private array $messages;

    public function __construct() {
      session_start();
      $this->messages = $_SESSION['messages'] ?? [];
      unset($_SESSION['messages']);
    }

    public function isLoggedIn() : bool { return isset($_SESSION['id']); }
    public function logout()           { session_destroy(); }

    public function getId()   : ?int    { return $_SESSION['id']   ?? null; }
    public function getName() : ?string { return $_SESSION['name'] ?? null; }
    public function getRole() : ?string { return $_SESSION['role'] ?? null; }

    public function setId(int $id)       { $_SESSION['id']   = $id;   }
    public function setName(string $name){ $_SESSION['name'] = $name; }
    public function setRole(string $role){ $_SESSION['role'] = $role; }

    public function isAdmin()   : bool { return $this->getRole() === 'admin';   }
    public function isTrainer() : bool { return $this->getRole() === 'trainer'; }

    public function addMessage(string $type, string $text) {
      $_SESSION['messages'][] = ['type' => $type, 'text' => $text];
    }

    public function getMessages() : array { return $this->messages; }
  }
?>
