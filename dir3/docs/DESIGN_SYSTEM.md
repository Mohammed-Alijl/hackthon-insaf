> **Superseded** by the [DIR3 team contract](TEAM_CONTRACT.md). Archived scope only. Retain only the visual tokens and typography.

# دِرع · Design system
Calm, human, professional protection. A minimal geometric shield with a subtle reassuring human cue and prominent دِرع wordmark is a direction for later exploration. No final mark or composition yet. Avoid government, banking, corporate, security-console and generic SaaS patterns, nested cards, gradients, glass, vulnerable-person photos and hacker imagery.

## Token contract
[CSS source](../resources/css/tokens.css) is the exact palette. Tailwind v4 exposes `bg-brand`, `text-ink`, `rounded-lg`, `shadow-soft` and `min-h-touch`. [Figma mapping](FIGMA_BRIEF.md) mirrors the values.

|Role|Use|
|---|---|
|brand / secondary|White on primary-800 for dominant controls, primary-900 pressed. Ink on secondary for highlights.|
|background / surface|Ink or support on either. Muted on white only for secondary copy. Border for separators, support for essential input edges.|
|sand / success|Ink on sand for a gentle note. Success with white for confirmed operations only.|
|danger / warning / info|Use on white with icon and explicit text. High CircleAlert, medium TriangleAlert, limited Info, insufficient CircleHelp with support text. Never imply a safety guarantee.|

Tajawal (OFL, locally bundled), Arial, sans-serif. Display 32/800, H1 28/800, H2 24/700, H3 20/700, large 18/400, body 16/400, small 14/500, caption 12/500 for nonessential metadata. Use 500 for labels because 600 is unavailable. No synthetic bold. Heading line height 1.6, body 1.8, long Arabic up to 1.9. Use rem and allow wrapping.

4px base. Use 4, 8, 12, 16, 20, 24, 32, 40, 48, 64. Radii sm/md/lg/xl/pill 8/12/16/24/9999. Soft shadow 0 2 8 ink at 8%. Use whitespace before decoration.

## Interaction
One dominant action per screen. Buttons and answer options ≥48 × 48px, labels persistent, descriptions linked to errors. Lucide SVG 20 or 24px, consistent 2px stroke, decorative icons hidden from assistive technology. Mirror directional icons only. Isolate mixed-direction references in bdi. Use logical inline spacing and safe-area insets. Maintain 4.5:1 body contrast, 3:1 controls and focus, visible focus offset and reflow at 200% zoom. Keep transitions brief and respect reduced motion. See [component variants and responsive requirements](FIGMA_BRIEF.md).
