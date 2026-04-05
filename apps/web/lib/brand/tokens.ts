/**
 * Design tokens extracted from legacy `css/main.css` and `css/admin.css` (AB Studio).
 * Source of truth for Tailwind theme — keep in sync with `app/globals.css` :root.
 */
export const brand = {
  primary: "#6c5ce7",
  secondary: "#a29bfe",
  dark: "#2d3436",
  lightBg: "#f9f9f9",
  success: "#00b894",
  warning: "#fdcb6e",
  danger: "#d63031",
  muted: "#636e72",
  sidebarDeep: "#1a1a2e",
  gridColor: "rgba(108, 92, 231, 0.03)",
  sidebarWidthPx: 260,
  headerHeightPx: 70,
} as const;

/** Legacy scroll/reveal easing (main.css `.reveal`) */
export const revealEase = [0.5, 0, 0, 1] as const;

/** Legacy login box entrance (`slideUp` in admin.css) */
export const loginBoxTransition = { duration: 0.5, ease: [0.175, 0.885, 0.32, 1.275] as const };
