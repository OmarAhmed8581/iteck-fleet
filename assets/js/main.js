/**
 * Fleet Management System
 * Optimized version with organized functions and maintained functionality
 */

// Data variables
let vehiclesList,
  settingsGroupData,
  reportsList,
  fleetDriverData,
  assignDriverData,
  allDriversData,
  vehicleAndServiceType,
  maintenanceExpense,
  servicesData,
  schMainVehiclesData,
  maintenanceLogData,
  maintenanceVehicleList,
  allVehicles,
  preInfoData,
  alarmData,
  complaintsData;
let defaultZoneColor = "#FF0000";
let defaultPolylineColor = "#4a7ad3";
let currentFormSubmitHandler = null;
let handleVehiclePopulate = [];
// let chartsArray = [];
let analysisChartArray = [];
let selectedDashboardVehicles;
let selectedDashboardDurationFilter;
let vehicleSummaryData = [];
let allVehicleIds = [];
let TotalWarningCountData;
let dueCount, overDueCount;
let vehicleByInstallationDaysData = [];
// DOM elements
const DOM = {
  body: document.querySelector("body"),
  sidebar: document.querySelector(".sidebar"),
  toggle: document.querySelector(".toggle"),
  modeSwitch: document.querySelector(".toggle-switch"),
  modeText: document.querySelector(".mode-text"),
  themeImages: document.querySelectorAll(".theme-image"),
  overlay: document.querySelector(".overlay"),
  navLinks: document.querySelectorAll(".menu-link"),
  submenu: document.getElementById("reportsSubmenuList"),
  reportForm: document.getElementById("reportModalForm"),
};

let numberFormat = (num) => {
  const format = new Intl.NumberFormat("en-US").format(num);
  return format;
};

let apiFiles = [];

// Function to load files from API response
function loadApiFiles(filesFromApi) {
  apiFiles = filesFromApi; // e.g., array of file names
  renderFileTags();
}

// Theme Management
function updateImages() {
  DOM.themeImages.forEach((img) => {
    img.src = DOM.body.classList.contains("dark")
      ? img.getAttribute("data-dark")
      : img.getAttribute("data-light");
  });
}

function toggleTheme() {
  DOM.body.classList.toggle("dark");
  const isDark = DOM.body.classList.contains("dark");
  localStorage.setItem("theme", isDark ? "dark" : "light");
  DOM.modeText.innerText = isDark ? "Light mode" : "Dark mode";
  updateImages();
  initMap();
  resetMapElement();
  // createUpdateChart();
}

function loadTheme() {
  if (localStorage.getItem("theme") === "dark") {
    DOM.body.classList.add("dark");
  }
  updateImages();
  // isDarkMode = document.body.classList.contains('dark');
  // createUpdateChart();
}

// Sidebar and Navigation
function handleSidebarToggle() {
  if (!DOM.sidebar.classList.contains("close")) {
    const reportDropdown = document.getElementById("reportDropdown");
    document.getElementById("reportsSubmenu")?.classList.remove("show");
    reportDropdown?.setAttribute("aria-expanded", "false");
    const settingsDropdown = document.getElementById("settingsDropdown");
    document.getElementById("settingsSubmenu")?.classList.remove("show");
    settingsDropdown?.setAttribute("aria-expanded", "false");
  }
  DOM.sidebar.classList.toggle("close");
  DOM.overlay.classList.toggle("active");
}

function setupNavLinks() {
  DOM.navLinks.forEach((link) => {
    link.addEventListener("click", function () {
      DOM.navLinks.forEach((nav) => nav.classList.remove("active"));
      this.classList.add("active");
    });
  });
}


function setActiveMenuLink() {
  const currentPath = window.location.pathname.split("/").pop();
  document
    .querySelectorAll(
      ".menu-bar .menu-links .menu-link, .menu-bar .submenu-list li"
    )
    .forEach((li) => {
      const link = li.querySelector("a[href]");
      if (!link) return;
      const linkPath = link.getAttribute("href").split("/").pop().split("?")[0];
      li.classList.remove("active");
      if (linkPath === currentPath) {
        li.classList.add("active");
        const collapseDiv = li.closest(".sub-menu.collapse");
        if (collapseDiv) {
          collapseDiv.closest(".menu-link")?.classList.add("active");
        }
      }
    });
}

// Select2 Initialization
function initializeSelect2(selector, options = {}) {
  if (!$.fn.select2) {
    console.error("Select2 library not loaded.");
    return;
  }

  $(selector).each(function () {
    const $select = $(this);
    const $modalParent = $select.closest(".modal");
    $select.select2({
      dropdownParent: $modalParent.length ? $modalParent : $(document.body),
      allowClear: false,
      width: "100%",
      closeOnSelect: true,
      ...options,
    });
  });

  $(document).on("select2:open", () => {
    setTimeout(() => $(".select2-search__field").focus(), 100);
  });
}

