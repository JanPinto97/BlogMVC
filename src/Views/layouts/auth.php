<?php
use App\Utils\Flash;
use App\Utils\Helpers;

$messages = Flash::all();
?>
<!doctype html>
<html lang="ca">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= Helpers::e($title ?? 'Auth') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-5" style="max-width: 520px;">
  <?php foreach ($messages as $m): ?>
    <div class="alert alert-<?= Helpers::e($m['type']) ?>"><?= Helpers::e($m['message']) ?></div>
  <?php endforeach; ?>

  <?= $content ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
