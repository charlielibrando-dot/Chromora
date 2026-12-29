# Chromora

**Explore Colors. Create Combinations. Build Experiences.**

A complete full-stack color palette discovery and exploration platform for designers and developers. No account required — just open and use.

---

## Features

- **Landing page** — Hero, featured & popular palettes, category browsing
- **Explore Palettes** — 55+ curated palettes, search, filter by category/mood, sort, pagination
- **Palette details** — HEX/RGB/HSL/CMYK, usage tips, related palettes, copy
- **Color Generator** — Harmony modes (analogous, complementary, triadic, split-complementary, monochromatic, tetradic) with lockable swatches
- **Gradient Studio** — Linear/radial gradients, multiple stops, angle control, presets, CSS export
- **Color Explorer** — CSS named colors, Material, Tailwind, Flat UI, neon, pastel, earth tones + custom picker with shades & complementary
- **Contrast Checker** — WCAG AA/AAA ratio calculation with live preview
- **CSS Export** — CSS variables, SCSS, JSON, Tailwind config
- **REST-style API** — `/api/palettes.php`, `/api/colors.php`, `/api/search.php`

---

## Requirements

- XAMPP (or equivalent): Apache at PHP 8+ (hindi kailangan ang MySQL)
- Modern browser with localStorage and clipboard support

---

## Installation (XAMPP)

1. **Copy the project**
   ```
   Copy the entire `chromora` folder into:
   C:\xampp\htdocs\chromora
   (or /Applications/XAMPP/htdocs/chromora on macOS,
    /opt/lampp/htdocs/chromora on Linux)
   ```

2. **Start XAMPP**: Apache lang.

3. **Open the app**: http://localhost/chromora/

Nasa `data/*.json` ang palettes at colors. Doon mag-edit para magdagdag.

---

## Project structure

```
chromora/
├── index.php              # Landing
├── explore.php            # Palette discovery
├── palette.php            # Palette detail
├── generator.php          # Harmony generator
├── gradient.php           # Gradient studio
├── colors.php             # Color library
├── contrast.php           # WCAG contrast tool
├── export.php             # CSS/SCSS/JSON/Tailwind export
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── navbar.php
│   ├── functions.php      # Data access (JSON)
│   └── color-functions.php # Color math (HSL, WCAG, harmony)
├── api/
│   ├── palettes.php
│   ├── colors.php
│   └── search.php
├── assets/
│   ├── css/main.css
│   └── js/main.js
└── data/                  # palettes, colors, categories, systems (JSON)
```

---

## Testing checklist

- [ ] Homepage loads with hero and palette cards
- [ ] Navigation links work on all pages
- [ ] Explore: search, category filter, mood filter, sort, pagination
- [ ] Palette detail: color values, copy buttons, related
- [ ] Generator: all 6 harmony modes, lock/unlock, regenerate, copy
- [ ] Gradient: linear/radial, angle, stops, presets, CSS copy
- [ ] Colors: search, system/category filters, custom picker, shades, modal
- [ ] Contrast: ratio updates live, WCAG badges correct, swap/random
- [ ] Export: CSS/SCSS/JSON/Tailwind output, copy, download
- [ ] Responsive: mobile nav, grids collapse, no horizontal scroll
- [ ] Copy buttons show toast and write to clipboard

---

## Design notes

- Dark charcoal base (`#0F0F12`) with electric violet, coral, acid lime, bright blue
- CSS variables for theming; no Bootstrap
- Scroll reveal via Intersection Observer
- `prefers-reduced-motion` respected
- Floating hero shapes, palette card hover expansion, toast notifications

---

## Security

- Output escaped with `htmlspecialchars` (`e()` helper)
- HEX validation before processing
- No authentication system (by design)

---

## Limitations

- CMYK is calculated from RGB (approximate, not ICC-profile based)
- No server-side saving of user-generated palettes (intentional — local only)

---

## License

Built as a portfolio / educational full-stack project. Use and adapt freely.
