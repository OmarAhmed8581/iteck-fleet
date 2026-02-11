<style>
    .btn.slider-btn.active {
        color: #0066b3 !important;
    }

    .items {
        position: relative;
        width: 95%;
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

    .btn.text-theme.dayButtonSlideBack {
        border: none;
        background: #fff;
    }

    .items::-webkit-scrollbar {
        display: none;
    }

    .item {
        margin: 0 0.75%;
    }

    span.d-block.today {
        font-size: 1rem;
    }

    span.d-block.day {
    line-height: 0;
    font-size: 0.7rem;
    padding: 6px 0;
}

    span.d-block.date {
        font-size: 1.5rem;
        padding: 0;
    }

    span.d-block.month {
        line-height: 0;
        /* font-size: 0.7rem; */
        padding: 5px 0;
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
        background: var(--primary-color);
        color: #fff;
        padding: 6px 0px 5px 1px;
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
    }
    .silder-container{
        position: absolute;
        width: 100%;
        z-index: 97;
        padding: 20px 10px;
    }

    .mapCustomButton {
        background: var(--sidebar-color) !important;
        padding: 10;
        width: 40px;
        border-radius: 20px;
        height: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .mapCustomButton.active {
        border: none;
        /* transform: scale(1.15); */
        background: #197729 !important;
        color: #eeeeeeff !important;
    }
</style>
<div class="col-lg-12 silder-container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card main-card mb-0 position-relative border-0" style="min-height: 60px;border: none">
                <div class="card-body py-2 px-0">
                    <div class="items border-theme" id="pastMonthSlider"></div>
                    <div class="btn text-color dayButtonSlideBack">
                        <div class="position-relative w-100 h-100">
                            <i class="fas fa-sm fa-fw me-2 fa-angle-double-right dayButtonSlide"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-between  flex-wrap mt-2" style="position: absolute; top: 110px; width: fit-content; left: 0;">
            <div class="d-flex flex-column mt-3 gap-3">
                <div class="btn text-color mapCustomButton" style="top: 125px;" title="Live Tracking" id="liveTrackButton">
                        <i class="fa-solid fa-sm fa-fw fa-tower-broadcast" style="font-size: 16px;"></i>
                </div>
                <div class="btn text-color mapCustomButton" id="ctTripReplay" style="top: 150px;" title="Custom Trip replay" onclick="showModal('customTripModal')">
                        <i class="fa-solid fa-sm fa-fw fa-calendar-days" style="font-size: 16px;"></i>
                </div>
                <div class="btn text-color mapCustomButton" id="ctgetAllzone" style="top: 150px;" title="Get Zone">
                        <i class="fa-solid fa-circle-nodes fa-sm fa-fw" style="font-size: 16px;"></i>
                </div>
                 <div class="btn text-color mapCustomButton toggleUCButton" id="ucBoundaries" style="top: 150px;" title="Get Uc Zone">
                        <i class="fa-solid fa-sm fa-fw fa-map-location-dot" style="font-size: 16px;"></i>
                </div>
            </div>

            <div class='mt-3'>
                <button type="button" class="btn text-color main-card" id="customRangeShow" style="display: none;">
                    <!--date range mention from to   -->
                    <span class='d-block'>
                        <!-- <span id="startDate">(Jan 8, 2025 at 12:00 AM)</span> - <span id="endDate">(Jan 9, 2025 at 12:00 AM)</span> -->
                        <span id="startDate"></span> - <span id="endDate"></span>
                    </span>
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    /**
     * * Slider Functionality
     */

    const slider = document.querySelector(".items");
    let isDown = false;
    let startX;
    let scrollLeft;
    let day_list = [];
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
        let butttonSlide = document.querySelector(".dayButtonSlide");
        walk >= 0 ?
            butttonSlide.classList.remove(
                "dayButtonSlideLeft",
                "fa-angle-double-left"
            ) :
            butttonSlide.classList.add(
                "dayButtonSlideLeft",
                "fa-angle-double-left"
            );
    });
    const dates = [];

    // Days Arrays
    const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    for (let i = 0; i <= 28; i++) {
        const date = new Date();
        const previous = new Date(date.getTime());
        previous.setDate(date.getDate() - i);
        dates.push(previous);


        // day list
        const year = previous.getFullYear();
        const month = (previous.getMonth() + 1).toString().padStart(2, '0'); // Adding 1 as getMonth() returns 0-11
        const day = previous.getDate().toString().padStart(2, '0');
        const formattedDate = `${year}-${month}-${day}`;
        day_list.push(formattedDate);
    }


    let pastMonthSlider = document.querySelector('#pastMonthSlider');

    // First add "Custom" button
    // pastMonthSlider.innerHTML += `
    // <button type="button" class="btn text-color" id="customButton" onclick="handleCustom()">
    //     <span class='d-block'>Custom</span>
    // </button>
    // <div class="sliderSeprater"></div>
    // `;

    // Generate Dates
    dates.map((date, id) => {
        const getMonth = date.toLocaleString('default', {
            month: 'short',
        });
        const getDate = date.getDate();
        const getDay = date.getDay();
        let pastMonthSlider = document.querySelector('#pastMonthSlider');
        pastMonthSlider.innerHTML += `
                  <button type="button" class="btn text-color ${id === 0 ? 'active' : ''
            }" id="dayButton${id}" onclick="handleDaySelection(this.id,${id})">
                    ${id === 0
                ? `<span class='d-block today'>Today</span>`
                : `<span class='d-block day mx-2'>${days[getDay]}</span><span class='d-block date'>${getDate}</span><span class='d-block month'>${getMonth}</span>`
            }
                  </button>
                  
                  <div class="${id === 0 ? '' : ' sliderSeprater'}"></div>
                  `;
    });


    
</script>