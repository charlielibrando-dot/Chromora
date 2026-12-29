<?php
require_once __DIR__ . '/includes/functions.php';

$slug = trim($_GET['slug'] ?? '');
$palette = $slug ? getPaletteBySlug($slug) : null;

if (!$palette) {
    header('Location: explore.php');
    exit;
}

$colors = array_column($palette['colors'], 'hex');
$colorsStr = implode(',', $colors);
$related = getRelatedPalettes($palette['category'], (int)($palette['id'] ?? 0), 4);
$colorData = array_map('getColorData', $colors);

$pageTitle = e($palette['name']) . ' — Chromora';
$pageDesc = $palette['description'] ?? 'Color palette details';
include __DIR__ . '/includes/header.php';
?>

<div class="page-content">
  <div class="container">
    <nav style="margin-bottom:var(--space-lg);font-size:0.85rem;" class="text-secondary">
      <a href="explore.php">Palettes</a> / <span><?= e($palette['name']) ?></span>
    </nav>

    <div class="section-header">
      <div>
        <span class="section-label"><?= e($palette['category']) ?> · <?= e($palette['mood']) ?></span>
        <h1><?= e($palette['name']) ?></h1>
        <?php if (!empty($palette['description'])): ?>
          <p class="text-secondary" style="margin-top:0.75rem;max-width:560px;"><?= e($palette['description']) ?></p>
        <?php endif; ?>
      </div>
      <div class="flex gap-sm">
        <button class="btn btn-primary" data-copy="<?= e(implode(' ', $colors)) ?>" data-copy-label="Palette copied!">Copy Palette</button>
      </div>
    </div>

    <!-- Large preview -->
    <div class="palette-swatches" style="height:200px;border-radius:var(--radius-xl);overflow:hidden;margin-bottom:var(--space-2xl);border:1px solid var(--border-subtle);">
      <?php foreach ($colors as $c): ?>
        <div class="swatch" style="background:<?= e($c) ?>" data-copy="<?= e($c) ?>" data-copy-label="Copied <?= e($c) ?>">
          <span class="hex-tip"><?= e($c) ?></span>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Individual colors -->
    <h2 style="margin-bottom:var(--space-lg);">Colors</h2>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:var(--space-lg);margin-bottom:var(--space-3xl);">
      <?php foreach ($colorData as $i => $cd): ?>
        <div class="card" style="overflow:hidden;">
          <div style="height:100px;background:<?= e($cd['hex']) ?>"></div>
          <div style="padding:var(--space-md);">
            <div class="text-mono" style="font-weight:700;margin-bottom:0.5rem;"><?= e($cd['hex']) ?></div>
            <div style="font-size:0.8rem;color:var(--text-secondary);line-height:1.8;">
              <div>RGB: <?= e($cd['rgb']) ?></div>
              <div>HSL: <?= e($cd['hsl']) ?></div>
              <div>CMYK: <?= e($cd['cmyk']) ?></div>
            </div>
            <div class="flex gap-sm" style="margin-top:0.75rem;">
              <button class="btn btn-sm btn-secondary" data-copy="<?= e($cd['hex']) ?>" data-copy-label="HEX copied">HEX</button>
              <button class="btn btn-sm btn-secondary" data-copy="rgb(<?= e($cd['rgb']) ?>)" data-copy-label="RGB copied">RGB</button>
              <button class="btn btn-sm btn-secondary" data-copy="hsl(<?= e($cd['hsl']) ?>)" data-copy-label="HSL copied">HSL</button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if (!empty($palette['usage_suggestion'])): ?>
    <div class="tool-panel" style="margin-bottom:var(--space-2xl);">
      <h3 style="margin-bottom:0.5rem;">Suggested usage</h3>
      <p class="text-secondary"><?= e($palette['usage_suggestion']) ?></p>
    </div>
    <?php endif; ?>

    <!-- Typography suggestion -->
    <div class="tool-panel" style="margin-bottom:var(--space-2xl);">
      <h3 style="margin-bottom:var(--space-md);">Typography pairing idea</h3>
      <div style="display:flex;flex-wrap:wrap;gap:var(--space-xl);">
        <div>
          <div style="font-size:0.75rem;color:var(--text-muted);margin-bottom:0.25rem;">HEADING</div>
          <div style="font-size:1.5rem;font-weight:800;letter-spacing:-0.02em;">Inter / System UI</div>
        </div>
        <div>
          <div style="font-size:0.75rem;color:var(--text-muted);margin-bottom:0.25rem;">BODY</div>
          <div style="font-size:1rem;color:var(--text-secondary);">Source Sans / system-ui</div>
        </div>
        <div>
          <div style="font-size:0.75rem;color:var(--text-muted);margin-bottom:0.25rem;">ACCENT</div>
          <div class="text-mono" style="color:<?= e($colors[min(2, count($colors)-1)]) ?>"><?= e($colors[min(2, count($colors)-1)]) ?></div>
        </div>
      </div>
    </div>

    <?php if (!empty($related)): ?>
    <h2 style="margin-bottom:var(--space-lg);">Related palettes</h2>
    <div class="palette-grid">
      <?php foreach ($related as $rp):
        if (($rp['slug'] ?? '') === $palette['slug']) continue;
        $rc = array_column($rp['colors'], 'hex');
        $rcs = implode(',', $rc);
      ?>
      <article class="card palette-card">
        <div class="palette-swatches">
          <?php foreach ($rc as $c): ?>
            <div class="swatch" style="background:<?= e($c) ?>" data-copy="<?= e($c) ?>">
              <span class="hex-tip"><?= e($c) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="palette-info">
          <div class="palette-name"><?= e($rp['name']) ?></div>
          <div class="palette-meta">
            <span class="tag tag-category"><?= e($rp['category']) ?></span>
          </div>
          <div class="palette-actions">
            <a href="palette.php?slug=<?= e($rp['slug']) ?>" class="btn btn-sm btn-secondary">View</a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  Chromora.addRecent({
    slug: <?= json_encode($palette['slug']) ?>,
    name: <?= json_encode($palette['name']) ?>,
    colors: <?= json_encode($colors) ?>
  });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
