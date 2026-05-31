<?php
  declare(strict_types = 1);

  class ContactMessage {
    public int $id;
    public string $name;
    public string $email;
    public string $subject;
    public string $message;
    public string $status;
    public string $createdAt;

    public function __construct(int $id, string $name, string $email, string $subject,
                                string $message, string $status, string $createdAt) {
      $this->id = $id;
      $this->name = $name;
      $this->email = $email;
      $this->subject = $subject;
      $this->message = $message;
      $this->status = $status;
      $this->createdAt = $createdAt;
    }

    static function create(PDO $db, string $name, string $email, string $subject, string $message) {
      $stmt = $db->prepare('
        INSERT INTO ContactMessage (Name, Email, Subject, Message)
        VALUES (?, ?, ?, ?)
      ');
      $stmt->execute(array($name, $email, $subject, $message));
    }

    static function getAll(PDO $db) : array {
      $stmt = $db->prepare('
        SELECT MessageId, Name, Email, Subject, Message, Status, CreatedAt
        FROM ContactMessage
        ORDER BY CreatedAt DESC
      ');
      $stmt->execute();

      $messages = array();
      while ($row = $stmt->fetch())
        $messages[] = new ContactMessage(
          $row['MessageId'], $row['Name'], $row['Email'], $row['Subject'],
          $row['Message'], $row['Status'], $row['CreatedAt']
        );
      return $messages;
    }

    static function updateStatus(PDO $db, int $id, string $status) {
      $stmt = $db->prepare('UPDATE ContactMessage SET Status = ? WHERE MessageId = ?');
      $stmt->execute(array($status, $id));
    }
  }
?>
