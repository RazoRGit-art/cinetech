---
name: CinéTech Masterclass Symfony
description: A demoscene cracktro screen: violet night, amber type accents, one banded raster strip, cyan for everything interactive.
colors:
  ground: "#0d0820"
  ground-up: "#160d33"
  ink: "#e9e6ff"
  ink-soft: "#b4aedb"
  line: "#3a2d6b"
  amber: "#ffb000"
  orange: "#ff6a00"
  magenta: "#ff2e88"
  violet: "#7a3cff"
  cyan: "#3cf0ff"
  error: "#ff8fa8"
typography:
  display:
    fontFamily: "Press Start 2P, Courier New, monospace"
    fontSize: "clamp(1.4rem, 3.6vw, 2.4rem)"
    fontWeight: 400
    lineHeight: 1.35
    letterSpacing: "0.06em"
  headline:
    fontFamily: "Press Start 2P, Courier New, monospace"
    fontSize: "clamp(1rem, 1.8vw, 1.3rem)"
    fontWeight: 400
    lineHeight: 1.5
    letterSpacing: "0.06em"
  body:
    fontFamily: "JetBrains Mono, ui-monospace, Consolas, monospace"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.7
  label:
    fontFamily: "JetBrains Mono, ui-monospace, Consolas, monospace"
    fontSize: "0.95rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "0.06em"
rounded:
  none: "0px"
spacing:
  xs: "0.5rem"
  sm: "0.75rem"
  md: "1.5rem"
  lg: "2.5rem"
  section: "clamp(3rem, 8vw, 5.5rem)"
components:
  button-primary:
    backgroundColor: "{colors.amber}"
    textColor: "{colors.ground}"
    typography: "{typography.label}"
    rounded: "{rounded.none}"
    padding: "0.7rem 1.4rem"
  button-primary-hover:
    backgroundColor: "{colors.cyan}"
    textColor: "{colors.ground}"
  button-ghost:
    backgroundColor: "transparent"
    textColor: "{colors.cyan}"
    rounded: "{rounded.none}"
    padding: "0.7rem 1.4rem"
  button-danger:
    backgroundColor: "transparent"
    textColor: "{colors.error}"
    rounded: "{rounded.none}"
    padding: "0.7rem 1.4rem"
  button-danger-hover:
    backgroundColor: "{colors.error}"
    textColor: "{colors.ground}"
  input:
    backgroundColor: "{colors.ground-up}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    padding: "0.7rem 0.9rem"
---

# Design System: CinéTech Masterclass Symfony

## Overview

**Creative North Star: "The Cracktro Screen"**

The whole site is the opening screen of a demoscene crack intro: a coder's demo on a violet night, with amber text accents, a single banded raster strip, a scrolling text line, a blinking cursor, and menu entries written as `[ brackets ]`. It is monospace end to end, square-cornered, drawn in hairlines and flat bands. It is one world for the home (persuasion) and for lists and forms (operation): the catalogue and CRUD pages speak the same console vocabulary as the hero.

Density is calm. Type is large where it is pixel type and plain where it is mono text; the sparing colors (amber, cyan, the raster) carry all the attention. Depth is tonal: ground versus a slightly lifted ground, separated by dashed hairlines. Scanlines tint the whole page like a CRT.

