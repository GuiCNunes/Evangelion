<?php
  declare(strict_types = 1);

  class Review {
    public int $id;
    public int $memberId;
    public int $classId;
    public int $rating;
    public ?string $comment;
    public string $createdAt;
    public ?string $memberName;
    public ?string $className;
    public ?string $classType;

    public function __construct(int $id, int $memberId, int $classId, int $rating,
                                ?string $comment, string $createdAt,
                                ?string $memberName = null, ?string $className = null,
                                ?string $classType = null) {
      $this->id         = $id;
      $this->memberId   = $memberId;
      $this->classId    = $classId;
      $this->rating     = $rating;
      $this->comment    = $comment;
      $this->createdAt  = $createdAt;
      $this->memberName = $memberName;
      $this->className  = $className;
      $this->classType  = $classType;
    }

    static function submit(PDO $db, int $memberId, int $classId, int $rating, ?string $comment) : bool {
      $stmt = $db->prepare('
        INSERT INTO Review (MemberId, ClassId, Rating, Comment) VALUES (?, ?, ?, ?)
      ');
      try {
        $stmt->execute(array($memberId, $classId, $rating, $comment));
        return true;
      } catch (PDOException $e) {
        return false;
      }
    }

    static function getAllReviews(PDO $db, ?string $classType = null) : array {
      $sql = '
        SELECT r.ReviewId, r.MemberId, r.ClassId, r.Rating, r.Comment, r.CreatedAt,
               u.Name AS MemberName, fc.Name AS ClassName, fc.Type AS ClassType
        FROM Review r
        JOIN User u ON r.MemberId = u.UserId
        JOIN FitnessClass fc ON r.ClassId = fc.ClassId
      ';
      if ($classType !== null) {
        $sql .= ' WHERE fc.Type = ?';
        $sql .= ' ORDER BY r.CreatedAt DESC';
        $stmt = $db->prepare($sql);
        $stmt->execute(array($classType));
      } else {
        $sql .= ' ORDER BY r.CreatedAt DESC';
        $stmt = $db->prepare($sql);
        $stmt->execute();
      }

      $reviews = array();
      while ($row = $stmt->fetch())
        $reviews[] = new Review(
          $row['ReviewId'], $row['MemberId'], $row['ClassId'],
          $row['Rating'], $row['Comment'], $row['CreatedAt'],
          $row['MemberName'], $row['ClassName'], $row['ClassType']
        );
      return $reviews;
    }

    static function getDistinctClassTypes(PDO $db) : array {
      $stmt = $db->prepare('
        SELECT DISTINCT fc.Type
        FROM Review r
        JOIN FitnessClass fc ON r.ClassId = fc.ClassId
        ORDER BY fc.Type
      ');
      $stmt->execute();
      return array_column($stmt->fetchAll(), 'Type');
    }

    static function getClassReviews(PDO $db, int $classId) : array {
      $stmt = $db->prepare('
        SELECT r.ReviewId, r.MemberId, r.ClassId, r.Rating, r.Comment, r.CreatedAt,
               u.Name AS MemberName
        FROM Review r
        JOIN User u ON r.MemberId = u.UserId
        WHERE r.ClassId = ?
        ORDER BY r.CreatedAt DESC
      ');
      $stmt->execute(array($classId));

      $reviews = array();
      while ($row = $stmt->fetch())
        $reviews[] = new Review(
          $row['ReviewId'], $row['MemberId'], $row['ClassId'],
          $row['Rating'], $row['Comment'], $row['CreatedAt'], $row['MemberName']
        );
      return $reviews;
    }

    static function getAverageRating(PDO $db, int $classId) : ?float {
      $stmt = $db->prepare('SELECT AVG(Rating) AS Avg FROM Review WHERE ClassId = ?');
      $stmt->execute(array($classId));
      $row = $stmt->fetch();
      return $row['Avg'] !== null ? round((float) $row['Avg'], 1) : null;
    }

    static function hasReviewed(PDO $db, int $memberId, int $classId) : bool {
      $stmt = $db->prepare('SELECT 1 FROM Review WHERE MemberId = ? AND ClassId = ?');
      $stmt->execute(array($memberId, $classId));
      return (bool) $stmt->fetch();
    }
  }
?>
