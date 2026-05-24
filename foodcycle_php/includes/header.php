<?php require_once __DIR__.'/auth.php'; ?>
<!doctype html>
<html lang="zh-Hant">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FoodCycle 剩食公益媒合平台</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/foodcycle_php/assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="/foodcycle_php/index.php">FoodCycle</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/foodcycle_php/index.php">首頁</a></li>
        <li class="nav-item"><a class="nav-link" href="/foodcycle_php/foods.php">剩食列表</a></li>
        <?php if(is_login()): ?><li class="nav-item"><a class="nav-link" href="<?=role_home(user()['role'])?>">我的後台</a></li><?php endif; ?>
      </ul>
      <div class="d-flex align-items-center gap-2 text-white small">
        <?php if(is_login()): ?>
          <span><?=h(user()['name'])?>（<?=h(user()['role'])?>）</span><a class="btn btn-light btn-sm" href="/foodcycle_php/logout.php">登出</a>
        <?php else: ?><a class="btn btn-light btn-sm" href="/foodcycle_php/login.php">登入</a><?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4">
