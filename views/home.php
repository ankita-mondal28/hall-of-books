<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(config('app.name')) ?></title>
  <style>
    /* Temporary styling. The real stylesheet comes with the layout step. */
    body { margin: 0; min-height: 100vh; display: grid; place-items: center;
           font-family: system-ui, sans-serif; background: #D4F0FC; color: #01303F; }
    main { background: #fff; padding: 2.5rem 3rem; border-radius: 16px; max-width: 28rem;
           box-shadow: 0 10px 30px rgba(2, 87, 122, 0.15); }
    h1 { margin: 0 0 .5rem; color: #02577A; }
    ul { list-style: none; padding: 0; margin: 1.5rem 0 0; }
    li { padding: .5rem 0; border-top: 1px solid #D4F0FC; }
    strong { display: inline-block; min-width: 2.5rem; color: #02A9F7; font-size: 1.2rem; }
  </style>
</head>
<body>
  <main>
    <h1><?= e(config('app.name')) ?></h1>
    <p>The core is running and talking to the database.</p>
    <ul>
      <?php foreach ($stats as $label => $count): ?>
        <li><strong><?= (int) $count ?></strong> <?= e($label) ?></li>
      <?php endforeach; ?>
    </ul>
  </main>
</body>
</html>
