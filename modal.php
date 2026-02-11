<style>
    /* File Upload */
    .settingfile-drop {
        border: 2px dashed var(--text-color) !important;
        padding: 25px;
        text-align: center;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .settingfile-drop.dragover {
        border-color: var(--primary-color);
        background: rgba(13, 110, 253, 0.05);
    }

    .settingHeading {
        position: relative;
        color: var(--text-color) !important;
    }

    .settingHeading::after {
        content: "";
        position: absolute;
        left: 0;
        top: 5px;
        bottom: 0;
        width: 41px;
        height: 19px;
        border-bottom: 3px solid var(--primary-color);
    }

    .file-tag {
        display: inline-flex;
        align-items: center;
        background: var(--primary-color);
        border: 1px solid var(--primary-color);
        border-radius: 20px;
        padding: 4px 10px;
        margin: 3px;
        font-size: 14px;
    }

    .file-tag span {
        margin-left: 8px;
        cursor: pointer;
        color: #d2cece !important;
        font-weight: bold;
    }

    .theme-option,
    .map-theme-option {
        flex: 1;
        padding: 10px 14px;
        border-radius: 8px;
        color: var(--text-color) !important;
        background: var(--sidebar-color);
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
        border: 2px solid transparent;
    }

    .theme-option:hover,
    .map-theme-option:hover {
        background: rgba(255, 255, 255, 0.08);
    }

    .theme-option.active,
    .map-theme-option.active {
        border-color: var(--primary-color);
        background: var(--sidebar-color);
        /* background: var(--primary-color); */
        box-shadow: 0 0 10px var(--primary-color);
    }


    /* Vehicle Selection */
    .vehicle-option {
        border: 2px solid transparent;
        border-radius: 12px;
        padding: 12px;
        text-align: center;
        color: var(--text-color) !important;
        cursor: pointer;
        flex: 1;
        /* background: rgba(255, 255, 255, 0.05); */
        transition: all 0.3s ease;
    }

    .vehicle-option:hover {
        transform: translateY(-2px);
        background: rgba(255, 255, 255, 0.08);
    }

    .vehicle-option.active {
        border-color: var(--primary-color);
        background: var(--sidebar-color);
        box-shadow: 0 0 10px var(--primary-color);
    }

    .list-group-item {
        color: var(--text-color) !important;
        background: var(--primary-color-light) !important;
        position: relative;
        display: block;
        padding: var(--bs-list-group-item-padding-y) var(--bs-list-group-item-padding-x);
        text-decoration: none;
        border: none !important;
        font-size: 14px !important;
        cursor: pointer;
    }

    /* input[type="color"] {
      border: none;
      width: 60px;
      height: 40px;
      border-radius: 8px;
      cursor: pointer;
    } */
    .summary-card {
        border-radius: 8px;
        background-color: var(--primary-color);
        border: 1px solid var(--primary-color);
        width: 200px;
        padding: 0;
    }

    .summary-title {
        font-size: 0.9rem;
        color: #fff;
        font-weight: 500;
    }

    .summary-value {
        font-size: 1.1rem;
        font-weight: bold;
        color: #fff;
    }

    .summary-icon {
        background-color: var(--primary-color);
        color: #fff;
        border-radius: 0 8px 8px 0;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 50px;
        font-size: 1.7rem;
        height: 68px;
    }

    .summary-text-container {
        padding: 10px;
    }

    .reportDateContainer {
        color: var(--text-color);
    }

    .form-inputs {
        padding: 7px 12px !important;
    }

    .customizeReportFooter {
        border-top: 1px solid var(--border-color);
        padding: 10px 16px;
        display: flex;
        justify-content: flex-start;
    }

    .ms-drop ul>li label {
        position: relative;
        padding-left: 1.25rem;
        margin-bottom: 0;
        font-weight: normal;
        display: block;
        white-space: nowrap;
        cursor: pointer;
        line-height: 1.3;
    }

    .btn.disabled,
    .btn:disabled,
    fieldset:disabled .btn {
        color: var(--bs-btn-disabled-color);
        pointer-events: none;
        background-color: #fff !important;
        border-color: var(--bs-btn-disabled-border-color);
        opacity: var(--bs-btn-disabled-opacity);
        cursor: not-allowed !important;
    }

    .vscomp-value {
        height: 20px;
        line-height: 20px;
        max-width: 250px !important;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    button#fleetZoneSaveBtn:disabled {
        background: var(--primary-color) !important;
    }

    .notification-option {
        position: relative;
        /* width: 147px; */
        height: 130px;
        width: 155px;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 10px;
        text-align: center;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .notification-checkbox {
        padding-top: 5px;
        position: absolute;
        top: 8px;
        right: 8px;
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .notification-option small {
        margin-top: 10px;
    }

    .notificationOptionImageContainer {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 75px;
    }

    .notification-option.active {
        border-color: var(--primary-color);
        background: var(--sidebar-color);
        box-shadow: 0 0 10px var(--primary-color);
    }

    .notification-checkbox[type="checkbox"] {
        accent-color: var(--primary-color);
    }
</style>

<!-- Report Modal -->
<div class="modal fade" id="reportModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="reportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="reportModalLabel"></h3>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="reportModalClose"></button>
            </div>
            <form action="" id="reportModalForm" class="">
            </form>
        </div>
    </div>
</div>
<!-- Custom Trip Modal -->
<div class="modal fade" id="customTripModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="customTripModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color">Custom Trip Replay</h3>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="customTripModalClose"></button>
            </div>
            <div class="modal-body">
                <form action="" id="customTripForm" class="">
                    <div class="col-md-12 mb-3">
                        <label for="customTripName" class="form-label">Select Date Range</label>
                        <input type="text" id="customTripDateRange" class="form-control reportModalInput" autocomplete="off" autofocus name="customTripDateRange" required />
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button type="button" class="btn btn-secondary" style="margin-right:0.5rem;" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn theme-button">Start Trip Replay</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="setOverspeed" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="setOverspeedLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="setOverspeedLabel"> <i class="fa-solid fa-gauge-high"></i>
                    Set Over Speed</h3>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    onclick="hideModal('setOverspeed'),updateGauge(localStorage.getItem('overSpeedVal'))"></button>
            </div>
            <div class="modal-body">
                <div id="chart-container"></div>
                <div id="input-container">
                    <input id="value-input" type="range" min="0" max="180" value="0"
                        oninput="updateGauge(this.value)" />
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="hideModal('setOverspeed')">Close</button>
                <button type="button" class="btn theme-button" onclick="setOverSpeedHandler()">Save</button>
            </div>
        </div>
    </div>
</div>

<!-- notification modal -->
<!-- <div class="modal fade modal-xl" id="notificationModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="notificationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="NotificationModalLabel"><i
                        class="fa-solid fa-bell p-2"></i>Notification Logs</h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="notificationModalClose">
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="row">
                    <div class="col-md-12  col-md-offset-2"></div>
                    <div style='overflow-y:auto;width:100%'>
                        <table class="table table-responsive align-middle text-center" id="notificationTable"
                            style="font-size: 12px; width:100%;">
                            <thead class="text-nowrap ">
                                <tr>
                                    <th class="text-center">S.No</th>
                                    <th class="text-center">Vehicle Reg</th>
                                    <th class="text-center" style="min-width: 80px;">Title</th>
                                    <th class="text-center">Notification</th>
                                </tr>
                            </thead>
                            <?php include 'miniLoader.php' ?>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->

<!-- notification new modal -->
<div class="modal fade modal-xl" id="notificationNewModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="notificationNewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="NotificationNewModalLabel"><i
                        class="fa-solid fa-bell p-2"></i>Notification Log</h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="notificationNewModalClose">
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="fleetDriverTabs">
                    <ul class="nav nav-pills mb-3" id="notification-pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="driver-link nav-link active" id="notificationTab" data-bs-toggle="pill"
                                data-bs-target="#notification" type="button" role="tab" aria-controls="notification"
                                aria-selected="true"> <i class="fa-solid fa-users-rays"> </i>
                                Notifications</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="driver-link nav-link" id="alertTabTab" data-bs-toggle="pill"
                                data-bs-target="#alertTab" type="button" role="tab" aria-controls="alertTab" onclick="callAlarmApi(), createAlarmTable()"
                                aria-selected="false"> <i class="fa-solid fa-car-on icon"></i>
                                Alarm Alerts</button>
                        </li>
                        <li class="nav-item" role="presentation" id="zoneAlertTab" style="display: none;">
                            <button class="driver-link nav-link" id="zoneAlertTabBtn" data-bs-toggle="pill"
                                data-bs-target="#zoneAlertTabContent" type="button" role="tab" aria-controls="zoneAlertTabBtn" onclick="callZoneAlertApi()"
                                aria-selected="false"> <i class="fa-solid fa-circle-nodes icon"></i>
                                Zone Alert</button>
                        </li>
                    </ul>
                </div>
                <div class="tab-content" id="notificationTabContent">
                    <div class="tab-pane fade show active" id="notification" role="tabpanel"
                        aria-labelledby="notificationTab" tabindex="0">
                        <div style='overflow-y:auto;width:100%'>
                            <table class="table table-responsive align-middle text-center" id="notificationNewTable"
                                style="font-size: 12px; width:100%;">
                                <thead class="text-nowrap ">
                                    <tr>
                                        <th class="text-center">S.No</th>
                                        <th class="text-center">Vehicle Reg</th>
                                        <th class="text-center" style="min-width: 80px;">Title</th>
                                        <th class="text-center">Notification</th>
                                    </tr>
                                </thead>
                                <?php include 'miniLoader.php' ?>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="alertTab" role="tabpanel" aria-labelledby="alertTab"
                        tabindex="0">
                        <div style='overflow-y:auto;width:100%'>
                            <table class="table" id="alarmNewTable" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>RegNum</th>
                                        <th>Alert</th>
                                        <th>Callstatus</th>
                                    </tr>
                                </thead>
                                <?php include 'miniLoader.php' ?>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="zoneAlertTabContent" role="tabpanel" aria-labelledby="zoneAlertTabContent"
                        tabindex="0">
                        <div style='overflow-y:auto;width:100%'>
                            <table class="table table-responsive align-middle" id="getZoneAlertTable"
                                style="font-size: 12px; width:100%;">
                                <thead class="text-nowrap ">
                                    <tr>
                                        <th class="text-center" style="width: 10%;">S.No</th>
                                        <th class="text-center" style="width: 30%;">Vehicle Reg</th>
                                        <th class="text-center" style="width: 30%;">Zone Name</th>
                                        <th class="text-center" style="width: 30%;">Alert Entry Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- setting Modal -->
<!-- <div class="modal fade modal-xl" id="settingsModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="settingsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="settingsModalLabel">
                    <i class="fa-solid fa-gear p-2"></i>Portal Setting
                </h3>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="settingsModalClose"></button>
            </div>
            <div class="modal-body ">
                <div class="row">
                    <div class="col-md-12 mb-2">
                        <h6 class="settingHeading">General Settings</h6>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="settingkmlFile" class="form-label">Upload KML Files</label>
                            <div id="settingfileDrop" class="settingfile-drop" onclick="document.getElementById('settingkmlFile').click()">
                                <input type="file" accept=".kmz,.kml" id="settingkmlFile" hidden multiple>
                                <div id="fileUploadContent" class="text-color">
                                    Drag & drop your KML files here or
                                    <span class="text-primary" style="color:#5da7f0 !important">click to select</span>
                                </div>
                                <div id="fileList" class="mt-2"></div>
                            </div>
                        </div>
                    </div> -->

<!-- Theme Switch -->
<!-- <div class="col-md-12">
                        <div class="mb-4">
                            <label class="form-label">Select Theme</label>
                            <div class="d-flex gap-2">
                                <div id="themeLight" class="theme-option" data-theme="1" onclick="selectTheme(this, 'theme')">
                                    🌞 Light
                                </div>
                                <div id="themeDark" class="theme-option" data-theme="2" onclick="selectTheme(this, 'theme')">
                                    🌙 Dark
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-4">
                            <label class="form-label">Select Map Type</label>
                            <div class="d-flex gap-2">
                                <div id="themeTerrain" class="map-theme-option" data-theme="0" onclick="selectTheme(this, 'map')">
                                    🌍 Terrain
                                </div>
                                <div id="themeSatellite" class="map-theme-option" data-theme="1" onclick="selectTheme(this, 'map')">
                                    🛰️ Satellite
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="col-md-12 mb-3">
                        <h6 class="settingHeading">Map Settings</h6>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-4">
                            <label class="form-label">Select Vehicle Icon</label>
                            <div class="d-flex gap-3 flex-wrap">
                                <div id="vehicleBike" class="vehicle-option" data-vehicle="2" onclick="selectVehicle(this)">
                                    <img src="./assets/img/setting/bike.png" alt="Bike" width="50"><br>
                                    <small>Bike</small>
                                </div>
                                <div id="vehicleCar" class="vehicle-option" data-vehicle="1" onclick="selectVehicle(this)">
                                    <img src="./assets/img/setting/car.png" alt="Car" width="50"><br>
                                    <small>Car</small>
                                </div>
                                <div id="vehicleTruck" class="vehicle-option" data-vehicle="3" onclick="selectVehicle(this)">
                                    <img src="./assets/img/setting/truck.png" alt="Truck" width="50"><br>
                                    <small>Truck</small>
                                </div>
                                <div id="vehicleAmbulance" class="vehicle-option" data-vehicle="4" onclick="selectVehicle(this)">
                                    <img src="./assets/img/setting/ambulance.png" alt="Ambulance" width="50"><br>
                                    <small>Ambulance</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="zoneColor" class="form-label">Zone Color</label>
                            <input type="color" id="zoneColor" class="w-100">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="polylineColor" class="form-label">Polyline Color</label>
                            <input type="color" id="polylineColor" class="w-100">
                        </div>
                    </div> -->
<!-- <div class="col-md-6">
                        <div class="mb-4">
                            <label for="dataRefreshTimer" class="form-label">Data Refresh Timer</label>
                            <select id="dataRefreshTimer" class="form-control">
                                <option selected disabled>Choose Interval</option>
                                <option value="30">30 sec</option>
                                <option value="45">45 sec</option>
                                <option value="60">1 min</option>
                                <option value="180">3 min</option>
                                <option value="300">5 min</option>
                            </select>
                        </div>
                    </div> -->
<!-- </div>
            </div>
            <div class="modal-footer">
                <div class="d-flex">
                    <button type="button" class="btn btn-secondary" style="margin-right:0.5rem;"
                        data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn theme-button" id="applySetting">Apply Changes</button>
                </div>
            </div>
        </div>
    </div>
</div> -->

<!-- setting Modal -->
<div class="modal fade modal-xl" id="settingsModalNew" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="settingsModalNewLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="settingsModalNewLabel">
                    <i class="fa-solid fa-gear p-2"></i>Portal Setting
                </h3>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="settingsModalNewClose"></button>
            </div>
            <div class="modal-body text-color">
                <div class="accordion bg-color" id="settingsAccordion">

                    <!-- General Settings -->
                    <div class="accordion-item bg-color">
                        <h2 class="accordion-header" id="generalSettingsHeading">
                            <button class="accordion-button bg-color text-color" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#generalSettingsCollapse"
                                aria-expanded="true"
                                aria-controls="generalSettingsCollapse">
                                General Settings
                            </button>
                        </h2>

                        <div id="generalSettingsCollapse"
                            class="accordion-collapse collapse show"
                            aria-labelledby="generalSettingsHeading"
                            data-bs-parent="#settingsAccordion">

                            <div class="accordion-body">

                                <div class="mb-3">
                                    <label for="settingkmlFile" class="form-label">Upload KML Files</label>
                                    <div id="settingfileDrop" class="settingfile-drop" onclick="document.getElementById('settingkmlFile').click()">
                                        <input type="file" accept=".kmz,.kml" id="settingkmlFile" hidden multiple>
                                        <div id="fileUploadContent" class="text-color">
                                            Drag & drop your KML files here or
                                            <span class="text-primary" style="color:#5da7f0 !important">click to select</span>
                                        </div>
                                        <div id="fileList" class="mt-2"></div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-4">
                                            <label class="form-label">Select Theme</label>
                                            <div class="d-flex gap-2">
                                                <div id="themeLight" class="theme-option" data-theme="1" onclick="selectTheme(this, 'theme')">
                                                    🌞 Light
                                                </div>
                                                <div id="themeDark" class="theme-option" data-theme="2" onclick="selectTheme(this, 'theme')">
                                                    🌙 Dark
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                    <!-- Map Settings -->
                    <div class="accordion-item bg-color">
                        <h2 class="accordion-header" id="mapSettingsHeading">
                            <button class="accordion-button collapsed bg-color text-color" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#mapSettingsCollapse"
                                aria-expanded="false"
                                aria-controls="mapSettingsCollapse">
                                Map Settings
                            </button>
                        </h2>

                        <div id="mapSettingsCollapse"
                            class="accordion-collapse collapse"
                            aria-labelledby="mapSettingsHeading"
                            data-bs-parent="#settingsAccordion">

                            <div class="accordion-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-4">
                                            <label class="form-label">Select Map Type</label>
                                            <div class="d-flex gap-2">
                                                <div id="themeTerrain" class="map-theme-option" data-theme="0" onclick="selectTheme(this, 'map')">
                                                    🌍 Terrain
                                                </div>
                                                <div id="themeSatellite" class="map-theme-option" data-theme="1" onclick="selectTheme(this, 'map')">
                                                    🛰️ Satellite
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Select Vehicle Icon</label>
                                    <div class="d-flex gap-3 flex-wrap">
                                        <div id="vehicleBike" class="vehicle-option" data-vehicle="2" onclick="selectVehicle(this)">
                                            <img src="./assets/img/setting/bike.png" alt="Bike" width="50"><br>
                                            <small>Bike</small>
                                        </div>

                                        <div id="vehicleCar" class="vehicle-option" data-vehicle="1" onclick="selectVehicle(this)">
                                            <img src="./assets/img/setting/car.png" alt="Car" width="50"><br>
                                            <small>Car</small>
                                        </div>

                                        <div id="vehicleTruck" class="vehicle-option" data-vehicle="3" onclick="selectVehicle(this)">
                                            <img src="./assets/img/setting/truck.png" alt="Truck" width="50"><br>
                                            <small>Truck</small>
                                        </div>

                                        <div id="vehicleAmbulance" class="vehicle-option" data-vehicle="4" onclick="selectVehicle(this)">
                                            <img src="./assets/img/setting/ambulance.png" alt="Ambulance" width="50"><br>
                                            <small>Ambulance</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="zoneColor" class="form-label">Zone Color</label>
                                        <input type="color" id="zoneColor" class="w-100">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="polylineColor" class="form-label">Polyline Color</label>
                                        <input type="color" id="polylineColor" class="w-100">
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                    <!-- Notification Settings -->
                    <div class="accordion-item bg-color">
                        <h2 class="accordion-header" id="notificationSettingsHeading">
                            <button class="accordion-button collapsed bg-color text-color" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#notificationSettingsCollapse"
                                aria-expanded="false"
                                aria-controls="notificationSettingsCollapse">
                                Notification Settings
                            </button>
                        </h2>

                        <div id="notificationSettingsCollapse"
                            class="accordion-collapse collapse"
                            aria-labelledby="notificationSettingsHeading"
                            data-bs-parent="#settingsAccordion">

                            <div class="accordion-body">
                                <div class="mb-4">
                                    <label class="form-label">Select Notification Type</label>
                                    <div class="d-flex gap-5 justify-content-center flex-wrap text-color">

                                        <div id="ignition" class="notification-option" data-notification="1" onclick="toggleNotificationSettingCheck(event,'ignitionCheck')">
                                            <input type="checkbox" id="ignitionCheck" class="notification-checkbox">
                                            <div class="notificationOptionImageContainer">
                                                <img src="./assets/img/setting/ignition.png" alt="Ignition" width="70"><br>
                                            </div>
                                            <small>Ignition ON/OFF</small>
                                        </div>

                                        <div id="batteryTerminalRemoval" class="notification-option" data-notification="2" onclick="toggleNotificationSettingCheck(event,'batteryTerminalRemovalCheck')">
                                            <input type="checkbox" id="batteryTerminalRemovalCheck" class="notification-checkbox">
                                            <div class="notificationOptionImageContainer">
                                                <img src="./assets/img/setting/terminal.png" alt="Battery Terminal Removal" width="60"><br>
                                            </div>
                                            <small>Battery Terminal Removal</small>
                                        </div>

                                        <div id="overSpeedingAlert" class="notification-option" data-notification="3" onclick="toggleNotificationSettingCheck(event,'overSpeedingAlertCheck')">
                                            <input type="checkbox" id="overSpeedingAlertCheck" class="notification-checkbox">
                                            <div class="notificationOptionImageContainer">
                                                <img src="./assets/img/setting/overspeed.png" alt="Over Speeding Alert" width="60"><br>
                                            </div>
                                            <small>Over Speeding Alert</small>
                                        </div>

                                        <div id="cityFenceExit" class="notification-option" data-notification="4" onclick="toggleNotificationSettingCheck(event,'cityFenceExitCheck')">
                                            <input type="checkbox" id="cityFenceExitCheck" class="notification-checkbox">
                                            <div class="notificationOptionImageContainer">
                                                <img src="./assets/img/setting/exit.png" alt="City/Fence Exit" width="60"><br>
                                            </div>
                                            <small>City/Fence Exit</small>
                                        </div>

                                        <div id="customizeGeoFence" class="notification-option" data-notification="5" onclick="toggleNotificationSettingCheck(event,'customizeGeoFenceCheck')">
                                            <input type="checkbox" id="customizeGeoFenceCheck" class="notification-checkbox">
                                            <div class="notificationOptionImageContainer">
                                                <img src="./assets/img/setting/geofence.png" alt="Customize Geofence" width="70"><br>
                                            </div>
                                            <small>Customize Geofence</small>
                                        </div>

                                        <div id="vehicleMaintenance" class="notification-option" data-notification="6" onclick="toggleNotificationSettingCheck(event,'vehicleMaintenanceCheck')">
                                            <input type="checkbox" id="vehicleMaintenanceCheck" class="notification-checkbox">
                                            <div class="notificationOptionImageContainer">
                                                <img src="./assets/img/setting/vehicleMaintenance.png" alt="Vehicle Maintenance" width="60"><br>
                                            </div>
                                            <small>Vehicle Maintenance</small>
                                        </div>

                                        <div id="others" class="notification-option" data-notification="7" onclick="toggleNotificationSettingCheck(event,'othersCheck')">
                                            <input type="checkbox" id="othersCheck" class="notification-checkbox">
                                            <div class="notificationOptionImageContainer">
                                                <img src="./assets/img/setting/others.png" alt="Others" width="60"><br>
                                            </div>
                                            <small>Others</small>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

            </div>
            <div class="modal-footer">
                <div class="d-flex">
                    <button type="button" class="btn btn-secondary" style="margin-right:0.5rem;"
                        data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn theme-button" id="applySetting">Apply Changes</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const settingfileDrop = document.getElementById('settingfileDrop');
    const setfileInput = document.getElementById('settingkmlFile');
    const fileListContainer = document.getElementById('fileList');
    let uploadedFiles = [];

    settingfileDrop.addEventListener('dragover', (e) => {
        e.preventDefault();
        settingfileDrop.classList.add('dragover');
    });

    settingfileDrop.addEventListener('dragleave', () => {
        settingfileDrop.classList.remove('dragover');
    });

    settingfileDrop.addEventListener('drop', (e) => {
        e.preventDefault();
        settingfileDrop.classList.remove('dragover');
        handleFiles(e.dataTransfer.files);
    });

    setfileInput.addEventListener('change', () => {
        handleFiles(setfileInput.files);
    });

    function handleFiles(files) {
        Array.from(files).forEach(file => {
            if (!uploadedFiles.some(f => f.name === file.name && f.size === file.size)) {
                uploadedFiles.push(file);
            }
        });
        renderFileTags();
    }

    // function renderFileTags() {
    //     fileListContainer.innerHTML = '';
    //     uploadedFiles.forEach((file, index) => {
    //         const fileTag = document.createElement('div');
    //         fileTag.className = 'file-tag';

    //         const nameSpan = document.createElement('span');
    //         nameSpan.textContent = file.name;

    //         const removeBtn = document.createElement('span');
    //         removeBtn.innerHTML = '&times;';
    //         removeBtn.style.marginLeft = '8px';
    //         removeBtn.style.padding = '3px';
    //         removeBtn.style.cursor = 'pointer';
    //         removeBtn.style.color = 'red';
    //         removeBtn.style.fontWeight = 'bold';
    //         removeBtn.addEventListener('click', (e) => {
    //             e.stopPropagation();
    //             removeFile(index);
    //         });

    //         fileTag.appendChild(nameSpan);
    //         fileTag.appendChild(removeBtn);
    //         fileListContainer.appendChild(fileTag);
    //     });
    // }

    function renderFileTags() {
        fileListContainer.innerHTML = '';

        // Render API files (view-only)
        apiFiles.forEach(fileName => {
            const fileTag = document.createElement('div');
            fileTag.className = 'file-tag view-only';

            const nameSpan = document.createElement('span');
            nameSpan.textContent = fileName;

            fileTag.appendChild(nameSpan);
            fileListContainer.appendChild(fileTag);
        });

        // Render user uploaded files (removable + go in payload)
        uploadedFiles.forEach((file, index) => {
            const fileTag = document.createElement('div');
            fileTag.className = 'file-tag';

            const nameSpan = document.createElement('span');
            nameSpan.textContent = file.name;

            const removeBtn = document.createElement('span');
            removeBtn.innerHTML = '&times;';
            removeBtn.style.marginLeft = '8px';
            removeBtn.style.padding = '3px';
            removeBtn.style.cursor = 'pointer';
            removeBtn.style.color = 'red';
            removeBtn.style.fontWeight = 'bold';
            removeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                removeFile(index);
            });

            fileTag.appendChild(nameSpan);
            fileTag.appendChild(removeBtn);
            fileListContainer.appendChild(fileTag);
        });
    }

    function removeFile(index) {
        uploadedFiles.splice(index, 1);
        renderFileTags();
    }

    // Vehicle Selection
    // let selectedVehicle = 2; // Default: Bike
    function selectVehicle(element) {
        document.querySelectorAll('.vehicle-option').forEach(el => el.classList.remove('active'));
        element.classList.add('active');
        selectedVehicle = parseInt(element.getAttribute('data-vehicle'));
    }

    function selectTheme(element, type) {
        if (type === 'theme') {
            document.querySelectorAll('.theme-option').forEach(el => el.classList.remove('active'));
        } else if (type === 'map') {
            document.querySelectorAll('.map-theme-option').forEach(el => el.classList.remove('active'));
        }
        element.classList.add('active');
        const selectedTheme = element.getAttribute('data-theme');
    }

    // Theme Selection
    // let selectedTheme = '1';

    // function selectTheme(element) {
    //     document.querySelectorAll('.theme-option').forEach(el => el.classList.remove('active'));
    //     element.classList.add('active');
    //     selectedTheme = element.getAttribute('data-theme');
    // }

    function getActiveThemeNumber() {
        const activeElement = document.querySelector('.theme-option.active');
        return activeElement ? parseInt(activeElement.getAttribute('data-theme')) : null;
    }

    function getActiveMapTypeNumber() {
        const activeElement = document.querySelector('.map-theme-option.active');
        return activeElement ? parseInt(activeElement.getAttribute('data-theme')) : null;
    }

    function getSelectedTheme() {
        const activeTheme = document.querySelector('.theme-option.active');
        return activeTheme ? activeTheme.getAttribute('data-theme') : null;
    }

    function getSelectedMapTheme() {
        const activeTheme = document.querySelector('.map-theme-option.active');
        return activeTheme ? activeTheme.getAttribute('data-theme') : null;
    }

    function getSelectedVehicle() {
        const activeVehicle = document.querySelector('.vehicle-option.active');
        return activeVehicle ? activeVehicle.getAttribute('data-vehicle') : null;
    }

    // Apply Changes - Create FormData
    document.getElementById('applySetting').addEventListener('click', () => {
        const opened = document.querySelector("#settingsAccordion .accordion-collapse.show");

        if (!opened) {
            console.warn("No accordion is open");
            return;
        }

        const openId = opened.id;
        console.log("Opened accordion:", openId);

        handleSettingsSave(openId);

        // const formData = new FormData();

        // formData.append("type", "create");
        // formData.append("FleetId", globalFleetId);
        // formData.append("polygoncolor", document.getElementById('polylineColor').value);
        // formData.append("zonecolor", document.getElementById('zoneColor').value);
        // formData.append("icon", getSelectedVehicle()); 
        // formData.append("themeswitch", getSelectedTheme()); 
        // formData.append("modeswitch", getSelectedMapTheme()); 

        // if (uploadedFiles.length > 0) {
        //     uploadedFiles.forEach(file => {
        //         formData.append("kmlfile[]", file, file.name);
        //     });
        // } else {
        //     formData.append("kmlfile[]", "");
        // }
        // let checkTheme = localStorage.getItem('theme') === 'light' ? 1 : 2;
        // let checkMapType = localStorage.getItem('theme') === 'terrain' ? 1 : 2;

        // $.ajax({
        //     url: './controller/dashboard/fleetsetting.php',
        //     method: 'POST',
        //     data: formData,
        //     processData: false,
        //     contentType: false,
        //     beforeSend: function() {
        //         handleLoader('flex')
        //     },
        //     success: async function(response) {
        //         if (response.success) {
        //             showNotification('success', response.message)
        //             const mapElement = document.getElementById('map');
        //             if (mapElement) {
        //                 const currentTheme = getActiveThemeNumber();
        //                 const currentMapType = getActiveMapTypeNumber();
        //                 if (checkTheme !== currentTheme || checkMapType !== currentMapType) {
        //                     setTimeout(() => {
        //                         initMap();
        //                     }, 500);
        //                     resetMapElement();
        //                 }
        //             }
        //             apiFiles = []
        //             uploadedFiles = [];
        //             renderFileTags();
        //             handleSetting();
        //             hideModal('settingsModal');
        //         } else {
        //             showNotification('error', response.message)
        //         }
        //     },
        //     complete: function() {
        //         handleLoader('none')
        //     },
        //     error: function(xhr, status, error) {
        //         console.error('Error (FormData):', error);
        //     }
        // });

    });

    function getNotificationSettings() {
        // 1. Collect all checked notification options
        const checkedOptions = document.querySelectorAll('.notification-option.active input[type="checkbox"]:checked');

        // 2. Create the base settings with all values = 0
        const settings = {
            "1": 0,
            "2": 0,
            "3": 0,
            "4": 0,
            "5": 0,
            "6": 0,
            "7": 0
        };

        // 3. Set selected ones = 1
        checkedOptions.forEach(option => {
            const parent = option.closest('.notification-option');
            const notificationId = parent.getAttribute('data-notification'); // e.g., "7"
            settings[notificationId] = 1;
        });

        return settings;
    }

    function resetNotificationSettings() {
        // Select all notification options
        const options = document.querySelectorAll('.notification-option');

        options.forEach(option => {
            const checkbox = option.querySelector('input[type="checkbox"]');

            // Uncheck the checkbox
            checkbox.checked = false;

            // Remove active class
            option.classList.remove('active');
        });
    }


    function handleSettingsSave(openId) {
        const applyChangesBtn = document.getElementById('applySetting');
        applyChangesBtn.disabled = true;
        const formData = new FormData();

        if (openId === 'generalSettingsCollapse' || openId === 'mapSettingsCollapse') {
            // KML Files
            const formData = new FormData();

            formData.append("type", "create");
            formData.append("FleetId", globalFleetId);
            formData.append("polygoncolor", document.getElementById('polylineColor').value);
            formData.append("zonecolor", document.getElementById('zoneColor').value);
            formData.append("icon", getSelectedVehicle());
            formData.append("themeswitch", getSelectedTheme());
            formData.append("modeswitch", getSelectedMapTheme());

            if (uploadedFiles.length > 0) {
                uploadedFiles.forEach(file => {
                    formData.append("kmlfile[]", file, file.name);
                });
            } else {
                formData.append("kmlfile[]", "");
            }
            let checkTheme = localStorage.getItem('theme') === 'light' ? 1 : 2;
            let checkMapType = localStorage.getItem('theme') === 'terrain' ? 1 : 2;

            $.ajax({
                url: './controller/dashboard/fleetsetting.php',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    handleLoader('flex')
                },
                success: async function(response) {
                    console.log(response, 'resp');
                    if (response.success) {
                        showNotification('success', response.message)
                        const mapElement = document.getElementById('map');
                        if (mapElement) {
                            const currentTheme = getActiveThemeNumber();
                            const currentMapType = getActiveMapTypeNumber();
                            if (checkTheme !== currentTheme || checkMapType !== currentMapType) {
                                setTimeout(() => {
                                    initMap();
                                }, 500);
                                resetMapElement();
                            }
                        }
                        apiFiles = []
                        uploadedFiles = [];
                        renderFileTags();
                        handleSetting();
                        applyChangesBtn.disabled = false;
                        hideModal('settingsModal');
                    } else {
                        showNotification('error', response.message);
                        applyChangesBtn.disabled = false;
                    }
                },
                complete: function() {
                    handleLoader('none');
                    applyChangesBtn.disabled = false;
                },
                error: function(xhr, status, error) {
                    console.error('Error (FormData):', error);
                    applyChangesBtn.disabled = false;
                }
            });

        } else if (openId === 'notificationSettingsCollapse') {
            // Notification Types
            handleNotificationSettingSave();
        }

    }

    function fetchNotificationSettings() {
        makeAjaxRequest({
            url: API_URLS.GET_NOTIFICATION_SETTING + '?fleetid=' + globalFleetId,
            method: 'GET',
            successCallback: (resp) => {
                if (resp && resp.status == 'success') {
                    const settings = resp;
                    resetNotificationSettings();
                    for (const [key, value] of Object.entries(settings)) {
                        if (value === 1) {
                            const optionElement = document.querySelector(`.notification-option[data-notification="${key}"]`);
                            if (optionElement) {
                                optionElement.classList.add('active');
                                const checkbox = optionElement.querySelector('input[type="checkbox"]');
                                checkbox.checked = true;
                            }
                        }
                    }
                } else {
                    showNotification('error', 'Failed to fetch notification settings.');
                }
                handleLoader('none');
            }
        });
    }

    function showSettingsModalHandler() {
        fetchNotificationSettings();
        showModal('settingsModalNew');
    }

    function handleNotificationSettingSave() {
        const applyChangesBtn = document.getElementById('applySetting');
        const notificationTypes = getNotificationSettings();

        // Check if at least one is selected
        const hasSelectedNotification = Object.values(notificationTypes).some(v => v === 1);

        if (!hasSelectedNotification) {
            showNotification('error', 'Please select at least one notification type.');
            applyChangesBtn.disabled = false;
            return;
        }

        const dataObject = {
            "fleetid": globalFleetId,
            "settings": notificationTypes,
        };

        makeAjaxRequest({
            url: API_URLS.NOTIFICATION_SETTING,
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(dataObject),
            successCallback: (resp) => {
                if (resp && resp.status) {
                    showNotification('success', 'Notification settings updated!');
                    hideModal('settingsModalNew');
                } else {
                    showNotification('error', 'Something went wrong!');
                }
                applyChangesBtn.disabled = false;
                handleLoader('none');
            }
        });
    }
