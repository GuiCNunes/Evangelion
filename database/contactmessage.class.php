<?php
  declare(strict_types = 1);

  class ContactMessage {
    public int $id;
    public string $name;
    public string $email;
    public string $subject;
    public string $message;
    public string $status;
    public ?string $adminNote;
    public string $createdAt;

    public function __construct(
      int $id, string $name, string $email, string $subject,
      string $message, string $status, ?string $adminNote, string $createdAt
    ) {
      $this->id        = $id;
      $this->name      = $name;
      $this->email     = $email;
      $this->subject   = $subject;
      $this->message   = $message;
      $this->status    = $status;
      $this->adminNote = $adminNote;
      $this->createdAt = $createdAt;
    }

    static function create(PDO $db, string $name, string $email, string $subject, string $message) : bool {
      $stmt = $db->prepare('
        INSERT INTO ContactMessage (Name, Email, Subject, Message)
        VALUES (?, ?, ?, ?)
      ');
      try {
        $stmt->execute(array($name, $email, $subject, $message));
        return true;
      } catch (PDOException $e) {
        return false;
      }
    }

    static function getAll(PDO $db) : array {
      $stmt = $db->prepare('
        SELECT MessageId, Name, Email, Subject, Message, Status, AdminNote, CreatedAt
        FROM ContactMessage
        ORDER BY CreatedAt DESC
      ');
      $stmt->execute();

      $messages = array();
      while ($row = $stmt->fetch())
        $messages[] = new ContactMessage(
          $row['MessageId'], $row['Name'], $row['Email'], $row['Subject'],
          $row['Message'], $row['Status'], $row['AdminNote'], $row['CreatedAt']
        );
      return $messages;
    }

    static function getById(PDO $db, int $id) : ?ContactMessage {
      $stmt = $db->prepare('
        SELECT MessageId, Name, Email, Subject, Message, Status, AdminNote, CreatedAt
        FROM ContactMessage
        WHERE MessageId = ?
      ');
      $stmt->execute(array($id));
      $row = $stmt->fetch();
      if (!$row) return null;
      return new ContactMessage(
        $row['MessageId'], $row['Name'], $row['Email'], $row['Subject'],
        $row['Message'], $row['Status'], $row['AdminNote'], $row['CreatedAt']
      );
    }

    static function updateStatus(PDO $db, int $id, string $status, ?string $adminNote) : bool {
      $stmt = $db->prepare('
        UPDATE ContactMessage SET Status = ?, AdminNote = ? WHERE MessageId = ?
      ');
      try {
        $stmt->execute(array($status, $adminNote, $id));
        return true;
      } catch (PDOException $e) {
        return false;
      }
    }

    static function countUnread(PDO $db) : int {
      $stmt = $db->prepare("SELECT COUNT(*) FROM ContactMessage WHERE Status = 'unread'");
      $stmt->execute();
      return (int) $stmt->fetchColumn();
    }
  }
?>
