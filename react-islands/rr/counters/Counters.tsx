import React, { useEffect, useRef } from 'react';

interface CountersProps {
  root?: HTMLElement;
}

const Counters: React.FC<CountersProps> = ({ root }) => {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const observerRef = useRef<IntersectionObserver | null>(null);
  const nodesRef = useRef<HTMLElement[]>([]);

  useEffect(() => {
    if (!root) return;
    nodesRef.current = Array.from(root.querySelectorAll('[data-count]'));
    if (nodesRef.current.length === 0) return;

    const animate = (el: HTMLElement, final: number) => {
      const duration = 1200;
      let start: number | null = null;

      const step = (timestamp: number) => {
        if (!start) start = timestamp;
        const progress = Math.min((timestamp - start) / duration, 1);
        el.textContent = String(Math.floor(progress * final));
        if (progress < 1) {
          requestAnimationFrame(step);
        }
      };
      requestAnimationFrame(step);
    };

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const el = entry.target as HTMLElement;
            const finalCount = parseInt(el.dataset.count || '0', 10);

            if (prefersReducedMotion) {
              el.textContent = String(finalCount);
            } else {
              animate(el, finalCount);
            }
            observer.unobserve(el);
          }
        });
      },
      { threshold: 0.5 }
    );

    nodesRef.current.forEach((node) => observer.observe(node));
    observerRef.current = observer;

    return () => {
      if (observerRef.current) {
        observerRef.current.disconnect();
      }
    };
  }, [root, prefersReducedMotion]);

  return null;
};

export default Counters;