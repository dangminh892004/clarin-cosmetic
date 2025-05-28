var totalCustomers = 0;
var thisMonthRevenue = 0;
var lastRecentMonthRevenue = 0;
var dailyRevenue = [];
var monthlyRevenue = [];

function getTotalCustomers(data) {
    const uniqueCustomers = new Set(data.map((order) => order.userName));
    totalCustomers = uniqueCustomers.size;
}

function getThisMonthRevenue(data) {
    const thisMonth = new Date().getMonth();
    const revenue = data.reduce((acc, order) => {
        const orderDate = new Date(order.orderedDate);
        if (orderDate.getMonth() === thisMonth && orderDate.getFullYear() === new Date().getFullYear()) {
            return acc + order.total;
        }
        return acc;
    }, 0);
    thisMonthRevenue = revenue;

    lastRecentMonthRevenue = data.reduce((acc, order) => {
        const orderDate = new Date(order.orderedDate);
        const now = new Date();
        let lastMonth = now.getMonth() - 1;
        let lastMonthYear = now.getFullYear();
        if (lastMonth < 0) {
            lastMonth = 11; // December
            lastMonthYear -= 1;
        }
        if (orderDate.getMonth() === lastMonth && orderDate.getFullYear() === lastMonthYear) {
            return acc + order.total;
        }
        return acc;
    }, 0);
}

function getRevenueByDate(data) {
    const daysInMonth = new Date(currentYear, currentMonth, 0).getDate();
    const revenue = Array(daysInMonth).fill(0);

    data.forEach((order) => {
        if (!order.orderedDate) return;
        const orderDate = new Date(order.orderedDate);
        if (orderDate.getFullYear() !== currentYear || orderDate.getMonth() + 1 !== currentMonth) return;
        const day = orderDate.getDate() - 1; // Adjust for zero-based index
        revenue[day] += order.total;
    });
    console.log("Daily Revenue:", revenue);

    // Ensure dailyRevenue has the same length as the number of days in the month
    if (revenue.length < daysInMonth) {
        revenue = revenue.concat(Array(daysInMonth - revenue.length).fill(0));
    }
    dailyRevenue = revenue;
}

function getRevenueByMonth(data) {
    const revenue = Array(12).fill(0);

    data.forEach((order) => {
        if (!order.orderedDate) return;
        const orderDate = new Date(order.orderedDate);
        if (orderDate.getFullYear() !== currentYear) return;
        const month = orderDate.getMonth();
        revenue[month] += order.total;
    });
    console.log("Monthly Revenue:", revenue);

    monthlyRevenue = revenue;
}