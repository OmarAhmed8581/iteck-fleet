/**
     * * Slider Functionality
     */

let flatData = [];
let vehicleListArray = [];

let calendar;
let date = new Date();
let year = date.getFullYear();
let month = date.getMonth();
let plusfiveYear = year + 500;
for (let i = year; i <= plusfiveYear; i++) {
    document.getElementById(
        "yearSelect"
    ).innerHTML += `<option value=${i}>${i}</option>`;
}
document.getElementById("monthSelect").value = month;

const slider = document.querySelector(".items");
let isDown = false;
let startX;
let scrollLeft;
let isScrolled = false;
6;
let moveSlider = document.getElementById('moveSlider');
let moveSliderLeftBtn = document.getElementById('moveSliderLeftBtn');

slider.addEventListener("mousedown", (e) => {
    isDown = true;
    slider.classList.add("active");
    startX = e.pageX - slider.offsetLeft;
    scrollLeft = slider.scrollLeft;
});
slider.addEventListener("mouseleave", () => {
    isDown = false;
    slider.classList.remove("active");
});
slider.addEventListener("mouseup", () => {
    isDown = false;
    slider.classList.remove("active");
});

slider.addEventListener("mousemove", (e) => {
    if (!isDown) return;
    e.preventDefault();
    const x = e.pageX - slider.offsetLeft;
    const walk = (x - startX) * 3; //scroll-fast
    slider.scrollLeft = scrollLeft - walk;
    // let butttonSlide = document.querySelector(".dayButtonSlide");
    // walk >= 0 ?
    //     butttonSlide.classList.remove(
    //         "dayButtonSlideLeft",
    //         "fa-angle-double-left"
    //     ) :
    //     butttonSlide.classList.add(
    //         "dayButtonSlideLeft",
    //         "fa-angle-double-left"
    //     );
});
moveSlider.addEventListener("click", () => {
    slider.scrollBy({ left: 200, behavior: "smooth" });
});
moveSliderLeftBtn.addEventListener("click", () => {
    slider.scrollBy({ left: -200, behavior: "smooth" });
});
// const vehiclesData = [];
const handleClick = (activeButton) => {
    const activeButtonNode = document.getElementById(`${activeButton}`);
    const allButtonNodes = document.querySelectorAll(`[id^='dayButton']`);
    const selectVehicleValue = document.querySelector('#selectVehicle').value;

    // console.log(selectVehicleValue);
    selectVehicleValue === '' ?
        showNotification('error', 'Please Select Any Vehicle') :
        allButtonNodes.forEach((buttonNode) => {
            if (buttonNode === activeButtonNode) {
                buttonNode.classList.add('active');
            } else {
                buttonNode.classList.remove('active');
            }

        });
};

function handleVehicleList() {
    let data = {
        FleetId: globalFleetId || localStorage.getItem("fleetId"),
    };
    $.ajax({
        url: API_URLS.MAINTENANCE_VEHICLE_LIST,
        type: "POST",
        data: data,
        success: function (response) {
            const vehicleSlider = document.querySelector('#vehicleSlider');
            let sliderContent = "";
            let flatData = [];
            let {
                Assigned
            } = response;

            vehicleListArray.length = 0; // Clear the array before pushing new data
            vehicleListArray.push(Assigned);

            // Flatten the data structure for easier manipulation
            Object.entries(Assigned).forEach(([key, value]) => {
                value.forEach((e) => {
                    flatData.push({
                        dateKey: key,
                        ...e,
                        dateObj: new Date(key.split("-").reverse().join(
                            "-")), // Convert to Date object for accurate comparison
                    });
                });
            });

            // Sort the flatData by date
            flatData.sort((a, b) => a.dateObj - b.dateObj);

            // Function to render data based on filter
            function renderData(filteredData) {
                sliderContent = "";
                if (filteredData.length == 0) {
                    console.log(filteredData, 'filter data is empty');
                    sliderContent += `<div class="card bg-color text-colors text-center vehSliderCard mt-3">
                                        <div class="card-body vehSliderCardBody">
                                            <h5 class="card-title text-color">No Data Found</h5>
                                        </div>
                                    </div>`
                } else {
                    // <div class="progress-value text-color">${e.percentage}%</div>
                    filteredData.forEach((e) => {
                        // console.log(e, 'e');
                        sliderContent += `
                        <div class="card bg-color text-colors text-center vehSliderCard">
                        <div class="card-body vehSliderCardBody">
                        <h5 class="card-title text-color">${e.Reg}</h5>
                        <h6 class="card-subtitle vehicleText">${e.ServicesName}</h6>
                                         <span class="vehicleText">${e.set_kilometer} Km</span>
                                         <div class="progress-custom">
                                             <div class="progress">
                                             <div class="progress-bar" role="progressbar" style="width: ${e.percentage}%"  title="${e.percentage}%" aria-valuemin="0" aria-valuemax="100"></div>
                                           </div>
                                           
                                           </div>
                                           <div class="d-block text-color vehicleText">${e.dateKey}</div>
                                           <button class="btn btn-outline-success btn-sm editSettingBtn" onclick="handleEditSchMain('${e.Reg}', '${e.ServicesName}', '${e.set_kilometer}', '${e.dateKey}','${e.V_id}','${e.ServicesTypeId}','${e.cost || ''}','${e.invoice || ''}','${e.description || ''}')" title="Edit">
                                           <i class="fas fa-pencil-alt"></i>
                                           </button>
                                           <button class="btn btn-outline-danger btn-sm" onclick="handleSchMainDelete(${e.V_id},${e.ServicesTypeId})" title="Delete">
                                           <i class="fas fa-trash-alt"></i>
                                           </button>
                                           </div>
                                           </div>
                                           <div class="cardSeparator"></div>`;
                    });
                }
                vehicleSlider.innerHTML = sliderContent;
                handleLoader("none");
            }

            // Render all data initially
            renderData(flatData);

            $('#navSearchInput').off('select2:select').on('select2:select', function (e) {
                const selectedValue = e.target.value.trim().toLowerCase();
                // console.log(selectedValue, 'selectedValue');
                const filteredData = flatData.filter((item) => {
                    return item.V_ID && item.V_ID.toLowerCase().includes(selectedValue);
                });
                renderData(filteredData);
            });
            // Clear existing events before adding new ones
            calendar.getEvents().forEach((event) => event.remove());

            // Render new events in the calendar
            for (const [key, value] of Object.entries(Assigned)) {
                const eventDate = new Date(key);
                eventDate.setHours(0, 0, 0, 0);

                if (value.length === 1) {
                    value.forEach((item) => {
                        const eventTitle = `${item.VEH_REG}`;
                        calendar.addEvent({
                            title: eventTitle,
                            start: eventDate,
                        });
                    });
                } else {
                    const firstVehno = value[0].VEH_REG;
                    const additionalEventsCount = value.length - 1;
                    const eventTitle = `${firstVehno}<br>+${additionalEventsCount} more`;
                    calendar.addEvent({
                        title: eventTitle,
                        start: eventDate,
                    });
                }
            }
        },
    });
}


