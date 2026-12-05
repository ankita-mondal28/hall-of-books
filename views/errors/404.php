<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Page not found</title>
  <style>
    body { margin: 0; min-height: 100vh; display: grid; place-items: center; text-align: center;
           font-family: system-ui, sans-serif; background: #D4F0FC; color: #01303F; }
    h1 { font-size: 4rem; margin: 0; color: #02577A; }
    a { color: #02A9F7; }
  </style>
</head>
<body>
  <div>
    <h1>404</h1>
    <p>This shelf is empty. The page you were looking for isn't here.</p>
    <p><a href="<?= e(url('/')) ?>">Back to the Hall of Books</a></p>
  </div>
</body>
</html>
