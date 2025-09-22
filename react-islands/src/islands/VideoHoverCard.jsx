import React from "react";
import { motion } from "framer-motion";

export default function VideoHoverCard({ poster, video, chip, children }) {
  return (
    <motion.article
      className="u-card"
      initial={{ y: 12, opacity: 0.0 }}
      whileInView={{ y: 0, opacity: 1 }}
      viewport={{ once: true, amount: 0.3 }}
      transition={{ duration: .45, ease: "easeOut" }}
    >
      <div className="svc-media">
        {video
          ? <video className="svc-vid" muted playsInline preload="metadata" poster={poster} src={video}/>
          : <img src={poster} alt="" loading="lazy" />
        }
        {chip && <div className="u-chip" style={{position:"absolute", top:12, left:12}}>{chip}</div>}
      </div>
      <div className="svc-body" style={{padding:"16px 18px"}}>
        {children}
      </div>
    </motion.article>
  );
}