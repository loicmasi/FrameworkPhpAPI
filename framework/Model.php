<?php
// framework/Model.php
require_once __DIR__ . '/Database.php';

abstract class Model {
    protected static $table;
    protected $attributes = [];

    public function __construct($data = []) {
        foreach ($data as $key => $value) {
            $this->attributes[$key] = $value;
        }
    }

    // Lecture d'un champ
    public function __get($key) {
        return $this->attributes[$key] ?? null;
    }

    // Ecriture d'un champ
    public function __set($key, $value) {
        $this->attributes[$key] = $value;
    }

    // Retourne tous les enregistrements
    public static function all() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM " . static::$table);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Trouver par ID
    public static function find($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM " . static::$table . " WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new static($data) : null;
    }

    // Sauvegarder (insert ou update)
    public function save() {
        $db = Database::getConnection();
        if (isset($this->attributes['id'])) {
            // UPDATE
            $columns = [];
            $values = [];
            foreach ($this->attributes as $key => $value) {
                if ($key !== 'id') {
                    $columns[] = "$key = ?";
                    $values[] = $value;
                }
            }
            $values[] = $this->attributes['id'];
            $sql = "UPDATE " . static::$table . " SET " . implode(", ", $columns) . " WHERE id = ?";
            $stmt = $db->prepare($sql);
            return $stmt->execute($values);
        } else {
            // INSERT
            $keys = array_keys($this->attributes);
            $placeholders = implode(",", array_fill(0, count($keys), "?"));
            $sql = "INSERT INTO " . static::$table . " (" . implode(",", $keys) . ") VALUES ($placeholders)";
            $stmt = $db->prepare($sql);
            $stmt->execute(array_values($this->attributes));
            $this->attributes['id'] = $db->lastInsertId();
            return true;
        }
    }

    // Supprimer
    public function delete() {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM " . static::$table . " WHERE id = ?");
        return $stmt->execute([$this->attributes['id']]);
    }
}
