<style>
    .btn.slider-btn.active {
        color: #0066b3 !important;
    }

    .items {
        position: relative;
        left: 35px;
        width: 93%;
        overflow-x: scroll;
        overflow-y: hidden;
        white-space: nowrap;
        transition: all 0.2s;
        transform: scale(0.98);
        will-change: transform;
        user-select: none;
        cursor: pointer;
        display: flex;
        scrollbar-width: none;
        -ms-overflow-style: none;
        scrollbar-width: none;
        /* border: 1px solid var(--bs-theme); */
        /* Firefox */
    }

    .cardSeparator {
        margin-top: 43px;
        align-items: center;
        height: 107px;
        border: 1px solid #80808099;
    }

    .card-body {
        padding: 0.5rem;
    }

    .btn.text-theme.dayButtonSlideBack {
        border: none;
        /* background: #fff; */
    }

    .items::-webkit-scrollbar {
        /* display: none; */
    }

    .item {
        margin: 0 0.75%;
    }

    span.d-block.today {
        font-size: 1rem;
    }

    span.d-block.day {
        line-height: 0.5;
        font-size: 0.7rem;
    }

    span.d-block.date {
        font-size: 1.5rem;
    }

    span.d-block.month {
        line-height: 0.5;
        font-size: 0.75rem;
    }

    .btn.slider-btn.active {
        color: #0066b3;
    }

    .dayButtonSlide {
        position: absolute;
        right: 0.5%;
        top: 35%;
        width: 25px !important;
        height: 25px;
        /* background: var(--primary-color); */
        color: #fff;
        padding: 12px 0px 5px 1px;
        font-size: 14px;
        transform: translate(-0%, -35%);
        border-radius: 2rem;
        /* color: var(--toggleTextColor); */
        animation: slide-right 1s ease-in-out infinite;
    }

    .dayButtonSlideLeft {
        left: -0.5%;
        animation: slide-left 1s ease-in-out infinite;
    }

    .sliderSeprater {
        border-right: 1px solid #80808099;
        border-radius: 0;
        height: 32px;
        margin: auto;
    }

    .vehicleText {
        font-size: 12px;
        color: var(--text-color);
    }

    @keyframes slide-right {
        from {
            transform: translateX(-25%);
        }

        to {
            transform: translateX(0);
        }
    }

    @keyframes slide-left {
        from {
            transform: translateX(25%);
        }

        to {
            transform: translateX(0);
        }
    }

    .dayButtonSlideBack {
        background: transparent;
        position: absolute;
        right: 0.15%;
        top: 2.5%;
        width: 44px;
        height: 95%;
        border: none;
    }

    .dayButtonSlideBackLeft {
        background: transparent;
        position: absolute;
        left: 0.15%;
        top: 2.5%;
        width: 44px;
        height: 95%;
        border: none;
    }

    .progress {
        --bs-progress-height: 0.4rem !important;
        margin-right: 10px !important;
        min-width: 160px;
    }

    /* .progress-custom {
        display: flex;
        align-items: center;
    } */

    .vehSliderCard {
        margin-left: 0.5em !important;
        margin-right: 0.5em !important;
        max-width: 300px;
        min-width: 230px;
    }

    .vehSliderCardBody {
        line-height: 1.5em !important;
        padding: 0px;
    }

    .progress-value {
        width: 1px;
    }
</style>
<!-- <div class="col-lg-12"> -->
<div style="justify-content: flex-start;">
    <!-- <div class="col-lg-12"> -->
    <div class="card main-card mb-3 position-relative border-0" style="min-height: 82px;border: none">
        <div class="card-body px-0">
            <div class="items border-theme" id="vehicleSlider">
            </div>
            <div class="btn text-color dayButtonSlideBack" id="moveSlider">
                <div class="position-relative w-100 h-100">
                    <i class="fas fa-sm fa-fw me-2 fa-angle-double-right dayButtonSlide"></i>
                </div>
            </div>
            <div class="btn text-color dayButtonSlideBackLeft" id="moveSliderLeftBtn">
                <div class="position-relative w-100 h-100">
                    <i class="fas fa-sm fa-fw me-2  dayButtonSlide dayButtonSlideLeft fa-angle-double-left"></i>
                </div>
            </div>
        </div>
    </div>
    <!-- </div> -->
</div>
<!-- </div> -->