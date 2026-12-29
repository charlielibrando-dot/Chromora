<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="index.php" class="logo">
          <span class="logo-mark">C</span>
          <span>Chromora</span>
        </a>
        <p>Explore colors. Create combinations. Build experiences. A professional color discovery platform for designers and developers.</p>
      </div>
      <div class="footer-col">
        <h4>Explore</h4>
        <a href="explore.php">Palettes</a>
        <a href="colors.php">Color Library</a>
        <a href="generator.php">Generator</a>
        <a href="gradient.php">Gradient Studio</a>
      </div>
      <div class="footer-col">
        <h4>Tools</h4>
        <a href="contrast.php">Contrast Checker</a>
        <a href="export.php">CSS Export</a>
      </div>
      <div class="footer-col">
        <h4>Categories</h4>
        <a href="explore.php?category=Neon">Neon</a>
        <a href="explore.php?category=Pastel">Pastel</a>
        <a href="explore.php?category=Dark">Dark</a>
        <a href="explore.php?category=Nature">Nature</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> Chromora. Built for creative professionals.</span>
      <span>No account required</span>
    </div>
  </div>
</footer>
<div class="toast-container" aria-live="polite"></div>
<?php if (!empty($pageScripts)): ?>
  <?php foreach ((array)$pageScripts as $script): ?>
    <script src="<?= e($script) ?>"></script>
  <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
