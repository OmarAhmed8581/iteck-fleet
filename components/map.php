<style>
    .map-skeleton {
        width: 100%;
        /* height: 720px; */
        height: calc(100vh - 120px);
        border-radius: 12px;
        background: linear-gradient(90deg, #eee 25%, #ddd 50%, #eee 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.2s infinite ease-in-out;
        position: relative;
        z-index: 0;
    }

    @keyframes skeleton-loading {
        0% {
            background-position: 200% 0;
        }

        100% {
            background-position: -200% 0;
        }
    }

    #map {
        opacity: 0;
        transition: opacity 0.5s ease-in-out;
    }

    #map.loaded {
        opacity: 1;
    }

    .markupDetails p {
        margin-bottom: 2px;
        font-size: 12px;
    }

    .markupDetails p span {
        font-weight: 600 !important;
    }

    .markupDetails>p>span {
        color: #000;
        font-weight: 900 !important;
    }

    .gm-style-iw-chr {
        position: absolute !important;
        right: 0 !important;
        top: 0 !important;
    }

    .gm-style .gm-style-iw {
        font-weight: 300;
        font-size: 13px;
        overflow: hidden;
        padding-top: 12px !important;
        max-width: 345px !important;
    }
</style>
<div class="card-body p-0 position-relative" style="height: calc(100vh - 120px);">
    <div class="position-absolute main-card px-2 py-1" id='liveFleetIndicate' style="background-color: var(--primary-color-light);top:8px;left:8px;z-index: 2;">
        <span class="spinner-grow text-success spinner-grow-sm" aria-hidden="true" role="status"></span>
        <span class="text-color">Live Fleet</span>
    </div>

    <div class="position-absolute" id='ucBoundaryContainer' style="top:50px;left:8px;z-index: 2;">
        <!-- <span class="spinner-grow text-success spinner-grow-sm" aria-hidden="true" role="status"></span> -->
        <div class="btn text-color mapCustomButton toggleUCButton" id="ucBoundary" title="ucBoundary">
            <i class="fa-solid fa-sm fa-fw fa-map-location-dot" style="font-size: 16px;"></i>
        </div>
        <div class="btn text-color mapCustomButton mt-2" id="customizeZone" title="Customize Zone">
            <i class="fa-solid fa-sm fa-fw fa-draw-polygon" style="font-size: 16px;"></i>
        </div>
    </div>

    <div class="position-absolute main-card px-2 py-1" id='sltZoneContainer' style="display:none;background-color: var(--primary-color-light);top:8px;right:8px;z-index: 25;width:225px;">
        <!-- <span class="text-color">Select Zone</span> -->
        <select class="select-multiple-zone" multiple="multiple" id="selectZone">
            <option value="all">Select Zone</option>
            <!-- Options will be dynamically populated -->
        </select>
    </div>

    <!-- Skeleton Placeholder -->
    <div class="map-skeleton" id="map-skeleton"></div>

    <!-- Actual Map (initially hidden) -->
    <div id="map" style="width:100%;height: 100%;border-radius:12px !important; position: absolute; top: 0; left: 0; z-index: 1;"></div>
