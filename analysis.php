<style>
    /* .analysisContainer {
        width: 100%;
    }

    .analysisCardContainer {
        width: 100%;
        max-width: 1700px;
        height: 155px;
        display: flex;
        align-items: center;
        justify-content: flex-start;
    }

    .fuel-card {
        height: 125px !important;
        box-shadow: 0 0 12px #0000000F;
    }

    .fuel-info {
        text-align: left;
    }

    .fuel-percent {
        color: var(--primary-color)
    }

    .fuel-percent>span {
        padding: 0 18px;
        font-size: 11px;
        background-color: #E0F2FF;
        border-radius: 12px;
        text-align: center;
    }

    .fuel-cost {
        font-size: 14px;
        color: #6a6a6a;
        line-height: 1.5em;
    }

    .fuel-cost .cost {
        font-size: 24px;
        font-weight: 600;
        color: #333;
    }

    .fuel-cost span {
        font-size: 12px;
        color: #666;
        font-weight: normal;
    }

    .card-chart {
        border-radius: 10px;
        height: 90px;
        position: relative;
    }

    #analysisChart1, #analysisChart2, #analysisChart3, #analysisChart4, #analysisChart5{
        width: 100% !important;
        height: 100% !important;
    } */
    .analysisContainer {
        width: 100%;
        /* margin-top: 20px; */
        max-width: 1700px;
    }

    .analysisCardContainer {
        width: 102%;
        display: flex;
        flex-wrap: wrap;
        /* gap: 10px; */
    }

    .fuel-card {
        width: calc(20% - 16px);
        /* 5 cards per row */
        min-width: 240px;
        height: 155px;
        box-shadow: 0 0 12px #0000000F;
        border-radius: 12px;
        /* line-height: 2.5em; */
    }

    .card-body {
        height: 100%;
        padding: 12px !important;
        display: flex;
        justify-content: space-between;
    }

    .fuel-info {
        width: 50%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        text-align: left;
    }

    .fuel-percent {
        color: var(--primary-color)
    }

    .fuel-percent>span {
        padding: 0 18px;
        font-size: 11px;
        background-color: #E0F2FF;
        border-radius: 12px;
        text-align: center;
    }

    .fuel-cost {
        font-size: 14px;
        color: #6a6a6a;
    }

    .fuel-cost .cost {
        font-size: 24px;
        font-weight: 600;
        color: #333;
    }

    .fuel-cost span {
        font-size: 12px;
        color: #666;
        font-weight: normal;
    }

    .card-chart {
        width: 50%;
        height: 90px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    #analysisChart1,
    #analysisChart2,
    #analysisChart3,
    #analysisChart4,
    #analysisChart5 {
        width: 100% !important;
        height: 100% !important;
    }

    .fleetChartCard {
        /* height: 20.125rem; */
        height: 23.125rem;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: white;
        border-radius: 20px;
    }

    .fleetUsageCard {
        padding: 1.563rem;
    }

    #fleetUsage {
        /* height: 250px !important; */
        height: 290px !important;
    }

    #fleetGauge {
        /* width: 300px; */
        padding: 23px;
        display: flex;
        justify-content: center;
    }

    .fleetChartCard1 {
        /* height: 20.125rem; */
        height: 23.125rem;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: flex-start;
        background-color: white;
        border-radius: 20px;
    }

    .chart-title {
        margin: 0 0 10px 0;
        font-size: 16px;
        font-weight: 600;
    }

    .chart-title span {
        font-size: 12px;
        font-weight: 400;
        color: #777;
    }

    .analysisCustomCard {
        background-color: white;
        border-radius: 20px;
        box-shadow: 0 0 12px #0000000F;
    }
</style>
<?php $title = "Analysis"; ?>
<?php include 'include/header.php'; ?>

