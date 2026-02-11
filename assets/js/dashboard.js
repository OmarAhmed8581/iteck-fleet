/**
 * Vehicle tracking and map management
 */
var handleAlert;
let map, AdvancedMarkerElement, PinElement, zoneMap;
const statusMap = { moving: {}, nr: {}, stopped: {}, idling: {}, speeding: {} };
let ttlFleet = {};

const fleetDataInitial = [
  { key: "total_fleet", label: "Fleet", color: "#45627f", icon: "fa-car" },
  { key: "total_nr", label: "NR", color: "#34c5a8", icon: "fa-satellite-dish" },
  {
    key: "total_moving",
    label: "Moving",
    color: "#239b56",
    icon: "fa-arrow-right",
  },
  {
    key: "total_stopped",
    label: "Stopped",
    color: "#e74c3c",
    icon: "fa-stop-circle",
  },
  {
    key: "total_os",
    label: "Over Speed",
    color: "#7d3c98",
    icon: "fa-tachometer-alt",
  },
  {
    key: "total_idle",
    label: "Idled",
    color: "#f5b041",
    icon: "fa-pause-circle",
  },
];

const statHandlers = {
  total_fleet: { fn: createMarkers, data: () => ttlFleet },
  total_moving: { fn: createMarkers, data: () => statusMap.moving },
  total_stopped: { fn: createMarkers, data: () => statusMap.stopped },
  total_nr: { fn: createMarkers, data: () => statusMap.nr },
  total_idle: { fn: createMarkers, data: () => statusMap.idling },
  total_os: { fn: createMarkers, data: () => statusMap.speeding },
};

// Trip animation globals
let polyline,
  startMarker,
  endMarker,
  movingMarker,
  stopsMarkers = [],
  animationFrameId;
let tripList = [],
  currentIndex = 0,
  selectedTrip,
  status_action = "pause";
let animationSpeed = 1,
  segmentStartTime = null,
  segmentDuration = 1000;
let fromLatLng, toLatLng;
const speedMultipliers = [1, 2, 4, 8, 16, 32];
let currentSelectedKey = "total_fleet"; // default
let fleetApiInterval = null; // store interval ID
let isFirstRender = true;

// Live tracking globals
let flightPlanCoordinates = [],
  flightPath = null,
  markers = [];
let currentMessageId = "",
  liveTrackTimeout = null,
  markerAnimationId = null;
let isTracking = false,
  globalVehicleID = "",
  isToggling = false;
const maxPoints = 3;

function startFleetApiInterval(intervalMs = 30000) {
  if (fleetApiInterval) {
    clearInterval(fleetApiInterval);
  }
  // check vehicle count before starting interval
  const vehicleCount =
    allVehicles?.length || Object.keys(allVehicles || {}).length || 0;
  if (vehicleCount <= 500) {
    fleetApiInterval = setInterval(() => handleFleetApi(false), intervalMs);

    // console.log(`Fleet API interval started (every ${intervalMs / 1000}s)`);
  } else {
    console.warn(
      `Interval not started. Vehicle count is too high: ${vehicleCount}`
    );
  }
}

function stopFleetApiInterval() {
  if (fleetApiInterval) {
    clearInterval(fleetApiInterval);
    fleetApiInterval = null;
  }
}

// Map Initialization
// async function initMap() {
//   try {
//     const [{ Map }, { AdvancedMarkerElement: AdvMarker, PinElement: Pin }] =
//       await Promise.all([
//         google.maps.importLibrary("maps"),
//         google.maps.importLibrary("marker"),
//       ]);

//     AdvancedMarkerElement = AdvMarker;
//     PinElement = Pin;

//     // Get theme and map type from localStorage (default fallback values)
//     const selectedTheme = localStorage.getItem("theme") || "light"; // "light" or "dark"
//     const selectedMapType = localStorage.getItem("mapType") || "terrain"; // "terrain" or "satellite"

//     // Map configuration (reusable for both maps)
//     const mapOptions = {
//       center: { lat: 30.3753, lng: 69.3451 },
//       zoom: 6,
//       mapId: "e3a3661ea3f0fef87c7b0f27",
//       mapTypeId: selectedMapType, // terrain or satellite
//       colorScheme:
//         selectedTheme === "dark"
//           ? google.maps.ColorScheme.DARK
//           : google.maps.ColorScheme.LIGHT,
//       zoomControl: true,
//       fullscreenControl: false,
//       streetViewControl: true,
//       mapTypeControl: false,
//       controlSize: 35,
//       gestureHandling: "cooperative",
//       mapTypeControlOptions: {
//         position: google.maps.ControlPosition.BOTTOM_RIGHT,
//       },
//       streetViewControlOptions: {
//         position: google.maps.ControlPosition.BOTTOM_RIGHT,
//       },
//     };

//     // Function to initialize a map in a given div
//     function createMap(divId) {
//       const element = document.getElementById(divId);
//       if (!element) return null;

//       const mapInstance = new Map(element, mapOptions);
//       mapInstance.markers = [];
//       return mapInstance;
//     }

//     // Initialize both maps (if their divs exist)
//     window.map = createMap("map");
//     window.zoneMap = createMap("zonemap");

//     // Hide unwanted controls (applies globally)
//     const style = document.createElement("style");
//     style.textContent = `.gmnoprint { display: none !important; }`;
//     document.head.appendChild(style);

//   } catch (error) {
//     console.error("Failed to initialize maps:", error);
//   }
// }

// let map, zoneMap;
// let AdvancedMarkerElement, PinElement;

async function loadGoogleLibs() {
  if (AdvancedMarkerElement && PinElement) return; // already loaded

  const [
    { Map },
    { AdvancedMarkerElement: AdvMarker, PinElement: Pin },
    { spherical }, // geometry.spherical
  ] = await Promise.all([
    google.maps.importLibrary("maps"),
    google.maps.importLibrary("marker"),
    google.maps.importLibrary("geometry"),
  ]);

  window.gMapClass = Map;
  AdvancedMarkerElement = AdvMarker;
  PinElement = Pin;
  window.gSpherical = spherical; // if you want distance calculations
}

async function initMap() {
  try {
    await loadGoogleLibs();

    const mapElement = document.getElementById("map");
    if (!mapElement) return;

    const selectedTheme = localStorage.getItem("theme") || "light";
    const selectedMapType = localStorage.getItem("mapType") || "terrain";

    const mapOptions = {
      center: { lat: 30.3753, lng: 69.3451 },
      zoom: 6,
      mapId: "e3a3661ea3f0fef87c7b0f27",
      mapTypeId: selectedMapType,
      colorScheme:
        selectedTheme === "dark"
          ? google.maps.ColorScheme.DARK
          : google.maps.ColorScheme.LIGHT,
      zoomControl: true,
      // fullscreenControl: false,
      disableDefaultUI: true, // Disables all default UI controls
      fullscreenControl: true, // Specifically enables the Fullscreen control
      // streetViewControl: true,
      // mapTypeControl: false,
      controlSize: 35,
      gestureHandling: "cooperative",
      mapTypeControlOptions: {
        position: google.maps.ControlPosition.BOTTOM_RIGHT,
      },
      streetViewControlOptions: {
        position: google.maps.ControlPosition.BOTTOM_RIGHT,
      },
      fullscreenControlOptions: {
        position: google.maps.ControlPosition.BOTTOM_RIGHT,
      },
    };

    map = new gMapClass(mapElement, mapOptions);
    map.markers = [];

    // Hide unwanted controls
    // const style = document.createElement("style");
    // style.textContent = `.gmnoprint { display: none !important; }`;
    // document.head.appendChild(style);
  } catch (error) {
    console.error("Failed to initialize main map:", error);
  }
}

async function initZoneMap() {
  try {
    await loadGoogleLibs();

    if (zoneMap) return; // don’t recreate if already initialized

    const zoneElement = document.getElementById("zonemap");
    if (!zoneElement) return;

    const selectedTheme = localStorage.getItem("theme") || "light";
    const selectedMapType = localStorage.getItem("mapType") || "terrain";

    const mapOptions = {
      center: { lat: 30.3753, lng: 69.3451 },
      zoom: 6,
      mapId: "e3a3661ea3f0fef87c7b0f27",
      mapTypeId: selectedMapType,
      colorScheme:
        selectedTheme === "dark"
          ? google.maps.ColorScheme.DARK
          : google.maps.ColorScheme.LIGHT,
      zoomControl: true,
      fullscreenControl: false,
      streetViewControl: true,
      disableDoubleClickZoom: true,
      mapTypeControl: false,
      controlSize: 35,
      // gestureHandling: "cooperative",
      mapTypeControlOptions: {
        position: google.maps.ControlPosition.BOTTOM_RIGHT,
      },
      streetViewControlOptions: {
        position: google.maps.ControlPosition.BOTTOM_RIGHT,
      },
    };

    zoneMap = new gMapClass(zoneElement, mapOptions);
    zoneMap.markers = [];

    // Disable double-click zoom after map initialization
    zoneMap.setOptions({
      disableDoubleClickZoom: true, // Ensure double-click zoom is disabled
    });

    // 🔑 Force redraw if inside modal
    google.maps.event.addListenerOnce(zoneMap, "idle", () => {
      google.maps.event.trigger(zoneMap, "resize");
    });
  } catch (error) {
    console.error("Failed to initialize zone map:", error);
  }
}

async function loadGoogleLibs() {
  if (AdvancedMarkerElement && PinElement) return; // already loaded

  const [{ Map }, { AdvancedMarkerElement: AdvMarker, PinElement: Pin }] =
    await Promise.all([
      google.maps.importLibrary("maps"),
      google.maps.importLibrary("marker"),
    ]);

  window.gMapClass = Map;
  AdvancedMarkerElement = AdvMarker;
  PinElement = Pin;
}

