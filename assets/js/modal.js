const API_URLS = {
    GROUP_LIST: './controller/groupassign/group_assigned_list.php',
    GROUP_UPDATE: './controller/groupassign/group_assigned_update.php',
    GROUP_SAVE: './controller/groupassign/group_assigned_save.php',
    GROUP_VALUE: './controller/groupassign/group_assigned_value.php',
    GROUP_DELETE: './controller/groupassign/group_assigned_delete.php',
    VIEW_PRE_INFO: './controller/preinformation/viewPreInformation.php',
    PRE_INFO_DEACTIVATE: './controller/preinformation/disablePreInformation.php',
    PRE_INFO_ACTIVATE: './controller/preinformation/ActivatePreInformation.php',
    FLEET_DRIVER_DETAILS: './controller/fleetdriver/driver_details.php',
    ASSIGN_DRIVER: './controller/fleetdriver/job-assigned.php',
    EMPLOYEE_ACCEPT: './controller/fleetdriver/employeesacceptjob.php',
    EMPLOYEE_REJECT: './controller/fleetdriver/employeesrejectjob.php',
    EMPLOYEE_COMPLETE: './controller/fleetdriver/employeescompletedjob.php',
    OVERSPEED: './controller/dashboard/Fleetoverspeed.php',
    NOTIFICATIONS: './controller/dashboard/notification.php',
    ALARM_AND_ALERTS: './controller/dashboard/TotalAutoCallAlert.php',
    zoneAlert: './api/SC_RYK/zone1.php',
    VEHICLE_AND_SERVICE_TYPE: './controller/vehiclemaintenance/Get_vehicle_list.php',
    SAVE_MAINTENANCE_SCHEDULE: './controller/vehiclemaintenance/SaveMaintenanceSchedule.php',
    MAINTENANCE_LOG: `./controller/vehiclemaintenance/MaintenanceLog.php`,
    LIST_VEHICLE_EXPENSE: './controller/vehiclemaintenance/ListVehicleExpense.php',
    UPDATE_VEHICLE_EXPENSE: './controller/vehiclemaintenance/UpdateVehicleExpense.php',
    DELETE_VEHICLE_EXPENSE: './controller/vehiclemaintenance/DeleteVehicleExpense.php',
    MAINTENANCE_VEHICLE_LIST: './controller/vehiclemaintenance/MaintenanceVehicleList.php',
    Delete_Maintenance_Schedule: './controller/vehiclemaintenance/DeleteMaintenanceSchedule.php',
    Update_Maintenance_Schedule: './controller/vehiclemaintenance/UpdateMaintenanceSchedule.php',
    LIST_VEHICLE_EXPENSE_DATE: './controller/vehiclemaintenance/ListVehicleExpense.php',
    LIST_VEHICLE_EXPENSE_DATE: './controller/vehiclemaintenance/ListVehicleExpense.php',
    ZONE_WATER_BOWZER_ALL: './controller/waterbowzer/get_zone_water_bowzer_all.php',
    INSERT_ZONE_WATER_BOWZER: './controller/waterbowzer/Insert_zone_water_bowzer.php',
    GET_REVENUE_WATER_BOWZER: './controller/waterbowzer/get_revenue_water_bowzer.php',
    NOTIFICATION_SETTING: './controller/dashboard/notificationsetting.php',
    GET_NOTIFICATION_SETTING: './controller/dashboard/getNotificationSetting.php',
    GET_VEHICLE_COMPLAINTS: './controller/complain/get_vehicle_complaints.php',
    SUBMIT_COMPLAINT: 'https://iot.itecknologi.com/crm/controller/complain/submit_complaint.php',
    GET_VEHICLE_SUMMARY: './controller/analysis/GetVehicleSummary.php',
    GET_VEHICLES_BY_INSTALLATION_DAYS: './controller/analysis/GetVehiclesByInstallationDays.php'
};
let populateFleetDriver = true;
let populatePreInfo = true;
let alarmDataCheck = true;
// let preInfoData;

const statusConfig = {
    1: { class: 'text-bg-warning', text: 'Pending' },
    2: { class: 'text-bg-success', text: 'Accepted' },
    3: { class: 'text-bg-danger', text: 'Rejected' },
    default: { class: 'text-bg-info', text: 'Unknown' }
};



function makeAjaxRequest({ url, method = 'POST', data, processData = false, contentType = false, mimeType, timeout = 0, successCallback, errorCallback }) {
    handleMiniLoader('block');
    $.ajax({
        url,
        method,
        processData,
        contentType,
        mimeType,
        data,
        timeout,
        // beforeSend: () => {
        //     handleLoader('flex');
        // },
        success: (resp) => {
            try {
                if (typeof resp === 'string') resp = JSON.parse(resp);
                successCallback(resp);
            } catch (error) {
                console.error('Error in AJAX success handler:', error);
                showNotification('error', 'Failed to process response.');
            }
            handleMiniLoader('none');
        },
        // complete: () => {
        //     handleLoader('none');
        // },
        error: (xhr, status, error) => {
            console.error('AJAX error:', error);
            if (errorCallback) errorCallback(error);
            else showNotification('error', 'Request failed.');
            handleMiniLoader('none');
        }
    });
}

function validateFormFields(fields) {
    let isValid = true;
    fields.forEach(({ value
        // , errorId, errorMsg
    }) => {
        if (!value) {
            isValid = false;
        }
    });
    if (!isValid) {
        showNotification('error', 'Please fill all the fields!');
    }
    return isValid;
}

function buildFormData(fields) {
    const form = new FormData();
    Object.entries(fields).forEach(([key, value]) => form.append(key, value));
    return form;
}

function generateTableRows(data, rowTemplate) {
    return data?.map((item, index) => rowTemplate(item, index)).join('');
}

function populateLastThreeMonths() {
    const select = document.getElementById("mr-duration");
    const now = new Date();

    // Clear previous options
    select.innerHTML = `<option value="">Select duration</option>`;

    for (let i = 0; i < 12; i++) {
        const date = new Date(now.getFullYear(), now.getMonth() - i, 1);
        const month = date.toLocaleString('default', { month: 'long' }); // e.g., "May"
        const year = date.getFullYear();
        const option = document.createElement("option");
        option.value = `${date.getMonth() + 1}-${year}`; // format: MM-YYYY
        option.text = `${month} ${year}`;
        select.appendChild(option);
    }
}

// Improve the handleReportModal function
function handleReportModal(heading, type) {
    try {
        showModal('reportModal');
        document.getElementById('reportModalLabel').innerHTML = `${heading} Report`;

        const reportFields = {
            durationVehicleRange: [
                'Basic Mileage', 'Consolidated', 'Trip', 'Event', 'Fleet Summary',
                'Geo Fence', 'Geo Fence Detail', 'Geo Fence Entry/Exit', 'Idling',
                'Journey', 'Mileages', 'Mileages Summary',
                'Seat Belt Violation', 'Stop Over', 'Stop Time violation',
                'Driver Scorecard', 'Alarm Alert', 'Notification', 'Distance', 'Container Lift', 'OTC', "OTC Trip",
                'Sanitation', 'Hydrant Plant', 'Bowser Filling', 'Water Units Delivery', 'Plot Assigned Alert', 'Gomajee', 'Gomajee Montly', 'Optimum',
                , 'Daily Report Summary', 'Customize Geofence', 'Procon Engineering Details', 'Procon Engineering Summary', 'KML'

            ],
            durationVehicleRangeDuration: ['Continuous Driving'],
            vehicleOnly: ['Current Fleet'],
            durationVehicleRangeSpeed: ['OverSpeeding'],
            last3Months: ['Monthly Journey'],
            timesInput: ['Movement']
        };



        const excelOnlyReports = ["Geo Fence Entry/Exit", "OTC Trip",
            'Hydrant Plant', 'Bowser Filling', 'Water Units Delivery', 'Gomajee', 'Gomajee Montly', 'Optimum', 'KML'];
        // Reports where only PDF should be allowed
        const pdfOnlyReports = ["Daily Report Summary", 'Procon Engineering Details', 'Procon Engineering Summary'];

        const durationSelect = `
            <div class="col-md-12 mb-3">
                <select id="repSltDuration" class="form-select select2Box reportModalInput" required>
                    <option value="0">Select Duration</option>
                    <option value="Last 3 hours">Last 3 hours</option>
                    <option value="Last 6 hours">Last 6 hours</option>
                    <option value="Last 12 hours">Last 12 hours</option>
                    <option value="Last 24 hours">Last 24 hours</option>
                    <option value="Today">Today</option>
                    <option value="yesterday">Yesterday</option>
                    <option value="Last 2 days">Last 2 days</option>
                    <option value="Last 3 days">Last 3 days</option>
                    <option value="custom">Select custom</option>
                </select>
            </div>`;

        const vehicleSelect = `
            <div class="col-md-12 mb-3" style="position: relative;" id='select2-data-repSltVehicle'>
                <select id="repSltVehicle" class="form-select reportModalInput" multiple required>
                    <option value="all">Select All</option>
                </select>
            </div>`;

        const last3Month = `
            <div class="col-md-12 mb-3" style="position: relative;" id='select2-data-mr-duration'>
                <select id="mr-duration" class="form-select select2Box reportModalInput" required>
                </select>
            </div>`;

        const dateInput = `
            <div class="col-md-12 mb-3">
                <input type="text" id="datetimes" class="form-control reportModalInput" name="datetimes" required />
            </div>`;

        const durationInSecInput = `
            <div class="col-md-12 mb-3">
                <input type="number" class="form-control reportModalInput" id='rpDurationInSec' placeholder="Enter Duration in (Seconds)" required />
            </div>`;

        const speedInput = `
            <div class="col-md-12 mb-3">
                <input type="number" class="form-control reportModalInput" id='rpSpeedLimit' placeholder="Enter Speed Limit" required />
            </div>`;

        const timeInput = `
            <div class="col-md-12 mb-3" style="position: relative;" id='select2-data-mr-duration'>
                <select class="form-select select2Box reportModalInput" id='mr-time-duration'>
                    <option selected value="0"> --Select Interval--</option>
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="15">15</option>
                    <option value="20">20</option>
                    <option value="25">25</option>
                    <option value="30">30</option>
                    <option value="35">35</option>
                    <option value="40">40</option>
                    <option value="45">45</option>
                    <option value="50">50</option>
                    <option value="55">55</option>
                    <option value="60">60</option>

                </select>
            </div>`;




        // let pdfBtn = `<button type="submit" class="btn pdf-button " data-report-type="pdf">View PDF</button>
        let pdfBtn = `
        <div class="dropdown-center btn pdf-button text-white">
            <a class="dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Pdf Options
            </a>

            <ul class="dropdown-menu">
                <li><button type="submit" data-report-type="pdf" class='btn w-100 p-0'><a class="dropdown-item" >View PDF</a></button></li>
                <li><button type="submit" data-report-type="pdf-download" class='btn w-100 p-0'><a class="dropdown-item" >Download PDF</a></button></li>
            </ul>
        </div>`;
        let excelBtn = `<button type="submit" class="btn excel-button" data-report-type="xlsx">Download Excel</button>`;

        if (excelOnlyReports.includes(heading)) {
            pdfBtn = ""; // Remove PDF
        } else if (pdfOnlyReports.includes(heading)) {
            excelBtn = ""; // Remove Excel
        }

        const reportsButton = `
            <div class="modal-footer">
                <div id="generateReportBtn">
                    ${pdfBtn}
                    ${excelBtn}
                </div>
                <div class="reportAnim mt-3 w-100" id="reportAnim" style="display: none;">
                    <div class="folder">
                        <span class="folder-tab"></span>
                        <div class="folder-icn">
                            <div class="downloading">
                                <span class="custom-arrow"></span>
                            </div>
                            <div class="bar"></div>
                        </div>
                    </div>
                    <div class="generating-text">
                        Generating Report<span class="dots"><span>.</span><span>.</span><span>.</span></span>
                    </div>
                </div>
            </div>`;

        // Build modal form content based on report type
        let formContent = '';
        if (reportFields.durationVehicleRange.includes(heading)) {
            formContent = `<div class="modal-body row g-3">${durationSelect}${vehicleSelect}${dateInput}</div>${reportsButton}`;
        } else if (reportFields.durationVehicleRangeDuration.includes(heading)) {
            formContent = `<div class="modal-body row g-3">${durationSelect}${vehicleSelect}${dateInput}${durationInSecInput}</div>${reportsButton}`;
        } else if (reportFields.vehicleOnly.includes(heading)) {
            formContent = `<div class="modal-body row g-3">${vehicleSelect}</div>${reportsButton}`;
        }
        else if (reportFields.last3Months.includes(heading)) {
            formContent = `<div class="modal-body row g-3">${last3Month}${vehicleSelect}</div>${reportsButton}`;
        }
        else if (reportFields.durationVehicleRangeSpeed.includes(heading)) {
            formContent = `<div class="modal-body row g-3">${durationSelect}${vehicleSelect}${dateInput}${speedInput}</div>${reportsButton}`;
        } else if (reportFields.timesInput.includes(heading)) {
            formContent = `<div class="modal-body row g-3">${durationSelect}${vehicleSelect}${dateInput}${timeInput}</div>${reportsButton}`;
        } else {
            formContent = `${heading} Modal Form`;
        }

        document.getElementById('reportModalForm').innerHTML = formContent;

        if (reportFields.last3Months.includes(heading)) {
            populateLastThreeMonths();
        }

        // Populate vehicle options
        // const vehicleSelectElem = document.getElementById('repSltVehicle');
        // if (vehicleSelectElem && vehiclesList?.[0]) {
        //     let vehicleOptions = '';
        //     Object.entries(vehiclesList[0]).forEach(([vehicleNo, data]) => {
        //         vehicleOptions += `<option value="${data.OBJECTID},${data.V_ID}">${vehicleNo}</option>`;
        //     });
        //     vehicleSelectElem.innerHTML += vehicleOptions;
        // }
        populateVehicles('repSltVehicle');

        // Initialize dropdowns and event bindings
        handleDuration('datetimes', heading);
        intializeSelect();
        handleMultiVehicleSelect();

        // Capture button click type before submitting
        let selectedReportExtension; // default
        const form = document.getElementById('reportModalForm');

        // form.querySelectorAll('button[type="submit"]').forEach(btn => {
        //     btn.addEventListener('click', function () {
        //         selectedReportExtension = this.getAttribute('data-report-type');
        //     });
        // });

        // // Handle form submission
        // form.addEventListener('submit', function (e) {
        //     e.preventDefault();
        //     reportApiCall(selectedReportExtension, type, heading);
        // });

        form.querySelectorAll('button[type="submit"]').forEach(btn => {
            btn.onclick = function () {
                selectedReportExtension = this.getAttribute('data-report-type');
            };
        });

        // Remove previous listener if any
        if (currentFormSubmitHandler) {
            form.removeEventListener('submit', currentFormSubmitHandler);
        }

        // Add and store the new submit handler
        currentFormSubmitHandler = function (e) {
            e.preventDefault();
            reportApiCall(selectedReportExtension, type, heading);
        };
        form.addEventListener('submit', currentFormSubmitHandler);

    } catch (error) {
        handleError(error);
    }
}
function callAlarmApi() {
    if (alarmDataCheck) {
        // handleMiniLoader('block');
        const form = buildFormData({ fleetid: globalFleetId || localStorage.getItem("fleetId"), max_zone_id: 0 });
        makeAjaxRequest({
            url: API_URLS.ALARM_AND_ALERTS,
            data: form,
            successCallback: (resp) => {
                alarmDataCheck = false;
                alarmData = resp?.details || [];
                createAlarmTable();
            }
        })
        // handleMiniLoader('none');
    }
}
//create alarm table
function createAlarmTable() {
    const rowTemplate = (item, index) => ` 
            <tr>
            <td>${index + 1 || '-'} </td>
            <td>${item?.RegNum || '-'}</td>
            <td>${item?.Alert || '-'}</td>
            <td>${item?.Callstatus || '-'}</td>
            </tr>`;
    const row = generateTableRows(alarmData, rowTemplate);
    initializeDataTable('alarmNewTable', row);
    adjustTable('alarmNewTable');
}
handleAlert = 1;
let max_notify_id = 0;
let max_zone_id = 0;
let notify_count = 0;
let alert_count = 0;
let notificationsData = [];
let notificationcall;
let autocall;
let notificationCount = 0;

