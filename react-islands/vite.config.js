import { defineConfig } from "vite";
import react from "@vitejs/plugin-react";
import { fileURLToPath, URL } from "node:url";
import { resolve } from "path";
import { copyFileSync } from "fs";
import purgecss from "@fullhuman/postcss-purgecss";

const entry = fileURLToPath(new URL("./src/main.jsx", import.meta.url));

// Custom plugin to copy leaflet images
const copyLeafletImages = () => ({
  name: 'copy-leaflet-images',
  closeBundle() {
    const leafletImages = [
      'marker-icon.png',
      'marker-icon-2x.png',
      'marker-shadow.png'
    ];

    leafletImages.forEach(image => {
      try {
        const src = resolve(__dirname, 'node_modules/leaflet/dist/images', image);
        const dest = resolve(__dirname, '../dist/react-islands', image);
        copyFileSync(src, dest);
        console.log(`Copied ${image} to dist folder`);
      } catch (err) {
        console.warn(`Failed to copy ${image}:`, err.message);
      }
    });
  }
});

export default defineConfig({
  define: {
    "process.env.NODE_ENV": JSON.stringify("production"),
    "process.env": {},
  },
  plugins: [react(), copyLeafletImages()],

  css: {
    postcss: {
      plugins: [
        purgecss({
          content: [
            '../*.php',
            './**/*.{ts,tsx,jsx,js}',
            '../assets/js/**/*.{js,ts}',
          ],
          safelist: {
            standard: [
              "is-active", "burst-once", "carousel-active", "leaflet-mounted", "reveal",
              "stepper--h", "step", "step-dot", "why-cap", "pkg-card", "rev-card", "faq",
              "btn", "btn--ghost", "btn--ghost-cream", "label-badge", "section", "section--services",
              "section--hero-services", "section--coverage", "section--cta-final"
            ],
            deep: [/--active$/, /--open$/],
          },
        }),
      ],
    },
  },

  build: {
    outDir: "../dist/react-islands",
    assetsDir: "",
    emptyOutDir: true,
    sourcemap: true,
    assetsInlineLimit: 0, // important for Leaflet icons
    lib: {
      entry,
      formats: ["es"],
      fileName: () => "islands.[hash].js",
    },
    rollupOptions: {
      output: {
        chunkFileNames: "islands.[hash].js",
        assetFileNames: "islands.[hash].[ext]",
      },
    },
  },
});