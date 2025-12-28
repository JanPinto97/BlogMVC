<?php
use App\Utils\Helpers;
?>
<article class="card">
  <div class="card-body p-4">
    <h1 class="h3"><?= Helpers::e($post['title']) ?></h1>

    <div class="text-muted small mb-3">
      per <a href="<?= Helpers::url('/author/' . (int)$post['author_id']) ?>"><?= Helpers::e($post['author_name']) ?></a>
      · <?= Helpers::e((string)$post['published_at']) ?>
      · 👁️ <?= (int)$post['views_count'] ?>
    </div>

    <div class="content">
      <!-- El contingut pot contenir HTML (seed), així que l’imprimim “raw”.
           En un pas posterior afegirem sanitització/allowlist. -->
      <?= nl2br(\App\Utils\Helpers::e(strip_tags($post['content']))) ?>
    </div>

    <hr>
    <a class="btn btn-outline-dark" href="<?= Helpers::url('/posts') ?>">Tornar</a>
  </div>
</article>
