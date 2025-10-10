import React, { useEffect } from "react";

export default function FAQAccordion({ root }) {
  // Enhance <details> for subtle animation
  useEffect(() => {
    root.querySelectorAll("details").forEach(d => {
      d.addEventListener("toggle", () => {
        if (d.open) d.classList.add("is-open"); else d.classList.remove("is-open");
      });
    });
  }, [root]);
  return null; // behavior-only
}