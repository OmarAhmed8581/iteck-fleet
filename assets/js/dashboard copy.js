/**
 * * Handle the map
*/

let map, AdvancedMarkerElement, PinElement;

// Global status objects
const moving = {};
const nr = {};
const stopped = {};
const idling = {};
const speeding = {};
let ttlFleet = {};

// Global status map for vehicle filtering
const statusMap = { moving, nr, stopped, idling, speeding };

// Fleet statistics configuration
const fleetDataInitial = [
    { key: "total_fleet", label: "Fleet", color: "#45627f", icon: "fa-car" },
    { key: "total_nr", label: "NR", color: "#34c5a8", icon: "fa-satellite-dish" },
    { key: "total_moving", label: "Moving", color: "#239b56", icon: "fa-arrow-right" },
    { key: "total_stopped", label: "Stopped", color: "#e74c3c", icon: "fa-stop-circle" },
    { key: "total_os", label: "Over Speed", color: "#7d3c98", icon: "fa-tachometer-alt" },
    { key: "total_idle", label: "Idled", color: "#f5b041", icon: "fa-pause-circle" }
];

// Mapping of statistic keys to handler functions and data objects
const statHandlers = {
    total_fleet: { fn: createMarkers, data: () => ttlFleet },
    total_moving: { fn: createMarkers, data: () => moving },
    total_stopped: { fn: createMarkers, data: () => stopped },
    total_nr: { fn: createMarkers, data: () => nr },
    total_idle: { fn: createMarkers, data: () => idling },
    total_os: { fn: createMarkers, data: () => speeding },
};

// Initialize Google Map
async function initMap() {
    try {
        const [{ Map }, { AdvancedMarkerElement: AdvMarker, PinElement: Pin }] = await Promise.all([
            google.maps.importLibrary("maps"),
            google.maps.importLibrary("marker"),
        ]);

        AdvancedMarkerElement = AdvMarker;
        PinElement = Pin;

        const mapElement = document.getElementById("map");
        if (!mapElement) {
            console.error("Map element not found");
            return;
        }

        const isDarkMode = localStorage.getItem("theme") === "dark";

        map = new Map(mapElement, {
            center: { lat: 30.3753, lng: 69.3451 },
            zoom: 6,
            mapTypeId: "terrain",
            mapId: "e3a3661ea3f0fef87c7b0f27", // Replace with your actual Map ID
            colorScheme: isDarkMode ? google.maps.ColorScheme.DARK : google.maps.ColorScheme.LIGHT,
            zoomControl: true,
            fullscreenControl: false,
            streetViewControl: true,
            mapTypeControl: false,
            // tilt: 45,
            // heading: 90,
            controlSize: 35,
            gestureHandling: "cooperative",
            mapTypeControlOptions: {
                position: google.maps.ControlPosition.BOTTOM_RIGHT
            },
            streetViewControlOptions: {
                position: google.maps.ControlPosition.BOTTOM_RIGHT
            }
        });

        // const buttons = [
        //     ["Rotate Left", "rotate", 20, google.maps.ControlPosition.LEFT_CENTER],
        //     ["Rotate Right", "rotate", -20, google.maps.ControlPosition.RIGHT_CENTER],
        //     ["Tilt Down", "tilt", 20, google.maps.ControlPosition.TOP_CENTER],
        //     ["Tilt Up", "tilt", -20, google.maps.ControlPosition.BOTTOM_CENTER],
        // ];

        // buttons.forEach(([text, mode, amount, position]) => {
        //     const controlDiv = document.createElement("div");
        //     const controlUI = document.createElement("button");

        //     controlUI.classList.add("ui-button");
        //     controlUI.innerText = `${text}`;
        //     controlUI.addEventListener("click", () => {
        //         adjustMap(mode, amount);
        //     });
        //     controlDiv.appendChild(controlUI);
        //     map.controls[position].push(controlDiv);
        // });

        // function adjustMap(mode, amount) {
        //     switch (mode) {
        //         case "tilt":
        //             map.setTilt(map.getTilt() + amount);
        //             break;
        //         case "rotate":
        //             map.setHeading(map.getHeading() + amount);
        //             break;
        //         default:
        //             break;
        //     }
        // }

        // Add CSS for smooth marker transitions
        const style = document.createElement('style');
        style.textContent = `
            .marker-animate {
                transition: opacity 0.3s ease-in-out, transform 0.3s ease-in-out;
                opacity: 1;
            }
            .marker-animate.hidden {
                opacity: 0;
                transform: scale(0.5);
            }
            .gmnoprint{
                display: none !important;
            }
        `;
        document.head.appendChild(style);
    } catch (error) {
        console.error("Failed to initialize map:", error);
    }
}


