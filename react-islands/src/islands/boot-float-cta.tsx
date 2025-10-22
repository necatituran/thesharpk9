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

// DISABLED - Replaced with sticky-contact buttons component
console.log("[CTA] Float CTA island disabled - using sticky-contact buttons instead");