function initializeVehicleSelect() {
  initializeSelect2(".select2VehicleSearch", {
    placeholder: "Search Vehicle...",
    dropdownCssClass: "custom-select2-dropdown",
  });

  $(".select2VehicleSearch").each(function () {
    const $select = $(this);
    let clickedToOpen = false;

    $select.on("select2:opening", () => (clickedToOpen = true));
    $select.on("select2:open", () => {
      if (clickedToOpen) {
        setTimeout(() => $(".select2-search__field")[0]?.focus(), 100);
      }
      clickedToOpen = false;
    });

    $select.next(".select2-container").addClass("VehicleSelect2Container");
  });
  $(".select2VehicleSearch").each(function () {
    const $select = $(this);
    let clickedToOpen = false;

    $select.on("select2:opening", () => (clickedToOpen = true));
    $select.on("select2:open", () => {
      if (clickedToOpen) {
        setTimeout(() => $(".select2-search__field")[0]?.focus(), 100);
      }
      clickedToOpen = false;
    });

    $select.next(".select2-container").addClass("VehicleSelect2Container");
  });
}
function handleMultiVehicleSelect() {
  // Initialize Select2
  initializeSelect2("#repSltVehicle", {
    placeholder: "Select Vehicle",
    closeOnSelect: false,
    multiple: true, // Ensure multi-select is enabled
  });

  // Keep dropdown open after selection
  $("#repSltVehicle").on("select2:select", function (e) {
    $(this).select2("open");
  });

  // Function to update the "Select All" text
  function updateSelectAllText($select) {
    const selectedValues = $select.val() || [];
    // Store both value and text for all options
    const allOptions = $select
      .find("option")
      .not('[value="all"]')
      .map(function () {
        return {
          value: $(this).val(),
          text: $(this).text(),
        };
      })
      .get();
    const selectAllOption = $select.find('option[value="all"]');
    const newText =
      selectedValues.length === allOptions.length
        ? "Unselect All"
        : "Select All";

    // Update the option text in the DOM
    selectAllOption.text(newText);

    // Update Select2's internal data to reflect the new text
    const select2Data = $select.select2("data").map((item) => {
      if (item.id === "all") {
        return { ...item, text: newText };
      }
      return item;
    });

    // Re-render Select2 with updated data
    $select.select2("destroy").empty();
    $select.append(
      `<option value="all">${newText}</option>` +
      allOptions
        .map((opt) => `<option value="${opt.value}">${opt.text}</option>`)
        .join("")
    );
    $select.select2({
      placeholder: "Select Vehicle",
      closeOnSelect: false,
      multiple: true,
    });

    // Restore selected values
    $select.val(selectedValues).trigger("change.select2");
  }

  // Handle change event for select/unselect logic
  $("#repSltVehicle").on("change", function () {
    const $this = $(this);
    const selectedValues = $this.val() || [];
    const allOptions = $this
      .find("option")
      .not('[value="all"]')
      .map(function () {
        return $(this).val();
      })
      .get();

    // Check if "all" is selected
    if (selectedValues.includes("all")) {
      // Toggle based on current state
      if (selectedValues.length - 1 < allOptions.length) {
        // Select all options
        $this.val(allOptions);
      } else {
        // Deselect all options
        $this.val([]);
      }
      // Trigger change to update Select2 UI
      $this.trigger("change.select2");
    }

    // Update the "Select All" text
    updateSelectAllText($this);
  });

  // Handle unselect event to update text
  $("#repSltVehicle").on("select2:unselect", function () {
    const $this = $(this);
    // Update the "Select All" text
    updateSelectAllText($this);
  });
}
// DataTable Management
function adjustTable(tableId) {
  const table = $(`#${tableId}`).DataTable();
  table.columns.adjust().draw();
  if (table.responsive) {
    table.responsive.recalc();
  }
}

function initializeDataTable(
  tableId,
  data,
  excel = false,
  title = "Download Excel",
  customeClass = "btn-primary"
) {
  if ($.fn.DataTable.isDataTable(`#${tableId}`)) {
    $(`#${tableId}`).DataTable().clear().destroy();
  }

  const tableBody = document.getElementById(tableId).querySelector("tbody");
  tableBody.innerHTML = data;

  const tableOptions = {
    pageLength: tableId == "fleetlistTable" ? 12 : 10,
    responsive: true,
    ...(excel && {
      dom: "Bfrtip",
      buttons: [
        {
          extend: "excelHtml5",
          text: `<i class="bx bx-spreadsheet" style="font-size:15px;"></i> ${title}`,
          title,
          className: `btn ${customeClass} excelBtn`,
        },
      ],
    }),
  };

  $(`#${tableId}`).DataTable(tableOptions);

  $("#sidebarToogle").click(() => adjustTable(tableId));
  $(window).resize(() => adjustTable(tableId));
}

// Notifications
function showNotification(type, message) {
  Lobibox.notify(type, {
    pauseDelayOnHover: true,
    size: "mini",
    lines: 5,
    rounded: true,
    icon:
      type === "success"
        ? "fa-solid fa-circle-check"
        : "fa-solid fa-circle-xmark",
    delayIndicator: true,
    continueDelayOnInactiveTab: false,
    position: "top right",
    msg: message,
    sound: false,
  });
}

function showNotificationAlert(type, title, message) {
  Lobibox.notify(type, {
    pauseDelayOnHover: false,
    size: "mini",
    lines: 5,
    rounded: true,
    icon: "fa-solid fa-comment",
    delayIndicator: false,
    continueDelayOnInactiveTab: false,
    position: "top right",
    title: title,
    msg: message,
    sound: false,
    delay: 5000,
  });
}

//  Setting API

let movemarker, idlemarker, stopmarker, nrmarker, overspeedmarker;
let kmlfilelist;

function handleSetting() {
  const formData = new FormData();
  formData.append("FleetId", globalFleetId);
  formData.append("type", "view");
  $.ajax({
    url: "./controller/dashboard/fleetsetting.php",
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    // beforeSend: () => handleLoader("flex"),
    success: (res) => {
      const data = typeof res === "string" ? JSON.parse(res) : res;
      // Set Theme
      let byDefault = data.data?.[0]?.themeswitch || 1;
      let mapTypeDefault = data.data?.[0]?.modeswitch || 0;
      kmlfilelist = data.data?.[0]?.kmlfile || [];

      if (kmlfilelist.length === 0) {
        const button = document.getElementById("ucBoundary");
        const button1 = document.getElementById("ucBoundaries");
        if (button || button1) {
          button.style.display = "none";
          button1.style.display = "none";
        }
      }

      loadApiFiles(kmlfilelist);
      localStorage.setItem("theme", byDefault == 1 ? "light" : "dark");
      localStorage.setItem(
        "mapType",
        mapTypeDefault == 0 ? "terrain" : "satellite"
      );
      document.getElementById("polylineColor").value =
        data.data?.[0]?.polygoncolor;
      document.getElementById("zoneColor").value = data.data?.[0]?.zonecolor;
      const options = document.querySelectorAll(".vehicle-option");
      options.forEach((option) => {
        if (
          option.getAttribute("data-vehicle") === String(data.data?.[0]?.icon)
        ) {
          option.classList.add("active");
        } else {
          option.classList.remove("active");
        }
      });
      document.getElementById("zoneAlertTab").style.display =
        data.data?.[0]?.zonealert == "1" ? "block" : "none";
      defaultPolylineColor =
        data.data?.[0]?.polygoncolor || defaultPolylineColor;
      defaultZoneColor = data.data?.[0]?.zonecolor || defaultZoneColor;
      const themes = document.querySelectorAll(".theme-option");
      themes.forEach((theme) => {
        if (
          theme.getAttribute("data-theme") ===
          String(data.data?.[0]?.themeswitch)
        ) {
          theme.classList.add("active");
        } else {
          theme.classList.remove("active");
        }
      });
      const mapthemes = document.querySelectorAll(".map-theme-option");
      mapthemes.forEach((theme) => {
        if (
          theme.getAttribute("data-theme") ===
          String(data.data?.[0]?.modeswitch || 0)
        ) {
          theme.classList.add("active");
        } else {
          theme.classList.remove("active");
        }
      });

      const theme = localStorage.getItem("theme");
      const maptheme = localStorage.getItem("mapType");
      if (theme === "dark") {

        document.body.classList.add("dark");
      } else {
        document.body.classList.remove("dark");
      }
      isDarkMode = document.body.classList.contains('dark');
      let isDashboardPage = false;
      let currentUrl = location.pathname;
      if (currentUrl.includes('dashboard')) {
        isDashboardPage = true;
        if (isDashboardPage) {
          // setTimeout(() => {
          filterDashboardData();
          // },3000);
        }
      }
      // createUpdateChart();
      updateImages();

      // Set default markers based on icon type
      let caricon = 1; // default icon type
      let directory = "car"; // default directory

      if (data.success && data.data?.[0]?.icon) {
        caricon = data.data[0].icon;
        // caricon = 2;
        if (caricon === 2) {
          directory = "bike";
        } else if (caricon === 3) {
          directory = "truck";
        } else if (caricon === 4) {
          directory = "abulance";
        } else {
          directory = "car";
        }
      }

      const basePath = `assets/img/marker/${directory}/`;
      movemarker = basePath + "move.png";
      stopmarker = basePath + "stop.png";
      nrmarker = basePath + "nr.png";
      overspeedmarker = basePath + "overspeed.png";
      idlemarker = basePath + "idle.png";

      // Zone Alert
      // if (data.success && data.data?.[0]?.zonealert==1) {
      //  document.getElementById('zoneAlertModal').style.display = 'block';

      // }
    },

    error: (err) => console.error("API call failed:", err),
    // complete: () => handleLoader("none"),
  });
}