// Reset map layer to default state
async function resetMapLayer() {
    if (!map) {
        console.warn("Map not initialized");
        return;
    }

    // Clear existing markers with animation
    if (Array.isArray(map.markers)) {
        await Promise.all(map.markers.map(marker => {
            return new Promise(resolve => {
                marker.content.classList.add('hidden');
                setTimeout(() => {
                    marker.setMap(null);
                    resolve();
                }, 300);
            });
        }));
        map.markers.length = 0;
    }

    // Clear existing marker clusterer
    if (map.markerClusterer && typeof map.markerClusterer.clearMarkers === "function") {
        map.markerClusterer.clearMarkers();
        map.markerClusterer = null;
    }

    // Reset map view to initial state
    map.setCenter({ lat: 24.827354234293896, lng: 67.02438268314219 });
    map.setZoom(12);
    // map.setTilt(45);
    // map.setHeading(90);

}
// Helper function to create a custom icon element
function createCustomIcon(imageUrl, width, height) {
    const img = document.createElement("img");
    img.src = imageUrl;
    img.style.width = `${width}px`;
    img.style.height = `${height}px`;
    img.style.objectFit = "contain";
    img.className = "marker-animate";
    return img;
}

// Get icon based on vehicle status
function getIcon(status) {
    const iconMap = {
        moving: 'assets/img/cars/moving.png',
        stopped: 'assets/img/cars/stopped.png',
        idling: 'assets/img/cars/idle.png',
        NR: 'assets/img/cars/nr.png',
        speeding: 'assets/img/cars/speeding.png',
    };
    const iconUrl = iconMap[status] || 'assets/img/cars/moving1.png';
    return createCustomIcon(iconUrl, 30, 30);
}

// Filter vehicles by status
const filterVehiclesByStatus = (vehicleList) => {
    ttlFleet = vehicleList || {};
    Object.values(statusMap).forEach(status => Object.keys(status).forEach(key => delete status[key]));

    for (const [vehicleId, details] of Object.entries(vehicleList || {})) {
        const status = (details.status && typeof details.status === 'string') ? details.status.toLowerCase() : 'unknown';
        if (statusMap[status]) {
            statusMap[status][vehicleId] = details;
        } else {
            console.warn(`Invalid status for vehicle ${vehicleId}: ${status}`);
        }
    }
};

// Wait for MarkerClusterer to load
async function waitForMarkerClusterer(maxAttempts = 20, interval = 500) {
    return new Promise((resolve, reject) => {
        let attempts = 0;
        const check = setInterval(() => {
            if (window.markerClusterer && window.markerClusterer.MarkerClusterer) {
                clearInterval(check);
                resolve(window.markerClusterer.MarkerClusterer);
            } else if (attempts >= maxAttempts) {
                clearInterval(check);
                reject(new Error("MarkerClusterer failed to load after maximum attempts"));
            }
            attempts++;
        }, interval);
    });
}