function createNotificationTable() {
    clearInterval(notificationcall);
    const form = buildFormData({ fleetid: globalFleetId || localStorage.getItem("fleetId") });
    $.ajax({
        url: `${API_URLS.NOTIFICATIONS}?max_notification_id=${max_notify_id}`,
        method: 'Get',
        data: form,
        processData: false,
        contentType: false,
        success: function (resp) {
            notificationCount += resp['details'].length
            document.getElementById("notificationCount").innerText = notificationCount;
            max_notify_id = resp['NotificationId'];
            notificationsData.push(resp?.details || []);
            const rowTemplate = (item, index) => `
                <tr>
            <td>${index + 1 || '-'} </td>
            <td>${item?.VehicleRegistration || '-'}</td>
            <td>${item?.NotificationTitle || '-'}</td>
            <td>${item?.NotificationText || '-'}</td>
            </tr>
            `;
            const row = generateTableRows(notificationsData[0], rowTemplate);
            initializeDataTable('notificationNewTable', row);
            adjustTable('notificationNewTable')
            adjustTable('notificationNewTable');
            if (handleAlert == '1') {
                if (resp['check'] == "1" && Array.isArray(resp.details)) {
                    resp.details.forEach(item => {
                        showNotificationAlert('success', item?.NotificationTitle, item?.NotificationText);
                    });
                }
            }
            notificationcall = setInterval(createNotificationTable, 30000);
        },
        error: function (xhr, status, error) {
            console.error('AJAX error:', error);
            showNotification('error', 'Something went wrong.');
        }
    });
}

notificationcall = setInterval(createNotificationTable, 10000)


let groupAssign = true;
function callGroupApi() {
    if (groupAssign) {
        // handleMiniLoader('block');
        const form = buildFormData({ fleetid: globalFleetId || localStorage.getItem("fleetId") });
        makeAjaxRequest({
            url: API_URLS.GROUP_LIST,
            data: form,
            successCallback: (resp) => {
                groupAssign = false;
                settingsGroupData = resp?.assignedFleetDetails || [];
                reportsList = resp?.report || [];
                createTable();
            }
        })
        // handleMiniLoader('none');
    }
}
//create setting table
function createTable() {
    const rowTemplate = (item, index) => `
        <tr>
            <td>${index + 1 || '-'}</td>
            <td>
                <div class="d-flex justify-content-evenly p-1">
                    <button class="btn btn-outline-success btn-sm editSettingBtn" onclick="handleEdit(${item?.fleetid})" title="Edit">
                        <i class="fas fa-pencil-alt"></i>
                    </button>
                    <button class="btn btn-outline-danger btn-sm" onclick="handleDelete(${item?.fleetid})" title="Delete">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            </td>
            <td>${item?.WebTrackId || '-'}</td>
            <td>${item?.WebTrackPassword || '-'}</td>
            <td>${item?.status || '-'}</td>
            <td>${item?.GroupLimit || '-'}</td>
        </tr>
    `;

    const row = generateTableRows(settingsGroupData, rowTemplate);

    const opt = reportsList.map((item) =>
        `<option class='bg-color text-start' value="${item?.reportname}">${item?.reportname}</option>`
    ).join('');

    const reportElement = document.getElementById('reports');
    if (reportElement) {
        reportElement.innerHTML = opt;

        const $select = $('.select-multiple-3');
        if (!$select.data('multipleSelect')) {
            $select.multipleSelect({ selectAll: true, filter: true });
        } else {
            $select.multipleSelect('refresh');
        }
    }

    initializeDataTable('settingsTable', row);
    adjustTable('settingsTable');
}

// Handle Group Assign
function handleGroupAssign() {
    const formId = $('#formId').val();
    const mode = formId ? 'edit' : 'add';
    const fields = {
        WebTrackId: $('#WebTrackId').val().trim(),
        WebTrackPassword: $('#WebTrackPassword').val(),
        GroupLimit: $('#GroupLimit').val(),
        veh_id: $('#veh_id').val(),
        reports: $('#reports').val()
    };

    if (!validateFormFields(Object.entries(fields).map(([key, value]) => ({
        value
        // , errorId: `${key}ErrorMsg`, errorMsg: `${key} is required!`
    })))) {
        document.getElementById('saveSettingBtn').disabled = false;
        return;
    }

    const form = buildFormData({
        fleetid: mode === 'edit' ? formId : globalFleetId || localStorage.getItem("fleetId"),
        IsEnabled: "1",
        FleetTypeId: "1",
        ...fields
    });
    function resetForm(formId, modalLabelId, defaultLabel) {
        $(`#${formId}`)[0].reset();
        if (modalLabelId) $(`#${modalLabelId}`).text(defaultLabel);
        clearSelectedValues('select-multiple');
    };
    // handleMiniLoader('block');
    makeAjaxRequest({
        url: mode === 'edit' ? API_URLS.GROUP_UPDATE : API_URLS.GROUP_SAVE,
        data: form,
        successCallback: (resp) => {
            if (resp?.status) {
                resetForm('addEditSettingsForm', 'addEditSettingsModalLabel', 'Add Group');
                // $('#addEditSettingsModal').modal('hide');
                hideModal('addEditSettingsModal');

                groupAssign = true;
                callGroupApi();
                // showModal('settingsModal1');
                showNotification('success', `Group ${mode === 'edit' ? 'Updated' : 'Assigned'} Successfully!`);
            } else {
                $('#addEditSettingsModalLabel').text('Add Group');
                showNotification('error', resp?.message || 'Something went wrong!');
            }
            document.getElementById('saveSettingBtn').disabled = false;
        }
    });
    // handleMiniLoader('none');
}
//handle group edit
function handleEdit(id) {
    showModal('addEditSettingsModal');
    $(`#addEditSettingsForm`)[0].reset();
    $('#addEditSettingsModalLabel').text('Edit Group');
    $('#formId').val(id);
    const form = buildFormData({ fleetId: id });
    // handleMiniLoader('block');
    makeAjaxRequest({
        url: API_URLS.GROUP_VALUE,
        data: form,
        successCallback: (resp) => {
            if (resp?.success) {
                $('#WebTrackId').val(resp?.data?.WebTrackId);
                $('#WebTrackPassword').val(resp?.data?.WebTrackPassword);
                $('#GroupLimit').val(resp?.data?.GroupLimit);
                $('.select-multiple-4').multipleSelect('setSelects', (resp.data?.vehicles ?? []).map(el => el?.V_ID).filter(Boolean));
                $('.select-multiple-3').multipleSelect('setSelects', resp?.data?.report ?? []);
            } else {
                showNotification('error', resp?.message || 'Something went wrong!');
            }
        }
    });
    // handleMiniLoader('none');
}
//delete group
function handleDelete(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            const form = buildFormData({ fleetId: id });
            // handleMiniLoader('block');
            makeAjaxRequest({
                url: API_URLS.GROUP_DELETE,
                data: form,
                successCallback: (resp) => {
                    if (resp?.success) {
                        Swal.fire({ title: "Deleted!", text: "Group has been deleted.", icon: "success" });
                        groupAssign = true;
                        callGroupApi();
                    } else {
                        showNotification('error', resp?.message || 'Something went wrong!');
                    }
                    showModal('settingsModal1');
                }
            });
            // handleMiniLoader('block');
        }
    });
}
function getPreInfoData() {
    if (populatePreInfo) {
        const form = buildFormData({ fleetId: globalFleetId || localStorage.getItem("fleetId") });
        // handleMiniLoader('block');
        // Make AJAX request
        makeAjaxRequest({
            url: API_URLS.VIEW_PRE_INFO,
            data: form,
            successCallback: (resp) => {
                if (resp?.success) {
                    // Filter data based on query
                    populatePreInfo = false;
                    preInfoData = resp?.data;
                    populatePreInfoCard();
                } else {
                    // console.log(resp.error);
                }
            }
        });
        // handleMiniLoader('none');
    }
}
//populate pre-info cards
function populatePreInfoCard(query = '') {
    // Show skeleton loader
    document.getElementById('preInformationRow').innerHTML = `
        <div class="card mb-3 mt-2 shadow-sm bg-color text-color">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <h6 class="skeleton skeleton-text"></h6>
                    <p class="skeleton skeleton-text"></p>
                    <span class="skeleton skeleton-text"></span>
                    <div class="d-flex justify-content-between">
                        <span class="skeleton skeleton-text"></span>
                        <div class="w-30"></div>
                    </div>
                </div>
            </div>
        </div>
    `;

    // Filter data based on query
    const data = query
        ? preInfoData.filter(item => item.VEH_REG.toLowerCase().includes(query.toLowerCase()))
        : preInfoData;

    // Define row template for card
    const rowTemplate = (item) => `
        <div class="card mb-3 bg-color text-color mt-2 text-start shadow-sm" id="preInformationCard" style="font-size: 12px;">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <h6 class="vehicleNo">Vehicle No: ${item?.VEH_REG}</h6>
                    <p class="card-title vehicleTitle">${item?.alertname}</p>
                    <span class="text-color"><i class="fa-solid fa-comment me-1"></i>${item?.comments?.trim() || 'No Comments'}</span>
                    <div class="d-flex justify-content-between text-color">
                        <span class="card-text">${item?.start} - ${item?.end}</span>
                        <div class="w-30"></div>
                    </div>
                </div>
                <div>
                    <div class="disablePreInfoBtnContainer">
                        ${item?.statusname === 'Activated' ? `<button type='button' class='close p-0 m-0' id='disablePreInfoBtn' style='line-height: 1.5; opacity: 0.7;' onclick='deactivatePreInfo(${item?.preinformationid})'>
                            <i style="color:#df2727;" class="fa-solid fa-xmark"></i>
                        </button>` : ''}
                    </div>
                    <div>
                        <button type="text" class="btn ${item?.statusname === 'Activated' ? 'btn-outline-success' : 'btn-outline-danger'} text-end" id="preInfoStatus">${item?.statusname}</button>
                    </div>
                </div>
            </div>
        </div>
    `;

    // ✅ Handle no data case
    if (!data || data.length === 0) {
        document.getElementById('preInformationRow').innerHTML = `
            <div class="text-center mt-4 text-color d-flex justify-content-center align-items-center gap-3">
                <i class="fa-solid fa-circle-exclamation fa-2x mb-0"></i>
                <p class='mb-0'>No Data Found</p>
            </div>
        `;
        return;
    }

    // Render rows
    document.getElementById('preInformationRow').innerHTML = generateTableRows(data, rowTemplate);
}

//search vehicle no. in pre-info
// function searchVehicle() {
//     if (event.key === 'Enter') {
//         event.preventDefault();
//         const searchQuery = document.getElementById('searchInput').value;
//         populatePreInfo = true;
//         populatePreInfoCard(searchQuery);
//     }
// }

let debounceTimer;
function searchVehicle() {
    clearTimeout(debounceTimer); // Clear previous timer

    debounceTimer = setTimeout(() => {
        const searchQuery = document.getElementById('searchInput').value;
        populatePreInfo = true;
        populatePreInfoCard(searchQuery);
    }, 300); // Adjust the delay as needed (300ms is typical)
}

