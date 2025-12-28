<?php use App\Utils\Helpers; ?>
<h1 class="h3 mb-3">Nou post</h1>

<form method="POST" action="<?= Helpers::url('/my-posts') ?>">
  <input type="hidden" name="_csrf" value="<?= Helpers::e(Helpers::csrfToken()) ?>">

  <div class="mb-3">
    <label class="form-label">Títol</label>
    <input class="form-control" name="title" required minlength="5">
  </div>

  <div class="mb-3">
    <label class="form-label">Contingut</label>
    <textarea class="form-control" name="content" rows="8" required minlength="50"></textarea>
  </div>

  <button class="btn btn-dark">Crear</button>
</form>
