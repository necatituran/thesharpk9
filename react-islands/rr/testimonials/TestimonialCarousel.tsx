import React, { useEffect, useRef } from 'react';

interface TestimonialCarouselProps {
  root?: HTMLElement;
}

const TestimonialCarousel: React.FC<TestimonialCarouselProps> = ({ root }) => {
  const intervalRef = useRef<ReturnType<typeof setTimeout> | null>(null);
  const cardsRef = useRef<HTMLElement[]>([]);
  let currentIndex = 0;

  const showCard = (index: number) => {
    cardsRef.current.forEach((card, i) => {
      card.classList.toggle('carousel-active', i === index);
    });
  };

  const nextCard = () => {
    currentIndex = (currentIndex + 1) % cardsRef.current.length;
    showCard(currentIndex);
  };

  const start = () => {
    if (intervalRef.current) clearInterval(intervalRef.current);
    intervalRef.current = setInterval(nextCard, 4000);
  };

  const stop = () => {
    if (intervalRef.current) clearInterval(intervalRef.current);
  };

  useEffect(() => {
    if (!root) return;
    cardsRef.current = Array.from(root.querySelectorAll('.t-card'));
    if (cardsRef.current.length === 0) return;

    showCard(0);
    start();

    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    root.addEventListener('focusin', stop);
    root.addEventListener('focusout', start);

    return () => {
      stop();
      root.removeEventListener('mouseenter', stop);
      root.removeEventListener('mouseleave', start);
      root.removeEventListener('focusin', stop);
      root.removeEventListener('focusout', start);
    };
  }, [root]);

  return null;
};

export default TestimonialCarousel;