<body>
    <?php include 'components/LargeLoader.php'; ?>
    <?php include 'components/miniLoader.php'; ?>
    <div class="container">
        <?php include 'include/menu.php'; ?>
        <section class="home">
            <?php include 'include/nav.php'; ?>
            <div class="analysisContainer">
                <div class="d-flex justify-content-center text-center">
                    <div class="analysisCardContainer row justify-content-between mt-3 mx-0">
                        <div class="card fuel-card rounded-3 col-md-5 col-lg-2 mb-3 mb-3">
                            <div class="card-body d-flex p-2">
                                <div class="fuel-info w-50 d-flex flex-column justify-content-between">

                                    <div class="fuel-percent">
                                        <span>
                                            20%
                                        </span>
                                    </div>

                                    <div class="fuel-cost">
                                        Fuel Cost
                                        <div class="cost">
                                            27K <span>PKR</span>
                                        </div>
                                    </div>

                                </div>
                                <div class="card-chart w-50 d-flex justify-content-center align-items-center">
                                    <canvas id="analysisChart1"></canvas>
                                </div>

                            </div>
                        </div>
                        <div class="card fuel-card rounded-3 col-md-5 col-lg-2 mb-3">
                            <div class="card-body d-flex p-2">
                                <div class="fuel-info w-50 d-flex flex-column justify-content-between">

                                    <div class="fuel-percent">
                                        <span>
                                            20%
                                        </span>
                                    </div>

                                    <div class="fuel-cost">
                                        Fuel Cost
                                        <div class="cost">
                                            27K <span>PKR</span>
                                        </div>
                                    </div>

                                </div>
                                <div class="card-chart w-50 d-flex justify-content-center align-items-center">
                                    <canvas id="analysisChart2"></canvas>
                                </div>

                            </div>
                        </div>
                        <div class="card fuel-card rounded-3 col-md-5 col-lg-2 mb-3">
                            <div class="card-body d-flex p-2">
                                <div class="fuel-info w-50 d-flex flex-column justify-content-between">

                                    <div class="fuel-percent">
                                        <span>
                                            20%
                                        </span>
                                    </div>

                                    <div class="fuel-cost">
                                        Fuel Cost
                                        <div class="cost">
                                            27K <span>PKR</span>
                                        </div>
                                    </div>

                                </div>
                                <div class="card-chart w-50 d-flex justify-content-center align-items-center">
                                    <canvas id="analysisChart3"></canvas>
                                </div>

                            </div>
                        </div>
                        <div class="card fuel-card rounded-3 col-md-5 col-lg-2 mb-3">
                            <div class="card-body d-flex p-2">
                                <div class="fuel-info w-50 d-flex flex-column justify-content-between">

                                    <div class="fuel-percent">
                                        <span>
                                            20%
                                        </span>
                                    </div>

                                    <div class="fuel-cost">
                                        Fuel Cost
                                        <div class="cost">
                                            27K <span>PKR</span>
                                        </div>
                                    </div>

                                </div>
                                <div class="card-chart w-50 d-flex justify-content-center align-items-center">
                                    <canvas id="analysisChart4"></canvas>
                                </div>

                            </div>
                        </div>
                        <div class="card fuel-card rounded-3 col-md-5 col-lg-2 mb-3">
                            <div class="card-body d-flex p-2">
                                <div class="fuel-info w-50 d-flex flex-column justify-content-between">

                                    <div class="fuel-percent">
                                        <span>
                                            20%
                                        </span>
                                    </div>

                                    <div class="fuel-cost">
                                        Fuel Cost
                                        <div class="cost">
                                            27K <span>PKR</span>
                                        </div>
                                    </div>

                                </div>
                                <div class="card-chart w-50 d-flex justify-content-center align-items-center">
                                    <canvas id="analysisChart5"></canvas>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-evenly">
                    <div class="col-lg-7 col-md-12 col-sm-12  mb-3">
                        <!-- width:65.666667%; -->
                         <div class="fleetUsageCard fleetChartCard1">
                             <p class="chart-title">
                                 Fleet Usage <span>(vs Past Month)</span>
                             </p>
                             <canvas id="fleetUsage"></canvas>
                         </div>
                    </div>
                    <div class="col-lg-5 col-md-12 col-sm-12  mb-3">
                        <div class="fleetChartCard">
                            <canvas id="fleetGauge"></canvas>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-evenly text-center">
                    <!-- <div class="col-lg-11 col-md-12 col-sm-12">
                        <div class="row justify-content-evenly"> -->
                            <div class="col-lg-4 col-md-12 col-sm-12 mb-3">
                                <div class="p-3 analysisCustomCard">
                                    <p class="chart-title text-start">
                                        Alerts
                                    </p>
                                    <div style="text-align: end; display:flex;justify-content: flex-end; height: 176px; align-items: end;">
                                        <div style="width: 204px;">
                                            <canvas id="alertsChart" style="width: 243px;"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-12 col-sm-12 mb-3">
                                <div class="p-3 analysisCustomCard">
                                    <p class="chart-title text-start">
                                        Vehicle Mileage
                                    </p>
                                    <div style="text-align: end; display:flex;justify-content: flex-end; height: 176px; align-items: end;">
                                        <div style="width: 204px;">
                                            <canvas id="mileageChart" style="width: 243px;"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-12 col-sm-12 mb-3">
                                <div class="p-3 analysisCustomCard">
                                    <p class="chart-title text-start">
                                        Reporting Vehicle
                                    </p>
                                    <div style="display: flex; align-items: end; justify-content: space-between;  height: 176px;">
                                        <div class="text-content text-start" style="font-size: 38px; font-weight: 600;">87% <br><span style="font-size: 16px; font-weight: normal;">Reporting Vehicles</span></div>
                                        <div style="text-align: end; display:flex;justify-content: flex-end; height: 90px; align-items: end; height: 105px">
                                            <div style="width: 90px; height: 197px">
                                                <div class="chart-wrapper" style="position: relative;">
                                                    <canvas id="reportingChart"></canvas>
                                                    <div style="border-radius: 50%; background-color: #D0ECFF; padding:9px; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); ">
                                                    <i class="fa-solid fa-check center-icon" style="color:#0F75BF;font-size: 22px;"></i>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <!-- </div>
                </div> -->
            </div>
        </section>


        <!-- cards container -->

        <?php include 'include/scripts.php'; ?>
        <?php include 'components/modal.php'; ?>
