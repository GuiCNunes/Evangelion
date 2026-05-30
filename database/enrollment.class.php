<?php
  declare(strict_types = 1);

  class Enrollment {
    public int $id;
    public int $memberId;
    public int $classId;
    public string $enrolledAt;
    public ?string $className;
    public ?string $classType;
    public ?string $dayOfWeek;
    public ?string $startTime;

    public function __construct(int $id, int $memberId, int $classId, string $enrolledAt,
                                ?string $className = null, ?string $classType = null,
                                ?string $dayOfWeek = null, ?string $startTime = null) {
      $this->id         = $id;
      $this->memberId   = $memberId;
      $this->classId    = $classId;
      $this->enrolledAt = $enrolledAt;
      $this->className  = $className;
      $this->classType  = $classType;
      $this->dayOfWeek  = $dayOfWeek;
      $this->startTime  = $startTime;
    }

    static function enroll(PDO $db, int $memberId, int $classId) : bool {
      $stmt = $db->prepare('
        INSERT INTO Enrollment (MemberId, ClassId) VALUES (?, ?)
      ');
      try {
        $stmt->execute(array($memberId, $classId));
        return true;
      } catch (PDOException $e) {
        return false;
      }
    }

    static function cancel(PDO $db, int $memberId, int $classId) : void {
      $stmt = $db->prepare('DELETE FROM Enrollment WHERE MemberId = ? AND ClassId = ?');
      $stmt->execute(array($memberId, $classId));
    }

    static function isEnrolled(PDO $db, int $memberId, int $classId) : bool {
      $stmt = $db->prepare('SELECT 1 FROM Enrollment WHERE MemberId = ? AND ClassId = ?');
      $stmt->execute(array($memberId, $classId));
      return (bool) $stmt->fetch();
    }

    static function getMemberEnrollments(PDO $db, int $memberId) : array {
      $stmt = $db->prepare('
        SELECT e.EnrollmentId, e.MemberId, e.ClassId, e.EnrolledAt,
               fc.Name AS ClassName, fc.Type AS ClassType, fc.DayOfWeek, fc.StartTime
        FROM Enrollment e
        JOIN FitnessClass fc ON e.ClassId = fc.ClassId
        WHERE e.MemberId = ?
        ORDER BY fc.DayOfWeek, fc.StartTime
      ');
      $stmt->execute(array($memberId));

      $enrollments = array();
      while ($row = $stmt->fetch())
        $enrollments[] = new Enrollment(
          $row['EnrollmentId'], $row['MemberId'], $row['ClassId'], $row['EnrolledAt'],
          $row['ClassName'], $row['ClassType'], $row['DayOfWeek'], $row['StartTime']
        );
      return $enrollments;
    }

    static function countAll(PDO $db) : int {
      $stmt = $db->prepare('SELECT COUNT(*) FROM Enrollment');
      $stmt->execute();
      return (int) $stmt->fetchColumn();
    }

    static function countActiveMembers(PDO $db) : int {
      $stmt = $db->prepare('SELECT COUNT(DISTINCT MemberId) FROM Enrollment');
      $stmt->execute();
      return (int) $stmt->fetchColumn();
    }

    static function getClassRoster(PDO $db, int $classId) : array {
      $stmt = $db->prepare('
        SELECT u.UserId, u.Name, u.Username, u.Email, e.EnrolledAt
        FROM Enrollment e
        JOIN User u ON e.MemberId = u.UserId
        WHERE e.ClassId = ?
        ORDER BY e.EnrolledAt
      ');
      $stmt->execute(array($classId));
      return $stmt->fetchAll();
    }
  }
?>
