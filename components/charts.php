<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
<!-- <link rel="stylesheet" href="assets/css/plugins/bootstrap.min.css"> -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- <script async defer src="assets/js/plugins/bootstrap.bundle.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script
    src="https://cdnjs.cloudflare.com/ajax/libs/chartjs-plugin-annotation/1.0.2/chartjs-plugin-annotation.min.js"></script>


<style>
    .swiper {
        width: 100%;
        min-height: 244px;
        max-height: 244px;
    }

    .swiper-slide {
        display: flex;
        justify-content: center;
        align-items: center;
        /* background: #fff; */
        padding: 0 10px;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .chart-container {
        width: 100%;
        height: 250px;
    }

    .swiper-slide {
        text-align: center;
        font-size: 18px;
        /* background: #fff; */
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .swiper-slide img {
        display: block;
        width: 100%;
        height: 100%;
    }

    .text-theme {
        font-size: 11px;
    }

    .slide-text {
        font-size: 13px;
    }

    .ms-parent {
        display: inline-block;
        position: relative;
        vertical-align: middle;
        width: 100% !important;
        color: var(--text-color) !important;
        background-color: var(--sidebar-color) !important;
    }

    .ms-choice>span.placeholder {
        /* color: #000000; */
        font-size: 11px;
        color: var(--text-color) !important;
        background-color: var(--sidebar-color) !important;
    }

    .ms-drop {
        right: 0;
    }

    .ms-choice>span {
        font-size: 12px;
        color: var(--text-color) !important;
        background-color: var(--sidebar-color) !important;
    }

    .comparison-text {
        font-size: 13px;
        /* color: #9e9b9a; */
        margin-top: -2px;
    }

    .custprogress-bar {
        position: relative;
        background-color: #ffffff00;

        border-radius: 5px;
        overflow: hidden;
        height: 30px;
        width: 100%;
        margin: 10px 0;
    }

    .custprogress-fill {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: #fff;
        border-radius: 2px;
        transition: width 0.5s ease;
    }

    .custprogress-fill.two {
        background-color: #bebfc4c7;
    }

    span.progress-text {
        position: absolute;
        top: 50%;
        left: 4%;
        transform: translate(-4%, -50%);
        font-weight: 500;
        font-size: 12px;
        color: var(--text-color);
    }

    .progress-unit {
        font-size: 22px;
        margin: 10px 0 10px 0;
        font-weight: 600;
        color: var(--text-color);
    }

    .progress-units {
        font-size: 12px;
        color: #969593;
        font-weight: 600;
    }

    .card1 {
        background-color: #fff;
        border-radius: 0;
        box-shadow: none;
        padding: 0 20px;
        border: 1px solid rgba(0, 0, 0, .125);
    }

    .card1-header {
        font-size: 18px;
        font-weight: bold;
        padding: 0.75rem 0rem;
    }

    button#Mileage-tab.active {
        background: #a1ca35ba;
    }

    button#Amount-tab.active {
        background: #f9bd3bba;
    }

    button#Fuel-tab.active {
        background: #3498dcc2;
    }

    button#Mileage-tab:focus {
        outline: 0;
        box-shadow: none;
    }

    button#Fuel-tab:focus {
        outline: 0;
        box-shadow: none;
    }

    button#Amount-tab:focus {
        outline: 0;
        box-shadow: none;
    }

    .custprogress-bar-container {
        padding-bottom: 10px;
    }

    .ms-drop {
        width: auto;
        min-width: 100%;
        overflow: hidden;
        display: none;
        margin-top: -1px;
        padding: 0;
        position: absolute;
        z-index: 1000;
        background: #fff;
        color: #000;
        border: 1px solid #aaa;
        border-radius: 4px;
        left: 0;
        width: fit-content;
        color: var(--text-color) !important;
        background-color: var(--sidebar-color) !important;
    }

    .ms-drop ul>li .disabled {
        font-weight: normal !important;
        opacity: 0.75;
        filter: Alpha(Opacity=35);
        cursor: default;
    }

    .ms-drop ul>li .disabled input {
        display: none;
    }
</style>



