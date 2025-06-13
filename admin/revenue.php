<?php
session_start();

require_once dirname(__DIR__) . "/DAO/DatabaseConnector.php";
require_once dirname(__DIR__) . "/utils/ErrorHandler.php";

use Src\DAO\DatabaseConnector;

$database = new DatabaseConnector();
$connection = $database->get_connection();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revenue & Statistics Management</title>

    <?php require_once dirname(__DIR__) . "/utils/tag-includes.php" ?>

    <link rel="stylesheet" href="./css/admin-layout.css">
    <link rel="stylesheet" href="./css/admin-general.css">
    <link rel="stylesheet" href="./css/revenue.css">
</head>

<body>
    <div class="admin__layout">
        <?php include_once "./includes/sidebar.php"; ?>

        <div class="admin__content-container" style="width: calc(100% - 16rem)">
            <?php include_once "./includes/header.php"; ?>
            <main class="admin__content">
                <div class="revenue-statistics__container">
                    <div class="d-flex gap-2 mb-3">
                        <h2 class="text-2xl font-bold m-0">Revenue Management</h2>
                    </div>

                    <div class="revenue-statistics__stats-cards">
                        <div class="card">
                            <div class="card-header" style="background-color: #090; color: #fff;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h2 class="text-lg font-bold">Total Revenue</h2>
                                    <i class="fas fa-dollar"></i>
                                </div>
                            </div>
                            <div class="card-body">
                                <p class="text-2xl font-bold">$<span id="total_revenue"></span></p>
                                <div class="text-sm text-success">
                                    <span id="total_revenue_compare_to_last_month"></span>
                                    <i class="fas fa-arrow-up-long"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" style="background-color: #ffc400; color: #fff;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h2 class="text-lg font-bold">Orders</h2>
                                    <i class="fas fa-boxes-stacked"></i>
                                </div>
                            </div>
                            <div class="card-body">
                                <p class="text-2xl font-bold"><span id="order_length"></span></p>
                                <div class="text-sm text-success">
                                    <span id="orders_compare_to_last_month"></span>
                                    <i class="fas fa-arrow-up-long"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" style="background-color: #1080db; color: #fff;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h2 class="text-lg font-bold">Customers</h2>
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="card-body">
                                <p class="text-2xl font-bold"><span id="total_customers"></span></p>
                                <div class="text-sm text-success">
                                    <span>+3.8%</span>
                                    <i class="fas fa-arrow-up-long"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" style="background-color: #d00; color: #fff;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h2 class="text-lg font-bold">Revenue This Month</h2>
                                    <i class="fas fa-wallet"></i>
                                </div>
                            </div>
                            <div class="card-body">
                                <p class="text-2xl font-bold">$<span id="this_month_revenue"></span></p>
                                <div class="text-sm text-danger">
                                    <span id="revenue_compare_to_last_month"></span>
                                    <i class="fas fa-arrow-down-long"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="revenue-statistics__monthly-revenue my-3">
                        <div class="revenue-statistics__chart">
                            <div class="card">
                                <div class="card-body">
                                    <div class="revenue-statistics__filter">
                                        <div class="d-flex align-items-center gap-2">
                                            <label for="year" class="form-label m-0">Year:</label>
                                            <input type="number" id="year" class="form-control"
                                                value="<?php echo isset($_GET["y"]) ? htmlspecialchars($_GET["y"]) : date("Y"); ?>"
                                                max="<?php echo date("Y"); ?>"
                                                onchange="window.location.search = window.location.search.replace(/y=\d+/, 'y=' + this.value);" />

                                            <label for="year" class="form-label m-0">Month:</label>
                                            <input type="number" id="month" class="form-control"
                                                value="<?php echo isset($_GET["m"]) ? htmlspecialchars($_GET["m"]) : date("M"); ?>"
                                                min="1" max="12"
                                                onchange="window.location.search = window.location.search.replace(/m=\d+/, 'm=' + this.value);" />
                                        </div>
                                    </div>

                                    <div class="revenue-statistics__chart-container">
                                        <div class="d-flex justify-content-between">
                                            <div class="card justify-content-between">
                                                <div class="card-body" id="daily_chart">

                                                </div>
                                                <p class="text-center mt-2">Daily revenue for
                                                    <strong>
                                                        <?php echo isset($_GET["m"]) ? htmlspecialchars($_GET["m"]) : date("n"); ?>
                                                        / <?php echo isset($_GET["y"]) ? htmlspecialchars($_GET["y"]) : date("Y"); ?>
                                                    </strong>
                                            </div>
                                            <div class="card justify-content-between">
                                                <div class="card-body" id="monthly_chart">

                                                </div>
                                                <p class="text-center mt-2">Monthly revenue for the year
                                                    <strong><?php echo isset($_GET["y"]) ? htmlspecialchars($_GET["y"]) : date("Y"); ?></strong>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>

