<?php
use App\Utils\Helpers;
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Els meus posts</h1>

  <a href="<?= Helpers::url('/my-posts/create') ?>" class="btn btn-dark">
    + Nou post
  </a>
</div>

<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead>
      <tr>
        <th>Títol</th>
        <th>Estat</th>
        <th>Vistes</th>
        <th>Creat</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $p): ?>
        <tr>
          <td><?= Helpers::e($p['title']) ?></td>
          <td><?= Helpers::e($p['status']) ?></td>
          <td><?= (int)$p['views_count'] ?></td>
          <td><?= Helpers::e((string)$p['created_at']) ?></td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="<?= Helpers::url('/my-posts/' . $p['id'] . '/edit') ?>">Editar</a>

            <form method="POST" action="<?= Helpers::url('/my-posts/' . $p['id'] . '/publish') ?>" class="d-inline">
                <input type="hidden" name="_csrf" value="<?= Helpers::e(Helpers::csrfToken()) ?>">
                <button class="btn btn-sm btn-outline-secondary">Toggle</button>
            </form>

            <form method="POST" action="<?= Helpers::url('/my-posts/' . $p['id'] . '/delete') ?>" class="d-inline"
                    onsubmit="return confirm('Segur que vols eliminar aquest post?')">
                <input type="hidden" name="_csrf" value="<?= Helpers::e(Helpers::csrfToken()) ?>">
                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
            </form>
            </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
