<?php
use App\Utils\Helpers;
?>
<div class="card shadow-sm">
  <div class="card-body p-4">
    <h1 class="h4 mb-3">Register</h1>

    <form method="POST" action="<?= Helpers::url('/register') ?>">
      <input type="hidden" name="_csrf" value="<?= Helpers::e(Helpers::csrfToken()) ?>">

      <div class="mb-3">
        <label class="form-label">Nom</label>
        <input class="form-control" type="text" name="name" required minlength="2" maxlength="50">
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input class="form-control" type="password" name="password" required minlength="8">
      </div>

      <button class="btn btn-dark w-100" type="submit">Registrar</button>
    </form>

    <hr>
    <a href="<?= Helpers::url('/login') ?>">Ja tinc compte</a>
  </div>
</div>