<div class="row">
    <div class="col-md-12 pl-4 mt-3">
        <div class="card main-card py-2">
            <!-- style="border-bottom: 0.25px solid var(--text-color);" -->
            <div class="card-header d-flex justify-content-between align-items-center" style="border-bottom: 0 !important;">
                <div>
                    <h6 class="card-title mb-0"><i class="fa-solid fa-chart-simple"
                            style="font-size: 18px;color: #58D68D;"></i> Statistics</h6>
                    <p class="card-subTitle mb-0 ms-1 lh-lg">Statistics of (<span class="vehicleNumber" style="color: #58D68D;">All Vehicle</span>)</p>
                </div>
            </div>
            <div id="chartJsDoughnutChart" class="mt-2">
                <div class="" style="border: 0;">
                    <div class="card-body pt-0">
                        <!-- <h5 class="text-theme mb-2">
                                <span id="chartTitle">Past Seven</span>
                                <span class="vehicleNumber">(<span id="selectedValuesDiv">All selected</span>)</span>
                            </h5> -->
                        <div class="d-flex justify-content-evenly align-items-center">
                            <div class="swiper mySwiper">
                                <div class="swiper-wrapper" id="pastSevChart"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="chartJsDoughnutChart">
                <div class="" style="border: 0;">
                    <div class="card-body pt-0">
                        <!-- <h5 class="text-theme mb-2">
                                <span id="chartTitle">Past 28 Days</span>
                                <span class="vehicleNumber">(<span id="selectedValuesDiv">All selected</span>)</span>
                            </h5> -->
                        <div class="d-flex justify-content-evenly align-items-center">
                            <div class="swiper mySwiper">
                                <div class="swiper-wrapper" id="lastMonthChart"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12 pl-4 mt-4">
        <div class="card main-card">
            <!-- <div class="mt-3 px-4">
                <h6 class="card-title mb-0"><i class="fa-solid fa-chart-simple" style="font-size: 18px;color: #58D68D;"></i> Statistics</h6>
                <p class="card-subTitle mb-2">Statistics of (<span style="color: #58D68D;">All Vehicle</span>)</p>
            </div> -->

            <div class="tab my-3 px-4" style="border: 0; border-radius: 6px !important;">
                <ul class="nav nav-pills nav-justified" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="btn tablinks nav-link w-100 py-1 active text-color fw-bold" id="Mileage-tab"
                            data-bs-toggle="tab" data-bs-target="#Mileage" type="button" role="tab"
                            aria-controls="Mileage" aria-selected="true">
                            Mileage
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="btn tablinks nav-link w-100 py-1 text-color fw-bold" id="Amount-tab"
                            data-bs-toggle="tab" data-bs-target="#Amount" type="button" role="tab"
                            aria-controls="Amount" aria-selected="false">
                            Amount
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="btn tablinks nav-link w-100 py-1 text-color fw-bold" id="Fuel-tab"
                            data-bs-toggle="tab" data-bs-target="#Fuel" type="button" role="tab" aria-controls="Fuel"
                            aria-selected="false">
                            Fuel
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content px-4" id="myTabContent">
                <div class="tab-pane fade show active" id="Mileage" role="tabpanel" aria-labelledby="Mileage-tab">
                    <div class="card-container" id="milageCardContainer"></div>
                </div>
                <div class="tab-pane fade" id="Amount" role="tabpanel" aria-labelledby="Amount-tab">
                    <div class="card-container" id="amountCardContainer"></div>
                </div>
                <div class="tab-pane fade" id="Fuel" role="tabpanel" aria-labelledby="Fuel-tab">
                    <div class="card-container" id="fuelCardContainer"></div>
                </div>
            </div>


        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.30.1/moment.min.js"></script>