<script src="./js/admin-main.js" type="text/javascript" charset="UTF-8"></script>
<script src="./js/admin-revenue.js" type="text/javascript" charset="UTF-8"></script>
<script src="https://cdn.jsdelivr.net/npm/d3@7"></script>

<script type="text/javascript">
    const currentYear = <?php echo isset($_GET["y"]) ? (int)$_GET["y"] : (int)date("Y"); ?>;
    const currentMonth = <?php echo isset($_GET["m"]) ? (int)$_GET["m"] : (int)date("n"); ?>;

    function drawDailyRevenueChart() {
        const numberOfDaysInMonth = new Date(currentYear, currentMonth, 0).getDate();

        const days = Array.from({
            length: numberOfDaysInMonth
        }, (_, i) => i + 1);
        const size = {
            width: 736,
            height: 500
        };

        const margin = {
            top: 40,
            right: 30,
            bottom: 40,
            left: 80
        };

        // Remove previous chart if exists
        const oldSvg = document.getElementById("daily-revenue-svg");
        if (oldSvg) oldSvg.remove();

        // The entire chart will be drawn inside this div
        const svg = d3.select(".revenue-statistics__chart #daily_chart")
            .append("svg")
            .attr("id", "daily-revenue-svg")
            .attr("width", size.width)
            .attr("height", size.height);

        // Title
        svg.append("text")
            .attr("x", size.width / 2)
            .attr("y", margin.top / 2)
            .attr("text-anchor", "middle")
            .attr("font-size", 16)
            .attr("font-weight", "bold")
            .attr("fill", "#222")
            .text(`Daily Revenue`);

        // X scale and axis
        const x = d3.scaleBand()
            .domain(days)
            .range([margin.left, size.width - margin.right])
            .padding(0.2);

        const xAxis = g => g
            .attr("transform", `translate(0,${size.height - margin.bottom})`)
            .call(d3.axisBottom(x).tickSizeOuter(0));

        // Y scale and axis
        const maxRevenue = d3.max(dailyRevenue) || 0; // Assuming dailyRevenue is an array of revenue values for each day
        const y = d3.scaleLinear()
            .domain([0, maxRevenue * 1.1])
            .nice() // Nice the scale for better readability
            .range([size.height - margin.bottom, margin.top]);

        // Y axis
        const yAxis = g => g
            .attr("transform", `translate(${margin.left},0)`) // transform to position Y axis
            .call( // call the axis and format ticks
                d3.axisLeft(y)
                // .ticks(15)
                .tickFormat(d => {
                    if (d >= 1e12) return (d / 1e12).toLocaleString(undefined, {
                        maximumFractionDigits: 1
                    }) + "T";
                    if (d >= 1e9) return (d / 1e9).toLocaleString(undefined, {
                        maximumFractionDigits: 1
                    }) + "B";
                    if (d >= 1e6) return (d / 1e6).toLocaleString(undefined, {
                        maximumFractionDigits: 1
                    }) + "M";
                    if (d >= 1e3) return (d / 1e3).toLocaleString(undefined, {
                        maximumFractionDigits: 1
                    }) + "k";
                    return d.toLocaleString();
                })
            );

        // Y axis title
        svg.append("text")
            .attr("transform", `rotate(-90)`)
            .attr("y", margin.left / 4)
            .attr("x", 0 - (size.height / 2))
            .attr("dy", "1em")
            .attr("text-anchor", "middle")
            .attr("font-size", 16)
            .attr("fill", "#222")
            .text("Revenue ($)");

        svg.append("g").call(xAxis);
        svg.append("g").call(yAxis);

        // Bars with transition
        svg.selectAll(".bar")
            .data(dailyRevenue)
            .enter()
            .append("rect")
            .attr("class", "bar")
            .attr("x", (d, i) => x(days[i]))
            .attr("y", y(0))
            .attr("width", x.bandwidth())
            .attr("height", 0)
            .attr("fill", "#0d7fe9")
            .transition()
            .duration(1000)
            .attr("y", d => y(d))
            .attr("height", d => y(0) - y(d))
            .style("transition", "fill 0.1s ease-in-out");

        // Add event listeners after transition
        svg.selectAll(".bar")
            .data(dailyRevenue)
            .on("mouseenter", function(event, d) {
                d3.select(this).attr("fill", "#e94e0d");
                // Draw hover line
                svg.append("line")
                    .attr("class", "hover-line")
                    .attr("x1", margin.left)
                    .attr("x2", size.width - margin.right)
                    .attr("y1", y(d))
                    .attr("y2", y(d))
                    .attr("stroke", "#e94e0d")
                    .attr("stroke-dasharray", "4 2")
                    .attr("stroke-width", 2);
                // Draw hover value
                svg.append("text")
                    .attr("class", "hover-value")
                    .attr("x", size.width - margin.right - 10)
                    .attr("y", y(d) - 8)
                    .attr("text-anchor", "end")
                    .attr("font-size", 14)
                    .attr("fill", "#e94e0d")
                    .attr("font-weight", "bold")
                    .text(d);
            })
            .on("mouseleave", function() {
                d3.select(this).attr("fill", "#0d7fe9");
                svg.selectAll(".hover-line").remove();
                svg.selectAll(".hover-value").remove();
            });

        // Legend
        svg.append("rect")
            .attr("x", size.width - 120)
            .attr("y", 8)
            .attr("width", 18)
            .attr("height", 10)
            .attr("fill", "#0d7fe9");

        svg.append("text")
            .attr("x", size.width - 95)
            .attr("y", 18)
            .attr("font-size", 14)
            .attr("fill", "#444")
            .text(`${new Date(currentYear, currentMonth, 0).toLocaleString("en-US", { month: "long" })}`);

        // Add a vertical line at x=size.width
        svg.append("line")
            .attr("x1", size.width - margin.right)
            .attr("x2", size.width - margin.right)
            .attr("y1", margin.top)
            .attr("y2", size.height - margin.bottom)
            .attr("stroke", "#ccc")
            .attr("stroke-width", 1)
            .attr("stroke-dasharray", "4 2");

        // Add a horizontal line at y=maxRevenue
        svg.append("line")
            .attr("x1", margin.left)
            .attr("x2", size.width - margin.right)
            .attr("y1", y(maxRevenue))
            .attr("y2", y(maxRevenue))
            .attr("stroke", "#ccc")
            .attr("stroke-width", 1)
            .attr("stroke-dasharray", "4 2");
    }

    function drawMonthlyRevenueChart() {
        // Use abbreviated month names for better chart readability
        const months = d3.range(0, 12).map(m => new Date(2000, m, 1).toLocaleString("en-US", {
            month: "short"
        }));

        const size = {
            width: 700,
            height: 500
        };
        const margin = {
            top: 40,
            right: 30,
            bottom: 40,
            left: 60
        };

        // Remove previous chart if exists
        const oldSvg = document.getElementById("monthly-revenue-svg");
        if (oldSvg) oldSvg.remove();

        // The entire chart will be drawn inside this div
        const svg = d3.select(".revenue-statistics__chart #monthly_chart")
            .append("svg")
            .attr("id", "monthly-revenue-svg")
            .attr("width", size.width)
            .attr("height", size.height);

        // Title
        svg.append("text")
            .attr("x", size.width / 2)
            .attr("y", margin.top / 2)
            .attr("text-anchor", "middle")
            .attr("font-size", 16)
            .attr("font-weight", "bold")
            .attr("fill", "#222")
            .text("Monthly Revenue");

        // X scale and axis
        const x = d3.scaleBand()
            .domain(months)
            .range([margin.left, size.width - margin.right])
            .padding(0.2);

        const xAxis = g => g
            .attr("transform", `translate(0,${size.height - margin.bottom})`)
            .call(d3.axisBottom(x).tickSizeOuter(0));

        // Y scale and axis
        const maxRevenue = d3.max(monthlyRevenue) || 0; // Assuming monthlyRevenue is an array of revenue values for each month
        const y = d3.scaleLinear()
            .domain([0, maxRevenue * 1.1])
            .nice() // Nice the scale for better readability
            .range([size.height - margin.bottom, margin.top]);

        const yAxis = g => g
            .attr("transform", `translate(${margin.left},0)`) // transform to position Y axis
            .call( // call the axis and format ticks
                d3.axisLeft(y)
                // .ticks(15)
                .tickFormat(d => {
                    if (d >= 1e12) return (d / 1e12).toLocaleString(undefined, {
                        maximumFractionDigits: 1
                    }) + "T";
                    if (d >= 1e9) return (d / 1e9).toLocaleString(undefined, {
                        maximumFractionDigits: 1
                    }) + "B";
                    if (d >= 1e6) return (d / 1e6).toLocaleString(undefined, {
                        maximumFractionDigits: 1
                    }) + "M";
                    if (d >= 1e3) return (d / 1e3).toLocaleString(undefined, {
                        maximumFractionDigits: 1
                    }) + "k";
                    return d.toLocaleString();
                })
            );

        // Y axis title
        svg.append("text")
            .attr("transform", `rotate(-90)`)
            .attr("y", margin.left / 4)
            .attr("x", 0 - (size.height / 2))
            .attr("dy", "1em")
            .attr("text-anchor", "middle")
            .attr("font-size", 16)
            .attr("fill", "#222")
            .text("Revenue ($)");

        svg.append("g").call(xAxis);
        svg.append("g").call(yAxis);

        // Get selected month from PHP (1-based)
        const selectedMonth = <?php echo isset($_GET["m"]) ? (int)$_GET["m"] : (int)date("n"); ?>;

        // Bars with transition
        svg.selectAll(".bar")
            .data(monthlyRevenue)
            .enter()
            .append("rect")
            .attr("class", "bar")
            .attr("x", (d, i) => x(months[i]))
            .attr("y", y(0))
            .attr("width", x.bandwidth())
            .attr("height", 0)
            .attr("fill", (d, i) => (i + 1) === selectedMonth ? "#16bc5a" : "#0d7fe9")
            .attr("month", (d, i) => months[i]) // Store month in attribute for hover
            .transition()
            .duration(1000)
            .attr("y", d => y(d))
            .attr("height", d => y(0) - y(d))
            .style("transition", "fill 0.1s ease-in-out");

        // Add event listeners after transition
        svg.selectAll(".bar")
            .data(monthlyRevenue)
            .on("mouseenter", function(event, d) {
                d3.select(this).attr("fill", "#e94e0d");
                // Draw hover line
                svg.append("line")
                    .attr("class", "hover-line")
                    .attr("x1", margin.left)
                    .attr("x2", size.width - margin.right)
                    .attr("y1", y(d))
                    .attr("y2", y(d))
                    .attr("stroke", "#e94e0d")
                    .attr("stroke-dasharray", "4 2")
                    .attr("stroke-width", 2)
                // Draw hover value
                svg.append("text")
                    .attr("class", "hover-value")
                    .attr("x", size.width - margin.right - 10)
                    .attr("y", y(d) - 8)
                    .attr("text-anchor", "end")
                    .attr("font-size", 14)
                    .attr("fill", "#e94e0d")
                    .attr("font-weight", "bold")
                    .text(d);
            })
            .on("mouseleave", function(event, d, i) {
                const bar = d3.select(this);
                const idx = bar.data()[0] !== undefined ? bar.nodes().indexOf(this) : null;

                const monthIdx = months.indexOf(bar.attr("month"));
                bar.attr("fill", (monthIdx + 1) === selectedMonth ? "#16bc5a" : "#0d7fe9");
                svg.selectAll(".hover-line").remove();
                svg.selectAll(".hover-value").remove();
            })
            .on("click", function(event, d) {
                const month = d3.select(this).attr("month");

                // Redirect to the daily revenue chart for the clicked month
                window.location.href = `./revenue.php?y=${currentYear}&m=${months.indexOf(month) + 1}`;
            });

        // Legend
        svg.append("rect")
            .attr("x", size.width - 80)
            .attr("y", 8)
            .attr("width", 18)
            .attr("height", 10)
            .attr("fill", "#0d7fe9");
        svg.append("text")
            .attr("x", size.width - 55)
            .attr("y", 18)
            .attr("font-size", 14)
            .attr("fill", "#444")
            .text(currentYear);
        svg.append("rect")
            .attr("x", size.width - 160)
            .attr("y", 8)
            .attr("width", 18)
            .attr("height", 10)
            .attr("fill", "#16bc5a");
        svg.append("text")
            .attr("x", size.width - 135)
            .attr("y", 18)
            .attr("font-size", 14)
            .attr("fill", "#444")
            .text("Current");
        svg.append("rect")
            .attr("x", size.width - 230)
            .attr("y", 8)
            .attr("width", 18)
            .attr("height", 10)
            .attr("fill", "#e94e0d");
        svg.append("text")
            .attr("x", size.width - 205)
            .attr("y", 18)
            .attr("font-size", 14)
            .attr("fill", "#444")
            .text("Hover");

        // Add a vertical line at x=size.width
        svg.append("line")
            .attr("x1", size.width - margin.right)
            .attr("x2", size.width - margin.right)
            .attr("y1", margin.top)
            .attr("y2", size.height - margin.bottom)
            .attr("stroke", "#ccc")
            .attr("stroke-width", 1)
            .attr("stroke-dasharray", "4 2");

        // Add a horizontal line at y=maxRevenue
        svg.append("line")
            .attr("x1", margin.left)
            .attr("x2", size.width - margin.right)
            .attr("y1", y(maxRevenue))
            .attr("y2", y(maxRevenue))
            .attr("stroke", "#ccc")
            .attr("stroke-width", 1)
            .attr("stroke-dasharray", "4 2");
    }

    // Draw chart on page load
    document.addEventListener("DOMContentLoaded", drawDailyRevenueChart());
    document.addEventListener("DOMContentLoaded", drawMonthlyRevenueChart());
