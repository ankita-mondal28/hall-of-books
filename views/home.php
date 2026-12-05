<?php
/**
 * Dashboard. This is a first version; the full one comes after the login step.
 * Expects $stats, $halls, $recent and $dueSoon from HomeController.
 */

$statIcons = [
    'halls'         => 'halls',
    'books'         => 'book',
    'readers'       => 'users',
    'books on loan' => 'desk',
    'overdue'       => 'clock',
];

view('partials/header', ['title' => 'Dashboard', 'active' => 'dashboard']);
?>

<div class="page-head">
  <div>
    <p class="eyebrow">Welcome back</p>
    <h1>Dashboard</h1>
  </div>
</div>

<section class="stat-grid">
  <?php foreach ($stats as $label => $count): ?>
    <div class="card stat<?= $label === 'overdue' && $count > 0 ? ' is-alert' : '' ?>">
      <span class="stat-icon"><?= icon($statIcons[$label] ?? 'book') ?></span>
      <div>
        <div class="stat-number"><?= (int) $count ?></div>
        <div class="stat-label"><?= e(ucfirst($label)) ?></div>
      </div>
    </div>
  <?php endforeach; ?>
</section>

<div class="grid-2">
  <section class="card">
    <div class="card-head">
      <h2>Recently added</h2>
      <a class="btn btn-ghost" href="<?= e(url('books')) ?>">View all</a>
    </div>

    <div class="tabs">
      <a class="tab active" href="<?= e(url('books')) ?>">All halls</a>
      <?php foreach ($halls as $hall): ?>
        <a class="tab" href="<?= e(url('books?hall=' . $hall['code'])) ?>"><?= e($hall['name']) ?></a>
      <?php endforeach; ?>
    </div>

    <div class="cover-row">
      <?php foreach ($recent as $book): ?>
        <a class="cover" data-hall="<?= e($book['hall_code']) ?>" href="<?= e(url('books/' . (int) $book['id'])) ?>">
          <span class="cover-title"><?= e($book['title']) ?></span>
          <span class="cover-author"><?= e($book['author']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <div class="stack">
    <section class="quote-card">
      <span class="quote-tag">Quote of the day</span>
      <blockquote>I have always imagined that Paradise will be a kind of library.</blockquote>
      <cite>Jorge Luis Borges</cite>
    </section>

    <section class="card">
      <div class="card-head">
        <h2>On loan</h2>
      </div>

      <ul class="list">
        <?php foreach ($dueSoon as $loan):
            $days = (int) floor((strtotime($loan['due_on']) - strtotime('today')) / 86400);
            $plural = abs($days) === 1 ? '' : 's';

            if ($days < 0) {
                $badge = 'badge-danger';
                $text  = abs($days) . ' day' . $plural . ' late';
            } elseif ($days === 0) {
                $badge = 'badge-warn';
                $text  = 'Due today';
            } else {
                $badge = $days <= 3 ? 'badge-warn' : 'badge-ok';
                $text  = 'In ' . $days . ' day' . $plural;
            }
        ?>
          <li>
            <div>
              <strong><?= e($loan['title']) ?></strong>
              <small><?= e($loan['reader']) ?></small>
            </div>
            <span class="badge <?= $badge ?>"><?= e($text) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  </div>
</div>

<?php view('partials/footer'); ?>
