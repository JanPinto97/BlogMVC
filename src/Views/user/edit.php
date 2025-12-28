<?php
use App\Utils\Helpers;
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Editar perfil</h1>
  <a class="btn btn-outline-dark" href="<?= Helpers::url('/profile') ?>">Tornar</a>
</div>

<form method="POST" action="<?= Helpers::url('/profile/update') ?>">
  <input type="hidden" name="_csrf" value="<?= Helpers::e(Helpers::csrfToken()) ?>">

  <div class="mb-3">
    <label class="form-label">Nom</label>
    <input class="form-control" name="name" required minlength="2" maxlength="50"
           value="<?= Helpers::e($user['name'] ?? '') ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Bio</label>
    <textarea class="form-control" name="bio" rows="5"><?= Helpers::e($user['bio'] ?? '') ?></textarea>
  </div>

  <button class="btn btn-dark">Guardar canvis</button>
</form>