// Create markers for vehicles on the map with clustering
async function createMarkers(vehicleList) {
    // Clear existing markers with animation
    if (Array.isArray(map.markers)) {
        await Promise.all(map.markers.map(marker => {
            return new Promise(resolve => {
                marker.content.classList.add('hidden');
                setTimeout(() => {
                    marker.setMap(null);
                    resolve();
                }, 300);
            });
        }));
        map.markers.length = 0;
    } else {
        map.markers = [];
    }

    // Clear existing marker clusterer
    if (map.markerClusterer && typeof map.markerClusterer.clearMarkers === "function") {
        map.markerClusterer.clearMarkers();
        map.markerClusterer = null;
    }

    if (!vehicleList || Object.keys(vehicleList).length === 0) {
        console.warn("No vehicles to display");
        return;
    }

    if (!google.maps.LatLngBounds) {
        console.error("google.maps.LatLngBounds is not available");
        return;
    }

    const bounds = new google.maps.LatLngBounds();
    const infoWindow = new google.maps.InfoWindow({
        content: "",
        disableAutoPan: true,
    });

    const markers = [];

    for (const [id, data] of Object.entries(vehicleList)) {
        const lat = parseFloat(data.lat);
        const lon = parseFloat(data.lon);

        if (isNaN(lat) || isNaN(lon)) {
            console.warn(`Invalid coordinates for vehicle ${id}: lat=${data.lat}, lon=${data.lon}`);
            continue;
        }

        const position = { lat, lng: lon };

        const marker = new AdvancedMarkerElement({
            position,
            map: null, // Initially set to null for animation
            content: getIcon(data.status),
            title: data.VEH_REG || "Vehicle",
        });

        // Add click listener
        marker.addListener("click", () => {
            infoWindow.setContent(`
                <div class="markupDetails">
                    <p><span>Vehicle: </span>${data.VEH_REG}</p>
                    <p><span>Company name: </span>${data.CORP_NAME}</p>
                    <p><span>GPS Time: </span>${data.GPStime}</p>
                    <p><span>Location: </span>${data.lat},${data.lon}</p>
                    <p><span>Address: </span>${data.location}</p>
                    <p><span>Seatbelt Status: </span>${data.seatbelt}</p>
                </div>
            `);
            infoWindow.open(map, marker);
        });

        markers.push(marker);
        bounds.extend(position);
    }

    if (markers.length === 0) {
        console.warn("No valid markers to display");
        return;
    }

    // Add markers with fade-in animation
    markers.forEach(marker => {
        marker.content.classList.add('hidden');
        marker.setMap(map);
        setTimeout(() => {
            marker.content.classList.remove('hidden');
        }, 50);
    });

    // Create new marker clusterer with default styling
    try {
        const MarkerClusterer = await waitForMarkerClusterer();
        map.markerClusterer = new MarkerClusterer({
            map: map,
            markers: markers,
        });
    } catch (error) {
        console.error("Failed to initialize MarkerClusterer:", error);
        markers.forEach(marker => {
            marker.content.classList.add('hidden');
            marker.setMap(map);
            setTimeout(() => {
                marker.content.classList.remove('hidden');
            }, 50);
        });
    }

    // Store markers for future clearing
    map.markers = markers;

    // Perfectly fit map bounds with padding
    if (markers.length === 1) {
        // For a single marker, set center and appropriate zoom
        map.setCenter(markers[0].position);
        map.setZoom(15); // Default zoom for single marker
    } else {
        // For multiple markers, fit bounds with padding
        const padding = 100; // Pixels of padding around bounds
        map.fitBounds(bounds, padding);
        // Ensure map doesn't zoom in too far
        google.maps.event.addListenerOnce(map, 'bounds_changed', () => {
            if (map.getZoom() > 15) {
                map.setZoom(15);
            }
        });
        // Smooth pan to bounds
        map.panToBounds(bounds, {
            duration: 1000,
            ease: t => t * (2 - t) // Quadratic ease-in-out
        });
    }
}

// Display fleet statistics boxes
function displayFleetStatsBox(data) {
    const fleetStatsContainers = document.querySelectorAll("#fleet-stats");
    if (!fleetStatsContainers.length) {
        console.error("No fleet-stats containers found");
        return;
    }

    fleetStatsContainers.forEach(container => {
        container.innerHTML = "";
        fleetDataInitial.forEach(({ key, label, color, icon }) => {
            const value = data[key] ?? 0;
            const percent = Math.min((value / (data.total_fleet || 1)) * 100, 100);
            const div = document.createElement("div");
            div.classList.add("progress-container", "col-sm-12", "col-md-4", "col-lg-6", "mb-2", 'cursor-pointer');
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

            div.addEventListener('click', () => {
                console.log(`Clicked ${key}`, statHandlers[key].data());
                const handler = statHandlers[key];
                if (handler) {
                    handler.fn(handler.data());
                    resetMapElement()

                } else {
                    console.warn(`No handler found for key: ${key}`);
                }
            });
        });
    });
}


