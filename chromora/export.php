<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'CSS Export — Chromora';
$pageDesc = 'Export colors and palettes as CSS variables, SCSS, JSON, or Tailwind config.';
include __DIR__ . '/includes/header.php';
?>

<div class="page-content">
  <div class="container">
    <div class="section-header">
      <div>
        <span class="section-label">Export</span>
        <h1>CSS Export Tool</h1>
        <p class="text-secondary" style="margin-top:0.5rem;">Convert colors into CSS variables, SCSS, JSON, or Tailwind configuration.</p>
      </div>
    </div>

    <div class="two-col">
      <div class="tool-panel">
        <div class="form-group">
          <label class="form-label">Colors (one HEX per line or space-separated)</label>
          <textarea id="export-colors" class="form-input" rows="6" style="font-family:var(--font-mono);resize:vertical;" placeholder="#FF6B6B&#10;#A78BFA&#10;#B8F28B&#10;#151515&#10;#FFFFFF">#FF6B6B
#A78BFA
#B8F28B
#151515
#FFFFFF</textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Variable names (optional, one per line)</label>
          <textarea id="export-names" class="form-input" rows="6" style="font-family:var(--font-mono);resize:vertical;" placeholder="primary&#10;secondary&#10;accent&#10;background&#10;surface">primary
secondary
accent
background
surface</textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Format</label>
          <div class="harmony-modes" id="format-btns">
            <button type="button" class="harmony-btn active" data-format="css">CSS</button>
            <button type="button" class="harmony-btn" data-format="scss">SCSS</button>
            <button type="button" class="harmony-btn" data-format="json">JSON</button>
            <button type="button" class="harmony-btn" data-format="tailwind">Tailwind</button>
          </div>
        </div>
        <div class="flex gap-sm">
          <button type="button" class="btn btn-primary" id="generate-export">Generate</button>
        </div>
      </div>

      <div>
        <div class="code-block" style="min-height:280px;">
          <button class="btn btn-sm btn-secondary copy-code-btn" id="copy-export">Copy</button>
          <pre id="export-output" style="margin:0;white-space:pre-wrap;">:root {
  --primary: #FF6B6B;
  --secondary: #A78BFA;
  --accent: #B8F28B;
  --background: #151515;
  --surface: #FFFFFF;
}</pre>
        </div>
        <button type="button" class="btn btn-secondary btn-sm" style="margin-top:var(--space-md);" id="download-export">Download file</button>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  let format = 'css';
  const colorsEl = document.getElementById('export-colors');
  const namesEl = document.getElementById('export-names');
  const output = document.getElementById('export-output');

  function parseColors() {
    return colorsEl.value.split(/[\s,]+/).map(s => s.trim()).filter(s => Chromora.isValidHex(s)).map(s => Chromora.normalizeHex(s));
  }

  function parseNames() {
    return namesEl.value.split('\n').map(s => s.trim()).filter(Boolean);
  }

  function generate() {
    const colors = parseColors();
    const names = parseNames();
    if (!colors.length) {
      output.textContent = '/* Add valid HEX colors */';
      return;
    }
    let result = '';
    switch (format) {
      case 'scss': result = Chromora.exportSCSS(colors, names); break;
      case 'json': result = Chromora.exportJSON(colors, names); break;
      case 'tailwind': result = Chromora.exportTailwind(colors, names); break;
      default: result = Chromora.exportCSS(colors, names);
    }
    output.textContent = result;
  }

  document.querySelectorAll('#format-btns .harmony-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('#format-btns .harmony-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      format = btn.dataset.format;
      generate();
    });
  });

  document.getElementById('generate-export').addEventListener('click', generate);
  document.getElementById('copy-export').addEventListener('click', () => Chromora.copy(output.textContent, 'Code copied!'));

  document.getElementById('download-export').addEventListener('click', () => {
    const ext = { css: 'css', scss: 'scss', json: 'json', tailwind: 'js' }[format] || 'txt';
    const blob = new Blob([output.textContent], { type: 'text/plain' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'chromora-export.' + ext;
    a.click();
    URL.revokeObjectURL(a.href);
  });

  generate();
})();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
