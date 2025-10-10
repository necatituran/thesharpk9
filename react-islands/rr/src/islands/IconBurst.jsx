import { useEffect } from "react";

const prefersReducedMotion = () =>
  typeof window !== "undefined" &&
  window.matchMedia &&
  window.matchMedia("(prefers-reduced-motion: reduce)").matches;

const createBurstDot = (host) => {
  const span = document.createElement("span");
  span.className = "burst-dot";
  span.style.position = "absolute";
  span.style.width = "6px";
  span.style.height = "6px";
  span.style.borderRadius = "50%";
  span.style.background = "var(--gold-500, #E5B301)";
  span.style.pointerEvents = "none";
  span.style.opacity = "0";

  const rect = host.getBoundingClientRect();
  const centerX = rect.width / 2;
  const centerY = rect.height / 2;

  const angle = Math.random() * Math.PI * 2;
  const distance = rect.width * (0.25 + Math.random() * 0.35);
  const offsetX = Math.cos(angle) * distance;
  const offsetY = Math.sin(angle) * distance;

  const startX = centerX;
  const startY = centerY;
  const endX = centerX + offsetX;
  const endY = centerY + offsetY;

  span.style.left = `${startX}px`;
  span.style.top = `${startY}px`;

  if (getComputedStyle(host).position === "static") {
    host.style.position = "relative";
  }

  host.appendChild(span);

  const animation = span.animate(
    [
      { opacity: 0, transform: "scale(0.3)" },
      { opacity: 1, transform: "scale(1)", offset: 0.3 },
      {
        opacity: 0,
        transform: `translate(${endX - startX}px, ${endY - startY}px) scale(0.3)`,
      },
    ],
    {
      duration: 600 + Math.random() * 250,
      easing: "cubic-bezier(0.33, 1, 0.68, 1)",
      fill: "forwards",
    }
  );

  animation.onfinish = () => span.remove();
};

export default function IconBurst({ target }) {
  useEffect(() => {
    if (!target || prefersReducedMotion()) return undefined;

    const nodes = Array.from(document.querySelectorAll(target));
    if (!nodes.length) return undefined;

    const handler = (event) => {
      const host = event.currentTarget.parentElement || event.currentTarget;
      const count = 6 + Math.floor(Math.random() * 3);
      for (let i = 0; i < count; i += 1) {
        createBurstDot(host);
      }
    };

    nodes.forEach((node) => {
      node.addEventListener("pointerenter", handler, { passive: true });
      node.addEventListener("focus", handler, { passive: true });
    });

    return () => {
      nodes.forEach((node) => {
        node.removeEventListener("pointerenter", handler);
        node.removeEventListener("focus", handler);
      });
    };
  }, [target]);

  return null;
}
