import React, {useEffect, useRef, useState} from "react";

type CTA = { label: string; href: string; variant?: "primary"|"ghost" };
type Props = {
  title: string;
  subtitle?: string;
  badges?: string[];       // e.g. ["★ 4.9/5 average", "Insured & CPR/First Aid trained"]
  ctas?: CTA[];            // e.g. [{label:"Call (240) 415-4103", href:"tel:2404154103", variant:"primary"}]
  note?: string;           // small muted line under CTAs
  videoSrc?: string;       // Optional background video source
};

function useInViewOnce(offset = 0.25) {
  const ref = useRef(null);
  const [inView, setInView] = useState(false);
  useEffect(() => {
    const el = ref.current; if (!el) return;
    const io = new IntersectionObserver(([e]) => {
      if (e.isIntersecting) { setInView(true); io.disconnect(); }
    }, { rootMargin: "0px", threshold: offset });
    io.observe(el);
    return () => io.disconnect();
  }, []);
  return { ref, inView };
}

export default function HeroAurora({ title, subtitle, badges = [], ctas = [], note, videoSrc }: Props) {
  const { ref, inView } = useInViewOnce(0.35);
  return (
    <section className={`hero hero--aurora ${inView ? "is-revealed" : "reveal"}`} ref={ref}>
      {videoSrc && (
        <video className="hero__video" autoPlay loop muted playsInline aria-hidden="true" preload="none" poster="">
          <source src={videoSrc} type="video/mp4" />
        </video>
      )}
      <div className="c-hero__overlay" aria-hidden="true" />
      <div className="container c-hero__content">
        <h1 className="c-hero__title">{title}</h1>
        {subtitle && <p className="c-hero__subtitle">{subtitle}</p>}
        {(badges.length > 0 || note) && (
          <div className="hero__meta">
            {badges.length > 0 && <span className="hero__badges">{badges.join("  •  ")}</span>}
            {note && <span className="hero__note">{note}</span>}
          </div>
        )}
      </div>
      {ctas.length > 0 && (
        <div className="hero__cta-footer">
          <div className="container c-hero__ctas">
            {ctas.map((c, i) => (
              <a key={i}
                 className={`btn ${c.variant === "ghost" ? "btn-ghost" : "btn-primary"} btn-large shine`}
                 href={c.href}
                 aria-label={c.label}>
                {c.label}
              </a>
            ))}
          </div>
        </div>
      )}
    </section>
  );
}