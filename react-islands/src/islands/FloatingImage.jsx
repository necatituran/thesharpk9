import React from "react";
import { motion, useScroll, useTransform } from "framer-motion";

const FloatingImage = ({ src, alt }) => {
  const { scrollY } = useScroll();
  const y = useTransform(scrollY, [0, 600], [0, -80]);
  const rotate = useTransform(scrollY, [0, 600], [0, 8]);

  return (
    <div className="dog-wrap">
      <motion.div
        className="dog-frame"
        style={{ y }}
        initial={{ opacity: 0.85, scale: 0.98 }}
        animate={{ opacity: [0.85, 1, 0.9, 0.85], scale: [0.98, 1.01, 1, 0.98] }}
        transition={{ duration: 10, repeat: Infinity, ease: "easeInOut" }}
        aria-hidden="true"
      />
      <motion.img
        src={src}
        alt={alt}
        className="floating-image"
        style={{ y, rotate }}
        whileHover={{
          scale: 1.08,
          y: -10,
          filter: "drop-shadow(0 40px 55px rgba(0,0,0,0.55)) brightness(1.06)",
          transition: { type: "spring", stiffness: 180, damping: 16 }
        }}
        transition={{ type: "spring", stiffness: 120, damping: 18 }}
        loading="eager"
        decoding="async"
      />
    </div>
  );
};

export default FloatingImage;
