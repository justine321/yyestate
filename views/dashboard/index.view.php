<?php
require '../components/sidebar/nav_sidebar.php';
?>
<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid">
    
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-12">
                    <h3 class="page-title">Dashboard</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item active">Dashboard & Statistics</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                <div class="card dash-widget">
                    <div class="card-body">
                        <span class="dash-widget-icon"><i class="fa fa-cubes"></i></span>
                        <div class="dash-widget-info">
                            <span>Number of Active Assets</span>
                            <h3>112</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                <div class="card dash-widget">
                    <div class="card-body">
                        <span class="dash-widget-icon">&#8369;</span>
                        <div class="dash-widget-info">
                            <span>NAV: Net Asset Value</span>
                            <h3>44</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                <div class="card dash-widget">
                    <div class="card-body">
                        <span class="dash-widget-icon"><i class="fa fa-diamond"></i></span>
                        <div class="dash-widget-info">
                            <span>Value Of Assets</span>
                            <h3>37</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                <div class="card dash-widget">
                    <div class="card-body">
                        <span class="dash-widget-icon"><i class="fa fa-user"></i></span>
                        <div class="dash-widget-info">
                            <span>Purchases in Fiscal Year</span>
                            <h3>218</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- CHARTS STATISTICS -->
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-6 text-center">
                        <div class="card">
                            <div class="card-body">
                                <h3 class="card-title"><span class="fw-bold">Assets Value:</span> by Category</h3>
                                <div class="chart-container">
                                    <canvas id="pie-charts" height="400" width="400"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-center">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h3 class="card-title fw-bold">Funding Overview</h3>
                                    </div>
                                    <div class="col funding-toggle">
                                        <button id="vertBtn" class="active fw-nomal">VERT</button>
                                        <button id="horzBtn" class="fw-nomal">HORZ</button>
                                    </div>
                                </div>

                                <div class="chart-container">

                                   <canvas id="fundingChart" height="400" width="400"></canvas>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FULL CALENDAR -->

        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-6 text-center">
                        <div class="card h-100">
                            <div class="card-body">
                                <!-- ALERT LEGEND -->
                                <div class="alert-bar">
                                <span class="alert-label">Alert</span>
                                <span class="tag blue">Assets Due</span>
                                <span class="tag purple">Maintenance Due</span>
                                <span class="tag green">Contracts Expiring</span>
                                <span class="tag pink">Insurances Expiring</span>
                                <span class="tag red">Warranty Expiring</span>
                                <span class="tag gray">Funds Expiring</span>
                                <span class="tag orange">Lease Expiring</span>
                                </div>

                                <!-- HEADER -->
                                <div class="calendar-header">
                                <div class="nav-buttons">
                                    <button id="prev">&#8249;</button>
                                    <button id="next">&#8250;</button>
                                </div>
                                <div class="month-title" id="monthTitle"></div>
                                <button class="view-btn">month</button>
                                </div>

                                <!-- CALENDAR -->
                                <div class="calendar">
                                <div class="weekdays">
                                    <div>Sun</div><div>Mon</div><div>Tue</div>
                                    <div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
                                </div>
                                <div class="days" id="days"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-center">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="yyestate-feeds-header">
                                    <div class="align-items-center d-flex justify-content-between">
                                        <div class="title">Feeds</div>
                                        <div class="tabs">
                                            <div class="tab active" data-tab="checkedOut">Checked out</div>
                                            <div class="tab" data-tab="checkedIn">Checked in</div>
                                            <div class="tab" data-tab="repair">Under Repair</div>
                                        </div>
                                        <div class="yyesate-feeds-settings">
                                            <button class="settings-btn border-1 rounded-1"><i class="la la-cog"></i> ▾</button>
                                            <div class="dropdown" id="dropdown">

                                            <form action="" id="yyestate-form-settings">
                                                <div class="align-items-center d-flex form-group gap-2 mb-0">
                                                    <input type="checkbox" class="yyestate-checkbox">
                                                    <label for="">New Assets</label>
                                                </div>
                                                <div class="align-items-center d-flex form-group gap-2 mb-0">
                                                    <input type="checkbox" class="yyestate-checkbox">
                                                    <label for="">Check Out</label>
                                                </div>
                                                <div class="align-items-center d-flex form-group gap-2 mb-0">
                                                    <input type="checkbox" class="yyestate-checkbox">
                                                    <label for="">Check In</label>
                                                </div>
                                                <div class="align-items-center d-flex form-group gap-2 mb-0">
                                                    <input type="checkbox" class="yyestate-checkbox">
                                                    <label for="">Under Repair</label>
                                                </div>
                                                <div class="align-items-center d-flex form-group gap-2 mb-0">
                                                    <input type="checkbox" class="yyestate-checkbox">
                                                    <label for="">Leased</label>
                                                </div>
                                                <div class="align-items-center d-flex form-group gap-2 mb-0">
                                                    <input type="checkbox" class="yyestate-checkbox">
                                                    <label for="">Leased Repair</label>
                                                </div>
                                                    <div class="align-items-center d-flex form-group gap-2 mb-0">
                                                    <input type="checkbox" class="yyestate-checkbox">
                                                    <label for="">Lost</label>
                                                </div>
                                                <div class="align-items-center d-flex form-group gap-2 mb-0">
                                                    <input type="checkbox" class="yyestate-checkbox">
                                                    <label for="">Found</label>
                                                </div>
                                                <div class="align-items-center d-flex form-group gap-2 mb-0">
                                                    <input type="checkbox" class="yyestate-checkbox">
                                                    <label for="">Broken</label>
                                                </div>
                                                <div class="align-items-center d-flex form-group gap-2 mb-0">
                                                    <input type="checkbox" class="yyestate-checkbox">
                                                    <label for="">Disposed</label>
                                                </div>
                                                <div class="align-items-center d-flex form-group gap-2 mb-0">
                                                    <input type="checkbox" class="yyestate-checkbox">
                                                    <label for="">Donated</label>
                                                </div>
                                                <div class="align-items-center d-flex form-group gap-2 mb-0">
                                                    <input type="checkbox" class="yyestate-checkbox">
                                                    <label for="">Sold</label>
                                                </div>

                                                <hr>
                                                <div class="form-group yyestate-exception">
                                                    <div class="d-flex justify-content-around yyestate-exception">
                                                        <button type="button" class="btn btn-sm yyestate-text-white yyestate-bg-primary" >Apply</button>
                                                        <button type="button" class="btn btn-sm yyestate-hover border" >Cancel</button>
                                                    </div>
                                                </div>

                                            </form>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="yyestate-table-wrap">
                                        <table>
                                            <thead>
                                            <tr>
                                                <th>ASSET TAG ID</th>
                                                <th>DESCRIPTION</th>
                                                <th>CHECK-OUT DATE</th>
                                                <th>DUE DATE</th>
                                                <th>ASSIGNED TO</th>
                                            </tr>
                                            </thead>
                                            <tbody id="tableBody"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        


    
    </div>
    <!-- /Page Content -->

    <div class="d-flex footer justify-content-between yyestate-footer">
        <div class="yyestate-footer-links">
            <ul class="nav user-menu">
                <li class="nav-item"><a  class="yyestate-text-primary" href="">About Us</a></li>
                <li class="nav-item"><a  class="yyestate-text-primary" href="">Termns of Service</a></li>
                <li class="nav-item"><a  class="yyestate-text-primary" href="">Privacy Policy</a></li>
                <li class="nav-item"><a  class="yyestate-text-primary" href="">Contact</a></li>
                <li class="nav-item"><a  class="yyestate-text-primary" href="">Web Accessibility</a></li>
            </ul>
        </div>
        <div class="align-items-center d-flex footer-text">

            <p class="mb-0 p-20 pb-0 text-muted">Copyright &copy; <span id="company-year"></span>. All Rights Reserved</p>
        </div>
    </div>

