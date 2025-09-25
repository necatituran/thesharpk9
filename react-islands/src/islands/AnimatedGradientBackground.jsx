import React from "react";
import { motion } from "framer-motion";

const AnimatedGradientBackground = ({ children, theme = "green" }) => {
  return (
    <div className={`animated-gradient ${theme === 'cream' ? 'theme-cream' : ''}`}>
      <motion.div
        aria-hidden
        style={{
          position: "absolute",
          inset: 0,
          background:
            "radial-gradient(45% 45% at 50% 50%, rgba(255,255,255,0.06), transparent 60%)"
        }}
        initial={{ scale: 1, opacity: 0.15 }}
        animate={{ scale: [1, 1.03, 1], opacity: [0.12, 0.18, 0.12] }}
        transition={{ duration: 10, repeat: Infinity, ease: "easeInOut" }}
      />
      {children}
    </div>
  );
};

export default AnimatedGradientBackground;