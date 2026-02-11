<?php $title = "Fleet Dashboard"; ?>
<?php include 'include/header.php'; ?>

<style>
    :root {
        /* --primary-color: #0F75BF; */
        /* --danger-color: #E94235; */
        --light-bg: #f8f9fa;
    }

    .analysisContainer {
        max-width: 1700px;
        margin: 0 auto;
        padding: 20px 0;
    }

    .analysisCardContainer {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        /* justify-content: center; */
    }

    .fuel-card {
        /* width: calc(20% - 16px); */
        /* min-width: 402px; */
        width: clamp(402px, calc(20% - 16px), 100%);
        height: 155px;
        /* background: white; */
        border-radius: 20px;
        box-shadow: 0 0 18px #0000000F;
        display: flex;
        align-items: center;
        padding: 12px;
        cursor: pointer;
    }

    .fuel-info {
        width: 50%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 133px;
    }

    .fuel-percent span {
        /* padding: 0 14px; */
        /* font-size: 11px; */
        padding: 1px 11px;
        /* font-size: 12px; */
        font-size: 25px;
        border-radius: 12px;
        color: var(--active-duration-color);
        background-color: var(--active-duration-bg);
    }

    .fuel-cost {
        font-size: 14px;
        /* color: #6a6a6a; */
    }

    .fuel-cost .cost {
        font-size: 24px;
        font-weight: 600;
        /* color: #333; */
    }

    .fuel-cost span {
        font-size: 12px;
        /* color: #666; */
    }

    .card-chart {
        width: 50%;
        height: 90px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .chart-container {
        width: 100%;
        height: 100%;
    }

    .fleet-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 20px;
    }

    .fleet-chart-card {
        /* background: white; */
        border-radius: 20px;
        box-shadow: 0 0 12px #0000000F;
        padding: 20px;
        flex: 1;
        min-width: 300px;
    }

    .fleet-row .fleet-chart-card:nth-child(1) {
        flex: 4;
    }

    .fleet-row .fleet-chart-card:nth-child(2) {
        flex: 2.5;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chart-title {
        font-size: 16px;
        font-weight: 600;
        /* margin-bottom: 10px; */
        margin-bottom: 0;
    }

    .chart-title span {
        font-size: 12px;
        font-weight: 400;
        /* color: #777; */
    }

    .bottom-charts {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 20px;
    }

    .custom-card {
        flex: 1;
        min-width: 300px;
        padding: 20px;
        /* background: white; */
        border-radius: 35px;
        box-shadow: 0 0 12px #0000000F;
        /* height: 250px; */
        display: flex;
        flex-direction: column;
    }

    #fleetUsage {
        max-height: 350px;
    }

    #fleetGauge {
        max-height: 350px;
        max-width: 350px;
    }

    #mileageChart {
        /* max-height: 140px; */
        /* max-width: 100% !important;
        width:  100% !important; */
    }

    .reporting-container {
        display: flex;
        justify-content: space-between;
        /* align-items: center; */
        height: 100%;
    }

    .reporting-text {
        font-size: 38px;
        font-weight: 600;
    }

    .reporting-subtext {
        display: block;
        font-size: 16px;
        font-weight: normal;
    }

    .chart-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .chart-center-icon {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 70px;
        height: 70px;
        padding: 9px;
        border-radius: 50%;
        background-color: #D0ECFF;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chart-center-icon i {
        /* color: #0F75BF; */
        color: var(--primary-color);
        font-size: 35px;
    }

    .renewal {
        /* height: 196px; */
        /* height: 148px; */
        justify-content: space-evenly;
        line-height: 2.5em;
        padding: 10px;
        width: 100%;
    }

    .dueIcon {
        /* color: #0F75BF; */
        /* color: var(--primary-color); */
        color: #0066b3;
    }

    .overdueIcon {
        /* color: #E94235; */
        color: var(--error-color);
    }

    .renewalCount {
        font-size: 30px;
        font-weight: 600;
    }

    .dueCount {
        /* color: #0F75BF; */
        /* color: var(--primary-color); */
        color: #0066b3;
    }

    .overdueCount {
        /* color: #E94235; */
        color: var(--error-color);
    }

    .due {
        border-right: #1404040f 2px solid;
    }
    .isActiveRowCss{
        /* background-color: #e79595 !important; */
        background-color: #c30f0f70 !important;
        color: white !important;
    }

    #reportingVehicleContainer, #paymentReminderCard {
        cursor: pointer;
    }
    @media (min-width: 1440px) {
        .fuel-card {
            /* width: calc(33.33% - 16px); */
            width: calc(25.2% - 16px);
            /* width: calc(50.33% - 16px); */
        }
    }
    @media (max-width: 1440px) {
        .fuel-card {
            /* width: calc(33.33% - 16px); */
            width: calc(25.33% - 16px);
            /* width: calc(50.33% - 16px); */
        }
    }
    @media (max-width: 1350px) {
        .fuel-card {
            /* width: calc(33.33% - 16px); */
            /* width: calc(25.33% - 16px); */
            width: calc(50.33% - 16px);
        }
    }

    @media (max-width: 768px) {

        /* .fuel-card { width: calc(50% - 16px); } */
        .fuel-card {
            width: 100%;
            /* width: calc(50.33% - 16px); */
        }
    }

    @media (max-width: 576px) {
        .fuel-card {
            width: 100%;
        }
    }
