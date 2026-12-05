=== VeloX – Custom Preloader ===
Contributors: vishwasr
Donate link: https://www.paypal.com/paypalme/vishwasr92
Tags: preloader, animation, loader, page transition, css loader
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 2.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Fast pure-CSS WordPress preloader with 21 animations, frosted glass blur, live preview studio, smooth page transitions, and display rules.

== Description ==

**VeloX – Custom Preloader** *(formerly PreloadX)* brings ultra-smooth, zero-bloat preloading screens and page transitions to your WordPress and WooCommerce site. Pick from **21 pure-CSS loader styles** (20 custom animations plus a clean disable option), test them live in the full-screen preview studio, and target where and how often they appear.

Part of the **VeloX Suite** (`veloxsoft.net`) — software engineered for speed, simplicity, and craft.

= 🎨 21 Preloader Options (20 Pure-CSS Animations + None) =

1. **None (Disabled)**: Disable the preloader cleanly while keeping all saved settings.
2. **Classic Spinner**: Lightweight circular border spinner.
3. **Dual Concentric Arcs**: Counter-rotating sleek nested geometric arcs.
4. **Pulse Ring**: Soft radial expanding sonar pulse.
5. **Double Bounce**: Harmonic counter-phase pulsing spheres.
6. **Wave Dots**: Three rhythmic bouncing wave dots.
7. **Spinning Square**: 3D tumbling perspective square flip.
8. **Rotating Chase**: Smooth circular orbiting trailing dot array.
9. **Kinetic Pulse Grid**: Staggered 3x3 harmonic block matrix.
10. **Real Progress Bar**: Real DOM/image resource progress tracking with percentage counter.
11. **Indeterminate Beam**: Minimal sweeping light bar capsule.
12. **Equalizer Wave**: Animated audio frequency spectrum bars.
13. **Morphing Fluid Blob**: Organic shape-shifting liquid orb.
14. **3D Floating Shadow**: Levitating rounded block with dynamic floor shadow.
15. **Infinity Loop**: Luminous SVG laser path with glowing comet trail.
16. **3D Isometric Cube**: Perspective tumbling 3D folding cube.
17. **3D Celestial Orbit**: Glowing nucleus with three tilted elliptical satellite orbits.
18. **Neon Radar Scanner**: Circular radar sweep fan with range grid and center blip.
19. **Cinematic Text Reveal**: Clip-path sweeping typography headline reveal.
20. **SVG Outline Mask**: Dynamic pulsing silhouette from any uploaded SVG or mask image.
21. **Custom Image / Logo**: Breathing brand logo or icon uploaded from your WordPress Media Library.

= ⚡ Key Features (v2.0.0) =

* **Full-Screen Live Preview Studio**: Test your loader, backdrop opacity, glass blur, tagline, and any of the 5 exit transitions at full viewport scale before saving.
* **Frosted Glass & Canvas Controls**: Solid colors, 6 curated gradient swatches or custom CSS gradients, WordPress Media Library picker for backgrounds & logos, canvas opacity (`20%–100%`), and `backdrop-filter` glass blur (`0–24px`).
* **Responsive Sizing & Typography**: Toggle cleanly between Responsive Percentage (`10%–200%`) and Fixed Pixels (`20px–400px`), adjust corner radius (`0–40px`), scale typography (`12–48px`), and add an optional loading subtitle under any loader.
* **Display Frequency Control**: Show **Every Page Load**, **Once Per Browser Session** (`sessionStorage`), or **Once Every N Hours** (`localStorage`) evaluated synchronously in `<head>` with zero single-frame flicker.
* **Granular Targeting & Exclusions**: Run across your entire site, Homepage only, or specific wildcard URL paths (`/shop/*`), plus wildcard URL exclusions, cache-safe CSS mobile hiding (`@media`), logged-in user exclusion, WooCommerce Cart/Checkout/My Account exclusion, and automatic Page Builder preview bypass (Elementor, Divi, Bricks, Beaver Builder, Customizer, draft previews).
* **Smooth Internal Page Transitions**: Optionally fade the preloader canvas smoothly on same-origin internal link clicks while safely skipping anchors (`#`), downloads, new tabs, `wp-admin`, AJAX cart actions, and resetting cleanly on browser Back (`bfcache`).
* **5 Exit Animations & Fallback Close**: Fade Out, Slide Up Curtain, Horizontal Center Split, Diagonal Wipe, and Scale Out Zoom — plus configurable Minimum Display Duration and optional 5-second Fallback Close button.
* **Zero jQuery Bloat**: Frontend script is 100% Vanilla JS; v1.x PreloadX settings migrate automatically on upgrade.