</script>

<!-- Zone Alert modal -->
<div class="modal fade" id="zoneAlertModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="zoneAlertModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 800px;">
        <div class="modal-content main-card bg-color">
            <!-- <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="NotificationModalLabel"><i
                        class="fa-solid fa-bell p-2"></i>Zone Alert Details</h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="zoneAlertModalClose">
                </button>
            </div> -->
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="zoneAlertModalLabel">
                    <i class="fa-solid fa-bell p-2"></i> Zone Alert Details
                </h3>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="zoneAlertModalClose"></button>
            </div>
            <div class="modal-body text-center">
                <div class="row">
                    <div class="col-md-12  col-md-offset-2"></div>
                    <div style='overflow-y:auto;width:100%'>
                        <!-- <table class="table table-responsive align-middle" id="getZoneAlertTable"
                            style="font-size: 12px; width:100%;">
                            <thead class="text-nowrap ">
                                <tr>
                                    <th class="text-center" style="width: 10%;">S.No</th>
                                    <th class="text-center" style="width: 30%;">Vehicle Reg</th>
                                    <th class="text-center" style="width: 30%;">Zone Name</th>
                                    <th class="text-center" style="width: 30%;">Alert Entry Time</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- alarm modal -->
<div class="modal fade modal-xl" id="alarmModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="alarmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="alarmModalLabel"><i class="fa-solid fa-car-on p-2"></i>Alarm
                    Alerts</h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="alarmModalClose">
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="row">
                    <div class="col-md-12  col-md-offset-2"></div>
                    <div style='overflow-y:auto;width:100%'>
                        <table class="table" id="alarmTable" style="font-size: 12px;">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>RegNum</th>
                                    <th>Alert</th>
                                    <th>Callstatus</th>
                                </tr>
                            </thead>
                            <?php include 'miniLoader.php' ?>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- settings modal  -->