// Render real header
function renderRealHeader(mileage = "0.00") {
    document.querySelectorAll(".fleet-stats-header").forEach(headerContainer => {
        headerContainer.style.borderBottom = '0.25px solid var(--text-color)';
        headerContainer.innerHTML = `
            <div>
                <h6 class="card-title mb-0">Total Fleet Overview</h6>
                <p class="card-subTitle mb-0 ms-1 lh-lg">Total Mileage This month (<span style="color: orange;">${mileage} Km</span>)</p>
            </div>
            <div class="d-none d-lg-block d-md-block">
                <div class="toggle-button-cover">
                    <div class="button r" id="button-3">
                        <input type="checkbox" class="checkbox">
                        <div class="knobs"></div>
                        <div class="layer"></div>
                    </div>
                </div>
            </div>
        `;
    });
}



// Handle fleet API call
function handleFleetApi() {
    const formData = new FormData();
    formData.append("FleetId", "62");

    $.ajax({
        url: './controller/dashboard/fleet_api.php',
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function () {
            handleLoader("flex");
        },
        success: function (res) {
            const data = typeof res === 'string' ? JSON.parse(res) : res;
            console.log("API response:", data);
            renderRealHeader("8,003.17");
            displayFleetStatsBox(data);
            filterVehiclesByStatus(data.vehicle_list || {});
            handleChartApiWithFilter(data.vehicle_list)
            // statHandlers('total_fleet')
            const handler = statHandlers['total_fleet'];
            handler.fn(handler.data());
        },
        complete: function () {
            handleLoader("none");
        },
        error: function (err) {
            console.error("API call failed:", err);
        }
    });
}

document.addEventListener("DOMContentLoaded", () => {
    let data = {
        'total_fleet': 0,
        'total_hb': 0,
        'total_idle': 0,
        'total_moving': 0,
        'total_nr': 0,
        'total_os': 0,
        'total_stopped': 0
    }
    renderRealHeader("00");
    displayFleetStatsBox(data);
    handleFleetApi();
    // setInterval(handleFleetApi, 30000); // Uncomment to enable periodic updates
});

function hideControls() {
    document.querySelectorAll(".gmnoprint").forEach(el => {
        el.style.display = 'none';
    });
}

function showControls() {
    document.querySelectorAll(".gmnoprint").forEach(el => {
        el.style.display = 'block';
    });
}


function resetMapElement() {
    $('#sliderContainer').fadeOut(400, function () {
        $('#liveFleetIndicate').fadeIn(500);
        $('#detailContainer').fadeOut(500);

    });
    handleDaySelection()
    $('#navSearchInput').val(null).trigger('change');
}




$('#navSearchInput').on('select2:select', function (e) {
    const selectedValue = $(this).val();
    console.log('Selected vehicle:', selectedValue);
    const vehicleList = Object.values(ttlFleet || []);
    const matchedVehicle = vehicleList.find(vehicle => vehicle.V_ID == selectedValue);
    if (matchedVehicle) {
        createMarkers({ [matchedVehicle.id]: matchedVehicle });
        getASingleVehicleData(matchedVehicle['V_ID'],matchedVehicle['Objectid'])
        handleDaySelection();
        $('#liveFleetIndicate').fadeOut(200, function () {
            $('#sliderContainer').fadeIn(300);
        });
    }else if(selectedValue == 'allVehicle'){
        let vehicleNumberElements = document.querySelectorAll('.vehicleNumber');
        vehicleNumberElements.forEach(function (element) {
            element.textContent = `(All Vehicle)`;
        })
        const handler = statHandlers['total_fleet'];
        handler.fn(handler.data());
        resetMapElement()
    } else {
        resetMapElement()
        console.warn("No vehicles found matching selected value");
        resetMapLayer();
    }
});


