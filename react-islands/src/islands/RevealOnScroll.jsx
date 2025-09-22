import React, { useEffect, useRef } from "react";
import { useInView } from "react-intersection-observer";

const prefersReducedMotion = () =>
  typeof window !== "undefined" &&
  window.matchMedia &&
  window.matchMedia("(prefers-reduced-motion: reduce)").matches;

const applyReveal = (targets) => {
  targets.forEach((node) => {
    node.classList.add("is-revealed");
    node.classList.remove("is-hidden");
  });
};

export default function RevealOnScroll({ target, rootMargin = "0px 0px -10% 0px" }) {
  const wrapperRef = useRef(null);
  const { ref, inView } = useInView({ rootMargin, triggerOnce: true });

  useEffect(() => {
    if (!wrapperRef.current) return;

    const root = wrapperRef.current.parentElement;
    if (!root) return;

    let nodes = [];
    if (target) {
      try {
        nodes = Array.from(root.querySelectorAll(target));
      } catch (error) {
        console.warn(`RevealOnScroll: invalid selector "${target}"`, error);
        nodes = [];
      }
    } else {
      nodes = [root];
    }

    if (prefersReducedMotion()) {
      applyReveal(nodes);
      return;
    }

    if (inView) {
      applyReveal(nodes);
    } else {
      nodes.forEach((node) => {
        node.classList.add("is-hidden");
      });
    }
  }, [inView, target]);

  return <span ref={(node) => { wrapperRef.current = node; ref(node); }} aria-hidden="true" />;
}

