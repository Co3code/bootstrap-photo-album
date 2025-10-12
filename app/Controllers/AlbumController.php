<?php

namespace app\Controllers;

use app\Models\Album;

class AlbumController
{
    private $album;

    public function __construct()
    {
        $this->album = new Album();
    }

    // Show all albums
    public function index()
    {
        $albums = $this->album->getAll();
        echo template()->render('Albums/index', ['albums' => $albums]);
    }

    // Store new album
    public function store()
    {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $image = '';

        // Upload image if provided
        if (!empty($_FILES['image']['name'])) {
            $uploadDir = 'uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir);
            $image = $uploadDir . basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], $image);
        }

        $this->album->add($title, $description, $image);
        header("Location: /albums");
        exit;
    }

    // View single album
    public function view($id)
    {
        $album = $this->album->find($id);

        if (!$album) {
            echo "Album not found.";
            return;
        }

        echo template()->render('Albums/view', ['album' => $album]);
    }

    // Show edit form
    public function edit($id)
    {
        $album = $this->album->find($id);

        if (!$album) {
            echo "Album not found.";
            return;
        }

        echo template()->render('Albums/edit', ['album' => $album]);
    }

    // Update album
    public function update($id)
    {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';

        // Get current album for old image
        $album = $this->album->find($id);
        $image = $album['image'];

        // If new image uploaded, replace it
        if (!empty($_FILES['image']['name'])) {
            $uploadDir = 'uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir);
            $image = $uploadDir . basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], $image);
        }

        $this->album->update($id, $title, $description, $image);
        header("Location: /albums");
        exit;
    }

    // Delete album
    public function destroy($id)
    {
        $this->album->delete($id);
        header("Location: /albums");
        exit;
    }
}
