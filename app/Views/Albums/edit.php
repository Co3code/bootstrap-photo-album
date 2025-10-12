<?php
$this->layout('Layout', ['mainContent' => $this->fetch('Layout')]);
$this->start('mainContent');
?>

<?php
// Albums/edit.php
?>

<div class="container mt-4">
    <h1 class="text-center mb-4">Edit Album</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="/albums/update/<?= $album['id']; ?>" method="POST" enctype="multipart/form-data" class="row g-3">
                
                <!-- Title -->
                <div class="col-md-6">
                    <label for="title" class="form-label">Album Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="<?= htmlspecialchars($album['title']); ?>" required>
                </div>

                <!-- Description -->
                <div class="col-md-6">
                    <label for="description" class="form-label">Description</label>
                    <input type="text" name="description" id="description" class="form-control" value="<?= htmlspecialchars($album['description']); ?>">
                </div>

                <!-- Current Image Preview -->
                <div class="col-12 mb-3">
                    <label class="form-label">Current Image</label>
                    <div class="d-flex justify-content-center align-items-center" style="height:200px; background-color:#f8f9fa; border-radius:5px;">
                        <?php if (!empty($album['image'])): ?>
                            <img src="/<?= $album['image']; ?>" alt="Album Image" class="img-fluid" style="max-height:180px; object-fit:contain;">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x200?text=No+Image" alt="No Image" class="img-fluid" style="max-height:180px; object-fit:contain;">
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Upload New Image -->
                <div class="col-12">
                    <label for="image" class="form-label">Change Image</label>
                    <input type="file" name="image" id="image" class="form-control">
                </div>

                <!-- Submit -->
                <div class="col-12 text-end">
                    <a href="/albums" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Album</button>
                </div>
            </form>
        </div>
    </div>
</div>



<?php $this->stop(); ?>