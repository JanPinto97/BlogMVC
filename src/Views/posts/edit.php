<?php use App\Utils\Helpers; ?>
<h1 class="h3 mb-3">Editar post</h1>

<form method="POST" action="<?= Helpers::url('/my-posts/' . $post['id'] . '/update') ?>">
  <input type="hidden" name="_csrf" value="<?= Helpers::e(Helpers::csrfToken()) ?>">

  <div class="mb-3">
    <label class="form-label">Títol</label>
    <input class="form-control" name="title" value="<?= Helpers::e($post['title']) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Contingut</label>
    <textarea class="form-control" name="content" rows="8" required><?= Helpers::e($post['content']) ?></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Estat</label>
    <select class="form-select" name="status">
      <option value="draft" <?= $post['status']==='draft'?'selected':'' ?>>Draft</option>
      <option value="published" <?= $post['status']==='published'?'selected':'' ?>>Published</option>
    </select>
  </div>

  <button class="btn btn-dark">Guardar</button>
</form>
