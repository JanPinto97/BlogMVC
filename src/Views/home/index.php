<?php
use App\Utils\Helpers;
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Últims posts</h1>
  <a class="btn btn-outline-dark" href="<?= Helpers::url('/posts') ?>">Veure tots</a>
</div>

<div class="row g-3">
  <?php foreach (($posts ?? []) as $p): ?>
    <div class="col-md-6">
      <div class="card h-100">
        <div class="card-body">
          <h2 class="h5">
            <a class="text-decoration-none" href="<?= Helpers::url('/posts/' . $p['slug']) ?>">
              <?= Helpers::e($p['title']) ?>
            </a>
          </h2>
          <div class="text-muted small mb-2">
            per <a href="<?= Helpers::url('/author/' . (int)$p['author_id']) ?>"><?= Helpers::e($p['author_name']) ?></a>
            · <?= Helpers::e((string)$p['published_at']) ?>
            · 👁️ <?= (int)$p['views_count'] ?>
          </div>
          <p class="mb-0"><?= Helpers::e($p['excerpt'] ?? '') ?></p>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