async function initMainMap() {
  try {
    await loadGoogleLibs();

    const mapElement = document.getElementById("map");
    if (!mapElement) return;

    const selectedTheme = localStorage.getItem("theme") || "light";
    const selectedMapType = localStorage.getItem("mapType") || "terrain";

    const mapOptions = {
      center: { lat: 30.3753, lng: 69.3451 },
      zoom: 6,
      mapId: "e3a3661ea3f0fef87c7b0f27",
      mapTypeId: selectedMapType,
      colorScheme:
        selectedTheme === "dark"
          ? google.maps.ColorScheme.DARK
          : google.maps.ColorScheme.LIGHT,
      zoomControl: true,
      fullscreenControl: false,
      streetViewControl: true,
      mapTypeControl: false,
      controlSize: 35,
      gestureHandling: "cooperative",
      mapTypeControlOptions: {
        position: google.maps.ControlPosition.BOTTOM_RIGHT,
      },
      streetViewControlOptions: {
        position: google.maps.ControlPosition.BOTTOM_RIGHT,
      },
    };

    map = new gMapClass(mapElement, mapOptions);
    map.markers = [];

    // Hide unwanted controls
    const style = document.createElement("style");
    style.textContent = `.gmnoprint { display: none !important; }`;
    document.head.appendChild(style);
  } catch (error) {
    console.error("Failed to initialize main map:", error);
  }
}

async function initZoneMap() {
  try {
    await loadGoogleLibs();

    if (zoneMap) return; // don’t recreate if already initialized

    const zoneElement = document.getElementById("zonemap");
    if (!zoneElement) return;

    const selectedTheme = localStorage.getItem("theme") || "light";
    const selectedMapType = localStorage.getItem("mapType") || "terrain";

    const mapOptions = {
      center: { lat: 30.3753, lng: 69.3451 },
      zoom: 6,
      mapId: "e3a3661ea3f0fef87c7b0f27",
      mapTypeId: selectedMapType,
      colorScheme:
        selectedTheme === "dark"
          ? google.maps.ColorScheme.DARK
          : google.maps.ColorScheme.LIGHT,
      zoomControl: true,
      fullscreenControl: false,
      streetViewControl: true,
      mapTypeControl: false,
      controlSize: 35,
      gestureHandling: "cooperative",
      mapTypeControlOptions: {
        position: google.maps.ControlPosition.BOTTOM_RIGHT,
      },
      streetViewControlOptions: {
        position: google.maps.ControlPosition.BOTTOM_RIGHT,
      },
    };

    zoneMap = new gMapClass(zoneElement, mapOptions);
    zoneMap.markers = [];
  } catch (error) {
    console.error("Failed to initialize zone map:", error);
  }
}

// Map Utilities
function resetMapLayer(type = "reset") {
  if (!map) return console.warn("Map not initialized");

  clearAllZones?.();
  clearMarkers(type === "markers" ? "onlcickTrip" : "");
  clearPolylines();

  if (Array.isArray(map.markers)) {
    map.markers.forEach((marker) => {
      if (marker?.content) {
        marker.content.classList.add("hidden");
        setTimeout(() => marker.setMap(null), 300);
      } else {
        marker?.setMap(null);
      }
    });
    map.markers = [];
  }

  if (map.markerClusterer?.clearMarkers) {
    map.markerClusterer.clearMarkers();
    map.markerClusterer = null;
  }

  if (type === "reset") {
    map.setCenter({ lat: 30.3753, lng: 69.3451 });
    map.setZoom(6);
  }
}

function clearPolylines() {
  // Remove trip history polyline
  if (map?.polyline) {
    try {
      map.polyline.setMap(null);
      map.polyline = null;
    } catch (error) {
      console.warn("Error clearing trip polyline:", error_EST);
    }
  }

  // Remove live tracking polyline
  if (flightPath) {
    try {
      flightPath.setMap(null);
      flightPath = null;
    } catch (error) {
      console.warn("Error clearing live tracking polyline:", error);
    }
  }

  // Clear coordinates array
  flightPlanCoordinates = [];

  // Force map redraw
  // if (map) {
  //   google.maps.event.trigger(map, "resize");
  // }
}

function clearMarkers(type = "") {
  [startMarker, endMarker, movingMarker].forEach((marker, idx) => {
    try {
      marker?.setMap(null);
    } catch (e) {
      console.warn(`Error clearing marker ${idx}:`, e);
    }
  });
  startMarker = endMarker = movingMarker = null;

  if (type !== "onlcickTrip" && Array.isArray(stopsMarkers)) {
    stopsMarkers.forEach((marker, idx) => {
      try {
        marker?.setMap(null);
      } catch (e) {
        console.warn(`Error clearing stop marker ${idx}:`, e);
      }
    });
    stopsMarkers = [];
  }

  markers.forEach((marker) => marker?.setMap(null));
  markers = [];
}

// Icon and Marker Utilities
function createCustomIcon(imageUrl, width, height) {
  const img = document.createElement("img");
  img.src = imageUrl;
  img.style.width = `${width}px`;
  img.style.height = `${height}px`;
  img.style.transformOrigin = "left center";
  return img;
}

function getIcon(status) {
  const iconMap = {
    moving: movemarker,
    stopped: stopmarker,
    idling: idlemarker,
    NR: nrmarker,
    speeding: overspeedmarker,
  };

  return createCustomIcon(iconMap[status] || movemarker, 30, 30);
}

// Vehicle Data Management
function filterVehiclesByStatus(vehicleList) {
  ttlFleet = vehicleList || {};
  Object.values(statusMap).forEach((status) =>
    Object.keys(status).forEach((key) => delete status[key])
  );

  for (const [vehicleId, details] of Object.entries(vehicleList || {})) {
    const status = details.status?.toLowerCase() || "unknown";
    if (statusMap[status]) {
      statusMap[status][vehicleId] = details;
    } else {
      console.warn(`Invalid status for vehicle ${vehicleId}: ${status}`);
    }
  }
}

async function waitForMarkerClusterer(maxAttempts = 20, interval = 500) {
  return new Promise((resolve, reject) => {
    let attempts = 0;
    const check = setInterval(() => {
      if (window.markerClusterer?.MarkerClusterer) {
        clearInterval(check);
        resolve(window.markerClusterer.MarkerClusterer);
      } else if (attempts >= maxAttempts) {
        clearInterval(check);
        reject(new Error("MarkerClusterer failed to load"));
      }
      attempts++;
    }, interval);
  });
}

// async function createMarkers(vehicleList) {
//   if (!map) return console.warn("Map not initialized");
//   resetMapLayer();

//   if (!vehicleList || !Object.keys(vehicleList).length) {
//     return console.warn("No vehicles to display");
//   }

//   const markers = [],
//     bounds = new google.maps.LatLngBounds();
//   const infoWindow = new google.maps.InfoWindow({
//     content: "",
//     disableAutoPan: true,
//   });

//   for (const [id, data] of Object.entries(vehicleList)) {
//     const lat = parseFloat(data.lat),
//       lon = parseFloat(data.lon || data.long);
//     if (isNaN(lat) || isNaN(lon)) {
//       console.warn(
//         `Invalid coordinates for vehicle ${id}: lat=${data.lat}, lon=${data.lon}`
//       );
//       continue;
//     }

//     const position = { lat, lng: lon };
//     const marker = new AdvancedMarkerElement({
//       position,
//       map: null,
//       content: getIcon(data.status),
//       title: data.VEH_REG || "Vehicle",
//     });

//     marker.addListener("click", () => {
//       infoWindow.setContent(`
//         <div class="markupDetails" style="font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 14px; color: #333; line-height: 1.6; padding: 6px 10px;">
//           <p><span style="font-weight: bold;">🚗 Vehicle:</span> ${
//             data.VEH_REG || "-"
//           }</p>
//           <p><span style="font-weight: bold;">👤 Username:</span> ${
//             data.FNAME || "-"
//           }</p>
//           <p><span style="font-weight: bold;">🏢 Company Name:</span> ${
//             data.CORP_NAME || "-"
//           }</p>
//           <p><span style="font-weight: bold;">🕒 GPS Time:</span> ${
//             data.GPSTIME || "-"
//           }</p>
//           <p><span style="font-weight: bold;">🌐 Coordinates:</span> ${
//             data.lat || "-"
//           }, ${data.lon || data.long || "-"}</p>
//           <p><span style="font-weight: bold;">📍 Address:</span> ${
//             data.Location || "-"
//           }</p>
//         </div>
//       `);
//       infoWindow.open(map, marker);
//     });

//     markers.push(marker);
//     bounds.extend(position);
//   }

//   if (!markers.length) return console.warn("No valid markers to display");

//   markers.forEach((marker) => {
//     marker.content.classList.add("hidden");
//     marker.setMap(map);
//     setTimeout(() => marker.content.classList.remove("hidden"), 50);
//   });

//   try {
//     const MarkerClusterer = await waitForMarkerClusterer();
//     map.markerClusterer = new MarkerClusterer({ map, markers });
//   } catch (error) {
//     console.error("Failed to initialize MarkerClusterer:", error);
//     markers.forEach((marker) => marker.setMap(map));
//   }

//   map.markers = markers;

//   if (markers.length === 1) {
//     map.setCenter(markers[0].position);
//     map.setZoom(15);
//   } else {
//     map.fitBounds(bounds, 100);
//     google.maps.event.addListenerOnce(map, "bounds_changed", () => {
//       if (map.getZoom() > 15) map.setZoom(15);
//     });
//     map.panToBounds(bounds, { duration: 1000, ease: (t) => t * (2 - t) });
//   }
// }

// async function createMarkers(vehicleList) {
//   if (!map) return console.warn("Map not initialized");
//   resetMapLayer();

//   if (!vehicleList || !Object.keys(vehicleList).length) {
//     return console.warn("No vehicles to display");
//   }

//   const markers = [],
//     bounds = new google.maps.LatLngBounds();
//   const infoWindow = new google.maps.InfoWindow({
//     content: "",
//     disableAutoPan: true,
//   });

