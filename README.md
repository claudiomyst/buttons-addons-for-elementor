# Buttons Addons for Elementor

Enhance Elementor's native Button widget with advanced text animations, full icon control, and SVG support — without replacing any native functionality.

## Features

### 🎬 Text Animations
Apply hover animations directly to the button text:

| Option | Description |
|--------|-------------|
| None | No animation (default) |
| Text Replace Top | New text slides in from top on hover |
| Text Replace Bottom | New text slides in from bottom on hover |
| Text Bounce | Text bounces on hover |

### 🎨 Icon Controls (Style Tab)
A dedicated **Icon** section added to the Style tab with full control over the button icon:

| Control | Description |
|--------|-------------|
| Primary Color | Sets color for font icons and fill for SVGs |
| Icon Size | Responsive size control (px, em, rem, vw) |
| Rotate | Rotate the icon (deg, grad, rad, turn) |
| Vertical Position | Fine-tune vertical alignment (supports negative values) |
| Horizontal Position | Fine-tune horizontal alignment |
| Icon Hover Animation | Animation applied to the icon when the button is hovered |
| Overflow | Toggle whether animations clip to the button boundary |

#### Icon Hover Animations
- Jello
- Pulse
- Zoom In
- Spin In
- Bounce In Right / Left / Top / Bottom
- Flip Up / Flip Down

## Requirements

- WordPress 5.0+
- Elementor 3.0+
- PHP 7.4+

## Installation

1. Download or clone this repository into your WordPress plugins directory:
   ```
   wp-content/plugins/buttons-addons-for-elementor/
   ```
2. Activate the plugin through **Plugins → Installed Plugins** in your WordPress admin.
3. Open Elementor editor and search for **"Advanced Button"** in the widget panel.

## Translation

This plugin is translation-ready. The `.pot` template file is located at:

```
languages/buttons-addons.pot
```

A Brazilian Portuguese (`pt_BR`) translation is included out of the box.

To add a new language, use [Loco Translate](https://wordpress.org/plugins/loco-translate/) or any `.po` editor, and place the translated files in the `languages/` folder following the naming convention `buttons-addons-{locale}.po/.mo`.

## File Structure

```
buttons-addons-for-elementor/
├── assets/
│   └── css/
│       ├── advanced-button.css       # Source styles
│       └── advanced-button.min.css   # Minified (enqueued)
├── includes/
│   ├── plugin.php                    # Plugin bootstrap class
│   └── widgets/
│       └── advanced-button.php       # Advanced Button widget
├── languages/
│   ├── buttons-addons.pot            # Translation template
│   ├── buttons-addons-pt_BR.po       # PT-BR (editable)
│   ├── buttons-addons-pt_BR.mo       # PT-BR (compiled)
│   └── buttons-addons-pt_BR.l10n.php # PT-BR (PHP cache, WP 6.5+)
└── buttons-addons-for-elementor.php  # Main plugin file
```

## License

This project is open source. Feel free to use, modify and distribute it.

---

Developed by [in9ti.com](https://in9ti.com)
