<?php $title = "Fleet Tracking "; ?>
<?php include 'components/LargeLoader.php'; ?>
<?php include 'include/header.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>
    .marker-icon,
    .cluster-icon {
        transition: opacity 0.3s ease-in-out;
    }
    .marker-icon.fade-out,
    .cluster-icon.fade-out {
        opacity: 0;
    }
    .marker-icon.fade-in,
    .cluster-icon.fade-in {
        opacity: 1;
    }
    .text-danger-glow {
        color: #00ff00;
        text-shadow: 0 0 20px #00cc00, 0 0 30px #00cc00, 0 0 40px #009900, 0 0 50px #009900, 0 0 60px #006600, 0 0 70px #006600, 0 0 80px #003300;
        font-size: 12px;
        border: 3px solid #959595;
        border-radius: 50%;
        margin-left: 10px;
    }


    .blink {
        animation: blinker 1s cubic-bezier(.5, 0, 1, 1) infinite alternate;  
    }

@keyframes blinker {  
    from { opacity: 1; }
    to { opacity: 0; }
}
</style>

<body style="overflow-x: hidden !important;">
    <div class="container">
        <?php include 'include/menu.php'; ?>
        <section class="home" style="padding: 12px 60px;">
            <div class="mb-2">
                <?php include 'include/nav.php'; ?>
            </div>
            <div class="row g-3 mt-4">
                <div class="col-xl-9 col-lg-7 col-md-12 pl-4">
                    <div class="d-lg-none d-block">
                        <div class="mb-3">
                            <?php include 'components/fleetStats.php'; ?>
                        </div>
                    </div>
                    <div class="position-relative">
                        <div id="sliderContainer" style="display: none;">
                            <?php include 'components/slider.php'; ?>
                        </div>
                        <?php include 'components/map.php'; ?>
                        <div id="fltContainer" style="display: none;">
                            <?php include 'components/fleetCard.php'; ?>
                        </div>
                        <div id="detailContainer" style="display: none;">
                            <?php include 'components/mapControls.php'; ?>
                        </div>
                        <div id="liveTrackDetailContainer" style="display: none;">
                            <?php include 'components/LiveTrackmapControls.php'; ?>
                        </div>
                    </div>
                    <div class="mt-3 d-none d-lg-block">
                        <?php include 'components/fleetList.php'; ?>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-5 col-md-12 pl-4">
                    <div class="d-none d-lg-block">
                        <?php include 'components/fleetStats.php'; ?>
                    </div>
                    <?php include 'components/charts.php'; ?>
                </div>
            </div>
        </section>
        <?php include 'include/scripts.php'; ?>
        <?php include 'components/modal.php'; ?>
        <!-- <script
        src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY&libraries=geometry,marker&v=beta&loading=async"
        defer>
        </script> -->
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBYBrbJTQXFFsT6BPoXU_6ZBhnsZPt9OMc&libraries=geometry,marker,places&v=beta&callback=initMap&loading=async" 
        defer></script>
        <!-- <script src="https://unpkg.com/terra-draw@latest/dist/terra-draw.umd.js"></script>
        <script src="https://unpkg.com/terra-draw-google-maps-adapter@latest/dist/terra-draw-google-maps-adapter.umd.js"></script> -->
        <!-- <script
            src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY&v=beta&callback=initMap&loading=async"
            defer>
            </script> -->

        <script src="https://unpkg.com/@googlemaps/markerclusterer/dist/index.min.js"></script>
        <script src="./assets/js/dashboard.js"></script>
</body>

</html>