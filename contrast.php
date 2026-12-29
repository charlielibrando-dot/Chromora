<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Contrast Checker — Chromora';
$pageDesc = 'Check WCAG AA and AAA contrast ratios for accessible color combinations.';
include __DIR__ . '/includes/header.php';
?>

<div class="page-content">
  <div class="container">
    <div class="section-header">
      <div>
        <span class="section-label">Accessibility</span>
        <h1>Contrast Checker</h1>
        <p class="text-secondary" style="margin-top:0.5rem;">Verify WCAG compliance with live preview and accurate contrast calculations.</p>
      </div>
    </div>

    <div class="two-col">
      <div class="tool-panel">
        <div class="form-group">
          <label class="form-label">Foreground (text)</label>
          <div class="flex gap-sm items-center">
            <input type="color" id="fg-color" value="#F8F7F4" style="width:56px;height:40px;border:none;border-radius:8px;cursor:pointer;background:none;">
            <input type="text" id="fg-hex" class="form-input" value="#F8F7F4" maxlength="7" style="width:120px;font-family:var(--font-mono);">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Background</label>
          <div class="flex gap-sm items-center">
            <input type="color" id="bg-color" value="#0F0F12" style="width:56px;height:40px;border:none;border-radius:8px;cursor:pointer;background:none;">
            <input type="text" id="bg-hex" class="form-input" value="#0F0F12" maxlength="7" style="width:120px;font-family:var(--font-mono);">
          </div>
        </div>
        <div class="flex gap-sm">
          <button type="button" class="btn btn-secondary btn-sm" id="swap-colors">Swap</button>
          <button type="button" class="btn btn-secondary btn-sm" id="random-pair">Random pair</button>
        </div>
      </div>

      <div>
        <div class="contrast-preview" id="preview">
          <div class="contrast-ratio" id="ratio-display">21</div>
          <div style="font-size:1.25rem;font-weight:600;" id="sample-normal">Normal text sample — The quick brown fox</div>
          <div style="font-size:1.5rem;font-weight:700;" id="sample-large">Large text sample</div>
        </div>
        <div class="wcag-badges" id="wcag-badges"></div>
        <div class="tool-panel" style="margin-top:var(--space-lg);">
          <h3 style="margin-bottom:0.5rem;">Recommendations</h3>
          <p class="text-secondary" id="recommendation" style="font-size:0.9rem;"></p>
        </div>
      </div>
    </div>

    <div class="tool-panel" style="margin-top:var(--space-2xl);">
      <h3 style="margin-bottom:var(--space-md);">WCAG guidelines</h3>
      <div class="three-col" style="font-size:0.9rem;">
        <div>
          <strong>AA Normal</strong>
          <p class="text-secondary">Minimum 4.5:1 for body text</p>
        </div>
        <div>
          <strong>AA Large</strong>
          <p class="text-secondary">Minimum 3:1 for text ≥18pt or ≥14pt bold</p>
        </div>
        <div>
          <strong>AAA</strong>
          <p class="text-secondary">7:1 normal · 4.5:1 large for enhanced contrast</p>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  const fgColor = document.getElementById('fg-color');
  const fgHex = document.getElementById('fg-hex');
  const bgColor = document.getElementById('bg-color');
  const bgHex = document.getElementById('bg-hex');
  const preview = document.getElementById('preview');
  const ratioDisplay = document.getElementById('ratio-display');
  const badges = document.getElementById('wcag-badges');
  const recommendation = document.getElementById('recommendation');

  function sync(fromPicker, which) {
    if (which === 'fg') {
      if (fromPicker) fgHex.value = fgColor.value.toUpperCase();
      else if (Chromora.isValidHex(fgHex.value)) {
        fgHex.value = Chromora.normalizeHex(fgHex.value);
        fgColor.value = fgHex.value;
      }
    } else {
      if (fromPicker) bgHex.value = bgColor.value.toUpperCase();
      else if (Chromora.isValidHex(bgHex.value)) {
        bgHex.value = Chromora.normalizeHex(bgHex.value);
        bgColor.value = bgHex.value;
      }
    }
    update();
  }

  function update() {
    const fg = Chromora.normalizeHex(fgHex.value);
    const bg = Chromora.normalizeHex(bgHex.value);
    const ratio = Chromora.contrastRatio(fg, bg);

    preview.style.background = bg;
    preview.style.color = fg;
    ratioDisplay.textContent = ratio.toFixed(2);

    const aaNormal = ratio >= 4.5;
    const aaLarge = ratio >= 3;
    const aaaNormal = ratio >= 7;
    const aaaLarge = ratio >= 4.5;

    badges.innerHTML = `
      <span class="wcag-badge ${aaNormal ? 'wcag-pass' : 'wcag-fail'}">AA Normal ${aaNormal ? '✓' : '✗'}</span>
      <span class="wcag-badge ${aaLarge ? 'wcag-pass' : 'wcag-fail'}">AA Large ${aaLarge ? '✓' : '✗'}</span>
      <span class="wcag-badge ${aaaNormal ? 'wcag-pass' : 'wcag-fail'}">AAA Normal ${aaaNormal ? '✓' : '✗'}</span>
      <span class="wcag-badge ${aaaLarge ? 'wcag-pass' : 'wcag-fail'}">AAA Large ${aaaLarge ? '✓' : '✗'}</span>
    `;

    if (aaaNormal) {
      recommendation.textContent = 'Excellent contrast. Passes all WCAG levels including AAA for normal text.';
    } else if (aaNormal) {
      recommendation.textContent = 'Good contrast for body text (AA). Consider increasing contrast for AAA compliance.';
    } else if (aaLarge) {
      recommendation.textContent = 'Suitable for large text only (AA Large). Increase contrast for body text readability.';
    } else {
      recommendation.textContent = 'Insufficient contrast. Adjust colors to reach at least 4.5:1 for normal text or 3:1 for large text.';
    }
  }

  fgColor.addEventListener('input', () => sync(true, 'fg'));
  bgColor.addEventListener('input', () => sync(true, 'bg'));
  fgHex.addEventListener('change', () => sync(false, 'fg'));
  bgHex.addEventListener('change', () => sync(false, 'bg'));

  document.getElementById('swap-colors').addEventListener('click', () => {
    const t = fgHex.value;
    fgHex.value = bgHex.value;
    bgHex.value = t;
    fgColor.value = fgHex.value;
    bgColor.value = bgHex.value;
    update();
  });

  document.getElementById('random-pair').addEventListener('click', () => {
    fgHex.value = Chromora.randomHex();
    bgHex.value = Chromora.randomHex();
    fgColor.value = fgHex.value;
    bgColor.value = bgHex.value;
    update();
  });

  update();
})();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