</div>
<!-- <script src="./assets/js/multiSelect.js"></script> -->
<script>

    function finishMapLoading() {
        document.getElementById("map").classList.add("loaded"); // fade in map
        const skeleton = document.getElementById("map-skeleton");
        // if (skeleton) skeleton.remove(); // remove skeleton
    }

    var polyzone_list = [];
    var zoneVisible = true;
    var zonePolygons = [];
    var sc_zonelist = [];
    var group_id = globalFleetId;
    let isZoneVisible = true;
    let polygonedata = {};
    let plotzone = [];

    var OTCfence = ['OTC-16', 'OTC-15', 'OTC-14', 'OTC-13', 'OTC-12', 'OTC-11', 'OTC-10', 'OTC-09',
        'OTC-08', 'OTC-07', 'OTC-06', 'OTC-05', 'OTC-04', 'OTC-03', 'OTC-02', 'OTC-01', 'OTC-01', 'OTC - 1', 'OTC - 2', 'OTC - 3', 'OTC - 4', 'OTC - 5', 'OTC - 6',
        'OTC - 7', 'OTC - 8', 'OTC - 9', 'OTC - 10', 'OTC - 11', 'OTC - 12',
        'OTC - 13', 'OTC - 14', 'OTC - 15', 'OTC - 16', 'OTC-02A', 'OTC-02B'
    ]


    var Dumpfence = ['Dump site-4', 'Dump site-3', 'Dump site-2', 'Dump site-1', 'Dumpsite', 'DUMPSITE-01 chak No 6-4L']


    const API = {
        ZONE: './controller/dashboard/zone.php',
        SC_ZONE: './controller/dashboard/SC_zone.php',
        PLOT_ASSIGN: './controller/dashboard/plot_assign.php'
    };

    function fetchZones() {
        $.ajax({
            url: API.ZONE,
            type: 'GET',
            success: function(data) {
                polygonedata = data;
                getScZones();
                initializeZoneDropdown(data);

                document.getElementById('sltZoneContainer').style.display = 'block';
            },
            error: function(err) {
                console.error('Zone API error:', err);
            }
        });
    }

    function showAllZone() {
        const ctgetAllzone = document.getElementById("ctgetAllzone");
        if (isZoneVisible) {
            polyzone_list.forEach(p => p.setMap(null));
            polyzone_list = [];
            isZoneVisible = true;
            if (ctgetAllzone.classList.contains("active")) {
                console.log('1')
                ctgetAllzone.classList.remove("active");
            }
        } else {
            console.log('2')
            ctgetAllzone.classList.add("active")
            zoneshow();
            isZoneVisible = false;
        }
    }

    document.getElementById('ctgetAllzone').addEventListener('click', function() {
        // showAllZone();
        zoneshow();
    });

    function getScZones() {
        const formData = new FormData();
        formData.append('FleetId', globalFleetId);

        $.ajax({
            url: API.SC_ZONE,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            // beforeSend: function() {
            //     document.getElementById("loaderContainer").style.display = 'block';
            //     document.body.style.overflow = 'hidden';
            // },
            success: function(response) {
                if (response.success) {
                    sc_zonelist = response.data;
                }
            },
            // complete: function() {
            //     document.getElementById("loaderContainer").style.display = 'none';
            //     document.body.style.overflow = 'auto';
            // },
            error: function(xhr, status, error) {
                console.error("Error fetching SC zones:", error);
            }
        });
    }

    function getSelectedZoneValues() {
        try {
            const selected = $('#selectZone').multipleSelect('getSelects');
            return Array.isArray(selected) ? selected.join(',') : '';
        } catch (e) {
            console.error('Error getting selected zones:', e);
            return '';
        }
    }

    function getPlotZone() {
        const formData = new FormData();
        formData.append("type", "get");

        $.ajax({
            url: API.PLOT_ASSIGN,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(data) {
                plotzone.push(data.data);
                showsltZone(data.data);
            }
        });
    }

    function initializeZoneDropdown(data) {
        const selectId = 'selectZone';
        const $select = $(`#${selectId}`);
        if ($select.data('multipleSelect')) {
            $select.multipleSelect('destroy');
        }
        // $select.multipleSelect('destroy');
        $select.empty();

        const allZones = Object.keys(data);
        const hydrantZones = allZones.filter(z => z.toLowerCase().includes('hydrant'));
        const nonHydrantZones = allZones.filter(z => !z.toLowerCase().includes('hydrant'));

        // nonHydrantZones.forEach((zone, i) => {
        //     $select.append(new Option(`${i + 1}- ${zone}`, zone));
        // });
        let count = 1;
        nonHydrantZones.forEach(zone => {
            const option = document.createElement('option');
            option.value = zone;
            option.text = `${count}- ${zone}`;
            $select[0].appendChild(option); // <-- native append to DOM
            count++;
        });

        const enableSelectAll = nonHydrantZones.length <= 1000;

        $select.addClass('select-multiple-zone').multipleSelect({
            selectAll: enableSelectAll,
            selectAllText: 'Select All',
            placeholder: 'Select Zone',
            filter: true,
            onOpen: function() {
                const $drop = $select.next('.ms-parent').find('.ms-drop');

                const buttonId = `filterZoneBtn-${selectId}`;

                if (!$drop.find(`#${buttonId}`).length) {
                    const $button = $('<button>', {
                        id: buttonId,
                        text: 'Fetch Zone',
                        css: {
                            'margin-top': '10px',
                            'width': '100%',
                            'padding': '6px',
                            'background-color': 'rgb(21 143 0)',
                            'color': 'white',
                            'border': 'none',
                            'cursor': 'pointer',
                            'font-size': '12px'
                        }
                    });

                    $drop.append($button);

                    $(document).off('click', `#${buttonId}`).on('click', `#${buttonId}`, function() {
                        const selected = $select.multipleSelect('getSelects');
                        const formData = new FormData();
                        formData.append("type", "add");
                        formData.append("revenue_ids", selected.join(','));

                        $.ajax({
                            url: API.PLOT_ASSIGN,
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(data) {
                                if (data.status) {
                                    showNotification('success', data.message || '');
                                } else {
                                    showNotification('error', data.message);
                                }
                            }
                        });

                        const combinedZones = [...selected, ...hydrantZones];
                        showsltZone(combinedZones);
                    });
                }
            },
            onFilter: function(textFilter) {
                const selectAllOption = $select.next('.ms-parent').find('.ms-select-all');
                if (textFilter) selectAllOption.hide();
                else if (enableSelectAll) selectAllOption.show();
            }
        });

        if (hydrantZones.length > 0) {
            showsltZone(hydrantZones);
        }
    }

    function showsltZone(selectedZones) {
        zonePolygons.forEach(polygon => polygon.setMap(null));
        zonePolygons = [];

        const overallBounds = new google.maps.LatLngBounds();
        let hasVisibleZones = false;
        const mapInfoWindow = new google.maps.InfoWindow();
        for (const [zoneName, coordinates] of Object.entries(polygonedata)) {
            if (!selectedZones.includes(zoneName)) continue;

            const pathCoordinates = coordinates.map(coord => ({
                lat: coord.Y,
                lng: coord.X
            }));

            const lat = coordinates[0].Y;
            const lng = coordinates[0].X;
            const zoneColor = getZoneColor(zoneName, defaultZoneColor);

            const polygon = new google.maps.Polygon({
                paths: pathCoordinates,
                strokeColor: zoneColor,
                strokeOpacity: 0.8,
                strokeWeight: 2,
                fillColor: zoneColor,
                fillOpacity: 0.35
            });

            polygon.setMap(map);
            zonePolygons.push(polygon);
            hasVisibleZones = true;

            const bounds = new google.maps.LatLngBounds();
            polygon.getPath().forEach(latLng => bounds.extend(latLng));
            overallBounds.union(bounds);

            const center = bounds.getCenter();
            google.maps.event.addListener(polygon, 'click', function() {
                const content = `<div><strong>Zone Name:</strong> ${zoneName}</div><div><strong>Coordinates:</strong> ${lat}, ${lng}</div>`;
                mapInfoWindow.setContent(content);
                mapInfoWindow.setPosition(center);
                mapInfoWindow.open(map);
            });
        }

        if (hasVisibleZones) map.fitBounds(overallBounds);
    }

    function zoneshow() {
        const ctgetAllzone = document.getElementById("ctgetAllzone");


        if (!zoneVisible) {
            if (ctgetAllzone.classList.contains("active")) {
                ctgetAllzone.classList.remove("active");
            }
            polyzone_list.forEach(p => p.setMap(null));
            polyzone_list = [];
            zoneVisible = true;
            return;
        }
        ctgetAllzone.classList.add("active")
        const mapInfoWindow = new google.maps.InfoWindow();
        for (const [zoneName, coordinates] of Object.entries(polygonedata)) {
            const pathCoordinates = coordinates.map(coord => ({
                lat: coord.Y,
                lng: coord.X
            }));
            const zoneColor = getZoneColor(zoneName, defaultZoneColor);

            const polygon = new google.maps.Polygon({
                paths: pathCoordinates,
                strokeColor: zoneColor,
                strokeOpacity: 0.8,
                strokeWeight: 2,
                fillColor: zoneColor,
                fillOpacity: 0.35
            });

            polygon.setMap(map);
            polyzone_list.push(polygon);

            const bounds = new google.maps.LatLngBounds();
            polygon.getPath().forEach(latLng => bounds.extend(latLng));
            const center = bounds.getCenter();

            google.maps.event.addListener(polygon, 'click', function() {
                mapInfoWindow.setContent(`<div><strong>${zoneName}</strong></div>`);
                mapInfoWindow.setPosition(center);
                mapInfoWindow.open(map);
            });
        }

        zoneVisible = false;
    }

    function getZoneColor(zoneName, defaultColor) {
        if (sc_zonelist.includes(zoneName)) return '#008000'; // Green
        if (OTCfence.includes(zoneName)) return '#FFFF00'; // Yellow
        if (Dumpfence.includes(zoneName)) return '#800080'; // Purple
        return defaultColor; // Default
    }

    function clearZonePolygons() {
        if (zoneMap && zoneMap.polygons) {
            zoneMap.polygons.forEach(polygon => polygon.setMap(null));
            zoneMap.polygons = [];
        }
    }


    let zoneEventsInitialized = false;

    function handleAddZoneModal(zoneId = "") {
        // Ensure map exists
        initZoneMap();

        clearZonePolygons();
        populateVehicles("custZoneVehicles");

        // Reset multipleSelect
        $('.custZoneVehicles').multipleSelect('destroy');
        $('.custZoneVehicles').multipleSelect({
            selectAll: true,
            filter: true
        }).multipleSelect('refresh');

        setTimeout(() => {
            if (zoneId) {
                document.getElementById("addZoneModalLabel").innerText = `Edit ${allZoneData[zoneId]['Name']} Zone`;
                document.getElementById("custZoneName").value = allZoneData[zoneId]['Name'] || '';
                document.getElementById("custRadius").value = allZoneData[zoneId]['radius'] || '';
                document.getElementById("custZoneId").value = allZoneData[zoneId]['ZoneId'] || '';
                document.getElementById("custlatlong").value = `${parseFloat(allZoneData[zoneId].cordinates.split(',')[0]).toFixed(6)},${parseFloat(allZoneData[zoneId].cordinates.split(',')[1]).toFixed(6)}` || '';
                document.getElementById("submitZoneForm").innerText = `Update`;
                const $vehicles = $('.custZoneVehicles');
                if ($vehicles.length && $vehicles.data('multipleSelect')) {
                    // Set the selected vehicles
                    $vehicles.multipleSelect('setSelects', allZoneData[zoneId]['vehicles']);
                }
                setTimeout(() => {
                    // updateCustZone();
                    populateZoneData(zoneId);
                }, 500);
            }else{
                document.getElementById("addZoneModalLabel").innerText = `Add New Zone`;
                document.getElementById("submitZoneForm").innerText = `Save`;
                resetCustZoneForm();
                // document.getElementById("custZoneName").value = '';
                // document.getElementById("custRadius").value = '';
                // document.getElementById("custZoneId").value = '';
                // document.getElementById("custlatlong").value = ''

            }
            // ✅ Clear any old map listeners first
            google.maps.event.clearListeners(zoneMap, "click");

            // Add map click listener
            zoneMap.addListener("click", function(event) {
                // on double-click remove existing feaures
                // event.preventDefault();
                const clickedLat = event.latLng.lat();
                const clickedLng = event.latLng.lng();

                if (custZonePolygon) {
                    custZonePolygon.setMap(null);
                    custZonePolygon = null;
                }

                document.getElementById("custlatlong").value =
                    `${clickedLat.toFixed(6)},${clickedLng.toFixed(6)}`;

                updateCustZone();
            });

            // ✅ Ensure DOM listeners don’t duplicate
            const latInput = document.getElementById("custlatlong");
            const radiusInput = document.getElementById("custRadius");

            latInput.oninput = updateCustZone;
            // latInput.onchange = updateCustZone;
            radiusInput.oninput = updateCustZone;
            zoneMap.setCenter({
                lat: 30.3753,
                lng: 69.3451
            });
            zoneMap.setZoom(6);
        }, 400);


        // Reset map center

        showModal('addZoneModal');
    }

    function resetCustZoneForm() {
        const $vehicles = $('.custZoneVehicles');
        if ($vehicles.length && $vehicles.data('multipleSelect')) {
            $vehicles.multipleSelect('setSelects', []); // always safe
        }
        // Reset other fields
        document.getElementById("custZoneName").value = "";
        document.getElementById("searchLocation").value = "";
        document.getElementById("custlatlong").value = "";
        document.getElementById("custZoneId").value = "";
        document.getElementById("custRadius").value = 100;

        // Remove polygon from map
        if (custZonePolygon) {
            custZonePolygon.setMap(null);
            custZonePolygon = null;
        }

        // Reset map
        if (zoneMap) {
            zoneMap.setCenter({
                lat: 30.3753,
                lng: 69.3451
            });
            zoneMap.setZoom(6);
        }
    }

    function submitZoneForm() {
        const $vehicles = $('.custZoneVehicles');
        const vehicles = $vehicles.val() || []; // Always array

        const zoneName = document.getElementById("custZoneName").value.trim();
        const latlong = document.getElementById("custlatlong").value.split(",");
        const radius = parseFloat(document.getElementById("custRadius").value);
        const custZoneId = document.getElementById("custZoneId").value

        // Validation
        if (vehicles.length === 0) {
            showNotification('error', "Please select at least one vehicle.");
            return;
        }
        if (!zoneName) {
            showNotification('error', "Please enter a zone name.");
            return;
        }
        if (latlong.length !== 2 || isNaN(parseFloat(latlong[0])) || isNaN(parseFloat(latlong[1]))) {
            showNotification('error', "Please enter a valid Lat / Long.");
            return;
        }
        if (isNaN(radius) || radius <= 0) {
            showNotification('error', "Please enter a valid radius.");
            return;
        }
        if (!custZonePolygon) {
            showNotification('error', "Please define a zone on the map.");
            return;
        }

        // Extract polygon
        const polygonCoords = custZonePolygon
            .getPath()
            .getArray()
            .map((latlng) => [latlng.lat(), latlng.lng()]);

        const formData = new FormData();
        if( custZoneId != ""){
            formData.append('zoneId', custZoneId);
            formData.append('type', 'update');
        }else{
            formData.append('type', 'add');
        }
        formData.append('name', zoneName);
        formData.append('fleetid', globalFleetId);
        formData.append('color', '');
        formData.append('vehicleList', vehicles.join(','));
        formData.append('pologon', JSON.stringify(polygonCoords));
        formData.append('radius', radius);
        formData.append('cordinates', `${latlong[0].trim()},${latlong[1].trim()}`);

        $.ajax({
            url: 'controller/customizegeofence/api.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(data) {
                if (data.success) {
                    showNotification('success', 'Zone saved successfully!');
                    resetCustZoneForm();
                    handleZoneData(); // Refresh zone list
                    $('#addZoneModal').modal('hide');
                } else {
                    showNotification('error', data.message || 'Error saving zone.');
                }
            }
        });
    }

    function handleDeleteZone(zoneId) {
        const formData = new FormData();
        formData.append('type', 'delete');
        formData.append('zoneid', zoneId);
        $.ajax({
            url: 'controller/customizegeofence/api.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(data) {
                if (data.success) {
                    showNotification('success', data.message || 'Zone deleted successfully!');
                    handleZoneData(); // Refresh zone list
                } else {
                    showNotification('error', data.message || 'Error deleting zone.');
                }
            },
        });
    }

    let custZonePolygon; // polygon variable renamed
    let allZoneData = {};

    function handleZoneData() { 
        const formData = new FormData();
        formData.append('type', 'view');
        formData.append('fleetid', globalFleetId);
        $.ajax({
            url: 'controller/customizegeofence/api.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(data) {
                let row = ''
                if (data.success) {
                    data.data.forEach(zone => {
                        allZoneData[zone.ZoneId] = zone;
                    });
                    data.data.forEach((zone, index) => {
                        row += `<tr>
                            <td>${++index}</td>
                            <td>
                            <button class="btn btn-sm btn-success" onclick="handleAddZoneModal('${zone.ZoneId}')"><i class="fa-solid fa-pen-to-square"></i></button>
                                <button class="btn btn-sm btn-danger" onclick="handleDeleteZone('${zone.ZoneId}')"><i class="fa fa-trash"></i></button>
                            </td>
                            <td>${zone.Name}</td>
                            <td>${zone.DateCreated}</td>
                        </tr>`;
                    });

                }
                initializeDataTable(`allZoneModal`, row);
                adjustTable('allZoneModal')
            }
        });
    }

    function updateCustZone() {
        const latlong = document.getElementById("custlatlong").value.split(",");
        const radius = parseFloat(document.getElementById("custRadius").value);
        if (latlong.length !== 2 || isNaN(radius)) {
            if (zoneMap) {
                zoneMap.setCenter({
                    lat: 30.3753,
                    lng: 69.3451
                });
                zoneMap.setZoom(6);
            }
            // Remove polygon if exists
            if (custZonePolygon) {
                custZonePolygon.setMap(null);
                custZonePolygon = null;
            }
            return;
        }

        const lat = parseFloat(latlong[0].trim());
        const lng = parseFloat(latlong[1].trim());
        if (isNaN(lat) || isNaN(lng)) {
            return;
        }
        const center = new google.maps.LatLng(lat, lng);

        zoneMap.setCenter(center);
        zoneMap.setZoom(15);

        // Remove old polygon if exists
        if (custZonePolygon) {
            custZonePolygon.setMap(null);
        }

        // Approx. degrees per meter
        const latRadius = radius / 111320;
        const lngRadius = radius / (111320 * Math.cos(lat * Math.PI / 180));

        const squareCoords = [{
                lat: lat + latRadius,
                lng: lng - lngRadius
            },
            {
                lat: lat + latRadius,
                lng: lng + lngRadius
            },
            {
                lat: lat - latRadius,
                lng: lng + lngRadius
            },
            {
                lat: lat - latRadius,
                lng: lng - lngRadius
            },
        ];

        custZonePolygon = new google.maps.Polygon({
            paths: squareCoords,
            strokeColor: defaultZoneColor,
            strokeOpacity: 0.8,
            strokeWeight: 2,
            fillColor: defaultZoneColor,
            fillOpacity: 0.35,
            editable: true,  // allow editing
            draggable: true // disable dragging the whole polygon
        });

        custZonePolygon.setMap(zoneMap);
        google.maps.event.addListener(custZonePolygon.getPath(), 'insert_at', function(index) {
            // When a new point is added, immediately remove it
            this.removeAt(index);
        });
    }


    function populateZoneData(zoneId) {
        const zone = allZoneData[zoneId];
        if (!zone || !zoneMap) return;

        console.log(zone);

        // 1. Convert polygon points to Google Maps LatLng objects
        const polygonCoords = zone.Polygon.map(point => ({
            lat: point.Y,
            lng: point.X,
        }));

        // 2. Create a polygon instance (without editable/draggable enabled)
        const zonePolygon = new google.maps.Polygon({
            paths: polygonCoords,
            strokeColor: defaultZoneColor || "#FF0000",
            strokeOpacity: 0.8,
            strokeWeight: 2,
            fillColor: defaultZoneColor || "#FF0000",
            fillOpacity: 0.35,
            map: zoneMap,
            editable: false, // ❌ disable vertex editing
            draggable: false // ❌ disable whole polygon dragging
        });
        if (!zoneMap.polygons) zoneMap.polygons = [];
        zoneMap.polygons.push(zonePolygon);
        const bounds = new google.maps.LatLngBounds();
        polygonCoords.forEach(coord => bounds.extend(coord));
        const center = bounds.getCenter();
        const infoWindow = new google.maps.InfoWindow({
            content: `<strong>${zone.Name}</strong>`,
            position: center,
        });
        infoWindow.open(zoneMap);
        zonePolygon.addListener("click", () => {
            infoWindow.open(zoneMap);
        });
        zoneMap.fitBounds(bounds);
    }





document.getElementById("customizeZone").addEventListener("click", function() {
        showModal('zoneModalData');
        handleZoneData();
    });



    // Example usage — when your map finishes loading
    // e.g., in Google Maps or Leaflet's `onLoad` callback
    window.addEventListener("load", function() {
        // Simulate delay (remove this in real code)
        setTimeout(finishMapLoading, 1000);
        // const mapInfoWindow = new google.maps.InfoWindow();
        // INIT
        // isAdmin ? document.getElementById("customizeZone").style.display = "flex" : document.getElementById("customizeZone").style.display = "none";

        fetchZones();


    });
</script>