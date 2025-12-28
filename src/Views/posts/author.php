<?php
use App\Utils\Helpers;

$items = is_array($items ?? null) ? $items : [];
$page  = (int)($page ?? 1);
$pages = (int)($pages ?? 1);

?>
<h1 class="h3 mb-3">Posts de l’autor #<?= (int)$authorId ?></h1>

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
            <?= Helpers::e((string)$p['published_at']) ?> · 👁️ <?= (int)$p['views_count'] ?>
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
        <a class="page-link" href="<?= Helpers::url('/author/' . (int)$authorId . '?page=' . $i) ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>
