import React, { useCallback, useEffect, useMemo, useRef } from "react";

function useCardObserver(enabled) {
  const observerRef = useRef(null);
  const trackedNodes = useRef(new Set());

  useEffect(() => {
    if (!enabled) {
      trackedNodes.current.forEach((node) => {
        if (node) {
          node.classList.add("is-in");
        }
      });
      if (observerRef.current) {
        observerRef.current.disconnect();
        observerRef.current = null;
      }
    }
  }, [enabled]);

  useEffect(() => () => {
    if (observerRef.current) {
      observerRef.current.disconnect();
      observerRef.current = null;
    }
    trackedNodes.current.clear();
  }, []);

  return useCallback(
    (node) => {
      if (!node) {
        return;
      }

      trackedNodes.current.add(node);

      if (!enabled) {
        node.classList.add("is-in");
        return;
      }

      if (!observerRef.current) {
        observerRef.current = new IntersectionObserver(
          (entries) => {
            entries.forEach((entry) => {
              if (entry.isIntersecting) {
                entry.target.classList.add("is-in");
              } else {
                entry.target.classList.remove("is-in");
              }
            });
          },
          { threshold: 0.2 }
        );
      }

      observerRef.current.observe(node);
    },
    [enabled]
  );
}

function normalizeCards(rawCards) {
  if (!Array.isArray(rawCards)) {
    return [];
  }

  return rawCards
    .map((card) => card || {})
    .map((card) => {
      const media = card.media || {};
      const mediaSrc = media.img || media.src || card.image || card.mediaUrl || null;
      const mediaAlt = media.alt || card.mediaAlt || card.title || "";
      const eyebrow =
        (typeof card.eyebrow === "string" && card.eyebrow) || card.eyebrow?.label || card.eyebrow?.text || null;
      const session = card.session || card.meta || card.subtitle || null;
      const dek = card.dek || card.desc || card.description || null;
      const bullets = Array.isArray(card.bullets) ? card.bullets : [];
      const cta = card.cta || {};

      return {
        id: card.id,
        title: card.title || "",
        eyebrow,
        session,
        dek,
        bullets,
        cta: {
          href: cta.href || card.href || "#contact",
          label: cta.label || card.ctaLabel || "Learn more / Book",
        },
        media: mediaSrc
          ? {
              src: mediaSrc,
              alt: mediaAlt,
            }
          : null,
      };
    });
}

export default function ServiceBentoGrid(incomingProps = {}) {
  const nestedProps =
    incomingProps && typeof incomingProps.props === "object" && !Array.isArray(incomingProps.props)
      ? incomingProps.props
      : {};

  const cards = useMemo(() => {
    if (Array.isArray(incomingProps.cards) && incomingProps.cards.length) return incomingProps.cards;
    if (Array.isArray(nestedProps.cards) && nestedProps.cards.length) return nestedProps.cards;
    return [];
  }, [incomingProps.cards, nestedProps.cards]);

  const normalizedCards = useMemo(() => normalizeCards(cards), [cards]);

  const allowMotionProp =
    typeof incomingProps.allowMotion === "boolean"
      ? incomingProps.allowMotion
      : typeof nestedProps.allowMotion === "boolean"
        ? nestedProps.allowMotion
        : false;

  const motionOkay =
    allowMotionProp ||
    (typeof document !== "undefined" && document.documentElement.classList.contains("motion-okay"));

  const setObserverRef = useCardObserver(motionOkay);

  const rootNode = incomingProps.root || nestedProps.root || null;
  useEffect(() => {
    if (!rootNode) return;
    const fallback = rootNode.querySelector("[data-fallback]");
    if (fallback) fallback.remove();
  }, [rootNode]);

  const patternClass = normalizedCards.length === 4 ? "svc-bento--p4-3plus1" : "";
  const animationClass = motionOkay ? "is-animated" : "";

  if (!normalizedCards.length) {
    return null;
  }

  return (
    <div className={`svc-bento ${patternClass} ${animationClass}`.trim()}>
      <div className="container">
        <h2 className="section-title">Service Categories</h2>
        <div className="svc-bento__grid">
          {normalizedCards.map((card, index) => (
            <article
              key={card.id || index}
              className="svc-bento__card"
              ref={setObserverRef}
              style={{ "--i": index }}
            >
              {card.media ? (
                <div className="svc-bento__media">
                  <img src={card.media.src} alt={card.media.alt} loading="lazy" />
                </div>
              ) : null}
              <div className="svc-bento__body">
                {card.eyebrow ? (
                  <div className="svc-bento__eyebrow">
                    <span className="svc-bento__pill">
                      <span className="svc-bento__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                          <path d="M12 2l3 6 6 .9-4.5 4.2L18 20l-6-3.3L6 20l1.5-6.9L3 8.9 9 8l3-6z" />
                        </svg>
                      </span>
                      <span className="svc-bento__pill-text">{card.eyebrow}</span>
                    </span>
                  </div>
                ) : null}
                {card.title ? <h3 className="svc-bento__title">{card.title}</h3> : null}
                {card.session ? <div className="svc-bento__meta">{card.session}</div> : null}
                {card.dek ? <p className="svc-bento__dek">{card.dek}</p> : null}
                {card.bullets.length ? (
                  <ul className="svc-bento__bullets">
                    {card.bullets.map((bullet, bulletIndex) => (
                      <li key={`${card.id || index}-bullet-${bulletIndex}`}>{bullet}</li>
                    ))}
                  </ul>
                ) : null}
              </div>
              <div className="svc-bento__footer">
                <a className="svc-bento__cta" href={card.cta.href} rel="nofollow">
                  {card.cta.label}
                </a>
              </div>
            </article>
          ))}
        </div>
      </div>
    </div>
  );
}
