<?php
if (!defined('CHROMORA')) {
    define('CHROMORA', true);
}
$pageTitle = $pageTitle ?? 'Chromora — Explore Colors. Create Combinations. Build Experiences.';
$pageDesc = $pageDesc ?? 'Discover thousands of colors, curated palettes, generate harmonious combinations, create gradients, and check accessibility.';
$current = currentPage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= e($pageDesc) ?>">
  <meta name="theme-color" content="#0F0F12">
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%237B2CFF'/><text x='16' y='22' text-anchor='middle' fill='white' font-size='16' font-weight='bold' font-family='sans-serif'>C</text></svg>">
  <script src="assets/js/main.js"></script>
</head>
<body>
<?php include __DIR__ . '/navbar.php'; ?>