//   for (const [id, data] of Object.entries(vehicleList)) {
//     const lat = parseFloat(data.lat),
//       lon = parseFloat(data.lon || data.long);
//     if (isNaN(lat) || isNaN(lon)) {
//       console.warn(
//         `Invalid coordinates for vehicle ${id}: lat=${data.lat}, lon=${data.lon}`
//       );
//       continue;
//     }

//     const position = { lat, lng: lon };

//     // Build marker content (icon + reg number label)
//     const markerContent = document.createElement("div");
//     markerContent.style.display = "flex";
//     markerContent.style.flexDirection = "column";
//     markerContent.style.alignItems = "center";
//     markerContent.style.textAlign = "center";

//     // icon
//     const iconElement = getIcon(data.status);
//     markerContent.appendChild(iconElement);

//     // reg number label
//     const label = document.createElement("div");
//     label.className = "vehicle-label";  // apply CSS class
//     label.textContent = data.VEH_REG || "-";
//     markerContent.appendChild(label);

//     const marker = new google.maps.marker.AdvancedMarkerElement({
//       position,
//       map: null,
//       content: markerContent,
//       title: data.VEH_REG || "Vehicle",
//     });

//     marker.addListener("click", () => {
//       infoWindow.setContent(`
//         <div class="markupDetails" style="font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 14px; color: #333; line-height: 1.6; padding: 6px 10px;">
//           <p><span style="font-weight: bold;">🚗 Vehicle:</span> ${
//             data.VEH_REG || "-"
//           }</p>
//           <p><span style="font-weight: bold;">👤 Username:</span> ${
//             data.FNAME || "-"
//           }</p>
//           <p><span style="font-weight: bold;">🏢 Company Name:</span> ${
//             data.CORP_NAME || "-"
//           }</p>
//           <p><span style="font-weight: bold;">🕒 GPS Time:</span> ${
//             data.GPStime || "-"
//           }</p>
//           <p><span style="font-weight: bold;">🌐 Coordinates:</span> ${
//             data.lat || "-"
//           }, ${data.lon || data.long || "-"}
//           </p>
//           <p><span style="font-weight: bold;">📍 Address:</span> ${
//             data.location || "-"
//           }</p>
//         </div>
//       `);
//       infoWindow.open(map, marker);
//     });

//     markers.push(marker);
//     bounds.extend(position);
//   }

//   if (!markers.length) return console.warn("No valid markers to display");

//   markers.forEach((marker) => {
//     marker.content.classList.add("hidden");
//     marker.setMap(map);
//     setTimeout(() => marker.content.classList.remove("hidden"), 50);
//   });

//   try {
//     const MarkerClusterer = await waitForMarkerClusterer();
//     map.markerClusterer = new MarkerClusterer({ map, markers });
//   } catch (error) {
//     console.error("Failed to initialize MarkerClusterer:", error);
//     markers.forEach((marker) => marker.setMap(map));
//   }

//   map.markers = markers;

//   if (markers.length === 1) {
//     map.setCenter(markers[0].position);
//     map.setZoom(15);
//   } else {
//     map.fitBounds(bounds, 100);
//     google.maps.event.addListenerOnce(map, "bounds_changed", () => {
//       if (map.getZoom() > 15) map.setZoom(15);
//     });
//     map.panToBounds(bounds, { duration: 1000, ease: (t) => t * (2 - t) });
//   }
// }
// let isFirstRender = true;

async function createMarkers(vehicleList, shouldFitBounds = true) {
  if (!map) return console.warn("Map not initialized");

  if (!vehicleList || !Object.keys(vehicleList).length) {
    return console.warn("No vehicles to display");
  }

  const markers = [],
    bounds = new google.maps.LatLngBounds();
  const infoWindow = new google.maps.InfoWindow({
    content: "",
    disableAutoPan: true,
  });
  for (const [id, data] of Object.entries(vehicleList)) {
    const lat = parseFloat(data.lat),
      lon = parseFloat(data.lon || data.long);
    if (isNaN(lat) || isNaN(lon)) continue;

    const position = { lat, lng: lon };

    // marker content
    const markerContent = document.createElement("div");
    markerContent.style.display = "flex";
    markerContent.style.flexDirection = "column";
    markerContent.style.alignItems = "center";
    markerContent.style.textAlign = "center";

    const iconElement = getIcon(data.status);
    markerContent.appendChild(iconElement);
    // var vehiclelabel;
    // if(data.FNAME=="-"){
    //   vehiclelabel = data.VEH_REG
    // }
    // else{
    //   vehiclelabel = data.VEH_REG +" () "
    // }

    const label = document.createElement("div");
    label.className = "vehicle-label";
    if (FleetUserEnable == 1) {
      label.textContent = `${data.VEH_REG || "-"}${
        data.FNAME && data.FNAME !== "-" ? ` (${data.FNAME})` : ""
      }`;
    } else {
      label.textContent = `${data.VEH_REG || "-"}`;
    }

    markerContent.appendChild(label);

    const marker = new google.maps.marker.AdvancedMarkerElement({
      position,
      map: null,
      content: markerContent,
      title: data.VEH_REG || "Vehicle",
    });

    marker.addListener("click", () => {
      infoWindow.setContent(`
        <div class="markupDetails">
          <p><b>🚗 Vehicle:</b> ${data.VEH_REG || "-"}</p>
          <p><b>👤 Username:</b> ${data.FNAME || "-"}</p>
          <p><b>🏢 Company:</b> ${data.CORP_NAME || "-"}</p>
          <p><b>🕒 GPS Time:</b> ${data.GPStime || "-"}</p>
          <p><b>🌐 Coordinates:</b> ${data.lat || "-"}, ${
        data.lon || data.long || "-"
      }</p>
          <p><b>📍 Address:</b> ${data.location || "-"}</p>
        </div>
      `);
      infoWindow.open(map, marker);
    });

    markers.push(marker);
    bounds.extend(position);
  }

  if (!markers.length) return;

  markers.forEach((marker) => {
    marker.content.classList.add("hidden");
    marker.setMap(map);
    setTimeout(() => marker.content.classList.remove("hidden"), 50);
  });

  try {
    const MarkerClusterer = await waitForMarkerClusterer();

    if (!map.markerClusterer) {
      // first time → create
      resetMapLayer("marker");
      map.markerClusterer = new MarkerClusterer({ map, markers });
    } else {
      // interval refresh → clear & add new markers
      map.markerClusterer.clearMarkers();
      map.markerClusterer.addMarkers(markers);
    }
  } catch (error) {
    console.error("Failed to initialize MarkerClusterer:", error);
    markers.forEach((marker) => marker.setMap(map));
  }

  map.markers = markers;

  // ✅ bounds only when first render OR user click
  if (isFirstRender || shouldFitBounds) {
    if (markers.length === 1) {
      map.setCenter(markers[0].position);
      map.setZoom(15);
    } else {
      map.fitBounds(bounds, 100);
      google.maps.event.addListenerOnce(map, "bounds_changed", () => {
        if (map.getZoom() > 15) map.setZoom(15);
      });
    }
    isFirstRender = false;
  }
}

// Fleet UI Rendering
function displayFleetStatsBox(data) {
  const containers = document.querySelectorAll("#fleet-stats");
  if (!containers.length)
    return console.error("No fleet-stats containers found");

  containers.forEach((container) => {
    container.innerHTML = "";
    fleetDataInitial.forEach(({ key, label, color, icon }) => {
      const value = data[key] ?? 0;
      const percent = Math.min((value / (data.total_fleet || 1)) * 100, 100);
      const div = document.createElement("div");
      div.classList.add(
        "progress-container",
        "col-sm-12",
        "col-md-4",
        "col-lg-6",
        "mb-2",
        "cursor-pointer"
      );
      div.innerHTML = `
        <p class="text-color mb-1 lh-lg">
          <i class="fas ${icon} me-2" style="color:${color}"></i> 
          ${label} <span class="label-${key}">${value}</span>
        </p>
        <div class="progress-bar">
          <div class="progress progress-${key}" style="width: ${percent}%; background: ${color};"></div>
        </div>
      `;
      container.appendChild(div);
      div.addEventListener("click", () => {
        const handler = statHandlers[key];
        if (handler) {
          currentSelectedKey = key; // save selection
          handler.fn(handler.data());
          stopTrackingAndResetButton();
          // console.log('handler.fn(handler.data())')
          // console.log(handler.data())
          startFleetApiInterval();
          handleFleetList(handler.data());
          const ctgetAllzone = document.getElementById("ctgetAllzone");
          if (ctgetAllzone.classList.contains("active")) {
            ctgetAllzone.classList.remove("active");
          }
          resetMapElement();
        } else {
          console.warn(`No handler found for key: ${key}`);
        }
      });
    });
  });
}

function renderRealHeader(mileage = "0.00") {
  document.querySelectorAll(".fleet-stats-header").forEach((header) => {
    header.style.borderBottom = "0.25px solid var(--text-color)";
    header.innerHTML = `
      <div>
        <h6 class="card-title mb-0">Total Fleet Overview</h6>
        <p class="card-subTitle mb-0 ms-1 lh-lg">Total Mileage This month (<span style="color: orange;">${mileage} Km</span>)</p>
      </div>
      <div class="d-none d-lg-block d-md-block">
        <div class="toggle-button-cover">
          <div class="button r" id="button-3">
            <input 
              type="checkbox" 
              class="checkbox enableNotification" 
              onchange="handleIsEnable(this)">
            <div class="knobs"></div>
            <div class="layer"></div>
          </div>
        </div>
      </div>
    `;
  });

  // After rendering, set the checkbox state properly
  document.querySelectorAll(".enableNotification").forEach((cb) => {
    cb.checked = handleAlert == 1;
  });
}

// Enable Notification
function handleIsEnable(el) {
  let getEnableCheck = el.checked ? "1" : "0"; // 1 = ON, 0 = OFF
  handleAlert = getEnableCheck;

  $.ajax({
    url: `./controller/dashboard/FleetEnableAlert.php`,
    type: "GET",
    data: { enable: getEnableCheck },
    dataType: "json",
    success: function (jsonResponse) {
      showNotification("success", jsonResponse.messages);
    },
    error: function (xhr, status, error) {
      console.error("Error:", status, error);
    },
  });
}

