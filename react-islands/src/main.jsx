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

// Import the float CTA boot function
import "./islands/boot-float-cta";

const registry = {
  RevealOnScroll: { kind: "react", mod: RevealOnScroll },
  IconBurst: { kind: "react", mod: IconBurst },
  Counters: { kind: "react", mod: Counters },
  CoverageMap: { kind: "react", mod: CoverageMap },
  ServiceHoverVideo: { kind: "behavior", mod: ServiceHoverVideo },
  StepperActive: { kind: "behavior", mod: StepperActive },
  HealthBadge: { kind: "react", mod: HealthBadge },
  VideoHoverCard: { kind: "react", mod: VideoHoverCard },
  TestimonialCarousel: { kind: "react", mod: TestimonialCarousel },
  FAQAccordion: { kind: "react", mod: FAQAccordion },
  HeroAurora: { kind: "react", mod: HeroAurora },
};

// Helper function to parse data-target attribute
function parseTargetAttr(val, root = document) {
  if (!val || typeof val !== 'string') return [];
  const s = val.trim();

  // 1) Önce selector olarak dene
  try {
    return Array.from(root.querySelectorAll(s));
  } catch (_) {}

  // 2) JSON dene
  try {
    const parsed = JSON.parse(s);
    const arr = Array.isArray(parsed) ? parsed : [parsed];
    return arr.flatMap(sel => Array.from(root.querySelectorAll(String(sel))));
  } catch (e2) {
    console.warn('[ISLANDS] parseTargetAttr: neither selector nor JSON ->', val);
    return [];
  }
}

const camelCaseDataset = (dataset) => {
  const props = {};
  for (const [key, value] of Object.entries(dataset)) {
    if (key === "component") continue;
    const camelKey = key.replace(/-([a-z])/g, (_, char) => char.toUpperCase());
    props[camelKey] = value;
  }
  return props;
};

const coerceValue = (value) => {
  if (value === "true") return true;
  if (value === "false") return false;
  if (value === "null") return null;
  if (!Number.isNaN(Number(value)) && value.trim() !== "") return Number(value);
  if ((value.startsWith("{") && value.endsWith("}")) || (value.startsWith("[") && value.endsWith("]"))) {
    try {
      return JSON.parse(value);
    } catch (error) {
      console.warn("[ISLANDS] JSON parse failed", value, error);
    }
  }
  return value;
};

const mapDatasetToProps = (dataset) => {
  const camel = camelCaseDataset(dataset);
  Object.keys(camel).forEach((key) => {
    // IMPORTANT: do not coerce "target"; we parse it with parseTargetAttr.
    if (key === 'target') return;
    camel[key] = coerceValue(camel[key]);
  });
  return camel;
};

// Mount helper for data-component attributes (existing behavior)
const mountComponent = () => {
  console.info("[ISLANDS] booting components...");
  const nodes = document.querySelectorAll("[data-component]");
  const list = Array.from(nodes).map((node) => node.dataset.component || "").filter(Boolean);
  console.info("[ISLANDS] found " + list.length + " component mount(s):", list);

  // Add resize listener for reveal count logging
  const logRevealCounts = () => {
    const heroNodes = document.querySelectorAll('.section--hero-services .reveal');
    const svcNodes  = document.querySelectorAll('.section--services .reveal');
    console.log('[ISLANDS][reveal][resize]', window.innerWidth, 'hero:', heroNodes.length, 'services:', svcNodes.length);
  };
  window.addEventListener('resize', logRevealCounts);
  logRevealCounts();

  nodes.forEach((node) => {
    const nameAttr = node.dataset.component;
    if (!nameAttr) return;

    const names = nameAttr.split(",").map((n) => n.trim()).filter(Boolean);
    names.forEach((name) => {
      const def = registry[name];
      if (!def) {
        console.warn(`[ISLANDS] Unknown component: ${name}`);
        return;
      }

      const key = `__islandMounted_${name}`;
      if (node[key]) return;

      const baseProps = mapDatasetToProps(node.dataset);
      const props = { ...baseProps, root: node };

      // Handle data-target parsing more robustly
      if (node.hasAttribute("data-target")) {
        const raw = node.getAttribute("data-target");
        const target = parseTargetAttr(raw);
        props.target = target;
      }

      try {
        console.info("[ISLANDS] before mount body len", document.body.innerHTML.length);

        if (def.kind === "react") {
          if (!props.initialHTML && node.innerHTML.trim()) {
            props.initialHTML = node.innerHTML;
          }
          if (!props.id && node.id) {
            props.id = node.id;
          }

          // Special handling for HealthBadge - render into document.body
          if (name === 'HealthBadge') {
            const container = document.createElement('div');
            document.body.appendChild(container);
            const root = createRoot(container);
            root.render(React.createElement(def.mod, props));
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
            root.render(React.createElement(def.mod, props));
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
            console.log('[ISLANDS][reveal] hero nodes:', heroNodes.length, 'services nodes:', svcNodes.length);
          }
        } else if (def.kind === "behavior") {
          def.mod(props);
        }

        console.info("[ISLANDS] mounted:", name);
        node[key] = true;
      } catch (error) {
        console.error(`[ISLANDS] Failed to mount ${name}`, error);
      } finally {
        console.info("[ISLANDS] after mount body len", document.body.innerHTML.length);
      }
    });
  });
};

// Mount helper for data-island attributes (new behavior for HeroAurora)
function mountIsland(name, Comp) {
  document.querySelectorAll(`[data-island="${name}"]`).forEach(node => {
    const json = node.getAttribute("data-props") || "{}";
    let props = {};
    try { props = JSON.parse(json); } catch {}
    const root = createRoot(node);
    root.render(React.createElement(Comp, props));
  });
}

// Main mount function that handles both data-component and data-island
const mount = () => {
  // Mount existing data-component based islands
  mountComponent();
  
  // Mount data-island based islands
  console.info("[ISLANDS] mounting islands...");
  mountIsland("HeroAurora", HeroAurora);
};

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", mount);
} else {
  mount();
}