</body>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx1 = document.getElementById('analysisChart1').getContext('2d');
    const ctx2 = document.getElementById('analysisChart2').getContext('2d');
    const ctx3 = document.getElementById('analysisChart3').getContext('2d');
    const ctx4 = document.getElementById('analysisChart4').getContext('2d');
    const ctx5 = document.getElementById('analysisChart5').getContext('2d');
    const ctx6 = document.getElementById('fleetUsage').getContext('2d');
    const ctx7 = document.getElementById('fleetGauge').getContext('2d');
    const ctx8 = document.getElementById('alertsChart').getContext('2d');
    const ctx9 = document.getElementById('mileageChart').getContext('2d');
    const ctx10 = document.getElementById('reportingChart').getContext('2d');

    const gradient1 = ctx1.createLinearGradient(0, 0, 0, 120);
    gradient1.addColorStop(0, "#D0EBFF");
    gradient1.addColorStop(0.5, "#E7F5FF");
    gradient1.addColorStop(0.9, "#FFFFFF");
    gradient1.addColorStop(1, "#FFFFFF");

    const gradient2 = ctx2.createLinearGradient(0, 0, 0, 120);
    gradient2.addColorStop(0, "#FBDDDD");
    gradient2.addColorStop(0.5, "#FDEDED");
    gradient2.addColorStop(0.9, "#FFFFFF");
    gradient2.addColorStop(1, "#FFFFFF");

    const gradient3 = ctx8.createLinearGradient(0, 0, 0, 120);
    gradient3.addColorStop(0, "#CDCDCD");
    gradient3.addColorStop(1, "#F1F1F1");


    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
            datasets: [{
                data: [10, 14, 15, 17, 15, 18, 11],
                borderWidth: 1,
                borderColor: "#0F75BF",
                pointRadius: 0,
                pointHoverRadius: 3,
                pointHoverBackgroundColor: "#ffffff",
                pointHoverBorderColor: "#3b82f6",
                pointHoverBorderWidth: 1,
                fill: true,
                backgroundColor: gradient1,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                mode: 'nearest',
                intersect: false
            },

            plugins: {
                tooltip: {
                    yAlign: "bottom",
                    displayColors: false,

                    callbacks: {
                        beforeTitle: function(context) {
                            return 'Total';
                        },
                        title: function(context) {
                            return '';
                        },
                        label: function(context) {
                            return `${context.formattedValue} PKR`;
                        },


                        footer: function(context) {
                            return `${context[0]["label"]}`;
                        },
                    },
                    bodyFont: {
                        size: 12,
                        color: '#010101'
                    },
                    backgroundColor: '#f1f1f1',
                    bodyColor: '#010101',
                    titleColor: '#a4a4a4',
                    footerColor: '#a4a4a4',

                },
                legend: {
                    display: false
                }
            },

            scales: {
                x: {
                    display: false
                },
                y: {
                    display: false
                }
            }
        }

    });
    // chart 2
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
            datasets: [{
                data: [10, 14, 15, 17, 15, 18, 11],
                borderWidth: 1,
                borderColor: "#E94235",
                pointRadius: 0,
                pointHoverRadius: 3,
                pointHoverBackgroundColor: "#ffffff",
                pointHoverBorderColor: "#E94235",
                pointHoverBorderWidth: 1,
                fill: true,
                backgroundColor: gradient2,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                mode: 'nearest',
                intersect: false
            },

            plugins: {
                tooltip: {
                    yAlign: "bottom",
                    displayColors: false,

                    callbacks: {
                        beforeTitle: function(context) {
                            return 'Total';
                        },
                        title: function(context) {
                            return '';
                        },
                        label: function(context) {
                            return `${context.formattedValue} PKR`;
                        },


                        footer: function(context) {
                            return `${context[0]["label"]}`;
                        },
                    },
                    bodyFont: {
                        size: 12,
                        color: '#010101'
                    },
                    backgroundColor: '#f1f1f1',
                    bodyColor: '#010101',
                    titleColor: '#a4a4a4',
                    footerColor: '#a4a4a4',

                },
                legend: {
                    display: false
                }
            },

            scales: {
                x: {
                    display: false
                },
                y: {
                    display: false
                }
            }
        }

    });
    //chart 3
    new Chart(ctx3, {
        type: 'line',
        data: {
            labels: ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
            datasets: [{
                data: [10, 14, 15, 17, 15, 18, 11],
                borderWidth: 1,
                borderColor: "#0F75BF",
                pointRadius: 0,
                pointHoverRadius: 3,
                pointHoverBackgroundColor: "#ffffff",
                pointHoverBorderColor: "#3b82f6",
                pointHoverBorderWidth: 1,
                fill: true,
                backgroundColor: gradient1,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                mode: 'nearest',
                intersect: false
            },

            plugins: {
                tooltip: {
                    yAlign: "bottom",
                    displayColors: false,

                    callbacks: {
                        beforeTitle: function(context) {
                            return 'Total';
                        },
                        title: function(context) {
                            return '';
                        },
                        label: function(context) {
                            return `${context.formattedValue} PKR`;
                        },


                        footer: function(context) {
                            return `${context[0]["label"]}`;
                        },
                    },
                    bodyFont: {
                        size: 12,
                        color: '#010101'
                    },
                    backgroundColor: '#f1f1f1',
                    bodyColor: '#010101',
                    titleColor: '#a4a4a4',
                    footerColor: '#a4a4a4',

                },
                legend: {
                    display: false
                }
            },

            scales: {
                x: {
                    display: false
                },
                y: {
                    display: false
                }
            }
        }

    });
    //chart 4
    new Chart(ctx4, {
        type: 'line',
        data: {
            labels: ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
            datasets: [{
                data: [10, 14, 15, 17, 15, 18, 11],
                borderWidth: 1,
                borderColor: "#0F75BF",
                pointRadius: 0,
                pointHoverRadius: 3,
                pointHoverBackgroundColor: "#ffffff",
                pointHoverBorderColor: "#3b82f6",
                pointHoverBorderWidth: 1,
                fill: true,
                backgroundColor: gradient1,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                mode: 'nearest',
                intersect: false
            },

            plugins: {
                tooltip: {
                    yAlign: "bottom",
                    displayColors: false,

                    callbacks: {
                        beforeTitle: function(context) {
                            return 'Total';
                        },
                        title: function(context) {
                            return '';
                        },
                        label: function(context) {
                            return `${context.formattedValue} PKR`;
                        },


                        footer: function(context) {
                            return `${context[0]["label"]}`;
                        },
                    },
                    bodyFont: {
                        size: 12,
                        color: '#010101'
                    },
                    backgroundColor: '#f1f1f1',
                    bodyColor: '#010101',
                    titleColor: '#a4a4a4',
                    footerColor: '#a4a4a4',

                },
                legend: {
                    display: false
                }
            },

            scales: {
                x: {
                    display: false
                },
                y: {
                    display: false
                }
            }
        }

    });
    //chart 5
    new Chart(ctx5, {
        type: 'line',
        data: {
            labels: ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
            datasets: [{
                data: [10, 14, 15, 17, 15, 18, 11],
                borderWidth: 1,
                borderColor: "#0F75BF",
                pointRadius: 0,
                pointHoverRadius: 3,
                pointHoverBackgroundColor: "#ffffff",
                pointHoverBorderColor: "#3b82f6",
                pointHoverBorderWidth: 1,
                fill: true,
                backgroundColor: gradient1,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                mode: 'nearest',
                intersect: false
            },

            plugins: {
                tooltip: {
                    yAlign: "bottom",
                    displayColors: false,

                    callbacks: {
                        beforeTitle: function(context) {
                            return 'Total';
                        },
                        title: function(context) {
                            return '';
                        },
                        label: function(context) {
                            return `${context.formattedValue} PKR`;
                        },


                        footer: function(context) {
                            return `${context[0]["label"]}`;
                        },
                    },
                    bodyFont: {
                        size: 12,
                        color: '#010101'
                    },
                    backgroundColor: '#f1f1f1',
                    bodyColor: '#010101',
                    titleColor: '#a4a4a4',
                    footerColor: '#a4a4a4',

                },
                legend: {
                    display: false
                }
            },

            scales: {
                x: {
                    display: false
                },
                y: {
                    display: false
                }
            }
        }

    });
    //chart 6
    new Chart(ctx6, {
        type: 'line',
        data: {
            labels: ["1", "5", "9", "13", "17", "21", "24", "30"],
            datasets: [{
                    data: [20, 27, 35, 45, 20, 69, 80, 100],
                    borderWidth: 1,
                    borderColor: "#0F75BF",
                    pointRadius: 0,
                    pointHoverRadius: 3,
                    pointHoverBackgroundColor: "#ffffff",
                    pointHoverBorderColor: "#0F75BF",
                    pointHoverBorderWidth: 1,
                    fill: false,
                    tension: 0.4
                },
                {
                    data: [100, 80, 90, 60, 40, 71, 82, 88],
                    borderWidth: 1,
                    borderColor: "#77C1F4",
                    pointRadius: 0,
                    pointHoverRadius: 3,
                    pointHoverBackgroundColor: "#ffffff",
                    pointHoverBorderColor: "#77C1F4",
                    pointHoverBorderWidth: 1,
                    fill: false,
                    tension: 0.4
                },
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                mode: 'nearest',
                intersect: false
            },

            plugins: {
                tooltip: {
                    yAlign: "bottom",
                    displayColors: false,

                    callbacks: {
                        beforeTitle: function(context) {
                            return 'Total';
                        },
                        title: function(context) {
                            return '';
                        },
                        label: function(context) {
                            return `${context.formattedValue} PKR`;
                        },


                        footer: function(context) {
                            return `${context[0]["label"]}`;
                        },
                    },
                    bodyFont: {
                        size: 12,
                        color: '#010101'
                    },
                    backgroundColor: '#f1f1f1',
                    bodyColor: '#010101',
                    titleColor: '#a4a4a4',
                    footerColor: '#a4a4a4',

                },
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    display: true,
                    grid: {
                        display: false,
                        drawBorder: false,
                    },
                },
                y: {
                    display: true,
                    grid: {
                        display: false,
                        drawBorder: false,
                    },
                    min: 20,
                    max: 100,
                    ticks: {
                        stepSize: 20,
                    }
                }
            }
        }
    });
    //chart 7
    new Chart(document.getElementById('fleetGauge'), {
        type: 'doughnut',
        data: {
            labels: ['Running', 'Idling', 'Stopped'],
            datasets: [{
                data: [40, 21, 39],
                backgroundColor: ['#0b72c6', '#7fc6f5', '#eeeeee'],
                borderWidth: 0,
                // borderRadius: 20,
                // borderRadius: [8, 12, 8]
                // borderRadius: [{
                //         outerStart: 20,
                //         outerEnd: 20,
                //         innerStart: 20,
                //         innerEnd: 20
                //     },
                //     {
                //         outerStart: 0,
                //         outerEnd: 20,
                //         innerStart: 0,
                //         innerEnd: 20
                //     },
                //     {
                //         outerStart: 0,
                //         outerEnd: 20,
                //         innerStart: 0,
                //         innerEnd: 20
                //     }
                // ],
            }]
        },
        options: {
            rotation: -90,
            circumference: 180,
            cutout: '80%',

            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 10,
                        borderRadius: 0,
                        pointStyle: 'rectRounded',
                    }
                },
                tooltip: {
                    enabled: false
                }
            }
        },
        plugins: [{
            id: 'centerText',
            afterDraw(chart) {
                const {
                    ctx,
                    chartArea
                } = chart;

                const centerX = (chartArea.left + chartArea.right) / 2;
                const bottomY = chartArea.bottom - 140;

                ctx.save();
                ctx.textAlign = 'center';
                ctx.textBaseline = 'top';

                // Percentage
                ctx.font = 'bold 58px Arial';
                ctx.fillStyle = '#111827';
                ctx.fillText('61%', centerX, bottomY);

                // Label
                ctx.font = '22px Arial';
                ctx.fillStyle = '#6B7280';
                ctx.fillText('Fleet Utilisation', centerX, bottomY + 62);

                ctx.restore();
            }
        }]
    });
    // alertsChart
    new Chart(
        document.getElementById('alertsChart'), {
            type: 'bar',
            options: {
                animation: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                    displayColors: false,

                    callbacks: {
                        title: function(context) {
                            return '';
                        },
                        label: function(context) {
                            return `${context.formattedValue}`;
                        },
                    },
                    bodyFont: {
                        size: 12,
                        color: '#010101'
                    },
                    backgroundColor: '#0F75BF',
                    bodyColor: '#FFFFFF',
                    titleColor: '#FFFFFF'
                },
                },
                scales: {
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false,
                        },
                    },
                    y: {
                        display: false,
                        grid: {
                            display: false,
                            drawBorder: false,
                        },
                    }
                }
            },
            data: {
                labels: ["2123", "8770", "3231", "3728", "2323"],
                datasets: [{
                    data: [60, 100, 85, 77, 45],
                    backgroundColor: gradient3,
                    tension: 0.4,
                    barThickness: 20,
                }],
            },
        }
    );
    // mileageChart
    new Chart(
        document.getElementById('mileageChart'), {
            type: 'bar',
            options: {
                animation: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                    displayColors: false,

                    callbacks: {
                        title: function(context) {
                            return '';
                        },
                        label: function(context) {
                            return `${context.formattedValue}`;
                        },
                    },
                    bodyFont: {
                        size: 12,
                        color: '#010101'
                    },
                    backgroundColor: '#0F75BF',
                    bodyColor: '#FFFFFF',
                    titleColor: '#FFFFFF'
                },
                },
                scales: {
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false,
                        },
                    },
                    y: {
                        display: false,
                        grid: {
                            display: false,
                            drawBorder: false,
                        },
                    }
                }
            },
            data: {
                labels: ["2123", "8770", "3231", "3728", "2323"],
                datasets: [{
                    data: [60, 100, 85, 77, 45],
                    backgroundColor: gradient3,
                    tension: 0.4,
                    barThickness: 20,
                }],
            },
        }
    );
    // reportingChart
    new Chart(document.getElementById('reportingChart'), {
        type: 'doughnut',
        data: {
            labels: ['Running', 'Idling'],
            datasets: [{
                data: [40, 21],
                backgroundColor: ['#0b72c6', '#eeeeee'],
                borderWidth: 0
            }]
        },
        options: {
            rotation: -90,
            circumference: 360,
            cutout: '80%',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    enabled: false
                }
            }
        }
    });
</script>

</html>