<div class="modal fade modal-xl" id="settingsModal1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="settingsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="settingsModalLabel"><i
                        class="fa-solid fa-group-arrows-rotate icon p-2" title="Groups"></i>Groups</h3>
                </h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="settingsModalClose">
                </button>
            </div>
            <div class="modal-body text-center">
                <div style='overflow-y:auto;width:100%'>
                    <table class="table table-responsive align-middle" id="settingsTable" style="font-size: 12px;">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Actions</th>
                                <th>Username</th>
                                <th>Password</th>
                                <th>Status</th>
                                <th>Group Assigned Limit</th>
                            </tr>
                        </thead>
                        <?php include 'miniLoader.php' ?>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn theme-button d-flex justify-start" id="addSettingBtn"><i
                        class="fas fa-plus"></i></button>
            </div>
        </div>
    </div>
</div>

<!-- add new setting modal -->
<div class="modal fade" id="addEditSettingsModal" style="background-color:rgba(0, 0, 0, 0.18)" data-bs-backdrop="static"
    data-bs-keyboard="false" tabindex="-1" aria-labelledby="addEditSettingsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color"><i class="fa-solid fa-users-rays  p-2"
                        style="color:#007bff;"></i><span id="addEditSettingsModalLabel"></span></h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="addSettingsModalClose">
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12 col-md-offset-2"></div>
                    <!-- form -->
                    <form class="row needs-validation" style="font-size:0.85rem" novalidate="" id="addEditSettingsForm">
                        <input type="hidden" name="" id="formId">
                        <div class="form-group row col-md-12 mb-3">
                            <label for="" class="col-md-5 col-sm-12 col-form-label text-start">Username
                                <span class="text-primary">*</span>
                            </label>
                            <div class="col-md-7 col-sm-12">
                                <input type="username" id="WebTrackId" class="p-2 form-control form-inputs"
                                    placeholder="Enter Username" required>
                            </div>
                        </div>
                        <div class="form-group row col-md-12 mb-3">
                            <label for="" class="col-md-5 col-sm-12 col-form-label text-start">Password
                                <span class="text-primary">*</span>
                            </label>
                            <div class="col-md-7 col-sm-12">
                                <div class="input-group">
                                    <input type="password" id="WebTrackPassword" class="p-2 form-control form-inputs"
                                        placeholder="Enter Password" required>
                                    <div class="input-group-append" style="position:absolute; left:210px; top:13px;">
                                        <span class="toggle-password" id="toggle-password"><i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row col-md-12 mb-3">
                            <label for="" class="col-form-label text-start col-md-5 col-sm-12">Select Vehicle
                                <span class="text-primary">*</span>
                                <span class="text-start"
                                    style="font-size: 10px;font-style: italic;display: block;font-weight: bold;">(Vehicle
                                    Reg | Engine | Chasis | Username | Make | Model)</span>
                            </label>
                            <div class="col-md-7 col-sm-12">
                                <select class="select-multiple select-multiple-4" aria-label="Select Vehicle"
                                    multiple="multiple" required id="veh_id" name="veh_id[]"
                                    placeholder="Select Vehicle">
                                </select>
                            </div>
                        </div>
                        <div class="form-group row col-md-12 mb-3">
                            <label for="" class="col-form-label text-start col-md-5 col-sm-12">Select Report's
                                <span class="text-primary">*</span>
                            </label>
                            <div class="col-md-7 col-sm-12">
                                <select class="select-multiple select-multiple-3" aria-label="Select Report's"
                                    multiple="multiple" required id="reports" name="reports[]"
                                    placeholder="Select Report's">
                                </select>
                            </div>
                        </div>
                        <div class="form-group row col-md-12 mb-3">
                            <label for="" class="col-form-label text-start col-md-5 col-sm-12">Group Assigned Limit
                                <span class="text-primary">*</span>
                            </label>
                            <div class="col-md-7 col-sm-12">
                                <select class="form-control form-select col-md-7 col-sm-12 addEditSettingsInput"
                                    aria-label="Select Group Limit" required id="GroupLimit">
                                    <option class="selectGroupLimit" selected>Select Group Limit</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <div class="d-flex">
                    <button type="button" class="btn btn-secondary" style="margin-right:0.5rem;"
                        data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn theme-button" id="saveSettingBtn">Save</button>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Redo modal  -->
