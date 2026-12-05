# VeloX – Custom Preloader *(formerly PreloadX)*

[![WordPress Plugin Version](https://img.shields.io/wordpress/plugin/v/preloadx-custom-preloader.svg)](https://wordpress.org/plugins/preloadx-custom-preloader/)
[![WordPress Tested Up To](https://img.shields.io/wordpress/v/preloadx-custom-preloader.svg)](https://wordpress.org/plugins/preloadx-custom-preloader/)
[![WordPress Plugin Rating](https://img.shields.io/wordpress/plugin/r/preloadx-custom-preloader.svg)](https://wordpress.org/plugins/preloadx-custom-preloader/)
[![WordPress Plugin Downloads](https://img.shields.io/wordpress/plugin/dt/preloadx-custom-preloader.svg)](https://wordpress.org/plugins/preloadx-custom-preloader/)
[![License: GPL v2+](https://img.shields.io/badge/License-GPL%20v2%2B-blue.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

Fast pure-CSS WordPress preloader with 21 animations, frosted glass blur, live preview studio, smooth page transitions, and display rules.

Part of the [**VeloX Suite**](https://veloxsoft.net/) — software engineered for speed, simplicity, and craft.

---

### 🎨 21 Preloader Options (20 Pure-CSS Animations + Disabled)

1. **None (Disabled)** — Disable frontend output without losing saved configuration.
2. **Classic Spinner** — Lightweight circular border spinner.
3. **Dual Concentric Arcs** *(v2.0.0)* — Counter-rotating nested geometric arcs.
4. **Pulse Ring** — Expanding radial sonar pulse.
5. **Double Bounce** — Harmonic counter-phase bouncing spheres.
6. **Wave Dots** — Three rhythmic sine-wave dots.
7. **Spinning Square** — 3D tumbling geometric plane flip.
8. **Rotating Chase** — Circular orbiting dot ring.
9. **Kinetic Pulse Grid** *(v2.0.0)* — Staggered 3x3 harmonic block matrix.
10. **Real Progress Bar** — Real DOM/image loading progress bar with live `%`.
11. **Indeterminate Beam** *(v2.0.0)* — Minimal glossy sweeping light bar.
12. **Equalizer Wave** — Animated audio frequency bars.
13. **Morphing Fluid Blob** — Organic liquid shape-shifting orb.
14. **3D Floating Shadow** *(v2.0.0)* — Levitating block casting dynamic shadow.
15. **Infinity Loop** — Luminous SVG laser comet path.
16. **3D Isometric Cube** — Perspective folding 3D blocks.
17. **3D Celestial Orbit** — Glowing nucleus with three tilted elliptical satellite rings.
18. **Neon Radar Scanner** — Rotating sweep fan, range grid, and glowing target blip.
19. **Cinematic Text Reveal** — Clip-path sweeping typography headline reveal.
20. **SVG Outline Mask** — Animated mask pulse driven safely via `--velox-svg-mask`.
21. **Custom Image / Logo** — Breathing brand image picked directly from WordPress Media Library.

---

### ⚡ Highlights in v2.0.0

- **VeloX Suite Integration** — Unified **VeloX → Custom Preloader** studio with dynamic **VeloX Suite Overview** self-registration and automatic seamless migration of all legacy `preloadx_*` options.
- **Full-Screen Live Preview & Exit Tester** — Preview unsaved animations, opacity, glass blur, loading subtitles, and all 5 exit transitions across the full viewport right inside WP Admin.
- **Frosted Glass Canvas & Gradient Presets** — `backdrop-filter` blur (`0–24px`), canvas opacity (`20%–100%`), 6 one-click gradients, custom CSS gradients, and native WordPress Media Library (`wp.media`) pickers.
- **Display Frequency & Wildcard Targeting** — Every Page Load, Once Per Browser Session (`sessionStorage`), or Cooldown Window (`localStorage`), URL Include/Exclude wildcards (`/checkout/*`), cache-safe CSS mobile hiding (`@media`), WooCommerce Cart/Checkout/Account exclusion, logged-in exclusion, and automatic Page Builder bypass.
- **Smooth Internal Page Transitions** — Optional click-to-navigate overlay transitions skipping `#anchors`, `_blank`, downloads, AJAX cart buttons, `wp-admin`, and resetting cleanly on browser Back (`bfcache`).
- **Zero jQuery & WordPress PCP Clean** — Pure Vanilla JS across both Admin Studio and Frontend, consolidated single-option storage, strict sanitization, and `.pot` i18n coverage.

---

## Screenshots

### VeloX – Custom Preloader Studio
![VeloX – Custom Preloader Studio](images/admin-dashboard.png)

### Live Full-Screen Preview & Exit Transition Tester
![Live Full-Screen Preview](images/screenshot-2.png)

### Canvas & Frosted Glass Controls
![Canvas and Frosted Glass](images/screenshot-3.png)

### Display Rules & Frequency
![Display Rules and Frequency](images/screenshot-4.png)

---

## Running Tests & Coding Standards

```bash
php tests/verify_preloader.php
phpcs --standard=phpcs.xml.dist
```

---

## License

GPL-2.0-or-later — see [LICENSE](LICENSE).
