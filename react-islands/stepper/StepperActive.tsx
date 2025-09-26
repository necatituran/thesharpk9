import { useEffect } from "react";

type StepperActiveProps = {
  root?: HTMLElement | null;
  rootMargin?: string;               // default "-35% 0px -60% 0px"
  thresholds?: number[];             // default [0, 0.1, 0.25, 0.5, 0.75, 1]
  containerSelector?: string;        // default ".stepper--h"
  stepSelector?: string;             // default ".stepper--h .step[data-for]"
  progressBarSelector?: string;      // optional: updates width as ((idx+1)/total)*100
};

export default function StepperActive({
  root,
  rootMargin = "-35% 0px -60% 0px",
  thresholds,
  containerSelector = ".stepper--h",
  stepSelector = ".stepper--h .step[data-for]",
  progressBarSelector,
}: StepperActiveProps) {
  useEffect(() => {
    const container =
      (root?.closest(containerSelector) as HTMLElement | null) ||
      (document.querySelector(containerSelector) as HTMLElement | null) ||
      document.body;

    if (!container) return;

    const steps = Array.from(
      container.querySelectorAll<HTMLElement>(stepSelector)
    );
    if (steps.length === 0) return;

    const targets = steps
      .map((step) => {
        const sel = step.dataset.for;
        if (!sel) return null;
        try {
          const section = document.querySelector(sel) as HTMLElement | null;
          return section ? { step, section } : null;
        } catch (err) {
          console.warn(`StepperActive: invalid selector "${sel}"`, err);
          return null;
        }
      })
      .filter((x): x is { step: HTMLElement; section: HTMLElement } => Boolean(x));

    if (targets.length === 0) return;

    const bar = progressBarSelector
      ? (container.querySelector(progressBarSelector) as HTMLElement | null)
      : null;

    const defaultThresholds = [0, 0.01, 0.1, 0.25, 0.5];
    const io = new IntersectionObserver(
      (entries) => {
        const visible = entries
          .filter((e) => e.isIntersecting)
          .sort((a, b) => (b.intersectionRatio || 0) - (a.intersectionRatio || 0));
        if (visible.length === 0) return;

        const top = visible[0].target as HTMLElement;
        const index = targets.findIndex((t) => t.section === top);
        console.info('[StepperActive] visible top:', top?.id, 'index=', index);
        if (index === -1) return;

        // toggle active class
        steps.forEach((s, i) => s.classList.toggle("is-active", i === index));

        // progress bar
        if (bar) {
          const pct = Math.max(0, Math.min(100, Math.round(((index + 1) / steps.length) * 100)));
          const reduce = window.matchMedia?.("(prefers-reduced-motion: reduce)").matches;
          if (reduce) {
            bar.style.transition = "none";
            bar.style.width = pct + "%";
          } else {
            bar.style.width = pct + "%";
          }
          bar.setAttribute("aria-valuemin", "0");
          bar.setAttribute("aria-valuemax", "100");
          bar.setAttribute("aria-valuenow", String(pct));
          bar.setAttribute("role", "progressbar");
        }
      },
      {
        root: null,
        rootMargin,
        threshold: Array.isArray(thresholds) && thresholds.length > 0 ? thresholds : defaultThresholds,
      }
    );

    console.info('[StepperActive] container:', container);
    console.info('[StepperActive] steps:', steps.length, 'selector=', stepSelector);
    console.info('[StepperActive] targets:', targets.length);

    targets.forEach(({ section }) => io.observe(section));
    return () => io.disconnect();
  }, [root, rootMargin, thresholds, containerSelector, stepSelector, progressBarSelector]);

  return null; // controller island
}