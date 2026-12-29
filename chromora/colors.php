<?php
require_once __DIR__ . '/includes/functions.php';

$search = trim($_GET['search'] ?? '');
$systemId = (int)($_GET['system'] ?? 0);
$categoryId = (int)($_GET['category'] ?? 0);
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 48;
$offset = ($page - 1) * $perPage;

$filters = array_filter([
    'search' => $search,
    'system_id' => $systemId ?: null,
    'category_id' => $categoryId ?: null
]);

$colors = getColors($filters, $perPage, $offset);
$systems = getColorSystems();
$categories = getColorCategories();

$pageTitle = 'Color Explorer — Chromora';
$pageDesc = 'Browse CSS named colors, Material Design, Tailwind, and more. Search, filter, and explore shades.';
include __DIR__ . '/includes/header.php';
?>

<div class="page-content">
  <div class="container">
    <div class="section-header">
      <div>
        <span class="section-label">Library</span>
        <h1>Color Explorer</h1>
        <p class="text-secondary" style="margin-top:0.5rem;">Named colors from CSS, Material, Tailwind, Flat UI, and curated collections. Any HEX supported via picker.</p>
      </div>
    </div>

    <div class="tool-panel" style="margin-bottom:var(--space-2xl);">
      <h3 style="margin-bottom:var(--space-md);">Custom color</h3>
      <div class="flex flex-wrap gap-md items-center">
        <input type="color" id="custom-picker" value="#7B2CFF" style="width:56px;height:40px;border:none;border-radius:8px;cursor:pointer;background:none;">
        <input type="text" id="custom-hex" class="form-input" value="#7B2CFF" maxlength="7" style="width:120px;font-family:var(--font-mono);">
        <button type="button" class="btn btn-secondary btn-sm" id="custom-copy-hex">Copy HEX</button>
        <button type="button" class="btn btn-secondary btn-sm" id="custom-copy-rgb">Copy RGB</button>
        <button type="button" class="btn btn-secondary btn-sm" id="custom-shades">Show shades</button>
        <button type="button" class="btn btn-secondary btn-sm" id="custom-comp">Complementary</button>
      </div>
      <div id="custom-details" style="margin-top:var(--space-md);font-size:0.9rem;color:var(--text-secondary);"></div>
      <div id="custom-shades-row" class="flex gap-sm flex-wrap" style="margin-top:var(--space-md);"></div>
    </div>

    <form method="get" class="filters-row">
      <input type="text" name="search" class="form-input" placeholder="Search by name or HEX..." value="<?= e($search) ?>" style="flex:1;min-width:200px;">
      <select name="system" class="form-select" style="min-width:160px;">
        <option value="">All systems</option>
        <?php foreach ($systems as $s): ?>
          <option value="<?= (int)$s['id'] ?>" <?= $systemId === (int)$s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="category" class="form-select" style="min-width:140px;">
        <option value="">All categories</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= $categoryId === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-primary btn-sm">Search</button>
      <?php if ($search || $systemId || $categoryId): ?>
        <a href="colors.php" class="btn btn-ghost btn-sm">Clear</a>
      <?php endif; ?>
    </form>

    <?php if (empty($colors)): ?>
      <div style="text-align:center;padding:var(--space-3xl);color:var(--text-secondary);">
        <p>No colors found. Try a different search or clear filters.</p>
        </div>
    <?php else: ?>
      <div class="color-grid">
        <?php foreach ($colors as $c): ?>
          <div class="color-swatch-card" data-hex="<?= e($c['hex']) ?>" data-name="<?= e($c['name']) ?>" title="<?= e($c['name']) ?>">
            <div class="swatch-preview" style="background:<?= e($c['hex']) ?>"></div>
            <div class="swatch-info">
              <div class="swatch-name"><?= e($c['name']) ?></div>
              <div class="swatch-hex"><?= e($c['hex']) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <nav style="display:flex;justify-content:center;gap:var(--space-sm);margin-top:var(--space-2xl);">
        <?php if ($page > 1): ?>
          <a href="?<?= http_build_query(array_filter(['search'=>$search,'system'=>$systemId?:null,'category'=>$categoryId?:null,'page'=>$page-1])) ?>" class="btn btn-secondary btn-sm">← Prev</a>
        <?php endif; ?>
        <span class="text-secondary" style="padding:0.5rem;">Page <?= $page ?></span>
        <?php if (count($colors) >= $perPage): ?>
          <a href="?<?= http_build_query(array_filter(['search'=>$search,'system'=>$systemId?:null,'category'=>$categoryId?:null,'page'=>$page+1])) ?>" class="btn btn-secondary btn-sm">Next →</a>
        <?php endif; ?>
      </nav>
    <?php endif; ?>
  </div>
</div>

