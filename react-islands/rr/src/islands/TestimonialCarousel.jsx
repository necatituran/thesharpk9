import React, { useRef } from "react";
import useEmblaCarousel from "embla-carousel-react";
import { motion } from "framer-motion";

export default function TestimonialCarousel({ root }) {
  const viewportRef = useRef(null);
  const [emblaRef] = useEmblaCarousel({ loop: true, align: "start", skipSnaps: false }, []);
  return (
    <div className="u-card" ref={emblaRef} style={{overflow:"hidden"}}>
      <div className="embla__container" style={{display:"flex", gap:"16px", padding:"16px"}}>
        {Array.from(root.querySelectorAll(".rev-card")).map((el, i) => (
          <motion.div key={i} className="embla__slide"
            style={{minWidth:"280px", flex:"0 0 80%", maxWidth:"420px"}}
            initial={{opacity:0,y:10}} whileInView={{opacity:1,y:0}} viewport={{once:true}} transition={{duration:.35, delay:i*.05}}
            dangerouslySetInnerHTML={{__html: el.innerHTML}} />
        ))}
      </div>
    </div>
  );
}