// Vehicle  Data
async function getAllVehicles() {
  try {
    const form = new FormData();
    form.append("FleetId", globalFleetId);

    const resp = await $.ajax({
      url: "./controller/dashboard/vehicle_list.php",
      type: "POST",
      processData: false,
      contentType: false,
      data: form,
    });

    allVehicles = resp || [];
    populateVehicles("navSearchInput");
  } catch (error) {
    handleError(error);
  }
}



// And on edit api i  only get vid i want to make that option selected

function populateVehicles(fieldId) {
  if (fieldId !== "repSltVehicle") {
    if (handleVehiclePopulate.includes(fieldId)) return;
  }

  let opt = '<option value="">Select Vehicle</option>';
  let navopt = '<option value="allVehicle">All Vehicle</option>';
  let dashboardNavOpt = '';
  // let navopt = '';
  let vehicleOptions = '<option value="all">All Vehicle</option>';
  let allOptions = '<option value="all">Select All</option>';
  let expenseOption = "";
  let custZone = "";
  // '<option value="">Select Vehicle</option><option value="allVehicle">All Vehicle</option>';
  // '<option value="">Select Vehicle</option>';

  allVehicles?.forEach((item) => {
    opt += `<option class='bg-color text-start' value="${item?.V_ID}">${item?.VEH_REG} | ${item?.ENGINE} | ${item?.CHASIS} | ${item?.UserName} | ${item?.Make} | ${item?.Model}</option>`;
    vehicleOptions += `<option class="selectVehicle" value="${item?.V_ID}">${item?.VEH_REG}</option>`;
    navopt += `<option class="selectVehicle" value="${item?.V_ID}">${item?.VEH_REG}</option>`;
    dashboardNavOpt += `<option class="selectVehicle" value="${item?.V_ID}">${item?.VEH_REG}</option>`;
    custZone += `<option class="selectVehicle" value="${item?.V_ID}">${item?.VEH_REG}</option>`;
    allOptions += `<option class="selectVehicle" value="${item?.OBJECTID},${item?.V_ID}">${item?.VEH_REG}</option>`;
    expenseOption += `<option class="selectVehicle" value="${item?.OBJECTID},${item?.V_ID}">${item?.VEH_REG}</option>`;
  });

  const element = document.getElementById(fieldId);
  if (element) {
    element.innerHTML =
      fieldId === "veh_id"
        ? expenseOption
        : fieldId === "navSearchInput"
          ? navopt
          : fieldId === "dashboardNavSearchSelect"
            ? dashboardNavOpt
            : fieldId === "repSltVehicle"
              ? allOptions
              : fieldId === "expHistoryVehId"
                ? expenseOption
                : fieldId === 'custZoneVehicles'
                  ? custZone
                  : vehicleOptions
      ;

    if (fieldId === "veh_id") {
      $(".select-multiple-4").multipleSelect({ selectAll: true, filter: true });
    } else if (fieldId === "dashboardNavSearchSelect") {
      $('.select-multiple-7').multipleSelect({ selectAll: true, filter: true, width: '100%' }).multipleSelect('refresh').multipleSelect('checkAll');
      setTimeout(() => {
        const dropdown = $('.ms-drop');
        if (!dropdown.find('.ms-fetch-vehicles-btn').length) {
          dropdown.append(`
            <div class="text-center border-top bg-success" id="dashboardFetchVehicles" onclick="fetchDashboardSelectedVehicles()">
                <button class="btn btn-sm ms-fetch-vehicles-btn text-center" style="color:white">
                    Fetch
                </button>
            </div>
        `);
        }
      }, 0);
    } else if (fieldId === 'navSearchInput') {
      initializeVehicleSelect();
    }
  }

  handleVehiclePopulate.push(fieldId);
}

// Report Generation
// function reportApiCall(extension, type, fileName) {
//   const reportFileName = fileName.replace(/\s+/g, "");
//   var dateRange;
//   if (fileName =='Current Fleet'){
//     dateRange= '08/28/2025 02:28 PM - 08/28/2025 05:28 PM';
//   }
//   else{
//     dateRange = document.getElementById("datetimes").value;
//   }

//   // const dateRange = document.getElementById("datetimes").value;
//   const [start, end] = dateRange.split(" - ");

//   const formattedStart = moment(start, "MM/DD/YYYY hh:mm A").format(
//     "YYYY-MM-DD HH:mm:ss"
//   );
//   const formattedEnd = moment(end, "MM/DD/YYYY hh:mm A").format(
//     "YYYY-MM-DD HH:mm:ss"
//   );
//   const selectedVehicles = $("#repSltVehicle").val() || [];
//   // Create FormData
//   const formData = new FormData();
//   formData.append(
//     "vehicle_id",
//     selectedVehicles.map((val) => val.split(",")[1]).join(",")
//   );
//   formData.append(
//     "objectids",
//     selectedVehicles.map((val) => val.split(",")[0]).join(",")
//   );
//   formData.append("st", formattedStart);
//   formData.append("et", formattedEnd);
//   formData.append("type", type);
//   let pdfWindow = null;

