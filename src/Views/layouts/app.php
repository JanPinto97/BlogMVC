<?php
use App\Utils\Flash;
use App\Utils\Helpers;
use App\Utils\Session;

$user = Session::get('user');
$messages = Flash::all();
?>
<!doctype html>
<html lang="ca">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= Helpers::e($title ?? 'Blog MVC') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script>
    // Tanca automàticament els alerts als 3.5s
    setTimeout(() => {
      document.querySelectorAll('.alert').forEach(a => {
        const btn = a.querySelector('.btn-close');
        if (btn) btn.click();
      });
    }, 3500);
  </script>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">

    <!-- Brand -->
    <a class="navbar-brand" href="<?= Helpers::url('/') ?>">BlogMVC</a>

    <!-- Toggler (responsive) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">

      <!-- Links esquerra -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="<?= Helpers::url('/') ?>">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= Helpers::url('/posts') ?>">Posts</a>
        </li>
      </ul>

      <!-- Zona dreta -->
      <ul class="navbar-nav mb-2 mb-lg-0">
        <?php if ($user): ?>
          <!-- Dropdown usuari -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle"
               href="#"
               role="button"
               data-bs-toggle="dropdown"
               aria-expanded="false">
              <?= Helpers::e($user['name'] ?? 'User') ?>
            </a>

            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href="<?= Helpers::url('/my-posts') ?>">
                  Els meus posts
                </a>
              </li>

              <li>
                <a class="dropdown-item" href="<?= Helpers::url('/profile') ?>">
                  Perfil
                </a>
              </li>

              <li><hr class="dropdown-divider"></li>

              <!-- Logout sempre per POST + CSRF -->
              <li>
                <form method="POST" action="<?= Helpers::url('/logout') ?>" class="px-3 py-2">
                  <input type="hidden" name="_csrf" value="<?= Helpers::e(Helpers::csrfToken()) ?>">
                  <button class="btn btn-sm btn-outline-danger w-100" type="submit">
                    Logout
                  </button>
                </form>
              </li>
            </ul>
          </li>

        <?php else: ?>
          <!-- Visitant -->
          <li class="nav-item">
            <a class="nav-link" href="<?= Helpers::url('/login') ?>">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= Helpers::url('/register') ?>">Register</a>
          </li>
        <?php endif; ?>
      </ul>

    </div>
  </div>
</nav>

<main class="container py-4">
  <?php foreach ($messages as $m): ?>
    <div class="alert alert-<?= Helpers::e($m['type']) ?> alert-dismissible fade show" role="alert">
      <?= Helpers::e($m['message']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endforeach; ?>

  <?= $content ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
