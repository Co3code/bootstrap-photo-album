<?php

namespace app\Models;

use config\DBConnection;
use PDO;

class Album
{
    private $db;

    public function __construct()
    {
        $this->db = (new DBConnection())->getConnection();
    }

    // Get all albums
    public function getAll()
    {
        $stmt = $this->db->query("SELECT * FROM albums ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get single album by ID
    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM albums WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Add new album
    public function add($title, $description, $image)
    {
        $stmt = $this->db->prepare("INSERT INTO albums (title, description, image) VALUES (?, ?, ?)");
        return $stmt->execute([$title, $description, $image]);
    }

    // Update album
    public function update($id, $title, $description, $image)
    {
        $stmt = $this->db->prepare("UPDATE albums SET title = ?, description = ?, image = ? WHERE id = ?");
        return $stmt->execute([$title, $description, $image, $id]);
    }

    // Delete album
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM albums WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
