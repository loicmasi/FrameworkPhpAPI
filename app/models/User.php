<?php
require_once __DIR__ . '/../../framework/Model.php';

class User extends Model {
    public int $id;
    public string $name;

    protected static $table = "users";

    public function save() {
        $db = Database::getConnection();
        if (!isset($this->id)) {
            $stmt = $db->prepare("INSERT INTO users (name) VALUES (:name)");
            $stmt->execute(['name' => $this->name]);
            $this->id = $db->lastInsertId(); // récupérer l'id auto-incrément
        } else {
            $stmt = $db->prepare("UPDATE users SET name = :name WHERE id = :id");
            $stmt->execute(['name' => $this->name, 'id' => $this->id]);
        }
    }

    public function toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name
        ];
    }
}
