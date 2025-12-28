<?php
use App\Utils\Helpers;
?>
<div class="card shadow-sm">
  <div class="card-body p-4">
    <h1 class="h4 mb-3">Login</h1>

    <form method="POST" action="<?= Helpers::url('/login') ?>">
      <input type="hidden" name="_csrf" value="<?= Helpers::e(Helpers::csrfToken()) ?>">

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input class="form-control" type="password" name="password" required>
      </div>

      <button class="btn btn-dark w-100" type="submit">Entrar</button>
    </form>

    <hr>
    <a href="<?= Helpers::url('/register') ?>">Crear compte</a>
  </div>
</div>
