<?php
  declare(strict_types = 1);

  class FitnessClass {
    public int $id;
    public string $name;
    public string $type;
    public ?int $trainerId;
    public ?string $trainerName;
    public int $capacity;
    public string $dayOfWeek;
    public string $startTime;
    public string $endTime;
    public ?string $description;
    public int $enrolled;

    public function __construct(int $id, string $name, string $type, ?int $trainerId, ?string $trainerName,
                                int $capacity, string $dayOfWeek, string $startTime, string $endTime,
                                ?string $description, int $enrolled = 0) {
      $this->id          = $id;
      $this->name        = $name;
      $this->type        = $type;
      $this->trainerId   = $trainerId;
      $this->trainerName = $trainerName;
      $this->capacity    = $capacity;
      $this->dayOfWeek   = $dayOfWeek;
      $this->startTime   = $startTime;
      $this->endTime     = $endTime;
      $this->description = $description;
      $this->enrolled    = $enrolled;
    }

    public function hasSpace() : bool { return $this->enrolled < $this->capacity; }

    static function getClasses(PDO $db, ?string $type = null, ?int $trainerId = null, ?string $day = null) : array {
      $where = array();
      $params = array();

      if ($type !== null)      { $where[] = 'fc.Type = ?';        $params[] = $type;      }
      if ($trainerId !== null) { $where[] = 'fc.TrainerId = ?';   $params[] = $trainerId; }
      if ($day !== null)       { $where[] = 'fc.DayOfWeek = ?';   $params[] = $day;       }

      $sql = '
        SELECT fc.ClassId, fc.Name, fc.Type, fc.TrainerId, u.Name AS TrainerName,
               fc.Capacity, fc.DayOfWeek, fc.StartTime, fc.EndTime, fc.Description,
               COUNT(e.EnrollmentId) AS Enrolled
        FROM FitnessClass fc
        LEFT JOIN User u ON fc.TrainerId = u.UserId
        LEFT JOIN Enrollment e ON fc.ClassId = e.ClassId
      ';
      if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
      $sql .= ' GROUP BY fc.ClassId ORDER BY fc.DayOfWeek, fc.StartTime';

      $stmt = $db->prepare($sql);
      $stmt->execute($params);

      $classes = array();
      while ($row = $stmt->fetch())
        $classes[] = self::fromRow($row);
      return $classes;
    }

    static function getClass(PDO $db, int $id) : ?FitnessClass {
      $stmt = $db->prepare('
        SELECT fc.ClassId, fc.Name, fc.Type, fc.TrainerId, u.Name AS TrainerName,
               fc.Capacity, fc.DayOfWeek, fc.StartTime, fc.EndTime, fc.Description,
               COUNT(e.EnrollmentId) AS Enrolled
        FROM FitnessClass fc
        LEFT JOIN User u ON fc.TrainerId = u.UserId
        LEFT JOIN Enrollment e ON fc.ClassId = e.ClassId
        WHERE fc.ClassId = ?
        GROUP BY fc.ClassId
      ');
      $stmt->execute(array($id));
      $row = $stmt->fetch();
      return $row ? self::fromRow($row) : null;
    }

    static function create(PDO $db, string $name, string $type, ?int $trainerId, int $capacity,
                           string $dayOfWeek, string $startTime, string $endTime, ?string $description) : void {
      $stmt = $db->prepare('
        INSERT INTO FitnessClass (Name, Type, TrainerId, Capacity, DayOfWeek, StartTime, EndTime, Description)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
      ');
      $stmt->execute(array($name, $type, $trainerId, $capacity, $dayOfWeek, $startTime, $endTime, $description));
    }

    public function update(PDO $db) : void {
      $stmt = $db->prepare('
        UPDATE FitnessClass SET Name = ?, Type = ?, TrainerId = ?, Capacity = ?,
               DayOfWeek = ?, StartTime = ?, EndTime = ?, Description = ?
        WHERE ClassId = ?
      ');
      $stmt->execute(array($this->name, $this->type, $this->trainerId, $this->capacity,
                      $this->dayOfWeek, $this->startTime, $this->endTime, $this->description, $this->id));
    }

    static function delete(PDO $db, int $id) : void {
      $stmt = $db->prepare('DELETE FROM FitnessClass WHERE ClassId = ?');
      $stmt->execute(array($id));
    }

    private static function fromRow(array $row) : FitnessClass {
      return new FitnessClass(
        $row['ClassId'],
        $row['Name'],
        $row['Type'],
        $row['TrainerId'] ?? null,
        $row['TrainerName'] ?? null,
        $row['Capacity'],
        $row['DayOfWeek'],
        $row['StartTime'],
        $row['EndTime'],
        $row['Description'] ?? null,
        (int) $row['Enrolled']
      );
    }
  }
?>
