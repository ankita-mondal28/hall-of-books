<?php
/**
 * Top half of every signed-in page: the <head>, the sidebar and the top bar.
 * Expects $title (the page title) and $active (which sidebar link to highlight).
 * Close the page with views/partials/footer.php.
 */

$title  = $title ?? (string) config('app.name');
$active = $active ?? '';

// Only letters, numbers and dashes, so a typo in the config can't point outside css/themes/
$theme = preg_replace('/[^a-z0-9-]/', '', strtolower((string) config('app.theme', 'ocean')));

$userName = $_SESSION['user']['name'] ?? 'Guest';
$initial  = mb_strtoupper(mb_substr($userName, 0, 1));

// key => [label, address, icon]
$nav = [
    'Library' => [
        'dashboard' => ['Dashboard', '/',        'home'],
        'halls'     => ['Halls',     '/halls',   'halls'],
        'books'     => ['Books',     '/books',   'book'],
        'readers'   => ['Readers',   '/readers', 'users'],
    ],
    'Desk' => [
        'desk'    => ['The Desk', '/desk',    'desk'],
        'ledger'  => ['Ledger',   '/ledger',  'ledger'],
        'reports' => ['Reports',  '/reports', 'chart'],
    ],
    'Public' => [
        'catalogue' => ['Catalogue',    '/catalogue',    'search'],
        'fame'      => ['Hall of Fame', '/hall-of-fame', 'star'],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> · <?= e(config('app.name')) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(url('css/themes/' . $theme . '.css')) ?>">
  <link rel="stylesheet" href="<?= e(url('css/app.css')) ?>">
</head>
<body>
<?php view('partials/icons'); ?>

<div class="app">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="<?= e(url('/')) ?>">
      <span class="brand-mark"><?= icon('book') ?></span>
      <?= e(config('app.name')) ?>
    </a>

    <nav class="nav">
      <?php foreach ($nav as $group => $items): ?>
        <div class="nav-label"><?= e($group) ?></div>
        <?php foreach ($items as $key => [$label, $path, $iconName]): ?>
          <a class="nav-link<?= $key === $active ? ' active' : '' ?>" href="<?= e(url($path)) ?>">
            <?= icon($iconName) ?>
            <?= e($label) ?>
          </a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>

    <div class="nav-footer">
      <a class="nav-link" href="<?= e(url('/logout')) ?>">
        <?= icon('logout') ?>
        Sign out
      </a>
    </div>
  </aside>
  <div class="sidebar-backdrop"></div>

  <div class="main">
    <header class="topbar">
      <button class="menu-button" type="button" data-sidebar-toggle aria-label="Open menu">
        <?= icon('menu') ?>
      </button>

      <form class="search" action="<?= e(url('/catalogue')) ?>" method="get" role="search">
        <?= icon('search') ?>
        <input type="search" name="q" placeholder="Search books or authors" aria-label="Search books or authors">
      </form>

      <div class="user-chip">
        <span class="avatar"><?= e($initial) ?></span>
        <span class="user-name"><?= e($userName) ?></span>
      </div>
    </header>

    <main class="page">