//   if (extension === "pdf") {
//     pdfWindow = window.open("", "_blank");
//     pdfWindow.document.write(`
//       <html>
//         <head>
//           <title>Generating Report...</title>
//           <style>
//             body {
//               display: flex;
//               justify-content: center;
//               align-items: center;
//               height: 100vh;
//               margin: 0;
//               font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
//               background: linear-gradient(270deg, #eef2ff, #dbeafe, #e0f2fe);
//               background-size: 600% 600%;
//               animation: bgShift 10s ease infinite;
//               color: #333;
//             }

//             @keyframes bgShift {
//               0% { background-position: 0% 50%; }
//               50% { background-position: 100% 50%; }
//               100% { background-position: 0% 50%; }
//             }

//             .container {
//               text-align: center;
//               display: flex;
//               flex-direction: column;
//               align-items: center;
//               animation: fadeIn 1.5s ease;
//             }

//             @keyframes fadeIn {
//               from { opacity: 0; transform: scale(0.9); }
//               to { opacity: 1; transform: scale(1); }
//             }

//             .loader {
//               border: 6px solid rgba(0, 102, 179, 0.2);
//               border-top: 6px solid #0066b3;
//               border-radius: 50%;
//               width: 70px;
//               height: 70px;
//               animation: spin 1s linear infinite, glow 1.5s ease-in-out infinite alternate;
//               margin-bottom: 25px;
//             }

//             @keyframes spin {
//               0% { transform: rotate(0deg); }
//               100% { transform: rotate(360deg); }
//             }

//             @keyframes glow {
//               from { box-shadow: 0 0 5px #0066b3, 0 0 10px #66b3ff; }
//               to { box-shadow: 0 0 20px #0066b3, 0 0 40px #66b3ff; }
//             }

//             h2 {
//               margin: 0;
//               font-size: 20px;
//               font-weight: 600;
//               color: #1e3a8a;
//             }

//             .dots::after {
//               content: '';
//               animation: dots 1.5s steps(4, end) infinite;
//             }
//             @keyframes dots {
//               0%   { content: ''; }
//               25%  { content: '.'; }
//               50%  { content: '..'; }
//               75%  { content: '...'; }
//               100% { content: ''; }
//             }

//             p {
//               font-size: 14px;
//               color: #555;
//               margin-top: 8px;
//             }
//           </style>
//         </head>
//         <body>
//           <div class="container">
//             <div class="loader"></div>
//             <h2>Generating ${fileName} Report<span class="dots"></span></h2>
//             <p>Please wait a moment.</p>
//           </div>
//         </body>
//       </html>
//     `);
//   }

//   $.ajax({
//     url: `./controller/report/${extension === "pdf" ? "pdf_report.php" : "GenerateExcel.php"
//       }`,
//     type: "POST",
//     data: formData,
//     processData: false,
//     contentType: false,
//     xhrFields: {
//       responseType: "blob", // Expect binary file
//     },
//     beforeSend: () => {
//       document.getElementById("generateReportBtn").style.display = "none";
//       document.getElementById("reportAnim").style.display = "flex";
//       document.getElementById("reportModalClose").disabled = true;
//     },
//     success: (blob) => {
//       const url = window.URL.createObjectURL(blob);

//       if (extension === "pdf") {
//         // Replace placeholder with actual PDF
//         pdfWindow.location.href = url;
//       } else {
//         // Download other formats
//         const a = document.createElement("a");
//         a.href = url;
//         a.download = `${reportFileName}.${extension}`;
//         document.body.appendChild(a);
//         a.click();
//         a.remove();
//       }

//       setTimeout(() => {
//         window.URL.revokeObjectURL(url);
//       }, 100);

//     },
//     complete: () => {
//       document.getElementById("generateReportBtn").style.display = "block";
//       document.getElementById("reportAnim").style.display = "none";
//       document.getElementById("reportModalClose").disabled = false;
//     },
//     error: (xhr, status, error) => {
//       console.error("Error fetching report data:", error);
//       alert("Failed to fetch report data. Please try again.");
//     },
//   });
// }

