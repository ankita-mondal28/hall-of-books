<?php
/**
 * The sign-in page. It has its own layout, so it doesn't use the sidebar header.
 * Expects $error (text or null) and $email (what they typed last time).
 */

$error  = $error ?? null;
$email  = $email ?? '';
$notice = $_SESSION['notice'] ?? null;
unset($_SESSION['notice']);

// [height in %, colour, width in px] for each book standing on the shelf
$spines = [
    [62, 'light',   30], [84, 'primary', 38], [48, 'sky',     26], [92, 'accent',  34],
    [70, 'light',   30], [56, 'primary', 24], [88, 'sky',     40], [66, 'accent',  28],
    [78, 'light',   32], [52, 'primary', 26], [90, 'sky',     36], [60, 'accent',  28],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php view('partials/head', ['title' => 'Sign in']); ?>
</head>
<body>
<?php view('partials/icons'); ?>

<div class="auth">
  <section class="auth-art">
    <div class="auth-logo">
      <span class="brand-mark"><?= icon('book') ?></span>
      <?= e(config('app.name')) ?>
    </div>

    <div class="auth-pitch">
      <h1>Every book<br>has a <em>home</em>.</h1>
      <p>Sign in to the librarian's desk to issue, return and keep every shelf in order.</p>
    </div>

    <div class="spines" aria-hidden="true">
      <?php foreach ($spines as $i => [$height, $colour, $width]): ?>
        <span class="spine" style="--h: <?= (int) $height ?>%; --w: <?= (int) $width ?>px; --i: <?= (int) $i ?>; --c: var(--<?= e($colour) ?>)"></span>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="auth-panel">
    <div class="auth-card">
      <p class="eyebrow">Librarian's desk</p>
      <h2>Welcome <em>back</em></h2>

      <?php if ($notice): ?>
        <div class="flash flash-success" role="status"><?= e($notice) ?></div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="flash flash-error" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <form action="<?= e(url('login')) ?>" method="post" data-once>
        <?= \App\Core\Csrf::field() ?>

        <div class="field">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" value="<?= e($email) ?>" autocomplete="username" required autofocus>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <div class="input-group">
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <button class="input-action" type="button" data-toggle-password="password" aria-pressed="false">Show</button>
          </div>
        </div>

        <button class="btn btn-primary btn-block" type="submit">Sign in</button>
      </form>

      <?php if (config('app.debug')): ?>
        <p class="auth-hint">Demo login · admin@hallofbooks.test · password</p>
      <?php endif; ?>
    </div>
  </section>
</div>

<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
