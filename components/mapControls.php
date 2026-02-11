<style>
    span#setLocation {
    display: -webkit-box;
    -webkit-box-orient: vertical;
    overflow: hidden;
    -webkit-line-clamp: 2;
    line-height: 1.5;
}
</style>

<div style="position: absolute; width: 100%; z-index: 96; padding: 25px; bottom: 20px;padding-bottom: 0;margin-bottom: 25px;">
    <div class="mb-0 border-0 w-100" style="min-height: 60px;">
        <div class="card-body p-2">
            <div class="row align-items-center justify-content-between text-center" style="color:var(--text-color);">
                <div class="col-md-4 main-card mb-2 mb-md-0 d-flex gap-2 justify-content-between px-3 py-3" style="min-height: 75px;">
                    <div class="d-flex flex-column">
                        <span id="setSpeed">0</span>
                        <span>KM/H</span>
                    </div>
                    <div class="d-flex flex-column">
                        <span id="setDistance">0.00</span>
                        <span>KM</span>
                    </div>
                    <div class="d-flex flex-column">
                        <span id="setDirection">N</span>
                        <span>Direction</span>
                    </div>
                </div>
                <div class="col-md-3 main-card mb-2 mb-md-0 px-3 py-3" style="min-height: 75px;" id='mapSpeedControls'>
                    <div class="d-flex gap-4 align-items-center justify-content-center">
                        <div style="cursor: pointer;" class="d-flex align-items-center" onclick="statusPlaySlow()">
                            <i class="fas fa-lg fa-fw fa-backward" id="backwardIcon" style="font-size: 20px"></i>
                        </div>
                        <div style="cursor: pointer;" class="d-flex align-items-center" onclick="statusPlayPause()">
                            <i class="fas fa-lg fa-fw fa-pause-circle" id="playPauseIcon" style="font-size: 40px"></i>
                        </div>
                        <div style="cursor: pointer;" class="d-flex align-items-center" onclick="statusPlayFast()">
                            <i class="fas fa-lg fa-fw fa-forward" id="forwardIcon" style="font-size: 20px"></i>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-2 justify-content-center">
                        <span id="speedMultiplier">1x</span>
                        <span>Speed</span>
                    </div>
                </div>
                <div class="col-md-4 main-card mb-2 mb-md-0 d-flex gap-2 justify-content-between px-3 py-3">
                    <div class="d-flex flex-column">
                        <span id="setLocation" title="Location will be shown here">Location...</span>
                        <div class="d-flex gap-2 align-items-center justify-content-center">
                            <span id="setDate"></span>
                            <span id="setTime"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>