</script>

<script lang="javascript">
    $(document).ready(() => {
        // Only redirect if "y" parameter is not present to avoid reload loop
        if (!window.location.search.includes("y=")) {
            window.location.replace(`${window.location.pathname}?y=${new Date().getFullYear()}&m=${new Date().getMonth() + 1}`);
        }
        createSidebarElements();
        fetchAllOrders();
    });

    function fetchAllOrders() {
        $.ajax({
            url: "./api/orders/get-all.php",
            method: "GET",
            dataType: "json"
        }).done((response, textStatus, jqXHR) => {
            if (jqXHR.status === 200) {
                const data = JSON.parse(response.data);

                if (data.code && data.code !== 200) {
                    console.error("Error fetching orders:", data.message);
                    toastr.error(data.message, "Error", toastrOptions);
                    return;
                }

                getThisMonthRevenue(data);
                getRevenueByDate(data);
                getRevenueByMonth(data);
                var totalRevenue = data.reduce((acc, order) => acc + order.total, 0);
                var orderLength = data.length;

                getTotalCustomers(data);

                if (thisMonthRevenue === 0) {
                    $("#total_revenue_compare_to_last_month").text("0%");
                    $("#total_revenue_compare_to_last_month")
                        .parent()
                        .removeClass("text-success")
                        .addClass("text-danger")
                        .find("i")
                        .remove("i");
                } else {
                    $("#total_revenue_compare_to_last_month")
                        .parent()
                        .removeClass("text-danger")
                        .addClass("text-success");
                    $("#total_revenue_compare_to_last_month")
                        .siblings("i")
                        .removeClass("fa-arrow-down-long")
                        .addClass("fa-arrow-up-long");
                }
                $("#total_revenue_compare_to_last_month").text(((thisMonthRevenue / (totalRevenue - thisMonthRevenue)) * 100).toFixed(2) + "%");
                $("#total_revenue").text(totalRevenue.toLocaleString("en-US", {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }));

                var ordersThisMonth = data.filter(order => {
                    return new Date(order.orderedDate).getMonth() === new Date().getMonth() &&
                        new Date(order.orderedDate).getFullYear() === new Date().getFullYear()
                }).length;

                if (ordersThisMonth === 0) {
                    $("#orders_compare_to_last_month").text("0%");
                    $("#orders_compare_to_last_month")
                        .parent()
                        .removeClass("text-success")
                        .addClass("text-danger")
                        .find("i")
                        .remove("i");
                } else {
                    $("#orders_compare_to_last_month")
                        .parent()
                        .removeClass("text-danger")
                        .addClass("text-success");
                    $("#orders_compare_to_last_month")
                        .siblings("i")
                        .removeClass("fa-arrow-down-long")
                        .addClass("fa-arrow-up-long");
                }
                $("#orders_compare_to_last_month").text(((ordersThisMonth / (orderLength - ordersThisMonth)) * 100).toFixed(2) + "%");
                $("#order_length").text(orderLength);

                $("#total_customers").text(totalCustomers);

                // Calculate last month's revenue compared to this month
                const revenueChange = thisMonthRevenue - lastRecentMonthRevenue;
                if (revenueChange > 0) {
                    $("#revenue_compare_to_last_month")
                        .parent()
                        .removeClass("text-danger")
                        .addClass("text-success");
                    $("#revenue_compare_to_last_month")
                        .siblings("i")
                        .removeClass("fa-arrow-down-long")
                        .addClass("fa-arrow-up-long");
                } else {
                    $("#revenue_compare_to_last_month")
                        .parent()
                        .removeClass("text-success")
                        .addClass("text-danger");
                    $("#revenue_compare_to_last_month")
                        .siblings("i")
                        .removeClass("fa-arrow-up-long")
                        .addClass("fa-arrow-down-long");
                }

                const percentageChange = (revenueChange / lastRecentMonthRevenue) * 100;
                $("#revenue_compare_to_last_month").text(percentageChange.toFixed(2) + "%");
                $("#this_month_revenue").text(thisMonthRevenue.toLocaleString("en-US", {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }));

                // Draw the chart after fetching data
                drawDailyRevenueChart();
                drawMonthlyRevenueChart();
            } else {
                console.error("Error fetching orders:", data.message);
            }
        }).fail((xhr, status, error) => {
            console.error("AJAX Error:", status, error);
        });
    }
</script>

</html>