</style>

<body>
    <?php include 'components/LargeLoader.php'; ?>
    <?php include 'components/miniLoader.php'; ?>

    <div class="container">
        <?php include 'include/menu.php'; ?>
        <section class="home">
            <?php include 'include/nav.php'; ?>

            <div class="analysisContainer px-2 px-md-3">
                <!-- Small Fuel Cards -->
                <div class="analysisCardContainer" id="fuelCardsContainer"></div>
                <!-- Main Charts Row -->
                <div class="fleet-row justify-content-center">
                    <div class="fleet-chart-card bg-color text-color">
                        <p class="chart-title">Fleet Usage <span>(vs Past Month)</span></p>
                        <canvas id="fleetUsage" height="290"></canvas>
                    </div>
                    <div class="fleet-chart-card bg-color text-color">
                        <canvas id="fleetGauge"></canvas>
                    </div>
                </div>

                <!-- Bottom Row: Alerts, Mileage, Reporting -->
                <div class="bottom-charts justify-content-center">
                    <div class="custom-card bg-color text-color" id="paymentReminderCard">
                        <p class="chart-title text-start">Payment Reminder</p>
                        <!-- <div class="d-flex justify-content-end mt-auto">
                            <canvas id="alertsChart" width="243"></canvas>
                        </div> -->
                        <div class="d-flex" style="height:177px;">
                            <div class="renewal due d-flex flex-column align-items-center justify-content-center" onclick="handleDueOverdueModal('WITHIN_30')">
                                <div>
                                    <i class="fa-regular fa-calendar fa-2xl dueIcon"></i>
                                </div>
                                <div class="renewalText">Due</div>
                                <div class="renewalCount dueCount" id="dueCountId">0</div>
                            </div>
                            <div class="renewal d-flex flex-column align-items-center justify-content-center" onclick="handleDueOverdueModal('MORE_30')">
                                <div>
                                    <i class="fa-solid fa-bell fa-2xl overdueIcon"></i>
                                </div>
                                <div class="renewalText">Overdue</div>
                                <div class="renewalCount overdueCount" id="overdueCountId">0</div>
                            </div>
                        </div>
                    </div>
                    <div class="custom-card bg-color text-color">
                        <p class="chart-title text-start">Vehicle Mileage</p>
                        <div class="d-flex justify-content-end align-items-end mt-3">
                            <div class="d-flex align-items-end mt-auto" style="width: 100%; height: 150px;">
                                <canvas id="mileageChart" style=" margin: 0 0 0 auto;"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="custom-card bg-color text-color" id="reportingVehicleContainer" onclick="handleReportingVehicleModal()">
                        <p class="chart-title text-start">Reporting Vehicle</p>

                        <div class="reporting-container">
                            <div class="d-flex align-items-end" style="padding-bottom:15px;">
                                <div class="reporting-text">
                                    <span id="reportingText">00</span>%
                                    <span class="reporting-subtext">Reporting Vehicles</span>
                                </div>
                            </div>

                            <div class="chart-wrapper">
                                <canvas id="reportingChart" width="120" height="120"></canvas>

                                <div class="chart-center-icon">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <?php include 'include/scripts.php'; ?>
        <?php include 'components/modal.php'; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        'use strict';


        let isDarkMode;

        function createGradientBasedOnTheme(ctx, type) {
            const gradient = ctx.createLinearGradient(0, 0, 0, 120);
            gradient.addColorStop(0, type == 'blue' ? isDarkMode ? "#60788aff" : "#D0EBFF" : isDarkMode ? "#60788aff" : "#FBDDDD");
            gradient.addColorStop(0.5, type == 'blue' ? isDarkMode ? "#2D32402E" : "#E7F5FF" : isDarkMode ? "#2D32402E" : "#FDEDED");
            gradient.addColorStop(1, type == 'blue' ? isDarkMode ? "#1719202e" : "#FFFFFF" : isDarkMode ? "#1719202e" : "#FFFFFF");
            return gradient;
        }

        function switchBorderColorBasedOnTheme(color) {
            return isDarkMode ? "#0066b3" : color;
        }
        // Shared small line chart config
        const smallLineChartConfig = (ctx, borderColor, label, data) => ({
            
            type: 'line',
            data: {
                labels: label,
                datasets: [{
                    data: data,
                    // borderColor: borderColor == 'red'? switchBorderColorBasedOnTheme(borderColor) : borderColor,
                    borderColor: borderColor == 'red' ? isDarkMode ? '#0066b3' : borderColor : borderColor,
                    backgroundColor: createGradientBasedOnTheme(ctx, borderColor == '#0066b3' ? 'blue' : 'red'),
                    borderWidth: 1,
                    pointRadius: 0,
                    pointHoverRadius: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        yAlign: "bottom",
                        displayColors: false,
                        // callbacks: {
                        //     beforeTitle: function(context) {
                        //         return 'Total';
                        //     },
                        //     title: function(context) {
                        //         return;
                        //     },
                        //     label: function(context) {
                        //         return ${context.formattedValue};
                        //     },


                        //     footer: function(context) {
                        //         return $ {
                        //             context[0]["dataset"]["label"][context[0]["dataIndex"]]
                        //         };
                        //     },
                        // },
                        bodyFont: {
                            size: 18,
                            color: '#010101'
                        },
                        backgroundColor: '#f1f1f1',
                        bodyColor: '#010101',
                        titleColor: '#a4a4a4',
                        footerColor: '#a4a4a4',

                    },
                },
                scales: {
                    x: {
                        display: false
                    },
                    y: {
                        display: false,
                    }
                }
            }
        });

        const ANALYSIS_SCALE_FACTORS = {
            DISTANCE: 10,      // Mileage → boost
            FUELCOST: 1,       // Fuel cost → real value
            FUELBURNED: 0.1,   // Fuel burned → shrink
            GEOFENCE: 1
        };

        // function scaleChartData(data, type) {
        //     const factor = ANALYSIS_SCALE_FACTORS[type] ?? 1;
        //     return data.map(v => v * factor);
        // }

        function scaleChartData(data, type) {
            return data.map(v => {
                let min = 0.8, max = 1.2; // default small variation
                if (type === 'FUELBURNED') min = 0.3, max = 1.5;
                if (type === 'DISTANCE') min = 0.5, max = 1.5;
                const randomFactor = min + Math.random() * (max - min);
                return v * randomFactor;
            });
        }
                // <div class="fuel-percent"><span style="background:${card.color == "red" ? '#FBDDDD' : '#E0F2FF'};color:${card.color == "red" ? '#E94235' : '#0F75BF'};">${card.percent}</span></div>

        function createAnalysisCard() {
            let filterDataType;
            const container = document.getElementById('fuelCardsContainer');
            document.getElementById('fuelCardsContainer').innerHTML = "";
            fuelCardsData.forEach((card, index) => {
                if(card.title == 'Mileage') filterDataType = 'DISTANCE'
                else if(card.title == 'Fuel Cost') filterDataType = 'FUELCOST'
                else if(card.title == 'Fuel Burned') filterDataType = 'FUELBURNED'
                else if(card.title == 'GeoFence') filterDataType = 'GEOFENCE'
                else 'Fuel type undefined!';
                const existingChart = Chart.getChart(`analysisChart${index + 1}`);
                if (existingChart) {
                    existingChart.destroy();
                }
                const cardEl = document.createElement('div');
                cardEl.className = 'fuel-card bg-color text-color';
                cardEl.innerHTML = `
                <div class="fuel-info" onclick="getAnalysisTableData('${filterDataType}'), showModal('analysisChartModal')">
                <div class="fuel-percent"><span><i class="fa-solid ${card.icon}"></i></span></div>
                <div class="fuel-cost">
                        ${card.title}
                        <div class="cost">${card.cost} <span>${card.extension}</span></div>
                    </div>
                </div>
                <div class="card-chart">
                    <canvas id="analysisChart${index + 1}"></canvas>
                </div>
            `;
                container.appendChild(cardEl);
                // Create chart after DOM insertion
                const ctx = document.getElementById(`analysisChart${index + 1}`).getContext('2d');
                const scaledData = scaleChartData(card.data, filterDataType);
                
                // const scaleFactor = CHART_SCALE_FACTORS[scaledata] ?? 1;
                // const scaledValues =  card.data.map(v => v * scaledData);
                // analysisChartArray.push(ctx);
                new Chart(ctx, smallLineChartConfig(ctx, card.color, card.label,scaledData));
            });
        }
        // Fleet Usage Line Chart
        const fleetUsageConfig = function(label,label2, currentMonthData, pastMonthData) {
            return {
                type: 'line',
                data: {
                    labels: label, // Only unique dates
                    datasets: [{
                            label: "Current Month", // Label for the current month dataset
                            data: currentMonthData,
                            borderColor: "#0066b3",
                            tension: 0.4,
                            fill: false
                        },
                        {
                            label: "Past Month", // Label for the past month dataset
                            data: pastMonthData,
                            borderColor: "#77C1F4",
                            tension: 0.4,
                            fill: false
                        }
                    ]
                },
                options: {
                    min: 0,
                    max: 3000,
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top', // Legend positioned at the bottom of the chart
                            align: 'end', // Align it to the right
                            labels: {
                                boxWidth: 15, // Adjust box width of the legend items
                                padding: 10 // Space between legend items
                            }
                        },
                        tooltip: {
                            callbacks: {
                                // Tooltip title (top of tooltip)
                                title: function(tooltipItems) {
                                    const datasetIndex = tooltipItems[0].datasetIndex;
                                    const dataIndex = tooltipItems[0].dataIndex;

                                    if (datasetIndex === 0) {
                                        // Current Month dataset
                                        return label2[dataIndex]; // Show the current month label
                                    } else {
                                        // Past Month dataset
                                        return label[dataIndex]; // Show the past month label
                                    }
                                },
                                // Tooltip body
                                label: function(tooltipItem) {
                                    const datasetIndex = tooltipItem.datasetIndex;

                                    if (datasetIndex === 0) {
                                        return `Current Month: ${tooltipItem.formattedValue}`;
                                    } else {
                                        return `Past Month: ${tooltipItem.formattedValue}`;
                                    }
                                }
                            }
                        }

                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            border: {
                                display: false
                            },
                            ticks: {
                                callback: function(value, index) {
                                    // Show only every 4th label (01, 05, 09, ...)
                                    if (index % 5 === 0) {
                                        const dateStr = this.getLabelForValue(value); // '2025-11-01'
                                        const day = new Date(dateStr).getDate();
                                        return String(day).padStart(2, '0'); // 01, 05, 09
                                    }
                                    return '';
                                }
                            },

                        },
                        y: {
                            grid: {
                                display: false
                            },
                            border: {
                                display: false
                            },
                            ticks: {
                                // Format Y-axis values (e.g., 2500 -> 2.5k)
                                callback: function(value) {
                                    if (value >= 1000) {
                                        return (value / 1000).toFixed(1) + 'k'; // Convert to k for thousands
                                    }
                                    return value;
                                }
                            },
                        }
                    }
                }
            };
        };

