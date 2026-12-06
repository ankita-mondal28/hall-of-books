<?php
/**
 * Top half of every signed-in page: the <head>, the sidebar and the top bar.
 * Expects $title (the page title) and $active (which sidebar link to highlight).
 * Close the page with views/partials/footer.php.
 */

$title  = $title ?? (string) config('app.name');
$active = $active ?? '';

$user     = $_SESSION['user'] ?? null;
$userName = $user['name'] ?? 'Guest';
$userRole = $user['role'] ?? 'viewer';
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
<?php view('partials/head', ['title' => $title]); ?>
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

    <form class="nav-footer" action="<?= e(url('/logout')) ?>" method="post">
      <?= \App\Core\Csrf::field() ?>
      <button class="nav-link nav-button" type="submit">
        <?= icon('logout') ?>
        Sign out
      </button>
    </form>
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
        <kbd>/</kbd>
      </form>

      <div class="user-chip">
        <span class="avatar"><?= e($initial) ?></span>
        <span class="user-meta">
          <span class="user-name"><?= e($userName) ?></span>
          <span class="user-role"><?= e($userRole === 'admin' ? 'Librarian' : 'Viewer') ?></span>
        </span>
      </div>
    </header>

    <main class="page">
