import { mountFloatCta } from "./FloatCta";

console.log("[CTA] boot start");

function boot() {
  const nodes = document.querySelectorAll<HTMLElement>("[data-float-cta]");
  console.log("[CTA] mounts found=", nodes.length);
  nodes.forEach((el, index) => {
    console.log("[CTA] mounting at", el, "dataset=", { ...el.dataset });
    mountFloatCta(el);
    const renderedRoot = el.firstElementChild as HTMLElement | null;
    if (renderedRoot) {
      console.log("[CTA] mount finished", index, "root classes=", renderedRoot.className);
    } else {
      console.warn("[CTA] mount finished", index, "but no rendered root found");
    }
  });
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", boot);
} else {
  boot();
}
