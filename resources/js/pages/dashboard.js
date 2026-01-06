/**
 * Theme: Oreal - Real Estate Admin Dashboard Template
 * Author: Techzaa
 * Module/App: Dashboard
 */

// sales_analytic

import ApexCharts from "apexcharts/dist/apexcharts";

window.ApexCharts = ApexCharts

import jsVectorMap from 'jsvectormap'
import 'jsvectormap/dist/maps/world-merc.js'
import 'jsvectormap/dist/maps/world.js'

var options = {
    chart: {
        height: 332,
        type: "area",

        dropShadow: {
            enabled: true,
            opacity: 0.2,
            blur: 10,
            left: -7,
            top: 22,
        },
        toolbar: {
            show: false,
        },
    },
    colors: ["#47ad94", "#104cdc"],
    dataLabels: {
        enabled: false,
    },

    stroke: {
        show: true,
        curve: "smooth",
        width: 2,
        lineCap: "square",
    },
    series: [
        {
            name: "Expenses",
            data: [
                16900, 16900, 15600, 17100, 14900, 15600, 18000, 16100, 15100, 17100, 14100, 17100,
            ],
        },
        {
            name: "Income",
            data: [
                16600, 17600, 16300, 19600, 16400, 16100, 16100, 17100, 16100, 19100, 18100, 19100,
            ],
        },
    ],
    labels: [
        "Jan",
        "Feb",
        "Mar",
        "Apr",
        "May",
        "Jun",
        "Jul",
        "Aug",
        "Sep",
        "Oct",
        "Nov",
        "Dec",
    ],
    xaxis: {
        axisBorder: {
            show: false,
        },
        axisTicks: {
            show: false,
        },
        crosshairs: {
            show: true,
        },
        labels: {
            offsetX: 0,
            offsetY: 5,
            style: {
                fontSize: "12px",
                cssClass: "apexcharts-xaxis-title",
            },
        },
    },
    yaxis: {
        labels: {
            formatter: function (value, index) {
                return value / 1000 + "K";
            },
            offsetX: -15,
            offsetY: 0,
            style: {
                fontSize: "12px",
                cssClass: "apexcharts-yaxis-title",
            },
        },
    },
    grid: {
        borderColor: "#191e3a",
        strokeDashArray: 5,
        xaxis: {
            lines: {
                show: true,
            },
        },
        yaxis: {
            lines: {
                show: false,
            },
        },
        padding: {
            top: -50,
            right: 0,
            bottom: 0,
            left: 5,
        },
    },
    legend: {
        show: false,
    },

    fill: {
        type: "gradient",
        gradient: {
            type: "vertical",
            shadeIntensity: 1,
            inverseColors: !1,
            opacityFrom: 0.12,
            opacityTo: 0.1,
            stops: [100, 100],
        },
    },
    responsive: [{
        breakpoint: 575,
        options: {
            legend: {
                offsetY: -50,
            },
        },
    },],
};
var chart = new ApexCharts(document.querySelector("#sales_analytic"), options);
chart.render();

// sales_funnel
var options = {
    chart: {
        height: 120,
        parentHeightOffset: 0,
        type: "bar",
        toolbar: {
            show: false
        },
    },
    plotOptions: {
        bar: {
            barHeight: "100%",
            columnWidth: "40%",
            startingShape: "rounded",
            endingShape: "rounded",
            borderRadius: 4,
            distributed: !0,
        },
    },
    grid: {
        show: true,
        padding: {
            top: -20,
            bottom: -10,
            left: 0,
            right: 0
        },
    },
    colors: ["#104cdc", "#104cdc", "#104cdc", "#104cdc"],
    dataLabels: {
        enabled: !1
    },
    series: [{
        name: 'Property Sales',
        data: [55, 60, 70, 50, 45, 75, 50]
    }],
    legend: {
        show: false
    },
    xaxis: {
        categories: ['S', 'M', 'T', 'W', 'T', 'F', 'S'],
        axisBorder: {
            show: false
        },
        axisTicks: {
            show: false
        },
    },
    yaxis: {
        labels: {
            show: true
        }
    },
    tooltip: {
        enabled: true
    },
    responsive: [{
        breakpoint: 1025,
        options: {
            chart: {
                height: 199
            }
        }
    }],
};

var chart = new ApexCharts(document.querySelector("#sales_funnel"), options);
chart.render();



//
// GRADIENT CIRCULAR CHART
//
var colors = ["#7f56da", "#4697ce"];
var options = {
    chart: {
        height: 349,
        type: "radialBar",
        toolbar: {
            show: false,
        },
    },
    plotOptions: {
        radialBar: {
            startAngle: -135,
            endAngle: 225,
            hollow: {
                margin: 0,
                size: "70%",
                background: "transparent",
                image: undefined,
                imageOffsetX: 0,
                imageOffsetY: 0,
                position: "front",
                dropShadow: {
                    enabled: true,
                    top: 3,
                    left: 0,
                    blur: 4,
                    opacity: 0.24,
                },
            },
            track: {
                background: "rgba(170,184,197, 0.4)",
                strokeWidth: "67%",
                margin: 0,
            },

            dataLabels: {
                showOn: "always",
                name: {
                    offsetY: -10,
                    show: true,
                    color: "#888",
                    fontSize: "17px",
                },
                value: {
                    formatter: function (val) {
                        return parseInt(val);
                    },
                    color: "#111",
                    fontSize: "36px",
                    show: true,
                },
            },
        },
    },
    fill: {
        type: "gradient",
        gradient: {
            shade: "dark",
            type: "horizontal",
            shadeIntensity: 0.5,
            gradientToColors: colors,
            inverseColors: true,
            opacityFrom: 1,
            opacityTo: 1,
            stops: [0, 100],
        },
    },
    series: [70],
    stroke: {
        lineCap: "round",
    },
    labels: ["Total Buyer"],
};
var chart = new ApexCharts(document.querySelector("#own-property"), options);
chart.render();



// most-sales-location

class VectorMap {
    initWorldMapMarker() {
        const map = new jsVectorMap({
            map: "world",
            selector: "#most-sales-location",
            zoomOnScroll: true,
            zoomButtons: false,
            markersSelectable: true,
            markers: [{
                name: "Canada",
                coords: [56.1304, -106.3468]
            },
            {
                name: "Brazil",
                coords: [-14.235, -51.9253]
            },
            {
                name: "Russia",
                coords: [61, 105]
            },
            {
                name: "China",
                coords: [35.8617, 104.1954]
            },
            {
                name: "United States",
                coords: [37.0902, -95.7129]
            },
            ],
            markerStyle: {
                initial: {
                    fill: "#7f56da"
                },
                selected: {
                    fill: "#1bb394"
                },
            },
            labels: {
                markers: {
                    render: (marker) => marker.name,
                },
            },
            regionStyle: {
                initial: {
                    fill: "rgba(169,183,197, 0.3)",
                    fillOpacity: 1,
                },
            },
        });
    }

    init() {
        this.initWorldMapMarker();
    }
}

document.addEventListener("DOMContentLoaded", function (e) {
    new VectorMap().init();
});
