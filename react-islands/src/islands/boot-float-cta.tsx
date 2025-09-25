import React from "react";
import { createRoot } from "react-dom/client";
import FloatCta from "./FloatCta";

function ready(fn: () => void) {
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", fn, { once: true });
  } else {
    fn();
  }
}

function findMounts(): HTMLElement[] {
  return Array.from(document.querySelectorAll<HTMLElement>('[data-island="float-cta"]'));
}

function mountAll() {
  const mounts = findMounts();
  console.log("[CTA] mounts found=", mounts.length, mounts);
  mounts.forEach((el, idx) => {
    if ((el as any).__mounted) return;
    try {
      (el as any).__mounted = true;
      const phone = el.dataset.phone || "2404154103";
      const wa    = el.dataset.wa    || "12404154103";
      // non-destructive mount wrapper
      const wrapper = document.createElement("div");
      el.appendChild(wrapper);
      const root = createRoot(wrapper);
      root.render(<FloatCta phone={phone} wa={wa} />);
      console.log(`[CTA] mounted #${idx}`);
    } catch (e) {
      console.warn("[CTA] mount error", e);
    }
  });
}

(function boot() {
  console.log("[CTA] boot start");
  // 1) DOM ready
  ready(mountAll);
  // 2) window load (gecikmeli gelen markup için)
  window.addEventListener("load", mountAll, { once: true });
  // 3) Mutations: dinamik eklenen mount’larý yakala
  const mo = new MutationObserver(() => mountAll());
  mo.observe(document.documentElement, { childList: true, subtree: true });
  // 4) Fallback: belirli süre sonra hâlâ yoksa kendi mount’unu yarat
  setTimeout(() => {
    if (findMounts().length === 0) {
      console.warn("[CTA] no mount found – creating fallback mount");
      const el = document.createElement("div");
      el.id = "float-cta-island";
      el.dataset.island = "float-cta";
      el.dataset.phone = "2404154103";
      el.dataset.wa = "12404154103";
      document.body.appendChild(el);
      mountAll();
    }
  }, 700);
})();