// Get current status
function getAlertStatus() {
  $.ajax({
    url: "./controller/dashboard/getEnableLAlert.php",
    type: "GET",
    dataType: "json",
    success: function (jsonResponse) {
      handleAlert = jsonResponse.enabled;

      // Update all checkboxes with the class
      document.querySelectorAll(".enableNotification").forEach((cb) => {
        cb.checked = handleAlert == 1;
      });
    },
    error: function (xhr, status, error) {
      console.error("Error:", status, error);
    },
  });
}

// // Enable Notification
// function handleIsEnable(el) {
//   // `el` is the checkbox that triggered the event
//   let getEnableCheck = el.checked ? '1' : '0'; // 1 = ON, 0 = OFF
//   handleAlert = getEnableCheck;

//   var xhr = new XMLHttpRequest();
//   xhr.open("GET", `./controller/dashboard/FleetEnableAlert.php?enable=${getEnableCheck}`, false); // synchronous
//   xhr.send();

//   if (xhr.status === 200) {
//     try {
//       var jsonResponse = JSON.parse(xhr.responseText);
//       showNotification('success', jsonResponse.messages);
//       return jsonResponse;
//     } catch (e) {
//       console.error("Error parsing JSON response: " + e);
//       return null;
//     }
//   } else {
//     console.error("Error: " + xhr.status + " " + xhr.statusText);
//     return null;
//   }
// }

// function getAlertStatus() {
//   var xhr = new XMLHttpRequest();
//   xhr.open("GET", './controller/dashboard/getEnableLAlert.php', false); // synchronous
//   xhr.send();

//   if (xhr.status === 200) {
//     try {
//       var jsonResponse = JSON.parse(xhr.responseText);
//       console.log(jsonResponse);
//       handleAlert = jsonResponse.enabled;

//       // Update all checkboxes with the class
//       document.querySelectorAll('.enableNotification').forEach(cb => {
//         cb.checked = (handleAlert == 1) ? true : false;
//       });

//       return jsonResponse;
//     } catch (e) {
//       console.error("Error parsing JSON response: " + e);
//       return null;
//     }
//   } else {
//     console.error("Error: " + xhr.status + " " + xhr.statusText);
//     return null;
//   }
// }

// Handle Fleet List

function handleFleetList(vehicleList) {
  let row = "";
  // Convert single vehicle object to an array if necessary
  const vehicles =
    vehicleList.V_ID && !vehicleList[Object.keys(vehicleList)[0]]?.V_ID
      ? [
          {
            ...vehicleList,
            location: vehicleList.Location,
            GPStime: vehicleList.GPSTIME,
          },
        ]
      : Object.values(vehicleList);

  vehicles.forEach((item, index) => {
    row += `
      <tr data-vid="${item.V_ID}" data-oid="${item.Objectid || ""}">
        <td>${index + 1}</td> <!-- Serial number -->
        <td style="display:none;">${item.V_ID || "-"}</td> <!-- V_ID -->
        <td>${item.VEH_REG || "-"}</td> <!-- Vehicle Registration -->
        <td>${item.FNAME || "-"}</td> <!-- First Name -->
        <td>${item.location || "-"}</td> <!-- Location -->
        <td>${item.speed || "-"}</td> <!-- Speed -->
        <td>${item.ign == 0 ? "OFF" : "ON"}</td> <!-- Ignition Status -->
        <td>${item.PowerVolt || "0"}</td> <!-- Ignition Status -->
        <td>${item.GPStime || "-"}</td> <!-- GPS Time -->
      </tr>
    `;
  });

  initializeDataTable(`fleetlistTable`, row, true);

  // Add hover + click for fleet table rows
  $("#fleetlistTable tbody")
    .off("click", "tr")
    .on("click", "tr", function () {
      const V_ID = $(this).data("vid");

      if (window.getSelection().toString()) {
        console.log("Text selected, ignoring row click.");
        return;
      }

      if (!V_ID) {
        console.warn("Row clicked but no V_ID found.");
        return;
      }

      // 1. Update Select2 dropdown value
      $("#navSearchInput").val(V_ID).trigger("change");

      // 2. Manually trigger the same select2:select event
      $("#navSearchInput").trigger({
        type: "select2:select",
        params: {
          data: { id: V_ID },
        },
      });

      const mapContainer = document.getElementById("map"); // replace with your map's container ID
      if (mapContainer) {
        mapContainer.scrollIntoView({ behavior: "smooth", block: "center" });
        mapContainer.focus?.(); // focus if it's focusable
      }

      // 3. Highlight the clicked row
      $("#fleetlistTable tbody tr").removeClass("active-row");
      $(this).addClass("active-row");
    });
}

// API Handlers
// function handleFleetApi() {
//   const formData = new FormData();
//   formData.append("FleetId", globalFleetId);

//   $.ajax({
//     url: "./controller/dashboard/fleet_api.php",
//     type: "POST",
//     data: formData,
//     processData: false,
//     contentType: false,
//     beforeSend: () => handleLoader("flex"),
//     success: (res) => {
//       const data = typeof res === "string" ? JSON.parse(res) : res;
//       renderRealHeader(numberFormat(data.total_mileage) || "0.00");
//       displayFleetStatsBox(data);
//       filterVehiclesByStatus(data.vehicle_list || {});
//       handleChartApiWithFilter(data.vehicle_list);
//       statHandlers.total_fleet.fn(statHandlers.total_fleet.data());
//       handleFleetList(res.vehicle_list);
//       updateGauge(res.overspeed || 0);
//     },
//     complete: () => handleLoader("none"),
//     error: (err) => console.error("API call failed:", err),
//   });
// }

function handleFleetApi(handleLoaderFlag = true) {
  const formData = new FormData();
  formData.append("FleetId", globalFleetId);
  $.ajax({
    url: "./controller/dashboard/fleet_api.php",
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    beforeSend: () => {
      if (handleLoaderFlag) {
        handleLoader("flex");
      }
    },
    success: (res) => {
      const data = typeof res === "string" ? JSON.parse(res) : res;

      // update all UI parts
      renderRealHeader(numberFormat(data.total_mileage) || "0.00");
      displayFleetStatsBox(data);
      filterVehiclesByStatus(data.vehicle_list || {});
      handleChartApiWithFilter(data.vehicle_list);
      updateGauge(data.overspeed || 0);
      localStorage.setItem("overSpeedVal", data.overspeed || 0);

      // refresh map & table with currently selected category
      const handler = statHandlers[currentSelectedKey];
      if (handler) {
        handler.fn(handler.data(), false); // ✅ disable bounds on interval refresh
        handleFleetList(handler.data());
      }
    },
    complete: () => {
      if (handleLoaderFlag) {
        handleLoader("none");
      }
    },
    error: (err) => console.error("API call failed:", err),
  });
}

// function handleFleetApiInterval() {
//   const formData = new FormData();
//   formData.append("FleetId", globalFleetId);

//   $.ajax({
//     url: "./controller/dashboard/fleet_api.php",
//     type: "POST",
//     data: formData,
//     processData: false,
//     contentType: false,
//     beforeSend: () => handleLoader("flex"),
//     success: (res) => {
//       const data = typeof res === "string" ? JSON.parse(res) : res;

//       // update all UI parts
//       renderRealHeader(numberFormat(data.total_mileage) || "0.00");
//       displayFleetStatsBox(data);
//       filterVehiclesByStatus(data.vehicle_list || {});
//       handleChartApiWithFilter(data.vehicle_list);
//       updateGauge(data.overspeed || 0);

//       // refresh map & table with currently selected category
//       const handler = statHandlers[currentSelectedKey];
//       if (handler) {
//         handler.fn(handler.data(), false); // ✅ disable bounds on interval refresh
//         handleFleetList(handler.data());
//       }
//     },
//     complete: () => handleLoader("none"),
//     error: (err) => console.error("API call failed:", err),
//   });
// }

function getASingleVehicleData(vid, objid) {
  const formData = new FormData();
  formData.append("veh_id", vid);
  formData.append("objectid", objid);

  $.ajax({
    url: "./controller/dashboard/vehicle_details.php",
    method: "POST",
    data: formData,
    processData: false,
    contentType: false,
    // beforeSend: () => handleLoader("flex"),
    success: (response) => {
      populateCharts(response);
      toggleLiveTrack();
      handleFleetList(response);
      stopFleetApiInterval();
      document.querySelectorAll(".vehicleNumber").forEach((element) => {
        element.textContent = response.VEH_REG;
      });
      // $('#fleetlistTable_filter input[type="search"]')
      //   .val(`${response.VEH_REG}`)
      //   .trigger("input");
    },
    // complete: () => handleLoader("none"),
    error: (xhr, status, error) => console.error("Error (FormData):", error),
  });
}

// Animation Utilities
function calculateAngle(lat1, lng1, lat2, lng2) {
  const dLng = ((lng2 - lng1) * Math.PI) / 180;
  const lat1Rad = (lat1 * Math.PI) / 180,
    lat2Rad = (lat2 * Math.PI) / 180;
  const y = Math.sin(dLng) * Math.cos(lat2Rad);
  const x =
    Math.cos(lat1Rad) * Math.sin(lat2Rad) -
    Math.sin(lat1Rad) * Math.cos(lat2Rad) * Math.cos(dLng);
  let angle = (Math.atan2(y, x) * 180) / Math.PI;
  return (angle + 360) % 360;
}

function calculateDegree(angle) {
  const directions = ["N", "NE", "E", "SE", "S", "SW", "W", "NW"];
  let degrees = Math.round((angle * 8) / 360);
  return directions[(degrees + 8) % 8];
}

function interpolateLatLng(from, to, t) {
  return {
    lat: from.lat + (to.lat - from.lat) * t,
    lng: from.lng + (to.lng - from.lng) * t,
  };
}

