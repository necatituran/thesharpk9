import React from "react";
import { createRoot } from "react-dom/client";

import RevealOnScroll from "./islands/RevealOnScroll";
import ServiceHoverVideo from "./islands/ServiceHoverVideo";
import IconBurst from "./islands/IconBurst";
import Counters from "./islands/Counters";
import StepperActive from "./islands/StepperActive";
import CoverageMap from "./islands/CoverageMap";
import HealthBadge from "./islands/HealthBadge";
import VideoHoverCard from "./islands/VideoHoverCard";
import TestimonialCarousel from "./islands/TestimonialCarousel";
import FAQAccordion from "./islands/FAQAccordion";
import HeroAurora from "../hero/HeroAurora";
import ServiceBentoGrid from "./islands/ServiceBentoGrid.jsx";
import RotatingText from "./islands/RotatingText";
import AnimatedButton from "./islands/AnimatedButton";
import FloatingImage from "./islands/FloatingImage";
import AnimatedGradientBackground from "./islands/AnimatedGradientBackground";
import HeroContainer from "./islands/HeroContainer";

// Import the float CTA boot function
import "./islands/boot-float-cta";

// Extend/ensure the registry:
const registry = {
  RevealOnScroll,
  IconBurst,
  Counters,
  CoverageMap,
  ServiceHoverVideo,
  StepperActive,
  HealthBadge,
  VideoHoverCard,
  TestimonialCarousel,
  FAQAccordion,
  ServiceBentoGrid,
  HeroAurora,
  RotatingText,
  AnimatedButton,
  FloatingImage,
  AnimatedGradientBackground,
  HeroContainer,
};

// Helper: safe JSON parse
function parseProps(el) {
  const raw = el.getAttribute("data-props");
  if (!raw) return {};
  try { 
    return JSON.parse(raw); 
  }
  catch (e) {
    console.error("[Islands] Invalid JSON in data-props for", el, e);
    return {};
  }
}

// Mount helper for data-component attributes (existing behavior)
const mountComponent = () => {
  console.info("[ISlands] booting components...");
  const nodes = document.querySelectorAll("[data-component]");
  const list = Array.from(nodes).map((node) => node.dataset.component || "").filter(Boolean);
  console.info("[ISlands] found " + list.length + " component mount(s):", list);

  // Add resize listener for reveal count logging
  const logRevealCounts = () => {
    const heroNodes = document.querySelectorAll('.section--hero-services .reveal');
    const svcNodes  = document.querySelectorAll('.section--services .reveal');
    console.log('[ISlands][reveal][resize]', window.innerWidth, 'hero:', heroNodes.length, 'services:', svcNodes.length);
  };
  window.addEventListener('resize', logRevealCounts);
  logRevealCounts();

  nodes.forEach((node) => {
    const nameAttr = node.dataset.component;
    if (!nameAttr) return;

    const names = nameAttr.split(",").map((n) => n.trim()).filter(Boolean);
    names.forEach((name) => {
      const Comp = registry[name];
      if (!Comp) {
        console.warn(`[ISlands] Unknown component: ${name}`);
        return;
      }

      const key = `__islandMounted_${name}`;
      if (node[key]) return;

      const baseProps = parseProps(node);
      const props = { ...baseProps, root: node };

      try {
        console.info("[ISlands] before mount body len", document.body.innerHTML.length);

        // Special handling for HealthBadge - render into document.body
        if (name === 'HealthBadge') {
          const container = document.createElement('div');
          document.body.appendChild(container);
          const root = createRoot(container);
          root.render(React.createElement(Comp, props));
        } else {
          let mountTarget = node;
          if (node.childNodes.length > 0) {
            const wrapper = document.createElement("div");
            const existing = node.innerHTML;
            node.appendChild(wrapper);
            mountTarget = wrapper;
            if (!props.initialHTML && existing.trim()) {
              props.initialHTML = existing;
            }
          }

          const root = createRoot(mountTarget);
          root.render(React.createElement(Comp, props));
        }
        
        // Add leaflet-mounted class for CoverageMap
        if (name === 'CoverageMap') {
          const placeholder = node.closest('.map-placeholder');
          if (placeholder) {
            placeholder.classList.add('leaflet-mounted');
          }
        }
        
        // Log reveal counts for hero and services sections
        if (name === 'RevealOnScroll') {
          const heroNodes = document.querySelectorAll('.section--hero-services.reveal, .section--hero-services .reveal');
          const svcNodes  = document.querySelectorAll('.section--services .reveal, .section--services.reveal');
          console.log('[ISlands][reveal] hero nodes:', heroNodes.length, 'services nodes:', svcNodes.length);
        }

        console.info("[ISlands] mounted:", name);
        node[key] = true;
      } catch (error) {
        console.error(`[ISlands] Failed to mount ${name}`, error);
      } finally {
        console.info("[ISlands] after mount body len", document.body.innerHTML.length);
      }
    });
  });
};

// Mount helper for data-island attributes (new behavior)
function mountIslands() {
  const nodes = document.querySelectorAll("[data-island],[data-component]");
  if (nodes.length === 0) {
    console.info("[Islands] No island nodes found.");
    return;
  }
  nodes.forEach((el) => {
    const name = el.dataset.island || el.dataset.component;
    const Comp = registry[name];
    if (!Comp) {
      console.warn("[Islands] Unknown island:", name, el);
      return;
    }
    const props = parseProps(el);
    try {
      createRoot(el).render(<Comp {...props} />);
      console.info(`[Islands] Mounted ${name}`, { props, el });
    } catch (err) {
      console.error(`[Islands] Failed to mount ${name}`, err);
    }
  });
}

// Main mount function that handles both data-component and data-island
const mount = () => {
  // Mount existing data-component based islands
  mountComponent();
  
  // Mount data-island based islands
  mountIslands();
};

// DOMContentLoaded guard (keep existing if present)
if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", mount);
} else {
  mount();
}