**Key Characteristics:**
- Night ground (#0d0820) with faint CRT scanlines on the body.
- The raster strip (four flat bands: amber, orange, magenta, violet) is the signature divider and the only multi-color element.
- Cyan means interactive; amber means label, accent and primary action.
- Press Start 2P for headings, JetBrains Mono for everything else.
- Square corners, 1px hairlines (solid or dashed), no shadows, no gradients except hard-stopped raster bands.
- Console metaphors for UI states: `>` prefix on actions, `$` prefix on form labels, `[ OK ]` / `[ !! ]` flashes, `ERR:` field errors, `-- EOF --`.

## Colors

A violet-black night with one warm spectrum (amber to violet) used only in raster bands, and one cool color (cyan) reserved for interaction.

### Primary
- **Amber Phosphor** (#ffb000): table headers, form labels, active filter underline, tempo text, primary action fill, module file labels.

### Secondary
- **Raster Spectrum** (orange #ff6a00, magenta #ff2e88, violet #7a3cff): appear in the raster and copper bands; magenta additionally colors the `>` and `$` prompt glyphs. Never used for text or fills elsewhere.

### Tertiary
- **Interactive Cyan** (#3cf0ff): links, hover state of everything, focus ring, input focus border, text cursor, flash-success, scroller text.

### Neutral
- **Night Ground** (#0d0820): page background and text color on bright fills.
- **Lifted Night** (#160d33): alternate section band, inputs, code chips, flash backgrounds, scroller strip.
- **Ink** (#e9e6ff): body and heading text.
- **Soft Ink** (#b4aedb): secondary copy, metadata, ledes, idle nav items.
- **Hairline Violet** (#3a2d6b): borders, dividers, nav bracket glyphs.
- **Error Rose** (#ff8fa8): field errors and the destructive action.

### Named Rules
**The Cyan Means Click Rule.** Cyan is for anything the visitor can act on, and for focus and hover. It is never decorative.

**The One Spectrum Rule.** Orange, magenta and violet exist only inside raster/copper bands and as prompt glyphs. Do not use them as text color or as button fills.

**The Dark-On-Bright Rule.** Text on amber, cyan or error fills is Night Ground, never black.

## Typography

**Display Font:** Press Start 2P (with Courier New, monospace), self-hosted woff2
**Body Font:** JetBrains Mono (with ui-monospace, Consolas, monospace), self-hosted woff2, weights 400 to 700

**Character:** A bitmap title face against a clean coder's mono: the pixel face announces, the mono reads. Ligatures are disabled on the body because the pixel face's `fi` distorts words such as "films"; heading letter-spacing is 0.06em for the same reason.

### Hierarchy
- **Display** (400, clamp(1.4rem, 3.6vw, 2.4rem), 1.35): page h1. The home hero h1 scales up to clamp(1.6rem, 5.4vw, 3.4rem).
- **Headline** (400, clamp(1rem, 1.8vw, 1.3rem), 1.5): h2; module and closing titles go up to clamp(1.05rem, 2.4vw, 1.5rem); catalogue entry titles sit at 1.05rem.
- **Title / brand** (400, 1.05rem, 1, Press Start 2P): the topbar brand mark.
- **Body** (400, 1rem, 1.7): running text; paragraphs cap at 54 to 72ch.
- **Label** (700, .95rem, .06em, uppercase): buttons. Small labels (.85 to .95rem) in nav, meta lines and form labels (lowercase, amber).
- **Pixel micro** (400, .7 to .75rem Press Start 2P): scroller strip and the `-- EOF --` line only.

### Named Rules
**The Pixel Is For Titles Rule.** Press Start 2P is for headings, the brand, the scroller and module file labels. Anything the visitor reads as sentences is JetBrains Mono.

## Layout

A single centered `.wrap` column, `min(1180px, 100% - 3rem)`, on every page. The home is stacked full-bleed bands inside it: hero grid (1.5fr / 1fr, title and deck left, numbered module order right), a full-width copper block, a scrolltext strip, then four module bands alternating Night Ground and Lifted Night, then a closing band. Modules use a 1fr / 2fr grid with the file-name marker in the narrow column; module 03 mirrors it to 2fr / 1fr. The catalogue is a two-column listing (`.programme`) with dashed top rules per entry. Film sheets cap at 72ch; forms cap fields at 42rem; tables at 44rem.

Rhythm: section padding clamp(3rem, 8vw, 5.5rem), page-head margin-bottom 2.5rem, form fields 1.25rem apart, nav targets min-height 44px. At 800px and below every multi-column grid collapses to one column, the topbar nav becomes a two-column grid, and module piece lists stack vertically without bar separators.

## Elevation & Depth

Flat. There are no shadows. Depth is tonal (Night Ground against Lifted Night) and structural (1px solid or dashed Hairline Violet rules). The only `box-shadow` in the build is a 1px inset used to draw the outline of ghost and danger buttons, which is a border, not elevation. Scanlines (repeating 3px lines at 22% black) are an overlay texture on the body, not a depth cue.

### Named Rules
**The Flat Console Rule.** Surfaces never lift. State changes happen as color swaps, never as shadow or translate.

## Shapes

Strictly square: radius is 0 on every button, input, select, textarea and flash. Form is made from rules and bands: 1px hairlines (solid for fields and flashes, dashed for lists, tables and footers), 16px raster strips (8px inside module bands, 24px on module 04, 48px copper block), a 2px underline on the active filter. A blinking solid block (0.55em by 1em, cyan) acts as the cursor on the brand.

### Named Rules
**The Raster Is Flat Bands Rule.** The raster strip is hard-stopped bands of equal height. Never smooth it into a gradient.

## Components

### Buttons
- **Shape:** square (0 radius), uppercase JetBrains Mono 700, .06em tracking, always prefixed with `> `.
- **Primary:** Amber Phosphor fill, Night Ground text, padding .7rem 1.4rem. One per context (hero, closing band, forms).
- **Hover / Focus:** fill steps to Interactive Cyan in a 0.2s `steps(6)` transition (removed under reduced motion); focus is a 2px cyan outline with 3px offset.
- **Ghost:** transparent, cyan text, 1px inset cyan outline; for secondary actions.
- **Danger:** transparent, Error Rose text and 1px inset outline; fills Error Rose on hover. Used for deletion.

### Chips / Piece lists
- Inline list of items separated by 1px Hairline Violet bars, no padding box. Used for module topic lists and category filters. The active filter is amber text with a 2px amber underline (`aria-current`); idle items are Soft Ink and turn cyan on hover.

### Cards / Entries
- No cards. Catalogue entries are open blocks: dashed top rule, uppercase title in headline type, Soft Ink metadata with tabular numerals, a paragraph, and a text link.

### Inputs / Fields
- **Style:** Lifted Night fill, 1px Hairline Violet border, square, 0.7rem 0.9rem padding, inherits the mono face, max-width 42rem.
- **Focus:** border becomes cyan plus the global cyan outline.
- **Labels:** amber, lowercase, prefixed with a magenta `$ `.
- **Error:** list under the field in Error Rose, each line prefixed `ERR: `. Flash messages are bordered console lines prefixed `[ OK ]` (cyan) or `[ !! ]` (amber).

### Navigation
- Topbar: brand (Press Start 2P, amber span, blinking cyan block cursor) left, text menu right. Each entry is wrapped in Hairline Violet `[` `]` glyphs, Soft Ink at rest, cyan with cyan brackets on hover. Wraps to a two-column grid on mobile.
- Home running order: numbered list between dashed rules, amber two-digit index, hover to cyan.

### Raster Strip (signature)
- Four flat bands, amber, orange, magenta, violet, 4px each (16px total). Closes every `.page-head`, opens every home module and the closing band, and sways vertically in 16 steps under the hero title. Larger variants: copper block (6 bands, 48px, full-bleed) and scroller strip beneath it.

## Do's and Don'ts

### Do:
- **Do** keep every corner square and every divider a 1px hairline (solid for fields, dashed for lists and tables).
- **Do** reserve cyan for interaction, focus and hover; reserve amber for labels, headers and the single primary action.
- **Do** end every page head with the raster strip and open home modules with it.
- **Do** use `steps()` timing for motion and provide a `prefers-reduced-motion` fallback for the scroller, swaying raster, cursor blink and transitions.
- **Do** host fonts locally and keep `liga` and `calt` off.

### Don't:
- **Don't** use gradients other than hard-stopped raster bands, shadows for elevation, rounded corners, or icons.
- **Don't** set sentences in Press Start 2P, or use it below .7rem.
- **Don't** use orange, magenta or violet as text colors or button fills.
- **Don't** make the raster a smooth gradient.
- **Don't** fall back to a plain dark-mode developer template: no rounded cards, no gradient hero.