<div class="modal fade modal-xl" id="redoScheduleModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="redoScheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="redoScheduleModalLabel"><i
                        class="fa-solid fa-group-arrows-rotate icon p-2" title="Groups"></i>Groups</h3>
                </h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="redoScheduleModalClose">
                </button>
            </div>
            <div class="modal-body text-center">
                <div style='overflow-y:auto;width:100%'>
                    <table class="table table-responsive align-middle" id="redoScheduleTable" style="font-size: 12px;">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Actions</th>
                                <th>Reg No</th>
                                <th>Time</th>
                                <th>Coords</th>
                                <th>Location</th>
                                <th>Customer Name</th>
                                <th>Customer No</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <?php include 'miniLoader.php' ?>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn theme-button d-flex justify-start" id="addRedoBtn"><i
                        class="fas fa-plus"></i></button>
            </div>
        </div>
    </div>
</div>

<!-- add new setting modal -->
<div class="modal fade" id="handleRedoScheduleModal" style="background-color:rgba(0, 0, 0, 0.18)" data-bs-backdrop="static"
    data-bs-keyboard="false" tabindex="-1" aria-labelledby="handleRedoScheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color"><i class="fa-solid fa-rotate-right  p-2"
                        style="color:#007bff;"></i><span id="handleRedoScheduleModalLabel"></span></h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="handleRedoScheduleModalClose">
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12 col-md-offset-2"></div>
                    <!-- form -->
                    <form class="row needs-validation" style="font-size:0.85rem" novalidate="" id="redoScheduleForm">

                        <div class="form-group row col-md-12 mb-3">
                            <label for="" class="col-form-label text-start col-md-5 col-sm-12">Select Vehicle
                                <span class="text-primary">*</span>
                            </label>
                            <div class="col-md-7 col-sm-12">
                                <select class="select-multiple nrSelectBox" aria-label="Select Vehicle"
                                    multiple="multiple" required id="sltNrVehicle" name="veh_id[]"
                                    placeholder="Select Vehicle">
                                </select>
                            </div>
                        </div>


                        <div class="form-group row col-md-12 mb-3">
                            <label for="rsTime" class="col-md-5 col-sm-12 col-form-label text-start"> Schedule Time
                                <span class="text-primary">*</span>
                            </label>
                            <div class="col-md-7 col-sm-12">
                                <input type="datetime-local" id="rsTime" class="p-2 form-control form-inputs"
                                    required>
                            </div>
                        </div>

                        <div class="form-group row col-md-12 mb-3">
                            <label for="rscoords" class="col-md-5 col-sm-12 col-form-label text-start"> Schedule Time
                                <span class="text-primary">*</span>
                            </label>
                            <div class="col-md-7 col-sm-12">
                                <input type="text" id="rscoords" class="p-2 form-control form-inputs" placeholder="Latitude, Longitude"
                                    required>
                            </div>
                        </div>

                        <div class="form-group row col-md-12 mb-3">
                            <label for="rslocation" class="col-md-5 col-sm-12 col-form-label text-start"> Location
                                <span class="text-primary">*</span>
                            </label>
                            <div class="col-md-7 col-sm-12">
                                <input type="text" id="rslocation" class="p-2 form-control form-inputs" placeholder="Enter Location"
                                    required>
                            </div>
                        </div>

                        <div class="form-group row col-md-12 mb-3">
                            <label for="rsCustName" class="col-md-5 col-sm-12 col-form-label text-start"> Customer Name
                                <span class="text-primary">*</span>
                            </label>
                            <div class="col-md-7 col-sm-12">
                                <input type="text" id="rsCustName" class="p-2 form-control form-inputs" placeholder="Enter Customer Name"
                                    required>
                            </div>
                        </div>
                        <div class="form-group row col-md-12 mb-3">
                            <label for="rsCustNo" class="col-md-5 col-sm-12 col-form-label text-start"> Contact No
                                <span class="text-primary">*</span>
                            </label>
                            <div class="col-md-7 col-sm-12">
                                <input type="text" id="rsCustNo" class="p-2 form-control form-inputs" placeholder="Enter Contact No"
                                    required>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <div class="d-flex">
                    <button type="button" class="btn btn-secondary" style="margin-right:0.5rem;"
                        data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn theme-button" id="saveRedoBtn">Save</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade modal-xl" id="zoneModalData" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="zoneModalDataLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="zoneModalDataLabel"><i
                        class="fa-solid fa-circle-nodes p-2"></i>Customize Geofence</h3>
                </h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="zoneModalDataClose">
                </button>
            </div>
            <div class="modal-body text-center">
                <div style='overflow-y:auto;width:100%'>
                    <table class="table table-responsive align-middle" id="allZoneModal" style="font-size: 12px;">
                        <thead>
                            <tr>
                                <th style="max-width: 50px !important;">S.No</th>
                                <th style="max-width: 100px !important">Action</th>
                                <th style="max-width: 300px !important">Zone Name</th>
                                <th style="max-width: 100px !important">Date Created</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn theme-button d-flex justify-start" id="addZoneBtn" onclick="handleAddZoneModal()"><i
                        class="fas fa-plus"></i></button>
            </div>
        </div>
    </div>
</div>


<!-- add new setting modal -->
<div class="modal fade" id="addZoneModal" style="background-color:rgba(0, 0, 0, 0.18)" data-bs-backdrop="static"
    data-bs-keyboard="false" tabindex="-1" aria-labelledby="addZoneModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color"><i class="fa-solid fa-circle-nodes p-2"
                        style="color:#007bff;"></i><span id="addZoneModalLabel">Customize Zone Modal</span></h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="addZoneModalClose">
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-3 justify-content-start">
                    <input type="hidden" id="custZoneId">
                    <div class="col-md-3">
                        <label for="" class="form-label text-start">Select Vehicle</label>
                        <div class="">
                            <select class="select-multiple custZoneVehicles" aria-label="Select Vehicle"
                                multiple="multiple" required id="custZoneVehicles" name="veh_id[]"
                                placeholder="Select Vehicle">
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label for="" class="form-label text-start">Zone Name</label>
                        <input type="text" id="custZoneName" class="p-2 form-control form-inputs"
                            placeholder="Enter Zone Name">
                    </div>
                    <!-- <div class="col-md-3">
                        <label for="custlatlong" class="form-label text-start">Lat / Long</label>
                        <input type="text" id="custlatlong" class="p-2 form-control form-inputs" placeholder="e.g. 37.7749,-122.4194">
                        </div>
                        <div class="col-md-3">
                        <label for="custRadius" class="form-label text-start">Radius (in meters)</label>
                        <input type="number" id="custRadius" class="p-2 form-control form-inputs" value="100" placeholder="Enter Radius">
                    </div> -->

                    <div class="col-md-5">
                        <div class='position-relative'>
                            <label for="custlatlong" class="form-label text-start">Search Location</label>
                            <input type="text" id="searchLocation" class="p-2 form-control form-inputs" placeholder="Search Location">
                            <!-- suggestions dropdown -->
                            <ul id="suggestionList" class="list-group position-absolute w-100" style="z-index:1000; max-height:400px; overflow-y:auto; display:none;"></ul>

                            <input type="text" id="custlatlong" class="p-2 form-control form-inputs mt-2 d-none" placeholder="Lat, Long">
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label for="custRadius" class="form-label text-start">Radius (in meters)</label>
                        <input type="number" id="custRadius" class="p-2 form-control form-inputs" value="100" placeholder="Enter Radius">
                    </div>


                </div>
                <div class="row">
                    <div id="zonemap" style="width: 100%;height: 600px;"></div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="d-flex">
                    <!-- <button type="button" class="btn btn-secondary" style="margin-right:0.5rem;"
                        data-bs-dismiss="modal" onclick="resetCustZoneForm('close')">Close</button> -->
                    <button type="button" class="btn btn-secondary" onclick="resetCustZoneForm('reset')" style="margin-right:0.5rem;">Reset</button>
                    <button type="button" class="btn theme-button" onclick="submitZoneForm()" id="submitZoneForm">Save</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- pre information modal -->
<div class="modal fade modal-xl" id="preInfoModal" data-bs-backdrop="static" data-bs-keyboard="false"
    style="font-size: 12px;" tabindex="-1" aria-labelledby="preInfoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="preInfoModalLabel"> <i class="fa-solid fa-circle-info"
                        style="color:#007bff;"></i>
                    Pre-Information</h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="preInfoModalLabelClose">
                </button>
            </div>
            <div class="modal-body text-center">
                <div>
                    <div class="col-md-5 col-sm-7">
                        <input type="text" id="searchInput" class="p-2 form-control form-inputs"
                            placeholder="Search vehicle no." onkeydown="searchVehicle()">
                    </div>
                    <div class="scrollbar" id="style-7" style="width: 95%;">
                        <div class="force-overflow" id="preInformationRow">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn theme-button d-flex juftify-end align-items-center bold"
                    style="font-size: 12px;" id="activatePreInfoBtn"><i class="fas fa-plus me-1"></i>Activate
                    Pre-Information</button>
            </div>
        </div>
    </div>