/**
 * global variables
 */

var deltaX = 0;
var deltaY = 0;
var polyline;
var startMarker = null;
var endMarker = null;
var myMovingMarker = null;
var trip_list = [];
let moveMarkerTimeout;
let markers;

function interpolateLatLng(latLng1, latLng2, ratio) {
  var lat = latLng1[0] + (latLng2[0] - latLng1[0]) * ratio;
  var lng = latLng1[1] + (latLng2[1] - latLng1[1]) * ratio;
  return [lat, lng];
}

function Geolocation(lat, lng) {
  var xmlHttp = new XMLHttpRequest();
  var theUrl = './controller/dashboard/location.php';
  var params = 'lat=' + encodeURIComponent(lat) + '&lon=' + encodeURIComponent(lng);

  xmlHttp.open('POST', theUrl, false); // false for synchronous request
  xmlHttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
  xmlHttp.send(params);

  return xmlHttp.responseText.trim();
}


function moveMarker() {
  var latLng1 = polylines_list[currentIndex];
  var latLng2 = polylines_list[currentIndex + 1];

  deltaX = (latLng2[0] - latLng1[0]) / (duration / updateInterval);
  deltaY = (latLng2[1] - latLng1[1]) / (duration / updateInterval);

  // var newLatLng = [latLng1[0] + deltaX, latLng1[1] + deltaY];

  var ratio = currentIndex / (polylines_list.length - 1);
  var newLatLng = interpolateLatLng(latLng1, latLng2, ratio);
  myMovingMarker.setLatLng(new L.LatLng(newLatLng[0], newLatLng[1]));

  // myMovingMarker.setLatLng(new L.LatLng(newLatLng[0], newLatLng[1]));
  var angle = calculateAngle(latLng1[0], latLng1[1], latLng2[0], latLng2[1]);
  myMovingMarker.setRotationAngle(angle);

  var degrees = calculateDegree(angle);
  document.getElementById('setDirection').innerText = degrees;
  document.getElementById('setLocation').innerText = Geolocation(
    latLng1[0] + deltaX,
    latLng1[1] + deltaY
  );
  var Datetime = selected_trip[currentIndex]['Gpstime'].split(' ');
  document.getElementById('setDate').innerText = Datetime[0];
  document.getElementById('setTime').innerText = Datetime[1];
  document.getElementById('setSpeed').innerText =
    selected_trip[currentIndex]['Speed'];
  document.getElementById('setDistance').innerText =
    selected_trip[currentIndex]['Distance'];

  // Zoom the map to fit the marker
  var bounds = L.latLngBounds(
    polylines_list[currentIndex],
    polylines_list[currentIndex + 1]
  );
  map.fitBounds(bounds);

  currentIndex++;
  if (currentIndex < polylines_list.length - 1) {
    moveMarkerTimeout = setTimeout(function () {
      moveMarker(); // Recursive call for smooth movement
    }, updateInterval);
  } else {
    // Only for Last Point
    myMovingMarker.setLatLng(
      new L.LatLng(
        selected_trip[currentIndex]['lat'],
        selected_trip[currentIndex]['lng']
      )
    );
    document.getElementById('setLocation').innerText = Geolocation(
      selected_trip[currentIndex]['lat'],
      selected_trip[currentIndex]['lng']
    );
    var Datetime = selected_trip[currentIndex]['Gpstime'].split(' ');
    document.getElementById('setDate').innerText = Datetime[0];
    document.getElementById('setTime').innerText = Datetime[1];
    document.getElementById('setSpeed').innerText =
      selected_trip[currentIndex]['Speed'];
    document.getElementById('setDistance').innerText =
      selected_trip[currentIndex]['Distance'];
  }
}

function stopMovement() {
  if (moveMarkerTimeout) {
    clearTimeout(moveMarkerTimeout); // Clear the timeout if it exists
  }
}

