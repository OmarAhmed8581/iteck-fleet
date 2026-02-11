<style>

/* Default font size for larger screens */
.livetrackStatus span {
    font-size: 15px; /* Adjust this if you want a larger size for non-mobile/tablet */
}
.livetrackStatus span:last-child {
    font-size: 13px;
    color: #86818C;
}

span#setLocation {
    display: -webkit-box;
    -webkit-box-orient: vertical;
    overflow: hidden;
    -webkit-line-clamp: 2;
    line-height: 1.5;
}


/* Media query for mobile and tablet devices */
@media only screen and (max-width: 768px) {
    .livetrackStatus span:first-child {
        font-size: 13px;
    }
    
    .livetrackStatus span:last-child {
        font-size: 11px;
    }
}

</style>

<div style="position: absolute; width: calc(100% - 60px); z-index: 96; padding: 15px; bottom: 20px;padding-bottom: 0;margin-bottom: 10px;">
    <div class="mb-0 border-0 w-100" style="min-height: 60px;">
        <div class="card-body p-2">
            <div class="row align-items-center justify-content-between text-center" style="color:var(--text-color);">
                <div class="col-md-12 main-card mb-2 mb-md-0 d-flex gap-3 flex-wrap justify-content-between px-3 py-3" style="min-height: 75px;">
                    <div class="d-flex flex-column livetrackStatus">
                        <span id="setltSpeed">0</span>
                        <span>KM/H</span>
                    </div>
                    <div class="d-flex flex-column livetrackStatus">
                        <span id="setltIng">0</span>
                        <span>Ignition</span>
                    </div>
                    <div class="d-flex flex-column livetrackStatus">
                        <span id="setltDirection">0</span>
                        <span>Direction</span>
                    </div>
                    <div class="d-flex flex-column livetrackStatus">
                        <span id="setltSeatbeltStatus">N/A</span>
                        <span>Seatbelt Status</span>
                    </div>
                    <!-- <div class="d-flex flex-column livetrackStatus">
                        <span id="setltCoordinates">N/A</span>
                        <span>Coordinates</span>
                    </div> -->
                    <div class="d-flex flex-column livetrackStatus">
                        <span id="setltTime">N/A</span>
                        <span>Time</span>
                    </div>
                     <div class="d-flex flex-column livetrackStatus">
                        <span id="setltlocation" title=''>N/A</span>
                        <span>Location</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>