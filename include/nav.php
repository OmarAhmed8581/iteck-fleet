<style>
    div.nav-secondary-section {
        justify-content: space-between;
        align-items: center;
        gap: clamp(16px, 3vw, 40px);
        flex-wrap: wrap;
    }

    div.profile {
        gap: 20px;
    }

    div.profile-icon {
        background-color: var(--primary-color);
        color: var(--active-nav-color);
    }

    div.profile-icon {
        background-color: var(--primary-color);
        color: var(--active-nav-color);
        padding: 14px;
        border-radius: 50%;
        display: flex;
        font-size: 18px;
    }

    button.profile-icon {
        background-color: var(--primary-color);
        color: var(--active-nav-color);
        padding: 12px;
        border-radius: 50%;
        display: flex;
        font-size: 14px;
    }

    /* .notification-symbol {
        border: 2px solid var(--primary-color);
        border: 2px solid #fbbc39;
        width: 15px;
        height: 15px;
        position: absolute;
        border-radius: 50%;
        left: -4px;
        top: 4px;
        background: #fbbc39;
        box-shadow: rgb(0 0 0 / 6%) 0px 4px 12px !important;
        animation: badgeBounce 1s infinite;

    }
     */

    .notification-symbol {
        border: 2px solid var(--primary-color);
        /* border: 2px solid #c8050c; */
        min-width: 15px;
        min-height: 15px;
        position: absolute;
        border-radius: 50%;
        right: -9px;
        top: -6px;
        background: var(--primary-color);
        box-shadow: rgb(0 0 0 / 6%) 0px 4px 12px !important;
        animation: badgeBounce 1s infinite;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 8px;
        color: #fff;
        padding: 1px 2px;
    }

    #navNotification:hover {
        animation: shake 0.6s;
        animation-timing-function: ease-in-out;
    }

    @keyframes badgeBounce {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
        }
    }

    @keyframes shake {
        0% {
            transform: rotate(0deg);
        }

        25% {
            transform: rotate(-10deg);
        }

        50% {
            transform: rotate(10deg);
        }

        75% {
            transform: rotate(-10deg);
        }

        100% {
            transform: rotate(0deg);
        }
    }

    .VehicleSelect2Container {
        height: auto !important;
        width: 100%;
        min-width: 220px;
        max-width: 260px;
        outline: none;
        border: none;
        color: var(--text-color);
        border-radius: 6px;
        font-size: 17px;
        font-weight: 500;
        transition: var(--tran-05);
        box-shadow: var(--shadow);

        /* background: transparent; */
        border: none !important;
    }

    .VehicleSelect2Container::after {
        content: '\f002';
        /* Unicode for FontAwesome search icon */
        font-family: "Font Awesome 6 Free";
        /* Ensure FontAwesome is loaded */
        font-weight: 900;
        /* Required for FontAwesome solid icons */

        position: absolute;
        top: 50%;
        right: 10px;
        /* Adjust as needed */
        transform: translateY(-50%);
        /* Center vertically */

        pointer-events: none;
        /* Prevent interaction issues */
        color: var(--text-color);
        /* Adjust icon color */
        font-size: 16px;
        /* Adjust icon size */
    }

    .VehicleSelect2Container.select2-container--default .select2-selection--single {
        background-color: red !important;
        border-radius: 30px;
        background-color: var(--primary-color-light) !important;
        cursor: pointer;
        transition: var(--tran-05);
        max-width: 220px;
        display: flex;
        gap: 10px;
        padding: 10px 12px;
        align-items: center;
        box-shadow: rgb(0 0 0 / 6%) 0px 4px 12px !important;
        border: none;
    }

    .select2-results__option {
        padding: 6px 12px !important;
        color: var(--text-color) !important;

        /* margin-bottom: 4px; */
    }

    span.select2-dropdown.custom-select2-dropdown.select2-dropdown--below {
        background: var(--primary-color-light) !important;
        border: none;
        box-shadow: var(--shadow);
        border-radius: 30px;
        border-top-left-radius: 0;
        border-top-right-radius: 0;
    }

    .duration-card {
        width: 48px;
        height: 48px;
        border-radius: 20px;
        font-size: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 0 15px 3px #0000001A;
        opacity: 0.7;
        cursor: pointer;
        background-color: var(--primary-color-light);
        color: var(--text-color);
    }

    .duration-card.active {
        background-color: var(--active-duration-bg);
        color: var(--active-duration-color);
        opacity: 1 !important;
    }

    .duration-card:hover {
        background-color: var(--active-duration-bg);
        color: var(--active-duration-color);
        opacity: 1;
    }

    .dashboardVehSearch {
        width: 200px !important;
    }

    /* #dashboardNavSearchSelect .ms-parent .ms-choice, #dashboardNavSearchSelect .ms-parent{
        border-radius: 23px;
    } */
    #dashboardNavContainer .ms-parent .ms-choice,
    #dashboardNavContainer .ms-parent {
        box-shadow: rgb(0 0 0 / 6%) 0px 4px 12px !important;
        border: none;
        background-color: var(--primary-color-light);
        color: var(--text-color);
        /* padding: 10px 12px; */
        font-size: 17px;
        font-weight: 500;
        /* min-height: 48px; */
        border-radius: 23px;
    }

    /* .select2-container--default .select2-selection--multiple{
        border-radius: 23px !important;
    } */
    @media (max-width: 768px) {
        .VehicleSelect2Container {
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
        }

        .VehicleSelect2Container.select2-container--default .select2-selection--single {
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
        }
    }
