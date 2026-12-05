<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Something went wrong</title>
  <style>
    body { margin: 0; min-height: 100vh; display: grid; place-items: center; text-align: center;
           font-family: system-ui, sans-serif; background: #D4F0FC; color: #01303F; padding: 1rem; }
    h1 { font-size: 2.5rem; margin: 0 0 .5rem; color: #02577A; }
    code { display: block; margin-top: 1rem; padding: .75rem 1rem; background: #fff;
           border-radius: 8px; color: #02577A; }
  </style>
</head>
<body>
  <div>
    <h1>Something went wrong</h1>
    <p>The librarians have been told. Please try again in a moment.</p>
    <?php if (!empty($message)): ?>
      <code><?= e($message) ?></code>
    <?php endif; ?>
  </div>
</body>
</html>
