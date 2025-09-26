import React, { useEffect } from 'react';

interface StepperActiveProps {
  /** Mounting element is passed from main.jsx as `root` (optional) */
  root?: HTMLElement | null;
  /** IO rootMargin; defaults to "-35% 0px -60% 0px" (like original) */
  rootMargin?: string;
  /** IO thresholds; if omitted, uses [0, 0.1, 0.25, 0.5, 0.75, 1] */
  thresholds?: number[];
  /** Limits search to a container; default ".stepper--h" */
  containerSelector?: string;
  /** Selector for steps; default ".stepper--h .step[data-for]" */
  stepSelector?: string;
  /** Optional selector for a progress bar to update */
  progressBarSelector?: string;
}

/**
 * StepperActive
 * A controller island (renders nothing) that highlights the current step
 * based on which target section is most visible in the viewport.
 */
const StepperActive: React.FC<StepperActiveProps> = ({
  root,
  rootMargin = "-35% 0px -60% 0px",
  thresholds,
  containerSelector = ".stepper--h",
  stepSelector = ".stepper--h .step[data-for]",
  progressBarSelector,
}) => {
  useEffect(() => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Find the nearest stepper container relative to the mounting root
    const container =
      (root?.closest(containerSelector) as HTMLElement | null) ||
      (document.querySelector(containerSelector) as HTMLElement | null) ||
      document.body;

    if (!container) return;

    const stepNodes = Array.from(
      container.querySelectorAll<HTMLElement>(stepSelector)
    );

    if (stepNodes.length === 0) return;

    // Resolve data-for selectors to sections
    const targets = stepNodes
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

    const defaultThresholds = [0, 0.1, 0.25, 0.5, 0.75, 1];
    const io = new IntersectionObserver(
      (entries) => {
        // Choose the most visible observed section
        const visible = entries
          .filter((e) => e.isIntersecting)
          .sort((a, b) => (b.intersectionRatio || 0) - (a.intersectionRatio || 0));

        if (visible.length === 0) return;

        const top = visible[0].target as HTMLElement;
        // Find matching step for the top-most visible section
        const match = targets.find((t) => t.section === top);
        if (!match) return;

        // Toggle "is-active" class
        stepNodes.forEach((s) => s.classList.toggle("is-active", s === match.step));

        // Update progress bar if selector is provided
        if (progressBarSelector) {
          const progressBar = document.querySelector(progressBarSelector) as HTMLElement | null;
          if (progressBar) {
            const activeIndex = stepNodes.findIndex(s => s === match.step);
            const totalSteps = stepNodes.length;
            if (activeIndex !== -1) {
              const progress = ((activeIndex + 1) / totalSteps) * 100;
              if (prefersReducedMotion) {
                progressBar.style.transition = 'none';
              }
              progressBar.style.width = `${progress}%`;
              if (prefersReducedMotion) {
                // Force reflow to apply width change instantly
                void progressBar.offsetWidth;
                progressBar.style.transition = '';
              }
            }
          }
        }
      },
      {
        root: null,
        rootMargin,
        threshold: Array.isArray(thresholds) && thresholds.length > 0 ? thresholds : defaultThresholds,
      }
    );

    targets.forEach(({ section }) => io.observe(section));

    return () => {
      io.disconnect();
    };
  }, [root, rootMargin, thresholds, containerSelector, stepSelector, progressBarSelector]);

  // Controller island: no UI
  return null;
};

export default StepperActive;