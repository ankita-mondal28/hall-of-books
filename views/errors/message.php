<?php
/**
 * One page for every error (403, 404, 419, 500...).
 * Expects $code, $heading and $text. $detail is optional and only shown while debugging.
 */

$detail = $detail ?? '';
$home   = \App\Core\Auth::check() ? url('/') : url('login');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php view('partials/head', ['title' => $heading]); ?>
</head>
<body>
<main class="message">
  <div>
    <div class="message-code" aria-hidden="true"><?= (int) $code ?></div>
    <h1><?= e($heading) ?></h1>
    <p><?= e($text) ?></p>
    <?php if ($detail !== ''): ?>
      <code class="message-detail"><?= e($detail) ?></code>
    <?php endif; ?>
    <a class="btn btn-primary" href="<?= e($home) ?>">Back to the desk</a>
  </div>
</main>
</body>
</html>
