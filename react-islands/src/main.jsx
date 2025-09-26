import { createRoot } from "react-dom/client";

// Islands (adjust paths if your folders differ)
import RevealOnScroll from "./islands/RevealOnScroll";
import ServiceHoverVideo from "./islands/ServiceHoverVideo";
import HealthBadge from "./islands/HealthBadge";
import VideoHoverCard from "./islands/VideoHoverCard";
import ServiceBentoGrid from "./islands/ServiceBentoGrid.jsx";
import RotatingText from "./islands/RotatingText";
import AnimatedButton from "./islands/AnimatedButton";
import FloatingImage from "./islands/FloatingImage";
import AnimatedGradientBackground from "./islands/AnimatedGradientBackground";
import HeroContainer from "./islands/HeroContainer";

// Sibling feature dirs
import IconBurst from "../iconburst/IconBurst";
import Counters from "../counters/Counters";
import StepperActive from "../stepper/StepperActive";
import CoverageMap from "../coverage/CoverageMap";
import TestimonialCarousel from "../testimonials/TestimonialCarousel";
import HeroAurora from "../hero/HeroAurora";
import ServicesGrid from "../services/ServicesGrid";

// Optional boot file (keep if needed)
import "./islands/boot-float-cta";

// Central registry
const registry = {
  RevealOnScroll,
  ServiceHoverVideo,
  HealthBadge,
  VideoHoverCard,
  ServiceBentoGrid,
  RotatingText,
  AnimatedButton,
  FloatingImage,
  AnimatedGradientBackground,
  HeroContainer,

  IconBurst,
  Counters,
  StepperActive,
  CoverageMap,
  TestimonialCarousel,
  HeroAurora,
  ServicesGrid,
};

// Safe JSON parse with small StepperActive normalization
function parseProps(el, name) {
  const raw = el.getAttribute("data-props");
  if (!raw) return {};
  try {
    const parsed = JSON.parse(raw);

    // Normalize StepperActive thresholds if provided as CSV string
    if (name === "StepperActive" && typeof parsed.thresholds === "string") {
      parsed.thresholds = parsed.thresholds
        .split(",")
        .map((s) => Number(s.trim()))
        .filter((n) => !Number.isNaN(n));
    }

    return parsed;
  } catch (e) {
    console.error("[Islands] Invalid JSON in data-props for", el, e);
    return {};
  }
}

// Mount a single island/component on a node exactly once
function mountOne(el, name) {
  const Comp = registry[name];
  if (!Comp) {
    console.warn("[Islands] Unknown island:", name, el);
    return;
  }

  // Per-element per-component mount guard
  const key = `__islandMounted_${name}`;
  if (el[key]) return;

  const baseProps = parseProps(el, name);
  const props = { ...baseProps, root: el };

  try {
    // Special: HealthBadge renders into body (floating UI)
    if (name === "HealthBadge") {
      const container = document.createElement("div");
      document.body.appendChild(container);
      const root = createRoot(container);
      root.render(<Comp {...props} />);
      el[key] = true;
      return;
    }

    // Normal mount: create an inner wrapper so existing HTML remains accessible if needed
    let mountTarget = el;
    if (el.childNodes && el.childNodes.length > 0) {
      const wrapper = document.createElement("div");
      const existing = el.innerHTML;
      el.appendChild(wrapper);
      mountTarget = wrapper;

      if (!props.initialHTML && existing && existing.trim()) {
        props.initialHTML = existing;
      }
    }

    const root = createRoot(mountTarget);
    root.render(<Comp {...props} />);

    // CoverageMap: add a helper class once mounted
    if (name === "CoverageMap") {
      const placeholder = el.closest(".map-placeholder");
      if (placeholder) placeholder.classList.add("leaflet-mounted");
    }

    el[key] = true;
  } catch (err) {
    console.error(`[Islands] Failed to mount ${name}`, err);
  }
}

// Unified mount (prevents double mounting)
function mountAll() {
  // Single query selector for both data attributes
  const nodes = document.querySelectorAll("[data-island], [data-component]");
  if (!nodes.length) {
    return;
  }

  nodes.forEach((el) => {
    // Prefer data-island over data-component to avoid double rendering
    const islandName = el.getAttribute("data-island");
    const componentNames = el.getAttribute("data-component");

    if (islandName) {
      // Single data-island case
      mountOne(el, islandName);
    } else if (componentNames) {
      // Handle comma-separated data-component values
      componentNames
        .split(",")
        .map((name) => name.trim())
        .filter(Boolean)
        .forEach((name) => mountOne(el, name));
    }
  });
}

// Boot
if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", mountAll);
} else {
  mountAll();
}