</style>

<div class="heading mt-0 mt-lg-3 mt-md-3 px-2 px-md-3">

    <!-- Mobile: Heading and Profile Row -->
    <div class="d-flex justify-content-between align-items-center d-md-none mb-2">
        <div>
            iTeck <?php echo isset($title) ? '' . $title : ''; ?>
        </div>
        <!-- Mobile Profile Icon with Dropdown -->
        <div class="dropdown">
            <button class="btn profile-icon" type="button" id="userDropdownMobile" data-bs-toggle="dropdown" aria-expanded="false">
                <i class='fa-solid fa-user icon' style="font-size: 16px;"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdownMobile">
                <li class="px-3">
                    <h6 class="mb-0">Test</h6>
                    <small class="text-muted">Username</small>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item" href="#">Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- Desktop/Tablet Layout -->
    <div class="d-block d-md-flex justify-content-between flex-wrap align-items-center">
        <div class="d-none d-md-block">
            iTeck <?php echo isset($title) ? '' . $title : ''; ?>
        </div>
        <div class="d-block d-md-flex nav-secondary-section align-items-center">
            <div class="search-box1 px-0 px-md-3" id="navVehSearch">
                <select id="navSearchInput" class="form-select select2VehicleSearch">
                    <option value="">Search Vehicle...</option>
                </select>
            </div>
            <div class="search-box1 px-0 px-md-3 dashboardVehSearch d-none" id="dashboardNavContainer">
                <select class="select-multiple select-multiple-7" aria-label="Select Vehicle's"
                    multiple="multiple" required id="dashboardNavSearchSelect" name="dashboardNavSearchSelect[]"
                    placeholder="Select Vehicle's">
                </select>
            </div>
            <!-- navMonthly, navWeekly, navYesterday -->
            <div class=" profile d-flex justify-content-center align-items-center d-none" id="durationContainer">
                <div class="duration-card nav-link" id="navMonthly" onclick="filterDashboardData('M')"><span>M</span></div>
                <div class="duration-card nav-link" id="navWeekly" onclick="filterDashboardData('W')">W</div>
                <div class="duration-card active nav-link" id="navYesterday" onclick="filterDashboardData('Y')">Y</div>
            </div>
            <div class="d-none d-md-block position-relative me-3" id="navNotification" style="cursor: pointer;" onclick="showModal('notificationNewModal'); setTimeout(function() { adjustTable('notificationNewTable'); }, 500);">
                <div class="notification-symbol"><span id="notificationCount">0</span></div>
                <i class='fa-solid fa-bell icon' style="font-size: 26px;"></i>
            </div>
            <div class="d-none d-md-flex profile d-flex justify-content-center align-items-center">
                <div class="profile-icon me-2">
                    <i class='fa-solid fa-user icon'></i>
                </div>
                <div class="profile-info d-lg-block d-none">
                    <h5 class="mb-0" style="font-size: 16px;" id="usernameText"></h5>
                    <h6 class="mb-0" style="font-size: 12px; filter: sepia(226);">Username</h6>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    let isDashboard = false;
    function isTrackingPage() {
        let currentUrl = location.pathname;
        if (currentUrl.includes('tracking')) {
            document.getElementById('navVehSearch').style.display = 'block'
            document.getElementById('navNotification').style.display = 'block'
        } else if (currentUrl.includes('expenseHistory')) {
            document.getElementById('navVehSearch').style.display = 'none'
        } else if (currentUrl.includes('dashboard')) {
            isDashboard = true;
            const el = document.getElementById("durationContainer");
            el.classList.remove("d-none");
            el.classList.add("d-md-flex");
            const navSearchInput = document.getElementById('navVehSearch');

            navSearchInput.classList.add("d-none");
            setTimeout(() => {
                const dashboardNavElement = document.getElementById('dashboardNavContainer');
                dashboardNavElement.classList.remove("d-none");
            }, 500);
        } else {
            document.getElementById('navVehSearch').style.display = 'block'
            document.getElementById('navNotification').style.display = 'none'
        }
    }
    isTrackingPage();
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            if (isDashboard) {
                populateVehicles('dashboardNavSearchSelect'); 
                $('#dashboardNavSearchSelect').on('change', function() {
                    selectedDashboardVehicles = $(this).val();
                });
            }
        }, 2000);
    });
    function fetchDashboardSelectedVehicles(){
        filterDashboardData(selectedDashboardDurationFilter);
        setTimeout(()=>{
            $('#dashboardNavSearchSelect').multipleSelect('close');
        }, 300)
    }
</script>