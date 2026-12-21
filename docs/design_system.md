---
name: "Toluwalase Samuel Bewaji — Editorial iOS Portfolio"
description: "A minimalist, Swiss-editorial light-mode design system crafted for a Native iOS & Laravel Developer portfolio."
---

## Overview

This design system powers the personal developer portfolio of **Toluwalase Samuel Bewaji**, a Native iOS Developer specializing in Swift and SwiftUI with backend expertise in Laravel. The aesthetic draws from Apple's product presentation clarity, minimalist Swiss typography, and modern editorial software portfolios.

The interface prioritizes calm authority, generous negative space, crisp 1px structural borders, and confident typographic hierarchy. It deliberately avoids decorative gradients, heavy drop shadows, neon accents, and visual clutter so that engineering craft and project work remain the unmistakable focal points.

## Colors

A restrained, high-contrast light palette built around crisp neutral surfaces and a single cobalt-blue accent (`#315EF4`) reserved for primary actions, active states, and technical highlights.

- **Primary (`#315EF4`):** Cobalt blue accent used for primary CTAs, active navigation indicators, and focused interactive states.
- **Surface (`#FAFAFA`):** Primary canvas background providing warm-neutral paper clarity.
- **Surface Secondary (`#F1F3F5`):** Subtle tonal step for alternating sections, technology strips, and recessed containers.
- **Surface Card (`#FFFFFF`):** Pure white elevated surface for project cards, case study panels, and form containers.
- **On-Surface (`#111318`):** Deep charcoal-ink primary text for maximum legibility.
- **Text Muted (`#707782`):** Secondary slate text for captions, metadata, and supporting descriptions.
- **Border (`#E5E7EB`):** Hairline structural dividers and card outlines.

```yaml
colors:
  primary: "#315EF4"
  on-primary: "#FFFFFF"
  primary-tint: "#EFEFFF"
  on-primary-tint: "#002584"
  surface: "#FAFAFA"
  on-surface: "#111318"
  surface-secondary: "#F1F3F5"
  on-surface-secondary: "#111318"
  surface-card: "#FFFFFF"
  on-surface-card: "#111318"
  text-muted: "#636974"
  border: "#E5E7EB"
  success: "#15803D"
  on-success: "#FFFFFF"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
```

## Typography

A disciplined dual-font system pairing **Inter** for editorial headlines and clean UI copy with **Red Hat Mono** for technical labels, version tags, and code-adjacent metadata. Headlines use tight tracking and balanced wrapping; body copy maintains comfortable 1.6 line-height for effortless reading.

```yaml
typography:
  display-lg:
    fontFamily: "Inter"
    fontSize: 56px
    fontWeight: 700
    lineHeight: 62px
    letterSpacing: -1.5px
  display-lg-mobile:
    fontFamily: "Inter"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.75px
  headline-lg:
    fontFamily: "Inter"
    fontSize: 40px
    fontWeight: 600
    lineHeight: 46px
    letterSpacing: -1px
  headline-lg-mobile:
    fontFamily: "Inter"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: -0.5px
  headline-md:
    fontFamily: "Inter"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: -0.5px
  headline-sm:
    fontFamily: "Inter"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.25px
  title-md:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: -0.15px
  body-lg:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Inter"
    fontSize: 15px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Inter"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0.1px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.2px
  mono-sm:
    fontFamily: "Red Hat Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.4px
```

## Layout & Spacing

A Swiss-inspired **12-column responsive grid** anchored to a `1200px` max-width container (`1440px` and `1280px` desktop viewports) with `24px` page margins on mobile (`375px`–`390px`), `32px` on tablet (`768px`), and `48px` on desktop. Vertical section rhythm uses generous `80px`–`96px` spacing to give each project and editorial block room to breathe.

```yaml
spacing:
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  2xl: 48px
  section: 80px
```

## Elevation & Depth

Hierarchy is communicated through **tonal surface stepping** (`#FAFAFA` canvas -> `#F1F3F5` secondary bands -> `#FFFFFF` cards) paired with **crisp 1px hairline borders** (`#E5E7EB`). Drop shadows are avoided in resting states; interactive cards may use a subtle border-color shift on hover rather than heavy elevation.

## Shapes

Clean, restrained geometry with modest corner radii that feel architectural rather than bubbly. Buttons and inputs use `8px` (`DEFAULT`), cards use `12px` (`md`), device showcase frames use `16px` (`lg`), and status/technology pills use `9999px` (`full`).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Motion is crisp, purposeful, and strictly respectful of `prefers-reduced-motion`. Only `transform`, `opacity`, and `color`/`border-color` are animated. Button press and hover states respond within `150ms`; section fade-ins and drawer transitions decelerate smoothly over `250ms`–`300ms`.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 280ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 180ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tone:** Confident, plain-spoken, and technically grounded. Avoid marketing fluff ("elevate", "reimagine", "seamlessly").
- **Capitalisation:** Sentence case for headings and buttons; uppercase monospace (`mono-sm`) reserved for subtle introductory labels (`HELLO, I'M`, `01 — UNDERSTAND`).
- **Integrity:** Never fabricate employment history, metrics, testimonials, or completion status. Unfinished projects (`GrowthKonnect`) are explicitly marked `In Development`, and unprovided personal/contact details use clear, bracketed editable placeholders.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Chip** → `@components/chip.html` — `chip-action`, `chip-input`, `chip-with-icon`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