</div>
<!-- activate pre-information modal -->
<div class="modal fade" id="activatePreInfoModal" style="background-color:rgba(0, 0, 0, 0.18)" data-bs-backdrop="static"
    data-bs-keyboard="false" tabindex="-1" aria-labelledby="activatePreInfoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="activatePreInfoModalLabel"> <i
                        class="fa-solid fa-circle-info" style="color:#007bff;"></i>
                    Activate Pre-Information</h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="activatePreInfoModalClose">
                </button>
            </div>
            <div class="modal-body">
                <!-- form -->
                <form class="needs-validation" style="font-size:0.85rem" novalidate="" id="activatePreInfoForm">
                    <div class="form-group mb-3">
                        <label for="" class="mb-2">Select Vehicle
                            <span class="text-primary">*</span>
                        </label>
                        <div>
                            <select class="form-control form-select" aria-label="Select Vehicle" required
                                id="preInfoVehId" name="" placeholder="Select Vehicle">
                                <option value="" selected disabled>Select Pre-info For</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="" class="mb-2">Pre-Information For
                            <span class="text-primary">*</span>
                        </label>
                        <select class="form-control form-select addEditSettingsInput" aria-label="Select preInfoFor"
                            required id="preInfoFor">
                            <option value="" selected disabled>Select Pre-info For</option>
                            <option class="selectPreInfoFor" value="1">Nago/City Exit
                                Information</option>
                            <option class="selectPreInfoFor" value="2">Vehicle's
                                Battery/Maintenance Work</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="" class="mb-2">Duration
                            <span class="text-primary">*</span>
                        </label>
                        <div>
                            <select class="form-control form-select addEditSettingsInput" aria-label="Select Duration"
                                required id="duration">
                                <option class="selectDuration" selected>Select Duration</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="" class="mb-2">Completion Time
                            <span class="text-primary">*</span>
                        </label>
                        <input type="text" id="completionTime" class="p-2 form-control form-inputs"
                            placeholder="Select or enter a date" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="" class="mb-2">Comments (Optional)
                        </label>
                        <div>
                            <textarea class="form-control" placeholder="Add comments" id="comments"
                                style="height: 100px"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <div class="d-flex">
                    <button type="button" class="btn btn-secondary" style="margin-right:0.5rem;"
                        data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn theme-button" id="savePreInfo"
                        onclick="handleSavePreInfo()">Save</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- fleet driver modal -->
<div class="modal fade modal-xl" style="background-color:rgba(0, 0, 0, 0.18)" id="fleetDriverModal"
    data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="fleetDriverModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl fleetDriverModal" style="max-width: 85vw;">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="fleetDriverModalLabel"><i
                        class="fa-solid fa-users-rays icon p-2"></i>Fleet Driver's</h3>
                </h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="fleetDriverModalClose">
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="fleetDriverTabs">
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="driver-link nav-link active" id="fleetDriverTab" data-bs-toggle="pill" onclick="getFleetDriverData()"
                                data-bs-target="#fleetDriver" type="button" role="tab" aria-controls="fleetDriver"
                                aria-selected="true"> <i class="fa-solid fa-users-rays"> </i>
                                Fleet Driver</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="driver-link nav-link" id="assignDriverTab" data-bs-toggle="pill" onclick="callAssignDriverApi()"
                                data-bs-target="#assignDriver" type="button" role="tab" aria-controls="assignDriver"
                                aria-selected="false"> <i class="fa-solid fa-paste"></i>
                                Assign Driver</button>
                        </li>
                    </ul>
                </div>
                <div class="tab-content" id="fleetTabContent">
                    <div class="tab-pane fade show active" id="fleetDriver" role="tabpanel"
                        aria-labelledby="fleetDriverTab" tabindex="0">
                        <div style='overflow-y:auto;width:100%'>
                            <table class="table table-responsive align-middle" id="fleetDriverTable"
                                style="font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Actions</th>
                                        <th>Driver Image</th>
                                        <th>Driver Name</th>
                                        <th>Vehicle</th>
                                        <th>Contact</th>
                                        <th>CNIC</th>
                                        <th>City</th>
                                        <th>Email</th>
                                        <th>Lisence No</th>
                                        <th>Lisence Expire</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <?php include 'miniLoader.php' ?>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn theme-button d-flex justify-start" id="addFleetDriverBtn"><i
                                class="fas fa-plus"></i></button>
                    </div>
                    <div class="tab-pane fade" id="assignDriver" role="tabpanel" aria-labelledby="assignDriverTab"
                        tabindex="0">
                        <div style='overflow-y:auto;width:100%'>
                            <table class="table table-responsive align-middle" id="assignDriverTable">
                                <thead>
                                    <tr>
                                        <th>S.NO</th>
                                        <th>Actions</th>
                                        <th>Employee Code</th>
                                        <th>Staff Name</th>
                                        <th>Department</th>
                                        <th>Job Opening</th>
                                        <th>Job Close</th>
                                        <th>Pickup Point</th>
                                        <th>Destination</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <?php include 'miniLoader.php' ?>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn theme-button d-flex justify-start" id="assignDriverBtn"
                            onclick="handlefeedbacklink()">Employee
                            Requested Link</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- add edit fleet driver modal -->
<div class="modal fade" id="addEditFleetDriverModal" style="background-color:rgb(22 22 22 / 65%)"
    data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addEditFleetDriverModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color"><i class="fa-solid fa-users-rays p-2"></i><span
                        id="addEditFleetDriverModalLabel"></span></h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="addEditFleetDriverModalClose">
                </button>
            </div>
            <div class="modal-body">
                <div class="row text-left">
                    <div class="col-md-5 col-sm-12 text-center" style="line-height: 3.5;">
                        <div class="rounded-circle">
                            <label for="fileInput" class="d-block">
                                <img src="https://cdn.pixabay.com/photo/2023/02/18/11/00/icon-7797704_640.png"
                                    id="preview" style="width: 180px; height: 180px;" class="driverImage"
                                    class="profile-pic" alt="Profile Picture"
                                    onerror="this.onerror=null; this.src='https://cdn.pixabay.com/photo/2023/02/18/11/00/icon-7797704_640.png';">
                            </label>
                        </div>
                        <input type="file" id="fileInput" name="picture" class="d-none" accept="image/*">
                        <button type="button" class="btn btn-secondary" id="uploadBtn">Upload</button>
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <!-- form -->
                        <form class="needs-validation" style="font-size:0.85rem" id="addEditFleetDriverForm">
                            <input type="hidden" name="" id="fleetDriverId">
                            <div class="form-group mb-1">
                                <label for="" class="col-form-label text-start">Driver Name
                                    <span class="text-primary">*</span>
                                </label>
                                <div>
                                    <input type="text" id="driverName" class="p-2 form-control form-inputs"
                                        placeholder="Enter Driver Name" required>
                                </div>
                            </div>
                            <div class="form-group mb-1">
                                <label for="" class="col-form-label text-start">Vehicle Number
                                    <span class="text-primary">*</span>
                                </label>
                                <div>
                                    <select class="form-control form-select" aria-label="Select Vehicle" required
                                        id="vehicleNo" name="vehicleNo" placeholder="Select Vehicle">
                                        <option value="" selected disabled>Select Vehicle</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group mb-1">
                                <label for="" class="col-form-label text-start">Contact
                                    <span class="text-primary">*</span>
                                </label>
                                <div>
                                    <input type="text" class="form-control" id="contact" name="contact"
                                        data-inputmask="'mask': '0399-9999999'" placeholder="____-_______"
                                        aria-label="Mobile Number" aria-describedby="Mobile Number" maxlength="12"
                                        required>
                                </div>
                            </div>
                            <div class="form-group mb-1">
                                <label for="" class="col-form-label text-start">City
                                    <span class="text-primary">*</span>
                                </label>
                                <div>
                                    <input type="text" id="city" class="p-2 form-control form-inputs"
                                        placeholder="Enter City" required>
                                </div>
                            </div>
                            <div class="form-group mb-1">
                                <label for="" class="col-form-label text-start">CNIC
                                    <span class="text-primary">*</span>
                                </label>
                                <div>
                                    <input type="text" data-inputmask="'mask': '99999-9999999-9'"
                                        placeholder="_____-_______-_" class="form-control" id="cnic" aria-label="cnic"
                                        maxlength="15" required>
                                </div>
                            </div>
                            <div class="form-group mb-1">
                                <label for="" class="col-form-label text-start">Email
                                    <span class="text-primary">*</span>
                                </label>
                                <div>
                                    <input type="text" id="email" class="p-2 form-control form-inputs"
                                        placeholder="Enter Email"
                                        pattern="^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$" required>
                                </div>
                            </div>
                            <div class="form-group mb-1">
                                <label for="" class="col-form-label text-start">License Expire Time
                                    <span class="text-primary">*</span>
                                </label>
                                <div>
                                    <input type="date" id="licenseExpireTime" class="p-2 form-control form-inputs"
                                        placeholder="Enter Username" required>
                                </div>
                            </div>
                            <div class="form-group mb-1">
                                <label for="" class="col-form-label text-start">License No
                                    <span class="text-primary">*</span>
                                </label>
                                <div>
                                    <input type="text" id="licenseNo" class="p-2 form-control form-inputs"
                                        placeholder="Enter License No" required>
                                </div>
                            </div>

                            <div class="form-group mb-1" id="statusdis">
                                <label for="" class="col-form-label text-start">Status
                                    <span class="text-primary">*</span>
                                </label>
                                <div>
                                    <select id="statusname" name="status" class="form-control" required>
                                        <option value=1>Active</option>
                                        <option value=0>Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="saveDriverBtnContainer">
                                <button type="submit" class="btn theme-button" id="saveDriverBtn">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- <div class="modal-footer">
                <div class="d-flex">
                    <button type="submit" class="btn theme-button" id="saveDriverBtn">Save</button>
                </div>
            </div> -->
        </div>
    </div>
</div>

<!-- view fleet driver details modal -->
<div class="modal fade modal-lg" id="viewFleetDriverModal" style="background-color:rgba(0, 0, 0, 0.18)"
    data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="viewFleetDriverModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content main-card bg-color" style="width: 82.938em;">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="viewFleetDriverModalLabel">View Details</h3>
                </h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="viewFleetDriverModalClose">
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <input type="hidden" id="driverDetailsId">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="col-form-label text-start">Employee Code</label>
                            <input type="text" class="form-control" id="employeeCode" disabled>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-form-label text-start">Department</label>
                            <input type="text" class="form-control" id="dept" disabled>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-form-label text-start">Pickup Point</label>
                            <input type="text" class="form-control" id="pickupPoint" disabled>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-form-label text-start">Email</label>
                            <input type="text" class="form-control" id="driverEmail" disabled>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-form-label text-start">Status</label>
                            <input type="text" class="form-control" id="status" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="col-form-label text-start">Staff Name</label>
                            <input type="text" class="form-control" id="staffName" disabled>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-form-label text-start">Jop Open Time</label>
                            <input type="text" class="form-control" id="jobOpenTime" disabled>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-form-label text-start">Destination</label>
                            <input type="text" class="form-control" id="destination" disabled>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-form-label text-start">Registration</label>
                            <input type="text" class="form-control" id="registration" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="col-form-label text-start">Contact</label>
                            <input type="text" class="form-control" id="contactNo" disabled>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-form-label text-start">Job Close Time</label>
                            <input type="text" class="form-control" id="jobCloseTime" disabled>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-form-label text-start">Accompany No of Persons</label>
                            <input type="text" class="form-control" id="accNoOfPersons" disabled>
                        </div>
                        <div class="form-group">
                            <label for="" class="col-form-label text-start">Driver Name</label>
                            <input type="text" class="form-control" id="viewDriverName" disabled>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer text-end">
                <button type="button" id="acceptDriverBtn" onclick="openAcceptModal()"
                    class="btn btn-outline-success">Accept</button>
                <button type="button" id="rejectDriverBtn" class="btn btn-outline-danger"
                    onclick="showModal('rejectJobModal')">Reject</button>
                <button type="button" id="completeDriverBtn" class="btn btn-outline-primary"
                    onclick="completeJobHandler()">Complete</button>
            </div>
        </div>
    </div>
</div>

