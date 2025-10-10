import React, { useState } from 'react';

interface Service {
  title: string;
  excerpt: string;
  imgSrc: string;
  hoverVideoSrc?: string;
  ctaText: string;
  ctaLink: string;
}

interface ServicesGridProps {
  services: Service[];
}

const ServicesGrid: React.FC<ServicesGridProps> = ({ services }) => {
  const [activeService, setActiveService] = useState<string | null>(null);

  const handleFocus = (title: string) => setActiveService(title);
  const handleBlur = () => setActiveService(null);

  return (
    <div className="services-grid">
      {services.map((service, index) => (
        <div
          key={index}
          className="service-card"
          onMouseEnter={() => handleFocus(service.title)}
          onMouseLeave={handleBlur}
          onFocus={() => handleFocus(service.title)}
          onBlur={handleBlur}
        >
          <div className="service-media">
            {service.hoverVideoSrc && activeService === service.title ? (
              <video
                src={service.hoverVideoSrc}
                autoPlay
                loop
                muted
                playsInline
                preload="none"
                className="service-video"
                aria-label={`${service.title} hover video`}
              />
            ) : (
              <img src={service.imgSrc} alt={service.title} className="service-image" loading="lazy" />
            )}
          </div>
          <div className="service-content">
            <h3 className="service-title">{service.title}</h3>
            <p className="service-excerpt">{service.excerpt}</p>
            <div className="service-cta-footer">
              <a
                href={service.ctaLink}
                className="service-cta"
                aria-label={`Learn more about ${service.title}`}
              >
                {service.ctaText}
              </a>
            </div>
          </div>
        </div>
      ))}
    </div>
  );
};

export default ServicesGrid;