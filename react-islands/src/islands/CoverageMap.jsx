import React, { useMemo, useEffect } from "react";
import { MapContainer, TileLayer, Marker, Circle, useMap } from "react-leaflet";
import "leaflet/dist/leaflet.css";
import L from "leaflet";
import markerIcon2x from "leaflet/dist/images/marker-icon-2x.png";
import markerIcon from "leaflet/dist/images/marker-icon.png";
import markerShadow from "leaflet/dist/images/marker-shadow.png";

// Important: bypass Leaflet's CSS-based path sniffing
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
  iconUrl: markerIcon,
  iconRetinaUrl: markerIcon2x,
  shadowUrl: markerShadow,
});
console.info('[MAP] icon urls', { markerIcon, markerIcon2x, markerShadow }); // temp debug

const LOCATIONS = [
  { name: "Frederick, MD", position: [39.4143, -77.4105] },
  { name: "Hagerstown, MD", position: [39.6418, -77.7199] },
  { name: "Germantown, MD", position: [39.1732, -77.2716] },
  { name: "Rockville, MD", position: [39.0837, -77.1487] },
  { name: "Leesburg, VA", position: [39.1157, -77.5636] },
  { name: "Harpers Ferry, WV", position: [39.3254, -77.7389] },
  { name: "Chambersburg, PA", position: [39.9376, -77.6611] },
];

function MapSizer({ bounds }) {
  const map = useMap();
  useEffect(() => {
    setTimeout(() => {
      map.invalidateSize();
      if (bounds) map.fitBounds(bounds, { padding: [48,48] });
    }, 0);
  }, [map, bounds]);
  return null;
}

const CoverageMap = () => {
  const bounds = useMemo(() => {
    const latLngs = LOCATIONS.map((loc) => loc.position);
    return L.latLngBounds(latLngs);
  }, []);

  return (
    <MapContainer
      center={[39.4143, -77.4105]}
      scrollWheelZoom={false}
      keyboard={false}
      className="coverage-map__leaflet"
      style={{ height: "100%", width: "100%" }}
      bounds={bounds}
      boundsOptions={{ padding: [48, 48] }}
    >
      <MapSizer bounds={bounds} />
      <TileLayer
        attribution='&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
      />
      <Circle
        center={[39.4143, -77.4105]}
        radius={35000}
        pathOptions={{ color: "var(--pc-primary)", weight: 2, fillOpacity: 0.08 }}
      />
      {LOCATIONS.map((loc) => (
        <Marker key={loc.name} position={loc.position}>
        </Marker>
      ))}
    </MapContainer>
  );
};

export default CoverageMap;