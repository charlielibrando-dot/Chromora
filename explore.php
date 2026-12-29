<?php
require_once __DIR__ . '/includes/functions.php';

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$mood = trim($_GET['mood'] ?? '');
$sort = $_GET['sort'] ?? 'newest';
$hex = trim($_GET['hex'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

$filters = array_filter([
    'search' => $search,
    'category' => $category,
    'mood' => $mood,
    'sort' => $sort,
    'hex' => $hex
]);

$palettes = getPalettes($filters, $perPage, $offset);
$total = countPalettes($filters);
$totalPages = max(1, (int)ceil($total / $perPage));
$categories = getCategories();
$moods = getMoods();

$pageTitle = 'Explore Palettes — Chromora';
$pageDesc = 'Browse professionally curated color palettes. Filter by category, mood, and search by name or HEX.';
include __DIR__ . '/includes/header.php';
?>

<div class="page-content">
  <div class="container">
    <div class="section-header" style="margin-bottom:var(--space-xl);">
      <div>
        <span class="section-label">Discover</span>
        <h1>Explore Palettes</h1>
        <p class="text-secondary" style="margin-top:0.5rem;"><?= (int)$total ?> curated palettes</p>
      </div>
    </div>

    <form method="get" action="explore.php" class="filters-row" id="filter-form">
      <input type="text" name="search" class="form-input" placeholder="Search by name or keyword..." value="<?= e($search) ?>" style="min-width:220px;flex:1;">
      <input type="text" name="hex" class="form-input" placeholder="#HEX" value="<?= e($hex) ?>" style="width:110px;" maxlength="7">
      <select name="category" class="form-select" style="min-width:140px;">
        <option value="">All categories</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= e($c) ?>" <?= $category === $c ? 'selected' : '' ?>><?= e($c) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="mood" class="form-select" style="min-width:130px;">
        <option value="">All moods</option>
        <?php foreach ($moods as $m): ?>
          <option value="<?= e($m) ?>" <?= $mood === $m ? 'selected' : '' ?>><?= e($m) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="sort" class="form-select" style="min-width:120px;">
        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
        <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Popular</option>
        <option value="alpha" <?= $sort === 'alpha' ? 'selected' : '' ?>>A–Z</option>
      </select>
      <button type="submit" class="btn btn-primary btn-sm">Filter</button>
      <?php if ($search || $category || $mood || $hex): ?>
        <a href="explore.php" class="btn btn-ghost btn-sm">Clear</a>
      <?php endif; ?>
    </form>

    <?php if (empty($palettes)): ?>
      <div style="text-align:center;padding:var(--space-3xl);color:var(--text-secondary);">
        <p>No palettes match your filters.</p>
        <a href="explore.php" class="btn btn-secondary" style="margin-top:var(--space-md);">Reset filters</a>
      </div>
    <?php else: ?>
      <div class="palette-grid">
        <?php foreach ($palettes as $p):
          $colors = array_column($p['colors'], 'hex');
          $colorsStr = implode(',', $colors);
        ?>
        <article class="card palette-card reveal">
          <div class="palette-swatches">
            <?php foreach ($colors as $c): ?>
              <div class="swatch" style="background:<?= e($c) ?>" data-copy="<?= e($c) ?>" data-copy-label="Copied <?= e($c) ?>">
                <span class="hex-tip"><?= e($c) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="palette-info">
            <div class="palette-name"><?= e($p['name']) ?></div>
            <div class="palette-meta">
              <span class="tag tag-category"><?= e($p['category']) ?></span>
              <span class="tag tag-mood"><?= e($p['mood']) ?></span>
            </div>
            <?php if (!empty($p['description'])): ?>
              <p class="text-muted" style="font-size:0.8rem;line-height:1.4;"><?= e(mb_strimwidth($p['description'], 0, 80, '…')) ?></p>
            <?php endif; ?>
            <div class="palette-actions">
              <a href="palette.php?slug=<?= e($p['slug']) ?>" class="btn btn-sm btn-secondary">View</a>
              <button class="btn-icon" data-copy="<?= e(implode(' ', $colors)) ?>" data-copy-label="Palette copied!" aria-label="Copy palette">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
              </button>
            </div>
          </div>
        </article>
        <?php endforeach; ?>
      </div>

      <?php if ($totalPages > 1): ?>
      <nav style="display:flex;justify-content:center;gap:var(--space-sm);margin-top:var(--space-2xl);" aria-label="Pagination">
        <?php if ($page > 1): ?>
          <a href="?<?= http_build_query(array_merge($filters, ['page' => $page - 1])) ?>" class="btn btn-secondary btn-sm">← Prev</a>
        <?php endif; ?>
        <span class="text-secondary" style="padding:0.5rem 1rem;font-size:0.9rem;">Page <?= $page ?> of <?= $totalPages ?></span>
        <?php if ($page < $totalPages): ?>
          <a href="?<?= http_build_query(array_merge($filters, ['page' => $page + 1])) ?>" class="btn btn-secondary btn-sm">Next →</a>
        <?php endif; ?>
      </nav>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