function handlePreInfoDuration() {
    document.getElementById('duration').addEventListener('change', handleDurationChange)
    let selectDefaultDuration = document.getElementById('duration');
    selectDefaultDuration.innerHTML = `<option selected disabled value=''>Select Duration</option>`;
    const duration = [12, 24, 48, 72];
    let op = '';
    for (let i = 0; i < duration?.length; i++) {
        op += `<option class='bg-color' value=${duration[i]}>${duration[i]}hr</option>`;
    }
    document.getElementById('duration').innerHTML += op;
    selectDefaultDuration.innerHTML += `<option value='Custom'>Custom</option>`;
}
//set duration in pre-info
function handleDurationChange() {
    const durationValue = $(this).val();
    const completionTime = $('#completionTime');
    const scheduleMaintenanceDate = $('#scheduleMaintenanceDate');
    const currentDateAndTime = new Date();
    if (durationValue === 'Custom') {
        completionTime.flatpickr({
            minDate: "today",
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            time_24hr: true,
            onChange: (selectedDates, dateStr) => {
                completionTime.val(formatDateAndTime(new Date(dateStr)));
            }
        });
        completionTime.prop('disabled', false).attr('placeholder', 'Select a custom date').attr('required', true);
    } else {
        completionTime.prop('disabled', true).attr('required', false);
        const hours = { '12': 12, '24': 24, '48': 48, '72': 72 }[durationValue];
        if (hours) {
            completionTime.val(formatDateAndTime(addHours(currentDateAndTime, hours)));
        }
    }
}
function handleSchMaintDuration() {
    const schMainDurationValue = $(this).val();
    const scheduleMaintenanceDate = $('#scheduleMaintenanceDate');
    if (schMainDurationValue == 'specificDate') {
        scheduleMaintenanceDate.flatpickr({
            minDate: "today",
            dateFormat: "Y-m-d",
            onChange: (selectedDates, dateStr) => {
                scheduleMaintenanceDate.val(formattedDate(new Date(dateStr)));
            }
        });
    } else {
        scheduleMaintenanceDate.prop('disabled', true).attr('required', false);
        const months = { '3': 3, '6': 6, '9': 9, '12': 12 }[schMainDurationValue];
        if (months) {
            scheduleMaintenanceDate.val(formattedDate(addMonths(months)));
        }
    }
}
//deactivate pre-info
function deactivatePreInfo(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Deactivate it!"
    }).then((result) => {
        if (result.isConfirmed) {
            const form = buildFormData({ preinformationid: id });
            // handleMiniLoader('block');
            makeAjaxRequest({
                url: API_URLS.PRE_INFO_DEACTIVATE,
                data: form,
                successCallback: (resp) => {
                    if (resp?.success) {
                        Swal.fire({ title: "Deactivated!", text: "Pre-Information Deactivated!", icon: "success" });
                        populatePreInfo = true;
                        getPreInfoData();
                    } else {
                        showNotification('error', resp?.message || 'Something went wrong!');
                    }
                }
            });
            // handleMiniLoader('none');
        }
    });
}
//handle save pre-info
function handleSavePreInfo() {
    const saveBtn = document.getElementById('savePreInfo');
    const fields = [
        { value: $('#preInfoVehId').val() },
        { value: $('#completionTime').val() },
        { value: $('#preInfoFor').val() },
        { value: $('#duration').val() },

    ];
    if (!validateFormFields(fields)) {
        saveBtn.disabled = false;
        return;
    }
    saveBtn.disabled = true;
    const form = buildFormData({
        V_id: fields[0].value,
        end: fields[1].value,
        comments: $('#comments').val(),
        alerttype: fields[2].value,
    });
    // handleMiniLoader('block');
    makeAjaxRequest({
        url: API_URLS.PRE_INFO_ACTIVATE,
        data: form,
        mimeType: "multipart/form-data",
        successCallback: (resp) => {
            showNotification('success', resp?.message);
            // resetForm('activatePreInfoForm');
            saveBtn.disabled = false;
            // $('#activatePreInfoModal').modal('hide');
            hideModal('activatePreInfoModal');
            populatePreInfo = true;
            getPreInfoData();
            // showModal('preInfoModal');
        }
    });
    // handleMiniLoader('none');
}
function getFleetDriverData() {
    const form = buildFormData({ type: "view", fleetid: globalFleetId || localStorage.getItem("fleetId") });
    // if (populateFleetDriver) {
    // handleMiniLoader('block');
    makeAjaxRequest({
        url: API_URLS.FLEET_DRIVER_DETAILS,
        data: form,
        successCallback: (resp) => {
            if (resp?.success) {
                // populateFleetDriver = false;
                fleetDriverData = resp?.data || [];
                createFleetDriverTable();
            } else {
                console.log("Failed to load fleet driver data", resp?.message);
                fleetDriverData = []
                createFleetDriverTable();
            }
        },
        errorCallback: (err) => {
            console.error("Error fetching fleet driver data", err);
        }
    });
    // handleMiniLoader('none');
    // }
}
//create fleet driver table
function createFleetDriverTable() {
    $("#cnic").inputmask();
    $("#contact").inputmask();
    const rowTemplate = (item, index) => `
                <tr>
                    <td>${++index}</td>
                    <td class="p-1">
                        <button class="btn btn-outline-success btn-sm editSettingBtn" onclick="editFleetDriver(${item?.Driver_id})" title="Edit">
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                        <button class="btn btn-outline-danger btn-sm" onclick="deleteFleetDriver(${item?.Driver_id})" title="Delete">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                    <td>${item?.picture ? `<img src="./controller/${item.picture.split('../')[1]}" alt="${item.driver_name}" class='driverImage' height='50px' width='50px'/>` :
            `<img src="https://cdn.pixabay.com/photo/2023/02/18/11/00/icon-7797704_640.png" class='driverImage' height='50px' width='50px' alt="Profile Picture"/>`}</td>
                    <td>${item?.driver_name}</td>
                    <td>${item?.vehicleid}</td>
                    <td>${item?.contact}</td>
                    <td>${item?.cnic}</td>
                    <td>${item?.city}</td>
                    <td>${item?.email}</td>
                    <td>${item?.liencesno}</td>
                    <td>${item?.liencesexpiretime}</td>
                    <td>${item?.status ? `<span class="badge rounded-pill text-bg-success">Active</span>` : `<span class="badge rounded-pill text-bg-danger">Inactive</span>`}</td>
                </tr>
            `;
    initializeDataTable('fleetDriverTable', generateTableRows(fleetDriverData, rowTemplate), true);
    adjustTable('fleetDriverTable');
}
//fill the value of specific id when edit
function editFleetDriver(id) {
    showModal('addEditFleetDriverModal');
    // resetForm('addEditFleetDriverForm', 'addEditFleetDriverModalLabel', 'Edit Driver');
    $('#addEditFleetDriverForm')[0].reset();
    populateVehicles('vehicleNo');
    document.getElementById("statusdis").style.display = 'block';
    $('#addEditFleetDriverModalLabel').text('Edit Driver');
    const driver = fleetDriverData?.find(item => item.Driver_id == id);
    if (driver) {
        $('#fleetDriverId').val(driver.Driver_id);
        $('#driverName').val(driver.driver_name);
        $('#vehicleNo').val(driver.vehicleid);
        $('#contact').val(driver.contact);
        $('#city').val(driver.city);
        $('#cnic').val(driver.cnic);
        $('#email').val(driver.email);
        $('#licenseExpireTime').val(driver.liencesexpiretime);
        $('#licenseNo').val(driver.liencesno);
        $('#statusname').val(driver.status);
        if (driver.picture) {
            populateFileInput(`./controller/${driver.picture.split('../')[1]}`, document.getElementById("fileInput"));
        }
    }
}
//call add edit fleet driver function onclick
$('#saveDriverBtn').on('click', function () {
    addEditFleetDriver();
});
//add edit fleet driver
function addEditFleetDriver() {
    const driverId = $('#fleetDriverId').val();
    const mode = driverId ? 'edit' : 'add';
    let imageFile = $('#fileInput')[0].files[0];
    const fields = {
        driverName: $('#driverName').val().trim(),
        vehicleNo: $('#vehicleNo').val(),
        contact: $('#contact').val().trim().replace(/[-_]/g, ''),
        city: $('#city').val().trim(),
        cnic: $('#cnic').val().trim().replace(/[-_]/g, ''),
        email: $('#email').val().trim(),
        licenseExpireTime: $('#licenseExpireTime').val(),
        licenseNo: $('#licenseNo').val().trim(),
        // imageFile: $('#fileInput')[0].files[0]
    };

    if (!validateFormFields(Object.entries(fields).map(([key, value]) => ({
        value
    })))) {
        document.getElementById('saveDriverBtn').disabled = false;
        return;
    }

    document.getElementById('saveDriverBtn').disabled = true;
    const form = buildFormData({
        type: mode === 'edit' ? 'update' : 'add',
        driver_id: driverId,
        driver_name: fields.driverName,
        contact: fields.contact,
        city: fields.city,
        cnic: fields.cnic,
        email: fields.email,
        liencesexpiretime: fields.licenseExpireTime,
        liencesno: fields.licenseNo,
        reg: $('#vehicleNo option:selected').text().trim(),
        vehicle_id: fields.vehicleNo,
        fleetid: globalFleetId || localStorage.getItem("fleetId"),
        status: fields.status || '1',
        picture: imageFile
    });
    // handleMiniLoader('block');
    makeAjaxRequest({
        url: API_URLS.FLEET_DRIVER_DETAILS,
        data: form,
        mimeType: "multipart/form-data",
        successCallback: (resp) => {
            if (resp?.success) {
                populateFleetDriver = true
                getFleetDriverData();
                // $('#addEditFleetDriverModal').modal('hide');
                hideModal('addEditFleetDriverModal');
                // resetForm('addEditFleetDriverForm');
                $('#addEditFleetDriverForm')[0].reset();
                // showModal('fleetDriverModal');
                showNotification('success', `Fleet Driver ${mode === 'edit' ? 'Updated' : 'Added'} Successfully!`);
            } else {
                showNotification('error', 'Something went wrong!');
            }
            document.getElementById('saveDriverBtn').disabled = false;
        }
    });
    // handleMiniLoader('none');
}
//delete fleet driver
function deleteFleetDriver(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            const form = buildFormData({ type: "delete", driver_id: id });
            // handleMiniLoader('block');
            makeAjaxRequest({
                url: API_URLS.FLEET_DRIVER_DETAILS,
                data: form,
                successCallback: (resp) => {
                    if (resp?.success) {
                        Swal.fire({ title: "Deleted!", text: "Fleet Driver Deleted!", icon: "success" });
                        populateFleetDriver = true;
                        getFleetDriverData();
                    } else {
                        showNotification('error', resp?.message || 'Something went wrong!');
                    }
                }
            });
            // handleMiniLoader('none');
        }
    });
}
let assignDriverCheck = true;
// let assignDriverData;
function callAssignDriverApi() {
    // if (assignDriverCheck) {
    // handleMiniLoader('block');
    const form = buildFormData({ type: "view", fleetid: globalFleetId || localStorage.getItem("fleetId") });
    makeAjaxRequest({
        url: API_URLS.ASSIGN_DRIVER,
        data: form,
        mimeType: "multipart/form-data",
        successCallback: (resp) => {
            assignDriverCheck = false;
            assignDriverData = resp;
            setTimeout(() => {
                createAssignDriverTable(resp);
            }, 1000);
        }
    })
    // handleMiniLoader('none');
    // }
}
//create assign driver table
function createAssignDriverTable(assignData) {
    const rowTemplate = (item, index) => `
                <tr>
                    <td>${++index}</td>
                    <td>
                        <button class="btn btn-outline-primary d-flex" onclick="viewDriverDetails(${item?.requestid})" title="View">
                            <i class="fas fa-eye pe-1 pt-1"></i>View
                        </button>
                    </td>
                    <td>${item?.employeecode}</td>
                    <td>${item?.staffname}</td>
                    <td>${item?.department}</td>
                    <td>${item?.Jobopeningtime}</td>
                    <td>${item?.Jobclosetime}</td>
                    <td>${item?.pickup}</td>
                    <td>${item?.destination}</td>
                    <td><span class="badge badge-pill ${statusConfig[item?.status]?.class || statusConfig.default.class}">${generateStatusText(item?.status)}</span></td>
                </tr>
            `;
    initializeDataTable('assignDriverTable', generateTableRows(assignData?.data, rowTemplate));
    adjustTable('assignDriverTable');
}
//handle employee requested link
function handlefeedbacklink() {
    const textToCopy = `https://webtrack.itecknologi.com/fleet/DriverActivity/request.html?q=${document.getElementById('usernameText').innerText}`;
    Swal.fire({
        title: "Employees Requested Form Link",
        icon: "success",
        cancelButtonColor: "#d33",
        confirmButtonText: 'Copy URL'
    }).then((result) => {
        if (result.isConfirmed) {
            navigator.clipboard.writeText(textToCopy).then(() => {
                Swal.fire({ title: "Text Copied!", text: "The text has been copied to your clipboard.", icon: "success", confirmButtonText: 'Okay' });
            }).catch((err) => {
                // console.error('Error copying text:', err);
                Swal.fire({ title: "Error!", text: "Failed to copy the text. Please try again.", icon: "error", confirmButtonText: 'Okay' });
            });
        }
    });
}
function viewDriverDetails(id) {
    showModal('viewFleetDriverModal');
    const driver = assignDriverData?.data?.find(item => item.requestid == id);
    if (driver) {
        const { acceptBtn, rejectBtn, completeBtn } = {
            acceptBtn: document.getElementById('acceptDriverBtn'),
            rejectBtn: document.getElementById('rejectDriverBtn'),
            completeBtn: document.getElementById('completeDriverBtn')
        };
        acceptBtn.style.display = driver.status == 1 ? 'block' : 'none';
        rejectBtn.style.display = driver.status == 1 ? 'block' : 'none';
        completeBtn.style.display = driver.status == 2 ? 'block' : 'none';

        $('#employeeCode').val(driver.employeecode);
        $('#dept').val(driver.department);
        $('#pickupPoint').val(driver.pickup);
        $('#driverEmail').val(driver.email);
        $('#status').val(generateStatusText(driver.status));
        $('#staffName').val(driver.staffname);
        $('#jobOpenTime').val(driver.Jobopeningtime);
        $('#destination').val(driver.destination);
        $('#registration').val(driver.reg);
        $('#contactNo').val(driver.contact);
        $('#jobCloseTime').val(driver.Jobclosetime);
        $('#accNoOfPersons').val(driver.no_of_person);
        $('#viewDriverName').val(driver.driver_name);
        $('#driverDetailsId').val(driver.requestid);
    }
}
function getAllDrivers() {
    // handleMiniLoader('block');
    const form = buildFormData({ type: "view", fleetid: globalFleetId || localStorage.getItem("fleetId") });
    makeAjaxRequest({
        url: API_URLS.FLEET_DRIVER_DETAILS,
        data: form,
        mimeType: "multipart/form-data",
        successCallback: (resp) => {
            allDriversData = resp;
            const opt = allDriversData?.data.map(item =>
                `<option value="${item?.Driver_id}">${item?.driver_name}</option>`
            ).join('');
            document.getElementById('selectDriverName').innerHTML = opt;
        }
    });
    // handleMiniLoader('none');
}
function openAcceptModal() {
    const currentId = document.getElementById('driverDetailsId').value;
    showModal('assignedJobModal');
    getAllDrivers();
    const driver = assignDriverData?.data?.find(item => item?.requestid == currentId);
    if (driver) {
        $('#assignJobId').val(driver.requestid);
        $('#driverEmpCode').val(driver.employeecode);
        $('#driverEmpName').val(driver.staffname);
    }
}
function acceptDriverHandler() {
    const requestedId = $('#driverDetailsId').val();
    const driver = assignDriverData?.data?.find(item => item.requestid == requestedId);
    if (driver) {
        const form = buildFormData({
            requestid: requestedId,
            email: driver.email,
            staffname: driver.staffname,
            driver_id: $('#selectDriverName').val(),
            vehicle_id: $('#driverVehicleNo').val().trim(),
            reg: $('#driverVehicleReg').val(),
            contact: driver.contact,
            open: driver.Jobopeningtime,
            close: driver.Jobclosetime
        });
        // handleMiniLoader('block');
        makeAjaxRequest({
            url: API_URLS.EMPLOYEE_ACCEPT,
            data: form,
            mimeType: "multipart/form-data",
            successCallback: (resp) => {
                if (resp?.success) {
                    // $('#assignedJobModal').modal('hide');
                    // $('#viewFleetDriverModal').modal('hide');
                    hideModal('assignedJobModal');
                    hideModal('viewFleetDriverModal');
                    $('#viewFleetDriverModalClose').click();
                    $('#assignedJobModalClose').click();
                    showNotification('success', 'Driver Assigned Successfully!');
                    assignDriverCheck = true;
                    callAssignDriverApi();
                } else {
                    showNotification('error', resp?.message || 'Something went wrong!');
                }
            }
        });
        // handleMiniLoader('none');
    }
}
function rejectDriverHandler() {
    const requestedId = $('#driverDetailsId').val();
    const driver = assignDriverData?.data?.find(item => item.requestid == requestedId);
    if (driver) {
        const form = buildFormData({
            requestid: requestedId,
            email: driver.email,
            staffname: driver.staffname,
            contact: driver.contact,
            remark: $('#rejectComments').val() || ''
        });
        // handleMiniLoader('block');
        makeAjaxRequest({
            url: API_URLS.EMPLOYEE_REJECT,
            data: form,
            mimeType: "multipart/form-data",
            successCallback: (resp) => {
                if (resp?.success) {
                    // $('#rejectJobModal').modal('hide');
                    // $('#viewFleetDriverModal').modal('hide');
                    hideModal('rejectJobModal');
                    hideModal('viewFleetDriverModal');
                    $('#viewFleetDriverModalClose').click();
                    $('#rejectJobModalClose').click();
                    showNotification('success', 'Employee request has been rejected Successfully!');
                    assignDriverCheck = true;
                    callAssignDriverApi();
                } else {
                    showNotification('error', resp?.message || 'Something went wrong!');
                }
            }
        });
        // handleMiniLoader('none');
    }
}

function completeJobHandler() {
    const requestedId = $('#driverDetailsId').val();
    const driver = assignDriverData?.data?.find(item => item.requestid == requestedId);
    if (driver) {
        const form = buildFormData({
            requestid: requestedId,
            email: driver.email,
            staffname: driver.staffname,
            contact: driver.contact
        });
        // handleMiniLoader('block');
        makeAjaxRequest({
            url: API_URLS.EMPLOYEE_COMPLETE,
            data: form,
            mimeType: "multipart/form-data",
            successCallback: (resp) => {
                if (resp?.success) {
                    // $('#viewFleetDriverModal').modal('hide');
                    hideModal('viewFleetDriverModal');
                    $('#viewFleetDriverModalClose').click();
                    showNotification('success', 'Employee request has been completed Successfully!');
                    assignDriverCheck = true;
                    callAssignDriverApi();
                } else {
                    showNotification('error', resp?.message || 'Something went wrong!');
                }
            }
        });
        // handleMiniLoader('none');
    }
}
function resetDriverHandler() {
    $('#rejectComments').val('');
}
//handle set over speed
function setOverSpeedHandler() {
    const input = document.getElementById('value-input').value;
    // handleMiniLoader('block');
    makeAjaxRequest({
        url: `${API_URLS.OVERSPEED}?overspeed=${input}`,
        method: 'GET',
        successCallback: (resp) => {
            showNotification(resp.status ? 'success' : 'error', resp.messages);
            // $('#setOverspeed').modal('hide');
            hideModal('setOverspeed');

        }
    });
    // handleMiniLoader('none');
}
function updateLabel(value, containerClass) {
    if (!value || !containerClass) {
        return;
    } else {
        document.querySelector(`.${containerClass}`).innerHTML = value;
    }
};
function generateGroupLimit() {
    let selectDefaultGroupLimit = document.getElementById('GroupLimit');
    selectDefaultGroupLimit.innerHTML = `<option selected disabled value=''>Select Group Limit</option>`;
    let opt = '';
    for (let i = 0; i <= 5; i++) {
        opt += `<option class='bg-color' value=${i}>${i}</option>`
    }
    document.getElementById('GroupLimit').innerHTML += opt;
};
function getVehiclesAndServices() {
    let vehicleSelect = document.getElementById('scheduleMaintenanceVehId');
    let serviceSelect = document.getElementById('scheduleMaintenanceservType');
    let vehOpt = '';
    let serviceOpt = '';
    const form = buildFormData({ FleetId: globalFleetId || localStorage.getItem("fleetId") });
    makeAjaxRequest({
        url: API_URLS.VEHICLE_AND_SERVICE_TYPE,
        data: form,
        successCallback: (resp) => {
            servicesData = resp?.Services_type;
            schMainVehiclesData = resp?.Vehicle_list;
            servicesData?.forEach((item, index) => {
                serviceOpt += `<option class="selectVehicle" value = ${item?.ServicesTypeId} > ${item?.ServicesName}</option > `;
            })
            serviceSelect.innerHTML += serviceOpt;
            schMainVehiclesData?.forEach((item, index) => {
                vehOpt += `<option class="selectVehicle" value = ${item?.['VEHICLE #']
                    } > ${item?.VEH_REG}</option > `;
            })
            vehicleSelect.innerHTML += vehOpt;
        }
    })
}
function handleService() {
    let selectedService = $('#scheduleMaintenanceservType').val();
    let schMainOtherServiceContainer = document.getElementById('schMainOtherServiceContainer');
    if (selectedService == 3) {
        schMainOtherServiceContainer.classList.remove('d-none');
    } else {
        schMainOtherServiceContainer.classList.add('d-none');
    }
};

