<?php
namespace App\Models;
use App\Config\Database;
use PDO;

class User {
    private PDO $db;
    private $table = "users";

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getUsers() {
        $sql = "SELECT * FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createUser(string $firstName, string $lastName, int $age) {
        $sql = "INSERT INTO {$this->table} (first_name, last_name, age) VALUES (:first_name, :last_name, :age)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':first_name' => $firstName,
            ':last_name' => $lastName,
            ':age' => $age
        ]);
    }

    public function updateUser(string $firstName, string $lastName, int $age, int $id) {
        $sql = "UPDATE {$this->table} SET first_name = :first_name, last_name = :last_name, age = :age WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':first_name' => $firstName,
            ':last_name' => $lastName,
            ':age' => $age,
            ':id' => $id
        ]);
    }

    public function deleteUser (int $id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function getId(int $id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>