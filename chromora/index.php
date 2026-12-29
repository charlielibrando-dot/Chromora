<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Chromora — Explore Colors. Create Combinations. Build Experiences.';
$pageDesc = 'Discover curated color palettes, generate harmonious combinations, create gradients, and check accessibility — all without an account.';
$featured = getPalettes(['featured' => true], 6);
$popular = getPalettes(['popular' => true], 6);
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="hero-bg">
    <div class="floating-shape"></div>
    <div class="floating-shape"></div>
    <div class="floating-shape"></div>
    <div class="floating-shape"></div>
  </div>
  <div class="container" style="display:flex;align-items:center;justify-content:space-between;width:100%;">
    <div class="hero-content">
      <span class="section-label">Color Discovery Platform</span>
      <h1 class="hero-title">Explore Colors.<br><span class="text-gradient">Create Combinations.</span><br>Build Experiences.</h1>
      <p class="hero-desc">Chromora helps designers and developers discover professional palettes, generate harmonious colors, craft gradients, and ensure accessibility — instantly, with no account required.</p>
      <div class="hero-actions">
        <a href="explore.php" class="btn btn-primary">Explore Palettes</a>
        <a href="generator.php" class="btn btn-secondary">Generate Colors</a>
      </div>
    </div>
    <div class="hero-visual">
      <?php
      $heroPalette = $featured[0] ?? [
        'name' => 'Neon Future',
        'slug' => 'neon-future',
        'category' => 'Neon',
        'mood' => 'Bold',
        'colors' => [['hex'=>'#0B0F1A'],['hex'=>'#7B2CFF'],['hex'=>'#00E5FF'],['hex'=>'#FF2E93'],['hex'=>'#D6FF00']]
      ];
      $heroColors = array_column($heroPalette['colors'], 'hex');
      ?>
      <div class="hero-palette card">
        <div class="palette-swatches">
          <?php foreach ($heroColors as $c): ?>
            <div class="swatch" style="background:<?= e($c) ?>" data-copy="<?= e($c) ?>" data-copy-label="Copied <?= e($c) ?>">
              <span class="hex-tip"><?= e($c) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="palette-info">
          <div class="palette-name"><?= e($heroPalette['name']) ?></div>
          <div class="palette-meta">
            <span class="tag tag-category"><?= e($heroPalette['category']) ?></span>
            <span class="tag tag-mood"><?= e($heroPalette['mood']) ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header reveal">
      <div>
        <span class="section-label">Featured</span>
        <h2>Curated Palettes</h2>
      </div>
      <a href="explore.php" class="btn btn-ghost">View all →</a>
    </div>
    <div class="palette-grid">
      <?php foreach ($featured as $p): 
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
          <div class="palette-actions">
            <a href="palette.php?slug=<?= e($p['slug']) ?>" class="btn btn-sm btn-secondary">View</a>
            <button class="btn-icon" data-copy="<?= e(implode(' ', $colors)) ?>" data-copy-label="Palette copied!" aria-label="Copy palette" title="Copy all">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
            </button>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="background:rgba(255,255,255,0.02);">
  <div class="container">
    <div class="section-header reveal">
      <div>
        <span class="section-label">Tools</span>
        <h2>Everything you need</h2>
      </div>
    </div>
    <div class="three-col">
      <a href="generator.php" class="card reveal" style="padding:var(--space-xl);display:block;">
        <div style="width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,#7B2CFF,#FF2E93);margin-bottom:var(--space-md);display:flex;align-items:center;justify-content:center;">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/></svg>
        </div>
        <h3 style="margin-bottom:0.5rem;">Color Generator</h3>
        <p class="text-secondary" style="font-size:0.9rem;">Generate harmonious palettes with complementary, analogous, triadic and more modes based on real color theory.</p>
      </a>
      <a href="gradient.php" class="card reveal" style="padding:var(--space-xl);display:block;">
        <div style="width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,#00E5FF,#7B2CFF);margin-bottom:var(--space-md);display:flex;align-items:center;justify-content:center;">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
        </div>
        <h3 style="margin-bottom:0.5rem;">Gradient Studio</h3>
        <p class="text-secondary" style="font-size:0.9rem;">Design linear and radial gradients with live preview, multiple stops, and one-click CSS export.</p>
      </a>
      <a href="contrast.php" class="card reveal" style="padding:var(--space-xl);display:block;">
        <div style="width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,#B8F28B,#00E5FF);margin-bottom:var(--space-md);display:flex;align-items:center;justify-content:center;">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0F0F12" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        </div>
        <h3 style="margin-bottom:0.5rem;">Contrast Checker</h3>
        <p class="text-secondary" style="font-size:0.9rem;">Verify WCAG AA and AAA compliance with live text preview and accurate contrast ratio calculations.</p>
      </a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header reveal">
      <div>
        <span class="section-label">Popular</span>
        <h2>Trending Combinations</h2>
      </div>
      <a href="explore.php?sort=popular" class="btn btn-ghost">See popular →</a>
    </div>
    <div class="palette-grid">
      <?php foreach (array_slice($popular, 0, 6) as $p): 
        $colors = array_column($p['colors'], 'hex');
        $colorsStr = implode(',', $colors);
      ?>
      <article class="card palette-card reveal">
        <div class="palette-swatches">
          <?php foreach ($colors as $c): ?>
            <div class="swatch" style="background:<?= e($c) ?>" data-copy="<?= e($c) ?>">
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
          <div class="palette-actions">
            <a href="palette.php?slug=<?= e($p['slug']) ?>" class="btn btn-sm btn-secondary">View</a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="background:rgba(255,255,255,0.02);">
  <div class="container">
    <div class="section-header reveal">
      <div>
        <span class="section-label">Categories</span>
        <h2>Browse by mood & style</h2>
      </div>
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:var(--space-sm);" class="reveal">
      <?php
      $catColors = [
        'Minimalist'=>'#C9C5BC','Pastel'=>'#FFADAD','Neon'=>'#7B2CFF','Nature'=>'#40916C',
        'Dark'=>'#2E2A68','Warm'=>'#FF6B6B','Cool'=>'#00B4D8','Luxury'=>'#C9A227',
        'Futuristic'=>'#00E5FF','Aesthetic'=>'#FF2E93','Earth Tones'=>'#A0522D','Vintage'=>'#D4A5A5'
      ];
      foreach ($catColors as $cat => $color):
      ?>
        <a href="explore.php?category=<?= urlencode($cat) ?>" class="btn btn-secondary" style="border-left:3px solid <?= e($color) ?>">
          <?= e($cat) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container" style="text-align:center;max-width:640px;margin:0 auto;" class="reveal">
    <span class="section-label">Get started</span>
    <h2 style="margin-bottom:var(--space-md);">No account. No friction.</h2>
    <p class="text-secondary" style="margin-bottom:var(--space-xl);">Discover, generate, and export palettes instantly. Start exploring colors in seconds.</p>
    <div class="hero-actions" style="justify-content:center;">
      <a href="explore.php" class="btn btn-primary">Explore Palettes</a>
      <a href="colors.php" class="btn btn-secondary">Browse Colors</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