// function Geolocation(lat, lng) {
//   const xhr = new XMLHttpRequest();
//   // Attach query params to the URL
//   const url = `./controller/dashboard/location.php?lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}`;

//   xhr.open("GET", url, false); // false = synchronous request (not recommended in modern apps)
//   xhr.send(); // No body in GET request

//   return xhr.responseText.trim();
// }

async function Geolocation(lat, lng) {
  const url = `./controller/dashboard/location.php?lat=${lat}&lon=${lng}`;
  const response = await fetch(url);
  return (await response.text()).trim();
}

let lastGeoIndex = -1;
async function updateLocationOncePerPoint(index) {
  if (index === lastGeoIndex) return;
  lastGeoIndex = index;

  const point = selectedTrip[index];
  const locationText = await Geolocation(point.lat, point.lng);

  const locationElement = document.getElementById("setLocation");
  locationElement.textContent =
    locationText === "NA" ? `${point.lat},${point.lng}` : locationText;

  locationElement.setAttribute("title", locationText);
}

const geoCache = new Map();

async function getCachedLocation(lat, lng) {
  const key = `${lat},${lng}`;
  if (geoCache.has(key)) return geoCache.get(key);

  const location = await Geolocation(lat, lng);
  geoCache.set(key, location);
  return location;
}

// Trip Animation
async function updateFinalAnnotations() {
  if (!selectedTrip || currentIndex >= selectedTrip.length - 1) {
    const lastPoint = selectedTrip[selectedTrip.length - 1];
    movingMarker.position = {
      lat: parseFloat(lastPoint.lat),
      lng: parseFloat(lastPoint.lng),
    };
    movingMarker.setMap(map);
    map.setCenter(movingMarker.position);
    // document.getElementById("setLocation").innerText = Geolocation(
    //   lastPoint.lat,
    //   lastPoint.lng
    // );

    // let locationText = Geolocation(lastPoint.lat,lastPoint.lng);
    // let locationElement = document.getElementById("setLocation");
    // locationElement.textContent = locationText == "NA" ?  `${lastPoint.lat},${lastPoint.lng}`: locationText;
    // locationElement.setAttribute("title", locationText);

    let locationText = await Geolocation(lastPoint.lat, lastPoint.lng);
    let locationElement = document.getElementById("setLocation");

    locationElement.textContent =
      locationText === "NA"
        ? `${lastPoint.lat},${lastPoint.lng}`
        : locationText;

    locationElement.setAttribute("title", locationText);

    // Ensure the full text is shown in the title attribute (for the tooltip)
    const [date, time] = lastPoint.Gpstime.split(" ");
    document.getElementById("setDate").innerText = date;
    document.getElementById("setTime").innerText = time;
    document.getElementById("setSpeed").innerText = lastPoint.Speed;
    document.getElementById("setDistance").innerText = lastPoint.Distance;
    document.getElementById("setDirection").innerText = calculateDegree(0);
  }
}

function moveMarkerSmooth() {
  if (!selectedTrip || currentIndex >= selectedTrip.length - 1) {
    cancelAnimationFrame(animationFrameId);
    updateFinalAnnotations();
    status_action = "pause";
    updateIcon();
    return;
  }

  if (!segmentStartTime) {
    fromLatLng = {
      lat: parseFloat(selectedTrip[currentIndex].lat),
      lng: parseFloat(selectedTrip[currentIndex].lng),
    };
    toLatLng = {
      lat: parseFloat(selectedTrip[currentIndex + 1].lat),
      lng: parseFloat(selectedTrip[currentIndex + 1].lng),
    };
    segmentStartTime = performance.now();

    map.setCenter(fromLatLng); // ✅ smooth + cheap
  }

  const now = performance.now();
  const elapsed = (now - segmentStartTime) * animationSpeed;
  const t = Math.min(elapsed / segmentDuration, 1);
  const newLatLng = google.maps.geometry?.spherical
    ? google.maps.geometry.spherical.interpolate(fromLatLng, toLatLng, t)
    : interpolateLatLng(fromLatLng, toLatLng, t);

  if (movingMarker) {
    movingMarker.position = newLatLng;
    movingMarker.setMap(map);
  }
  // else {
  //   console.error("movingMarker is null. Cannot update position.");
  // }

  // map.setCenter(newLatLng);
  // console.log(newLatLng)
  // console.log(newLatLng.lat())
  const angle = calculateAngle(
    fromLatLng.lat,
    fromLatLng.lng,
    toLatLng.lat,
    toLatLng.lng
  );
  document.getElementById("setDirection").innerText = calculateDegree(angle);
  // let locationText = Geolocation(newLatLng.lat(),newLatLng.lng());
  // let locationElement = document.getElementById("setLocation");
  // locationElement.textContent = locationText == "NA" ?  `${lastPoint.lat},${lastPoint.lng}`: locationText;
  // locationElement.setAttribute("title", locationText);

  updateLocationOncePerPoint(currentIndex);

  // locationElement.textContent = locationText;
  // Ensure the full text is shown in the title attribute (for the tooltip)
  const [date, time] = selectedTrip[currentIndex].Gpstime.split(" ");
  document.getElementById("setDate").innerText = date;
  document.getElementById("setTime").innerText = time;
  document.getElementById("setSpeed").innerText =
    selectedTrip[currentIndex].Speed;
  document.getElementById("setDistance").innerText =
    selectedTrip[currentIndex].Distance;

  if (t < 1) {
    animationFrameId = requestAnimationFrame(moveMarkerSmooth);
  } else {
    currentIndex++;
    segmentStartTime = null;
    if (status_action === "play") {
      animationFrameId = requestAnimationFrame(moveMarkerSmooth);
    }
  }
}

function startMovement() {
  if (status_action === "play" && selectedTrip) {
    if (currentIndex >= selectedTrip.length - 1) {
      currentIndex = 0;
      movingMarker.position = {
        lat: parseFloat(selectedTrip[0].lat),
        lng: parseFloat(selectedTrip[0].lng),
      };
      movingMarker.setMap(map);
      map.setCenter(movingMarker.position);
    }
    segmentStartTime = null;
    animationFrameId = requestAnimationFrame(moveMarkerSmooth);
  }
}

function stopMovement() {
  if (animationFrameId) {
    cancelAnimationFrame(animationFrameId);
    animationFrameId = null;
  }
  status_action = "pause";
  updateIcon();
}

function statusPlayPause() {
  status_action = status_action === "pause" ? "play" : "pause";
  updateIcon();
  status_action === "play" ? startMovement() : stopMovement();
}

function statusPlayFast() {
  const currentIndex = speedMultipliers.indexOf(animationSpeed);
  animationSpeed =
    speedMultipliers[(currentIndex + 1) % speedMultipliers.length];
  document.getElementById("speedMultiplier").innerText = `${animationSpeed}x`;
  if (status_action === "play") startMovement();
}

function statusPlaySlow() {
  const currentIndex = speedMultipliers.indexOf(animationSpeed);
  animationSpeed =
    speedMultipliers[
      (currentIndex - 1 + speedMultipliers.length) % speedMultipliers.length
    ];
  document.getElementById("speedMultiplier").innerText = `${animationSpeed}x`;
  if (status_action === "play") startMovement();
}

function updateIcon() {
  const icon = document.getElementById("playPauseIcon");
  icon.classList.toggle("fa-pause-circle", status_action === "play");
  icon.classList.toggle("fa-play-circle", status_action === "pause");
}

// Trip Selection and History
function onclickTrip(id) {
  selectedTrip = tripList[id];
  const startTrip = selectedTrip[0],
    endTrip = selectedTrip[selectedTrip.length - 1];
  // clearMarkers("onlcickTrip");
  // clearPolylines();

  const path = selectedTrip.map((trip) => ({
    lat: parseFloat(trip.lat),
    lng: parseFloat(trip.lng),
  }));
  // map.polyline = new google.maps.Polyline({
  //   path,
  //   strokeColor: "#4a7ad3",
  //   strokeOpacity: 1.0,
  //   strokeWeight: 4,
  //   map,
  // });

  // Remove existing markers if they exist
  if (startMarker) {
    startMarker.map = null;
    startMarker = null;
  }

  if (endMarker) {
    endMarker.map = null;
    endMarker = null;
  }

  if (movingMarker) {
    movingMarker.map = null;
    movingMarker = null;
  }

  // Now add the new markers
  startMarker = new AdvancedMarkerElement({
    position: {
      lat: parseFloat(startTrip.lat),
      lng: parseFloat(startTrip.lng),
    },
    map,
    content: createCustomIcon("./assets/img/points/start.png", 25, 25),
  });

  endMarker = new AdvancedMarkerElement({
    position: {
      lat: parseFloat(endTrip.lat),
      lng: parseFloat(endTrip.lng),
    },
    map,
    content: createCustomIcon("./assets/img/points/end.png", 25, 25),
  });

  movingMarker = new AdvancedMarkerElement({
    position: path[0],
    map,
    content: createCustomIcon("./assets/img/cars/moving-loc.png", 28, 35),
  });

  currentIndex = 0;
  animationSpeed = 1;
  document.getElementById("speedMultiplier").innerText = "1x";
  $("#detailContainer").fadeIn(500);
  status_action = "pause";
  updateIcon();

  const bounds = new google.maps.LatLngBounds();
  path.forEach((point) => bounds.extend(point));
  map.fitBounds(bounds, 100);
  map.setCenter(path[0]);

  const card = document.getElementById(`trip_card${id}`);
  if (card) {
    document
      .querySelectorAll(".vehicleCard")
      .forEach((el) => el.classList.remove("active"));
    card.classList.add("active");
    setTimeout(() => document.getElementById("fleetToggleBtn").click(), 300);
  }
}

