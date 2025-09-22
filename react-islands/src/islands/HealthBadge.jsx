import React from "react";

export default function HealthBadge() {
  return (
    <div style={{
      position: "fixed", top: 8, left: 8, zIndex: 99999,
      padding: "6px 10px", borderRadius: 8, fontSize: 12,
      background: "rgba(22,163,74,.95)", color: "#fff",
      boxShadow: "0 2px 8px rgba(0,0,0,.15)"
    }}>
      ISLANDS OK
    </div>
  );
}