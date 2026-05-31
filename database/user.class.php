<?php
  declare(strict_types = 1);

  class User {
    public int $id;
    public string $username;
    public string $email;
    public string $name;
    public string $role;
    public ?string $photo;
    public ?string $bio;
    public ?string $specialization;
    public ?string $certifications;
    public ?string $plan;

    public function __construct(int $id, string $username, string $email, string $name, string $role,
                                ?string $photo, ?string $bio, ?string $specialization, ?string $certifications,
                                ?string $plan = null) {
      $this->id = $id;
      $this->username = $username;
      $this->email = $email;
      $this->name = $name;
      $this->role = $role;
      $this->photo = $photo;
      $this->bio = $bio;
      $this->specialization = $specialization;
      $this->certifications = $certifications;
      $this->plan = $plan;
    }

    function isAdmin()   { return $this->role === 'admin'; }
    function isTrainer() { return $this->role === 'trainer'; }
    function isMember()  { return $this->role === 'member'; }

    function save($db) {
      $stmt = $db->prepare('
        UPDATE User SET Name = ?, Username = ?, Photo = ?, Bio = ?, Specialization = ?, Certifications = ?
        WHERE UserId = ?
      ');
      $stmt->execute(array($this->name, $this->username, $this->photo, $this->bio,
                           $this->specialization, $this->certifications, $this->id));
    }

    function updatePassword($db, $newPassword) {
      $stmt = $db->prepare('UPDATE User SET Password = ? WHERE UserId = ?');
      $stmt->execute(array(password_hash($newPassword, PASSWORD_DEFAULT), $this->id));
    }

    static function getUserWithPassword(PDO $db, string $email, string $password) : ?User {
      $stmt = $db->prepare('
        SELECT UserId, Username, Email, Name, Role, Photo, Bio, Specialization, Certifications, Plan, Password
        FROM User WHERE lower(Email) = ?
      ');
      $stmt->execute(array(strtolower($email)));
      $row = $stmt->fetch();

      if ($row && password_verify($password, $row['Password']))
        return self::fromRow($row);
      return null;
    }

    static function getUser(PDO $db, int $id) : ?User {
      $stmt = $db->prepare('
        SELECT UserId, Username, Email, Name, Role, Photo, Bio, Specialization, Certifications, Plan
        FROM User WHERE UserId = ?
      ');
      $stmt->execute(array($id));
      $row = $stmt->fetch();
      return $row ? self::fromRow($row) : null;
    }

    static function getTrainers(PDO $db) : array {
      $stmt = $db->prepare("
        SELECT UserId, Username, Email, Name, Role, Photo, Bio, Specialization, Certifications, Plan
        FROM User WHERE Role = 'trainer'
      ");
      $stmt->execute();
      $trainers = array();
      while ($row = $stmt->fetch())
        $trainers[] = self::fromRow($row);
      return $trainers;
    }

    static function register(PDO $db, string $username, string $email, string $name, string $password) : bool {
      $stmt = $db->prepare("
        INSERT INTO User (Username, Email, Password, Name, Role)
        VALUES (?, ?, ?, ?, 'member')
      ");
      try {
        $stmt->execute(array($username, $email, password_hash($password, PASSWORD_DEFAULT), $name));
        return true;
      } catch (PDOException $e) {
        return false;
      }
    }

    static function emailExists(PDO $db, string $email) : bool {
      $stmt = $db->prepare('SELECT 1 FROM User WHERE lower(Email) = ?');
      $stmt->execute(array(strtolower($email)));
      return (bool) $stmt->fetch();
    }

    static function usernameExists(PDO $db, string $username) : bool {
      $stmt = $db->prepare('SELECT 1 FROM User WHERE lower(Username) = ?');
      $stmt->execute(array(strtolower($username)));
      return (bool) $stmt->fetch();
    }

    static function getAll(PDO $db) : array {
      $stmt = $db->prepare('
        SELECT UserId, Username, Email, Name, Role, Photo, Bio, Specialization, Certifications, Plan
        FROM User ORDER BY Role, Name
      ');
      $stmt->execute();
      $users = array();
      while ($row = $stmt->fetch())
        $users[] = self::fromRow($row);
      return $users;
    }

    static function countByRole(PDO $db, string $role) : int {
      $stmt = $db->prepare('SELECT COUNT(*) FROM User WHERE Role = ?');
      $stmt->execute(array($role));
      return (int) $stmt->fetchColumn();
    }

    static function updateRole(PDO $db, int $id, string $role) {
      $stmt = $db->prepare('UPDATE User SET Role = ? WHERE UserId = ?');
      $stmt->execute(array($role, $id));
    }

    static function delete(PDO $db, int $id) {
      $stmt = $db->prepare('DELETE FROM User WHERE UserId = ?');
      $stmt->execute(array($id));
    }

    static function createWithRole(PDO $db, string $username, string $email, string $name,
                                   string $password, string $role) : bool {
      $stmt = $db->prepare('
        INSERT INTO User (Username, Email, Password, Name, Role)
        VALUES (?, ?, ?, ?, ?)
      ');
      try {
        $stmt->execute(array($username, $email, password_hash($password, PASSWORD_DEFAULT), $name, $role));
        return true;
      } catch (PDOException $e) {
        return false;
      }
    }

    static function fromRow($row) {
      return new User(
        $row['UserId'],
        $row['Username'],
        $row['Email'],
        $row['Name'],
        $row['Role'],
        $row['Photo'] ?? null,
        $row['Bio'] ?? null,
        $row['Specialization'] ?? null,
        $row['Certifications'] ?? null,
        $row['Plan'] ?? null
      );
    }
  }
?>