function handleDaySelection(activeButton, value) {
  const allButtonNodes = document.querySelectorAll(`[id^='dayButton']`);
  const selectVehicleValue = document.querySelector("#navSearchInput").value;
  resetMapLayer("markers");
  clearMarkers();
  clearPolylines();
  stopMovement();
  clearTripRangeUI();

  if (!activeButton) {
    allButtonNodes.forEach((button) => button.classList.remove("active"));
    document.getElementById("fltContainer").style.display = "none";
    return;
  }

  const activeButtonNode = document.getElementById(activeButton);
  if (selectVehicleValue) {
    allButtonNodes.forEach((button) =>
      button.classList.toggle("active", button === activeButtonNode)
    );
  }

  document.getElementById("detailContainer").style.display = "none";
  if (selectVehicleValue) {
    stopTrackingAndResetButton();
    const ctgetAllzone = document.getElementById("ctgetAllzone");
    if (ctgetAllzone.classList.contains("active")) {
      ctgetAllzone.classList.remove("active");
    }
    handleTrackHistory(
      selectVehicleValue,
      day_list[value] + " 00:00:00",
      day_list[value] + " 23:59:59"
    );
  }
}

function getNearestTripPoint(latLng, allPoints) {
  let nearest = null;
  let minDist = Infinity;

  allPoints.forEach((p) => {
    const dLat = latLng.lat() - parseFloat(p.lat);
    const dLng = latLng.lng() - parseFloat(p.lng);
    const dist = dLat * dLat + dLng * dLng;
    if (dist < minDist) {
      minDist = dist;
      nearest = p;
    }
  });
  return nearest;
}

function handleTrackHistory(vehId, startTime, endTime) {
  console.log(startTime, endTime);
  const formData = new FormData();
  formData.append("veh_id", vehId);
  formData.append("start_time", startTime);
  formData.append("end_time", endTime);
  formData.append("fleetid", globalFleetId);

  $.ajax({
    url: "./controller/dashboard/track_history.php",
    method: "POST",
    data: formData,
    processData: false,
    contentType: false,
    beforeSend: () => handleLoader("flex"),
    success: async (data) => {
      tripList = data.trip || [];
      clearPolylines();

      if (tripList.length) {
        const path = data.polyline.map((p) => ({
          lat: parseFloat(p[0]),
          lng: parseFloat(p[1]),
        }));

        const polyline = new google.maps.Polyline({
          path,
          strokeColor: defaultPolylineColor,
          strokeOpacity: 1.0,
          strokeWeight: 6,
          map,
        });

        map.polyline = polyline;

        map.fitBounds(
          path.reduce(
            (bounds, p) => bounds.extend(p),
            new google.maps.LatLngBounds()
          ),
          100
        );

        // Create an InfoWindow for hover details
        const hoverInfo = new google.maps.InfoWindow({
          content: "",
          disableAutoPan: true,
        });

        // // Add mouseover/mouseout listeners for polyline hover
        google.maps.event.addListener(polyline, "mousemove", async function (event) {
          // Find nearest point info based on event location
          const nearestPoint = getNearestTripPoint(event.latLng, tripList.flat());
          console.log(nearestPoint)
          if (nearestPoint) {
            const content = `
              <div style="font-family:'Segoe UI', Tahoma, sans-serif; font-size:13px; padding:6px 8px; color:#333;">
                <div><strong>🕒 Time:</strong> ${nearestPoint.Gpstime}</div>
                <div><strong>📍 Location:</strong> ${await Geolocation(nearestPoint.lat, nearestPoint.lng)}</div>
                <div><strong>🚗 Speed:</strong> ${nearestPoint.Speed || "-"} km/h</div>
              </div>
            `;
            hoverInfo.setContent(content);
            hoverInfo.setPosition(event.latLng);
            hoverInfo.open(map);
          }
        });

        // let hoverTimeout = null;

        // google.maps.event.addListener(polyline, "mousemove", function (event) {
        //   if (hoverTimeout) return; // throttle

        //   hoverTimeout = setTimeout(async () => {
        //     hoverTimeout = null;

        //     const nearestPoint = getNearestTripPoint(
        //       event.latLng,
        //       tripList.flat()
        //     );
        //     if (!nearestPoint) return;

        //     const location = await getCachedLocation(
        //       nearestPoint.lat,
        //       nearestPoint.lng
        //     );

        //     const content = `
        //       <div style="font-family:'Segoe UI', Tahoma, sans-serif; font-size:13px; padding:6px 8px; color:#333;">
        //         <div><strong>🕒 Time:</strong> ${nearestPoint.Gpstime}</div>
        //         <div><strong>📍 Location:</strong> ${location}</div>
        //         <div><strong>🚗 Speed:</strong> ${
        //           nearestPoint.Speed || "-"
        //         } km/h</div>
        //       </div>
        //     `;

        //     hoverInfo.setContent(content);
        //     hoverInfo.setPosition(event.latLng);
        //     hoverInfo.open(map);
        //   }, 150); // runs max ~6 times/sec
        // });

        google.maps.event.addListener(polyline, "mouseout", function () {
          hoverInfo.close();
        });

        if (data.stops?.length) {
          // const infoWindow = new google.maps.InfoWindow();
          const infoWindow = new google.maps.InfoWindow({
            content: "",
            disableAutoPan: true,
          });
          data.stops.forEach((stop) => {
            const position = {
              lat: parseFloat(stop.coordinates.lat),
              lng: parseFloat(stop.coordinates.lng),
            };
            const markerElement = document.createElement("div");
            markerElement.style.backgroundImage =
              "url('https://maps.google.com/mapfiles/ms/icons/red-dot.png')";
            markerElement.style.backgroundSize = "contain";
            markerElement.style.width = "32px";
            markerElement.style.height = "32px";

            const marker = new google.maps.marker.AdvancedMarkerView({
              position,
              map,
              content: markerElement,
              title: "Stop",
            });

            marker.addListener("click", () => {
              infoWindow.setContent(`
                <div style="font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 14px; padding: 6px 8px; color: #333; line-height: 1.6;">
                  <div style="font-weight: bold; font-size: 15px; text-align: center; margin-bottom: 8px;">🛑 Stop Info</div>
                  <div><strong>📍 Location:</strong> ${
                    stop.address || "-"
                  }</div>
                  <div><strong>🕒 Stop Time:</strong> ${
                    stop.gps_time || "-"
                  }</div>
                  <div><strong>⏱ Duration:</strong> ${
                    stop.duration || "-"
                  }</div>
                </div>
              `);
              infoWindow.open(map, marker);
            });

            stopsMarkers.push(marker);
          });
        }

        const sliderContainer = document.getElementById("vehicleSlider");
        sliderContainer.innerHTML = "";
        // tripList.forEach((trip, index) => {
        //   const startTrip = trip[0],
        //     endTrip = trip[trip.length - 1];
        //   sliderContainer.innerHTML += `
        //     <div class="card main-card vehicleCard text-start" id="trip_card${index}" onclick="onclickTrip(${index})">
        //       <div class="card-body">
        //         <div class="d-flex align-items-center cardHeader mb-2">
        //           <i class="fas fa-lg fa-fw me-2 fa-route"></i>
        //           <h6>Distance: ${endTrip.Distance} Km</h6>
        //         </div>
        //         <div class="infoSection">
        //           <div class="d-flex align-items-center gap-2 cardInfoRow mb-1">
        //             <p class="mb-0">${startTrip.Gpstime.split(" ")[1]}</p>
        //             <div class="indicatorDot dotGreen"></div>
        //             <p class="mb-0" style='line-height: 1.5;'>${await Geolocation(
        //               startTrip.lat,
        //               startTrip.lng
        //             )}</p>
        //           </div>
        //           <div class="d-flex align-items-center gap-2 cardInfoRow">
        //             <p class="mb-0">${endTrip.Gpstime.split(" ")[1]}</p>
        //             <div class="indicatorDot dotRed"></div>
        //             <p class="mb-0" style='line-height: 1.5;'>${await Geolocation(
        //               endTrip.lat,
        //               endTrip.lng
        //             )}</p>
        //           </div>
        //         </div>
        //       </div>
        //     </div>`;
        // });
 document.getElementById("fltContainer").style.display = "none";
        for (let index = 0; index < tripList.length; index++) {
          const trip = tripList[index];
          const startTrip = trip[0];
          const endTrip = trip[trip.length - 1];

          const [startLocation, endLocation] = await Promise.all([
            getCachedLocation(startTrip.lat, startTrip.lng),
            getCachedLocation(endTrip.lat, endTrip.lng),
          ]);

          sliderContainer.innerHTML += `
    <div class="card main-card vehicleCard text-start" id="trip_card${index}" onclick="onclickTrip(${index})">
      <div class="card-body">
        <div class="d-flex align-items-center cardHeader mb-2">
          <i class="fas fa-lg fa-fw me-2 fa-route"></i>
          <h6>Distance: ${endTrip.Distance} Km</h6>
        </div>
        <div class="infoSection">
          <div class="d-flex align-items-center gap-2 cardInfoRow mb-1">
            <p class="mb-0">${startTrip.Gpstime.split(" ")[1]}</p>
            <div class="indicatorDot dotGreen"></div>
            <p class="mb-0">${startLocation}</p>
          </div>
          <div class="d-flex align-items-center gap-2 cardInfoRow">
            <p class="mb-0">${endTrip.Gpstime.split(" ")[1]}</p>
            <div class="indicatorDot dotRed"></div>
            <p class="mb-0">${endLocation}</p>
          </div>
        </div>
      </div>
    </div>`;
        }

        document.getElementById("fltContainer").style.display = "block";
        isfleetCardVisible = false;
        document.getElementById("fleetToggleBtn").click();
      } else {
        document.getElementById("fltContainer").style.display = "none";
        showNotification("info", "No Trip Found For This Date");
      }
    },
    complete: () => handleLoader("none"),
    error: (xhr, status, error) => console.error("Error (FormData):", error),
  });
}
perviouslat = 0;
perviouslon = 0;
// let updatedPosition;
// Live Tracking
async function LiveTrack(vehicleId) {
  try {
    if (!vehicleId) throw new Error("Vehicle ID is empty or invalid");
    if (!map) throw new Error("Map object is not initialized");

    const formData = new FormData();
    formData.append("vehicle_id", vehicleId);
    formData.append("lat", perviouslat);
    formData.append("lon", perviouslon);
    const response = await fetch("./controller/dashboard/livetrack.php", {
      method: "POST",
      body: formData,
    });
    const data = await response.json();
    const {
      lat,
      lng,
      message: messageId,
      gps: gpsTime,
      speed,
      angle,
      ign_value: ignition,
      seat_belt: seatbelt,
    } = data;

    const latitude = parseFloat(lat),
      longitude = parseFloat(lng);
    if (isNaN(latitude) || isNaN(longitude)) {
      throw new Error(`Invalid coordinates: lat=${lat}, lng=${lng}`);
    }

    perviouslat = lat;
    perviouslon = lng;

    document.getElementById("liveTrackDetailContainer").style.display = "block";
    document.getElementById("setltSeatbeltStatus").textContent =
      seatbelt || "N/A";
    document.getElementById("setltSpeed").textContent = `${speed || 0}`;
    document.getElementById("setltTime").textContent = gpsTime || "N/A";
    document.getElementById("setltIng").textContent =
      ignition === 1 ? "ON" : "OFF";

    const directions = ["N", "NE", "E", "SE", "S", "SW", "W", "NW"];
    document.getElementById("setltDirection").textContent =
      directions[Math.round((parseInt(angle || 0) * 8) / 360 + 8) % 8];

    const addressResponse = await fetch(
      `./controller/dashboard/location.php?lat=${latitude}&lon=${longitude}`
    );

    // Read response only once
    let address = (await addressResponse.text()).trim();

    // Replace "NA" with lastPoint coordinates
    if (address === "NA") {
      address = `${latitude},${longitude}`;
    }

    // Update DOM
    document.getElementById("setltlocation").textContent = address;

    const position1 = { lat: latitude, lng: longitude };
    currentMessageId = messageId;
    markers.forEach((marker) => marker.setMap(null));
    markers = [];

    if (markerAnimationId) {
      cancelAnimationFrame(markerAnimationId);
      markerAnimationId = null;
    }

    // flightPlanCoordinates.push(position);
    // if (flightPlanCoordinates.length > maxPoints) flightPlanCoordinates.shift();

    // ----- OSRM + flightPlanCoordinates handling -----
    if (Array.isArray(data.osrm) && data.osrm.length > 0) {
      // Clear old points
      flightPlanCoordinates.length = 0;

      // Fill from OSRM  [lng, lat] → {lat, lng}
      data.osrm.forEach(([lng, lat]) => {
        flightPlanCoordinates.push({
          lat: parseFloat(lat),
          lng: parseFloat(lng),
        });
      });
    } else {
      // Normal live tracking fallback
      flightPlanCoordinates.push(position1);
      if (flightPlanCoordinates.length > maxPoints) {
        flightPlanCoordinates.shift();
      }
    }

    const last = flightPlanCoordinates?.at(-1);
    const position = {
      lat: last?.lat ?? latitude,
      lng: last?.lng ?? longitude,
    };

    // console.log(updatedPosition)
    console.log(position);

    const iconPath =
      ignition === 1
        ? "./assets/img/cars/moving-loc.png"
        : "./assets/img/cars/stopped-loc.png";
    const marker = new AdvancedMarkerElement({
      position,
      map,
      content: createCustomIcon(iconPath, 28, 35),
      title: document.querySelector(".vehicleNumber").innerHTML || "Vehicle",
    });
    markers.push(marker);

    markers.push(marker);

    if (flightPath) flightPath.setMap(null);
    flightPath = new google.maps.Polyline({
      path: flightPlanCoordinates,
      geodesic: true,
      strokeColor: defaultPolylineColor,
      strokeOpacity: 1.0,
      strokeWeight: 4,
      map,
    });

    const bounds = new google.maps.LatLngBounds();
    flightPlanCoordinates.forEach((point) => bounds.extend(point));
    map.fitBounds(bounds, { padding: 50 });
    google.maps.event.addListenerOnce(map, "bounds_changed", () => {
      if (map.getZoom() > 15) map.setZoom(15);
    });
    google.maps.event.trigger(map, "resize");

    if (flightPlanCoordinates.length >= 2) {
      const startPosition =
        flightPlanCoordinates[flightPlanCoordinates.length - 2];
      animateMarkerToPoint(marker, startPosition, position);
    }
  } catch (error) {
    console.error("LiveTrack error:", error);
  }

  liveTrackTimeout = setTimeout(() => LiveTrack(vehicleId), 30000);
}

