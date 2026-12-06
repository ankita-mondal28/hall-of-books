<?php
/**
 * Dashboard. This is a first version; the fuller one comes with the desk and the ledger.
 * Expects $stats, $halls, $recent and $dueSoon from HomeController.
 */

$hour     = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
$name     = $_SESSION['user']['name'] ?? 'Librarian';

view('partials/header', ['title' => 'Dashboard', 'active' => 'dashboard']);
?>

<div class="page-head">
  <div>
    <p class="eyebrow"><?= e(date('l, j F Y')) ?></p>
    <h1><?= e($greeting) ?>, <em><?= e($name) ?></em></h1>
  </div>

  <div class="page-actions">
    <a class="btn btn-outline" href="<?= e(url('books/new')) ?>">Add a book</a>
    <a class="btn btn-primary" href="<?= e(url('desk')) ?>">Issue a book</a>
  </div>
</div>

<section class="card stat-strip">
  <?php foreach ($stats as $label => $count): ?>
    <div class="stat<?= $label === 'overdue' && $count > 0 ? ' is-alert' : '' ?>" data-spot>
      <div class="stat-number" data-count="<?= (int) $count ?>"><?= (int) $count ?></div>
      <div class="stat-label"><?= e($label) ?></div>
    </div>
  <?php endforeach; ?>
</section>

<div class="grid-2">
  <div class="stack">
    <section class="card reveal">
      <div class="card-head">
        <h2>Fresh on the <em>shelf</em></h2>
        <a class="btn btn-ghost" href="<?= e(url('books')) ?>">View all</a>
      </div>

      <div class="shelf">
        <div class="cover-row">
          <?php foreach ($recent as $book): ?>
            <a class="cover" data-hall="<?= e($book['hall_code']) ?>" href="<?= e(url('books/' . (int) $book['id'])) ?>">
              <span class="cover-title"><?= e($book['title']) ?></span>
              <span class="cover-author"><?= e($book['author']) ?></span>
              <?php if (!empty($book['isbn'])): ?>
                <img class="cover-img" alt="" loading="lazy"
                     src="https://covers.openlibrary.org/b/isbn/<?= e($book['isbn']) ?>-M.jpg?default=false"
                     onerror="this.remove()">
              <?php endif; ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="card reveal">
      <div class="card-head">
        <h2>The <em>halls</em></h2>
        <a class="btn btn-ghost" href="<?= e(url('halls')) ?>">Manage</a>
      </div>

      <div class="hall-grid">
        <?php foreach ($halls as $hall): ?>
          <a class="hall-tile" data-spot data-hall="<?= e($hall['code']) ?>" href="<?= e(url('books?hall=' . $hall['code'])) ?>">
            <span class="hall-code"><?= e($hall['code']) ?></span>
            <div class="hall-name"><?= e($hall['name']) ?></div>
            <span class="hall-count"><?= (int) $hall['book_count'] ?> books</span>
          </a>
        <?php endforeach; ?>
      </div>
    </section>
  </div>

  <div class="stack">
    <section class="quote-card reveal">
      <span class="quote-tag">Quote of the day</span>
      <blockquote>I have always imagined that Paradise will be a kind of library.</blockquote>
      <cite>Jorge Luis Borges</cite>
    </section>

    <section class="card reveal">
      <div class="card-head">
        <h2>On <em>loan</em></h2>
      </div>

      <ul class="list">
        <?php foreach ($dueSoon as $loan):
            $days   = (int) floor((strtotime($loan['due_on']) - strtotime('today')) / 86400);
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
              <small><?= e($loan['reader']) ?> · <span class="mono"><?= e(date('j M', strtotime($loan['due_on']))) ?></span></small>
            </div>
            <span class="badge <?= $badge ?>"><?= e($text) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  </div>
</div>

<?php view('partials/footer'); ?>