function handleScheduleMaintenanceDuration() {
    document.getElementById('scheduleMaintenanceDuration').addEventListener('change', handleSchMaintDuration)
    let selectSchMainDefaultDuration = document.getElementById('scheduleMaintenanceDuration');
    selectSchMainDefaultDuration.innerHTML = `<option selected disabled value=''>Select Duration</option>`;
    const schMainDuration = [3, 6, 9, 12];
    let schMainOpt = '';
    // for (let i = 0; i < schMainDrequest.htmluration?.length; i++) {
    for (let i = 0; i < schMainDuration?.length; i++) {
        schMainOpt += `<option class='bg-color' value=${schMainDuration[i]}>After ${schMainDuration[i]} months</option>`;
    }
    document.getElementById('scheduleMaintenanceDuration').innerHTML += schMainOpt;
    selectSchMainDefaultDuration.innerHTML += `<option value='specificDate'>Select a Specific Date</option>`;
}

function handlesaveScheduleMaintenance() {
    document.getElementById('saveScheduleMaintenance') = true;

    const fields = {
        scheduleMaintenanceVehId: $('#scheduleMaintenanceVehId').val(),
        scheduleMaintenanceservType: $('#scheduleMaintenanceservType').val(),
        scheduleMaintenanceDuration: $('#scheduleMaintenanceDuration').val(),
        scheduleMaintenanceDate: $('#scheduleMaintenanceDate').val(),
        customRange: $('#customRange').val()
    };

    // Step 1: Validate basic required fields (except Duration & Date)
    const requiredFields = [
        { value: fields.scheduleMaintenanceVehId },
        { value: fields.scheduleMaintenanceservType }
    ];

    if (!validateFormFields(requiredFields)) {
        document.getElementById('saveScheduleMaintenance').disabled = false;
        return;
    }

    // Step 2: Validate that either Date OR Duration is provided
    if ((fields.scheduleMaintenanceDuration === "" || fields.scheduleMaintenanceDuration == 0) && fields.scheduleMaintenanceDate === "") {
        showNotification("error", "Please select either Maintenance Duration or Maintenance Date!");
        document.getElementById('saveScheduleMaintenance').disabled = false;
        return;
    }

    // Step 3: Proceed with submission
    let otherService = $('#schMainOtherService').val();
    const form = buildFormData({
        mileages: fields.customRange,
        MaintenanceEnd: fields.scheduleMaintenanceDate,
        ServiceTypeId: fields.scheduleMaintenanceservType,
        FleetId: globalFleetId || localStorage.getItem("fleetId"),
        veh_id: fields.scheduleMaintenanceVehId,
        vehicles_reg: $('#scheduleMaintenanceVehId option:selected').text().trim().split(' ').join(),
        service_name: otherService,
    });

    makeAjaxRequest({
        url: API_URLS.SAVE_MAINTENANCE_SCHEDULE,
        data: form,
        successCallback: (resp) => {
            if (resp?.success) {
                hideModal('scheduleMaintenanceModal');
                $('#scheduleMaintenanceForm')[0].reset();
                $('#scheduleMaintenanceVehId').val(null).trigger("change");
                showNotification('success', resp?.message);
            } else {
                showNotification('error', resp?.message || 'Something went wrong!');
            }
            document.getElementById('saveScheduleMaintenance').disabled = false;
        }
    });
}

function schMaintenanceReset() {
    $('#scheduleMaintenanceForm')[0].reset();
    // clearSelectedValues('select2');
    $('#scheduleMaintenanceVehId').val(null).trigger("change");
}
function getMaintenanceLog() {
    const form = buildFormData({ FleetId: globalFleetId || localStorage.getItem("fleetId") });
    makeAjaxRequest({
        url: API_URLS.MAINTENANCE_LOG,
        data: form,
        successCallback: (resp) => {
            maintenanceLogData = resp || [];
        }
    });
}
function createScheduleVehicleTable() {
    if (!Array.isArray(maintenanceLogData) || maintenanceLogData.length === 0) {
        return;
    }

    const rowTemplate = (item, index) => `
        <tr>
            <td>${index + 1}</td>
            <td>${item?.Reg || '-'}</td>
            <td>${item?.MaintenaceStart || '-'}</td>
            <td>${item?.MaintenaceEnd || '-'}</td>
            <td>${item?.ServicesName || '-'}</td>
            <td>${item?.Mileages || '-'}</td>
            <td>${item?.percentage || '-'}</td>
        </tr>`;

    const rows = generateTableRows(maintenanceLogData, rowTemplate);
    setTimeout(() => {
        const table = document.getElementById('scheduleVehicleTable');
        if (!table) {
            console.error('Table element with ID "scheduleVehicleTable" not found in the DOM.');
            return;
        }
        // extend: "excelHtml5",
        //     text: '<i class="bx bx-spreadsheet" style="font-size:15px"></i> Report',
        //         title: "maintanance vehicle",
        //             className: "btn btn-primary",
        initializeDataTable('scheduleVehicleTable', rows, true, 'Report', 'btn-success');
        adjustTable('scheduleVehicleTable');
    }, 100);
}

// let maintenanceExpenseCheck = true;
// function getMaintenanceExpenseData(fields) {
//     // if (maintenanceExpenseCheck) {
//     const [starttime, endtime] = fields?.daterange.split(" - ");
//     const form = buildFormData({
//         fleetid: '62',
//         Vehicle_id: fields?.expHistoryVehId,
//         starttime: starttime,
//         endtime: endtime
//     });
//     makeAjaxRequest({
//         url: API_URLS.LIST_VEHICLE_EXPENSE_DATE,
//         data: form,
//         successCallback: (resp) => {
//             maintenanceExpenseCheck = false;
//             maintenanceExpense = resp?.data || [];
//             createMaintenanceExpenseTable();
//         }
//     })
//     // }
// }
function getMaintenanceExpenseData(fields) {
    const [starttime, endtime] = fields?.daterange.split(" - ");
    const form = buildFormData({
        fleetid: globalFleetId || localStorage.getItem("fleetId"),
        Vehicle_id: fields?.expHistoryVehId,
        starttime: starttime,
        endtime: endtime
    });
    makeAjaxRequest({
        url: API_URLS.LIST_VEHICLE_EXPENSE_DATE,
        data: form,
        successCallback: (resp) => {
            maintenanceExpenseCheck = false;
            maintenanceExpense = resp?.data || [];
            createMaintenanceExpenseTable();
        }
    })
}
// function createMaintenanceExpenseTable() {

//     // Destroy existing DataTable if it exists
//     if ($.fn.DataTable.isDataTable('#maintenanceExpenseTable')) {
//         $('#maintenanceExpenseTable').DataTable().destroy();
//     }

//     // Clear existing rows from the table
//     $('#maintenanceExpenseTable tbody').empty();

//     const rowTemplate = (item, index) => {
//         let docFormat = '';
//         let iconClass = 'fa-file'; // Default icon

//         if (item?.invoicedocument) {
//             const fileName = item.invoicedocument;
//             const docExt = fileName.slice(fileName.lastIndexOf('.') + 1);
//             docFormat = docExt.toLowerCase();

//             if (docFormat === 'jpg' || docFormat === 'jpeg' || docFormat === 'png') {
//                 iconClass = 'fa-image';
//             } else if (docFormat === 'doc' || docFormat === 'docx' || docFormat === 'txt') {
//                 iconClass = 'fa-file';
//             } else if (docFormat === 'pdf') {
//                 iconClass = 'fa-file-pdf';
//             }
//         }

//         const iconElement = `<i class="fa-regular ${iconClass} expMainIcon" style="font-size: 15px"></i>`;

//         return `
//             <tr>
//                 <td>${item?.date || '-'}</td>
//                 <td>${item?.vehicle_reg || '-'}</td>
//                 <td>${item?.ServicesName || '-'}</td>
//                 <td>${item?.invoiceamount || '-'}</td>
//                 <td><a href="https://webtrack.itecknologi.com/fleet/${item?.invoicedocument}" download>${iconElement}</a></td>
//                 <td>${item?.description || '-'}</td>
//                 <td class="p-1">
//                     <button class="btn btn-outline-success btn-sm editSettingBtn" onclick="handleExpenseEdit(${item?.expenseid})" title="Edit">
//                         <i class="fas fa-pencil-alt"></i>
//                     </button>
//                     <button class="btn btn-outline-danger btn-sm" onclick="handleExpenseDelete(${item?.expenseid})" title="Delete">
//                         <i class="fas fa-trash-alt"></i>
//                     </button>
//                 </td>
//             </tr>`;
//     };

//     const row = generateTableRows(maintenanceExpense, rowTemplate);
//     initializeDataTable('maintenanceExpenseTable', row, true, 'Report', 'btn-success');
//     adjustTable('maintenanceExpenseTable');
//     displayEnpenseTable();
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
                value
            }))
        )
    ) {
        document.getElementById("getExpenseDataBtn").disabled = false;
        return;
    }

    getMaintenanceExpenseData(fields);
    document.getElementById("getExpenseDataBtn").disabled = false;
}

function getMaintenanceExpenseData(fields) {
    const [starttime, endtime] = fields?.daterange.split(" - ");
    const form = buildFormData({
        fleetid: globalFleetId || localStorage.getItem("fleetId"),
        Vehicle_id: fields?.expHistoryVehId,
        starttime: starttime,
        endtime: endtime
    });
    makeAjaxRequest({
        url: API_URLS.LIST_VEHICLE_EXPENSE_DATE,
        data: form,
        successCallback: (resp) => {
            maintenanceExpenseCheck = false;
            maintenanceExpense = resp?.data || [];
            createMaintenanceExpenseTable();
        }
    })
}

function createMaintenanceExpenseTable() {
    // Destroy existing DataTable if it exists
    if ($.fn.DataTable.isDataTable('#maintenanceExpenseTable')) {
        $('#maintenanceExpenseTable').DataTable().destroy();
    }

    // Clear existing rows from the table
    $('#maintenanceExpenseTable tbody').empty();
    $('#maintenanceExpenseTable tfoot').remove(); // Remove existing footer if any

    const rowTemplate = (item, index) => {
        let docFormat = '';
        let iconClass = 'fa-file'; // Default icon

        if (item?.invoicedocument) {
            const fileName = item.invoicedocument;
            const docExt = fileName.slice(fileName.lastIndexOf('.') + 1);
            docFormat = docExt.toLowerCase();

            if (docFormat === 'jpg' || docFormat === 'jpeg' || docFormat === 'png') {
                iconClass = 'fa-image';
            } else if (docFormat === 'doc' || docFormat === 'docx' || docFormat === 'txt') {
                iconClass = 'fa-file';
            } else if (docFormat === 'pdf') {
                iconClass = 'fa-file-pdf';
            }
        }

        const iconElement = `<i class="fa-regular ${iconClass} expMainIcon" style="font-size: 15px"></i>`;

        return `
            <tr>
                <td>${item?.date || '-'}</td>
                <td>${item?.vehicle_reg || '-'}</td>
                <td>${item?.ServicesName || '-'}</td>
                <td>${item?.invoiceamount || '-'}</td>
                <td><a href="https://webtrack.itecknologi.com/fleet/${item?.invoicedocument}" download>${iconElement}</a></td>
                <td>${item?.description || '-'}</td>
                <td class="p-1">
                    <button class="btn btn-outline-success btn-sm editSettingBtn" onclick="handleExpenseEdit(${item?.expenseid})" title="Edit">
                        <i class="fas fa-pencil-alt"></i>
                    </button>
                    <button class="btn btn-outline-danger btn-sm" onclick="handleExpenseDelete(${item?.expenseid})" title="Delete">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>`;
    };

    // Calculate grand total
    const grandTotal = maintenanceExpense.reduce((sum, item) => {
        const amount = parseFloat(item?.invoiceamount) || 0;
        return sum + amount;
    }, 0).toFixed(2);

    // Add footer with grand total
    const footer = `
        <tfoot>
            <tr>
                <th colspan="3" style="text-align:left">Grand Total:</th>
                <th>${grandTotal}</th>
                <th colspan="3"></th>
            </tr>
        </tfoot>
    `;

    // Append footer to table
    $('#maintenanceExpenseTable').append(footer);

    const row = generateTableRows(maintenanceExpense, rowTemplate);
    initializeDataTable('maintenanceExpenseTable', row, true, 'Report', 'btn-success');
    adjustTable('maintenanceExpenseTable');
    displayEnpenseTable();
}

