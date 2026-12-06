tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          "colors": {
            "on-error-container": "#93000a",
            "surface-container-lowest": "#ffffff",
            "surface-container-highest": "#dbe5e0",
            "primary-fixed-dim": "#90d4c0",
            "on-tertiary-fixed-variant": "#683d00",
            "on-tertiary-fixed": "#2c1700",
            "inverse-surface": "#29322f",
            "surface-variant": "#dbe5e0",
            "inverse-on-surface": "#e9f3ee",
            "on-tertiary-container": "#ffb35d",
            "on-surface-variant": "#3f4945",
            "on-secondary": "#ffffff",
            "tertiary-fixed-dim": "#ffb86a",
            "surface": "#f2fcf6",
            "on-secondary-fixed": "#151d1a",
            "inverse-primary": "#90d4c0",
            "primary-fixed": "#abf0dc",
            "secondary-fixed-dim": "#bfc9c3",
            "primary-container": "#0f5b4c",
            "tertiary-container": "#754500",
            "tertiary": "#553100",
            "surface-dim": "#d2dcd7",
            "on-primary-fixed-variant": "#005142",
            "outline": "#6f7975",
            "secondary": "#57615c",
            "background": "#f2fcf6",
            "on-secondary-container": "#5d6762",
            "surface-bright": "#f2fcf6",
            "on-error": "#ffffff",
            "on-secondary-fixed-variant": "#3f4945",
            "on-tertiary": "#ffffff",
            "error": "#ba1a1a",
            "secondary-fixed": "#dbe5df",
            "primary": "#004236",
            "surface-container-low": "#ecf6f1",
            "on-primary": "#ffffff",
            "on-primary-container": "#8dd0bd",
            "on-background": "#141d1a",
            "error-container": "#ffdad6",
            "surface-tint": "#23695a",
            "secondary-container": "#dbe5df",
            "surface-container": "#e6f0eb",
            "tertiary-fixed": "#ffdcbc",
            "outline-variant": "#bfc9c4",
            "on-surface": "#141d1a",
            "surface-container-high": "#e0eae5",
            "on-primary-fixed": "#002019"
          },
          "borderRadius": {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
          "spacing": {
            "margin-sm": "1rem",
            "space-md": "1rem",
            "space-xs": "0.25rem",
            "space-sm": "0.5rem",
            "gutter": "1.5rem",
            "margin-lg": "3rem",
            "space-lg": "1.5rem",
            "space-xl": "2rem",
            "gutter-sm": "1rem",
            "gutter-lg": "2rem",
            "margin": "1.5rem"
          },
          "fontFamily": {
            "headline-xl": ["Plus Jakarta Sans"],
            "body-md": ["Inter"],
            "headline-xl-mobile": ["Plus Jakarta Sans"],
            "headline-sm": ["Plus Jakarta Sans"],
            "label-md": ["Inter"],
            "headline-md": ["Plus Jakarta Sans"],
            "display-lg": ["Plus Jakarta Sans"],
            "body-sm": ["Inter"],
            "label-sm": ["Inter"],
            "display-lg-mobile": ["Plus Jakarta Sans"],
            "headline-lg": ["Plus Jakarta Sans"],
            "body-xl": ["Inter"]
          },
          "fontSize": {
            "headline-xl": ["2.5rem", { "lineHeight": "3rem", "letterSpacing": "-0.02em", "fontWeight": "700" }],
            "body-md": ["1rem", { "lineHeight": "1.5rem", "letterSpacing": "0em", "fontWeight": "400" }],
            "headline-xl-mobile": ["1.75rem", { "lineHeight": "2.25rem", "letterSpacing": "-0.015em", "fontWeight": "600" }],
            "headline-sm": ["1.25rem", { "lineHeight": "1.75rem", "letterSpacing": "0em", "fontWeight": "600" }],
            "label-md": ["0.875rem", { "lineHeight": "1.25rem", "letterSpacing": "0.01em", "fontWeight": "500" }],
            "headline-md": ["1.5rem", { "lineHeight": "2rem", "letterSpacing": "-0.01em", "fontWeight": "600" }],
            "display-lg": ["3.5rem", { "lineHeight": "4.25rem", "letterSpacing": "-0.025em", "fontWeight": "700" }],
            "body-sm": ["0.875rem", { "lineHeight": "1.25rem", "letterSpacing": "0.005em", "fontWeight": "400" }],
            "label-sm": ["0.75rem", { "lineHeight": "1rem", "letterSpacing": "0.03em", "fontWeight": "600" }],
            "display-lg-mobile": ["2.25rem", { "lineHeight": "2.75rem", "letterSpacing": "-0.02em", "fontWeight": "700" }],
            "headline-lg": ["2rem", { "lineHeight": "2.5rem", "letterSpacing": "-0.015em", "fontWeight": "600" }],
            "body-xl": ["1.125rem", { "lineHeight": "1.75rem", "letterSpacing": "0em", "fontWeight": "400" }]
          }
        },
      },
    };