function reportApiCall(extension, type, fileName) {
  try {
    const reportFileName = fileName.replace(/\s+/g, "");
    const formData = new FormData();
    let pdfWindow = null;

    // Add report type to FormData
    formData.append("type", type);
    formData.append("fleetid", globalFleetId);

    const dateRangeInput = document.getElementById("datetimes");
    if (dateRangeInput && dateRangeInput.value) {
      const dateRange = dateRangeInput.value;
      const [start, end] = dateRange.split(" - ");
      const formattedStart = moment(start, "MM/DD/YYYY hh:mm A").format(
        "YYYY-MM-DD HH:mm:ss"
      );
      const formattedEnd = moment(end, "MM/DD/YYYY hh:mm A").format(
        "YYYY-MM-DD HH:mm:ss"
      );
      formData.append("st", formattedStart);
      formData.append("et", formattedEnd);
    }

    const vehicleSelect = $("#repSltVehicle").val() || [];
    if (vehicleSelect.length > 0) {
      formData.append(
        "vehicle_id",
        vehicleSelect.map((val) => val.split(",")[1]).join(",")
      );
      formData.append(
        "objectids",
        vehicleSelect.map((val) => val.split(",")[0]).join(",")
      );
    }

    const durationInSecInput = document.getElementById("rpDurationInSec");
    if (durationInSecInput && durationInSecInput.value) {
      formData.append("sl", durationInSecInput.value);
    }

    const speedInput = document.getElementById("rpSpeedLimit");
    if (speedInput && speedInput.value) {
      formData.append("sl", speedInput.value);
    }
    const mrTime = document.getElementById("mr-time-duration");
    if (mrTime && mrTime.value) {
      formData.append("mrTime", mrTime.value);
    }

    const last3MonthSelect = document.getElementById("mr-duration");
    if (last3MonthSelect && last3MonthSelect.value) {
      const [monthStr, yearStr] = last3MonthSelect.value.split("-");
      const selectedMonth = parseInt(monthStr, 10) - 1; // JavaScript months are 0-indexed
      const selectedYear = parseInt(yearStr, 10);

      const startDate = new Date(selectedYear, selectedMonth, 1);
      const endDate = new Date(selectedYear, selectedMonth + 1, 0); // last day of the selected month

      const formatDateTime = (date, isEnd = false) => {
        const yyyy = date.getFullYear();
        const mm = String(date.getMonth() + 1).padStart(2, '0');
        const dd = String(date.getDate()).padStart(2, '0');
        return `${yyyy}-${mm}-${dd} ${isEnd ? '23:59:59' : '00:00:00'}`;
      };
      formData.append("st", formatDateTime(startDate, false));
      formData.append("et", formatDateTime(endDate, true));
    }


    // Open PDF window if extension is PDF
    if (extension === "pdf") {
      pdfWindow = window.open("", "_blank");
      pdfWindow.document.write(`
                <html>
                    <head>
                        <title>Generating Report...</title>
                        <style>
                            body {
                                display: flex;
                                justify-content: center;
                                align-items: center;
                                height: 100vh;
                                margin: 0;
                                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                                background: linear-gradient(270deg, #eef2ff, #dbeafe, #e0f2fe);
                                background-size: 600% 600%;
                                animation: bgShift 10s ease infinite;
                                color: #333;
                            }
                            @keyframes bgShift {
                                0% { background-position: 0% 50%; }
                                50% { background-position: 100% 50%; }
                                100% { background-position: 0% 50%; }
                            }
                            .container {
                                text-align: center;
                                display: flex;
                                flex-direction: column;
                                align-items: center;
                                animation: fadeIn 1.5s ease;
                            }
                            @keyframes fadeIn {
                                from { opacity: 0; transform: scale(0.9); }
                                to { opacity: 1; transform: scale(1); }
                            }
                            .loader {
                                border: 6px solid rgba(0, 102, 179, 0.2);
                                border-top: 6px solid #0066b3;
                                border-radius: 50%;
                                width: 70px;
                                height: 70px;
                                animation: spin 1s linear infinite, glow 1.5s ease-in-out infinite alternate;
                                margin-bottom: 25px;
                            }
                            @keyframes spin {
                                0% { transform: rotate(0deg); }
                                100% { transform: rotate(360deg); }
                            }
                            @keyframes glow {
                                from { box-shadow: 0 0 5px #0066b3, 0 0 10px #66b3ff; }
                                to { box-shadow: 0 0 20px #0066b3, 0 0 40px #66b3ff; }
                            }
                            h2 {
                                margin: 0;
                                font-size: 20px;
                                font-weight: 600;
                                color: #1e3a8a;
                            }
                            .dots::after {
                                content: '';
                                animation: dots 1.5s steps(4, end) infinite;
                            }
                            @keyframes dots {
                                0% { content: ''; }
                                25% { content: '.'; }
                                50% { content: '..'; }
                                75% { content: '...'; }
                                100% { content: ''; }
                            }
                            p {
                                font-size: 14px;
                                color: #555;
                                margin-top: 8px;
                            }
                        </style>
                    </head>
                    <body>
                        <div class="container">
                            <div class="loader"></div>
                            <h2>Generating ${fileName} Report<span class="dots"></span></h2>
                            <p>Please wait a moment.</p>
                        </div>
                    </body>
                </html>
            `);
    }

    $.ajax({
      url: `./controller/report/${extension === "pdf" || extension === "pdf-download" ? "pdf_report.php" : "GenerateExcel.php"
        }`,
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      xhrFields: {
        responseType: (type === "geofenceEntry" || type === "kml") ? "text" : "blob",
      },
      beforeSend: () => {
        document.getElementById("generateReportBtn").style.display = "none";
        document.getElementById("reportAnim").style.display = "flex";
        document.getElementById("reportModalClose").disabled = true;
      },
      success: (response) => {
        if (type === "geofenceEntry" || type === "kml") {
          // 📌 response should be the filename returned from backend
          if (response.status) {
            var reportfolder = type === "geofenceEntry" ? "geofence" : "kml_files";
            // var reportfolder = 'geofence'
            const a = document.createElement("a");
            a.href = `/fleet/controller/report/${reportfolder}/${response.filename}`; // adjust path if needed
            a.download = response.filename;
            document.body.appendChild(a);
            a.click();
            a.remove();
          } else {
            console.error("Invalid response for geofenceEntry:", response);
            alert("Failed to get geofence report filename.");
          }
        } else {
          // 📌 blob logic remains the same
          if (!response instanceof Blob) {
            document.getElementById("generateReportBtn").style.display = "block";
            document.getElementById("reportAnim").style.display = "none";
            document.getElementById("reportModalClose").disabled = false;
            return;
          }

          const url = window.URL.createObjectURL(response);

          if (extension === "pdf") {
            pdfWindow.location.href = url;
          } else if (extension === "pdf-download") {
            const a = document.createElement("a");
            a.href = url;
            a.download = `${reportFileName}.pdf`;
            document.body.appendChild(a);
            a.click();
            a.remove();
          } else {
            const a = document.createElement("a");
            a.href = url;
            a.download = `${reportFileName}.${extension}`;
            document.body.appendChild(a);
            a.click();
            a.remove();
          }

          setTimeout(() => {
            window.URL.revokeObjectURL(url);
          }, 100);
        }
      },
      complete: () => {
        document.getElementById("generateReportBtn").style.display = "block";
        document.getElementById("reportAnim").style.display = "none";
        document.getElementById("reportModalClose").disabled = false;
      },
      error: (xhr, status, error) => {
        document.getElementById("generateReportBtn").style.display = "block";
        document.getElementById("reportAnim").style.display = "none";
        document.getElementById("reportModalClose").disabled = false;
        console.error("Error fetching report data:", error);
        alert("Failed to fetch report data. Please try again.");
      },
    });
  } catch (error) {
    console.error("Error in reportApiCall:", error);
    alert("An error occurred while generating the report. Please try again.");
  }
}
// Report Submenu
const reports = [
  {
    label: "Basic Mileage",
    type: "basic_mileage",
    id: "Basic_Mileages_Report",
  },
  { label: "Sanitation", type: "sanitation", id: "Sanitation_Report" },
  {
    label: "Hydrant Plant",
    type: "Hydrant_report1",
    id: "Hydrant_Plant_Report",
  },
  {
    label: "Bowser Filling",
    type: "BowserFillingReport",
    id: "Bowser_Filling_Report",
  },
  {
    label: "Water Units Delivery",
    type: "Hydrant_report3",
    id: "Water_Units_Delivery_Report",
  },
  {
    label: "Plot Assigned Alert",
    type: "alertReport",
    id: "Plot_Assigned_Alert_Report",
  },
  { label: "Distance", type: "trip_SC", id: "Distance_Report" },
  { label: "Container Lift", type: "container_report", id: "Distance_Report" },
  { label: "OTC", type: "OTC_report", id: "OTC_Report" },
  { label: "OTC Trip", type: "otc_report_distance", id: "OTC_Trip_Report" },
  { label: "Consolidated", type: "consolidated", id: "Consolidated_Report" },
  {
    label: "Continuous Driving",
    type: "continuous_driving",
    id: "Continuous_Driving_Report",
  },
  { label: "Current Fleet", type: "current_fleet", id: "Current_Fleet_Report" },
  { label: "Trip", type: "trip", id: "Trip_Report" },
  { label: "Event", type: "events", id: "Event_Report" },
  { label: "Fleet Summary", type: "fleet_summary", id: "Fleet_Summary_Report" },
  { label: "Geo Fence", type: "geofence", id: "Geo_Fence_Report" },
  {
    label: "Geo Fence Detail",
    type: "geofencedetail",
    id: "Geo_Fence_Detail_Report",
  },
  {
    label: "Geo Fence Entry/Exit",
    type: "geofenceEntry",
    id: "Geo_Fence_Entry/Exit_Report",
  },
  { label: "Idling", type: "idling", id: "Idling_Report" },
  { label: "Journey", type: "journey", id: "Journey_Report" },
  { label: "Mileages", type: "mileage", id: "Mileages_Report" },
  {
    label: "Mileages Summary",
    type: "mileage_summary",
    id: "Mileages_Summary_Report",
  },
  { label: "Movement", type: "movement", id: "Movement_Report" },
  { label: "OverSpeeding", type: "overspeeding", id: "OverSpeeding_Report" },
  {
    label: "Seat Belt Violation",
    type: "seat_Belt",
    id: "Seat_Belt_Violation_Report",
  },
  {
    label: "Stop Over",
    type: "stop_over",
    id: "Stop_Over_Report",
    id: "Stop_Over_Report",
  },
  {
    label: "Stop Time violation",
    type: "stop_time_violation",
    id: "Stop_Time_violation_Report",
  },
  {
    label: "Driver Scorecard",
    type: "alldriverscored_report",
    id: "Driver_Score_Report",
  },
  { label: "KML", type: "kml", id: "Kml_Report" },
  { label: "Alarm Alert", type: "Alert", id: "Alarm_Alert_Report" },
  { label: "Notification", type: "notification", id: "Notification_Report" },
  { label: "Gomajee", type: "Agri", id: "Gomajee_Report" },
  {
    label: "Gomajee Montly",
    type: "Agri_car_wise",
    id: "Gomajee_Report_Montly",
  },
  { label: "Optimum", type: "Optimum", id: "Optimum_Report" },
  { label: "Monthly Journey", type: "monthlyJourney", id: "Monthly_Journey" },
  { label: "Daily Report Summary", type: "daily_report", id: "daily_Report" },
  { label: "Procon Engineering Details", type: "PROCON_ENGINEERING", id: "PROCON_ENGINEERING_Details" },
  { label: "Procon Engineering Summary", type: "procon_summary_report", id: "PROCON_ENGINEERING_Summary" },
  { label: "Customize Geofence", type: "customize_geofence", id: "Customize_Geofence" },
];

