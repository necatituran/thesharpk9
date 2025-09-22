export default function StepperActive() {
  if (StepperActive.__mounted) return;
  StepperActive.__mounted = true;

  const steps = Array.from(document.querySelectorAll(".stepper--h .step[data-for]"));
  if (!steps.length) return;

  const targets = steps
    .map((step) => {
      const selector = step.dataset.for;
      if (!selector) return null;
      try {
        const section = document.querySelector(selector);
        return section ? { step, section } : null;
      } catch (error) {
        console.warn(`StepperActive: invalid selector "${selector}"`, error);
        return null;
      }
    })
    .filter(Boolean);

  if (!targets.length) return;

  const setActive = (stepElement) => {
    steps.forEach((step) => {
      step.classList.toggle("is-active", step === stepElement);
    });
  };

  const observer = new IntersectionObserver(
    (entries) => {
      const visible = entries
        .filter((entry) => entry.isIntersecting)
        .sort((a, b) => b.intersectionRatio - a.intersectionRatio);

      if (visible.length) {
        const match = targets.find(({ section }) => section === visible[0].target);
        if (match) {
          setActive(match.step);
        }
      }
    },
    {
      root: null,
      rootMargin: "-35% 0px -60% 0px",
      threshold: [0, 0.1, 0.25, 0.5, 0.75, 1],
    }
  );

  targets.forEach(({ section }) => observer.observe(section));
}