/* ---- Tambahan untuk halaman chat (nama baru, tidak mengubah token halaman lain) ---- */
(function (ext) {
  var e = tailwind.config.theme.extend;
  e.colors = Object.assign(e.colors || {}, ext.colors);
  e.fontSize = Object.assign(e.fontSize || {}, ext.fontSize);
  e.fontFamily = Object.assign(e.fontFamily || {}, ext.fontFamily);
  e.spacing = Object.assign(e.spacing || {}, ext.spacing);
  e.transitionDuration = Object.assign(e.transitionDuration || {}, { 'state-change': '120ms' });
})({
  "colors": {
    "light-primary": "#004236",
    "light-on-primary": "#FFFFFF",
    "light-primary-container": "#B5EEDD",
    "light-on-primary-container": "#002019",
    "light-secondary": "#855300",
    "light-on-secondary": "#FFFFFF",
    "light-secondary-container": "#FFEEDE",
    "light-on-secondary-container": "#472A00",
    "light-error": "#BA1A1A",
    "light-on-error": "#FFFFFF",
    "light-error-container": "#FFDAD6",
    "light-on-error-container": "#93000A",
    "light-background": "#F2FCF6",
    "light-on-background": "#141D1A",
    "light-surface": "#F2FCF6",
    "light-surface-container-lowest": "#FFFFFF",
    "light-surface-container-low": "#ECF6F1",
    "light-surface-container": "#E6F0EB",
    "light-surface-container-high": "#E0EAE5",
    "light-on-surface": "#141D1A",
    "light-on-surface-variant": "#404945",
    "light-outline": "#707975",
    "light-outline-variant": "#BFC9C4",
    "light-inverse-surface": "#29322F",
    "light-inverse-on-surface": "#E9F3EE",
    "success": "#15803D",
    "on-success": "#FFFFFF",
    "success-container": "#DCFCE7",
    "on-success-container": "#14532D",
    "warning": "#B45309",
    "on-warning": "#FFFFFF",
    "warning-container": "#FEF3C7",
    "on-warning-container": "#78350F"
  },
  "fontSize": {
    "hub-headline-lg": [
      "28px",
      {
        "lineHeight": "34px",
        "letterSpacing": "-0.25px",
        "fontWeight": "700"
      }
    ],
    "hub-headline-md": [
      "22px",
      {
        "lineHeight": "28px",
        "letterSpacing": "-0.15px",
        "fontWeight": "700"
      }
    ],
    "hub-headline-sm": [
      "18px",
      {
        "lineHeight": "24px",
        "letterSpacing": "0px",
        "fontWeight": "700"
      }
    ],
    "hub-title-md": [
      "16px",
      {
        "lineHeight": "22px",
        "letterSpacing": "0px",
        "fontWeight": "600"
      }
    ],
    "hub-body-lg": [
      "16px",
      {
        "lineHeight": "24px",
        "letterSpacing": "0px",
        "fontWeight": "400"
      }
    ],
    "hub-body-md": [
      "14px",
      {
        "lineHeight": "20px",
        "letterSpacing": "0px",
        "fontWeight": "400"
      }
    ],
    "hub-body-sm": [
      "12px",
      {
        "lineHeight": "16px",
        "letterSpacing": "0px",
        "fontWeight": "400"
      }
    ],
    "hub-label-lg": [
      "14px",
      {
        "lineHeight": "20px",
        "letterSpacing": "0px",
        "fontWeight": "600"
      }
    ],
    "hub-label-md": [
      "12px",
      {
        "lineHeight": "16px",
        "letterSpacing": "0.25px",
        "fontWeight": "600"
      }
    ],
    "hub-label-sm": [
      "11px",
      {
        "lineHeight": "14px",
        "letterSpacing": "0.25px",
        "fontWeight": "600"
      }
    ]
  },
  "fontFamily": {
    "hub-headline": [
      "\"Plus Jakarta Sans\"",
      "sans-serif"
    ],
    "hub-title": [
      "\"Plus Jakarta Sans\"",
      "sans-serif"
    ],
    "hub-body": [
      "\"Inter\"",
      "sans-serif"
    ],
    "hub-label": [
      "\"Inter\"",
      "sans-serif"
    ]
  },
  "spacing": {
    "hub-gutter-xs": "4px",
    "hub-gutter-sm": "8px",
    "hub-gutter-md": "16px",
    "hub-gutter-lg": "24px",
    "hub-gutter-xl": "32px"
  }
});
