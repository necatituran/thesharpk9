  import React, { useEffect, useState } from "react";
  import { motion, useScroll, useTransform } from "framer-motion";
  import RotatingText from "./RotatingText";
  import AnimatedButton from "./AnimatedButton";
  import FloatingImage from "./FloatingImage";
  import AnimatedGradientBackground from "./AnimatedGradientBackground";

  const useCountUp = (target = 0, duration = 1200) => {
    const [value, setValue] = useState(0);

    useEffect(() => {
      let raf;
      const start = 0;
      const startTime = performance.now();

      const step = (now) => {
        const progress = Math.min(1, (now - startTime) / duration);
        const eased = 1 - Math.pow(1 - progress, 3);
        const nextValue = Math.round(start + (target - start) * eased);
        setValue(nextValue);
        if (progress < 1) {
          raf = requestAnimationFrame(step);
        }
      };

      raf = requestAnimationFrame(step);

      return () => {
        if (raf) {
          cancelAnimationFrame(raf);
        }
      };
    }, [target, duration]);

    return value;
  };

  const HeroBadge = ({ text, style }) => {
    const { scrollY } = useScroll();
    const y = useTransform(scrollY, [0, 600], [0, -40]);

    return (
      <motion.div className="hero-badge" style={{ y, ...style }}>
        <span>{text}</span>
      </motion.div>
    );
  };

  const DEFAULT_CTAS = [
    { label: "Our Services", href: "/our-services", variant: "primary" },
    { label: "Make Appointment", href: "/contact", variant: "secondary" }
  ];

  const HeroStat = ({ value, suffix = "", label }) => {
    const parsedValue = Number(value);
    const numericTarget = Number.isFinite(parsedValue) ? parsedValue : 0;
    const count = useCountUp(numericTarget);
    const displayValue = Number.isFinite(count)
      ? count.toLocaleString()
      : "0";

    return (
      <div className="stat">
        <div className="stat-value">
          {displayValue}
          {suffix}
        </div>
        <div className="stat-label">{label}</div>
      </div>
    );
  };

  const HeroContainer = ({
    headlineStatic = "Pet",
    rotatingWords = ["Care", "Health", "Happiness"],
    subcopy,
    subtitle,
    ctas,
    stats,
    badges,
    footnote,
    theme = "green"
  }) => {
    const heroClasses = ["hero"];
    if (theme === "cream") {
      heroClasses.push("theme-cream");
    }

    const resolvedSubcopy = subcopy || subtitle;
    const resolvedCtas = Array.isArray(ctas) && ctas.length ? ctas : DEFAULT_CTAS;
    const statItems = Array.isArray(stats) ? stats.filter(Boolean).slice(0, 3) : [];
    const badgeItems = Array.isArray(badges) ? badges.filter(Boolean).slice(0, 3) : [];

    return (
      <section className={`hero ${theme === 'cream' ? 'theme-cream' : ''}`}>
        <div className="animated-gradient hero-grid">
          <div className="left">
            <div className="glass-wrap">
              <RotatingText headlineStatic={headlineStatic} words={rotatingWords} />
              {resolvedSubcopy && <p className="hero-subcopy">{resolvedSubcopy}</p>}
              <div className="cta-row">
                {resolvedCtas.map((cta, index) => (
                  <AnimatedButton
                    key={`${cta.label || "cta"}-${index}`}
                    label={cta.label}
                    href={cta.href}
                    variant={cta.variant || (index === 0 ? "primary" : "secondary")}
                    onClick={cta.onClick}
                  />
                ))}
              </div>
              {footnote && <p className="hero-footnote">{footnote}</p>}
              {statItems.length > 0 && (
                <div className="hero-stats">
                  {statItems.map((stat, index) => (
                    <HeroStat
                      key={`${stat.label || "stat"}-${index}`}
                      value={stat.value}
                      suffix={stat.suffix}
                      label={stat.label}
                    />
                  ))}
                </div>
              )}
            </div>
          </div>

          <div className="right hero-visual">
            <div className="dog-stage">
              <div className="dog-frame" aria-hidden="true"></div>
              <FloatingImage
                className="floating-image"
                src="/wp-content/themes/petcare-wp-theme/assets/images/hero_png.png"
                alt="Happy dog"
              />
              <div className="badge-stack">
                {badgeItems.map((badge, index) => (
                  <div className="hero-badge" key={index}>
                    <span>{badge}</span>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
      </section>
    );
  };

  export default HeroContainer;