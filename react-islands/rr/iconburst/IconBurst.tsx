import React, { useEffect, useRef } from 'react';

interface IconBurstProps {
  target?: string;
  root?: HTMLElement;
}

const IconBurst: React.FC<IconBurstProps> = ({ target, root }) => {
  const observerRef = useRef<IntersectionObserver | null>(null);

  useEffect(() => {
    if (!target) return;

    const targetElement = document.querySelector(target);
    if (!targetElement) {
      console.warn(`[IconBurst] Target element "${target}" not found.`);
      return;
    }

    const icons = Array.from(targetElement.querySelectorAll('img, [class*="icon"]'));
    if (icons.length === 0) return;

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            icons.forEach((icon, i) => {
              setTimeout(() => {
                icon.classList.add('burst-once');
                setTimeout(() => icon.classList.remove('burst-once'), 1200);
              }, i * 100);
            });
            // No need to unobserve, let it burst every time it enters view
          }
        });
      },
      { threshold: 0.5 }
    );

    observer.observe(targetElement);
    observerRef.current = observer;

    return () => {
      if (observerRef.current) {
        observerRef.current.disconnect();
      }
    };
  }, [target]);

  return null; // This component does not render anything itself
};

export default IconBurst;