function handleExpenseEdit(id) {
    const expense = maintenanceExpense?.find((item) => item?.expenseid == id);
    showModal('editMaintenanceModal');
    if (expense) {
        $('#expenseId').val(expense.expenseid);
        $('#expMainInoviceAmount').val(expense.invoiceamount);
        $('#expMainDescription').val(expense.description);
        // if (expense.invoicedocument) {
        //     $('#expMainImage').val(expense.invoicedocument);
        // }
    }
}
function handleExpenseDelete(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            const form = buildFormData({
                expenseid: id,
            })
            makeAjaxRequest({
                url: API_URLS.DELETE_VEHICLE_EXPENSE,
                data: form,
                successCallback: (resp) => {
                    if (resp?.status) {
                        Swal.fire({ title: "Deleted!", text: "Fleet Driver Deleted!", icon: "success" });
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        showNotification('error', resp?.message || 'Something went wrong!');
                    }
                }
            });
        }
    });
};
function updateExpMainHandler() {
    document.getElementById('updateExpMainBtn').disabled = true;
    const expenseId = $('#expenseId').val();
    let imageFile = $('#expMainImage')[0].files[0];

    const fields = {
        expMainInoviceAmount: $('#expMainInoviceAmount').val().trim(),
        expMainDescription: $('#expMainDescription').val(),
        imageFile: imageFile,
    };

    if (!validateFormFields(Object.entries(fields).map(([key, value]) => ({
        value
    })))) {
        document.getElementById('updateExpMainBtn').disabled = false;
        return;
    }

    const form = buildFormData({
        invoiceamount: fields.expMainInoviceAmount,
        document: imageFile,
        description: fields.expMainDescription,
        expenseid: expenseId,
        FleetId: globalFleetId || localStorage.getItem("fleetId"),
    });

    makeAjaxRequest({
        url: API_URLS.UPDATE_VEHICLE_EXPENSE,
        data: form,
        successCallback: (resp) => {
            if (resp?.success) {
                // $('#editMaintenanceModal').modal('hide');
                hideModal('editMaintenanceModal');
                $('#editExpenseMaintenanceForm')[0].reset();
                showNotification('success', resp?.message);
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                showNotification('error', 'Something went wrong!');
            }
            document.getElementById('updateExpMainBtn').disabled = false;
        }
    });
}
function handleSchMainDelete(vehId, servTypeId) {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            const form = buildFormData({
                veh_id: vehId,
                ServiceTypeId: servTypeId,
            });
            makeAjaxRequest({
                url: API_URLS.Delete_Maintenance_Schedule,
                data: form,
                successCallback: (resp) => {
                    if (resp?.success) {
                        Swal.fire({ title: "Deleted!", text: resp?.message, icon: "success" });
                    } else {
                        showNotification('error', resp?.message || 'Something went wrong!');
                    }
                }
            });
        }
    });
}
function handleEditSchMain(Reg, ServicesName, set_kilometer, dateKey, V_id, ServicesTypeId) {
    showModal('editScheduleMaintenanceModal');
    $('#scheduleMaintenanceForm')[0].reset();
    document.getElementById("editSchMainVehicleId").value = V_id;
    document.getElementById("editSchMainVehicleReg").value = Reg;
    document.getElementById("editSchMainServType").value = ServicesName;
    document.getElementById("editSchMainServTypeId").value = ServicesTypeId;
    document.getElementById("editScheduleMaintenanceDate").value = dateKey;
    document.getElementById("editScheduleMaintenanceCustomRange").value = set_kilometer;
    document.getElementById("editScheduleMaintenanceRangeLabel").textContent = set_kilometer;
}
function updateSchMain() {
    document.getElementById('updateMainSchBtn').disabled = true;
    let vehicleid = $("#editSchMainVehicleId").val();
    let vehicleReg = $("#editSchMainVehicleReg").val();
    let servTypeId = $("#editSchMainServTypeId").val();
    let Date = $("#editScheduleMaintenanceDate").val();
    let customRange = $("#editScheduleMaintenanceCustomRange").val();
    let invoicecost = $("#schMainInoviceAmount").val();
    let invoicefile = $("#schMainImage")[0].files[0];
    let Description = $("#schMainDescription").val();
    if (!invoicecost || invoicecost == "" || invoicecost == 0 || !invoicefile || invoicefile == undefined || !Description || Description == "") {
        showNotification("error", "Please fill all the fields!");
        document.getElementById('updateMainSchBtn').disabled = false;
        return;
    } else {
        let checkfile = invoiceFiles(invoicefile);
        if (!checkfile) {
            document.getElementById('updateMainSchBtn').disabled = false;
            return
        } else {
            const form = buildFormData({
                mileages: customRange,
                MaintenanceEnd: Date,
                ServiceTypeId: servTypeId,
                FleetId: globalFleetId || localStorage.getItem("fleetId"),
                veh_id: vehicleid,
                vehicles_reg: vehicleReg,
                cost: invoicecost,
                document: invoicefile,
                description: Description,
            })
            makeAjaxRequest({
                url: API_URLS.Update_Maintenance_Schedule,
                data: form,
                successCallback: (resp) => {
                    if (resp?.success) {
                        hideModal('editScheduleMaintenanceModal')
                        $('#editScheduleMaintenanceForm')[0].reset();
                        showNotification('success', resp?.message);
                    } else {
                        showNotification('error', 'Something went wrong!');
                    }
                    document.getElementById('updateMainSchBtn').disabled = false;
                }
            })
        }
    }
}


function callZoneAlertApi() {
    const form = buildFormData({
        FleetId: globalFleetId || localStorage.getItem("fleetId"),
    });

    makeAjaxRequest({
        url: API_URLS.zoneAlert,
        data: form,
        successCallback: (response) => {
            let data = typeof response === "string" ? JSON.parse(response) : response;
            let rowCount = 1;
            let hasData = false;
            let row = ""
            for (const zoneName in data) {
                if (data.hasOwnProperty(zoneName) && data[zoneName].length > 0) {
                    hasData = true;
                    data[zoneName].forEach((zone) => {
                        row += `<tr>
                            <td class='text-center'>${rowCount++}</td>
                            <td class='text-center'>${zone.reg}</td>
                            <td class='text-center'>${zoneName}</td>
                            <td class='text-center'>${zone.alerttime}</td>
                        </tr>`;
                    });
                }
            }
            initializeDataTable("getZoneAlertTable", row);
            adjustTable('getZoneAlertTable');
        }
    });
}


function callRedoData() {
    let row = "";
    initializeDataTable('redoScheduleTable', row);
}

function populateNrVehicles() {
    let nrVehicleList = statHandlers.total_nr.data() || {};
    let opt = ``;
    for (let vehicleId in nrVehicleList) {
        let vehicle = nrVehicleList[vehicleId];
        opt += `<option value="${vehicleId}">${vehicle.VEH_REG}</option>`;
    }
    $(".nrSelectBox").html(opt);
    if ($(".nrSelectBox").data('multipleSelect')) {
        $(".nrSelectBox").multipleSelect('destroy');
    }
    $(".nrSelectBox").multipleSelect({ selectAll: true, filter: true });
}

function resetNrVehicleSelection() {
    // Destroy the existing multipleSelect plugin instance, if it exists
    if ($(".nrSelectBox").data('multipleSelect')) {
        $(".nrSelectBox").multipleSelect('destroy');
    }

    // Reinitialize the multipleSelect plugin with default (no selection)
    $(".nrSelectBox").multipleSelect({ selectAll: true, filter: true });

    // Clear any existing selections
    $(".nrSelectBox").multipleSelect('setSelects', []);
}


function initializeRedoModal() {
    showModal('redoScheduleModal')
    callRedoData();
    populateNrVehicles();
}

// const addRedoBtn = document.getElementById('addRedoBtn');
// addRedoBtn.addEventListener('click', () => {
//     document.getElementById('handleRedoScheduleModalLabel').textContent = 'Add Redo Schedule';
//     document.getElementById('redoScheduleForm').reset();
//     clearSelectedValues('select-multiple');
//     showModal('handleRedoScheduleModal');
//     populateVehicles('sltNrVehicle');
// });
function initializeCustomTripRange() {
  console.log('custom trip date range initialized!');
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
const myModalEl = document.getElementById('customTripModal');
    myModalEl?.addEventListener('shown.bs.modal', () => {

        var customTripDateRange = $(`input[name="customTripDateRange"]`);
        console.log(customTripDateRange,'customTripDateRange');
  customTripDateRange.daterangepicker({
      timePicker: true,
      autoUpdateInput: false, // Start with empty input
      locale: {
      format: "MM/DD/YYYY hh:mm A",
      cancelLabel: "Clear", // Adds a clear button
    },
  });

  // When user selects a range, update the input value
  customTripDateRange.on("apply.daterangepicker", function (ev, picker) {
    $(this).val(
      picker.startDate.format("MM/DD/YYYY hh:mm A") +
        " - " +
        picker.endDate.format("MM/DD/YYYY hh:mm A")
    );
  });

  // When user clicks cancel, clear the input
  customTripDateRange.on("cancel.daterangepicker", function (ev, picker) {
      $(this).val("");
    });
});
}
document.addEventListener("DOMContentLoaded", () => {
    getMaintenanceLog();
    createSettingsModal();
    createAddEditSettingsModal();
    createAnalysisChartModal();
    // createNotificationModal();
    createSetOverspeedModal();
    createReportModal();
    createCustomTripModal();
    initializeCustomTripRange();
    createFleetDriverModal();
    createViewFleetDriverModal();
    createAddEditFleetDriverModal();
    createPortalSettingsModal();
    createCustomerComplainModal();
    createReportingVehicleModal();
    createReqReportModal();
    createZoneAlertModal();
    createAlarmModal();
    createRedoScheduleModal();
    zoneDataModal();
    createScheduleVehicleModal();
    createFleetGaugeModal();
});


// Customize Report
const dummyDataItems = [
    { label: "Make", value: "Make" },
    { label: "Model", value: "Model" },
    { label: "Year", value: "Year" },
    { label: "DOI", value: "doi" },
    { label: "Overspeed", value: "Overspeed" },
    { label: "Idling", value: "idleing" },
    { label: "Harsh Brake", value: "Harshbrake" },
    { label: "Max Overspeed", value: "Max overspeed" },
    { label: "Mileages", value: "mileages" },
    { label: "Fuel Cost", value: "fuelcost" },
    { label: "Fuel Burned", value: "fuelburned" },
    { label: "User Name", value: "Username" }
];

// function populateMultipleSelect({
//     selector,
//     data,
//     getValue,
//     getLabel,
//     checkAll = false
// }) {
//     const $select = $(selector);
//     const selectorId = $select[0].id;
//     if (!$select.length || !Array.isArray(data)) return;

//     $select.multipleSelect('destroy');
//     $select.html(data.map(item => `<option value="${getValue(item)}">${getLabel(item)}</option>`).join(''));
//     $select.multipleSelect({
//         selectAll: false,
//         filter: true
//     });
//     if (checkAll) $select.multipleSelect('checkAll');
// }
function populateMultipleSelect({
    selector,
    data,
    getValue,
    getLabel,
    checkAll = false
}) {
    const $select = $(selector);
    if (!$select.length || !Array.isArray(data)) return;

    const selectorId = $select[0].id;

    // Destroy previous instance
    $select.multipleSelect('destroy');

    // Populate options
    $select.html(
        data.map(item =>
            `<option value="${getValue(item)}">${getLabel(item)}</option>`
        ).join('')
    );
    let config;
    if (selectorId == 'customizeReportSaveVehId') {
        config = {
            selectAll: true,
            filter: true
        };
    } else {
        // Build base config
        config = {
            selectAll: false,
            filter: true
        };
    }

    // Apply max 7 selections only for specific select ID
    if (selectorId === "customizeReportSaveDataItems") {
        $("#customizeReportIdleingFieldInputContainer").addClass("d-none");
        $("#c").addClass("d-none");
        config.onClick = function (view) {
            const selectedCount = $select.multipleSelect('getSelects').length;
            const selectedValues = $select.multipleSelect('getSelects');

            if (selectedCount > 7) {
                $select.multipleSelect(
                    'setSelects',
                    $select.multipleSelect('getSelects').filter(v => v !== view.value)
                );

                showNotification("error", "You can select a maximum of 7 options only.");
            }
            if (selectedValues.includes("idleing")) {
                $("#customizeReportIdleingFieldInputContainer").removeClass("d-none");
                $("#customizeReportIdleingFieldInput").attr("required", true);
            } else {
                $("#customizeReportIdleingFieldInputContainer").addClass("d-none");
            }
            if (selectedValues.includes("Overspeed")) {
                $("#customizeReportOverSpeedContainer").removeClass("d-none");
                $("#customizeReportOverSpeed").attr("required", true);
            }
            else {
                $("#customizeReportOverSpeedContainer").addClass("d-none");
            }
        };
    }

    // Initialize plugin ONCE
    $select.multipleSelect(config);

    // if (checkAll) $select.multipleSelect('checkAll');
}


function customizeReportModalHandler(reportId = "") {
    if (!reportId) $('#customizeReportId').val('');
    showModal('customizeReportSaveModal');
    resetFormAndPreview();
    toggleReportButtons(false);
    populateMultipleSelect({
        selector: "#customizeReportSaveVehId",
        data: allVehicles,
        getValue: item => `${item?.OBJECTID},${item?.V_ID}`,
        getLabel: item => item?.VEH_REG
    });

    populateMultipleSelect({
        selector: "#customizeReportSaveDataItems",
        data: dummyDataItems,
        getValue: item => item?.value,
        getLabel: item => item?.label,
        checkAll: true
    });
    if (reportId) {
        const reportData = scheduleReportData?.find(report => report?.customizereportid == reportId);
        document.getElementById('generateCustomizeReportBtn').style.display = 'none';
        document.getElementById('customizeReportSaveModalLabel').textContent = `Edit ${reportData?.reportname || 'Customize'} Report`;
        if (reportData) {
            let daterange = reportData?.start && reportData?.end ? `${moment(reportData?.start).format('YYYY-MM-DD HH:mm')} - ${moment(reportData?.end).format('YYYY-MM-DD HH:mm')}` : '';
            $('#customizeReportId').val(reportData?.customizereportid);
            $('#customizeReportSaveName').val(reportData?.reportname);
            $('#customizeReportSaveEmail').val(reportData?.email);

            $('#customizeReportScheduleTime').val(reportData?.scheduleTime);

            // $('#customizeReportSaveDuration').val('Custom').trigger('change');
            // $('#customizeReportSaveDaterange').val(daterange);
            if (reportData?.schedule.trim() === 'daily') {
                $('#customizeReportSaveDailyRadio').prop('checked', true);
            } else if (reportData?.schedule.trim() === 'weekly') {
                $('#customizeReportSaveWeeklyRadio').prop('checked', true);
            }
            // Populate vehicles
            if (Array.isArray(reportData?.vehicles)) {
                const selectedValues = allVehicles
                    .filter(item => reportData.vehicles.includes(item.V_ID))
                    .map(item => `${item.OBJECTID},${item.V_ID}`);
                $('#customizeReportSaveVehId').multipleSelect('setSelects', selectedValues);
            }

            // Populate data items
            if (reportData?.selecteditems) {
                $('#customizeReportSaveDataItems').multipleSelect('setSelects', reportData?.selecteditems);
                if (reportData?.selecteditems.includes("idleing")) {
                    $("#customizeReportIdleingFieldInputContainer").removeClass("d-none");
                    $("#customizeReportIdleingFieldInput").attr("required", true);
                } else {
                    $("#customizeReportIdleingFieldInputContainer").addClass("d-none");
                }
                if (reportData?.selecteditems.includes("Overspeed")) {
                    $("#customizeReportOverSpeedContainer").removeClass("d-none");
                    $("#customizeReportOverSpeed").attr("required", true);
                } else {
                    $("#customizeReportOverSpeedContainer").addClass("d-none");
                }
            }
            $('#previewReportName').text(reportData?.reportname);
            $('#previewDaterange').text(daterange);
            $('#previewerVehicleCount').text(reportData?.vehicles?.length || 0);
            $('#previewGeneratedDate').text(reportData?.scheduletime);
        }
    } else {
        document.getElementById('generateCustomizeReportBtn').style.display = 'block';
        document.getElementById('customizeReportSaveModalLabel').textContent = `Schedule Report`;
    }
    // handleCostumizeReportDuration();
}

//  function handleCostumizeReportDuration() {
//     const $durationSelect = $('#customizeReportSaveDuration');
//     $durationSelect.html(`<option value="" selected disabled>Select Duration</option>` + [12, 24, 48, 72].map(h => `<option value="${h}">${h}hr</option>`).join('') +
//         `<option value="Custom">Custom</option>`);
//     $durationSelect.on('change', handleReportDurationChange);
// }

// function handleReportDurationChange() {
//     const durationValue = $(this).val();
//     const $completionTime = $('#customizeReportSaveDaterange');
//     const previewElement = document.getElementById('previewDaterange');

//     if ($completionTime.data('daterangepicker')) {
//         $completionTime.data('daterangepicker').remove();
//         $completionTime.off('cancel.daterangepicker');
//     }

//     if (durationValue === 'Custom') {
//         $completionTime
//             .prop('disabled', false)
//             .attr('placeholder', 'Select a custom date range')
//             .attr('required', true)
//             .daterangepicker({
//                 timePicker: true,
//                 timePicker24Hour: true,
//                 showDropdowns: true,
//                 autoUpdateInput: false,
//                 locale: {
//                     format: 'YYYY-MM-DD HH:mm',
//                     cancelLabel: 'Clear',
//                     applyLabel: 'Apply'
//                 },
//                 minDate: moment()
//             }, (start, end) => {
//                 const formatted = `${start.format('YYYY-MM-DD HH:mm')} - ${end.format('YYYY-MM-DD HH:mm')}`;
//                 $completionTime.val(formatted);
//                 previewElement.textContent = `${start.format('MM/DD/YYYY hh:mm A')} - ${end.format('MM/DD/YYYY hh:mm A')}`;
//             })
//             .on('cancel.daterangepicker', () => {
//                 $completionTime.val('');
//                 previewElement.textContent = '-';
//             });
//     } else {
//         $completionTime
//             .prop('disabled', true)
//             .attr('required', false);
//         const hours = {
//             '12': 12,
//             '24': 24,
//             '48': 48,
//             '72': 72
//         } [durationValue];
//         if (hours) {
//             const start = moment();
//             const end = moment().add(hours, 'hours');
//             $completionTime.val(`${start.format('YYYY-MM-DD HH:mm')} - ${end.format('YYYY-MM-DD HH:mm')}`);
//             previewElement.textContent = `${start.format('MM/DD/YYYY hh:mm A')} - ${end.format('MM/DD/YYYY hh:mm A')}`;
//         } else {
//             $completionTime.val('');
//             previewElement.textContent = '-';
//         }
//     }
// }