function animateMarkerToPoint(marker, start, end) {
  let step = 0;
  const numSteps = 100,
    duration = 29500,
    interval = duration / numSteps;

  function interpolate(start, end, fraction) {
    return {
      lat: start.lat + (end.lat - start.lat) * fraction,
      lng: start.lng + (end.lng - start.lng) * fraction,
    };
  }

  function animate() {
    if (step < numSteps) {
      const fraction = step / numSteps;
      const interpolatedPosition = interpolate(start, end, fraction);
      marker.position = interpolatedPosition;
      if (flightPath)
        flightPath.setPath([
          ...flightPlanCoordinates.slice(0, -1),
          interpolatedPosition,
        ]);
      map.panTo(interpolatedPosition);
      step++;
      markerAnimationId = requestAnimationFrame(animate);
    } else {
      marker.position = end;
      if (flightPath) flightPath.setPath(flightPlanCoordinates);
    }
  }

  animate();
}

function stopTrackingAndResetButton() {
  perviouslat = 0;
  perviouslon = 0;
  const liveTrackButton = document.getElementById("liveTrackButton");
  if (liveTrackButton.classList.contains("active")) {
    liveTrackButton.classList.remove("active");
  }
  if (isTracking) clearLiveTrack();
}

function toggleLiveTrack() {
  if (isToggling) return;
  isToggling = true;

  const vehicleId =
    document.querySelector("#navSearchInput").value || globalVehicleID;
  const liveTrackButton = document.getElementById("liveTrackButton");

  if (!vehicleId) {
    console.error("No vehicle ID provided for LiveTrack");
    isToggling = false;
    return;
  }

  if (isTracking) {
    clearLiveTrack();
    liveTrackButton.classList.remove("active");
    isTracking = false;
  } else {
    globalVehicleID = vehicleId;
    startLiveTrack(vehicleId);
    liveTrackButton.classList.add("active");
    isTracking = true;
  }

  setTimeout(() => (isToggling = false), 1000);
}

function startLiveTrack(vehicleId) {
  handleDaySelection();
  document.getElementById("fltContainer").style.display = "none";
  document.getElementById("detailContainer").style.display = "none";
  resetMapLayer("markers");
  clearTripRangeUI();
  clearLiveTrack();
  clearMarkers();
  clearPolylines();
  stopMovement();
  LiveTrack(vehicleId);
  isTracking = true;
}

function clearLiveTrack() {
  if (liveTrackTimeout) clearTimeout(liveTrackTimeout);
  if (markerAnimationId) cancelAnimationFrame(markerAnimationId);
  markers.forEach((marker) => marker.setMap(null));
  markers = [];
  if (flightPath) flightPath.setMap(null);
  flightPlanCoordinates = [];
  isTracking = false;

  document.getElementById("liveTrackDetailContainer").style.display = "none";
  document.getElementById("setltlocation").textContent = "";
  // document.getElementById("setltCoordinates").textContent = "";
  document.getElementById("setltSeatbeltStatus").textContent = "N/A";
  document.getElementById("setltSpeed").textContent = "0";
  document.getElementById("setltTime").textContent = "N/A";
  document.getElementById("setltDirection").textContent = "N/A";
}

function clearAllZones() {
  zonePolygons?.forEach((polygon) => polygon.setMap(null));
  zonePolygons = [];
  polyzone_list?.forEach((polygon) => polygon.setMap(null));
  polyzone_list = [];
  isZoneVisible = false;
  zoneVisible = true;
}

// UI Event Handlers
function resetMapElement() {
  handleDaySelection();
  $("#sliderContainer").fadeOut(400, () => {
    $("#liveFleetIndicate").fadeIn(500);
    $("#ucBoundaryContainer").fadeIn(500);
    $("#sltZoneContainer").fadeIn(500);
    $("#detailContainer").fadeOut(500);
    $("#liveTrackDetailContainer").fadeOut(500);
  });
  $("#navSearchInput").val(null).trigger("change");
}

// function initializeCustomTripRange() {
//   console.log('custom trip date range initialized!');
  // const customTripDateRange = $(`input[name="customTripDateRange"]`);
  // customTripDateRange.daterangepicker({
  //   timePicker: true,
  //   autoUpdateInput: false,
  //   locale: { format: "MM/DD/YYYY hh:mm A", cancelLabel: "Clear" },
  // });

  // customTripDateRange.on("apply.daterangepicker", (ev, picker) => {
  //   $(this).val(picker.startDate.format("MM/DD/YYYY hh:mm A") + " - " + picker.endDate.format("MM/DD/YYYY hh:mm A"));
  // });

  // customTripDateRange.on("cancel.daterangepicker", () => $(this).val(""));

  // var customTripDateRange = $(`input[name="customTripDateRange"]`);
  // customTripDateRange.daterangepicker({
  //   timePicker: true,
  //   autoUpdateInput: false, // Start with empty input
  //   locale: {
  //     format: "MM/DD/YYYY hh:mm A",
  //     cancelLabel: "Clear", // Adds a clear button
  //   },
  // });

  // When user selects a range, update the input value
  // customTripDateRange.on("apply.daterangepicker", function (ev, picker) {
  //   $(this).val(
  //     picker.startDate.format("MM/DD/YYYY hh:mm A") +
  //       " - " +
  //       picker.endDate.format("MM/DD/YYYY hh:mm A")
  //   );
  // });

  // When user clicks cancel, clear the input
//   customTripDateRange.on("cancel.daterangepicker", function (ev, picker) {
//     $(this).val("");
//   });
// }