function populateReportsSubmenu() {

  let filteredReports = [];

  if (!ReportFilter || ReportFilter.trim().length === 0) {
    // Hide tab if nothing is selected
    document.getElementById("reports-tab").style.display = "none";
    return;
  } else {
    // document.getElementById("reports-tab").style.display = "block";

    ReportFilter += ",Monthly Journey,Customize Geofence"; // bydeafult report
    const reportIds = ReportFilter.split(",").map((r) =>
      r.trim().replace(/ /g, "_")
    );

    filteredReports = reports.filter((report) => reportIds.includes(report.id));
  }

  // Populate the submenu with filtered reports
  DOM.submenu.innerHTML += filteredReports
    .map(
      (report) => `
        <li onclick="handleReportModal('${report.label}', '${report.type}')">
            <a href="#" class="nav-text">${report.label}</a>
        </li>
      `
    )
    .join("");
}

// Modal Management
function showModal(modalId) {
  const modal = new bootstrap.Modal(document.getElementById(modalId));
  modal.show();
}

function hideModal(modalId) {
  const modalInstance = bootstrap.Modal.getInstance(
    document.getElementById(modalId)
  );
  if (modalInstance) {
    modalInstance.hide();
  }

  console.log(`Hid modal: ${modalId}`);
  if (currentFormSubmitHandler && DOM.reportForm) {
    DOM.reportForm.removeEventListener("submit", currentFormSubmitHandler);
    currentFormSubmitHandler = null;
  }
}

function intializeSelect() {
  if ($.fn.select2) {
    $.fn.modal.Constructor.prototype._enforceFocus = function () { };
    $(".select2Box").each(function () {
      let $select = $(this);
      let $modalParent = $select.closest(".modal");
      $select.select2({
        dropdownParent: $modalParent.length ? $modalParent : $(document.body), // Fix dropdown inside modals
        allowClear: false,
        width: "100%",
        closeOnSelect: true,
      });
    });
    $(document).on("select2:open", () => {
      setTimeout(() => $(".select2-search__field").focus(), 100);
    });
  } else {
    console.error("Select2 library not loaded.");
  }
}

