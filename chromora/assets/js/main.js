/**
 * Chromora — Core JavaScript
 */

const Chromora = {
  // localStorage keys
  KEYS: {
    gradients: 'chromora_gradients',
    recent: 'chromora_recent',
    customPalettes: 'chromora_custom_palettes',
    preferences: 'chromora_preferences'
  },

  // ---- Storage helpers ----
  get(key, fallback = []) {
    try {
      const raw = localStorage.getItem(key);
      return raw ? JSON.parse(raw) : fallback;
    } catch {
      return fallback;
    }
  },

  set(key, value) {
    try {
      localStorage.setItem(key, JSON.stringify(value));
    } catch (e) {
      console.warn('localStorage write failed', e);
    }
  },

  // ---- Gradients ----
  saveGradient(gradient) {
    let grads = this.get(this.KEYS.gradients, []);
    grads.unshift({ ...gradient, savedAt: Date.now() });
    if (grads.length > 50) grads = grads.slice(0, 50);
    this.set(this.KEYS.gradients, grads);
    this.toast('Gradient saved');
  },

  getGradients() {
    return this.get(this.KEYS.gradients, []);
  },

  // ---- Recent ----
  addRecent(palette) {
    let recent = this.get(this.KEYS.recent, []);
    recent = recent.filter(p => p.slug !== palette.slug);
    recent.unshift({ slug: palette.slug, name: palette.name, colors: palette.colors });
    if (recent.length > 20) recent = recent.slice(0, 20);
    this.set(this.KEYS.recent, recent);
  },

  // ---- Copy ----
  async copy(text, label = 'Copied!') {
    try {
      await navigator.clipboard.writeText(text);
      this.toast(label);
      return true;
    } catch {
      // Fallback
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.style.position = 'fixed';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
      ta.select();
      document.execCommand('copy');
      document.body.removeChild(ta);
      this.toast(label);
      return true;
    }
  },

  // ---- Toast ----
  toast(message, type = 'success') {
    let container = document.querySelector('.toast-container');
    if (!container) {
      container = document.createElement('div');
      container.className = 'toast-container';
      document.body.appendChild(container);
    }
    const el = document.createElement('div');
    el.className = `toast ${type}`;
    el.textContent = message;
    container.appendChild(el);
    setTimeout(() => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(8px)';
      el.style.transition = 'all 0.25s ease';
      setTimeout(() => el.remove(), 250);
    }, 2500);
  },

  // ---- Color utils (client-side) ----
  normalizeHex(hex) {
    hex = (hex || '').replace('#', '').trim();
    if (hex.length === 3) {
      hex = hex[0] + hex[0] + hex[1] + hex[1] + hex[2] + hex[2];
    }
    return '#' + hex.toUpperCase();
  },

  isValidHex(hex) {
    return /^#?([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/.test(hex);
  },

  hexToRgb(hex) {
    hex = this.normalizeHex(hex).slice(1);
    return [
      parseInt(hex.slice(0, 2), 16),
      parseInt(hex.slice(2, 4), 16),
      parseInt(hex.slice(4, 6), 16)
    ];
  },

  rgbToHex(r, g, b) {
    return '#' + [r, g, b].map(c => {
      const h = Math.max(0, Math.min(255, Math.round(c))).toString(16);
      return h.length === 1 ? '0' + h : h;
    }).join('').toUpperCase();
  },

  rgbToHsl(r, g, b) {
    r /= 255; g /= 255; b /= 255;
    const max = Math.max(r, g, b), min = Math.min(r, g, b);
    let h, s, l = (max + min) / 2;
    if (max === min) {
      h = s = 0;
    } else {
      const d = max - min;
      s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
      switch (max) {
        case r: h = ((g - b) / d + (g < b ? 6 : 0)) / 6; break;
        case g: h = ((b - r) / d + 2) / 6; break;
        default: h = ((r - g) / d + 4) / 6; break;
      }
    }
    return [Math.round(h * 360), Math.round(s * 100), Math.round(l * 100)];
  },

  hslToRgb(h, s, l) {
    h = ((h % 360) + 360) % 360 / 360;
    s /= 100; l /= 100;
    let r, g, b;
    if (s === 0) {
      r = g = b = l;
    } else {
      const hue2rgb = (p, q, t) => {
        if (t < 0) t += 1;
        if (t > 1) t -= 1;
        if (t < 1/6) return p + (q - p) * 6 * t;
        if (t < 1/2) return q;
        if (t < 2/3) return p + (q - p) * (2/3 - t) * 6;
        return p;
      };
      const q = l < 0.5 ? l * (1 + s) : l + s - l * s;
      const p = 2 * l - q;
      r = hue2rgb(p, q, h + 1/3);
      g = hue2rgb(p, q, h);
      b = hue2rgb(p, q, h - 1/3);
    }
    return [Math.round(r * 255), Math.round(g * 255), Math.round(b * 255)];
  },

  relativeLuminance(rgb) {
    const [r, g, b] = rgb.map(c => {
      c = c / 255;
      return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
    });
    return 0.2126 * r + 0.7152 * g + 0.0722 * b;
  },

  contrastRatio(hex1, hex2) {
    const l1 = this.relativeLuminance(this.hexToRgb(hex1));
    const l2 = this.relativeLuminance(this.hexToRgb(hex2));
    const lighter = Math.max(l1, l2);
    const darker = Math.min(l1, l2);
    return Math.round(((lighter + 0.05) / (darker + 0.05)) * 100) / 100;
  },

  // Harmony generators
  generateHarmony(baseHex, mode) {
    const hsl = this.rgbToHsl(...this.hexToRgb(baseHex));
    const toHex = (h, s, l) => this.rgbToHex(...this.hslToRgb(h, s, l));
    const clamp = (v, min, max) => Math.max(min, Math.min(max, v));

    switch (mode) {
      case 'complementary': {
        const c = [(hsl[0] + 180) % 360, hsl[1], hsl[2]];
        return [
          toHex(hsl[0], hsl[1], clamp(hsl[2] - 20, 5, 95)),
          this.normalizeHex(baseHex),
          toHex(hsl[0], hsl[1], clamp(hsl[2] + 15, 5, 95)),
          toHex(c[0], c[1], c[2]),
          toHex(c[0], c[1], clamp(c[2] + 20, 5, 95))
        ];
      }
      case 'analogous': {
        const colors = [];
        for (let i = -2; i <= 2; i++) {
          colors.push(toHex((hsl[0] + i * 30 + 360) % 360, hsl[1], hsl[2]));
        }
        return colors;
      }
      case 'triadic': {
        return [
          toHex(hsl[0], hsl[1], clamp(hsl[2] - 15, 5, 95)),
          this.normalizeHex(baseHex),
          toHex((hsl[0] + 120) % 360, hsl[1], hsl[2]),
          toHex((hsl[0] + 240) % 360, hsl[1], hsl[2]),
          toHex((hsl[0] + 240) % 360, hsl[1], clamp(hsl[2] + 20, 5, 95))
        ];
      }
      case 'split-complementary': {
        return [
          toHex(hsl[0], hsl[1], clamp(hsl[2] - 15, 5, 95)),
          this.normalizeHex(baseHex),
          toHex(hsl[0], hsl[1], clamp(hsl[2] + 20, 5, 95)),
          toHex((hsl[0] + 150) % 360, hsl[1], hsl[2]),
          toHex((hsl[0] + 210) % 360, hsl[1], hsl[2])
        ];
      }
      case 'monochromatic': {
        const colors = [];
        const startL = clamp(hsl[2] - 36, 8, 90);
        for (let i = 0; i < 5; i++) {
          colors.push(toHex(hsl[0], clamp(hsl[1] - Math.abs(i - 2) * 5, 10, 100), clamp(startL + i * 18, 8, 95)));
        }
        return colors;
      }
      case 'tetradic': {
        return [
          this.normalizeHex(baseHex),
          toHex((hsl[0] + 90) % 360, hsl[1], hsl[2]),
          toHex((hsl[0] + 180) % 360, hsl[1], hsl[2]),
          toHex((hsl[0] + 270) % 360, hsl[1], hsl[2]),
          toHex(hsl[0], hsl[1], clamp(hsl[2] + 25, 5, 95))
        ];
      }
      default:
        return this.generateHarmony(baseHex, 'analogous');
    }
  },

  randomHex() {
    return this.rgbToHex(
      Math.floor(Math.random() * 256),
      Math.floor(Math.random() * 256),
      Math.floor(Math.random() * 256)
    );
  },

  // Export helpers
  exportCSS(colors, names) {
    let css = ':root {\n';
    colors.forEach((c, i) => {
      const name = names && names[i] ? names[i] : `color-${i + 1}`;
      css += `  --${name}: ${c};\n`;
    });
    css += '}';
    return css;
  },

  exportSCSS(colors, names) {
    let scss = '';
    colors.forEach((c, i) => {
      const name = names && names[i] ? names[i] : `color-${i + 1}`;
      scss += `$${name}: ${c};\n`;
    });
    return scss;
  },

  exportJSON(colors, names) {
    const obj = {};
    colors.forEach((c, i) => {
      const name = names && names[i] ? names[i] : `color${i + 1}`;
      obj[name] = c;
    });
    return JSON.stringify(obj, null, 2);
  },

  exportTailwind(colors, names) {
    let tw = 'module.exports = {\n  theme: {\n    extend: {\n      colors: {\n';
    colors.forEach((c, i) => {
      const name = names && names[i] ? names[i] : `color${i + 1}`;
      tw += `        '${name}': '${c}',\n`;
    });
    tw += '      }\n    }\n  }\n}';
    return tw;
  }
};

// ---- DOM Ready ----
document.addEventListener('DOMContentLoaded', () => {
  // Navbar scroll
  const navbar = document.querySelector('.navbar');
  if (navbar) {
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 20);
    }, { passive: true });
  }

  // Mobile nav toggle
  const toggle = document.querySelector('.nav-toggle');
  const navLinks = document.querySelector('.nav-links');
  if (toggle && navLinks) {
    toggle.addEventListener('click', () => {
      navLinks.classList.toggle('open');
      toggle.setAttribute('aria-expanded', navLinks.classList.contains('open'));
    });
  }

  // Scroll reveal
  const reveals = document.querySelectorAll('.reveal');
  if (reveals.length && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add('visible');
          io.unobserve(e.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    reveals.forEach(el => io.observe(el));
  } else {
    reveals.forEach(el => el.classList.add('visible'));
  }

  // Global copy buttons with data-copy
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-copy]');
    if (btn) {
      e.preventDefault();
      Chromora.copy(btn.getAttribute('data-copy'), btn.getAttribute('data-copy-label') || 'Copied!');
    }
  });

});
