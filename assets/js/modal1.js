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
            // console.log(resp, 'resp');
            try {
                if (typeof resp === 'string') resp = JSON.parse(resp);
                // console.log(resp, 'resp');
                successCallback(resp);
            } catch (error) {
                console.error('Error in AJAX success handler:', error);
                showNotification('error', 'Failed to process response.');
            }
        },
        // complete: () => {
        //     handleLoader('none');
        // },
        error: (xhr, status, error) => {
            console.error('AJAX error:', error);
            if (errorCallback) errorCallback(error);
            else showNotification('error', 'Request failed.');
        }
    });
}

function validateFormFields(fields) {
    let isValid = true;
    fields.forEach(({ value, errorId, errorMsg }) => {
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

    for (let i = 0; i < 3; i++) {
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
        handleMiniLoader('block');
        const form = buildFormData({ fleetid: globalFleetId || localStorage.getItem("fleetId"), max_zone_id: 0 });
        makeAjaxRequest({
            url: API_URLS.ALARM_AND_ALERTS,
            data: form,
            successCallback: (resp) => {
                alarmDataCheck = false;
                alarmData = resp?.details || [];
                createAlarmTable();
                handleMiniLoader('none');
            }
        })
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
    makeAjaxRequest({
        url: `${API_URLS.NOTIFICATIONS}?max_notification_id=${max_notify_id}`,
        data: form,
        method: 'Get',
        successCallback: (resp) => {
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
            // setInterval(() => {createNotificationTable() }, 30000); // 
            adjustTable('notificationNewTable');
            if (handleAlert == '1') {
                if (resp['check'] == "1" && Array.isArray(resp.details)) {
                    resp.details.forEach(item => {
                        showNotificationAlert('success', item?.NotificationTitle, item?.NotificationText);
                    });
                }
            }

            notificationcall = setInterval(createNotificationTable, 30000);

        }
    });
}

notificationcall = setInterval(createNotificationTable, 10000)


let groupAssign = true;
function callGroupApi() {
    if (groupAssign) {
        handleMiniLoader('block');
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
        handleMiniLoader('none');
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
        value, errorId: `${key}ErrorMsg`, errorMsg: `${key} is required!`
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
}
//handle group edit
function handleEdit(id) {
    showModal('addEditSettingsModal');
    $(`#addEditSettingsForm`)[0].reset();
    $('#addEditSettingsModalLabel').text('Edit Group');
    $('#formId').val(id);
    const form = buildFormData({ fleetId: id });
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
            makeAjaxRequest({
                url: API_URLS.GROUP_DELETE,
                data: form,
                successCallback: (resp) => {
                    // console.log(resp, 'resp');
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
        }
    });
}
function getPreInfoData() {
    if (populatePreInfo) {
        const form = buildFormData({ fleetId: globalFleetId || localStorage.getItem("fleetId") });
        // Make AJAX request
        makeAjaxRequest({
            url: API_URLS.VIEW_PRE_INFO,
            data: form,
            successCallback: (resp) => {
                if (resp?.success) {
                    // Filter data based on query
                    populatePreInfo = false;
                    preInfoData = resp?.data;
                    // console.log(preInfoData, 'preInfoData');
                    populatePreInfoCard();
                } else {
                    // console.log(resp.error);
                }
            }
        });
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

    console.log(data, 'data')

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
    // console.log(durationValue, 'durationValue');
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
        // console.log(months, 'months');
        if (hours) {
            // console.log(hours, 'hours');
            completionTime.val(formatDateAndTime(addHours(currentDateAndTime, hours)));
        }
    }
}
function handleSchMaintDuration() {
    const schMainDurationValue = $(this).val();
    // console.log(schMainDurationValue, 'schMainDurationValue');
    // console.log(durationValue, 'durationValue');
    const scheduleMaintenanceDate = $('#scheduleMaintenanceDate');
    if (schMainDurationValue == 'specificDate') {
        // console.log(schMainDurationValue, 'schMainDurationValue');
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
            // console.log(months, 'months');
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
        }
    });
}
//handle save pre-info
function handleSavePreInfo() {
    const saveBtn = document.getElementById('savePreInfo');
    const fields = [
        { value: $('#preInfoVehId').val(), errorId: 'preInfoVehicleErrorMsgText', errorMsg: 'Vehicle ID is required!' },
        { value: $('#completionTime').val(), errorId: 'completionTimeErrorMsgText', errorMsg: 'Completion Time is required!' },
        { value: $('#preInfoFor').val(), errorId: 'preInfoForErrorMsgText', errorMsg: 'Pre-Info For is required!' },
        { value: $('#duration').val(), errorId: 'durationErrorMsgText', errorMsg: 'Duration is required!' },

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
}
function getFleetDriverData() {
    const form = buildFormData({ type: "view", fleetid: globalFleetId || localStorage.getItem("fleetId") });
    // if (populateFleetDriver) {
    handleMiniLoader('block');
    makeAjaxRequest({
        url: API_URLS.FLEET_DRIVER_DETAILS,
        data: form,
        successCallback: (resp) => {
            // console.log(resp, 'resp');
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
    handleMiniLoader('none');
    // }
}
//create fleet driver table
function createFleetDriverTable() {
    $("#cnic").inputmask();
    $("#contact").inputmask();
    // console.log(fleetDriverData, 'fleetDriverData');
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
        value, errorId: `${key}ErrorMsg`, errorMsg: `${key} is required!`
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
        }
    });
}
let assignDriverCheck = true;
// let assignDriverData;
function callAssignDriverApi() {
    // if (assignDriverCheck) {
    handleMiniLoader('block');
    const form = buildFormData({ type: "view", fleetid: globalFleetId || localStorage.getItem("fleetId") });
    makeAjaxRequest({
        url: API_URLS.ASSIGN_DRIVER,
        data: form,
        mimeType: "multipart/form-data",
        successCallback: (resp) => {
            console.log(resp, 'resp');
            assignDriverCheck = false;
            assignDriverData = resp;
            setTimeout(() => {
                createAssignDriverTable(resp);
            }, 1000);
        }
    })
    handleMiniLoader('none');
    // }
}
//create assign driver table
function createAssignDriverTable(assignData) {
    console.log(assignData, 'assignData');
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
    }
}
function resetDriverHandler() {
    $('#rejectComments').val('');
}
//handle set over speed
function setOverSpeedHandler() {
    const input = document.getElementById('value-input').value;
    makeAjaxRequest({
        url: `${API_URLS.OVERSPEED}?overspeed=${input}`,
        method: 'GET',
        successCallback: (resp) => {
            showNotification(resp.status ? 'success' : 'error', resp.messages);
            // $('#setOverspeed').modal('hide');
            hideModal('setOverspeed');

        }
    });
}
function updateLabel(value, containerClass) {
    // console.log(value, containerClass);
    if (!value || !containerClass) {
        // console.log('Range not found');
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
            // console.log(resp, 'resp');
            servicesData = resp?.Services_type;
            schMainVehiclesData = resp?.Vehicle_list;
            // console.log(servicesData, 'servicesData');
            servicesData?.forEach((item, index) => {
                // console.log(item, 'item');
                serviceOpt += `<option class="selectVehicle" value = ${item?.ServicesTypeId} > ${item?.ServicesName}</option > `;
            })
            serviceSelect.innerHTML += serviceOpt;
            schMainVehiclesData?.forEach((item, index) => {
                // console.log(item, 'item');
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
        // console.log('working');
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
    document.getElementById('saveScheduleMaintenance').disabled = true;

    const fields = {
        scheduleMaintenanceVehId: $('#scheduleMaintenanceVehId').val(),
        scheduleMaintenanceservType: $('#scheduleMaintenanceservType').val(),
        scheduleMaintenanceDuration: $('#scheduleMaintenanceDuration').val(),
        scheduleMaintenanceDate: $('#scheduleMaintenanceDate').val(),
        customRange: $('#customRange').val()
    };

    // Step 1: Validate basic required fields (except Duration & Date)
    const requiredFields = [
        { value: fields.scheduleMaintenanceVehId, errorId: 'scheduleMaintenanceVehIdErrorMsg', errorMsg: 'Vehicle is required!' },
        { value: fields.scheduleMaintenanceservType, errorId: 'scheduleMaintenanceservTypeErrorMsg', errorMsg: 'Service type is required!' }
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
    // console.log(maintenanceLogData, 'data');
    if (!Array.isArray(maintenanceLogData) || maintenanceLogData.length === 0) {
        // console.log('No maintenance data available.');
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
//             // console.log(resp, 'resp');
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
//     // console.log('Creating maintenance expense table...');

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
    // console.log(id, 'delete id');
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
                    // console.log(resp, 'delete resp');
                    if (resp?.status) {
                        Swal.fire({ title: "Deleted!", text: "Fleet Driver Deleted!", icon: "success" });
                        // showModal('maintenanceExpenseModal');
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
        value, errorId: `${key}ErrorMsg`, errorMsg: `${key} is required!`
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
                // console.log('error', resp?.message);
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
                    // console.log(resp, 'delete resp');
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
                    // console.log(resp, 'resp');
                    if (resp?.success) {
                        // $('#editScheduleMaintenanceModal').modal('hide');
                        hideModal('editScheduleMaintenanceModal')
                        $('#editScheduleMaintenanceForm')[0].reset();
                        showNotification('success', resp?.message);
                    } else {
                        // console.log('error', resp?.message);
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

const addRedoBtn = document.getElementById('addRedoBtn');
addRedoBtn.addEventListener('click', () => {
    document.getElementById('handleRedoScheduleModalLabel').textContent = 'Add Redo Schedule';
    document.getElementById('redoScheduleForm').reset();
    clearSelectedValues('select-multiple');
    showModal('handleRedoScheduleModal');
    populateVehicles('sltNrVehicle');
});

document.addEventListener("DOMContentLoaded", () => {
    getMaintenanceLog();
    createNotificationModal();
    createFleetDriverModal();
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
//     // console.log($select,'select');
//     // console.log($select[0].id,'select');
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

    // Build base config
    let config = {
        selectAll: false,
        filter: true
    };

    // Apply max 7 selections only for specific select ID
    if (selectorId === "customizeReportSaveDataItems") {
        config.onClick = function (view) {
            const selectedCount = $select.multipleSelect('getSelects').length;
            const selectedValues = $select.multipleSelect('getSelects');

            if (selectedCount > 7) {
                // Remove the last selected value
                $select.multipleSelect(
                    'setSelects',
                    $select.multipleSelect('getSelects').filter(v => v !== view.value)
                );

                showNotification("error", "You can select a maximum of 7 options only.");
            }
            if (selectedValues.includes("idleing")) {
                $("#customizeReportIdleingFieldInputContainer").removeClass("d-none");
                $("#customizeReportIdleingFieldInput").attr("required", true);
            } else if (selectedValues.includes("Overspeed")) {
                $("#customizeReportOverSpeedContainer").removeClass("d-none");
                $("#customizeReportOverSpeed").attr("required", true);
            }
            else {
                $("#customizeReportIdleingFieldInputContainer").addClass("d-none");
                $("#customizeReportOverSpeedContainer").addClass("d-none");
            }
        };
    }

    // Initialize plugin ONCE
    $select.multipleSelect(config);

    // If needed
    // if (checkAll) $select.multipleSelect('checkAll');
}


function customizeReportModalHandler(reportId = "") {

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
            // console.log(reportData,'reportData');
            let daterange = reportData?.start && reportData?.end ? `${moment(reportData?.start).format('YYYY-MM-DD HH:mm')} - ${moment(reportData?.end).format('YYYY-MM-DD HH:mm')}` : '';
            $('#customizeReportId').val(reportData?.customizereportid);
            $('#customizeReportSaveName').val(reportData?.reportname);
            $('#customizeReportSaveEmail').val(reportData?.email);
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
            if (Array.isArray(reportData?.selecteditems)) {
                $('#customizeReportSaveDataItems').multipleSelect('setSelects', reportData?.selecteditems);
            }
            $('#previewReportName').text(reportData?.reportname);
            $('#previewDaterange').text(daterange);
            $('#previewerVehicleCount').text(reportData?.vehicles?.length || 0);
            $('#previewGeneratedDate').text(reportData?.scheduletime);
        }
    } else {
        document.getElementById('generateCustomizeReportBtn').style.display = 'block';
        document.getElementById('customizeReportSaveModalLabel').textContent = `Create Report`;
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
    const fields = getCustomizeReportFields();
    const validationFields = getBaseValidationFields(fields);

    if (mode === 'save') {
        validationFields.push({
            value: fields.customizeReportSaveEmail,
            errorMsg: 'Email is required!'
        });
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

    if (!validateFormFields(validationFields)) {
        toggleReportButtons(false);
        return;
    }

    // const [starttime, endtime] = fields.customizeReportSaveDaterange.split(' - ');
    let schedule = '';
    if (fields.weekly) schedule = 'weekly';
    if (fields.daily) schedule = 'daily';
    toggleReportButtons(true);

    if (mode === 'save') {
        const saveReportForm = buildFormData({
            type: editMode ? 'update' : 'add',
            schedule: schedule,
            scheduleTime: getCurrentDateTime(),
            format: 'PDF',
            fleetid: globalFleetId,
            email: fields.customizeReportSaveEmail,
            reportName: fields.customizeReportSaveName,
            // start: starttime,
            // end: endtime,
            selectedItems: fields.customizeReportSaveDataItems,
            // idlingduration: fields.customizeReportSaveDuration,
            vid: fields.customizeReportSaveVehId
        });
        if (editMode) {
            saveReportForm.append('customizereportid', $('#customizeReportId').val());
        }
        customizeReportSaveHandler(saveReportForm);
    } else {
        const generateReportForm = buildFormData({
            // st: starttime,
            // et: endtime,
            objectids: fields.customizeReportSaveObjID,
            vehicle_id: fields.customizeReportSaveVehId,
            selectedItems: fields.customizeReportSaveDataItems,
            reportName: fields.customizeReportSaveName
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
        // customizeReportSaveDuration: $('#customizeReportSaveDuration').val(),
        // customizeReportSaveDaterange: $('#customizeReportSaveDaterange').val(),
        customizeReportSaveEmail: $('#customizeReportSaveEmail').val(),
        // weekly: $('#customizeReportSaveWeeklyCheckbox').is(':checked') ? 'checked' : '',
        // daily: $('#customizeReportSaveDailyCheckbox').is(':checked') ? 'checked' : ''
        weekly: $('#customizeReportSaveWeeklyRadio').is(':checked'),
        daily: $('#customizeReportSaveDailyRadio').is(':checked')
    };
}

function getBaseValidationFields(fields) {
    return [{
        value: fields.customizeReportSaveName,
        errorMsg: 'Report name is required!'
    },
    {
        value: fields.customizeReportSaveVehId,
        errorMsg: 'Vehicle selection is required!'
    },
    {
        value: fields.customizeReportSaveDataItems,
        errorMsg: 'Data items selection is required!'
    },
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
        // console.log(dummyDataItems.filter(item => console.log(item)))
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
    makeAjaxRequest({
        url: './controller/customizereport/schedulereport.php',
        method: 'POST',
        data: form,
        successCallback: async resp => {
            if (resp?.success && Array.isArray(resp?.data)) {
                scheduleReportData = resp.data;
                await createScheduleReportTable();
            } else {
                scheduleReportData = [];
            }
        }
    });
}


function createScheduleReportTable() {
    let isDailyChecked = false;
    let isWeeklyChecked = false;
    const rowTemplate = (item, index) => {
        isDailyChecked = item?.schedule.trim() === 'daily';
        isWeeklyChecked = item?.schedule.trim() === 'weekly';
        return `
                <tr>
                    <td>${++index}</td>
                    <td>${item?.reportname}</td>
                    <td>${item?.email}</td>
                    <td>${isDailyChecked ? `<i class="fa-solid fa-check" style="color: #40e51f;"></i>` : '<i class="fa-solid fa-xmark" style="color: #fa0000;"></i>'}</td>
                    <td>${isWeeklyChecked ? `<i class="fa-solid fa-check" style="color: #40e51f;"></i>` : '<i class="fa-solid fa-xmark" style="color: #fa0000;"></i>'}</td>
                    <td>
                        <button class="btn btn-outline-success btn-sm" onclick="customizeReportModalHandler(${item?.customizereportid})" title="Update">
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                        <button class="btn btn-outline-danger btn-sm" onclick="deleteScheduleReportHandler(${item?.customizereportid})" title="Delete">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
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
                    } else {
                        showNotification('error', resp?.message || 'Failed to delete report.');
                    }
                }
            });
        }
    });
}

function handleReportingVehicleModal() {
    showModal('reportingVehicleModal');
    createReportingVehicleTable();
}
const reportingVehicleData = [
    { 'RegNum': 'ABC-123', 'Engine': 'EN12345', 'Chasis': 'CH67890', 'LastReportingTime': '2024-06-01 10:00:00', 'status': '1' },
    { 'RegNum': 'DEF-456', 'Engine': 'EN54321', 'Chasis': 'CH09876', 'LastReportingTime': '2024-06-01 09:30:00', 'status': '0' },
];

function createReportingVehicleTable() {
    const rowTemplate = (item, index) => `
    <tr>
    <td>${++index}</td>
    <td>${item?.RegNum || "-"}</td>
    <td>${item?.Engine || "-"}</td>
    <td>${item?.Chasis || "-"}</td>
    <td>${item?.LastReportingTime || "-"}</td>
    <td>${
        item?.status == "1"
        ? '<span class="badge rounded-pill text-bg-success">Reporting</span>'
        : '<span class="badge rounded-pill text-bg-danger">Not Reporting</span>'
    }</td>
    <td class="p-1">
    ${
        item?.status == "1"
        ? ""
        : `<button class="btn btn-outline-success btn-sm ">
            <i class="fas fa-pencil-alt"></i>
            </button>`
    }
    </td>
    </tr>
    `;
    initializeDataTable('reportingVehicleTable', generateTableRows(reportingVehicleData, rowTemplate), true);
    adjustTable('reportingVehicleTable');
}
const runningFleetGaugeData = [
    {'Vehicle': 'ABC-123', 'Engine': 'EN12345', 'Chasis': 'CH67890', 'Ignition': 'ON', 'Speed': '20', 'GPS': '12345'},
    {'Vehicle': 'DEF-456', 'Engine': 'EN54321', 'Chasis': 'CH09876', 'Ignition': 'ON', 'Speed': '30', 'GPS': '67890'}
];
const idlingFleetGaugeData = [
    {'Vehicle': 'ABC-123', 'Engine': 'EN12345', 'Chasis': 'CH67890', 'Ignition': 'ON', 'Speed': '20', 'GPS': '12345'},
    {'Vehicle': 'DEF-456', 'Engine': 'EN54321', 'Chasis': 'CH09876', 'Ignition': 'ON', 'Speed': '30', 'GPS': '67890'}
]; 
const stoppedFleetGaugeData = [
    {'Vehicle': 'ABC-123', 'Engine': 'EN12345', 'Chasis': 'CH67890', 'Ignition': 'ON', 'Speed': '20', 'GPS': '12345'},
    {'Vehicle': 'DEF-456', 'Engine': 'EN54321', 'Chasis': 'CH09876', 'Ignition': 'ON', 'Speed': '30', 'GPS': '67890'}
];
function handleFleetGaugeModal(type) {
    if (type == 0) {
        createFleetGaugeTable(runningFleetGaugeData);
        $("#fleetGaugeModalLabel").text('Running Vehicles');
    }else if(type == 1){
        createFleetGaugeTable(idlingFleetGaugeData);
        $("#fleetGaugeModalLabel").text('Idling Vehicles');
    }else if(type == 2){
        createFleetGaugeTable(stoppedFleetGaugeData);
        $("#fleetGaugeModalLabel").text('Stopped Vehicles');
    }
    else return;
    showModal('fleetGaugeModal');
} 
function createFleetGaugeTable() {
    const rowTemplate = (item, index) => `
    <tr>
    <td>${++index}</td>
    <td>${item?.Vehicle}</td>
    <td>${item?.Engine}</td>
    <td>${item?.Chasis}</td>
    <td>${item?.Ignition}</td>
    <td>${item?.Speed}</td>
    <td>${item?.GPS}</td>
    </tr>
    `;
    initializeDataTable('fleetGaugeTable', generateTableRows(runningFleetGaugeData, rowTemplate), true);
    adjustTable('fleetGaugeTable');
}

function createModal(
    modalId,
    areaLabel,
    modalLabelId,
    iconClass,
    title,
    closeBtnId,
    modalBodyContent,
    modalSize = "modal-md",
    submitBtn = false,
    submitBtnId = "",
    submitBtnText = "Submit"
) {
    const modalTemplate = `
        <div class="modal fade modal-xl" id="${modalId}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="${areaLabel}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered ${modalSize}">
                <div class="modal-content main-card bg-color">
                    <div class="modal-header">
                        <h3 class="modal-title fs-5 text-color" id="${modalLabelId}"><i
                        class="fa-solid ${iconClass} icon p-2" title="${title}"></i>${title}</h3>
                        </h3>
                        <button type="button" class="btn-close btn-filter" data-bs-dismiss="modal" aria-label="Close"
                        id="${closeBtnId}">
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        ${modalBodyContent}
                    </div>
                </div>
            </div>
        </div>
    `;
    // Append to body if not already added
    if (!document.getElementById(modalId)) {
        document.body.insertAdjacentHTML("beforeend", modalTemplate);
    }
}

function createSettingsModal(){
    createModal(
    'settingsModal1',
    'settingsModalLabel',
    'settingsModalLabel',
    'fa-group-arrows-rotate',
    'Groups',
    'settingsModalClose',
    `<div style='overflow-y:auto;width:100%'>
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
                        class="fas fa-plus"></i></button>`,
    'modal-lg'
);
showModal('settingsModal1');
const alarmModal = document.getElementById('alarmModal');
    alarmModal.addEventListener('shown.bs.modal', () => {
        createAlarmTable();
});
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
function createNotificationModal(){
    createModal(
    'notificationNewModal',
    'notificationNewModalLabel',
    'NotificationNewModalLabel',
    'fa-bell',
    'Notification Log',
    'notificationNewModalClose',
    `<div class="fleetDriverTabs">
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
                </div>`,
    'modal-xl'
);
};

function createFleetDriverModal(){
    createModal(
    'fleetDriverModal',
    'fleetDriverModalLabel',
    'fleetDriverModalLabel',
    'fa-users-rays',
    "Fleet Driver's",
    'fleetDriverModalClose',
    `  <div class="fleetDriverTabs">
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
                </div>`,
    'modal-xl'
);
};