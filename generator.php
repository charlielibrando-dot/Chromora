<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Color Generator — Chromora';
$pageDesc = 'Generate harmonious color palettes using complementary, analogous, triadic, and more color theory modes.';
include __DIR__ . '/includes/header.php';
?>

<div class="page-content">
  <div class="container">
    <div class="section-header">
      <div>
        <span class="section-label">Create</span>
        <h1>Color Generator</h1>
        <p class="text-secondary" style="margin-top:0.5rem;">Generate harmonious five-color palettes based on real color theory.</p>
      </div>
    </div>

    <div class="two-col">
      <div class="tool-panel">
        <div class="form-group">
          <label class="form-label">Base color</label>
          <div class="flex gap-sm items-center">
            <input type="color" id="base-color" value="#7B2CFF" style="width:56px;height:40px;border:none;border-radius:8px;cursor:pointer;background:none;">
            <input type="text" id="base-hex" class="form-input" value="#7B2CFF" maxlength="7" style="width:120px;font-family:var(--font-mono);">
            <button type="button" class="btn btn-secondary btn-sm" id="random-base">Random</button>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Harmony mode</label>
          <div class="harmony-modes" id="harmony-modes">
            <button type="button" class="harmony-btn active" data-mode="analogous">Analogous</button>
            <button type="button" class="harmony-btn" data-mode="complementary">Complementary</button>
            <button type="button" class="harmony-btn" data-mode="triadic">Triadic</button>
            <button type="button" class="harmony-btn" data-mode="split-complementary">Split Comp.</button>
            <button type="button" class="harmony-btn" data-mode="monochromatic">Monochromatic</button>
            <button type="button" class="harmony-btn" data-mode="tetradic">Tetradic</button>
          </div>
        </div>

        <div class="flex gap-sm flex-wrap">
          <button type="button" class="btn btn-primary" id="generate-btn">Generate</button>
          <button type="button" class="btn btn-secondary" id="regen-unlocked">Regenerate unlocked</button>
        </div>
      </div>

      <div>
        <div class="generator-swatches" id="gen-swatches">
          <!-- filled by JS -->
        </div>
        <div class="flex gap-sm flex-wrap mt-lg">
          <button type="button" class="btn btn-secondary" id="copy-all">Copy all HEX</button>
          <a href="export.php" class="btn btn-ghost" id="export-link">Export CSS →</a>
        </div>
      </div>
    </div>

    <div class="tool-panel mt-lg" style="margin-top:var(--space-2xl);">
      <h3 style="margin-bottom:var(--space-md);">How it works</h3>
      <p class="text-secondary" style="font-size:0.9rem;line-height:1.7;">
        Select a base color and harmony mode. Chromora calculates HSL relationships to produce balanced combinations.
        Lock any swatch to keep it while regenerating the rest. All generation runs client-side using color theory — no random unrelated colors.
      </p>
    </div>
  </div>
</div>

<script>
(function() {
  let mode = 'analogous';
  let colors = [];
  let locked = [false, false, false, false, false];

  const baseColor = document.getElementById('base-color');
  const baseHex = document.getElementById('base-hex');
  const swatchesEl = document.getElementById('gen-swatches');

  function syncBase(fromPicker) {
    if (fromPicker) {
      baseHex.value = baseColor.value.toUpperCase();
    } else {
      let v = baseHex.value.trim();
      if (Chromora.isValidHex(v)) {
        v = Chromora.normalizeHex(v);
        baseHex.value = v;
        baseColor.value = v;
      }
    }
  }

  function render() {
    swatchesEl.innerHTML = colors.map((c, i) => `
      <div class="generator-swatch${locked[i] ? ' locked' : ''}" style="background:${c}" data-idx="${i}">
        <button type="button" class="lock-btn" data-lock="${i}" title="${locked[i] ? 'Unlock' : 'Lock'}">${locked[i] ? '🔒' : '🔓'}</button>
        <span class="hex-label" data-copy="${c}" data-copy-label="Copied ${c}">${c}</span>
      </div>
    `).join('');
  }

  function generate() {
    const base = Chromora.normalizeHex(baseHex.value);
    const newColors = Chromora.generateHarmony(base, mode);
    colors = colors.length ? colors.map((c, i) => locked[i] ? c : newColors[i]) : newColors;
    if (!colors.length || colors.every((_, i) => !locked[i])) {
      colors = newColors;
    } else {
      // fill unlocked only
      newColors.forEach((c, i) => { if (!locked[i]) colors[i] = c; });
    }
    render();
  }

  baseColor.addEventListener('input', () => { syncBase(true); });
  baseHex.addEventListener('change', () => { syncBase(false); });
  baseHex.addEventListener('keydown', e => { if (e.key === 'Enter') { syncBase(false); generate(); } });

  document.getElementById('random-base').addEventListener('click', () => {
    const r = Chromora.randomHex();
    baseColor.value = r;
    baseHex.value = r;
    locked = [false,false,false,false,false];
    generate();
  });

  document.querySelectorAll('.harmony-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.harmony-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      mode = btn.dataset.mode;
      generate();
    });
  });

  document.getElementById('generate-btn').addEventListener('click', generate);
  document.getElementById('regen-unlocked').addEventListener('click', generate);

  swatchesEl.addEventListener('click', e => {
    const lockBtn = e.target.closest('[data-lock]');
    if (lockBtn) {
      const i = +lockBtn.dataset.lock;
      locked[i] = !locked[i];
      render();
      return;
    }
  });

  document.getElementById('copy-all').addEventListener('click', () => {
    Chromora.copy(colors.join(' '), 'Palette copied!');
  });

  // Initial
  generate();
})();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
