import React, { useState } from 'react';

interface CoverageMapProps {
  root?: HTMLElement;
}

const CoverageMap: React.FC<CoverageMapProps> = ({ root }) => {
  const [isButtonVisible, setIsButtonVisible] = useState(true);

  const loadMap = () => {
    setIsButtonVisible(false);
    // In a real scenario, you would lazy-load Leaflet here
    // For now, we just simulate it by removing the button
    if (root) {
      const placeholder = root.querySelector('.map-placeholder-content');
      if (placeholder) {
        placeholder.innerHTML = '<p><em>Map would be loaded here...</em></p>';
      }
    }
  };

  if (!isButtonVisible) {
    return null;
  }

  return (
    <div className="map-placeholder-content">
      <button onClick={loadMap} className="btn btn--primary">
        Click to load map
      </button>
    </div>
  );
};

export default CoverageMap;