<?php
use App\Utils\Helpers;

$avatar = $user['avatar'] ?? null;
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Perfil</h1>
  <a class="btn btn-outline-dark" href="<?= Helpers::url('/profile/edit') ?>">Editar perfil</a>
</div>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card">
      <div class="card-body text-center">
        <?php if ($avatar): ?>
          <img src="<?= Helpers::url('/' . $avatar) ?>" class="rounded-circle mb-3" style="width:120px;height:120px;object-fit:cover;" alt="avatar">
        <?php else: ?>
          <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center mb-3 text-white"
               style="width:120px;height:120px;">
            ?
          </div>
        <?php endif; ?>

        <h2 class="h5 mb-0"><?= Helpers::e($user['name'] ?? '') ?></h2>
        <div class="text-muted"><?= Helpers::e($user['email'] ?? '') ?></div>

        <hr>

        <form method="POST" action="<?= Helpers::url('/profile/avatar') ?>" enctype="multipart/form-data">
          <input type="hidden" name="_csrf" value="<?= Helpers::e(Helpers::csrfToken()) ?>">
          <input class="form-control form-control-sm mb-2" type="file" name="avatar" accept="image/*" required>
          <button class="btn btn-sm btn-dark w-100">Pujar avatar</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card mb-3">
      <div class="card-body">
        <h3 class="h5">Bio</h3>
        <p class="mb-0"><?= Helpers::e($user['bio'] ?? 'Sense bio encara.') ?></p>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <div class="text-muted small">Total posts</div>
            <div class="h4 mb-0"><?= (int)($stats['total_posts'] ?? 0) ?></div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <div class="text-muted small">Publicats</div>
            <div class="h4 mb-0"><?= (int)($stats['published_posts'] ?? 0) ?></div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <div class="text-muted small">Vistes totals</div>
            <div class="h4 mb-0"><?= (int)($stats['total_views'] ?? 0) ?></div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
