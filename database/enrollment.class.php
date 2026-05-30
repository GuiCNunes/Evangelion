<?php
  class Enrollment {
    public $id;
    public $memberId;
    public $classId;
    public $enrolledAt;
    public $className;
    public $classType;
    public $dayOfWeek;
    public $startTime;

    public function __construct($id, $memberId, $classId, $enrolledAt, $className = null, $classType = null, $dayOfWeek = null, $startTime = null) {
      $this->id = $id;
      $this->memberId = $memberId;
      $this->classId = $classId;
      $this->enrolledAt = $enrolledAt;
      $this->className = $className;
      $this->classType = $classType;
      $this->dayOfWeek = $dayOfWeek;
      $this->startTime = $startTime;
    }

    static function enroll($db, $memberId, $classId) {
      $stmt = $db->prepare('INSERT INTO Enrollment (MemberId, ClassId) VALUES (?, ?)');
      try {
        $stmt->execute([$memberId, $classId]);
        return true;
      } catch (PDOException $e) {
        return false;
      }
    }

    static function cancel($db, $memberId, $classId) {
      $stmt = $db->prepare('DELETE FROM Enrollment WHERE MemberId = ? AND ClassId = ?');
      $stmt->execute([$memberId, $classId]);
    }

    static function isEnrolled($db, $memberId, $classId) {
      $stmt = $db->prepare('SELECT 1 FROM Enrollment WHERE MemberId = ? AND ClassId = ?');
      $stmt->execute([$memberId, $classId]);
      return (bool) $stmt->fetch();
    }

    static function getMemberEnrollments($db, $memberId) {
      $stmt = $db->prepare('
        SELECT e.EnrollmentId, e.MemberId, e.ClassId, e.EnrolledAt,
               fc.Name AS ClassName, fc.Type AS ClassType, fc.DayOfWeek, fc.StartTime
        FROM Enrollment e
        JOIN FitnessClass fc ON e.ClassId = fc.ClassId
        WHERE e.MemberId = ?
        ORDER BY fc.DayOfWeek, fc.StartTime
      ');
      $stmt->execute([$memberId]);

      $enrollments = [];
      while ($row = $stmt->fetch())
        $enrollments[] = new Enrollment(
          $row['EnrollmentId'], $row['MemberId'], $row['ClassId'], $row['EnrolledAt'],
          $row['ClassName'], $row['ClassType'], $row['DayOfWeek'], $row['StartTime']
        );
      return $enrollments;
    }

    static function getClassRoster($db, $classId) {
      $stmt = $db->prepare('
        SELECT u.UserId, u.Name, u.Username, u.Email, e.EnrolledAt
        FROM Enrollment e
        JOIN User u ON e.MemberId = u.UserId
        WHERE e.ClassId = ?
        ORDER BY e.EnrolledAt
      ');
      $stmt->execute([$classId]);
      return $stmt->fetchAll();
    }
  }
?>
