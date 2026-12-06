<?php
/**
 * The shared <head> contents: fonts, the theme and the main stylesheet.
 * Expects $title (the page title).
 */

// Only letters, numbers and dashes, so a typo in the config can't point outside css/themes/
$theme = preg_replace('/[^a-z0-9-]/', '', strtolower((string) config('app.theme', 'ocean')));
?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? '') ?> · <?= e(config('app.name')) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Instrument+Sans:wght@400;500;600&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('css/themes/' . $theme . '.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