function handleMultiVehicleSlt() {
  if ($.fn.select2) {
    $.fn.modal.Constructor.prototype._enforceFocus = function () { };
    $("#repSltVehicle").each(function () {
      let $select = $(this);
      let $modalParent = $select.closest(".modal");
      $select.select2({
        dropdownParent: $modalParent.length ? $modalParent : $(document.body),
        allowClear: false,
        width: "100%",
        placeholder: "Select Vehicle",
        closeOnSelect: true,
      });
    });
    $(`#repSltVehicle`).on("select2:select", function (e) {
      var data = e.params.data;
      $(this).select2("open");
    });
    function updateSelectAllText(id) {
      var $select = $(`#${id}`);
      var selectAllOption = $select.find('option[value="all"]');
      var selectedValues = $select.val() || [];

      // Get all options except "Select All"
      var allOptions = $select
        .find("option")
        .not('[value="all"]')
        .map(function () {
          return $(this).val();
        })
        .get();

      // Check if all options are selected
      if (selectedValues.length === allOptions.length) {
        selectAllOption.text("UnSelect All");
        selectAllOption.prop("selected", true);
      } else {
        selectAllOption.text("Select All");
        selectAllOption.prop("selected", false);
      }
    }

    function updateSelectAllText(id) {
      var selectAllOption = $(`#${id}`).find('option[value="all"]');
      var selectedValues = $(`#${id}`).val() || [];
      var selectedOptions = selectedValues.filter(function (val) {
        return val !== "all";
      });
      var allOptions = $(`#${id}`)
        .find("option")
        .not('[value="all"]')
        .map(function () {
          return $(this).val();
        })
        .get();
      if (selectedOptions.length === allOptions.length) {
        selectAllOption.text("UnSelect All");
      } else {
        selectAllOption.text("Select All");
      }
      $(`#${id}`).select2({
        placeholder: "Select Vehicle",
        closeOnSelect: false,
        templateSelection: function (data) {
          if (data.id === "all") {
            return data.text;
          }
          return data.text;
        },
      });
    }

    $("#repSltVehicle").on("change", function () {
      var selectedValues = $(this).val() || [];
      var allOptions = $(this)
        .find("option")
        .not('[value="all"]')
        .map(function () {
          return $(this).val();
        })
        .get();
      var selectAllOption = $(this).find('option[value="all"]');
      if (selectedValues.includes("all")) {
        var newSelectedValues = selectedValues.filter(function (val) {
          return val !== "all";
        });
        if (newSelectedValues.length === allOptions.length) {
          $(this).val([]).trigger("change.select2");
        } else {
          $(this).val(allOptions).trigger("change.select2");
        }
      }
      updateSelectAllText("repSltVehicle");
    });
    updateSelectAllText("repSltVehicle");
    $(document).on("select2:open", () => {
      setTimeout(() => $(".select2-search__field").focus(), 100);
    });
  } else {
    console.error("Select2 library not loaded.");
  }
}

// Date Range Picker
function handleDuration(fieldId, reportName = '') {
  const $dateRangePicker = $(`input[name="${fieldId}"]`);
  const config =
    fieldId === "daterange"
      ? {
        timePicker: true,
        autoUpdateInput: false,
        locale: { format: "MM/DD/YYYY hh:mm A", cancelLabel: "Clear" },
        maxSpan: { days: reportName == 'Gomajee' || reportName == 'Gomajee Montly' || reportName == 'Optimum' || reportName == 'Distance' || reportName == 'Mileages' || reportName == "Basic Mileage" || reportName == "Trip" || reportName == "Mileages Summary" ? 31 : 15 },
      }
      : {
        timePicker: true,
        locale: { format: "MM/DD/YYYY hh:mm A" },
        maxSpan: { days: reportName == 'Gomajee' || reportName == 'Gomajee Montly' || reportName == 'Optimum' || reportName == 'Distance' || reportName == 'Mileages' || reportName == "Basic Mileage" || reportName == "Trip" || reportName == "Mileages Summary" ? 31 : 15 },
      };

  $dateRangePicker.daterangepicker(config);

  if (fieldId === "daterange") {
    // $dateRangePicker.on("apply.daterangepicker", (ev, picker) => {
    //   $(this).val(
    //     `${picker.startDate.format(
    //       "MM/DD/YYYY hh:mm A"
    //     )} - ${picker.endDate.format("MM/DD/YYYY hh:mm A")}`
    //   );
    // });
    // $dateRangePicker.on("cancel.daterangepicker", () => $(this).val(""));

    // When user selects a range, update the input value
    $dateRangePicker.on("apply.daterangepicker", function (ev, picker) {
      $(this).val(
        picker.startDate.format("MM/DD/YYYY hh:mm A") +
        " - " +
        picker.endDate.format("MM/DD/YYYY hh:mm A")
      );
    });

    // When user clicks cancel, clear the input
    $dateRangePicker.on("cancel.daterangepicker", function (ev, picker) {
      $(this).val("");
    });
  }

  $("#repSltDuration").on("change", function () {
    const duration = $(this).val();
    const start = moment();
    const end = moment();

    const durations = {
      "Last 3 hours": () => start.subtract(3, "hours"),
      "Last 6 hours": () => start.subtract(6, "hours"),
      "Last 12 hours": () => start.subtract(12, "hours"),
      "Last 24 hours": () => start.subtract(24, "hours"),
      "Today": () => {
        start.startOf("day");
        end; // now
      },
      yesterday: () => {
        start.subtract(1, "days").startOf("day");
        end.subtract(1, "days").endOf("day");
      },
      "Last 2 days": () => start.subtract(2, "days"),
      "Last 3 days": () => start.subtract(3, "days"),
    };

    if (duration !== "custom") {
      durations[duration]?.();
      $dateRangePicker.data("daterangepicker").setStartDate(start);
      $dateRangePicker.data("daterangepicker").setEndDate(end);
      $dateRangePicker.prop("disabled", true);
    } else {
      $dateRangePicker.prop("disabled", false);
    }
  });
}

// File Handling
function setupFileUpload() {
  $("#fileInput").change(function (event) {
    const reader = new FileReader();
    reader.onload = () => $("#preview").attr("src", reader.result);
    reader.readAsDataURL(event.target.files[0]);
  });

  $("#uploadBtn").click(() => $("#fileInput").click());
}

async function populateFileInput(url, fileInput) {
  try {
    const response = await fetch(url);
    const blob = await response.blob();
    const file = new File([blob], "driver-photo.jpg", { type: blob.type });
    const dataTransfer = new DataTransfer();
    dataTransfer.items.add(file);
    fileInput.files = dataTransfer.files;
  } catch (error) {
    console.error("Error fetching the file:", error);
  }
}

function invoiceFiles(file) {
  if (!file) {
    showNotification("error", "File not uploaded");
    return false;
  }
  const filesize = file.size / 1024;
  if (filesize > 1024) {
    showNotification("error", "size should not be more than 1024kb");
    return false;
  }
  return true;
}

// Utility Functions
function handleError(error) {
  console.error(error);
  showNotification("error", error.message);
}

function generateStatusText(status) {
  const statusMap = {
    1: "Pending",
    2: "Accepted",
    3: "Rejected",
  };
  return statusMap[status] || "Completed";
}

