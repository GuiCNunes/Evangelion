<?php
  declare(strict_types = 1);

  class Equipment {
    public int $id;
    public string $name;
    public string $type;
    public string $status;
    public int $quantity;

    public function __construct(int $id, string $name, string $type, string $status, int $quantity) {
      $this->id       = $id;
      $this->name     = $name;
      $this->type     = $type;
      $this->status   = $status;
      $this->quantity = $quantity;
    }

    public function isAvailable() : bool { return $this->status === 'available'; }

    public function save(PDO $db) : void {
      $stmt = $db->prepare('
        UPDATE Equipment SET Name = ?, Type = ?, Status = ?, Quantity = ?
        WHERE EquipmentId = ?
      ');
      $stmt->execute(array($this->name, $this->type, $this->status, $this->quantity, $this->id));
    }

    static function getAll(PDO $db) : array {
      $stmt = $db->prepare('SELECT EquipmentId, Name, Type, Status, Quantity FROM Equipment ORDER BY Type, Name');
      $stmt->execute();

      $items = array();
      while ($row = $stmt->fetch())
        $items[] = self::fromRow($row);
      return $items;
    }

    static function getEquipment(PDO $db, int $id) : ?Equipment {
      $stmt = $db->prepare('SELECT EquipmentId, Name, Type, Status, Quantity FROM Equipment WHERE EquipmentId = ?');
      $stmt->execute(array($id));
      $row = $stmt->fetch();
      return $row ? self::fromRow($row) : null;
    }

    static function create(PDO $db, string $name, string $type, string $status, int $quantity) : void {
      $stmt = $db->prepare('INSERT INTO Equipment (Name, Type, Status, Quantity) VALUES (?, ?, ?, ?)');
      $stmt->execute(array($name, $type, $status, $quantity));
    }

    static function delete(PDO $db, int $id) : void {
      $stmt = $db->prepare('DELETE FROM Equipment WHERE EquipmentId = ?');
      $stmt->execute(array($id));
    }

    private static function fromRow(array $row) : Equipment {
      return new Equipment($row['EquipmentId'], $row['Name'], $row['Type'], $row['Status'], $row['Quantity']);
    }
  }
?>
