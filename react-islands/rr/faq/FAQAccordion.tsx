import React, { useEffect } from 'react';

interface FAQAccordionProps {
  root?: HTMLElement;
}

const FAQAccordion: React.FC<FAQAccordionProps> = ({ root }) => {
  useEffect(() => {
    if (!root) return;

    const detailsElements = Array.from(root.querySelectorAll('details'));
    if (detailsElements.length === 0) return;

    const handleClick = (event: Event) => {
      const target = event.target as HTMLElement;
      const details = target.closest('details');
      if (details && details.hasAttribute('open')) {
        event.preventDefault(); // Prevent default closing
        
        // Smooth scroll into view
        setTimeout(() => {
          details.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 0);
      }
    };

    detailsElements.forEach(details => {
      const summary = details.querySelector('summary');
      if (summary) {
        summary.addEventListener('click', handleClick);
      }
    });

    return () => {
      detailsElements.forEach(details => {
        const summary = details.querySelector('summary');
        if (summary) {
          summary.removeEventListener('click', handleClick);
        }
      });
    };
  }, [root]);

  return null;
};

export default FAQAccordion;