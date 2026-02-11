<style>
    .sliderWrapper {
        position: relative;
        width: 100%;
        padding: 1rem;
    }

    .horizontalScroller {
        display: flex;
        overflow-x: auto;
        overflow-y: hidden;
        gap: 1rem;
        scroll-behavior: smooth;
        scrollbar-width: none;
        -ms-overflow-style: none;
        flex-wrap: nowrap;
        user-select: none;
        -webkit-user-drag: none;
        touch-action: pan-x;
        padding: 12px 2.5rem;
    }

    .horizontalScroller::-webkit-scrollbar {
        display: none;
    }

    .vehicleCard {
        flex: 0 0 calc(100% / 3 - 1rem);
        min-width: 250px;
        /* background: var(--primary-color) !important; */
        font-size: 12px;
        color: var(--text-color);
        border-radius: 8px;
        margin-left: 0.25rem;
        margin-right: 0.25rem;
        box-shadow: 0 2px 6px rgb(0 0 0 / 51%);
        cursor: pointer;
    }

    .vehicleCard .card-body {
        padding: 12px;

    }

    .cardHeader h6 {
        margin: 0;
        font-size: 14px;
    }

    .cardInfoRow {
        font-size: 12px;
    }

    .indicatorDot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .dotGreen {
        background-color: green;
    }

    .dotRed {
        background-color: red;
    }

    @media (max-width: 992px) {
        .vehicleCard {
            flex: 0 0 calc(100% / 2 - 1rem);
        }
    }

    @media (max-width: 576px) {
        .vehicleCard {
            flex: 0 0 100%;
            min-width: 100%;
        }
    }

    .scrollBtn {
        position: absolute;
        background: var(--primary-color);
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 5;
        cursor: pointer;
    }

    .scrollBtn.prev {
        top: 50%;
        left: 0.5rem;
        transform: translateY(-50%);
    }

    .scrollBtn.next {
        top: 50%;
        right: 0.5rem;
        transform: translateY(-50%);
    }

    /* Fleet Card Wrapper */
    .fleetCardWrapper {
        position: absolute;
        bottom: 0;
        width: 100%;
        z-index: 97;
        transform: translateY(0%);
        transition: transform 0.4s ease;
        padding: 10px 10px;
    }

    /* When hidden: move entire wrapper down */
    .fleetCardWrapper.hidden {
        transform: translateY(calc(100% - 36px));
        /* leave room for arrow */
    }

    /* Arrow toggle tab (attached to card's top center) */
    .fleetToggleTab {
        position: absolute;
        top: 12px;
        left: 50%;
        transform: translate(-50%, -50%);
        background: var(--primary-color);
        color: white;
        border-radius: 999px;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 99;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.4);
        transition: transform 0.3s ease;
    }

    .sliderWrapper {
        overflow: hidden;
        transition: max-height 0.2s ease, padding 0.1s ease, opacity 0.1s ease;
        max-height: 1000px;
        opacity: 1;
    }

    .sliderWrapper {
        overflow: hidden;
        transition: max-height 0.2s ease, opacity 0.2s ease;
        max-height: 1000px;
        /* large enough for full content */
        opacity: 1;
    }

    /* Collapse animation */
    .sliderWrapper.collapsing {
        max-height: 0;
        opacity: 0;
    }

    /* Fully hidden after animation */
    .sliderWrapper.hidden {
        display: none;
    }


    .fleetToggleTab.rotate i {
        transform: rotate(180deg);
        transition: transform 0.3s ease;
    }

    .fleetToggleTab.down {
        bottom: 60px;
    }

    .vehicleCard.active {
        border: 2px solid var(--primary-color);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.6);
        transform: scale(1.02);
        transition: transform 0.2s ease;
        background: #62a87e6e !important;
    }
</style>

