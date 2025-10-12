<?php 
$this->layout('Layout', ['mainContent' => $this->fetch('Layout')]); 
$this->start('mainContent'); 
?>

<header data-bs-theme="dark">
  <div class="collapse text-bg-dark" id="navPanel">
    <div class="container py-4">
      <div class="row">
        <div class="col-md-6 mb-3 mb-md-0">
          <h4>About</h4>
          <p class="text-body-secondary">
            Welcome to our album application — a secure and organized place to preserve your cherished memories.<br>
            Created By: Anthony Co, Earl Baya, Kistine Suma,<br>
            Nova Cana, Anthony Gamu, Elyab Rose
          </p>
        </div>
        <div class="col-md-6">
          <h4>Contact</h4>
          <ul class="list-unstyled">
            <li><a href="#" class="text-white">Follow on X</a></li>
            <li><a href="#" class="text-white">Like on Facebook</a></li>
            <li><a href="mailto:example@email.com" class="text-white">Email me</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <nav id="navbar" class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
      <a href="#" class="navbar-brand d-flex align-items-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
          stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          class="me-2" viewBox="0 0 24 24">
          <path
            d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
          <circle cx="12" cy="13" r="4" />
        </svg>
        <strong>Album</strong>
      </a>
      <button id="navToggle" class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navPanel" aria-controls="navPanel" aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>
  </nav>
</header>

<main id="pageContent" class="container-fluid">
  <section class="hero-section">
    <div class="container">
      <div class="row py-lg-5">
        <div class="col-lg-6 col-md-8 mx-auto">
          <h1 class="fw-light text-center">Our Story Album</h1>
          <p class="lead text-body-secondary text-center">
            Explore our album a showcase of creativity and treasured experiences.
          </p>
          <div class="d-flex justify-content-center gap-3">
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">Add Album</a>
            <a href="#albumList" class="btn btn-secondary">View Albums</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add a Photo</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="modalUploadForm" action="/albums/store" method="POST" enctype="multipart/form-data">
          <div class="modal-body">
            <div class="mb-3">
              <label for="modalImageInput" class="form-label">Image file</label>
              <input type="file" class="form-control" id="modalImageInput" name="image" accept="image/*" required />
            </div>
            <div class="mb-3">
              <label for="photoTitle" class="form-label">Title (optional)</label>
              <input type="text" class="form-control" id="photoTitle" name="title" placeholder="e.g., Sunset Beach" />
            </div>
            <div class="mb-3">
              <label for="photoDescription" class="form-label">Description (optional)</label>
              <textarea class="form-control" id="photoDescription" name="description" rows="2"
                placeholder="Say something about this photo..."></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Add Photo</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php 
  date_default_timezone_set('Asia/Manila'); 
  function time_elapsed_string($datetime, $full = false) { 
    $now = new DateTime("now", new DateTimeZone('Asia/Manila')); 
    $ago = new DateTime($datetime, new DateTimeZone('Asia/Manila')); 
    $diff = $now->diff($ago); 
    $weeks = floor($diff->d / 7); 
    $days = $diff->d - ($weeks * 7); 
    $string = array( 
      'y' => 'year', 
      'm' => 'month', 
      'wk' => 'week', 
      'd' => 'day', 
      'h' => 'hour', 
      'i' => 'minute', 
      's' => 'second' 
    ); 
    $values = array( 
      'y' => $diff->y, 
      'm' => $diff->m, 
      'wk' => $weeks, 
      'd' => $days, 
      'h' => $diff->h, 
      'i' => $diff->i, 
      's' => $diff->s 
    ); 
    foreach ($values as $k => $v) { 
      if ($v) { 
        $string[$k] = $v . ' ' . $string[$k] . ($v > 1 ? 's' : ''); 
      } else { 
        unset($string[$k]); 
      } 
    } 
    if (!$full) $string = array_slice($string, 0, 1); 
    return $string ? implode(', ', $string) . ' ago' : 'just now'; 
  } 
  ?>

  <section id="albumList" class="album bg-body-tertiary">
    <div class="container">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
        <?php if (!empty($albums)): ?>
          <?php foreach ($albums as $album): ?>
            <div class="col d-flex justify-content-center">
              <div class="card flex-fill h-100 shadow-sm text-center">
                <?php if (!empty($album['image'])): ?>
                  <img src="/<?= $album['image']; ?>" class="card-img-top mx-auto" alt="Album Image">
                <?php else: ?>
                  <img src="https://via.placeholder.com/400x200?text=No+Image" class="card-img-top mx-auto" alt="No Image">
                <?php endif; ?>

                <div class="card-body d-flex flex-column">
                  <h5 class="card-title"><?= htmlspecialchars($album['title']); ?></h5>
                  <p class="card-text"><?= htmlspecialchars($album['description']); ?></p>
                  <div class="mt-auto d-flex justify-content-between align-items-center">
                    <div class="d-flex">
                      <a href="/albums/view/<?= $album['id']; ?>" class="btn btn-outline-secondary btn-sm me-2" style="background-color: transparent; border-color: #6c757d; color: #6c757d;">
                        View
                      </a>
                      <a href="/albums/edit/<?= $album['id']; ?>" class="btn btn-outline-secondary btn-sm me-2" style="background-color: transparent; border-color: #6c757d; color: #6c757d;">
                        Edit
                      </a>
                      <a href="/albums/delete/<?= $album['id']; ?>" class="btn btn-outline-secondary btn-sm" style="background-color: transparent; border-color: #6c757d; color: #6c757d;" onclick="return confirm('Delete this album?');">
                        Delete
                      </a>
                    </div>
                    <small class="text-body-secondary"><?= time_elapsed_string($album['created_at']); ?></small>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-center">No albums yet. Add one above!</p>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<footer class="text-body-secondary py-5">
  <div class="container">
    <p class="float-end mb-1"><a href="#">Back to top</a></p>
    <p class="mb-1">
      Album Project © 2025 — Created and customized by our team.
    </p>
    <p class="mb-0">
      Want to learn more? <a href="#">Visit our homepage</a> or <a href="#">check the project guide</a>.
    </p>
  </div>
</footer>

<?php $this->stop(); ?>