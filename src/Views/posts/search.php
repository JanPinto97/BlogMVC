<?php
use App\Utils\Helpers;

$items = is_array($items ?? null) ? $items : [];
$page  = (int)($page ?? 1);
$pages = (int)($pages ?? 1);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Cerca</h1>

  <form class="d-flex" method="GET" action="<?= Helpers::url('/search') ?>">
    <input class="form-control me-2" type="search" name="q" value="<?= Helpers::e($q) ?>" placeholder="Cerca..." required>
    <button class="btn btn-outline-dark">Cercar</button>
  </form>
</div>

<p class="text-muted">Resultats per: <strong><?= Helpers::e($q) ?></strong></p>

<div class="row g-3">
  <?php foreach ($items as $p): ?>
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
          </div>
          <p class="mb-0"><?= Helpers::e($p['excerpt'] ?? '') ?></p>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php if ($pages > 1): ?>
<nav class="mt-4">
  <ul class="pagination">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
      <li class="page-item <?= $i === $page ? 'active' : '' ?>">
        <a class="page-link" href="<?= Helpers::url('/search?q=' . urlencode($q) . '&page=' . $i) ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>
