import * as L from "leaflet";
import riseIconUrl from "../../images/rise-icon.svg";

function initMap() {
	const container = document.querySelector(".map");

	if (!container) return;

	const coordinates = [59.910396, 30.270527];

	const map = L.map(container, {
		zoomControl: false,
	}).setView(coordinates, 16);

	L.control
		.zoom({
			position: "topright",

			zoomInText: `
		<svg width="20" height="20" viewBox="0 0 24 24"
			aria-hidden="true">
			<path d="M12 5v14M5 12h14"
				fill="none" stroke="currentColor" stroke-width="2"/>
		</svg>
	`,

			zoomOutText: `
		<svg width="20" height="20" viewBox="0 0 24 24"
			aria-hidden="true">
			<path d="M5 12h14"
				fill="none" stroke="currentColor" stroke-width="2"/>
		</svg>
	`,
		})
		.addTo(map);

	map.attributionControl.setPrefix(false);

	L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
		maxZoom: 19,
		attribution:
			'&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
	}).addTo(map);

	const customIcon = L.icon({
		iconUrl: riseIconUrl,
		iconSize: [70, 70],
		iconAnchor: [35, 73],
	});

	L.marker(coordinates, {
		icon: customIcon,
		alt: "Райс на карте Санкт-Петербурга",
	}).addTo(map);
}

if (document.readyState === "loading") {
	document.addEventListener("DOMContentLoaded", initMap);
} else {
	initMap();
}