function startMovement() {
  if (moveMarkerTimeout) {
    moveMarkerTimeout = setTimeout(function () {
      moveMarker(); // Recursive call for smooth movement
    }, 1000);
  }
}

// clear polylines
function clearPolylines() {
  if (polyline != undefined) {
    map.removeLayer(polyline);
  }
}

function getDistanceFromLatLonInKm(lat1, lon1, lat2, lon2) {
  var R = 6371; // Radius of the earth in km
  var dLat = deg2rad(lat2 - lat1); // deg2rad below
  var dLon = deg2rad(lon2 - lon1);
  var a =
    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos(deg2rad(lat1)) *
      Math.cos(deg2rad(lat2)) *
      Math.sin(dLon / 2) *
      Math.sin(dLon / 2);
  var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  var d = R * c; // Distance in km
  return d;
}

function deg2rad(deg) {
  return deg * (Math.PI / 180);
}

function clearLiveTrackInterval() {
  console.log('clearLiveTrackInterval()');
//   toggleButtonState('enable');
  latLongArray = []; // To store the lat-long values
  lastGpsTime = null;
  let liveTrackInfo = document.getElementById('liveTrackInfo');
  liveTrackInfo.innerHTML = '';
//   removemarker();
  clearInterval(intervalId);
}


function carmovementclear() {
  if (startMarker != null) {
    map.removeLayer(startMarker);
    map.removeLayer(endMarker);
    map.removeLayer(myMovingMarker);
  }
}

function removemarker() {
  markers.clearLayers();
  map.eachLayer(function (layer) {
    if (layer instanceof L.Marker) {
      layer.closePopup();
      marker?.remove();
    }
  });
}


function onclick_trip(id) {
  selected_trip = trip_list[id];
  var starttrip = selected_trip[0];
  var endtrip = selected_trip[selected_trip.length - 1];

  polylines_list = [];
  trip_list[id].forEach(function (trip) {
    var data = [trip.lat, trip.lng];
    polylines_list.push(data);
  });

  if (tripsidpervious == null) {
    document.getElementById(`trip_card${id}`).style.background =
      'rgb(34 179 0 / 17%)';
    tripsidpervious = `trip_card${id}`;
  } else {
    document.getElementById(`trip_card${id}`).style.background =
      'rgb(34 179 0 / 17%)';
    document.getElementById(tripsidpervious).style.background = '#fff';
    tripsidpervious = `trip_card${id}`;
  }

  document.getElementById('detailCard').style.display = 'block';
  status_action = 'play';
  updateIcon();
  carmovementclear();
  stopMovement();

  // Start icon
  var startIcon = new LeafIcon({
    iconUrl: './assets/img/points/start.png',
    iconSize: [25, 25], // Set the icon size (width, height) in pixels
  });
  startMarker = L.marker([starttrip.lat, starttrip.lng], {
    icon: startIcon,
    rotationAngle: 0,
  }).addTo(map);
  // markers.addLayer(startMarker);

  // End icon
  var endIcon = new LeafIcon({
    iconUrl: './assets/img/points/end.png',
    iconSize: [25, 25], // Set the icon size (width, height) in pixels
  });
  endMarker = L.marker([endtrip.lat, endtrip.lng], {
    icon: endIcon,
    rotationAngle: 0,
  }).addTo(map);
  // markers.addLayer(endMarker);

  // Car icon

  var carIcon = L.icon({
    iconUrl: './assets/img/cars/moving.png',
    iconSize: [40, 40], // Set the icon size (width, height) in pixels
    iconAnchor: [16, 16], // Set the icon's anchor point
  });

  // Create a marker at the start position with the custom car icon
  myMovingMarker = L.marker(polylines_list[0], {
    icon: carIcon,
  }).addTo(map);
  // markers.addLayer(myMovingMarker);

  currentIndex = 0;
  updateInterval = 1000; // Interval in milliseconds
  duration = 10000; // Duration for movement

  moveMarker();
}


