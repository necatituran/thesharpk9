import React from "react";

const AnimatedButton = ({ label, href, variant = "primary", onClick }) => {
  const buttonClass = `animated-button btn-${variant}`;
  
  if (href) {
    return (
      <a href={href} className={buttonClass}>
        {label}
      </a>
    );
  }
  
  return (
    <button className={buttonClass} onClick={onClick}>
      {label}
    </button>
  );
};

export default AnimatedButton;