function getCurrentDateTime() {
    return new Date().toISOString().slice(0, 19).replace('T', ' ');
}


function toggleReportButtons(isDisabled) {
    $('#saveCustomizeReportBtn, #generateCustomizeReportBtn').prop('disabled', isDisabled);
}

function validateEmail(email) {
    if (!email) {
        console.log('email not found');
        return false;
    }
    return /^\w+([.-]?\w+)*@\w+([.-]?\w+)*\.\w{2,}$/i.test(email?.trim());
}


// Report Handler
function handleSaveAndGenerateCustomizeReport(mode) {
    $('#customizeReportId').val() ? editMode = true : editMode = false;
    const $select = $('#customizeReportSaveDataItems');
    const selectedValues = $select.multipleSelect('getSelects');
    const fields = getCustomizeReportFields();
    const validationFields = getBaseValidationFields(fields);
    if (mode === 'save') {
        if (!validateEmail(fields.customizeReportSaveEmail)) {
            showNotification('error', 'Please enter a valid email address!');
            toggleReportButtons(false);
            return;
        }
        if (!fields.weekly && !fields.daily) {
            showNotification('error', 'Please select a schedule!');
            toggleReportButtons(false);
            return;
        }
    }
    if (fields.customizeReportSaveDataItems.length < 1) {
        showNotification('error', 'Please select atleast 1 Data item!')
        return;
    } else {
        if (selectedValues.includes("idleing")) {
            validationFields.push({
                value: fields.customizeReportIdleingFieldInput
            })
        }
        if (selectedValues.includes("Overspeed")) {
            if (!fields.customizeReportOverSpeed) {
                showNotification('error', 'Overspeed value is required!');
                return;
            }
            if (fields.customizeReportOverSpeed.length > 3) {
                showNotification('error', 'Overspeed should be under 3 digits!');
                return;
            }
        }
    }

    if (!validateFormFields(validationFields)) {
        toggleReportButtons(false);
        return;
    }

    // const [starttime, endtime] = fields.customizeReportSaveDaterange.split(' - ');
    let schedule = '';
    if (fields.weekly) schedule = 'weekly';
    if (fields.daily) schedule = 'daily';
    let overspeed = fields.customizeReportOverSpeed ? fields.customizeReportOverSpeed : '';
    let idlingduration = fields.customizeReportIdleingFieldInput ? fields.customizeReportIdleingFieldInput : '';
    toggleReportButtons(true);

    if (mode === 'save') {
        const saveReportForm = buildFormData({
            type: editMode ? 'update' : 'add',
            schedule: schedule,
            // scheduleTime: getCurrentDateTime(),
            scheduleTime: fields.customizeReportScheduleTime,
            format: 'PDF',
            fleetid: globalFleetId,
            email: fields.customizeReportSaveEmail,
            reportName: fields.customizeReportSaveName,
            overspeed: overspeed,
            idlingduration: idlingduration,
            // start: starttime,
            // end: endtime,
            selectedItems: fields.customizeReportSaveDataItems,
            // idlingduration: fields.customizeReportSaveDuration,
            vid: fields.customizeReportSaveVehId
        });
        if (editMode) {
            saveReportForm.append('customizereportid', $('#customizeReportId').val());
            editMode = false;
        }
        customizeReportSaveHandler(saveReportForm);
    } else {
        const generateReportForm = buildFormData({
            // st: starttime,
            // et: endtime,
            objectids: fields.customizeReportSaveObjID,
            vehicle_id: fields.customizeReportSaveVehId,
            selectedItems: fields.customizeReportSaveDataItems,
            reportName: fields.customizeReportSaveName,
            overspeed: overspeed,
            idlingduration: idlingduration
        });
        customizeReportGenerate(generateReportForm);
    }
}

function getCustomizeReportFields() {
    return {
        customizeReportSaveName: $('#customizeReportSaveName').val().trim(),
        customizeReportSaveVehId: $('#customizeReportSaveVehId').val().map((val) => val.split(",")[1]).join(","),
        customizeReportSaveObjID: $('#customizeReportSaveVehId').val().map((val) => val.split(",")[0]).join(","),
        customizeReportSaveDataItems: $('#customizeReportSaveDataItems').val(),
        customizeReportScheduleTime: $('#customizeReportScheduleTime').val(),

        // customizeReportSaveDuration: $('#customizeReportSaveDuration').val(),
        // customizeReportSaveDaterange: $('#customizeReportSaveDaterange').val(),
        customizeReportSaveEmail: $('#customizeReportSaveEmail').val(),
        customizeReportIdleingFieldInput: $('#customizeReportIdleingFieldInput').val(),
        customizeReportOverSpeed: $('#customizeReportOverSpeed').val(),
        // weekly: $('#customizeReportSaveWeeklyCheckbox').is(':checked') ? 'checked' : '',
        // daily: $('#customizeReportSaveDailyCheckbox').is(':checked') ? 'checked' : ''
        weekly: $('#customizeReportSaveWeeklyRadio').is(':checked'),
        daily: $('#customizeReportSaveDailyRadio').is(':checked')
    };
}

function getBaseValidationFields(fields) {
    return [{
        value: fields.customizeReportSaveName
    },
    {
        value: fields.customizeReportSaveVehId
    },
    {
        value: fields.customizeReportSaveDataItems
    },
    {
        value: fields.customizeReportScheduleTime
    }
        // {
        //     value: fields.customizeReportSaveDuration,
        //     errorMsg: 'Duration is required!'
        // },
        // {
        //     value: fields.customizeReportSaveDaterange,
        //     errorMsg: 'Date range is required!'
        // }
    ];
}

function customizeReportSaveHandler(saveReportForm) {
    makeAjaxRequest({
        url: './controller/customizereport/schedulereport.php',
        data: saveReportForm,
        successCallback: resp => {
            resetFormAndPreview();
            hideModal('customizeReportSaveModal');
            showNotification('success', 'Report saved successfully!');
            getScheduleReportLog();
            toggleReportButtons(false);
        }
    });
}

// function customizeReportGenerate(generateReportForm) {
//     makeAjaxRequest({
//         url: 'https://webtrack.itecknologi.com/fleet/controller/customizereport/generatedreport.php',
//         data: generateReportForm,
//         responseType: 'blob',
//         successCallback: resp => {

//             const url = window.URL.createObjectURL(resp);
//             const a = document.createElement('a');
//             a.href = url;
//             a.download = 'generated_report.pdf';
//             document.body.appendChild(a);
//             a.click();
//             a.remove();
//             window.URL.revokeObjectURL(url);
//             resetFormAndPreview();
//             hideModal('customizeReportSaveModal');
//             showNotification('success', 'Report generated successfully!');
//             getScheduleReportLog();
//             toggleReportButtons(false);
//         }
//     });
// }

function customizeReportGenerate(generateReportForm) {
    $.ajax({
        url: 'https://webtrack.itecknologi.com/fleet/controller/customizereport/generatedreport.php',
        method: 'POST',
        data: generateReportForm,
        processData: false,
        contentType: false,
        xhrFields: {
            responseType: 'blob'   // 👈 ensures PDF comes as a Blob
        },
        success: function (resp) {
            const url = window.URL.createObjectURL(resp);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'generated_report.pdf';
            document.body.appendChild(a);
            a.click();
            a.remove();
            window.URL.revokeObjectURL(url);

            resetFormAndPreview();
            hideModal('customizeReportSaveModal');
            showNotification('success', 'Report generated successfully!');
            getScheduleReportLog();
            toggleReportButtons(false);
        },
        error: function (xhr, status, error) {
            console.error('AJAX error:', error);
            showNotification('error', 'Failed to generate report.');
        }
    });
}


function resetFormAndPreview() {
    $('#customizeReportSaveForm')[0].reset();
    $('#customizeReportSaveVehId, #customizeReportSaveDataItems').val(null).trigger('change');
    $('#previewGeneratedDate, #previewReportName, #previewDaterange, #previewerVehicleCount').text('');
    $('#previewDataItemsTable').empty();
}

document.addEventListener("DOMContentLoaded", () => {
    document.getElementById("customizeReportSaveName").addEventListener("input", (e) => {
        document.getElementById("previewReportName").innerText = e.target.value || "Report Name";
    });
    const currentDateTime = getCurrentDateTime();
    document.getElementById("previewGeneratedDate").innerText = currentDateTime;
    // vehicle
    const selectVehicleElement = $("#customizeReportSaveVehId");
    const vehicleCountDisplay = $("#previewerVehicleCount");
    selectVehicleElement.on("change", () => {
        const selectedCount = selectVehicleElement.val() ? selectVehicleElement.val().length : 0;
        vehicleCountDisplay.text(selectedCount || "-");
    });
    //data items
    const dataItemsSelectElement = $("#customizeReportSaveDataItems");
    dataItemsSelectElement.on("change", () => {
        const selectedIds = dataItemsSelectElement.val() || [];
        const selectedItems = dummyDataItems.filter(item => selectedIds.includes(item.value.toString()));
        let tableHtml = "<thead><tr>";
        selectedItems.forEach(item => {
            tableHtml += `<th>${item.label}</th>`;
        });
        tableHtml += "</tr></thead>";
        $("#previewDataItemsTable").html(tableHtml);
    });
});

function getScheduleReportLog() {
    const form = buildFormData({
        type: "view",
        fleetid: globalFleetId
    })
    // handleMiniLoader('block');
    makeAjaxRequest({
        url: './controller/customizereport/schedulereport.php',
        method: 'POST',
        data: form,
        successCallback: async resp => {
            if (resp?.success) {
                // if (resp?.success && Array.isArray(resp?.data)) {
                    scheduleReportData = resp.data;
                // }
                await createScheduleReportTable();
            }
            else {
                scheduleReportData = [];
            }
            // handleMiniLoader('none');
        }
    });
}

function createScheduleReportTable() {
    let isDailyChecked = false;
    let isWeeklyChecked = false;
    const rowTemplate = (item, index) => {
        const isAcctiveRow = item?.isActive == 0 ? 'isActiveRowCss' : '';
        isDailyChecked = item?.schedule.trim() === 'daily';
        isWeeklyChecked = item?.schedule.trim() === 'weekly';
        return `
                <tr>
                    <td class="${isAcctiveRow}">${++index}</td>
                    <td class="${isAcctiveRow}">${item?.reportname}</td>
                    <td class="${isAcctiveRow}">${item?.email}</td>
                    <td class="${isAcctiveRow}">${item?.creationdate}</td>
                    <td class="${isAcctiveRow}">${item?.lastsenddate}</td>
                    <td class="${isAcctiveRow}">${item?.nextsenddate}</td>
                    <td class="${isAcctiveRow}">${isDailyChecked ? `<i class="fa-solid fa-check" style="color: #40e51f;"></i>` : '<i class="fa-solid fa-xmark" style="color: #fa0000;"></i>'}</td>
                    <td class="${isAcctiveRow}">${isWeeklyChecked ? `<i class="fa-solid fa-check" style="color: #40e51f;"></i>` : '<i class="fa-solid fa-xmark" style="color: #fa0000;"></i>'}</td>
                    <td class="${isAcctiveRow}">
                    ${item?.isActive == 1 ? `<button class="btn btn-outline-success btn-sm" onclick="customizeReportModalHandler(${item?.customizereportid})" title="Update">
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                        <button class="btn btn-outline-danger btn-sm" onclick="deleteScheduleReportHandler(${item?.customizereportid})" title="Delete">
                            <i class="fas fa-trash-alt"></i>
                        </button>`
                :
                `<button class="btn btn-outline-info btn-sm" onclick="renewReportHandler(${item?.customizereportid})" title="Renew Report">
                            <i class="fa-solid fa-arrow-rotate-right"></i>
                        </button>`}
                    </td>
                    <td class="${isAcctiveRow}">${item?.ExpireDate}</td>
                </tr>
            `
    };
    initializeDataTable('scheduleReportTable', generateTableRows(scheduleReportData, rowTemplate));
    adjustTable('scheduleReportTable');
}

function updateScheduleReportHandler(reportId) {

}

function deleteScheduleReportHandler(reportId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = buildFormData({
                type: "delete",
                customizereportid: reportId
            });
            makeAjaxRequest({
                url: './controller/customizereport/schedulereport.php',
                method: 'POST',
                data: form,
                successCallback: resp => {
                    if (resp?.success) {
                        showNotification('success', 'Report deleted successfully!');
                        getScheduleReportLog();
                        createScheduleReportTable();
                    } else {
                        showNotification('error', resp?.message || 'Failed to delete report.');
                    }
                }
            });
        }
    });
}
function renewReportHandler(reportId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Renew it!'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = buildFormData({
                reportid: reportId
            });
            makeAjaxRequest({
                url: './controller/customizereport/renewalReport.php',
                method: 'POST',
                data: form,
                successCallback: resp => {
                    if (resp?.status) {
                        showNotification('success', 'Report renewed successfully!');
                        getScheduleReportLog();
                    } else {
                        showNotification('error', resp?.message || 'Failed to renew report.');
                        getScheduleReportLog();
                    }
                }
            });
        }
    });
}
function handleReportingVehicleModal() {
    showModal('reportingVehicleModal');
    // createReportingVehicleTable();
    reportingVehiclesTable();
}
const reportingVehicleData = [
    { 'RegNum': 'ABC-123', 'Engine': 'EN12345', 'Chasis': 'CH67890', 'LastReportingTime': '2024-06-01 10:00:00', 'status': '1' },
    { 'RegNum': 'DEF-456', 'Engine': 'EN54321', 'Chasis': 'CH09876', 'LastReportingTime': '2024-06-01 09:30:00', 'status': '0' },
];
function getVehicleDetails(vehicleId) {
    return allVehicles.find(vehicle => vehicle.V_ID === vehicleId);
}
{/* <td class="p-1">
    ${item?.Status == "0" && item?.VehicleStatus !== "REPORTING"
            ? `<button class="btn btn-outline-success btn-sm " onclick="reportRequestModal('${item?.VEH_REG}', '${item?.VehicleId}')">
            <i class="fas fa-info-circle"></i>
            </button>`
            : "-"
        }
    </td> */}
