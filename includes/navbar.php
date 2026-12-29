<?php
$current = $current ?? currentPage();
$navItems = [
    'index' => ['label' => 'Home', 'href' => 'index.php'],
    'explore' => ['label' => 'Palettes', 'href' => 'explore.php'],
    'colors' => ['label' => 'Colors', 'href' => 'colors.php'],
    'generator' => ['label' => 'Generator', 'href' => 'generator.php'],
    'gradient' => ['label' => 'Gradients', 'href' => 'gradient.php'],
    'contrast' => ['label' => 'Contrast', 'href' => 'contrast.php'],
    'export' => ['label' => 'Export', 'href' => 'export.php'],
];
?>
<nav class="navbar" role="navigation" aria-label="Main">
  <div class="nav-inner">
    <a href="index.php" class="logo" aria-label="Chromora Home">
      <span class="logo-mark">C</span>
      <span>Chromora</span>
    </a>

    <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>

    <div class="nav-links">
      <?php foreach ($navItems as $key => $item): ?>
        <a href="<?= e($item['href']) ?>"
           class="nav-link<?= $current === $key ? ' active' : '' ?>"
           <?= $current === $key ? 'aria-current="page"' : '' ?>>
          <?= e($item['label']) ?>
        </a>
      <?php endforeach; ?>
      <a href="generator.php" class="nav-cta">Create Palette</a>
    </div>
  </div>
</nav>