== Installation ==

= Automatic Installation =

1. Log in to your WordPress admin dashboard and go to **Plugins > Add New**.
2. Search for **VeloX – Custom Preloader** (or **PreloadX**), click **Install Now**, then **Activate**.
3. Open **VeloX > Custom Preloader** in the sidebar to customize and preview your preloader.

= Manual Installation =

1. Upload the `preloadx-custom-preloader` folder to `/wp-content/plugins/`, or upload the ZIP file via **Plugins > Add New > Upload Plugin**.
2. Activate the plugin through the **Plugins** menu.
3. Open **VeloX > Custom Preloader** to configure settings.

== Frequently Asked Questions ==

= How do I upgrade from PreloadX v1.x? =
Simply update the plugin. All legacy `preloadx_*` settings (selected loader, colors, background, unit, sizing, display rules, exit animation, and close button) automatically migrate to VeloX v2.0.0 on first load without losing any configuration.

= Does VeloX work cleanly with page caching plugins (WP Rocket, LiteSpeed, Cloudflare)? =
Yes! Unlike older `wp_is_mobile()` checks that poison server-side caches, VeloX v2.0.0 uses pure CSS `@media` queries for mobile hiding and synchronous `<head>` storage guards for session/cooldown frequency, keeping HTML fully cacheable.

= Will Smooth Page Transitions break WooCommerce checkout or anchors? =
No. Same-origin transition interception skips `#` anchor links, `target="_blank"`, downloads, `mailto:`/`tel:`, modifier clicks, `wp-admin` links, WooCommerce `ajax_add_to_cart` buttons, and clears overlays automatically on browser `pageshow` (`bfcache`).

= Can I test exit transitions before making changes live? =
Yes! Click **Preview Fullscreen** in the Studio header or **Test Exit** under the Transitions tab to preview unsaved changes across the entire viewport.

== Screenshots ==

1. VeloX – Custom Preloader Studio with 21 preloader cards, category filters, and live preview controls.
2. Live Full-Screen Preview overlay with floating exit transition test bar.
3. Frosted Glass Canvas & Gradient Presets panel with Media Library integration.
4. Display Frequency, URL wildcard targeting, WooCommerce & builder exclusion controls.

== Changelog ==

= 2.0.0 =
* REBRAND: Rebranded PreloadX to **VeloX – Custom Preloader** with unified VeloX Suite admin hub and seamless automatic migration of all v1.x `preloadx_*` settings.
* NEW: Full-Screen Live Preview overlay & one-click Exit Transition Tester right inside the Preloader Studio.
* NEW: 4 new pure-CSS loaders (Dual Concentric Arcs, Kinetic Pulse Grid, Indeterminate Light Beam, 3D Floating Shadow) bringing total options to 21.
* NEW: Frosted Glass Backdrop Blur (`0px–24px`), Canvas Opacity (`20%–100%`), 6 one-click Gradient Swatches, and native WordPress Media Library picker (`wp.media`) for logos, SVG masks, and background images.
* NEW: Display Frequency controls (Every Page Load, Once Per Browser Session, Cooldown Window in Hours) via flicker-free synchronous `<head>` guard.
* NEW: Granular URL Include/Exclude wildcard paths (`/checkout/*`), WooCommerce Cart/Checkout/Account exclusion, automatic Page Builder preview bypass, Logged-In user exclusion, and Optional Loading Tagline under any active loader.
* NEW: Optional Smooth Internal Page Transitions with browser `bfcache` (`pageshow`) safety and upgraded real DOM/resource progress calculation for Real Progress Bar.
* NEW: Completely refactored Admin Studio & public engine to zero-jQuery Vanilla JS, consolidated single-option storage, clean PSR-4 architecture, full i18n translation template, and WordPress Plugin Check (PCP) compliance.
* FIX: Switched Hide on Mobile to cache-safe CSS `@media` breakpoints and fixed HTML entity escaping inside dynamic `<style>` CSS rules.
* FIX: Fixed `window.load` registration race condition on fast-cached pages, moved SVG mask URL safely to `--velox-svg-mask` CSS variable (no longer stripped by `wp_kses()`), added `<noscript>` fallback, and shortened Short Description under 150 chars.

= 1.1.0 =
* Added 17 pure-CSS preloader styles, `%`/`px` responsive sizing toggle, corner radius, typography scaling, display rules, exit animations, and Vanilla JS frontend refactor.

= 1.0.0 =
* Initial release with 10 preloaders.
