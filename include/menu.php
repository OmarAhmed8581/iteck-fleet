<input id="menu__toggle" type="checkbox" />
<label class="menu__btn" for="menu__toggle">
  <span></span>
</label>
<nav class="sidebar close">
  <header>
    <div class="image-text">
      <span class="image animationcircle">
        <img class="theme-image" src="assets/img/logo/logo.png" data-light="assets/img/logo/logo.png"
          data-dark="assets/img/logo/logo-white.png" alt="Logo">
      </span>


      <div class="text logo-text">
        <img class="theme-image" src="assets/img/logo/logo-2.png" data-light="assets/img/logo/logo-2.png"
          data-dark="assets/img/logo/logo-2-w.png" alt="Logo">
      </div>
    </div>

    <i class='fa-solid fa-chevron-right toggle' style="font-size: 12px;"></i>
  </header>

  <div class="menu-bar">
    <div class="menu mt-4">
      <ul class="menu-links p-0" id="menuListContainer">
        <li class="nav-link menu-link active">
          <a href="./dashboard.php">
            <i class='fa-solid fa-house icon' title="Dashboard"></i>
            <span class="text nav-text">Dashboard</span>
          </a>
        </li>
        <li class="nav-link menu-link">
          <a href="./tracking.php">
            <i class='fa-solid fa-map-location icon' title="Tracking"></i>
            <span class="text nav-text">Tracking</span>
          </a>
        </li>

        <li class="nav-link menu-link" id="reports-tab">
          <a href="#" class="sub-link menuDropdown" id="reportDropdown" data-bs-toggle="collapse" data-bs-target="#reportsSubmenu"
            aria-expanded="false" aria-controls="reportsSubmenu">
            <span class="menu-icon">
              <i class='fa-solid fa-file-export icon' title="Reports"></i>
            </span>
            <div class="d-flex justify-content-between align-items-center w-100">
              <span class="text nav-text">Reports</span>
              <i class="fa-solid fa-chevron-down toggle-icon"></i>
            </div>
          </a>
          <div id="reportsSubmenu" class="collapse sub-menu">
            <ul class="list-unstyled submenu-list" id="reportsSubmenuList">
              <li id="reportBuilder" onclick="showModal('costumizeReportModal'), getScheduleReportLog()" style="display: none;">
                <a href="#" class="nav-text">Customizable Report</a>
              </li>
              <script>
                setTimeout(() => {
                  isAdmin ? document.getElementById("reportBuilder").style.display = "block" : document.getElementById("reportBuilder").style.display = "block";

                }, 5000);
                document.getElementById('reportBuilder').addEventListener('click', function() {
                  // Your code to be executed after the delay
                  showModal('costumizeReportModal')
                  getScheduleReportLog()
                });
              </script>

            </ul>
          </div>
        </li>

        <!-- <li class="nav-link menu-link" onclick="showModal('alarmModal'), callAlarmApi()">
          <a href="#">
            <i class='fa-solid fa-car-on icon' title="Alarm Alerts"></i>
            <span class="text nav-text">Alarm Alerts</span>
          </a>
        </li> -->

        <!-- <li class="nav-link menu-link" id="zoneAlertTab" style="display: none;" onclick="showModal('zoneAlertModal'), callZoneAlertApi()">
          <a href="#">
            <i class="fa-solid fa-circle-nodes icon" title="Groups"></i>
            <span class="text nav-text">Zone Alert</span>
          </a>
        </li> -->

        <li class="nav-link menu-link" id="eventAlertTab" style="display: none;">
          <a href="#">
            <i class="fa-solid fa-circle-nodes icon" title="Groups"></i>
            <span class="text nav-text">Event Alert</span>
          </a>
        </li>

        <li class="nav-link menu-link" onclick="showModal('preInfoModal'), getPreInfoData()">
          <a href="#">
            <i class='fa-solid fa-circle-exclamation icon' title="Pre Information"></i>
            <span class="text nav-text">Pre Information</span>
          </a>
        </li>

        <li class="nav-link menu-link d-block">
          <a href="#" class="sub-link menuDropdown" id="vmDropdown" data-bs-toggle="collapse" data-bs-target="#vehicleMaintenanceSubmenu"
            aria-expanded="false" aria-controls="vehicleMaintenanceSubmenu">
            <span class="menu-icon">
              <i class='fa-solid fa-screwdriver-wrench icon' title="Vehicle Maintenance"></i>
            </span>
            <div class="d-flex justify-content-between align-items-center w-100">
              <span class="text nav-text">Maintenance</span>
              <i class="fa-solid fa-chevron-down toggle-icon"></i>
            </div>
          </a>
          <div id="vehicleMaintenanceSubmenu" class="collapse sub-menu">
            <ul class="list-unstyled submenu-list" id="vehicleMaintenanceSubmenuList">
              <li class="submenu-item">
                <a href="./vehicleMaintenance.php">
                  <span class="nav-text">Vehicle Maintenance</span>
                </a>
              </li>
              <li class="submenu-item">
                <a href="./expenseHistory.php">
                  <span class="nav-text">Expense History</span>
                </a>
              </li>
            </ul>
          </div>
        </li>
        <!-- <li class="nav-link menu-link" onclick="showModal1()">
          <a href="#">
            <i class='fa-solid fa-gauge-high icon' title="Set Overspeed"></i>
            <span class="text nav-text">Set Overspeed</span>
          </a>
        </li> -->
        <li class="nav-link menu-link" onclick="getComplaintsData(), showModal('customerComplainModal')">
          <a href="#">
            <i class='fa-solid fa-comments icon' title="Customer Complain"></i>
            <span class="text nav-text">Customer Complain</span>
          </a>
        </li>
        <!-- <li class="nav-link menu-link" onclick="showModal('settingsModal1'), callGroupApi()">
          <a href="#">
            <i class="fa-solid fa-user-group icon" title="Groups"></i>
            <span class="text nav-text">Groups Assign</span>
          </a>
        </li> -->
        <!-- <li class="nav-link menu-link" onclick="showModal('settingsModal1'), callGroupApi()">
          <a href="#">
            <i class="fa-solid fa-user-group icon" title="Groups"></i>
            <span class="text nav-text">Groups Assign</span>
          </a>
        </li> -->

        <li class="nav-link menu-link"
          onclick="showModal('fleetDriverModal'), getFleetDriverData(), callAssignDriverApi()">
          <a href="#">
            <i class="fa-solid fa-user-nurse icon" title="Fleet Driver"></i>
            <span class="text nav-text">Fleet Driver</span>
          </a>
        </li>
        <li class="nav-link menu-link" id="plotZoneContainer" onclick="fleetZoneModalHandler()" style="display: none;">
          <a>
            <i class='fa-solid fa-building icon' title="Plot Assign"></i>
            <span class="text nav-text">Plot Assign</span>
          </a>
        </li>
      </ul>
    </div>
    <div class="bottom-content">
      <li class="nav-link menu-link">
        <a href="./docs" target="_blank">
          <!-- <i class="fa-solid fa-folder-open"></i> -->
          <i class='fa-solid fa-folder-open icon' title="Portal Guidance"></i>
          <span class="text nav-text">Portal Guidance</span>
        </a>
      </li>
      <!-- <li class="nav-link menu-link" onclick="showModal('settingsModal')">
        <a href="#">
          <i class='fa-solid fa-gear icon' title="Settings" ></i>
          <span class="text nav-text">Settings</span>
        </a>
      </li> -->

        <li class="nav-link menu-link settingsMenuLink" id="settings-tab">
          <a href="#" class="sub-link menuDropdown" id="settingsDropdown" data-bs-toggle="collapse" data-bs-target="#settingsSubmenu"
            aria-expanded="false" aria-controls="settingsSubmenu">
            <span class="menu-icon">
              <i class='fa-solid fa-gear icon' title="Settings"></i>
            </span>
            <div class="d-flex justify-content-between align-items-center w-100">
              <span class="text nav-text">Settings</span>
              <i class="fa-solid fa-chevron-down toggle-icon"></i>
            </div>
          </a>
          <div id="settingsSubmenu" class="collapse settingsSubMenu sub-menu">
            <ul class="list-unstyled submenu-list" id="settingsSubmenuList">
              <li onclick="showModal('settingsModal1'), callGroupApi()">
                <a href="#" class="nav-text">Groups Assign</a>
              </li>
              <li onclick="showModal1()">
                <a href="#" class="nav-text">Set Overspeed</a>
              </li>
              <li onclick="showSettingsModalHandler()">
                <a href="#" class="nav-text">Portal Settings</a>
              </li>
            </ul>
          </div>
        </li>

      <!-- <li class="nav-link menu-link" onclick="showSettingsModalHandler()">
        <a href="#">
          <i class='fa-solid fa-gear icon' title="Settings"></i>
          <span class="text nav-text">Settings</span>
        </a>
      </li> -->
      <li class="nav-link menu-link" style="background: var(--primary-color-light);">
        <a href="./">
          <i class='fa-solid fa-right-from-bracket icon' title="Logout"></i>
          <span class="text nav-text">Logout</span>
        </a>
      </li>
      <li class="mode nav-link d-none">
        <!-- <a href="./" class="p-0">
          <i class='fa-solid fa-right-from-bracket icon' title="Logout"></i>
          <span class="text nav-text">Logout</span>
        </a> -->
        <div class="sun-moon">
          <i class='fa-solid fa-moon icon moon' title="Mode Switch"></i>
          <i class='fa-solid fa-sun icon sun'></i>
        </div>
        <span class="mode-text text">Dark mode</span>
        <div class="toggle-switch">
          <span class="switch"></span>
        </div>
      </li>
    </div>
  </div>

</nav>
<div class="overlay"></div>