//         const fleetUsageConfig = function(label, label2, currentMonthData, pastMonthData) {
//     return {
//         type: 'line',
//         data: {
//             labels: label, // x-axis uses `label` (past month)
//             datasets: [
//                 {
//                     label: "Current Month",
//                     data: currentMonthData,
//                     borderColor: "#0066b3",
//                     tension: 0.4,
//                     fill: false
//                 },
//                 {
//                     label: "Past Month",
//                     data: pastMonthData,
//                     borderColor: "#77C1F4",
//                     tension: 0.4,
//                     fill: false
//                 }
//             ]
//         },
//         options: {
//             responsive: true,
//             maintainAspectRatio: false,
//             plugins: {
//                 legend: {
//                     display: true,
//                     position: 'top',
//                     align: 'end',
//                     labels: {
//                         boxWidth: 15,
//                         padding: 10
//                     }
//                 },
//                 tooltip: {
//                     callbacks: {
//                         title: function(tooltipItems) {
//                             // tooltipItems is an array of points at this x
//                             const index = tooltipItems[0].dataIndex;
//                             // Return the correct label for hover
//                             // You can pick label for Past Month, label2 for Current Month
//                             // We'll show both for clarity:
//                             return `Past: ${label[index]} | Current: ${label2[index]}`;
//                         },
//                         label: function(tooltipItem) {
//                             // Show value with dataset label
//                             return `${tooltipItem.dataset.label}: ${tooltipItem.formattedValue}`;
//                         }
//                     }
//                 }
//             },
//             scales: {
//                 x: {
//                     grid: { display: false },
//                     border: { display: false },
//                     ticks: {
//                         callback: function(value, index) {
//                             // Show only every 5th label (01, 06, 11, ...)
//                             if (index % 5 === 0) {
//                                 const dateStr = this.getLabelForValue(value);
//                                 const day = new Date(dateStr).getDate();
//                                 return String(day).padStart(2, '0');
//                             }
//                             return '';
//                         }
//                     }
//                 },
//                 y: {
//                     grid: { display: false },
//                     border: { display: false },
//                     ticks: {
//                         callback: function(value) {
//                             if (value >= 1000) {
//                                 return (value / 1000).toFixed(1) + 'k';
//                             }
//                             return value;
//                         }
//                     }
//                 }
//             }
//         }
//     };
// };



        const overlappingSegments = {
            id: 'overlappingSegments',
            afterDatasetsDraw(chart, args, plugins) {
                const {
                    ctx,
                    data
                } = chart;
                const x = chart.getDatasetMeta(0).data[0].x;
                const y = chart.getDatasetMeta(0).data[0].y;
                const angle = Math.PI / 180;
                const length = data.labels.length - 1;
                chart.getDatasetMeta(0).data.forEach((value, index) => {
                    if (index < length && chart.getDataVisibility(index)) {
                        const innerRadius = chart.getDatasetMeta(0).data[index].innerRadius;
                        const outerRadius = chart.getDatasetMeta(0).data[index].outerRadius;
                        const endAngle = chart.getDatasetMeta(0).data[index].endAngle;
                        const radius = (outerRadius - innerRadius) / 2;
                        const xCoor = (innerRadius + radius) * Math.cos(endAngle + Math.PI)
                        const yCoor = (innerRadius + radius) * Math.sin(endAngle)
                        const coordinates = [];
                        for (let i = -0.07; i <= 0.07; i += 0.03) {
                            const xCoor = (innerRadius + radius) * Math.cos(endAngle + Math.PI + i)
                            const yCoor = (innerRadius + radius) * Math.sin(endAngle + i);
                            coordinates.push({
                                x: xCoor,
                                y: yCoor
                            })
                        }
                        ctx.save();
                        ctx.fillStyle = data.datasets[0].backgroundColor[index];
                        ctx.translate(x, y)
                        ctx.beginPath();

                        coordinates.forEach(({
                            x,
                            y
                        }) => {
                            ctx.arc(-x, y, radius, 0, angle * 360, false);
                        })
                        ctx.fill();
                        ctx.restore();
                    }
                })

            }
        }

        function createFleetGaugeChart(running, idling, stopped, totalUtilization) {
            const fleetGaugeConfig = {
                type: 'doughnut',
                data: {
                    labels: ['Running', 'Idling', 'Stopped'],
                    datasets: [{
                        data: [running, idling, stopped],
                        backgroundColor: isDarkMode ? ['#0b72c6', '#7fc6f5', '#363C4C'] : ['#0b72c6', '#7fc6f5', '#eeeeee'],
                        borderWidth: 0
                    }]
                },
                options: {
                    rotation: -90,
                    circumference: 180,
                    cutout: '80%',
                    // circumference: "270",
                    // rotation: 225,
                    borderRadius: 1000,
                    // borderWidth:2,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            onClick: () => {},
                            labels: {
                                usePointStyle: true,
                                boxWidth: 10,
                                pointStyle: 'rectRounded'
                            }
                        },
                        tooltip: {
                            enabled: false
                        }
                    },
                    onClick: (event, elements) => {
                        handleChartClick(fleetGaugeConfig, elements);
                    },
                    onHover: (event, elements) => {
                        const canvas = event.native?.target || event.chart.canvas;
                        canvas.style.cursor = elements.length ? 'pointer' : 'default';
                    },

                },

                plugins: [overlappingSegments, {
                    id: 'centerText',
                    afterDraw(chart) {
                        const {
                            ctx,
                            chartArea,
                            width,
                            height
                        } = chart;

                        const centerX = (chartArea.left + chartArea.right) / 2;

                        // Position text relative to chart height
                        const centerY = chartArea.bottom - height * 0.35;

                        // Responsive font sizes
                        const percentageFontSize = Math.min(width, height) * 0.15;
                        const labelFontSize = Math.min(width, height) * 0.05;

                        ctx.save();
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';

                        // Percentage text
                        ctx.font = `bold ${percentageFontSize}px Arial`;
                        ctx.fillStyle = isDarkMode ? '#FFFFFF' : '#2C313F';
                        ctx.fillText(`${totalUtilization}%`, centerX, centerY);

                        // Label text
                        ctx.font = `${labelFontSize}px Arial`;
                        ctx.fillStyle = isDarkMode ? '#FFFFFF' : '#2C313F';
                        ctx.fillText('Fleet Utilisation', centerX, centerY + percentageFontSize * 0.9);

                        ctx.restore();
                    }
                }]
            };
            const ctx = document.getElementById('fleetGauge').getContext('2d');
            new Chart(ctx, fleetGaugeConfig);
        }

        let statusFilter = ['RUNNING', 'IDLE', 'STOPPED']

        function handleChartClick(chart, elements) {

            if (!elements.length) return;
            let response = [];
            const element = elements[0];
            const datasetIndex = element.datasetIndex;
            const dataIndex = element.index;

            const formData = new FormData();
            formData.append('FleetId', globalFleetId);
            formData.append('Status', statusFilter[dataIndex]);
            handleMiniLoader('block');
            $.ajax({
                url: '/fleetBeta/controller/analysis/GetFleetVehiclesByStatus.php',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    console.log('Sending FormData...');
                },
                success: function(data) {
                    if (dataIndex === 0) {
                        handleFleetGaugeModal(dataIndex, data.data);
                    } else if (dataIndex === 1) {
                        handleFleetGaugeModal(dataIndex, data.data);
                    } else if (dataIndex === 2) {
                        handleFleetGaugeModal(dataIndex, data.data);
                    } else {
                        console.log('Segment not found!');
                        return;
                    }
                handleMiniLoader('none');
                },
                complete: function() {
                    console.log('FormData request completed.');
                },

            });
        }

        function switchGradient(ctx) {
            return isDarkMode ?
                createBlueGradientForDarkTheme(ctx) :
                createBlueGradientForLightTheme(ctx);
        }
        // Alerts & Mileage Bar Charts (shared config)
        const barConfig = function(label, value) {
            return {
                type: 'bar',
                data: {
                    labels: label,
                    datasets: [{
                        data: value,
                        backgroundColor: (ctx) => {
                            const gradient = ctx.chart.ctx.createLinearGradient(0, 0, 0, 120);
                            gradient.addColorStop(0, isDarkMode ? "#373D4D" : "#CDCDCD");
                            gradient.addColorStop(1, isDarkMode ? "#2C313F" : "#F1F1F1");
                            return gradient;
                        },
                        borderColor: isDarkMode ? "#343A4B" : "",
                        barThickness: 14,
                        borderRadius: 4
                    }]
                },
                options: {
                    indexAxis: 'y', // ✅ vertical bars
                    animation: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            yAlign: "top",
                            displayColors: false,
                            callbacks: {
                                title: () => '',
                                label: (context) => `${context.formattedValue}`
                            },
                            bodyFont: {
                                size: 12
                            },
                            backgroundColor: '#0F75BF',
                            bodyColor: '#FFFFFF'
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            border: {
                                display: false
                            },
                            ticks: {
                                display: false
                            }
                        },
                        y: {
                            grid: {
                                display: false
                            },
                            border: {
                                display: false
                            }
                        }
                    }
                }
            };
        };


        let chartsArray = ['fleetUsage', 'fleetGauge', 'mileageChart', 'reportingChart'];

        function createUpdateChart() {
            // chartsArray.forEach(chartId => {
            //     const existingChart = Chart.getChart(chartId);
            //     if (existingChart) {
            //         existingChart.destroy();
            //     }
            //     if (chartId === 'fleetUsage') {
            //         const ctx = document.getElementById('fleetUsage').getContext('2d');
            //         new Chart(ctx, fleetUsageConfig);
            //     }
            //     if (chartId === 'fleetGauge') {
            //         createFleetGaugeChart();
            //     }
            //     if (chartId === 'mileageChart') {
            //         const ctx = document.getElementById('mileageChart').getContext('2d');
            //         new Chart(ctx, barConfig);
            //     }
            //     if (chartId === 'reportingChart') {
            //         const ctx = document.getElementById('reportingChart').getContext('2d');
            //         new Chart(ctx, reportingChartConfig);
            //     }
            // });
            // // createAnalysisCard();
        }

        // Reporting Doughnut
        const reportingChartConfig = function(value) {
            document.getElementById('reportingText').innerHTML = value;
            return {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [value, Math.abs(100 - value)],
                        backgroundColor: ['#0b72c6', '#eeeeee'],
                        borderWidth: 0
                    }]
                },
                options: {
                    cutout: '80%',
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: false
                        }
                    }
                }
            }
        };

        function handleAnalysis(fleetId, filter) {
            $.ajax({
                url: `/fleetBeta/controller/analysis/dashboard-api.php?fleetid=${fleetId}&filter=${filter}`,
                method: 'Get',
                beforeSend: function() {
                    handleLoader("flex")
                },
                success: function(response) {
                    console.log('Success (JSON):', JSON.parse(response));

                },
                complete: function() {
                    handleLoader("none")
                },
                error: function(xhr, status, error) {
                    console.error('Error (JSON):', error);
                }
            });
        }
        document.addEventListener("DOMContentLoaded", (event) => {
            // setTimeout(() => {
            //     filterDashboardData()
            // }, 4000)
        });;
        // handleAnalysis(globalFleetId, 'Y')


        let chartlabels = [];
        let distanceArray = [];
        let FuelBurnedArray = [];
        let fuelCostArray = [];
        let geoFenceArray = [];
        let perviousMonthLabel = [];
        let currentMonthLabel = [];
        let currentMonthData = [];
        let perviousMonthData = [];
        let fuelCardsData = [];
        let top5VehicleLabel = [];
        let top5VehicleValue = [];

        function formatValue(value) {
            if (value == null || isNaN(value)) return "0";

            const absValue = Math.abs(value);

            if (absValue >= 1_000_000_000) {
                return (value / 1_000_000_000).toFixed(1).replace(/\.0$/, '') + "B";
            }

            if (absValue >= 1_000_000) {
                return (value / 1_000_000).toFixed(1).replace(/\.0$/, '') + "M";
            }

            if (absValue >= 1_000) {
                return (value / 1_000).toFixed(1).replace(/\.0$/, '') + "K";
            }

            return value.toString();
        }


        function getPercentChange(current, previous) {
            if (previous === 0) {
                return null; // or throw an error to avoid division by zero
            }

            return (((current - previous) / previous) * 100).toFixed();
        }

        function percentColor(percent) {
            return percent < 0 ? 'red' : '#0066b3';
        }

        function filterDashboardData(type = "Y") {
            selectedDashboardDurationFilter = type;
            if (type === 'M') {
                document.getElementById('navMonthly').classList.add('active');
                document.getElementById('navWeekly').classList.remove('active');
                document.getElementById('navYesterday').classList.remove('active');
            } else if (type === 'W') {
                document.getElementById('navWeekly').classList.add('active');
                document.getElementById('navMonthly').classList.remove('active');
                document.getElementById('navYesterday').classList.remove('active');
            } else if (type === 'Y') {
                document.getElementById('navYesterday').classList.add('active');
                document.getElementById('navMonthly').classList.remove('active');
                document.getElementById('navWeekly').classList.remove('active');
            } else {
                document.getElementById('navYesterday').classList.add('active');
                document.getElementById('navMonthly').classList.remove('active');
                document.getElementById('navWeekly').classList.remove('active');
            }
            localStorage.setItem("dashboardFilter", type);

            const form = new FormData();
            form.append('fleetid', globalFleetId);
            form.append('filter', localStorage.getItem("dashboardFilter"));
            selectedDashboardVehicles ? form.append('veh_ids', selectedDashboardVehicles) : form.append('veh_ids', 'All');

            $.ajax({
                url: '/fleetBeta/controller/analysis/dashboard-api.php',
                method: 'POST',
                data: form,
                processData: false,
                contentType: false,

                beforeSend: () => handleLoader("flex"),

                success: function(response) {

                    const data = typeof response === "string" ? JSON.parse(response) : response;
                    const filter = localStorage.getItem("dashboardFilter");

                    dueCount = response.paymentoutstanding.Within_30_Days;
                    overDueCount = response.paymentoutstanding.More_Than_30_Days;
                    document.getElementById('dueCountId').textContent = dueCount;
                    document.getElementById('overdueCountId').textContent = overDueCount;

                    chartlabels = [];
                    distanceArray = [];
                    FuelBurnedArray = [];
                    fuelCostArray = [];
                    geoFenceArray = [];
                    currentMonthLabel = [];
                    perviousMonthLabel = [];
                    currentMonthData = [];
                    perviousMonthData = [];
                    top5VehicleLabel = [];
                    top5VehicleValue = [];

                    // Dataset selection
                    const sourceData =
                        filter === 'Y' ? data.hourly_data :
                        filter === 'W' ? data.weekly_data :
                        // filter === 'M' ? data.current_month : [];
                        filter === 'M' ? data.monthly_data : [];

                    // Build arrays
                    sourceData?.forEach(item => {
                        chartlabels.push(filter === 'Y' ? item.Hour : item.DateKey);
                        distanceArray.push(filter === 'Y' ? item.Distance : item.TotalDistance);
                        FuelBurnedArray.push(filter === 'Y' ? item.FuelBurned : item.TotalFuelBurned);
                        fuelCostArray.push(filter === 'Y' ? item.FuelCost : item.TotalFuelCost);
                        geoFenceArray.push(item["Warning count"]);
                    });
                    data.previous_month?.forEach(item => {
                        perviousMonthLabel.push(item.DateKey);
                        perviousMonthData.push(item.TotalDistance)
                    })
                    data.current_month?.forEach(item => {
                        currentMonthLabel.push(item.DateKey)
                        currentMonthData.push(item.TotalDistance)
                    })
                    data.Top5VehiclesCost?.forEach(item => {
                        top5VehicleLabel.push(item.VEH_REG)
                        top5VehicleValue.push(item.Distance)
                    })

                    // Percent calculations
                    const fuelCostPercent = getPercentChange(
                        data?.CurrentMonthTotalFuelCost,
                        data?.PreviousMonthTotalFuelCost
                    );

                    const fuelPercent = getPercentChange(
                        data?.CurrentMonthTotalFuelBurned,
                        data?.PreviousMonthTotalFuelBurned
                    );

                    const mileagePercent = getPercentChange(
                        data?.CurrentMonthTotalDistance,
                        data?.PreviousMonthTotalDistance
                    );

                    // Cards data
                    fuelCardsData = [{
                            title: "Fuel Cost",
                            extension: "PKR",
                            percent: `${fuelCostPercent}%`,
                            icon: 'fa-money-bill-wave',
                            cost: formatValue(data?.TotalFuelCost),
                            color: percentColor(fuelCostPercent),
                            label: chartlabels,
                            data: fuelCostArray
                        },
                        {
                            title: "Fuel Burned",
                            extension: "LTR",
                            percent: `${fuelPercent}%`,
                            icon: 'fa-gas-pump',
                            cost: formatValue(data?.TotalFuelBurned),
                            color: percentColor(fuelPercent),
                            label: chartlabels,
                            data: FuelBurnedArray
                        },
                        {
                            title: "Mileage",
                            extension: "KM",
                            percent: `${mileagePercent}%`,
                            icon: 'fa-route',
                            cost: formatValue(data?.TotalDistance),
                            color: percentColor(mileagePercent),
                            label: chartlabels,
                            data: distanceArray
                        },
                        {
                            title: "GeoFence",
                            extension: "Times",
                            percent: `${data?.TotalWarningCount}%`,
                            icon: 'fa-map',
                            cost: formatValue(data?.TotalWarningCount),
                            color: percentColor(data?.TotalWarningCount),
                            label: chartlabels,
                            data: geoFenceArray
                        }
                    ];

                    // console.log(fuelCardsData)

                    // Charts refresh
                    chartsArray.forEach(chartId => {
                        const existingChart = Chart.getChart(chartId);
                        if (existingChart) existingChart.destroy();

                        // console.log(perviousMonthLabel)
                        // console.log(currentMonthLabel)
                        if (chartId === 'fleetUsage')
                            new Chart(document.getElementById(chartId), fleetUsageConfig(perviousMonthLabel,currentMonthLabel, currentMonthData, perviousMonthData));

                        if (chartId === 'fleetGauge')
                            createFleetGaugeChart(data.MoveCount, data.IdleCount, data.StopCount, data.FleetUtilizationPercent);

                        if (chartId === 'mileageChart')
                            new Chart(document.getElementById(chartId), barConfig(top5VehicleLabel, top5VehicleValue));

                        if (chartId === 'reportingChart')
                            new Chart(document.getElementById(chartId), reportingChartConfig(data.ReportingVehiclePercent));
                    });

                    createAnalysisCard();
                },

                complete: () => handleLoader("none"),

                error: (xhr, status, error) =>
                    console.error('Dashboard API Error:', error)
            });
        }

        function reportingVehiclesTable() {
            handleMiniLoader('block');
            const formData = new FormData();
            formData.append('filter', 'ALL');
            formData.append('fleetid', globalFleetId);
            $.ajax({
                url: '/fleetBeta/controller/analysis/FleetReportingSummary.php',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {},
                success: function(response) {
                    createReportingVehicleTable(response)
                },
                complete: function() {},
                error: function(xhr, status, error) {
                    console.error('Error (FormData):', error);
                }
            });
            handleMiniLoader('none');
        }
    </script>
</body>

</html>