<!-- assigned job modal -->
<div class="modal fade modal" id="assignedJobModal" style="background-color:rgba(0, 0, 0, 0.18)"
    data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="assignedJobModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal">
        <div class="modal-content main-card bg-color" style="width: 82.938em;">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="assignedJobModalLabel">Assigned Job</h3>
                </h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="assignedJobModalClose" onclick="hideModal('assignedJobModalfleetDriverTab')">
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <input type="hidden" id="assignJobId">
                    <div class="form-group mb-1">
                        <label for="" class="col-form-label text-start">Driver Name
                        </label>
                        <div>
                            <select class="form-control form-select" aria-label="Select Driver" required
                                id="selectDriverName" name="selectDriverName" onchange="getVehicleByDriverId()"
                                placeholder="Select Driver">
                                <option value="" selected disabled>Select Driver</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-1">
                        <label for="" class="col-form-label text-start">Vehicle Number
                        </label>
                        <input type="text" class="form-control" id="driverVehicleReg" disabled>
                        <input type="hidden" id="driverVehicleNo">
                    </div>
                    <div class="form-group mb-1">
                        <label for="" class="col-form-label text-start">Employee Code
                        </label>
                        <input type="text" class="form-control" id="driverEmpCode" disabled>
                    </div>
                    <div class="form-group mb-1">
                        <label for="" class="col-form-label text-start">Employee Name
                        </label>
                        <input type="text" class="form-control" id="driverEmpName" disabled>
                    </div>
                </div>
            </div>
            <div class="modal-footer text-end">
                <button type="button" id="acceptedDriverBtn" onclick="acceptDriverHandler()"
                    class="btn theme-button">Accepted</button>
            </div>
        </div>
    </div>
</div>

<!-- reject job modal -->
<div class="modal fade modal" id="rejectJobModal" style="background-color:rgba(0, 0, 0, 0.18)" data-bs-backdrop="static"
    data-bs-keyboard="false" tabindex="-1" aria-labelledby="rejectJobModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal">
        <div class="modal-content main-card bg-color" style="width: 82.938em;">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="rejectJobModalLabel">Provide Comments to Reject</h3>
                </h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    onclick="hideModal('rejectJobModal')" id="rejectJobModalClose">
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="" class="col-form-label text-start">Comments</label>
                    <div>
                        <textarea class="form-control" id="rejectComments" placeholder="Enter your comments here..."
                            style="height: 90px"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer text-end">
                <button type="button" id="resetBtn" onclick="resetDriverHandler()"
                    class="btn btn-secondary">Reset</button>
                <button type="button" id="rejectBtn" onclick="rejectDriverHandler()"
                    class="btn btn-danger">Reject</button>
            </div>
        </div>
    </div>
</div>
<!-- schedule maintenance modal -->
<div class="modal fade" id="scheduleMaintenanceModal" style="background-color:rgba(0, 0, 0, 0.18)"
    data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="scheduleMaintenanceModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="scheduleMaintenanceModalLabel"><i
                        class="fa-solid fa-calendar-days pe-1"></i>Schedule Maintenance
                </h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="scheduleMaintenanceModalClose" onclick='schMaintenanceReset()'>
                </button>
            </div>
            <div class="modal-body">
                <!-- form -->
                <form class="needs-validation" style="font-size:0.85rem" novalidate="" id="scheduleMaintenanceForm">
                    <div class="form-group mb-3">
                        <label for="" class="mb-2">Vehicle
                        </label>
                        <select class="form-control" multiple="multiple" id="scheduleMaintenanceVehId" name=""
                            placeholder="Select Vehicle">
                            <!-- <option value="" selected disabled>Select All</option> -->
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="" class="mb-2">Service Type
                        </label>
                        <div>
                            <select class="form-control form-select" aria-label="Service Type" required
                                id="scheduleMaintenanceservType" name="" placeholder="Service Type"
                                onchange="handleService()">
                                <option value="" selected disabled>Select Service Type</option>
                            </select>
                            <script>
                            </script>
                        </div>
                    </div>
                    <div class="form-group mb-3 d-none" id="schMainOtherServiceContainer">
                        <label for="" class="mb-2">Other Service
                        </label>
                        <div>
                            <input type="text" id="schMainOtherService" class="p-2 form-control form-inputs">
                        </div>
                    </div>
                    <div class="form-group mb-3" id="schMainDurationFormGroup">
                        <label for="" class="mb-2">Duration
                        </label>
                        <div>
                            <select class="form-control form-select" aria-label="Select Duration" required
                                id="scheduleMaintenanceDuration">
                                <option class="selectScheduleMaintenanceDuration" selected>Select Duration</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="" class="mb-2">Enter Specific Date
                        </label>
                        <input type="text" id="scheduleMaintenanceDate" class="p-2 form-control form-inputs"
                            placeholder="mm/dd/yyyy" required>
                    </div>
                    <div class="form-group mb-3">
                        <input type="range" style="width: 100%; padding: 15px 0" value="0" min="0" max="50000"
                            step="5000" id="customRange" required="true"
                            oninput="updateLabel(this.value, 'rangeLabel')">
                        <label for="customRange" class="form-label" id="rangeLabel">Km: <span
                                class="rangeLabel">0</span></label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <div class="d-flex">
                    <button type="button" class="btn btn-secondary" style="margin-right:0.5rem;"
                        onclick="schMaintenanceReset()">Reset</button>
                    <button type="submit" class="btn theme-button" id="saveScheduleMaintenance"
                        onclick="handlesaveScheduleMaintenance()">Save</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- edit schedule maintenance modal -->
<div class="modal fade" id="editScheduleMaintenanceModal" style="background-color:rgba(0, 0, 0, 0.18)"
    data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="editScheduleMaintenanceModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="editScheduleMaintenanceModalLabel"><i
                        class="fa-solid fa-calendar-days pe-1"></i>Edit Schedule Maintenance
                </h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="editScheduleMaintenanceModalClose">
                </button>
            </div>
            <div class="modal-body">
                <!-- form -->
                <form class="needs-validation" style="font-size:0.85rem" novalidate="" id="editScheduleMaintenanceForm">
                    <input type="hidden" id="editSchMainVehicleId">
                    <input type="hidden" id="editSchMainServTypeId">
                    <div class="form-group mb-3">
                        <label for="" class="mb-2">Vehicle
                        </label>
                        <div>
                            <input type="text" id="editSchMainVehicleReg" class="p-2 form-control form-inputs" disabled>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="" class="mb-2">Service Type
                        </label>
                        <div>
                            <input type="text" id="editSchMainServType" class="p-2 form-control form-inputs" disabled>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="" class="mb-2">Date
                        </label>
                        <input type="text" id="editScheduleMaintenanceDate" class="p-2 form-control form-inputs"
                            placeholder="mm/dd/yyyy" required>
                    </div>
                    <div class="form-group mb-3">
                        <input type="range" style="width: 100%; padding: 15px 0" value="0" min="0" max="50000"
                            step="5000" id="editScheduleMaintenanceCustomRange" required="true"
                            oninput="updateLabel(this.value, 'editScheduleMaintenanceRangeLabel')">
                        <label for="editScheduleMaintenanceCustomRange" class="form-label">Km: <span
                                id="editScheduleMaintenanceRangeLabel"
                                class="editScheduleMaintenanceRangeLabel">0</span></label>
                    </div>
                    <div class="form-group mb-3" id="invoiceAmountFormGroup">
                        <label for="" class="mb-2">Invoice Amount</label>
                        <input type="number" id="schMainInoviceAmount" class="form-control">
                    </div>
                    <div class="form-group mb-3" id="imageFormGroup">
                        <input type="file" id="schMainImage" accept="image/*,application/pdf">
                        <span id="schMainImageText"></span>
                    </div>
                    <div class="form-group mb-3" id="descFormGroup">
                        <label for="" class="mb-2">Description</label>
                        <div>
                            <textarea class="form-control" id="schMainDescription" placeholder="Enter description"
                                style="height: 90px"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <div class="d-flex">
                    <button type="submit" class="btn theme-button" onclick="updateSchMain()"
                        id="updateMainSchBtn">Save</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- schedule vehicle modal -->
<div class="modal fade modal-xl" id="scheduleVehicleModal" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="scheduleVehicleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="scheduleVehicleModalLabel"><i
                        class="fa-solid fa-car-on pe-1"></i>Schedule Vehicle</h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="scheduleVehicleModalClose">
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="row">
                    <div class="col-md-12  col-md-offset-2"></div>
                    <div style='overflow-y:auto;width:100%'>
                        <table class="table" id="scheduleVehicleTable" style="font-size: 12px;">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Vehicle#</th>
                                    <th>Maintenance Start</th>
                                    <th>Maintenance End</th>
                                    <th>Maintenance Type</th>
                                    <th>Mileages Set</th>
                                    <th>Limit % Used</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Maintenance Expense Modal -->
<!-- <div class="modal fade modal-xl" id="maintenanceExpenseModal" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="maintenanceExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="maintenanceExpenseModalLabel"><i
                        class="fa-solid fa-hand-holding-dollar pe-1"></i>Maintenance Expense</h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="maintenanceExpenseModalClose" onclick="hideModal('maintenanceExpenseModalClose')">
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="row">
                    <div class="col-md-12  col-md-offset-2"></div>
                    <table class="table" id="maintenanceExpenseTable" style="font-size: 12px;">
                        <thead>
                            <tr>
                                <th>Vehicle Reg</th>
                                <th>Service Type</th>
                                <th>Invoice Amount</th>
                                <th>Invoice Document</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div> -->

<!-- edit expense maintenance modal -->
<div class="modal fade modal" id="editMaintenanceModal" style="background-color:rgba(0, 0, 0, 0.18)"
    data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="editMaintenanceModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal">
        <div class="modal-content main-card bg-color" style="width: 82.938em;">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="editMaintenanceModalLabel">Edit Expense Maintenance</h3>
                </h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    onclick="hideModal('editMaintenanceModal')" id="editMaintenanceModalClose">
                </button>
            </div>
            <div class="modal-body">
                <form action="" id="editExpenseMaintenanceForm">
                    <input type="hidden" name="" id="expenseId">
                    <div class="form-group mb-1">
                        <label for="" class="col-form-label text-start">Invoice Amount</label>
                        <input type="number" id="expMainInoviceAmount" class="form-control" accept="image/*,application/pdf">
                    </div>
                    <div class="form-group mb-1">
                        <input type="file" id="expMainImage" accept="image/*,application/pdf">
                        <span id="expMainImageText"></span>
                    </div>
                    <div class="form-group mb-1">
                        <label for="" class="col-form-label text-start">Description</label>
                        <div>
                            <textarea class="form-control" id="expMainDescription" placeholder="Enter description"
                                style="height: 90px"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer text-end">
                <button type="button" id="updateExpMainBtn" onclick="updateExpMainHandler()"
                    class="btn theme-button">Update</button>
            </div>
        </div>
    </div>
</div>

<!-- Maintenance Vehicle Modal According to date -->
<div class="modal fade" id="dateModal" tabindex="-1" role="dialog" aria-labelledby="dateModalLabel"
    style="background-color:rgba(0, 0, 0, 0.18)">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-color">
            <div class="modal-header">
                <h4 class="modal-title text-color" id="dateModalLabel">
                    Maintenance vehicle For <span id="getClickDate"></span>
                </h4>
            </div>
            <div class="modal-body text-color">
                <div class="row">
                    <!-- <div class="col-md-12  col-md-offset-2"></div> -->
                    <div style='overflow-y:auto;width:100%'>
                        <table id="maintanancedatetable" style="font-size: 12px;">
                            <thead>
                                <tr>
                                    <th>VEH_REG</th>
                                    <th>Services Name</th>
                                    <th>Kilometer</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" data-bs-dismiss="modal" aria-label="Close" class="btn theme-button btn-color">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade modal-xl" style="background-color:rgba(0, 0, 0, 0.18)" id="costumizeReportModal"
    data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="costumizeReportModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl costumizeReportModal">
        <div class="modal-content main-card bg-color" style="width: 82.938em;">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="costumizeReportModalLabel"><i
                        class="fa-solid fa-file-pen icon p-2"></i>Reports</h3>
                </h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="costumizeReportModalClose">
                </button>
            </div>
            <div class="modal-body text-center">
                <div style='overflow-y:auto;width:100%'>
                    <table class="table table-responsive align-middle" id="scheduleReportTable" style="font-size: 12px;">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Report Name</th>
                                <th>Email</th>
                                <th>Daily</th>
                                <th>Weekly</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <!-- <div class="fleetDriverTabs">
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="driver-link nav-link active" id="customizeReportTab" data-bs-toggle="pill"
                                    data-bs-target="#fleetDriver" type="button" role="tab" aria-controls="fleetDriver"
                                    aria-selected="true"> <i class="fa-solid fa-file-pen"> </i>
                                    Reports</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="driver-link nav-link" id="generatedReportTab" data-bs-toggle="pill"
                                    data-bs-target="#generatedReport" type="button" role="tab"
                                    aria-controls="generatedReport" aria-selected="false"> <i
                                        class="fa-solid fa-rectangle-list"></i>
                                    Generated</button>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content" id="fleetTabContent">
                        <div class="tab-pane fade show active" id="customizeReport" role="tabpanel"
                            aria-labelledby="customizeReportTab" tabindex="0">

                            <button type="button" class="btn btn-primary d-flex justify-start" onclick="customizeReportModalHandler()"
                                id="customizeReportSaveBtn"><i class="fas fa-plus"></i></button>
                        </div>
                        <div class="tab-pane fade" id="generatedReport" role="tabpanel" aria-labelledby="generatedReportTab"
                            tabindex="0">

                        </div>
                    </div> -->
            </div>
            <div class="modal-footer customizeReportFooter">
                <button type="button" class="btn theme-button d-flex juftify-end align-items-center bold" onclick="customizeReportModalHandler()"
                    style="font-size: 12px;" id="customizeReportSaveBtn"><i class="fas fa-plus"></i></button>
            </div>
        </div>
    </div>