function getVehicleByDriverId() {
  const driverId = $("#selectDriverName").val();
  const driver = allDriversData?.data?.find(
    (item) => item?.Driver_id == driverId
  );
  if (driver) {
    $("#driverVehicleNo").val(driver.vehicleid);
    $("#driverVehicleReg").val(driver.reg);
  }
}

function getSelectedValues(field) {
  return $(`.${field}`)
    .find("option:selected")
    .map(function () {
      return $(this).val();
    })
    .get()
    .join(",");
}

function clearSelectedValues(field) {
  $(`.${field}`).multipleSelect("setSelects", []);
}

function addHours(date, duration) {
  const newDate = new Date(date.getTime());
  newDate.setHours(newDate.getHours() + duration);
  return newDate;
}

function formatDateAndTime(date) {
  const d = new Date(date);
  return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(
    2,
    "0"
  )}-${String(d.getDate()).padStart(2, "0")} ${String(d.getHours()).padStart(
    2,
    "0"
  )}:${String(d.getMinutes()).padStart(2, "0")}`;
}

function formattedDate(date) {
  const d = new Date(date);
  return `${String(d.getMonth() + 1).padStart(2, "0")}/${String(
    d.getDate()
  ).padStart(2, "0")}/${d.getFullYear()}`;
}

function addMonths(duration) {
  const newDate = new Date();
  newDate.setMonth(newDate.getMonth() + duration);
  return newDate;
}

// Loader and Display
function handleLoader(display) {
  const loader = document.getElementById("loaderContainer");
  if (loader) {
    loader.style.display = display;
  } else {
    console.warn("Loader element not found!");
  }
}

function handleMiniLoader(display) {
  document.querySelector(".miniLoader").style.display = display;
}

function displayEnpenseTable() {
  const table = document.getElementById("expenseHistoryTableContainer");
  if (table) {
    table.style.display = "block";
  } else {
    console.error("Table not found");
  }
}

// Form Handling
// function expenseHistoryFormHandler() {
//   document.getElementById("getExpenseDataBtn").disabled = true;
//   const fields = {
//     expHistoryVehId: $("#expHistoryVehId").val(),
//     daterange: $("#daterange").val(),
//   };

//   if (
//     !validateFormFields(
//       Object.entries(fields).map(([key, value]) => ({
//         value,
//         errorId: `${key}ErrorMsg`,
//         errorMsg: `${key} is required!`,
//       }))
//     )
//   ) {
//     document.getElementById("getExpenseDataBtn").disabled = false;
//     return;
//   }

//   getMaintenanceExpenseData(fields);
//   document.getElementById("getExpenseDataBtn").disabled = false;
// }


function expenseHistoryFormHandler() {
  document.getElementById("getExpenseDataBtn").disabled = true;
  const fields = {
    expHistoryVehId: $("#expHistoryVehId").val(),
    daterange: $("#daterange").val(),
  };

  if (
    !validateFormFields(
      Object.entries(fields).map(([key, value]) => ({
        value,
        errorId: `${key}ErrorMsg`,
        errorMsg: `${key} is required!`,
      }))
    )
  ) {
    document.getElementById("getExpenseDataBtn").disabled = false;
    return;
  }

  getMaintenanceExpenseData(fields);
  document.getElementById("getExpenseDataBtn").disabled = false;
}
// Chart and Modal
function showModal1() {
  showModal("setOverspeed");
  setTimeout(() => {
    initializeChart();
    myChart.resize();
  }, 300);
  window.addEventListener("resize", () => myChart.resize());
}

function updateGauge(value) {
  option.series[0].data[0].value = value;
  myChart?.setOption(option);
  document.getElementById("value-input").value = value;

  const mapElement = document.getElementById("map");
  // if (mapElement) {
  //   handleFleetApi()
  // }
}

// Event Listeners
function setupEventListeners() {
  DOM.toggle.addEventListener("click", handleSidebarToggle);
  // DOM.modeSwitch.addEventListener("click", toggleTheme);

  document
    .querySelectorAll('.menuDropdown[data-bs-toggle="collapse"]')
    .forEach((toggle) => {
      toggle.addEventListener("click", function () {
        DOM.sidebar.classList.remove("close");
        DOM.overlay.classList.add("active");

        const targetId = this.getAttribute("data-bs-target");
        const targetCollapse = document.querySelector(targetId);

        document
          .querySelectorAll(".sub-menu.collapse.show")
          .forEach((collapse) => {
            if (collapse !== targetCollapse) {
              collapse.classList.remove("show");
              const relatedToggle = document.querySelector(
                `[data-bs-target="#${collapse.id}"]`
              );
              relatedToggle?.setAttribute("aria-expanded", "false");
              relatedToggle
                ?.querySelector(".toggle-icon")
                ?.classList.remove("rotate");
            }
          });

        const toggleIcon = this.querySelector(".toggle-icon");
        if (toggleIcon) {
          toggleIcon.classList.toggle(
            "rotate",
            !targetCollapse.classList.contains("show")
          );
        }
      });
    });

  document.querySelectorAll(".sub-menu.collapse").forEach((collapse) => {
    collapse.addEventListener("show.bs.collapse", function () {
      document
        .querySelector(`[data-bs-target="#${this.id}"]`)
        .querySelector(".toggle-icon")
        ?.classList.add("rotate");
    });
    collapse.addEventListener("hide.bs.collapse", function () {
      document
        .querySelector(`[data-bs-target="#${this.id}"]`)
        .querySelector(".toggle-icon")
        ?.classList.remove("rotate");
    });
  });

  $("#scheduleMaintenanceModal").on("shown.bs.modal", () => {
    $("#scheduleMaintenanceVehId").select2({
      placeholder: "Select an option",
      createTag: (params) =>
        params.term.indexOf("@") === -1
          ? null
          : { id: params.term, text: params.term },
    });
  });
}

// Initialization
document.addEventListener("DOMContentLoaded", () => {
  handleSetting();
  // loadTheme();
  setupNavLinks();
  setActiveMenuLink();
  getAllVehicles();
  setTimeout(() => {
    initializeSelect2(".select2Box");
    // initializeVehicleSelect();
    intializeSelect();
    // handleMultiVehicleSlt();
    setupFileUpload();
    handleDuration("datetimes");
    handleDuration("daterange");
    populateReportsSubmenu();
    updateGauge(localStorage.getItem("overSpeedVal"));
    // handleLoader('none');
    setupEventListeners();
  }, 1000); // 1500 milliseconds = 1 seconds
});