const handleDaySelection = (activeButton,value) => {
    const allButtonNodes = document.querySelectorAll(`[id^='dayButton']`);
    const selectVehicleValue = document.querySelector('#navSearchInput').value;

    // If no activeButton is provided, remove 'active' class from all buttons and hide the container
    if (!activeButton) {
        allButtonNodes.forEach(buttonNode => buttonNode.classList.remove('active'));
        document.getElementById('fltContainer').style.display = 'none';
        return;
    }

    const activeButtonNode = document.getElementById(`${activeButton}`);

    if (selectVehicleValue !== '') {
        allButtonNodes.forEach((buttonNode) => {
            if (buttonNode === activeButtonNode) {
                buttonNode.classList.add('active');
                
            } else {
                buttonNode.classList.remove('active');
            }
        });
    }

    carmovementclear();
    stopMovement();
    // clearLiveTrackInterval();

    if (selectVehicleValue != '') {
        const formData = new FormData();
        formData.append('veh_id', selectVehicleValue);
        formData.append('start_time', day_list[value] + ' 00:00:00');
        formData.append('end_time', day_list[value] + ' 23:59:59');
        // removemarker();
        clearPolylines();
        $.ajax({
            url: './controller/dashboard/track_history.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                handleLoader('flex')
            },
            success: function (data) {
                polyline = L.polyline(data.polyline, { color: '#4a7ad3' });
                polyline.addTo(map);
                trip_list = data.trip;
                // Optionally, set the map view to fit the polyline
                map.fitBounds(polyline.getBounds());
                const sliderContainer = document.getElementById('vehicleSlider');
                console.log('Success (FormData):', data);
                sliderContainer.innerHTML = '';
                 if (data.trip.length != 0) {
                    var count = 0;
                    data.trip.forEach((trip) => {
                        var starttrip = trip[0];
                        var endtrip = trip[trip.length - 1];
                        sliderContainer.innerHTML += `
                            <div class="card main-card vehicleCard text-start" id="trip_card${count}" onclick ="onclick_trip(${count})">
                                <div class="card-body">
                                    <div class="d-flex align-items-center cardHeader mb-2">
                                        <i class="fas fa-lg fa-fw me-2 fa-route"></i>
                                        <h6>Distance: ${endtrip['Distance']} Km</h6>
                                    </div>
                                    <div class="infoSection">
                                        <div class="d-flex align-items-center gap-2 cardInfoRow mb-1">
                                            <p class="mb-0">${starttrip['Gpstime'].split(' ')[1]}</p>
                                            <div class="indicatorDot dotGreen"></div>
                                            <p class="mb-0" style='line-height: 1.5;'>${Geolocation(starttrip['lat'],starttrip['lng'])}</p>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 cardInfoRow">
                                            <p class="mb-0">${endtrip['Gpstime'].split(' ')[1]}</p>
                                            <div class="indicatorDot dotRed"></div>
                                            <p class="mb-0" style='line-height: 1.5;'>${Geolocation(endtrip['lat'], endtrip['lng'])}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>`;
                    });
                    document.getElementById('fltContainer').style.display = 'block';
                }else{
                    document.getElementById('fltContainer').style.display = 'none';
                    showNotification('info', 'No Trip Found For This Date')
                }
            },
            complete: function () {
              handleLoader('none')
            },
            error: function (xhr, status, error) {
              console.error('Error (FormData):', error);
            }
          });
    }

    // var data = selectVehicleValue;



};


/**
 * get a Single Vehicle Data
 */

function getASingleVehicleData(vid,objid){
    const formData = new FormData();
    formData.append("veh_id", vid);
    formData.append("objectid", objid);

    $.ajax({
    url: './controller/dashboard/vehicle_details.php',
    method: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    beforeSend: function () {
        handleLoader('flex')
    },
    success: function (response) {
        console.log('Success (FormData):', response);
        // populateCharts(response);
         let vehicleNumberElements = document.querySelectorAll('.vehicleNumber');
        vehicleNumberElements.forEach(function (element) {
        element.textContent = `${response['VEH_REG']}`;
        });
    },
    complete: function () {
        handleLoader('none')
        console.log('FormData request completed.');
    },
    error: function (xhr, status, error) {
        console.error('Error (FormData):', error);
    }
    });
}


