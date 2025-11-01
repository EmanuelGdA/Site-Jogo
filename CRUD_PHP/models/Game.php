<?php
// models/Game.php
require_once __DIR__ . '/../config/database.php';

class Game {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function all() {
        $stmt = $this->db->query("SELECT g.*, c.name as category_name FROM games g LEFT JOIN categories c ON g.category_id = c.id ORDER BY g.id");
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM games WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO games (name, description, price, category_id, image) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$data['name'], $data['description'], $data['price'], $data['category_id'], $data['image']]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE games SET name = ?, description = ?, price = ?, category_id = ?, image = ? WHERE id = ?");
        return $stmt->execute([$data['name'], $data['description'], $data['price'], $data['category_id'], $data['image'], $id]);
    }

    public function updateWithoutImage($id, $data) {
        $stmt = $this->db->prepare("UPDATE games SET name = ?, description = ?, price = ?, category_id = ? WHERE id = ?");
        return $stmt->execute([$data['name'], $data['description'], $data['price'], $data['category_id'], $id]);
    }

    public function delete($id) {
        // get image to remove it
        $game = $this->find($id);
        if ($game && $game['image']) {
            $path = __DIR__ . '/../public/uploads/' . $game['image'];
            if (file_exists($path)) @unlink($path);
        }
        $stmt = $this->db->prepare("DELETE FROM games WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
