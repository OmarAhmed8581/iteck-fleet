<?php $title = "Vehicle Maintenance "; ?>
<?php include 'include/header.php'; ?>
<?php include __DIR__ . './components/LargeLoader.php'; ?>

<style>
    .progress-bar{
        background-color: #0066b3 !important;
    }
</style>

<body>
    <div class="container">
        <?php include 'include/menu.php'; ?>
        <section class="home">
            <?php include 'include/nav.php'; ?>
            <div class="mt-3 d-flex justify-content-between">
                <div class="vehMainTabContainer flex-md-row flex-sm-column">
                    <button type="button" class="btn theme-button vehicleBtn mb-2" title="Schedule Maintenance"
                        onclick="showModal('scheduleMaintenanceModal')"><i
                            class="fa-solid fa-calendar-days pe-1"></i><span class="maintBtnText">Schedule
                            Maintenance</span></button>
                    <button type="button" class="btn theme-button vehicleBtn mb-2" title="Schedule Vehicle"
                        onclick="showModal('scheduleVehicleModal')"><i class="fa-solid fa-car pe-1"></i><span
                            class="maintBtnText">Schedule
                            Vehicle</span></button>
                    <!-- <button type="button" class="btn btn-primary vehicleBtn mb-2" title="Maintenance Expense"
                        onclick="showModal('maintenanceExpenseModal'), getMaintenanceExpenseData()"><i
                            class="fa-solid fa-hand-holding-dollar pe-1"></i><span class="maintBtnText">Maintenance
                            Expense</span></button> -->
                </div>
                <!-- <div>
                    <input id="navSearchInput" type="search" class="bg-color text-color" placeholder="Search vehicle"
                        style="float: right; border: none; border-radius: 9px; padding: 7px" />
                </div> -->
            </div>
            <div class="row g-3 mt-4 bg-color text-color justify-content-start">
                <div class="pl-4">
                    <!-- <div class="d-none d-lg-block d-md-block"> -->
                    <!-- <div> -->
                    <?php include 'components/vehicleMaintenanceSlider.php'; ?>
                    <!-- </div> -->
                </div>
                <div class="col-xl-3 col-lg-4 col-md-12 pl-4">
                </div>
            </div>
            <div class="row g-3 mt-4 bg-color text-color justify-content-start">
                <?php include 'components/vehicleMaintenanceCalender.php'; ?>
            </div>
        </section>
        <?php include 'include/scripts.php'; ?>
        <script defer src="assets/js/vehicleMaintenance.js"></script>
        <?php include 'components/modal.php'; ?>
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                setTimeout(() => {
                    populateVehicles('navSearchInput');
                    handleScheduleMaintenanceDuration();
                }, 1500);
            });
        </script>
</body>

</html>