<div class="fleetCardWrapper" id="fleetCard">
    <div class="fleetToggleTab" id="fleetToggleBtn">
        <i class="fas fa-chevron-down"></i>
    </div>
    <div class="sliderWrapper main-card" id="sliderWrapper">
        <button class="scrollBtn prev" onclick="navigateSlider('back')"><i class="fas fa-chevron-left"></i></button>
        <button class="scrollBtn next" onclick="navigateSlider('forward')"><i class="fas fa-chevron-right"></i></button>
        <div class="horizontalScroller" id="vehicleSlider">
            <!-- poulate from javascript -->
        </div>
    </div>
</div>
<!-- </div> -->
<script>
    const toggleBtn = document.getElementById('fleetToggleBtn');
    const sliderWrapper = document.getElementById('sliderWrapper');

    let isfleetCardVisible = true;
    toggleBtn.addEventListener('click', () => {
        console.log(`Toggling fleet card visibility: ${isfleetCardVisible}`);
        if (isfleetCardVisible) {
            const fullHeight = sliderWrapper.scrollHeight + 'px';
            sliderWrapper.style.maxHeight = fullHeight;
            requestAnimationFrame(() => {
                sliderWrapper.classList.add('collapsing');
            });
            setTimeout(() => {
                sliderWrapper.classList.add('hidden');
            }, 400);

            toggleBtn.classList.add('rotate');
            toggleBtn.classList.add('down');

        } else {
            sliderWrapper.classList.remove('hidden');
            void sliderWrapper.offsetHeight;
            sliderWrapper.classList.remove('collapsing');
            sliderWrapper.style.maxHeight = sliderWrapper.scrollHeight + 'px';

            setTimeout(() => {
                sliderWrapper.style.maxHeight = '';
            }, 400);

            toggleBtn.classList.remove('rotate');
            toggleBtn.classList.remove('down');
        }

        isfleetCardVisible = !isfleetCardVisible;
    });

   

    function navigateSlider(direction) {
        const container = document.getElementById('vehicleSlider');
        const isMobileView = window.innerWidth <= 576;
        const card = container.querySelector('.vehicleCard');
        const scrollAmount = card ? card.offsetWidth + 16 : 300; // 16 for gap

        const scrollOptions = {
            behavior: 'smooth'
        };

        if (direction === 'back') {
            container.scrollBy(isMobileView ?
                {
                    left: -scrollAmount,
                    ...scrollOptions
                } :
                {
                    left: -scrollAmount,
                    ...scrollOptions
                });
        } else {
            container.scrollBy(isMobileView ?
                {
                    left: scrollAmount,
                    ...scrollOptions
                } :
                {
                    left: scrollAmount,
                    ...scrollOptions
                });
        }
    }

    // Enhanced drag and touch support
    (function enableSmoothDragScroll() {
        const scroller = document.getElementById('vehicleSlider');
        let isDragging = false;
        let startX = 0;
        let scrollLeft = 0;

        // Mouse drag
        scroller.addEventListener('mousedown', (e) => {
            isDragging = true;
            startX = e.pageX - scroller.offsetLeft;
            scrollLeft = scroller.scrollLeft;
            scroller.style.scrollBehavior = 'auto';
        });

        scroller.addEventListener('mouseleave', () => isDragging = false);
        scroller.addEventListener('mouseup', () => {
            isDragging = false;
            scroller.style.scrollBehavior = 'smooth';
        });

        scroller.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            e.preventDefault();
            const x = e.pageX - scroller.offsetLeft;
            const walk = (x - startX) * 1.2;
            scroller.scrollLeft = scrollLeft - walk;
        });

        // Touch drag
        let touchStartX = 0;
        let touchScrollLeft = 0;

        scroller.addEventListener('touchstart', (e) => {
            touchStartX = e.touches[0].pageX;
            touchScrollLeft = scroller.scrollLeft;
            scroller.style.scrollBehavior = 'auto';
        });

        scroller.addEventListener('touchmove', (e) => {
            const x = e.touches[0].pageX;
            const move = (x - touchStartX) * 1.2;
            scroller.scrollLeft = touchScrollLeft - move;
        });

        scroller.addEventListener('touchend', () => {
            scroller.style.scrollBehavior = 'smooth';
        });
    })();
</script>