function resetDateRangeInput() {
  const dateRangeInput = $("#customTripDateRange");
  if (dateRangeInput.val()) {
    dateRangeInput.val("");
    dateRangeInput.data("daterangepicker").setStartDate(moment());
    dateRangeInput.data("daterangepicker").setEndDate(moment());
  }
}

function clearTripRangeUI() {
  document.getElementById("customRangeShow").style.display = "none";
  const replayBtn = document.getElementById("ctTripReplay");
  if (replayBtn.classList.contains("active"))
    replayBtn.classList.remove("active");
  document.querySelector("#startDate").textContent = "";
  document.querySelector("#endDate").textContent = "";
  resetDateRangeInput();
}

// Event Listeners
document
  .getElementById("liveTrackButton")
  .addEventListener("click", toggleLiveTrack);

// document
//   .getElementById("customTripForm")
//   .addEventListener("submit", (event) => {
//     event.preventDefault();
//     const dateRangeInput = $("#customTripDateRange"),
//       dateRange = dateRangeInput.val();

//     if (dateRange) {
//       clearTripRangeUI();
//       stopTrackingAndResetButton();
//       resetMapLayer("markers");
//       clearMarkers();
//       clearPolylines();
//       stopMovement();

//       const [startRaw, endRaw] = dateRange.split(" - ");
//       const inputFormat = "MM/DD/YYYY hh:mm A",
//         displayFormat = "MMM D, YYYY [at] hh:mm A";
//       const startMoment = moment(startRaw, inputFormat),
//         endMoment = moment(endRaw, inputFormat);

//       if (!startMoment.isValid() || !endMoment.isValid()) {
//         alert("Invalid date format");
//         return;
//       }

//       document.querySelector("#startDate").textContent = `(${startMoment.format(
//         displayFormat
//       )})`;
//       document.querySelector("#endDate").textContent = `(${endMoment.format(
//         displayFormat
//       )})`;
//       document.getElementById("customRangeShow").style.display = "block";
//       document.getElementById("detailContainer").style.display = "none";
//       document.getElementById("ctTripReplay").classList.add("active");

//       const vehId =
//         document.querySelector("#navSearchInput").value || globalVehicleID;

//       handleTrackHistory(
//         vehId,
//         startMoment.format("YYYY-MM-DD HH:mm:00"),
//         endMoment.format("YYYY-MM-DD HH:mm:59")
//       );

//       dateRangeInput.val("");
//       dateRangeInput.data("daterangepicker").setStartDate(moment());
//       dateRangeInput.data("daterangepicker").setEndDate(moment());
//       hideModal("customTripModal");
//     } else {
//       alert("Please select a valid date range.");
//     }
//   });

function handleModalFocus() {
  let lastModalTrigger = null;

  // Track which element opened a modal
  $(document).on("click", '[data-bs-toggle="modal"]', function () {
    lastModalTrigger = this;
  });

  // When any modal starts hiding
  $(document).on("hide.bs.modal", ".modal", function () {
    // If the focused element is inside the modal, blur it
    if (this.contains(document.activeElement)) {
      document.activeElement.blur();
    }
  });

  // When any modal is completely hidden
  $(document).on("hidden.bs.modal", ".modal", function () {
    // Restore focus to the last trigger if available
    if (lastModalTrigger) {
      $(lastModalTrigger).focus();
    } else {
      // Fallback: focus on body to avoid focus being stuck in hidden content
      $("body").attr("tabindex", "-1").focus().removeAttr("tabindex");
    }
  });
}

// Run this after jQuery and Bootstrap are loaded
$(handleModalFocus);

// handle Toogle UC
let kmlLayers = [];
let toggleUCButtons = document.querySelectorAll(".toggleUCButton");
let UCvisible = true;

toggleUCButtons.forEach(function (button) {
  button.addEventListener("click", toggleUC);
});

function toggleUC() {
  if (UCvisible) {
    for (let i = 0; i < kmlfilelist.length; i++) {
      let origin = window.location.origin;
      // Extract the first path segment (e.g., "new_fleet") from the pathname
      let pathSegments = window.location.pathname.split("/");
      let basePath = pathSegments[1]; // Assuming the first segment is "new_fleet"
      // Construct the final URL
      let url = `${origin}/${basePath}/controller/dashboard/kmlfilesupload/${globalFleetId}/${kmlfilelist[i]}`;

      // let url = `https://iot.itecknologi.com/fleet/controller/dashboard/kmlfilesupload/${globalFleetId}/${kmlfilelist[i]}`;
      console.log(url);
      console.log(url);
      let kmzLayer = new google.maps.KmlLayer({
        url: url,
        map: map,
      });
      kmlLayers.push(kmzLayer);
    }

    // Add "active" class to all toggle buttons
    toggleUCButtons.forEach(function (button) {
      button.classList.add("active");
    });

    UCvisible = false;
  } else {
    // Remove KML layers from the map
    kmlLayers.forEach((layer) => layer.setMap(null));
    kmlLayers = []; // Optional: clear the array

    // Remove "active" class from all toggle buttons
    toggleUCButtons.forEach(function (button) {
      button.classList.remove("active");
    });

    UCvisible = true;
  }
}

$(function () {
  if ($.fn.select2) {
    $("#navSearchInput").select2();
    $("#navSearchInput").on("select2:select", () => {
      const selectedValue = $("#navSearchInput").val();
      const vehicleList = Object.values(ttlFleet || []);
      const matchedVehicle = vehicleList.find(
        (vehicle) => vehicle.V_ID == selectedValue
      );

      clearLiveTrack();
      resetMapLayer("markers");
      clearTripRangeUI();
      stopFleetApiInterval();

      if (matchedVehicle) {
        handleDaySelection();
        const ctgetAllzone = document.getElementById("ctgetAllzone");
        if (ctgetAllzone.classList.contains("active")) {
          ctgetAllzone.classList.remove("active");
        }
        getASingleVehicleData(matchedVehicle.V_ID, matchedVehicle.Objectid);
        $("#ucBoundaryContainer").fadeOut(200);
        $("#liveFleetIndicate").fadeOut(200, () => {
          $("#sltZoneContainer").fadeOut(200);

          $("#sliderContainer").fadeIn(300);
        });
      } else if (selectedValue === "allVehicle") {
        startFleetApiInterval();
        document
          .querySelectorAll(".vehicleNumber")
          .forEach((el) => (el.textContent = "(All Vehicle)"));
        statHandlers.total_fleet.fn(statHandlers.total_fleet.data());
        handleFleetList(statHandlers.total_fleet.data());
        resetMapElement();
      } else {
        resetMapElement();
        console.warn("No vehicles found matching selected value");
        resetMapLayer();
        clearLiveTrack();
        clearTripRangeUI();
      }
    });
  } else {
    console.error("Select2 not loaded — cannot bind select event.");
  }
});

document.addEventListener("DOMContentLoaded", () => {
  // setTimeout(() => {
  const data = {
    total_fleet: 0,
    total_hb: 0,
    total_idle: 0,
    total_moving: 0,
    total_nr: 0,
    total_os: 0,
    total_stopped: 0,
  };
  getAlertStatus();
  renderRealHeader("0.00");
  displayFleetStatsBox(data);
  // handleSetting();

  handleFleetApi();
  startFleetApiInterval();
  // initializeCustomTripRange();

  // }, 1500); // 1500 milliseconds = 1 seconds
});

const searchInput = document.getElementById("searchLocation");
const latLongInput = document.getElementById("custlatlong");
const suggestionList = document.getElementById("suggestionList");

let debounceTimer1;

// Debounce input
searchInput.addEventListener("input", function () {
  const query = this.value.trim();

  clearTimeout(debounceTimer1);

  // if (query.length >= 3) {
  //   debounceTimer1 = setTimeout(() => {
  //     fetchLocation(query);
  //   }, 500); // wait 500ms
  // } else {
  //   suggestionList.style.display = "none";
  //   suggestionList.innerHTML = "";
  // }

  const latLngPattern = /^-?\d+(\.\d+)?\s*,\s*-?\d+(\.\d+)?$/;

  if (query.length >= 3) {
    debounceTimer1 = setTimeout(() => {
      if (!latLngPattern.test(query)) {
        fetchLocation(query);
      } else {
        suggestionList.style.display = "none";
        suggestionList.innerHTML = "";
        latLongInput.value = `${query}`;
        updateCustZone();
        // You can also handle lat,lng directly here if needed
        // e.g., move map to that position
      }
    }, 500);
  } else {
    suggestionList.style.display = "none";
    suggestionList.innerHTML = "";
  }
});

function fetchLocation(query) {
  const formData = new FormData();
  formData.append("search", query);

  fetch("/fleet/controller/customizegeofence/searchgeofence.php", {
    method: "POST",
    body: formData,
  })
    .then((res) => res.text())
    .then((text) => {
      let response;
      try {
        response = JSON.parse(text);
      } catch (e) {
        console.error("Invalid JSON response", text);
        return;
      }

      if (response.success && Array.isArray(response.data)) {
        showSuggestions(response.data); // ✅ pass only array
      } else {
        console.warn("No valid locations found");
        showSuggestions([]);
      }
    })
    .catch((err) => console.error("Fetch error:", err));
}

function showSuggestions(locations) {
  suggestionList.innerHTML = "";

  if (!locations.length) {
    suggestionList.style.display = "none";
    return;
  }

  locations.forEach((loc) => {
    const li = document.createElement("li");
    li.className = "list-group-item list-group-item-action";
    li.textContent = loc.location;

    li.addEventListener("click", () => {
      console.log("Selected location:" + loc);
      searchInput.value = loc.location;
      latLongInput.value = `${loc.Latitude}, ${loc.Longitude}`;
      suggestionList.style.display = "none";
      suggestionList.innerHTML = "";
      updateCustZone();
    });

    suggestionList.appendChild(li);
  });

  suggestionList.style.display = "block";
}

// Hide suggestions if clicked outside
document.addEventListener("click", function (e) {
  if (!searchInput.contains(e.target) && !suggestionList.contains(e.target)) {
    suggestionList.style.display = "none";
  }
});
