import { useEffect } from "react";
import { CountUp } from "countup.js";

// at top of file, before component:
const normalizeTargets = (val, fallbackRoot = document) => {
  if (!val) return [];
  if (Array.isArray(val)) return val.filter(Boolean);
  if (val instanceof Element) return [val];
  if (typeof val === 'string') return Array.from(fallbackRoot.querySelectorAll(val));
  return [];
};

const prefersReducedMotion = () =>
  typeof window !== "undefined" &&
  window.matchMedia &&
  window.matchMedia("(prefers-reduced-motion: reduce)").matches;

export default function Counters(props) {
  useEffect(() => {
    const rootEl = props.root || document;
    let nodes = normalizeTargets(props.target, document);
    if (!nodes.length) {
      // fallback: find [data-count] within root (or document)
      nodes = Array.from((rootEl instanceof Element ? rootEl : document).querySelectorAll('[data-count]'));
    }
    if (!nodes.length) {
      console.warn('[ISLANDS][Counters] no targets found');
      return null;
    }

    const reduceMotion = prefersReducedMotion();

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;

          const el = entry.target;
          if (el.dataset.counted === "true") {
            observer.unobserve(el);
            return;
          }

          const end = parseInt(el.dataset.count ?? el.getAttribute("data-count"), 10);
          if (Number.isNaN(end)) {
            observer.unobserve(el);
            return;
          }

          const durationAttr = parseFloat(el.dataset.duration || "");
          const duration = Number.isNaN(durationAttr) ? 1.2 : durationAttr;

          if (reduceMotion) {
            el.textContent = String(end);
            el.dataset.counted = "true";
            observer.unobserve(el);
            return;
          }

          const counter = new CountUp(el, end, {
            startVal: 0,
            duration,
            decimalPlaces: 0,
          });

          if (!counter.error) {
            counter.start(() => {
              el.dataset.counted = "true";
              observer.unobserve(el);
            });
          } else {
            console.error(counter.error);
            el.textContent = String(end);
            el.dataset.counted = "true";
            observer.unobserve(el);
          }
        });
      },
      {
        threshold: 0.2,
      }
    );

    nodes.forEach((node) => observer.observe(node));

    return () => {
      observer.disconnect();
    };
  }, [props.target, props.root]);

  return null;
}