<div id="color-modal" style="display:none;position:fixed;inset:0;z-index:2000;background:rgba(0,0,0,0.7);align-items:center;justify-content:center;padding:var(--space-lg);">
  <div class="tool-panel" style="max-width:420px;width:100%;position:relative;">
    <button type="button" id="modal-close" style="position:absolute;top:12px;right:16px;font-size:1.5rem;color:var(--text-muted);">&times;</button>
    <div id="modal-swatch" style="height:120px;border-radius:var(--radius-md);margin-bottom:var(--space-md);"></div>
    <h3 id="modal-name" style="margin-bottom:0.5rem;"></h3>
    <div id="modal-values" style="font-size:0.9rem;line-height:1.8;color:var(--text-secondary);"></div>
    <div class="flex gap-sm flex-wrap" style="margin-top:var(--space-md);">
      <button class="btn btn-sm btn-secondary" id="modal-copy-hex">Copy HEX</button>
      <button class="btn btn-sm btn-secondary" id="modal-copy-rgb">Copy RGB</button>
      <button class="btn btn-sm btn-secondary" id="modal-copy-hsl">Copy HSL</button>
    </div>
  </div>
</div>

<script>
(function() {
  const picker = document.getElementById('custom-picker');
  const hexInput = document.getElementById('custom-hex');
  const details = document.getElementById('custom-details');
  const shadesRow = document.getElementById('custom-shades-row');
  let currentHex = '#7B2CFF';

  function updateCustom() {
    if (!Chromora.isValidHex(hexInput.value)) return;
    currentHex = Chromora.normalizeHex(hexInput.value);
    hexInput.value = currentHex;
    picker.value = currentHex;
    const rgb = Chromora.hexToRgb(currentHex);
    const hsl = Chromora.rgbToHsl(...rgb);
    details.innerHTML = 'RGB: ' + rgb.join(', ') + ' · HSL: ' + hsl[0] + ', ' + hsl[1] + '%, ' + hsl[2] + '%';
  }

  picker.addEventListener('input', () => { hexInput.value = picker.value.toUpperCase(); updateCustom(); });
  hexInput.addEventListener('change', updateCustom);
  document.getElementById('custom-copy-hex').addEventListener('click', () => Chromora.copy(currentHex, 'HEX copied'));
  document.getElementById('custom-copy-rgb').addEventListener('click', () => {
    Chromora.copy('rgb(' + Chromora.hexToRgb(currentHex).join(', ') + ')', 'RGB copied');
  });
  document.getElementById('custom-shades').addEventListener('click', () => {
    const hsl = Chromora.rgbToHsl(...Chromora.hexToRgb(currentHex));
    let html = '';
    for (let i = 0; i < 7; i++) {
      const l = 15 + i * 12;
      const h = Chromora.rgbToHex(...Chromora.hslToRgb(hsl[0], hsl[1], l));
      html += '<div style="width:48px;height:48px;border-radius:8px;background:' + h + ';cursor:pointer;border:1px solid rgba(255,255,255,0.1);" data-copy="' + h + '" data-copy-label="' + h + '" title="' + h + '"></div>';
    }
    shadesRow.innerHTML = html;
  });
  document.getElementById('custom-comp').addEventListener('click', () => {
    const hsl = Chromora.rgbToHsl(...Chromora.hexToRgb(currentHex));
    const comp = Chromora.rgbToHex(...Chromora.hslToRgb((hsl[0] + 180) % 360, hsl[1], hsl[2]));
    shadesRow.innerHTML = '<div style="width:64px;height:48px;border-radius:8px;background:' + currentHex + ';"></div><div style="width:64px;height:48px;border-radius:8px;background:' + comp + ';cursor:pointer;" data-copy="' + comp + '" data-copy-label="Copied ' + comp + '"></div>';
  });
  updateCustom();

  const modal = document.getElementById('color-modal');
  let modalHex = '';
  document.querySelectorAll('.color-swatch-card').forEach(card => {
    card.addEventListener('click', () => {
      modalHex = card.dataset.hex;
      const rgb = Chromora.hexToRgb(modalHex);
      const hsl = Chromora.rgbToHsl(...rgb);
      document.getElementById('modal-swatch').style.background = modalHex;
      document.getElementById('modal-name').textContent = card.dataset.name;
      document.getElementById('modal-values').innerHTML = '<div>HEX: ' + modalHex + '</div><div>RGB: ' + rgb.join(', ') + '</div><div>HSL: ' + hsl[0] + ', ' + hsl[1] + '%, ' + hsl[2] + '%</div>';
      modal.style.display = 'flex';
    });
  });
  document.getElementById('modal-close').addEventListener('click', () => { modal.style.display = 'none'; });
  modal.addEventListener('click', e => { if (e.target === modal) modal.style.display = 'none'; });
  document.getElementById('modal-copy-hex').addEventListener('click', () => Chromora.copy(modalHex, 'HEX copied'));
  document.getElementById('modal-copy-rgb').addEventListener('click', () => Chromora.copy('rgb(' + Chromora.hexToRgb(modalHex).join(', ') + ')', 'RGB copied'));
  document.getElementById('modal-copy-hsl').addEventListener('click', () => {
    const hsl = Chromora.rgbToHsl(...Chromora.hexToRgb(modalHex));
    Chromora.copy('hsl(' + hsl[0] + ', ' + hsl[1] + '%, ' + hsl[2] + '%)', 'HSL copied');
  });
})();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