function createReportingVehicleTable(data) {
    const rowTemplate = (item, index) => `
    <tr>
    <td>${++index}</td>
    <td>${item?.VEH_REG || "-"}</td>
    <td>${getVehicleDetails(item.VehicleId)['ENGINE'] || "-"}</td>
    <td>${getVehicleDetails(item.VehicleId)['CHASIS'] || "-"}</td>
    <td>${item?.GpsTime || "-"}</td>
    <td>${item?.VehicleStatus == "REPORTING"
            ? '<span class="badge rounded-pill text-bg-success">Reporting</span>'
            : '<span class="badge rounded-pill text-bg-danger">Not Reporting</span>'
        }</td>
    <td class="p-1">
    
    </td>
    </tr>
    `;
    // ${item?.Status == "0" && item?.VehicleStatus !== "REPORTING"
    //         ? `<button class="btn btn-outline-success btn-sm " onclick="reportRequestModal('${item?.VEH_REG}', '${item?.VehicleId}')">
    //         <i class="fas fa-info-circle"></i>
    //         </button>`
    //         : "-"
    //     }
    initializeDataTable('reportingVehicleTable', generateTableRows(data, rowTemplate), true);
    adjustTable('reportingVehicleTable');
}
function reportRequestModal(regNum, VehicleId) {
    $("#reqReportVehId").val(VehicleId);
    $("#reqReportReg").val(regNum);
    $("#reqReportContact").inputmask();
    showModal('reportRequestModal');
}
// const runningFleetGaugeData = [
//     {'Vehicle': 'ABC-123', 'Engine': 'EN12345', 'Chasis': 'CH67890', 'Ignition': 'ON', 'Speed': '20', 'GPS': '12345'},
//     {'Vehicle': 'DEF-456', 'Engine': 'EN54321', 'Chasis': 'CH09876', 'Ignition': 'ON', 'Speed': '30', 'GPS': '67890'}
// ];
// const idlingFleetGaugeData = [
//     {'Vehicle': 'ABC-123', 'Engine': 'EN12345', 'Chasis': 'CH67890', 'Ignition': 'ON', 'Speed': '20', 'GPS': '12345'},
//     {'Vehicle': 'DEF-456', 'Engine': 'EN54321', 'Chasis': 'CH09876', 'Ignition': 'ON', 'Speed': '30', 'GPS': '67890'}
// ]; 
// const stoppedFleetGaugeData = [
//     {'Vehicle': 'ABC-123', 'Engine': 'EN12345', 'Chasis': 'CH67890', 'Ignition': 'ON', 'Speed': '20', 'GPS': '12345'},
//     {'Vehicle': 'DEF-456', 'Engine': 'EN54321', 'Chasis': 'CH09876', 'Ignition': 'ON', 'Speed': '30', 'GPS': '67890'}
// ];
function handleFleetGaugeModal(type, data) {
    if (type == 0) {
        createFleetGaugeTable(data);
        $("#fleetGaugeModalLabel").text('Running Vehicles');
    } else if (type == 1) {
        createFleetGaugeTable(data);
        $("#fleetGaugeModalLabel").text('Idling Vehicles');
    } else if (type == 2) {
        createFleetGaugeTable(data);
        $("#fleetGaugeModalLabel").text('Stopped Vehicles');
    }
    else return;
    showModal('fleetGaugeModal');
}
function createFleetGaugeTable(data) {
    const rowTemplate = (item, index) => `
    <tr>
    <td>${++index}</td>
    <td>${item?.VEH_REG}</td>
    <td>${item?.Engine || "-"}</td>
    <td>${item?.Chasis || "-"} </td>
    <td>${item.Ignition == 1 ? `<span class="badge rounded-pill text-bg-success">ON</span>` : `<span class="badge rounded-pill text-bg-danger">OFF</span>`}</td>
    <td>${item?.Speed}</td>
    <td>${item?.GpsTime}</td>
    </tr>
    `;
    initializeDataTable('fleetGaugeTable', generateTableRows(data, rowTemplate), true);
    adjustTable('fleetGaugeTable');
}

function createModal(
    modalId,
    title,
    modalBodyContent,
    modalSize = "modal-md",
    iconClass = "",
    isStyle = false,
    isIcon = true,
    style = 'style="background-color:rgba(0, 0, 0, 0.18)"',
    modalFooter = "",
    submitBtn = false,
    submitBtnId = "",
    submitBtnText = "Submit",
) {
    const modalTemplate = `
        <div class="modal fade" id="${modalId}" ${isStyle ? style : ''} data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="${modalId}Label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered ${modalSize}">
                <div class="modal-content main-card bg-color">
                    <div class="modal-header">
                        <h3 class="modal-title fs-5 text-color" id="${modalId}Label">${iconClass ? `<i
                        class="fa-solid ${iconClass} icon p-2" title="${title}"></i>` : ''}${title}</h3>
                        </h3>
                        <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                        id="${modalId}Close">
                        </button>
                    </div>
                    <div class="modal-body">
                        ${modalBodyContent}
                    </div>
                    ${modalFooter ? `<div class="modal-footer"> ${modalFooter} </div>` : ''}
                </div>
            </div>
        </div>
    `;
    // Append to body if not already added
    if (!document.getElementById(modalId)) {
        document.body.insertAdjacentHTML("beforeend", modalTemplate);
    }
};
function createSettingsModal() {
    createModal(
        'settingsModal1',
        'Groups',
        `<div style='overflow-y:auto;width:100%'>
            <table class="table table-responsive align-middle" id="settingsTable" style="font-size: 12px;">
                <thead>
                    <tr>
                        <th class="text-center">S.No</th>
                        <th class="text-center">Actions</th>
                        <th class="text-center">Username</th>
                        <th class="text-center">Password</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Group Assigned Limit</th>
                    </tr>
                </thead>
                <?php include 'miniLoader.php' ?>
                <tbody class="text-center">
                </tbody>
            </table>
        </div>
        <button type="button" class="btn theme-button d-flex justify-start" id="addSettingBtn"><i
            class="fas fa-plus"></i></button>`,
        'modal-lg',
        'fa-group-arrows-rotate',
    );
    // showModal('settingsModal1');
    const addSettingBtn = document.getElementById('addSettingBtn');
    addSettingBtn.addEventListener('click', () => {
        document.getElementById('addEditSettingsModalLabel').textContent = 'Add Group';
        document.getElementById('addEditSettingsForm').reset();
        clearSelectedValues('select-multiple');
        showModal('addEditSettingsModal');
        populateVehicles('veh_id');
        generateGroupLimit();
    });
}
// function createNotificationModal() {
//     createModal(
//         'notificationNewModal',
//         'Notification Log',
//         `<div class="fleetDriverTabs">
//                     <ul class="nav nav-pills mb-3" id="notification-pills-tab" role="tablist">
//                     <li class="nav-item" role="presentation">
//                             <button class="driver-link nav-link active" id="notificationTab" data-bs-toggle="pill"
//                             data-bs-target="#notification" type="button" role="tab" aria-controls="notification"
//                                 aria-selected="true"> <i class="fa-solid fa-users-rays"> </i>
//                                 Notifications</button>
//                         </li>
//                         <li class="nav-item" role="presentation">
//                         <button class="driver-link nav-link" id="alertTabTab" data-bs-toggle="pill"
//                                 data-bs-target="#alertTab" type="button" role="tab" aria-controls="alertTab" onclick="callAlarmApi(), createAlarmTable()"
//                                 aria-selected="false"> <i class="fa-solid fa-car-on icon"></i>
//                                 Alarm Alerts</button>
//                         </li>
//                         <li class="nav-item" role="presentation" id="zoneAlertTab" style="display: none;">
//                         <button class="driver-link nav-link" id="zoneAlertTabBtn" data-bs-toggle="pill"
//                         data-bs-target="#zoneAlertTabContent" type="button" role="tab" aria-controls="zoneAlertTabBtn" onclick="callZoneAlertApi()"
//                         aria-selected="false"> <i class="fa-solid fa-circle-nodes icon"></i>
//                         Zone Alert</button>
//                         </li>
//                     </ul>
//                 </div>
//                 <div class="tab-content" id="notificationTabContent">
//                     <div class="tab-pane fade show active" id="notification" role="tabpanel"
//                         aria-labelledby="notificationTab" tabindex="0">
//                         <div style='overflow-y:auto;width:100%'>
//                             <table class="table table-responsive align-middle text-center" id="notificationNewTable"
//                                 style="font-size: 12px; width:100%;">
//                                 <thead class="text-nowrap ">
//                                     <tr>
//                                         <th class="text-center">S.No</th>
//                                         <th class="text-center">Vehicle Reg</th>
//                                         <th class="text-center" style="min-width: 80px;">Title</th>
//                                         <th class="text-center">Notification</th>
//                                     </tr>
//                                 </thead>
//                                 <?php include 'miniLoader.php' ?>
//                                 <tbody>
//                                 </tbody>
//                             </table>
//                             </div>
//                     </div>
//                     <div class="tab-pane fade" id="alertTab" role="tabpanel" aria-labelledby="alertTab"
//                         tabindex="0">
//                         <div style='overflow-y:auto;width:100%'>
//                             <table class="table" id="alarmNewTable" style="font-size: 12px;">
//                             <thead>
//                             <tr>
//                             <th>S.No</th>
//                                         <th>RegNum</th>
//                                         <th>Alert</th>
//                                         <th>Callstatus</th>
//                                     </tr>
//                                 </thead>
//                                 <?php include 'miniLoader.php' ?>
//                                 <tbody>
//                                 </tbody>
//                             </table>
//                         </div>
//                     </div>
//                     <div class="tab-pane fade" id="zoneAlertTabContent" role="tabpanel" aria-labelledby="zoneAlertTabContent"
//                     tabindex="0">
//                         <div style='overflow-y:auto;width:100%'>
//                             <table class="table table-responsive align-middle" id="getZoneAlertTable"
//                                 style="font-size: 12px; width:100%;">
//                                 <thead class="text-nowrap ">
//                                     <tr>
//                                         <th class="text-center" style="width: 10%;">S.No</th>
//                                         <th class="text-center" style="width: 30%;">Vehicle Reg</th>
//                                         <th class="text-center" style="width: 30%;">Zone Name</th>
//                                         <th class="text-center" style="width: 30%;">Alert Entry Time</th>
//                                     </tr>
//                                 </thead>
//                                 <tbody>
//                                 </tbody>
//                             </table>
//                             </div>
//                     </div>
//                     </div>`,
//         'modal-xl',
//         'fa-bell',
//     );
// };
function createViewFleetDriverModal() {
    createModal(
        'viewFleetDriverModal',
        'View Details',
        `<div class="row">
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
                </div>`,
        'modal-lg',
        iconClass = "",
        isStyle = true,
        isIcon = false,
        style = 'style="background-color:rgba(0, 0, 0, 0.18)"',
        `<button type="button" id="acceptDriverBtn" onclick="openAcceptModal()"
                    class="btn btn-outline-success">Accept</button>
                <button type="button" id="rejectDriverBtn" class="btn btn-outline-danger"
                    onclick="showModal('rejectJobModal')">Reject</button>
                <button type="button" id="completeDriverBtn" class="btn btn-outline-primary"
                    onclick="completeJobHandler()">Complete</button>`
    )
}
function createFleetDriverModal() {
    createModal(
        'fleetDriverModal',
        "Fleet Driver's",
        `  <div class="fleetDriverTabs">
        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
                            <button class="driver-link nav-link active" id="fleetDriverTab" data-bs-toggle="pill""
                                data-bs-target="#fleetDriver" type="button" role="tab" aria-controls="fleetDriver"
                                aria-selected="true"> <i class="fa-solid fa-users-rays"> </i>
                                Fleet Driver</button>
                        </li>
                        <li class="nav-item" role="presentation">
                        <button class="driver-link nav-link" id="assignDriverTab" data-bs-toggle="pill"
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
                                        <th class="text-center">S.No</th>
                                        <th class="text-center">Actions</th>
                                        <th class="text-center">Driver Image</th>
                                        <th class="text-center">Driver Name</th>
                                        <th class="text-center">Vehicle</th>
                                        <th class="text-center">Contact</th>
                                        <th class="text-center">CNIC</th>
                                        <th class="text-center">City</th>
                                        <th class="text-center">Email</th>
                                        <th class="text-center">Lisence No</th>
                                        <th class="text-center">Lisence Expire</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <?php include 'miniLoader.php' ?>
                                <tbody class="text-center">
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
                                        <th class="text-center">S.NO</th>
                                        <th class="text-center">Actions</th>
                                        <th class="text-center">Employee Code</th>
                                        <th class="text-center">Staff Name</th>
                                        <th class="text-center">Department</th>
                                        <th class="text-center">Job Opening</th>
                                        <th class="text-center">Job Close</th>
                                        <th class="text-center">Pickup Point</th>
                                        <th class="text-center">Destination</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                    </thead>
                                <?php include 'miniLoader.php' ?>
                                <tbody class="text-center">
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn theme-button d-flex justify-start" id="assignDriverBtn"
                            onclick="handlefeedbacklink()">Employee
                            Requested Link</button>
                            </div>
                </div>`,
        'modal-xl',
        'fa-users-rays',
    );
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
};
function getComplaintsData() {
    const vehicleIds = [...new Set(allVehicles.map(v => v.V_ID))];
    const form = buildFormData({
        vehicleid: vehicleIds
    });
    // const form = buildFormData({
    //     vehicleid: 345168
    // });
    makeAjaxRequest({
        url: API_URLS.GET_VEHICLE_COMPLAINTS,
        data: form,
        successCallback: (resp) => {
            if (resp?.status) {
                complaintsData = resp?.data;
                createCustomerComplainTable();
            } else {
                showNotification('error', 'No complaints found!')
            }
        }
    })
}
// <td>${item?.contact}</td>
function createCustomerComplainTable() {
    const rowTemplate = (item, index) => `
        <tr>
        <td>${++index}</td>
        <td>${item.ComplainNo || '-'}</td>
        <td>${item.Status == 1 ? `<span class="badge rounded-pill text-bg-warning">Open</span>` : `<span class="badge rounded-pill text-bg-success">Resolved</span>`}</td>
        <td>${item.VEH_REG || '-'}</td>
        <td>${item.Reason_Name || '-'}</td>
        <td>${item.Description || '-'}</td>
        <td>${item.complainlogdate || '-'}</td>
        </tr>
        `;
    initializeDataTable('customerComplainTable', generateTableRows(complaintsData, rowTemplate));
    adjustTable('customerComplainTable');
}
{/* <th>Contact#</th>
<th>Status</th> */}
function createCustomerComplainModal() {
    createModal(
        'customerComplainModal',
        'Customer Complaints',
        `<div class="row">
        <div class="col-md-12  col-md-offset-2"></div>
    <div style='overflow-y:auto;width:100%'>
        <table class="table" id="customerComplainTable" style="font-size: 12px;">
            <thead>
                <tr>
                    <th class="text-center">S.No</th>
                    <th class="text-center">Complaint#</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Vehicle#</th>
                    <th class="text-center">Reason</th>
                    <th class="text-center">Description</th>
                    <th class="text-center">Complain Log Date</th>
                </tr>
            </thead>
            <tbody class="text-center">
            </tbody>
            </table>
            </div>
</div>`,
        'modal-xl',
        'fa-comments',
    );
};

