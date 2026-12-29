<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Gradient Studio — Chromora';
$pageDesc = 'Create linear and radial gradients with live preview and CSS export.';
include __DIR__ . '/includes/header.php';
?>

<div class="page-content">
  <div class="container">
    <div class="section-header">
      <div>
        <span class="section-label">Studio</span>
        <h1>Gradient Studio</h1>
        <p class="text-secondary" style="margin-top:0.5rem;">Design gradients with multiple stops and export CSS instantly.</p>
      </div>
    </div>

    <div class="two-col">
      <div>
        <div class="gradient-preview" id="gradient-preview"></div>
        <div class="code-block" id="css-output">
          <button class="btn btn-sm btn-secondary copy-code-btn" id="copy-css">Copy</button>
          <pre id="css-code" style="margin:0;white-space:pre-wrap;"></pre>
        </div>
      </div>

      <div class="tool-panel">
        <div class="form-group">
          <label class="form-label">Type</label>
          <div class="flex gap-sm">
            <button type="button" class="harmony-btn active" data-type="linear" id="type-linear">Linear</button>
            <button type="button" class="harmony-btn" data-type="radial" id="type-radial">Radial</button>
          </div>
        </div>

        <div class="form-group" id="angle-group">
          <label class="form-label">Angle: <span id="angle-val">135</span>°</label>
          <input type="range" id="angle" min="0" max="360" value="135" style="width:100%;">
        </div>

        <div class="form-group">
          <label class="form-label">Color stops</label>
          <div class="gradient-stops" id="stops-list"></div>
          <button type="button" class="btn btn-sm btn-secondary" id="add-stop">+ Add stop</button>
        </div>

        <div class="form-group">
          <label class="form-label">Presets</label>
          <div class="flex flex-wrap gap-sm" id="presets">
            <button type="button" class="btn btn-sm btn-secondary" data-preset="sunset">Sunset</button>
            <button type="button" class="btn btn-sm btn-secondary" data-preset="ocean">Ocean</button>
            <button type="button" class="btn btn-sm btn-secondary" data-preset="neon">Neon</button>
            <button type="button" class="btn btn-sm btn-secondary" data-preset="forest">Forest</button>
            <button type="button" class="btn btn-sm btn-secondary" data-preset="midnight">Midnight</button>
            <button type="button" class="btn btn-sm btn-secondary" data-preset="candy">Candy</button>
          </div>
        </div>

        <div class="flex gap-sm">
          <button type="button" class="btn btn-primary" id="save-gradient">Save gradient</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  let type = 'linear';
  let angle = 135;
  let stops = [
    { color: '#FF6B6B', pos: 0 },
    { color: '#A78BFA', pos: 100 }
  ];

  const preview = document.getElementById('gradient-preview');
  const cssCode = document.getElementById('css-code');
  const stopsList = document.getElementById('stops-list');
  const angleInput = document.getElementById('angle');
  const angleVal = document.getElementById('angle-val');
  const angleGroup = document.getElementById('angle-group');

  const presets = {
    sunset: [{ color: '#FF6B6B', pos: 0 }, { color: '#FFB26B', pos: 50 }, { color: '#FFF1A8', pos: 100 }],
    ocean: [{ color: '#03045E', pos: 0 }, { color: '#0077B6', pos: 40 }, { color: '#00B4D8', pos: 70 }, { color: '#CAF0F8', pos: 100 }],
    neon: [{ color: '#0B0F1A', pos: 0 }, { color: '#7B2CFF', pos: 40 }, { color: '#00E5FF', pos: 70 }, { color: '#FF2E93', pos: 100 }],
    forest: [{ color: '#1B4332', pos: 0 }, { color: '#40916C', pos: 50 }, { color: '#D8F3DC', pos: 100 }],
    midnight: [{ color: '#171738', pos: 0 }, { color: '#5D54A4', pos: 50 }, { color: '#E8DDFE', pos: 100 }],
    candy: [{ color: '#FFADAD', pos: 0 }, { color: '#FFD6A5', pos: 25 }, { color: '#FDFFB6', pos: 50 }, { color: '#CAFFBF', pos: 75 }, { color: '#A0C4FF', pos: 100 }]
  };

  function buildCSS() {
    const sorted = [...stops].sort((a, b) => a.pos - b.pos);
    const parts = sorted.map(s => `${s.color} ${s.pos}%`).join(', ');
    if (type === 'linear') {
      return `background: linear-gradient(${angle}deg, ${parts});`;
    }
    return `background: radial-gradient(circle, ${parts});`;
  }

  function update() {
    const css = buildCSS();
    preview.style.cssText = css + ' width:100%; height:280px; border-radius:var(--radius-lg); border:1px solid var(--border-subtle);';
    cssCode.textContent = css;
    renderStops();
  }

  function renderStops() {
    stopsList.innerHTML = stops.map((s, i) => `
      <div class="stop-item">
        <input type="color" value="${s.color}" data-idx="${i}" data-field="color" style="width:36px;height:28px;border:none;border-radius:4px;cursor:pointer;background:none;">
        <input type="text" value="${s.color}" data-idx="${i}" data-field="hex" maxlength="7" style="width:80px;padding:0.3rem;background:var(--muted-surface);border:1px solid var(--border-subtle);border-radius:4px;color:inherit;font-family:var(--font-mono);font-size:0.8rem;">
        <input type="number" value="${s.pos}" min="0" max="100" data-idx="${i}" data-field="pos" style="width:56px;padding:0.3rem;background:var(--muted-surface);border:1px solid var(--border-subtle);border-radius:4px;color:inherit;">
        <span style="font-size:0.75rem;color:var(--text-muted);">%</span>
        ${stops.length > 2 ? `<button type="button" data-remove="${i}" style="color:var(--coral-orange);font-size:1.1rem;padding:0 4px;">×</button>` : ''}
      </div>
    `).join('');
  }

  stopsList.addEventListener('input', e => {
    const t = e.target;
    const i = +t.dataset.idx;
    if (t.dataset.field === 'color') {
      stops[i].color = t.value.toUpperCase();
      update();
    } else if (t.dataset.field === 'hex') {
      if (Chromora.isValidHex(t.value)) {
        stops[i].color = Chromora.normalizeHex(t.value);
        update();
      }
    } else if (t.dataset.field === 'pos') {
      stops[i].pos = Math.max(0, Math.min(100, +t.value || 0));
      update();
    }
  });

  stopsList.addEventListener('click', e => {
    const btn = e.target.closest('[data-remove]');
    if (btn && stops.length > 2) {
      stops.splice(+btn.dataset.remove, 1);
      update();
    }
  });

  document.getElementById('add-stop').addEventListener('click', () => {
    if (stops.length >= 6) return;
    stops.push({ color: Chromora.randomHex(), pos: 50 });
    update();
  });

  angleInput.addEventListener('input', () => {
    angle = +angleInput.value;
    angleVal.textContent = angle;
    update();
  });

  document.getElementById('type-linear').addEventListener('click', () => {
    type = 'linear';
    document.getElementById('type-linear').classList.add('active');
    document.getElementById('type-radial').classList.remove('active');
    angleGroup.style.display = '';
    update();
  });

  document.getElementById('type-radial').addEventListener('click', () => {
    type = 'radial';
    document.getElementById('type-radial').classList.add('active');
    document.getElementById('type-linear').classList.remove('active');
    angleGroup.style.display = 'none';
    update();
  });

  document.querySelectorAll('[data-preset]').forEach(btn => {
    btn.addEventListener('click', () => {
      stops = JSON.parse(JSON.stringify(presets[btn.dataset.preset]));
      update();
    });
  });

  document.getElementById('copy-css').addEventListener('click', () => {
    Chromora.copy(buildCSS(), 'CSS copied!');
  });

  document.getElementById('save-gradient').addEventListener('click', () => {
    Chromora.saveGradient({ type, angle, stops, css: buildCSS() });
  });

  update();
})();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