function updateCalendar() {
    let selectedYear = yearSelect.value;
    let selectedMonth = monthSelect.value;

    // Set the new date to the first day of the selected month and year
    let newDate = new Date(selectedYear, selectedMonth - 1, 1);
    calendar.gotoDate(newDate); // Change calendar view to the selected date
}
yearSelect.addEventListener("change", updateCalendar);
monthSelect.addEventListener("change", updateCalendar); // Declare calendar variable in a higher scope

function intailizeAllThings() {
    document.getElementById("navSearchInput").value = "";
    handleVehicleList()
}
var calendarEl = document.getElementById("calendar");

calendar = new FullCalendar.Calendar(calendarEl, {
    headerToolbar: {
        start: "title",
        center: "",
        end: "prev,next today",
    },
    initialView: "multiMonth",
    views: {
        multiMonth: {
            type: "dayGridMonth",
            duration: {
                months: 2,
            },
        },
    },
    initialDate: new Date(),
    editable: false,
    // eventLimit: true,
    dayMaxEventRows: true,
    events: [],
    eventContent: function (arg) {
        const htmlTitle = arg.event.title.replace(/<br>/g, "<br>");
        return {
            html: htmlTitle,
        };
    },
   eventDidMount: function (info) {
        const dayCell = info.el.closest(".fc-daygrid-day");
        if (dayCell) {
            // Set background color using the primary color variable
            dayCell.style.backgroundColor = "var(--primary-color)";
            
            // Set text color with color-mix function
            dayCell.style.color = "color-mix(in srgb, var(--text-color) 50%, white 50%) !important";
        }
    },

    dateClick: function (info) {
        // Get events for the clicked date
        const clickedDateEvents = calendar.getEvents().filter(function (event) {
            return (
                FullCalendar.formatDate(event.start, {
                    year: "numeric",
                    month: "2-digit",
                    day: "2-digit",
                }) ===
                FullCalendar.formatDate(info.date, {
                    year: "numeric",
                    month: "2-digit",
                    day: "2-digit",
                })
            );
        });

        // Check if any events exist for the clicked date
        if (clickedDateEvents.length > 0) {
            // Call a function to display data for the clicked date (implement your logic here)
            console.log(info.dateStr)
            getDataForTable(info.dateStr);
            document.getElementById("getClickDate").innerHTML =
                FullCalendar.formatDate(info.date, {
                    year: "numeric",
                    month: "long",
                    day: "numeric",
                });

            $("#dateModal").modal("show");
        } else {
            showNotification("error", `No events on ${info.dateStr}`);
        }
    },
});
window.addEventListener('DOMContentLoaded', function () {
    handleVehicleList();
    calendar.render();
});

function getDataForTable(date) {
    const data = vehicleListArray[0][date];
    // console.log(data,'vehicle data);
    const rowTemplate = (item, index) => ` 
    <tr>
    <td>${item?.VEH_REG || '-'}</td>
    <td>${item?.ServicesName || '-'}</td>
    <td>${item?.set_kilometer || '-'}</td>
    </tr>`;
    const row = generateTableRows(data, rowTemplate);
    initializeDataTable('maintanancedatetable', row);
    adjustTable('maintanancedatetable');
    // const tableBody = document.getElementById("maintanancetable");
    // tableBody.innerHTML = ""; // Clear any existing rows

    // if ($.fn.DataTable.isDataTable("#maintanancedatetable")) {
    //     $("#maintanancedatetable").DataTable().clear().destroy();
    // }

    // const rows = data
    //     .map(
    //         (el) => `
    //              <tr>
    //                  <td>${el.VEH_REG}</td>
    //                  <td>${el.ServicesName}</td>
    //                  <td>${el.set_kilometer}</td>
    //                  </tr>
    //          `
    //     )
    //     .join("");
    // tableBody.innerHTML = rows;
    // $("#maintanancedatetable").DataTable({
    //     pageLength: 10,
    //     dom: "Bfrtip",
    //     buttons: [{
    //         extend: "excelHtml5",
    //         text: '<i class="bx bx-spreadsheet" style="font-size:15px"></i> Report',
    //         title: "maintanance vehicle",
    //         className: "btn btn-primary",
    //     },],
    // });
}