<script>
    let chartInstances = [];
    const psdChartData = [{
            id: "chart0",
            img: "trips.png",
            title: "Total Trips"
        },
        {
            id: "chart1",
            img: "mileage.png",
            title: "Total Mileage"
        },
        {
            id: "chart2",
            img: "fuel Icon.png",
            title: "Total Fuel"
        },
        {
            id: "chart3",
            img: "Amount.png",
            title: "Total Fuel Cost"
        }
    ];
    const pmdChartData = [{
            id: "chart5",
            img: "mileage.png",
            title: "Total Mileage"
        },
        {
            id: "chart6",
            img: "fuel Icon.png",
            title: "Total Fuel"
        },
        {
            id: "chart4",
            img: "trips.png",
            title: "Total Trips"
        },
        {
            id: "chart7",
            img: "Amount.png",
            title: "Total Fuel Cost"
        }
    ];

    function generateChartSlides(data, period, id) {
        // document.getElementById("chartTitle").textContent = period;
        document.getElementById(id).innerHTML = data.map(chart => `
            <div class="swiper-slide">
                <div class="" style="max-width: 400px; width: 100%">
                    <div class="card-body p-0 m-0">
                        <div class="d-flex align-items-center h4 mb-2">
                            <div class="d-flex align-items-center">
                                <div>
                                    <span><img src="./assets/img/Past Seven Days/${chart.img}" alt="" style="width: 35px;max-height:35px;" /></span>
                                </div>
                                <div class="mx-2 slide-text" style="text-align: left">
                                    <div class="fw-bold fs-18px text-color">${chart.title}</div>
                                    <div class="fw-bold fs-14px text-color">For ${period}</div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="chart mb-2 mt-4">
                                <canvas id="${chart.id}" class="w-100" style="width: 100%;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    }

    generateChartSlides(psdChartData, "Past Seven Days", 'pastSevChart');
    generateChartSlides(pmdChartData, "Past Last Month", 'lastMonthChart');
    let chart0, chart1, chart2, chart3;
    let chart4, chart5, chart6, chart7;
    let swiper = new Swiper('.mySwiper', {
        spaceBetween: 10,
        centeredSlides: true,
        loop: true,
        autoplay: {
            delay: 10000,
            // delay: 10000000000000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
    });
    var titleTooltip = (tooltipItems) => {
        return '';
    };
    var handlebarChartJs = function(
        tripChart,
        mileageChart,
        fuelChart,
        FuelAmountChart,
        tripsPMChart,
        mileagePMChart,
        fuelPMChart,
        fuelAmountPMChart
    ) {
        const extractData = (chartData) => ({
            values: Object.values(chartData), // Add empty spaces
            labels: Object.keys(chartData),
            average: Object.values(chartData).reduce((acc, val) => acc + val, 0) / Object.values(chartData).length
        });

        const trip = extractData(tripChart);
        const mileage = extractData(mileageChart);
        const fuel = extractData(fuelChart);
        const fuelAmount = extractData(FuelAmountChart);
        const tripsPM = extractData(tripsPMChart);
        const mileagePM = extractData(mileagePMChart);
        const fuelPM = extractData(fuelPMChart);
        const fuelAmountPM = extractData(fuelAmountPMChart);
        const dayLabels = trip.labels.map(date => new Date(date).toLocaleDateString('en-US', {
            weekday: 'short'
        })[0]);
        dayLabels.unshift('', '', '');
        trip.labels.unshift(0, 0, 0);
        trip.values.unshift(0, 0, 0);
        mileage.labels.unshift(0, 0, 0);
        mileage.values.unshift(0, 0, 0);
        fuel.labels.unshift(0, 0, 0);
        fuel.values.unshift(0, 0, 0);
        fuelAmount.labels.unshift(0, 0, 0);
        fuelAmount.values.unshift(0, 0, 0);
        const labels = Object.keys(tripsPMChart).map(date => new Date(date).getDate());

        function createChartOptions(average, color) {
            return {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 1500,
                    easing: 'easeInSine'
                },
                plugins: {
                    annotation: {
                        annotations: {
                            averageLine: {
                                type: 'line',
                                mode: 'horizontal',
                                scaleID: 'y',
                                value: average,
                                borderColor: color,
                                borderWidth: 1.5,
                                label: {
                                    enabled: true,
                                    content: `Avg: ${average.toFixed()}`,
                                    position: "start",
                                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                    color: '#FFFFFF',
                                    font: {
                                        size: 20,
                                        weight: 'bold',
                                        family: 'Arial, sans-serif'
                                    },
                                    padding: {
                                        top: 8,
                                        right: 12,
                                        bottom: 8,
                                        left: 12
                                    },
                                    borderRadius: 5,
                                    textAlign: 'center',
                                    shadowOffsetX: 2,
                                    shadowOffsetY: 2,
                                    shadowBlur: 4,
                                    shadowColor: 'rgba(0, 0, 0, 0.3)',
                                },
                            },
                        }
                    },
                    datalabels: {
                        display: false
                    },
                    legend: {
                        display: false
                    },
                    tooltip: {
                        yAlign: 'bottom',
                        displayColors: false,
                        callbacks: {
                            beforeTitle: () => 'Total',
                            title: () => '',
                            label: (context) => {
                                const labelsMap = {
                                    'Trips': 'trips',
                                    'Mileage': 'km',
                                    'Fuel': 'ltr',
                                    'Fuel Amount': 'Rs'
                                };
                                return `${context.formattedValue} ${labelsMap[context.dataset.label] || ''}`;
                            },
                            footer: (context) => moment(context[0].dataset.ChartDataLabels[context[0].dataIndex]).format('MMMM Do YYYY'),
                        },
                        bodyFont: {
                            size: 13,
                            weight: 'bold'
                        },
                        titleFont: {
                            size: 10,
                            weight: 'bold'
                        },
                        footerFont: {
                            size: 10
                        },
                        backgroundColor: '#f1f1f1',
                        titleColor: '#a4a4a4',
                        bodyColor: '#010101',
                        footerColor: '#a4a4a4',
                    },
                },
                scales: {
                    x: {
                        stacked: true,
                        grid: {
                            display: false,
                            drawBorder: false,
                            drawOnChartArea: false,
                            drawTicks: false
                        },
                        ticks: {
                            color: color,
                            padding: 10,
                            weight: 'bold'
                        },
                    },
                    y: {
                        min: 0,
                        beginAtZero: true,
                        ticks: {
                            display: false
                        },
                        grid: {
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false,
                            drawBorder: false,
                            border: false,
                        },
                    },
                },
            };
        }

        function createLineChartOptions(color) {
            return {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 1500,
                    easing: 'easeInSine'
                },
                plugins: {
                    datalabels: {
                        display: false
                    },
                    legend: {
                        display: false
                    },
                    tooltip: {
                        yAlign: 'bottom',
                        displayColors: false,
                        callbacks: {
                            beforeTitle: () => 'Total',
                            title: () => '',
                            label: (context) => {
                                const labelsMap = {
                                    'Trips': 'trips',
                                    'Mileage': 'km',
                                    'Fuel': 'ltr',
                                    'Fuel Amount': 'Rs'
                                };
                                return `${context.formattedValue} ${labelsMap[context.dataset.label] || ''}`;
                            },
                            footer: (context) => moment(context[0].dataset.ChartDataLabels[context[0].dataIndex]).format('MMMM Do YYYY'),
                        },
                        bodyFont: {
                            size: 13,
                            weight: 'bold'
                        },
                        titleFont: {
                            size: 10,
                            weight: 'bold'
                        },
                        footerFont: {
                            size: 10
                        },
                        backgroundColor: '#f1f1f1',
                        titleColor: '#a4a4a4',
                        bodyColor: '#010101',
                        footerColor: '#a4a4a4',
                    },
                },
                scales: {
                    x: {
                        stacked: true,
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            color: color,
                            autoSkip: true,
                            autoSkipPadding: 10,
                            maxRotation: 0,
                            minRotation: 0,
                        },
                    },
                    y: {
                        min: 0,
                        beginAtZero: true,
                        ticks: {
                            display: false
                        },

                        grid: {
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false,
                            drawBorder: false
                        },
                    },
                },

            };
        }

        function createChart(id, type, label, dataset, labels, average, color, options) {
            const ctx = document.getElementById(id).getContext('2d');
            let chart =new Chart(ctx, {
                type: type,
                data: {
                    labels: labels,
                    datasets: [{
                        label: label,
                        data: dataset.values,
                        ChartDataLabels: dataset.labels,
                        backgroundColor: type === 'bar' ? '#dcdedf' : color + 'ab',
                        borderWidth: 1,
                        borderRadius: 5,
                        pointRadius: 3,
                        pointBackgroundColor: color,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 1.5,
                        lineTension: 0,
                        fill: type === 'line',
                    }],
                },
                options: options || createChartOptions(average, color),
            });
            chartInstances.push(chart); // Store the chart instance
        }
        const barCharts = [{
                id: 'chart0',
                label: 'Trips',
                dataset: trip,
                color: '#dd2e02'
            },
            {
                id: 'chart1',
                label: 'Mileage',
                dataset: mileage,
                color: '#46d05b'
            },
            {
                id: 'chart2',
                label: 'Fuel',
                dataset: fuel,
                color: '#08b8cf'
            },
            {
                id: 'chart3',
                label: 'Fuel Amount',
                dataset: fuelAmount,
                color: '#ffd300'
            }
        ];
        barCharts.forEach(chart => createChart(chart.id, 'bar', chart.label, chart.dataset, dayLabels, chart.dataset.average, chart.color));
        const lineCharts = [{
                id: 'chart4',
                label: 'Trips',
                dataset: tripsPM,
                color: '#dd2e02'
            },
            {
                id: 'chart5',
                label: 'Mileage',
                dataset: mileagePM,
                color: '#46d05b'
            },
            {
                id: 'chart6',
                label: 'Fuel',
                dataset: fuelPM,
                color: '#08b8cf'
            },
            {
                id: 'chart7',
                label: 'Fuel Amount',
                dataset: fuelAmountPM,
                color: '#ffd300'
            }
        ];
        lineCharts.forEach(chart => createChart(chart.id, 'line', chart.label, chart.dataset, labels, null, chart.color, createLineChartOptions(chart.color)));
    };

    function destroyChart() {
    // console.log('Destroying charts...');
    chartInstances.forEach(chart => {
        if (chart) {
            chart.destroy();
        }
    });
    chartInstances = []; // Clear the array
}

    

    let pgFuelData = [];
    let pgCostData = [];
    let pgDistanceData = [];

    function createArrayOfObject(resp, key) {
        let data = [{
                title: 'Recent',
                value1: resp['Today'][key],
                value2: resp['Yesterday'][key],
            },
            {
                title: 'Week',
                value1: resp['This Week'][key],
                value2: resp['Last Week'][key],
            },
            {
                title: 'Month',
                value1: resp['This Month'][key],
                value2: resp['Last Month'][key],
            }
        ];
        return data
    }


    function createProgressCard(
        cardId,
        id,
        title,
        value1,
        value2,
        color,
        type,
        dateRange
    ) {
        // Check if a card with the same id already exists and remove it
        const existingCard = document.getElementById(id);
        if (existingCard) {
            existingCard.parentNode.removeChild(existingCard);
        }

        const maxValue = Math.max(value1, value2);
        const progress1 = (value1 / maxValue) * 100;
        const progress2 = (value2 / maxValue) * 100;
        const unit =
            type === 'Mileage' ? 'Km' : type === 'Fuel' ? 'Ltr' : 'Pkr';

        const cardHTML = `
        <div id="${id}" class="main-card mb-3">
            <div class="card-header card1-header" style='color:${color};font-weight: 700;'>
                <div>${type} - ${title}</div>
                <div class="comparison-text text-color" style="opacity:0.9" id="comparison-${id}">Loading...</div>
            </div>
            <div class="custprogress-bar-container">
                <div class="progress-unit">
                    ${numberFormat(value1.toFixed())} <span class="progress-units">${unit}</span>
                </div>
                <div class="custprogress-bar">
                <span class="progress-text">${getFormattedDate(
            title == 'Recent' ? 'Today' : 'This ' + title
        )}</span>
                <div class="custprogress-fill" style="width: ${progress1}%; background-color: ${color};"></div>
                </div>
                <div class="progress-unit">
                    ${numberFormat(value2.toFixed())} <span class="progress-units">${unit}</span>
                </div>
                <div class="custprogress-bar">
                <span class="progress-text">${getFormattedDate(
            title == 'Recent' ? 'Yesterday' : 'Last ' + title
        )}</span>
                <div class="custprogress-fill two" style="width: ${progress2}%"></div>
                </div>
            </div>
            </div>
        `;

        document.getElementById(cardId).innerHTML += cardHTML;
        updateComparisonText(`comparison-${id}`, value1, value2, color, title, unit);
    }

    function updateComparisonText(
        id,
        current,
        previous,
        color,
        period,
        type
    ) {
        const comparisonText = document.getElementById(id);
        const difference = current - previous;
        if (difference < 0) {
            comparisonText.innerHTML = `You have driven <span style="color:${color}">${numberFormat(Math.abs(difference.toFixed()))} ${type}</span> less than ${period === 'Recent' ? 'Yesterday' : 'this ' + period
                }`;
        } else {
            comparisonText.innerHTML = `You have driven <span style="color:${color}">${numberFormat(Math.abs(difference.toFixed()))} ${type}</span> more than ${period === 'Recent' ? 'Yesterday' : period
                }`;
        }
    }

    function getFormattedDate(key) {
        const today = moment();
        const yesterday = moment().subtract(1, 'days');
        const startOfThisWeek = moment().startOf('week').add(1, 'days');
        const endOfThisWeek = moment().endOf('week');
        const startOfLastWeek = startOfThisWeek.clone().subtract(1, 'weeks');
        const endOfLastWeek = endOfThisWeek.clone().subtract(1, 'weeks');
        const startOfThisMonth = moment().startOf('month');
        const endOfThisMonth = today;
        const startOfLastMonth = startOfThisMonth.clone().subtract(1, 'months');
        const endOfLastMonth = startOfThisMonth.clone().subtract(1, 'days');
        const formattedDates = {
            Today: `Today ${today.format('DD MMM')}`,
            Yesterday: `Yesterday ${yesterday.format('DD MMM')}`,
            'This Week': `This Week ( ${startOfThisWeek.format(
                'DD MMM'
            )} - ${endOfThisWeek.format('DD MMM')} )`,
            'Last Week': `Last Week ( ${startOfLastWeek.format(
                'DD MMM'
            )} - ${endOfLastWeek.format('DD MMM')} )`,
            'This Month': `This Month ${startOfThisMonth.format(
                'DD MMM'
            )} - ${endOfThisMonth.format('DD MMM')}`,
            'Last Month': `Last Month ${startOfLastMonth.format(
                'DD MMM'
            )} - ${endOfLastMonth.format('DD MMM')}`,
        };
        return formattedDates[key];
    }

        function  populateCharts(resp){
            destroyChart();

            handlebarChartJs(
                resp['past seven days']['Trips'],
                resp['past seven days']['Mileage'],
                resp['past seven days']['Fuel'],
                resp['past seven days']['FuelCost'],
                resp['past twenty eight days']['Trips'],
                resp['past twenty eight days']['Mileage'],
                resp['past twenty eight days']['Fuel'],
                resp['past twenty eight days']['FuelCost']
            );

            pgDistanceData = createArrayOfObject(resp, 'distance')
            pgFuelData = createArrayOfObject(resp, 'fuel')
            pgCostData = createArrayOfObject(resp, 'cost')
            pgDistanceData.forEach((item, index) => {
                createProgressCard(
                    'milageCardContainer',
                    `comparison${index}`,
                    item.title,
                    item.value1,
                    item.value2,
                    '#a1ca35ba',
                    'Mileage'
                );
            });
            pgCostData.forEach((item, index) => {
                createProgressCard(
                    'amountCardContainer',
                    `comparison1${index}`,
                    item.title,
                    item.value1,
                    item.value2,
                    '#f9bd3bba',
                    'Amount'
                );
            });
            pgFuelData.forEach((item, index) => {
                createProgressCard(
                    'fuelCardContainer',
                    `comparison2${index}`,
                    item.title,
                    item.value1,
                    item.value2,
                    '#3498dcc2',
                    'Fuel'
                );
            });
        }


    function handleChartApiWithFilter(vehicleData) {
        destroyChart();
        const vid = Object.keys(vehicleData);
        // console.log(vid.toString());

        const formData = new FormData();
        formData.append("vehicle_id", vid.toString());

        $.ajax({
            url: './controller/dashboard/statistics_vehicle.php',
            type: 'post',
            data: formData,
            processData: false,
            contentType: false,
            success: function(resp) {
                // console.log(resp);
                populateCharts(resp);
            }
        })
    }

    // handleChartApiWithFilter();
</script>