</div>
<!-- /Page Wrapper -->
<?php
require '../components/cdns.php';
?>
<script>
    // CHARTS
    const data = {
    labels: [
        'Computer Equipment',
        'Computer Parts',
    ],
    datasets: [{
        label: 'Inventory', // single string label
        data: [9583, 400],
        backgroundColor: [
        'rgb(53,111,33)',
        'rgb(99,188,204)',
        ],
        hoverOffset: 4
    }]
    };

    const ctx = document.getElementById('pie-charts').getContext('2d');

    new Chart(ctx, {
        type: 'pie',
        data: data,
        options: {}
    });

    // FUNDING CHART
    const ctx1 = document.getElementById('fundingChart');
    let fundingChart;

    // real funding data
    const fundingData = {
    labels: ['Grants', 'Donations', 'Operations', 'Maintenance', 'Marketing'],
    datasets: [{
        data: [0.8, 0.4, -0.3, -0.6, -0.2],
        backgroundColor: c =>
        c.raw >= 0 ? 'rgb(53,111,33)' : 'rgb(188,53,53)',
        borderRadius: 4,
        barThickness: 24
    }]
    };

    // chart builder
    function renderChart(isHorizontal = false) {
        if (fundingChart) fundingChart.destroy();

        fundingChart = new Chart(ctx1, {
            type: 'bar',
            data: fundingData,
            options: {
            indexAxis: isHorizontal ? 'y' : 'x',
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                callbacks: {
                    label: t => `₱${t.raw}`
                }
                }
            },
            scales: isHorizontal
                ? {
                    x: {
                    min: -1,
                    max: 1,
                    ticks: {
                        stepSize: 0.2,
                        callback: v => `₱${v}`
                    },
                    grid: {
                        color: c => c.tick.value === 0 ? '#999' : '#eaeaea',
                        lineWidth: c => c.tick.value === 0 ? 1.5 : 1
                    }
                    },
                    y: { grid: { display: false } }
                }
                : {
                    y: {
                    min: -1,
                    max: 1,
                    ticks: {
                        stepSize: 0.2,
                        callback: v => `₱${v}`
                    },
                    grid: {
                        color: c => c.tick.value === 0 ? '#999' : '#eaeaea',
                        lineWidth: c => c.tick.value === 0 ? 1.5 : 1
                    }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // initial render (VERT)
    renderChart(false);

    // toggle buttons
    document.getElementById('vertBtn').onclick = () => {
    renderChart(false);
    vertBtn.classList.add('active');
    horzBtn.classList.remove('active');
    };

    document.getElementById('horzBtn').onclick = () => {
    renderChart(true);
    horzBtn.classList.add('active');
    vertBtn.classList.remove('active');
    };


    //FULL CALENDAR
    let currentDate = new Date(); // current date
    currentDate.setFullYear(new Date().getFullYear()); // January current year
    const daysEl = document.getElementById("days");
    const monthTitle = document.getElementById("monthTitle");

    function renderCalendar() {
    daysEl.innerHTML = "";
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();

    monthTitle.textContent = currentDate.toLocaleDateString("en-US", {
        month: "long",
        year: "numeric"
    }).toUpperCase();

    const firstDay = new Date(year, month, 1).getDay();
    const lastDate = new Date(year, month + 1, 0).getDate();
    const prevLastDate = new Date(year, month, 0).getDate();

    // Previous month overflow
    for (let i = firstDay; i > 0; i--) {
        daysEl.innerHTML += `<div class="day muted">${prevLastDate - i + 1}</div>`;
    }

    // Current month
    for (let i = 1; i <= lastDate; i++) {
        let cls = "day";
        if (i === 27) cls += " selected"; // highlighted date
        daysEl.innerHTML += `<div class="${cls}">${i}</div>`;
    }

    // Next month overflow
    const totalCells = daysEl.children.length;
    for (let i = 1; totalCells + i <= 42; i++) {
        daysEl.innerHTML += `<div class="day muted">${i}</div>`;
    }
    }

    document.getElementById("prev").onclick = () => {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar();
    };

    document.getElementById("next").onclick = () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar();
    };

    renderCalendar();

    //FEEDS
    const dataFeeds = {
    checkedOut: [
        {
        id: "A0001",
        desc: "Lenovo Laptop",
        out: "07/03/2023",
        due: "07/07/2023",
        to: "Balamban Farm / Office"
        }
    ],
    checkedIn: [],
    repair: []
    };

    const tableBody = document.getElementById("tableBody");
    const tabs = document.querySelectorAll(".tab");

    function render(tab) {
    tableBody.innerHTML = "";

    if (dataFeeds[tab].length === 0) {
        tableBody.innerHTML = `
        <tr>
            <td colspan="5" style="text-align:center;color:#9ca3af;padding:40px;">
            No records found
            </td>
        </tr>`;
        return;
    }

    dataFeeds[tab].forEach(item => {
        tableBody.innerHTML += `
        <tr>
            <td><a href="#">${item.id}</a></td>
            <td>${item.desc}</td>
            <td>${item.out}</td>
            <td>${item.due}</td>
            <td>${item.to}</td>
        </tr>`;
    });
    }

    tabs.forEach(tab => {
    tab.onclick = () => {
        tabs.forEach(t => t.classList.remove("active"));
        tab.classList.add("active");
        render(tab.dataset.tab);
    };
    });

    // Dropdown toggle
    const btn = document.querySelector(".settings-btn");
    const dropdown = document.getElementById("dropdown");

    btn.onclick = () => {
    dropdown.style.display =
        dropdown.style.display === "block" ? "none" : "block";
    };

    document.addEventListener("click", e => {
    if (!e.target.closest(".yyesate-feeds-settings")) dropdown.style.display = "none";
    });

    // Initial load
    render("checkedOut");

</script>