</div>

<!-- Customize Report Save Modal -->
<div class="modal fade" id="customizeReportSaveModal" style="background-color:rgba(0, 0, 0, 0.18)"
    data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="customizeReportSaveModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content main-card bg-color">

            <!-- Modal Header -->
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color">
                    <i class="fa-solid fa-file-pen p-2"></i>
                    <span id="customizeReportSaveModalLabel">Create Report</span>
                </h3>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="customizeReportSaveModalClose"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body text-color">
                <!-- Form Section -->
                <form class="needs-validation mb-3" style="font-size:0.85rem" novalidate id="customizeReportSaveForm">
                    <div class="row text-left" style="line-height: 3.5;">
                        <!-- Column 1 -->
                        <div class="col-md-3 col-sm-12">
                            <!-- Report Name -->
                            <div class="form-group mb-1">
                                <input type="hidden" name="" id="customizeReportId">
                                <label for="customizeReportSaveName">Report Name <span class="text-primary">*</span></label>
                                <input type="text" id="customizeReportSaveName" class="form-control form-inputs"
                                    placeholder="Enter report name" required>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <!-- Vehicle -->
                            <div class="form-group mb-1">
                                <label for="customizeReportSaveVehId">Vehicle</label>
                                <select class="select-multiple select-multiple-5 form-control"
                                    aria-label="Select Vehicle" multiple required
                                    id="customizeReportSaveVehId" name="customizeReportSaveVehId">
                                    <!-- Options go here -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <!-- Data Items -->
                            <div class="form-group mb-1">
                                <label for="customizeReportSaveDataItems">Data Items</label>
                                <select class="select-multiple select-multiple-6 form-control"
                                    aria-label="Select Data Items" multiple required
                                    id="customizeReportSaveDataItems" name="customizeReportSaveDataItems">
                                    <!-- Options go here -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-12 d-none" id="customizeReportIdleingFieldInputContainer">
                            <!-- idleingFieldInput -->
                            <div class="form-group mb-1">
                                <label for="customizeReportIdleingFieldInput">Enter Ideling Count <span class="text-primary">*</span></label>
                                <input type="number" class="form-control form-inputs" name="customizeReportIdleingFieldInput" id="customizeReportIdleingFieldInput" placeholder="Enter Ideling Count">
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-12 d-none" id="customizeReportOverSpeedContainer">
                            <!-- customizeReportOverSpeed -->
                            <div class="form-group mb-1">
                                <label for="customizeReportOverSpeed">Enter Overspeed value <span class="text-primary">*</span></label>
                                <input type="number" class="form-control form-inputs" name="customizeReportOverSpeed" id="customizeReportOverSpeed" placeholder="Enter Overspeed value">
                            </div>
                        </div>
                        <!-- <div class="col-md-3 col-sm-12"> -->
                        <!-- Duration -->
                        <!-- <div class="form-group mb-1">
                                <label for="customizeReportSaveDuration">Duration <span class="text-primary">*</span></label>
                                <select class="form-control form-select form-inputs" aria-label="Select Duration" required
                                    id="customizeReportSaveDuration" name="customizeReportSaveDuration">
                                    <option selected disabled>Select Duration</option>
                                </select>
                            </div> -->
                        <!-- </div> -->
                        <!-- <div class="col-md-3 col-sm-12"> -->
                        <!-- Date Range -->
                        <!-- <div class="form-group mb-1">
                                <label for="customizeReportSaveDaterange">Date Range <span class="text-primary">*</span></label>
                                <input type="text" id="customizeReportSaveDaterange" name="customizeReportSaveDaterange"
                                    autocomplete="off" class="form-control form-inputs" required placeholder="Select date range" />
                            </div> -->
                        <!-- </div> -->
                        <div class="col-md-3 col-sm-12">
                            <!-- Email -->
                            <div class="form-group mb-1">
                                <label for="customizeReportSaveEmail">Email <span class="text-primary">*</span></label>
                                <input type="email" id="customizeReportSaveEmail" name="customizeReportSaveEmail"
                                    class="form-control form-inputs"
                                    pattern="^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$"
                                    placeholder="Enter Email" required>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <!-- <div class="col-12"> -->
                            <!-- Schedule -->
                            <div class="form-group mb-1">
                                <label>Schedule <span class="text-primary">*</span></label>
                                <div class="ms-3 d-flex">
                                    <div class="form-check d-flex align-items-center">
                                        <input class="form-check-input" type="radio"
                                            id="customizeReportSaveDailyRadio" name="scheduleOption" value="daily">
                                        <label class="form-check-label p-1" for="customizeReportSaveDailyRadio">Daily</label>
                                    </div>
                                    <div class="form-check d-flex align-items-center mx-3">
                                        <input class="form-check-input" type="radio"
                                            id="customizeReportSaveWeeklyRadio" name="scheduleOption" value="weekly">
                                        <label class="form-check-label p-1" for="customizeReportSaveWeeklyRadio">Weekly</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <h5 class="text-center mb-3">Report Preview</h5>
                <div id="reportPreview" class="p-3 border rounded">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">

                        <!-- Left: Company Logo + Text -->

                        <!-- <div class="image-text">
      <span class="image animationcircle">
        <img class="theme-image"  alt="Logo">
      </span>


      <div class="text logo-text">
        <img class="theme-image" src="assets/img/logo/logo-2.png" data-light="assets/img/logo/logo-2.png"
          data-dark="assets/img/logo/logo-2-w.png" alt="Logo">
      </div>
    </div> -->
                        <div class="text-center p-2">
                            <img class="theme-image" src="assets/img/logo/logo.png" data-light="assets/img/logo/logo.png"
                                data-dark="assets/img/logo/logo-white.png" alt="Logo" height="50" class="me-2">
                            <div class="logo-text">
                                <img class="theme-image" src="assets/img/logo/logo-2.png" data-light="assets/img/logo/logo-2.png"
                                    data-dark="assets/img/logo/logo-2-w.png" alt="Report Logo" height="60">
                            </div>
                        </div>

                        <!-- Center: Report Info -->
                        <div class="report-text-container border-start " style='width: 70%;'>
                            <div class="border-bottom p-2">
                                Report Generated On <span id="previewGeneratedDate"></span>
                            </div>
                            <h5 class="fw-bold text-danger m-0 mt-1 p-2" id="previewReportName"></h5>
                        </div>

                        <!-- Right: Symbol Logo -->
                        <div class="d-flex align-items-center p-2">
                            <img class="theme-image" src="assets/img/logo/logo.png" data-light="assets/img/logo/logo.png"
                                data-dark="assets/img/logo/logo-white.png" alt="Report Logo" height="100">
                        </div>
                    </div>

                    <!-- Date Range -->
                    <p class="reportDateContainer">Report For: <strong id="previewDaterange"></strong></p>

                    <!-- Summary Cards -->
                    <div class="summary-card d-flex justify-content-between align-items-center">
                        <div class="summary-text-container">
                            <div class="summary-title">Total Vehicles</div>
                            <div class="summary-value" id="previewerVehicleCount">0</div>
                        </div>
                        <div class="summary-icon">
                            <i class="fa-solid fa-car-side"></i>
                        </div>
                    </div>
                    <table class="table mt-3" id="previewDataItemsTable" style="font-size: 12px;"></table>
                </div>
            </div>
            <!-- Modal Footer -->
            <div class="modal-footer">
                <div class="d-flex">
                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn theme-button me-2" id="saveCustomizeReportBtn"
                        onclick="handleSaveAndGenerateCustomizeReport('save')">Save</button>
                    <button type="submit" class="btn theme-button" id="generateCustomizeReportBtn"
                        onclick="handleSaveAndGenerateCustomizeReport('generate')">Generate</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade modal" id="fleetZoneModal" style="background-color:rgba(0, 0, 0, 0.18)"
    data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="fleetZoneModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal">
        <div class="modal-content main-card bg-color" style="width: 82.938em;">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="fleetZoneModalLabel">Plot Assigned</h3>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    onclick="fleetZoneFormReset()" id="fleetZoneModalClose">
                </button>
            </div>
            <div class="modal-body">
                <form id="fleetZoneForm">
                    <div class="form-group mb-1">
                        <label for="" class="col-form-label text-start">
                        </label>
                        <div class="d-flex">
                            <input type="date" id="fleetZoneDate" class="p-2 form-control form-inputs"
                                placeholder="Select date" required>
                            <!-- <button type="button" onclick="alert('clicked')">Fetch</button> -->

                            <button type="button" class="btn btn-primary" style="margin-left: 10px;"
                                id="fetchFleetZoneBtn" onclick="fetchFleetZoneHandler()">Fetch</button>
                        </div>
                    </div>
                    <div class="form-group mb-1">
                        <label for="" class="col-form-label text-start">Assign Plot
                        </label>
                        <!-- <select class="select-multiple select-multiple-6" aria-label="Select"
                            multiple="multiple" required id="fleetZoneSelect1" name="fleetZoneSelect1[]" placeholder="Select">
                        </select> -->
                        <div id="fleetZoneSelect1"></div>
                    </div>
                    <!-- <div class="form-group mb-1">
                        <label for="" class="col-form-label text-start">Unassign Plot
                        </label>
                        <select class="select-multiple select-multiple-6" aria-label="Select"
                            multiple="multiple" required id="fleetZoneSelect2" name="fleetZoneSelect2[]" placeholder="Select">
                        </select>
                    </div> -->
                </form>
            </div>
            <div class="modal-footer text-end">
                <button type="submit" id="fleetZoneSaveBtn" disabled='true' onclick="fleetZoneFormSubmitHandler()"
                    class="btn btn-primary">Save
                </button>
            </div>
        </div>
    </div>
</div>

<!-- reporting vehicle modal -->
<div class="modal fade modal-xl" id="reportingVehicleModal" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="reportingVehicleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color" id="reportingVehicleModalLabel"><i
                        class="fa-solid fa-car-on pe-1"></i><span>Fleet Reporting Summary</span></h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="reportingVehicleModalClose">
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="row">
                    <div class="col-md-12  col-md-offset-2"></div>
                    <div style='overflow-y:auto;width:100%'>
                        <table class="table" id="reportingVehicleTable" style="font-size: 12px;">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Vehicle</th>
                                    <th>Engine</th>
                                    <th>Chasis</th>
                                    <th>Last Reporting Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- fleet gauge modal -->
<div class="modal fade modal-xl" id="fleetGaugeModal" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="fleetGaugeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content main-card bg-color">
            <div class="modal-header">
                <h3 class="modal-title fs-5 text-color"><i
                        class="fa-solid fa-car-on pe-1"></i><span id="fleetGaugeModalLabel"></span></h3>
                </button>
                <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                    id="fleetGaugeModalClose">
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="row">
                    <div class="col-md-12  col-md-offset-2"></div>
                    <div style='overflow-y:auto;width:100%'>
                        <table class="table" id="fleetGaugeTable" style="font-size: 12px;">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Vehicle</th>
                                    <th>Engine</th>
                                    <th>Chasis</th>
                                    <th>Ignition</th>
                                    <th>Speed</th>
                                    <th>GPS Time</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="username" value="test">

<script defer src="https://fastly.jsdelivr.net/npm/echarts@5/dist/echarts.min.js"></script>

