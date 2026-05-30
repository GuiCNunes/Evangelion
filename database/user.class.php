<?php
  class User {
    public $id;
    public $username;
    public $email;
    public $name;
    public $role;
    public $photo;
    public $bio;
    public $specialization;
    public $certifications;

    public function __construct($id, $username, $email, $name, $role, $photo, $bio, $specialization, $certifications) {
      $this->id = $id;
      $this->username = $username;
      $this->email = $email;
      $this->name = $name;
      $this->role = $role;
      $this->photo = $photo;
      $this->bio = $bio;
      $this->specialization = $specialization;
      $this->certifications = $certifications;
    }

    function isAdmin()   { return $this->role === 'admin'; }
    function isTrainer() { return $this->role === 'trainer'; }
    function isMember()  { return $this->role === 'member'; }

    function save($db) {
      $stmt = $db->prepare('
        UPDATE User SET Name = ?, Username = ?, Photo = ?, Bio = ?, Specialization = ?, Certifications = ?
        WHERE UserId = ?
      ');
      $stmt->execute([$this->name, $this->username, $this->photo, $this->bio,
                      $this->specialization, $this->certifications, $this->id]);
    }

    function updatePassword($db, $newPassword) {
      $stmt = $db->prepare('UPDATE User SET Password = ? WHERE UserId = ?');
      $stmt->execute([password_hash($newPassword, PASSWORD_DEFAULT), $this->id]);
    }

    static function getUserWithPassword($db, $email, $password) {
      $stmt = $db->prepare('
        SELECT UserId, Username, Email, Name, Role, Photo, Bio, Specialization, Certifications, Password
        FROM User WHERE lower(Email) = ?
      ');
      $stmt->execute([strtolower($email)]);
      $row = $stmt->fetch();

      if ($row && password_verify($password, $row['Password']))
        return self::fromRow($row);
      return null;
    }

    static function getUser($db, $id) {
      $stmt = $db->prepare('
        SELECT UserId, Username, Email, Name, Role, Photo, Bio, Specialization, Certifications
        FROM User WHERE UserId = ?
      ');
      $stmt->execute([$id]);
      $row = $stmt->fetch();
      return $row ? self::fromRow($row) : null;
    }

    static function getTrainers($db) {
      $stmt = $db->prepare("
        SELECT UserId, Username, Email, Name, Role, Photo, Bio, Specialization, Certifications
        FROM User WHERE Role = 'trainer'
      ");
      $stmt->execute();
      $trainers = [];
      while ($row = $stmt->fetch())
        $trainers[] = self::fromRow($row);
      return $trainers;
    }

    static function register($db, $username, $email, $name, $password) {
      $stmt = $db->prepare("
        INSERT INTO User (Username, Email, Password, Name, Role)
        VALUES (?, ?, ?, ?, 'member')
      ");
      try {
        $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $name]);
        return true;
      } catch (PDOException $e) {
        return false;
      }
    }

    static function emailExists($db, $email) {
      $stmt = $db->prepare('SELECT 1 FROM User WHERE lower(Email) = ?');
      $stmt->execute([strtolower($email)]);
      return (bool) $stmt->fetch();
    }

    static function usernameExists($db, $username) {
      $stmt = $db->prepare('SELECT 1 FROM User WHERE lower(Username) = ?');
      $stmt->execute([strtolower($username)]);
      return (bool) $stmt->fetch();
    }

    static function getAll($db) {
      $stmt = $db->prepare('
        SELECT UserId, Username, Email, Name, Role, Photo, Bio, Specialization, Certifications
        FROM User ORDER BY Role, Name
      ');
      $stmt->execute();
      $users = [];
      while ($row = $stmt->fetch())
        $users[] = self::fromRow($row);
      return $users;
    }

    static function countByRole($db, $role) {
      $stmt = $db->prepare('SELECT COUNT(*) FROM User WHERE Role = ?');
      $stmt->execute([$role]);
      return (int) $stmt->fetchColumn();
    }

    static function updateRole($db, $id, $role) {
      $stmt = $db->prepare('UPDATE User SET Role = ? WHERE UserId = ?');
      $stmt->execute([$role, $id]);
    }

    static function delete($db, $id) {
      $stmt = $db->prepare('DELETE FROM User WHERE UserId = ?');
      $stmt->execute([$id]);
    }

    static function createWithRole($db, $username, $email, $name, $password, $role) {
      $stmt = $db->prepare('
        INSERT INTO User (Username, Email, Password, Name, Role)
        VALUES (?, ?, ?, ?, ?)
      ');
      try {
        $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $name, $role]);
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
        $row['Certifications'] ?? null
      );
    }
  }
?>
