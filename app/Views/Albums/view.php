<?php
$this->layout('Layout', ['mainContent' => $this->fetch('Layout')]);
$this->start('mainContent');
?>

<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card text-center shadow-lg" style="width: 22rem;">
        <!-- Album Image -->
        <?php if (!empty($album['image'])): ?>
            <img src="/<?= $album['image']; ?>" 
                 class="card-img-top" 
                 alt="<?= htmlspecialchars($album['title']); ?>" 
                 style="object-fit: cover; height: 250px;">
        <?php else: ?>
            <img src="https://via.placeholder.com/300x250?text=No+Image" 
                 class="card-img-top" 
                 alt="No Image" 
                 style="object-fit: cover; height: 250px;">
        <?php endif; ?>

        <div class="card-body">
            <h3 class="card-title mb-3"><?= htmlspecialchars($album['title']); ?></h3>
            <p class="card-text mb-4"><?= nl2br(htmlspecialchars($album['description'])); ?></p>
            <a href="/albums" class="btn btn-secondary px-4">Back to Albums</a>
        </div>
    </div>
</div>



<?php $this->stop(); ?>