<script>
    // const schMainModal = document.getElementById('scheduleMaintenanceModal');
    //     schMainModal.addEventListener('shown.bs.modal', event => {
    //         getVehiclesAndServices();
    //     });
    //     const myModalEl = document.getElementById('scheduleVehicleModal');
    //     myModalEl.addEventListener('shown.bs.modal', event => {
    //         createScheduleVehicleTable();
    //     });
    //     // const maintenanceExpenseModal = document.getElementById('maintenanceExpenseModal');
    //     // maintenanceExpenseModal.addEventListener('shown.bs.modal', event => {
    //     //     createMaintenanceExpenseTable()
    //     // })
    //     $('#preInfoModal').on('shown.bs.modal', function() {
    //         populatePreInfoCard();
    //     });
    //     //show activatePreInfo modal
    //     $('#activatePreInfoBtn').on('click', function() {
    //         // console.log('working');
    //         $('activatePreInfoForm').trigger('reset');
    //         clearSelectedValues('select-multiple');
    //         showModal('activatePreInfoModal');
    //         populateVehicles('preInfoVehId');
    //         handlePreInfoDuration();
    //     })
    //     $('#fleetDriverModal').on('shown.bs.modal', function() {
    //         createFleetDriverTable()
    //     });
    //     //show modals scripts
    //     //show add edit fleet driver modal
    //     $('#addFleetDriverBtn').on('click', function() {
    //         $('#addEditFleetDriverForm')[0].reset();
    //         $('#addEditFleetDriverModalLabel').text('Add Driver');
    //         showModal('addEditFleetDriverModal');
    //         populateVehicles('vehicleNo');
    //     });
    //     $('#fleetDriverModal').on('shown.bs.modal', function() {
    //         // document.addEventListener('DOMContentLoaded', () => {
    //         createAssignDriverTable()
    //     })
    //     $('#alarmModal').on('shown.bs.modal', function() {
    //         createAlarmTable()
    //     })
    //     //show add settings modal
    //     $('#addSettingBtn').on('click', function() {
    //         $('#addEditSettingsModalLabel').text('Add Group');
    //         // $('#addEditSettingsForm')[0].reset();
    //         $('#addEditSettingsForm').trigger('reset');
    //         clearSelectedValues('select-multiple');
    //         showModal('addEditSettingsModal');
    //         populateVehicles('veh_id');
    //         generateGroupLimit();
    //     })
    //     $(document).on('click', '.editSettingBtn', function() {
    //         console.log('edit setting button clicked');
    //         clearSelectedValues('select-multiple');
    //         populateVehicles('veh_id');
    //         generateGroupLimit();
    //     });

    //     $('#saveSettingBtn').on('click', function() {
    //         document.getElementById('saveSettingBtn').disabled = true;
    //         handleGroupAssign();
    //     });

    const schMainModal = document.getElementById('scheduleMaintenanceModal');
    schMainModal.addEventListener('shown.bs.modal', () => {
        getVehiclesAndServices();
    });

    const myModalEl = document.getElementById('scheduleVehicleModal');
    myModalEl.addEventListener('shown.bs.modal', () => {
        createScheduleVehicleTable();
    });

    // const maintenanceExpenseModal = document.getElementById('maintenanceExpenseModal');
    // maintenanceExpenseModal.addEventListener('shown.bs.modal', () => {
    //     createMaintenanceExpenseTable()
    // });

    const preInfoModal = document.getElementById('preInfoModal');
    preInfoModal.addEventListener('shown.bs.modal', () => {
        populatePreInfoCard();
    });

    // show activatePreInfo modal
    const activatePreInfoBtn = document.getElementById('activatePreInfoBtn');
    activatePreInfoBtn.addEventListener('click', () => {
        document.getElementById('activatePreInfoForm').reset();
        clearSelectedValues('select-multiple');
        showModal('activatePreInfoModal');
        populateVehicles('preInfoVehId');
        handlePreInfoDuration();
    });

    const fleetDriverModal = document.getElementById('fleetDriverModal');
    fleetDriverModal.addEventListener('shown.bs.modal', () => {
        createFleetDriverTable();
    });

    // show add/edit fleet driver modal
    const addFleetDriverBtn = document.getElementById('addFleetDriverBtn');
    addFleetDriverBtn.addEventListener('click', () => {
        document.getElementById('addEditFleetDriverForm').reset();
        document.getElementById('addEditFleetDriverModalLabel').textContent = 'Add Driver';
        document.getElementById("statusdis").style.display = 'none';

        showModal('addEditFleetDriverModal');
        populateVehicles('vehicleNo');
    });

    fleetDriverModal.addEventListener('shown.bs.modal', () => {
        createAssignDriverTable();
    });

    const alarmModal = document.getElementById('alarmModal');
    alarmModal.addEventListener('shown.bs.modal', () => {
        createAlarmTable();
    });

    // show add settings modal
    const addSettingBtn = document.getElementById('addSettingBtn');
    addSettingBtn.addEventListener('click', () => {
        document.getElementById('addEditSettingsModalLabel').textContent = 'Add Group';
        document.getElementById('addEditSettingsForm').reset();
        clearSelectedValues('select-multiple');
        showModal('addEditSettingsModal');
        populateVehicles('veh_id');
        generateGroupLimit();
    });



    // delegated event for editSettingBtn
    document.addEventListener('click', (event) => {
        if (event.target.classList.contains('editSettingBtn')) {
            console.log('edit setting button clicked');
            clearSelectedValues('select-multiple');
            populateVehicles('veh_id');
            generateGroupLimit();
        }
    });

    const saveSettingBtn = document.getElementById('saveSettingBtn');
    saveSettingBtn.addEventListener('click', () => {
        saveSettingBtn.disabled = true;
        handleGroupAssign();
    });

    var myChart;
    var option = {
        series: [{
            type: 'gauge',
            max: 180,
            progress: {
                show: true,
                width: 10,
                itemStyle: {
                    color: getComputedStyle(document.documentElement).getPropertyValue('--primary-color').trim() // Change progress bar color
                }
            },
            axisLine: {
                lineStyle: {
                    width: 10,

                },
            },
            axisTick: {
                show: false,
            },
            splitLine: {
                length: 10,
                lineStyle: {
                    width: 2,
                    color: '#979797',
                },
            },
            axisLabel: {
                distance: 25,
                color: '#979797',
                fontSize: 18,
            },
            pointer: {
                length: '50%', // Adjust needle length
                width: 6, // Needle width
                itemStyle: {
                    color: '#0066b3' // Change needle color (Red in this case)
                }
            },
            anchor: {
                show: true,
                showAbove: true,
                size: 20,

                itemStyle: {
                    borderWidth: 10,
                    color: '#fff', // Center circle (needle pivot) color (Blue in this case)
                    // borderWidth: 5,
                    borderColor: '#0066b3'
                },
            },
            title: {
                show: false,
            },
            detail: {
                valueAnimation: true,
                fontSize: 48,
                color: '#979797',
                offsetCenter: [0, '70%'],
            },
            data: [{
                value: 0,
            }, ],
        }, ],
    };

    function initializeChart() {
        var dom = document.getElementById('chart-container');
        myChart = echarts.init(dom, null, {
            renderer: 'canvas',
            useDirtyRect: false,
        });
        myChart.setOption(option);
    }


    document.getElementById('addEditFleetDriverForm').addEventListener('submit', function(e) {
        e.preventDefault();
        addEditFleetDriver();
    });

    let fleetZoneData;
    let isFleetZoneDataLoad = true;

    function fleetZoneModalHandler() {
        if (isFleetZoneDataLoad) {
            getFleetZoneData();
            isFleetZoneDataLoad = false
        }
        showModal("fleetZoneModal");
        let today = new Date().toISOString().split("T")[0];
        document.getElementById("fleetZoneDate").setAttribute("min", today);
    }

    function handleMiniLoader2(displayProp) {
        document.getElementById('miniLoaderId').style.display = displayProp;
    }

    function getFleetZoneData() {
        handleLoader('flex')
        setTimeout(() => {
            makeAjaxRequest({
                url: API_URLS.ZONE_WATER_BOWZER_ALL,
                successCallback: (resp) => {
                    if (resp) {
                        fleetZoneData = resp.results;
                        populateZoneSelect('fleetZoneSelect1');
                    }
                    handleLoader('none')
                    // document.getElementById("miniLoaderId").style.display = 'none';
                }
            });
        }, 10);
    }

    function populateZoneSelect(fieldId) {
        let options = [];

        fleetZoneData.forEach((item, index) => {
            options.push({
                label: `${index + 1} - ${item.Name}`,
                value: item.Name
            });
        });

        let el = document.querySelector(`#${fieldId}`);
        if (el.virtualSelect) {
            el.virtualSelect.setOptions(options);
            return;
        }
        if (fieldId) {
            VirtualSelect.init({
                ele: `#${fieldId}`,
                options: options,
                multiple: true,
                search: true,
                searchPlaceholderText: 'Search...',
                placeholder: 'Select',
                maxWidth: '100%',
                dropboxWidth: '100%'
            });
        }
    }
    document.getElementById('fleetZoneDate').addEventListener('change', function() {
        document.getElementById('fleetZoneSaveBtn').disabled = true;
    });

    function fetchFleetZoneHandler() {
        const selectedDate = document.getElementById('fleetZoneDate').value;
        if (!selectedDate) {
            showNotification('error', 'Please select date');
            return;
        }
        handleLoader('flex')
        makeAjaxRequest({
            url: API_URLS.GET_REVENUE_WATER_BOWZER + `?date=${selectedDate}`,
            successCallback: (resp) => {
                const vs = document.querySelector('#fleetZoneSelect1');
                handleLoader('none');
                document.getElementById('fleetZoneSaveBtn').disabled = false;
                if (resp && resp.results.length > 0) {
                    showNotification('success', 'Plot data fetched successfully!');
                    let assignedZones = resp.results[0].revenueid
                        .split(',');
                    const assignedZone = assignedZones.map(zoneId =>
                        fleetZoneData.find(item => item.Name == zoneId)?.Name
                    );
                    if (vs) {
                        vs.setValue(assignedZone);
                    } else {
                        console.error("VirtualSelect NOT initialized!");
                    }
                } else {
                    showNotification('success', 'No data found!')
                    vs.setValue([]);
                }
            }
        });
    }

    function fleetZoneFormReset() {
        hideModal('fleetZoneModal');
        document.getElementById('fleetZoneSaveBtn').disabled = true;
        $('#fleetZoneForm')[0].reset();
    }


    function fleetZoneFormSubmitHandler() {
        const fleetZoneSaveBtn = $("#fleetZoneSaveBtn");
        fleetZoneSaveBtn.prop('disabled', true);
        const vs = document.querySelector('#fleetZoneSelect1');
        const selectedDate = document.getElementById('fleetZoneDate').value;
        const selectedZones = vs.value;
        if (!selectedDate || !selectedZones || selectedZones.length === 0) {
            showNotification('error', 'Please select date and at least one zone');
            fleetZoneSaveBtn.prop('disabled', false);
            return;
        }
        const selectedZoneIds = selectedZones.map(zoneName => {
            const zone = fleetZoneData.find(item => item.Name === zoneName);
            return zone ? zone.Name : null;
        }).filter(id => id !== null);
        console.log(selectedZones, 'selectedZones', selectedZoneIds, 'selectedZoneIds', selectedDate, 'selectedDate');
        // const payload = {
        //     date: selectedDate,
        //     revenueid: selectedZoneIds.join(',')
        // };
        const payload = {
            date: selectedDate,
            revenueid: selectedZoneIds.join(',')
        };

        const queryString = `?date=${encodeURIComponent(payload.date)}&revenueid=${encodeURIComponent(payload.revenueid)}`;

        handleLoader('flex')
        makeAjaxRequest({
            url: API_URLS.INSERT_ZONE_WATER_BOWZER + queryString,
            method: 'Get',
            successCallback: (resp) => {
                if (resp && resp.status) {
                    showNotification('success', 'Fleet Zone data saved successfully!');
                    hideModal('fleetZoneModal');
                    fleetZoneSaveBtn.prop('disabled', false);
                    $('#fleetZoneForm')[0].reset();
                    handleLoader('none')
                } else {
                    showNotification('error', 'Something went wrong!');
                    fleetZoneSaveBtn.prop('disabled', false);
                }
            }
        });
    }

    function toggleNotificationSettingCheck(event, id) {
        const checkbox = document.getElementById(id);
        const parent = checkbox.closest('.notification-option');
        if (event.target !== checkbox) {
            checkbox.checked = !checkbox.checked;
        }
        if (checkbox.checked) {
            parent.classList.add('active');
        } else {
            parent.classList.remove('active');
        }
    }
</script>