function createReqReportModal() {
    createModal(
        'reportRequestModal',
        'Complain Log',
        ` <form class="needs-validation" style="font-size:0.85rem" id="reportRequestForm">
    <input type="hidden" name="reqReportVehId" id="reqReportVehId">
    <div class="form-group mb-3">
                        <label for="" class="mb-2">Vehicle Reg#
                        </label>
                        <div>
                            <input type="text" id="reqReportReg" class="p-2 form-control form-inputs" disabled>
                            </div>
                            </div>
                    <div class="form-group mb-3">
                    <label for="" class="mb-2">Reason
                    <span class="text-primary">*</span>
                        </label>
                        <div>
                        <select class="form-control form-select" aria-label="Select Reason" required
                                id="reqReportReason" name="" placeholder="Select Reason">
                                <option value="" disabled>Select Reason</option>
                                <option value="3" selected>Vehicle not reporting</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                    <label for="" class="mb-2">Contact No.
                    <span class="text-primary">*</span>
                        </label>
                        <div>
                            <input type="text" class="form-control" id="reqReportContact" name="reqReportContact"
                                data-inputmask="'mask': '0399-9999999'" placeholder="____-_______"
                                aria-label="Mobile Number" aria-describedby="Mobile Number" maxlength="12" minlength="12"
                                required>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="" class="mb-2">Description
                            <span class="text-primary">*</span>
                            </label>
                        <div>
                            <textarea class="form-control" placeholder="Enter Description" id="reqReportDescription" required
                            style="height: 100px"></textarea>
                        </div>
                        </div>
                    <button type="submit" class="btn theme-button d-flex justify-start" id="reqReportSubmitBtn">Submit</button>
                </form>`,
        'modal-lg',
        'fa-car-on',
        isStyle = true
    );
    document.getElementById('reportRequestForm').addEventListener('submit', function (e) {
        e.preventDefault();
        document.getElementById("reqReportSubmitBtn").disabled = true;
        const V_Id = $("#reqReportVehId").val();
        const vehReg = $("#reqReportReg").val();
        const CategoryId = $("#reqReportReason").val();
        const reqReportContact = $('#reqReportContact').val().trim().replace(/[-_]/g, '');
        const Description = $("#reqReportDescription").val();
        const descriptionAndContact = Description + " " + reqReportContact;
        if (!V_Id || !vehReg || !CategoryId || !reqReportContact || !Description) {
            showNotification('error', 'Please fill out all the fields!');
            document.getElementById("reqReportSubmitBtn").disabled = false;
            return;
        }
        if (reqReportContact.length < 11) {
            showNotification('error', 'Contact No. should be of 11 digits!');
            document.getElementById("reqReportSubmitBtn").disabled = false;
            return;
        }
        const form = buildFormData({
            V_Id: V_Id,
            CategoryId: CategoryId,
            Description: descriptionAndContact,
            Code: "20390"
        });

        makeAjaxRequest({
            url: API_URLS.SUBMIT_COMPLAINT,
            data: form,
            successCallback: (resp) => {
                if (resp?.success) {
                    showNotification('success', resp?.message);
                    reportingVehiclesTable();
                } else {
                    showNotification('error', resp?.message);
                }
                $("#reportRequestForm")[0].reset();
                hideModal('reportRequestModal');
                document.getElementById("reqReportSubmitBtn").disabled = false;
            }
        })
    });
}
function createZoneAlertModal() {
    createModal(
        'zoneAlertModal',
        'Zone Alert Details',
        `<div class="row">
    <div class="col-md-12  col-md-offset-2"></div>
    <div style='overflow-y:auto;width:100%'>
    </div>
    </div>`,
        '',
        'fa-bell',
    )
}
function createAlarmModal() {
    createModal(
        'alarmModal',
        'Alarm Alerts',
        `<div class="row">
    <div class="col-md-12  col-md-offset-2"></div>
                    <div style='overflow-y:auto;width:100%'>
                        <table class="table" id="alarmTable" style="font-size: 12px;">
                            <thead>
                                <tr>
                                    <th class="text-center">S.No</th>
                                    <th class="text-center">RegNum</th>
                                    <th class="text-center">Alert</th>
                                    <th class="text-center">Callstatus</th>
                                </tr>
                            </thead>
                            <?php include 'miniLoader.php' ?>
                            <tbody class="text-center">
                            </tbody>
                            </table>
                            </div>
                            </div>`,
        'modal-xl',
        'fa-car-on',
    );
    const alarmModal = document.getElementById('alarmModal');
    alarmModal.addEventListener('shown.bs.modal', () => {
        createAlarmTable();
    });
}
function createRedoScheduleModal() {
    createModal(
        'redoScheduleModal',
        'Groups',
        `     <div style='overflow-y:auto;width:100%'>
        <table class="table table-responsive align-middle" id="redoScheduleTable" style="font-size: 12px;">
                        <thead>
                            <tr>
                                <th class="text-center">S.No</th>
                                <th class="text-center">Actions</th>
                                <th class="text-center">Reg No</th>
                                <th class="text-center">Time</th>
                                <th class="text-center">Coords</th>
                                <th class="text-center">Location</th>
                                <th class="text-center">Customer Name</th>
                                <th class="text-center">Customer No</th>
                                <th class="text-center">Status</th>
                                </tr>
                                </thead>
                        <?php include 'miniLoader.php' ?>
                        <tbody class="text-center">
                        </tbody>
                        </table>
                        </div>
                        <button type="button" class="btn theme-button d-flex justify-start" id="addRedoBtn"><i
                        class="fas fa-plus"></i></button>`,
        'modal-lg',
        'fa-group-arrows-rotate',
    );
    const addRedoBtn = document.getElementById('addRedoBtn');
    addRedoBtn.addEventListener('click', () => {
        document.getElementById('handleRedoScheduleModalLabel').textContent = 'Add Redo Schedule';
        document.getElementById('redoScheduleForm').reset();
        clearSelectedValues('select-multiple');
        showModal('handleRedoScheduleModal');
        populateVehicles('sltNrVehicle');
    });
}
function zoneDataModal() {
    createModal(
        'zoneModalData',
        'Customize Geofence',
        `   <div style='overflow-y:auto;width:100%'>
        <table class="table table-responsive align-middle" id="allZoneModal" style="font-size: 12px;">
        <thead>
                            <tr>
                                <th class="text-center" style="max-width: 50px !important;">S.No</th>
                                <th class="text-center" style="max-width: 100px !important">Action</th>
                                <th class="text-center" style="max-width: 300px !important">Zone Name</th>
                                <th class="text-center" style="max-width: 100px !important">Date Created</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                        </tbody>
                    </table>
                    </div>
                <button type="button" class="btn theme-button d-flex justify-start" id="addZoneBtn" onclick="handleAddZoneModal()"><i
                class="fas fa-plus"></i></button>`,
        'modal-xl',
        'fa-circle-nodes',
    )
};
function createScheduleVehicleModal() {
    createModal(
        'scheduleVehicleModal',
        'Schedule Vehicle',
        `  <div class="row">
                    <div class="col-md-12  col-md-offset-2"></div>
                    <div style='overflow-y:auto;width:100%'>
                        <table class="table" class="text-center" id="scheduleVehicleTable" style="font-size: 12px;">
                        <thead>
                        <tr>
                            <th class="text-center">S.No</th>
                            <th class="text-center">Vehicle#</th>
                            <th class="text-center">Maintenance Start</th>
                            <th class="text-center">Maintenance End</th>
                            <th class="text-center">Maintenance Type</th>
                            <th class="text-center">Mileages Set</th>
                            <th class="text-center">Limit % Used</th>
                        </tr>
                            </thead>
                            <tbody class="text-center">
                            </tbody>
                        </table>
                    </div>
                </div>`,
        'modal-xl',
        'fa-car-on',
    );
    const myModalEl = document.getElementById('scheduleVehicleModal');
    myModalEl.addEventListener('shown.bs.modal', () => {
        createScheduleVehicleTable();
    });
}
function createReportingVehicleModal() {
    createModal(
        'reportingVehicleModal',
        'Fleet Reporting Summary',
        `   <div class="row">
        <div class="col-md-12  col-md-offset-2"></div>
        <div style='overflow-y:auto;width:100%'>
        <table class="table text-center" id="reportingVehicleTable" style="font-size: 12px;">
                            <thead class="text-center">
                                <tr>
                                    <th class="text-center">S.No</th>
                                    <th class="text-center">Vehicle</th>
                                    <th class="text-center">Engine</th>
                                    <th class="text-center">Chasis</th>
                                    <th class="text-center">Last Reporting Time</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                            </tbody>
                        </table>
                        </div>
                        </div>`,
        'modal-xl',
        'fa-car-on',
    )
}
function createFleetGaugeModal() {
    createModal(
        'fleetGaugeModal',
        '',
        `  <div class="row">
        <div class="col-md-12  col-md-offset-2"></div>
                    <div style='overflow-y:auto;width:100%'>
                    <table class="table text-center" id="fleetGaugeTable" style="font-size: 12px;">
                            <thead>
                                <tr>
                                    <th class="text-center">S.No</th>
                                    <th class="text-center">Vehicle</th>
                                    <th class="text-center">Engine</th>
                                    <th class="text-center">Chasis</th>
                                    <th class="text-center">Ignition</th>
                                    <th class="text-center">Speed</th>
                                    <th class="text-center">GPS Time</th>
                                    </tr>
                            </thead>
                            <tbody class="text-center">
                            </tbody>
                        </table>
                        </div>
                        </div>`,
        'modal-lg',
        'fa-car-on',
    )
}
function createReportModal() {
    createModal(
        'reportModal',
        '',
        `<form action="" id="reportModalForm" class="">
            </form>`,
        '',
        iconClass = "",
        false,
        false
    )
};
function createCustomTripModal() {
    createModal(
        'customTripModal',
        'Custom Trip Replay',
        `     <form action="" id="customTripForm" class="">
                    <div class="col-md-12 mb-3">
                        <label for="customTripName" class="form-label">Select Date Range</label>
                        <input type="text" id="customTripDateRange" class="form-control reportModalInput" autocomplete="off" autofocus name="customTripDateRange" required />
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button type="button" class="btn btn-secondary" style="margin-right:0.5rem;" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn theme-button">Start Trip Replay</button>
                    </div>
                </form>`,
        'modal-md',
    );

    document
        .getElementById("customTripForm")
        .addEventListener("submit", (event) => {
            event.preventDefault();
            const dateRangeInput = $("#customTripDateRange"),
                dateRange = dateRangeInput.val();

            if (dateRange) {
                clearTripRangeUI();
                stopTrackingAndResetButton();
                resetMapLayer("markers");
                clearMarkers();
                clearPolylines();
                stopMovement();

                const [startRaw, endRaw] = dateRange.split(" - ");
                const inputFormat = "MM/DD/YYYY hh:mm A",
                    displayFormat = "MMM D, YYYY [at] hh:mm A";
                const startMoment = moment(startRaw, inputFormat),
                    endMoment = moment(endRaw, inputFormat);

                if (!startMoment.isValid() || !endMoment.isValid()) {
                    alert("Invalid date format");
                    return;
                }

                document.querySelector("#startDate").textContent = `(${startMoment.format(
                    displayFormat
                )})`;
                document.querySelector("#endDate").textContent = `(${endMoment.format(
                    displayFormat
                )})`;
                document.getElementById("customRangeShow").style.display = "block";
                document.getElementById("detailContainer").style.display = "none";
                document.getElementById("ctTripReplay").classList.add("active");

                const vehId =
                    document.querySelector("#navSearchInput").value || globalVehicleID;

                handleTrackHistory(
                    vehId,
                    startMoment.format("YYYY-MM-DD HH:mm:00"),
                    endMoment.format("YYYY-MM-DD HH:mm:59")
                );

                dateRangeInput.val("");
                dateRangeInput.data("daterangepicker").setStartDate(moment());
                dateRangeInput.data("daterangepicker").setEndDate(moment());
                hideModal("customTripModal");
            } else {
                alert("Please select a valid date range.");
            }
        });
};
function createSetOverspeedModal() {
    createModal(
        'setOverspeed',
        'Set Over Speed',
        `<div id="chart-container"></div>
                <div id="input-container">
                    <input id="value-input" type="range" min="0" max="180" value="0"
                        oninput="updateGauge(this.value)" />
                </div>`,
        'modal-lg',
        'fa-gauge-high',
        isStyle = false,
        isIcon = true,
        '',
        modalFooter = `<button type="button" class="btn btn-secondary" onclick="hideModal('setOverspeed')">Close</button>
                <button type="button" class="btn theme-button" onclick="setOverSpeedHandler()">Save</button>`
    )
};
function createAddEditFleetDriverModal() {
    createModal(
        'addEditFleetDriverModal',
        '',
        `<div class="row text-left">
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
                </div>`,
        'modal-md',
        'fa-users-rays',
        isStyle = true
    );
    document.getElementById('addEditFleetDriverForm').addEventListener('submit', function (e) {
        e.preventDefault();
        addEditFleetDriver();
    });
};
function createPortalSettingsModal() {
    createModal(
        'settingsModalNew',
        'Portal Setting',
        `<div class="accordion bg-color" id="settingsAccordion">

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

                </div>`,
        'modal-xl',
        'fa-gear',
        isStyle = false,
        isIcon = true,
        style = 'style="background-color:rgba(0, 0, 0, 0.18)"',
        `<div class="d-flex">
                    <button type="button" class="btn btn-secondary" style="margin-right:0.5rem;"
                        data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn theme-button" id="applySetting">Apply Changes</button>
                </div>`
    )
};
function createAddEditSettingsModal() {
    createModal(
        'addEditSettingsModal',
        '',
        `  <div class="row">
                    <div class="col-md-12 col-md-offset-2"></div>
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
                </div>`,
        modalSize = "modal-md",
        'fa-users-rays',
        true,
        isIcon = true,
        style = 'style="background-color:rgba(0, 0, 0, 0.18)"',
        `<div class="d-flex">
                    <button type="button" class="btn btn-secondary" style="margin-right:0.5rem;"
                        data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn theme-button" id="saveSettingBtn">Save</button>
                </div>`
    );
    const saveSettingBtn = document.getElementById('saveSettingBtn');
    saveSettingBtn.addEventListener('click', () => {
        saveSettingBtn.disabled = true;
        handleGroupAssign();
    });
};
function getAnalysisTableData(filterDataType = "") {
    // handleMiniLoader('block');
    if (!selectedDashboardVehicles) {
        allVehicleIds = [...new Set(allVehicles.map(v => v.V_ID))];
        selectedDashboardVehicles = allVehicleIds;
    }
    if (!selectedDashboardVehicles || !selectedDashboardDurationFilter || !filterDataType) return;
    const form = buildFormData({
        VehicleIds: selectedDashboardVehicles,
        FilterType: selectedDashboardDurationFilter,
        FilterData: filterDataType
    })
    makeAjaxRequest({
        url: API_URLS.GET_VEHICLE_SUMMARY,
        data: form,
        successCallback: (resp) => {
            if (resp?.status == 'success') {
                vehicleSummaryData = resp?.data;
                // handleMiniLoader('none');
                createAnalysisTable(filterDataType);
            } else {
                // handleMiniLoader('none');
                showNotification('error', 'Something went wrong!');
            }
        }
    })
}
function createAnalysisTable(filterDataType) {
    let tableHead = `<tr>
        <th class="text-center">S.No</th>
        <th class="text-center">Reg No</th>
        <th class="text-center">Engine</th>
        <th class="text-center">Chasis</th>
        <th class="text-center">${filterDataType}</th>
    </tr>
    `;
    $("#analysisTableHead").html(tableHead);

    const rowTemplate = (item, index) => {
        const { VEH_REG, ENGINE, CHASIS } = getVehicleDetails(item.VehicleId);
        return `
<tr>
    <td>${index + 1}</td>
    <td>${VEH_REG}</td>
    <td>${ENGINE}</td>
    <td>${CHASIS}</td>
    <td>${filterDataType == 'DISTANCE'
                ? item?.TotalDistance ?? '-'
                : filterDataType == 'FUELCOST'
                    ? item?.TotalFuelCost ?? '-'
                    : filterDataType == 'FUELBURNED'
                        ? item?.TotalFuelBurned ?? '-'
                        : filterDataType == 'GEOFENCE'
                            ? item?.TotalGeofence ?? '-'
                            : '-'
            }</td>
</tr>
`
    };
    initializeDataTable('analysisTable', generateTableRows(vehicleSummaryData, rowTemplate), true);
    adjustTable('analysisTable');
}

function createAnalysisChartModal() {
    createModal(
        'analysisChartModal',
        'Vehicle Analysis Overview',
        `<div class="row">
    <div class="col-md-12  col-md-offset-2"></div>
            <div style='overflow-y:auto;width:100%'>
                <table class="table" id="analysisTable" style="font-size: 12px;">
                    <thead id="analysisTableHead">
                    </thead>
                        <?php include 'miniLoader.php' ?>
                    <tbody class="text-center">
                    </tbody>
                </table>
            </div>
        </div>`,
        'modal-lg'
    )
};
function handleDueOverdueModal(FilterData) {
    if (FilterData == 'WITHIN_30') document.getElementById('dueOverdueModalLabel').textContent = 'Installation Within 30 Days'
    else document.getElementById('dueOverdueModalLabel').textContent = 'Installation More Than 30 Days';

    showModal('dueOverdueModal');
    if (!selectedDashboardVehicles) {
        allVehicleIds = [...new Set(allVehicles.map(v => v.V_ID))];
        selectedDashboardVehicles = allVehicleIds;
    }
    const form = buildFormData({
        VehicleIds: selectedDashboardVehicles,
        FilterType: selectedDashboardDurationFilter,
        FilterData: FilterData
    })
    makeAjaxRequest({
        url: API_URLS.GET_VEHICLES_BY_INSTALLATION_DAYS,
        data: form,
        successCallback: (resp) => {
            if (resp?.status == 'success') {
                vehicleByInstallationDaysData = resp?.data;
                createDueOverdueTable();
            }
        }
    })
}
function createDueOverdueTable() {
    const rowTemplate = (item, index) => `
        <tr>
            <td>${index + 1}</td>
            <td>${item?.VEH_REG || '-'}</td>
            <td>${item?.ENGINE || '-'}</td>
            <td>${item?.CHASIS || '-'}</td>
            <td>${item?.Date_Of_Installation || '-'}</td>
            <td>${item?.Days_Since_Installation || '-'}</td>
        </tr>
    `;
    initializeDataTable('dueOverdueTable', generateTableRows(vehicleByInstallationDaysData, rowTemplate));
    adjustTable('dueOverdueTable');
}