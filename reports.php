<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Reports | CampusCare</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link
href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #f7f8fc;
    font-family: 'Inter', sans-serif;
    color: #1e293b;
}

a {
    text-decoration: none;
}


/* =========================
   SIDEBAR
========================= */

.sidebar {

    width: 250px;
    height: 100vh;

    position: fixed;
    left: 0;
    top: 0;

    background: #111827;

    padding: 25px 18px;

    z-index: 1000;
}

.brand {

    display: flex;
    align-items: center;

    gap: 10px;

    padding: 0 12px;

    margin-bottom: 42px;

    color: white;

    font-size: 20px;
    font-weight: 800;
}

.brand-icon {

    width: 39px;
    height: 39px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 11px;

    background: #4f46e5;
}

.menu-title {

    padding: 0 12px;

    margin-bottom: 10px;

    color: #6b7280;

    font-size: 9px;

    font-weight: 700;

    letter-spacing: 1px;
}

.menu-item {

    display: flex;
    align-items: center;

    gap: 13px;

    height: 44px;

    padding: 0 13px;

    margin-bottom: 5px;

    border-radius: 10px;

    color: #9ca3af;

    font-size: 11px;

    font-weight: 600;

    transition: .2s;
}

.menu-item i {
    font-size: 16px;
}

.menu-item:hover {

    background: #1f2937;

    color: white;
}

.menu-item.active {

    background: #4f46e5;

    color: white;
}

.sidebar-bottom {

    position: absolute;

    left: 18px;
    right: 18px;

    bottom: 22px;
}

.logout {
    color: #f87171;
}


/* =========================
   MAIN
========================= */

.main {

    margin-left: 250px;

    min-height: 100vh;
}


/* =========================
   TOPBAR
========================= */

.topbar {

    height: 75px;

    display: flex;
    align-items: center;

    justify-content: space-between;

    padding: 0 35px;

    background: white;

    border-bottom: 1px solid #edf0f5;
}

.page-title h5 {

    margin: 0;

    font-size: 16px;

    font-weight: 800;
}

.page-title span {

    display: block;

    margin-top: 4px;

    color: #94a3b8;

    font-size: 10px;
}

.top-actions {

    display: flex;

    align-items: center;

    gap: 20px;
}

.notification {

    position: relative;

    width: 36px;
    height: 36px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 10px;

    background: #f8fafc;

    color: #64748b;
}

.notification .dot {

    position: absolute;

    top: 7px;
    right: 7px;

    width: 6px;
    height: 6px;

    border-radius: 50%;

    background: #ef4444;
}

.profile {

    display: flex;

    align-items: center;

    gap: 10px;
}

.profile-avatar {

    width: 36px;
    height: 36px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #111827;

    color: white;

    font-size: 11px;

    font-weight: 700;
}

.profile-info strong {

    display: block;

    font-size: 11px;
}

.profile-info span {

    color: #94a3b8;

    font-size: 9px;
}


/* =========================
   CONTENT
========================= */

.content {

    padding: 32px 35px;
}

.page-heading {

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    margin-bottom: 25px;
}

.page-heading h2 {

    margin: 0;

    font-size: 24px;

    font-weight: 800;
}

.page-heading p {

    margin: 7px 0 0;

    color: #94a3b8;

    font-size: 11px;
}


/* =========================
   REPORT ACTIONS
========================= */

.report-actions {

    display: flex;

    gap: 8px;
}

.action-btn {

    height: 38px;

    padding: 0 13px;

    display: inline-flex;

    align-items: center;

    gap: 7px;

    border: 1px solid #e2e8f0;

    border-radius: 8px;

    background: white;

    color: #475569;

    font-size: 9px;

    font-weight: 700;

    cursor: pointer;
}

.action-btn:hover {

    color: #4f46e5;

    border-color: #c7d2fe;
}


/* =========================
   STAT CARDS
========================= */

.stats-grid {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 15px;

    margin-bottom: 20px;
}

.stat-card {

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 13px;

    padding: 18px;
}

.stat-top {

    display: flex;

    justify-content: space-between;

    align-items: center;
}

.stat-icon {

    width: 38px;
    height: 38px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 10px;

    background: #eef2ff;

    color: #4f46e5;

    font-size: 16px;
}

.stat-change {

    color: #16a34a;

    font-size: 7px;

    font-weight: 700;
}

.stat-label {

    margin-top: 15px;

    color: #94a3b8;

    font-size: 8px;

    font-weight: 700;
}

.stat-number {

    margin-top: 4px;

    font-size: 23px;

    font-weight: 800;
}


/* =========================
   CHART GRID
========================= */

.chart-grid {

    display: grid;

    grid-template-columns:
        1.6fr 1fr;

    gap: 20px;

    margin-bottom: 20px;
}

.chart-card {

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 14px;

    padding: 20px;
}

.chart-header {

    display: flex;

    justify-content: space-between;

    align-items: flex-start;

    margin-bottom: 18px;
}

.chart-title {

    font-size: 12px;

    font-weight: 800;
}

.chart-subtitle {

    margin-top: 4px;

    color: #94a3b8;

    font-size: 8px;
}

.chart-container {

    height: 280px;

    position: relative;
}


/* =========================
   BOTTOM GRID
========================= */

.bottom-grid {

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 20px;
}


/* DEPARTMENT */

.department-row {

    margin-bottom: 18px;
}

.department-row:last-child {
    margin-bottom: 0;
}

.department-header {

    display: flex;

    justify-content: space-between;

    margin-bottom: 7px;
}

.department-name {

    font-size: 9px;

    font-weight: 700;
}

.department-count {

    color: #64748b;

    font-size: 8px;

    font-weight: 700;
}

.progress {

    height: 7px;

    background: #f1f5f9;

    border-radius: 20px;

    overflow: hidden;
}

.progress-bar {

    height: 100%;

    background: #4f46e5;

    border-radius: 20px;
}


/* STATUS */

.status-row {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 13px 0;

    border-bottom: 1px solid #f1f5f9;
}

.status-row:last-child {
    border-bottom: none;
}

.status-left {

    display: flex;

    align-items: center;

    gap: 9px;
}

.status-dot {

    width: 9px;
    height: 9px;

    border-radius: 50%;
}

.status-name {

    font-size: 9px;

    font-weight: 700;
}

.status-value {

    font-size: 10px;

    font-weight: 800;
}


/* PRIORITY */

.priority-grid {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 10px;

    margin-top: 10px;
}

.priority-card {

    padding: 15px 10px;

    text-align: center;

    border-radius: 9px;

    background: #f8fafc;
}

.priority-number {

    font-size: 18px;

    font-weight: 800;
}

.priority-label {

    margin-top: 5px;

    color: #94a3b8;

    font-size: 7px;

    font-weight: 700;
}


/* =========================
   RESPONSIVE
========================= */

@media(max-width: 1100px) {

    .stats-grid {

        grid-template-columns:
            repeat(2, 1fr);
    }

    .chart-grid {

        grid-template-columns: 1fr;
    }

}

@media(max-width: 800px) {

    .bottom-grid {

        grid-template-columns: 1fr;
    }

}

@media(max-width: 767px) {

    .sidebar {

        width: 70px;

        padding: 20px 10px;
    }

    .brand {

        justify-content: center;

        padding: 0;
    }

    .brand span:last-child,
    .menu-title,
    .menu-item span {

        display: none;
    }

    .menu-item {

        justify-content: center;

        padding: 0;
    }

    .main {

        margin-left: 70px;
    }

    .profile-info {

        display: none;
    }

    .content {

        padding: 22px 15px;
    }

    .page-heading {

        flex-direction: column;

        gap: 15px;
    }

    .report-actions {

        width: 100%;
    }

    .stats-grid {

        grid-template-columns: 1fr;
    }

}

</style>

</head>


<body>


<!-- =========================
     SIDEBAR
========================= -->

<aside class="sidebar">

<a href="admin_dashboard.php" class="brand">

<span class="brand-icon">
<i class="bi bi-shield-check"></i>
</span>

<span>CampusCare</span>

</a>


<div class="menu-title">
ADMIN PANEL
</div>


<a href="admin_dashboard.php" class="menu-item">

<i class="bi bi-grid-1x2-fill"></i>

<span>Dashboard</span>

</a>


<a href="manage_complaints.php" class="menu-item">

<i class="bi bi-file-earmark-text"></i>

<span>Complaints</span>

</a>


<a href="departments.php" class="menu-item">

<i class="bi bi-diagram-3"></i>

<span>Departments</span>

</a>


<a href="students.php" class="menu-item">

<i class="bi bi-people"></i>

<span>Students</span>

</a>


<div class="menu-title mt-4">
REPORTS
</div>


<a href="reports.php" class="menu-item active">

<i class="bi bi-bar-chart"></i>

<span>Reports</span>

</a>


<a href="admin_settings.php" class="menu-item">

<i class="bi bi-gear"></i>

<span>Settings</span>

</a>


<div class="sidebar-bottom">

<a href="login.php" class="menu-item logout">

<i class="bi bi-box-arrow-left"></i>

<span>Logout</span>

</a>

</div>

</aside>



<!-- =========================
     MAIN
========================= -->

<main class="main">


<header class="topbar">

<div class="page-title">

<h5>
Reports & Analytics
</h5>

<span>
Complaint management performance overview
</span>

</div>


<div class="top-actions">

<a href="#" class="notification">

<i class="bi bi-bell"></i>

<span class="dot"></span>

</a>


<div class="profile">

<div class="profile-avatar">
AD
</div>

<div class="profile-info">

<strong>Admin</strong>

<span>System Administrator</span>

</div>

</div>

</div>

</header>



<div class="content">


<!-- PAGE HEADING -->

<div class="page-heading">

<div>

<h2>
Reports & Analytics
</h2>

<p>
Analyze student complaints and department performance.
</p>

</div>


<div class="report-actions">

<button
class="action-btn"
onclick="printReport()">

<i class="bi bi-printer"></i>

Print

</button>


<button
class="action-btn"
onclick="downloadReport()">

<i class="bi bi-download"></i>

Export Report

</button>

</div>

</div>



<!-- =========================
     STATISTICS
========================= -->

<div class="stats-grid">


<div class="stat-card">

<div class="stat-top">

<div class="stat-icon">

<i class="bi bi-file-earmark-text"></i>

</div>

<div class="stat-change">
+12.5%
</div>

</div>

<div class="stat-label">
TOTAL COMPLAINTS
</div>

<div class="stat-number">
238
</div>

</div>



<div class="stat-card">

<div class="stat-top">

<div class="stat-icon">

<i class="bi bi-check-circle"></i>

</div>

<div class="stat-change">
+8.4%
</div>

</div>

<div class="stat-label">
RESOLVED
</div>

<div class="stat-number">
164
</div>

</div>



<div class="stat-card">

<div class="stat-top">

<div class="stat-icon">

<i class="bi bi-clock-history"></i>

</div>

<div class="stat-change">
-4.2%
</div>

</div>

<div class="stat-label">
PENDING
</div>

<div class="stat-number">
58
</div>

</div>



<div class="stat-card">

<div class="stat-top">

<div class="stat-icon">

<i class="bi bi-x-circle"></i>

</div>

<div class="stat-change">
-2.1%
</div>

</div>

<div class="stat-label">
REJECTED
</div>

<div class="stat-number">
16
</div>

</div>


</div>



<!-- =========================
     CHARTS
========================= -->

<div class="chart-grid">


<!-- MONTHLY -->

<div class="chart-card">

<div class="chart-header">

<div>

<div class="chart-title">
Monthly Complaints
</div>

<div class="chart-subtitle">
Complaint submissions during 2026
</div>

</div>

</div>


<div class="chart-container">

<canvas id="monthlyChart"></canvas>

</div>

</div>



<!-- STATUS -->

<div class="chart-card">

<div class="chart-header">

<div>

<div class="chart-title">
Complaint Status
</div>

<div class="chart-subtitle">
Current complaint distribution
</div>

</div>

</div>


<div class="chart-container">

<canvas id="statusChart"></canvas>

</div>

</div>


</div>



<!-- =========================
     BOTTOM
========================= -->

<div class="bottom-grid">


<!-- DEPARTMENT -->

<div class="chart-card">

<div class="chart-header">

<div>

<div class="chart-title">
Department-wise Complaints
</div>

<div class="chart-subtitle">
Number of complaints received
</div>

</div>

</div>


<div class="department-row">

<div class="department-header">

<span class="department-name">
Information Technology
</span>

<span class="department-count">
48
</span>

</div>

<div class="progress">

<div
class="progress-bar"
style="width:82%">
</div>

</div>

</div>



<div class="department-row">

<div class="department-header">

<span class="department-name">
Computer Engineering
</span>

<span class="department-count">
42
</span>

</div>

<div class="progress">

<div
class="progress-bar"
style="width:72%">
</div>

</div>

</div>



<div class="department-row">

<div class="department-header">

<span class="department-name">
Maintenance
</span>

<span class="department-count">
36
</span>

</div>

<div class="progress">

<div
class="progress-bar"
style="width:62%">
</div>

</div>

</div>



<div class="department-row">

<div class="department-header">

<span class="department-name">
Electrical Engineering
</span>

<span class="department-count">
31
</span>

</div>

<div class="progress">

<div
class="progress-bar"
style="width:53%">
</div>

</div>

</div>



<div class="department-row">

<div class="department-header">

<span class="department-name">
Mechanical Engineering
</span>

<span class="department-count">
27
</span>

</div>

<div class="progress">

<div
class="progress-bar"
style="width:46%">
</div>

</div>

</div>


</div>



<!-- PRIORITY + STATUS -->

<div class="chart-card">

<div class="chart-header">

<div>

<div class="chart-title">
Priority Analysis
</div>

<div class="chart-subtitle">
Complaints based on priority level
</div>

</div>

</div>


<div class="priority-grid">


<div class="priority-card">

<div class="priority-number">
42
</div>

<div class="priority-label">
HIGH
</div>

</div>


<div class="priority-card">

<div class="priority-number">
121
</div>

<div class="priority-label">
MEDIUM
</div>

</div>


<div class="priority-card">

<div class="priority-number">
75
</div>

<div class="priority-label">
LOW
</div>

</div>


</div>



<div
style="
margin-top:25px;
padding-top:15px;
border-top:1px solid #f1f5f9;
">

<div class="chart-title">
Resolution Summary
</div>


<div class="status-row">

<div class="status-left">

<span
class="status-dot"
style="background:#22c55e">
</span>

<span class="status-name">
Resolved
</span>

</div>

<span class="status-value">
164
</span>

</div>


<div class="status-row">

<div class="status-left">

<span
class="status-dot"
style="background:#3b82f6">
</span>

<span class="status-name">
In Progress
</span>

</div>

<span class="status-value">
42
</span>

</div>


<div class="status-row">

<div class="status-left">

<span
class="status-dot"
style="background:#f59e0b">
</span>

<span class="status-name">
Under Review
</span>

</div>

<span class="status-value">
16
</span>

</div>


<div class="status-row">

<div class="status-left">

<span
class="status-dot"
style="background:#ef4444">
</span>

<span class="status-name">
Rejected
</span>

</div>

<span class="status-value">
16
</span>

</div>


</div>


</div>


</div>


</div>

</main>



<script>

/* =========================
   MONTHLY CHART
========================= */

const monthlyCanvas =
document.getElementById("monthlyChart");


new Chart(
    monthlyCanvas,
    {

        type: "line",

        data: {

            labels: [
                "Jan",
                "Feb",
                "Mar",
                "Apr",
                "May",
                "Jun",
                "Jul",
                "Aug"
            ],

            datasets: [

                {

                    label: "Complaints",

                    data: [
                        18,
                        24,
                        29,
                        25,
                        31,
                        36,
                        42,
                        33
                    ],

                    borderWidth: 2,

                    tension: .4,

                    fill: false

                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: false
                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {
                        font: {
                            size: 9
                        }
                    }

                },

                x: {

                    ticks: {
                        font: {
                            size: 9
                        }
                    }

                }

            }

        }

    }
);


/* =========================
   STATUS CHART
========================= */

const statusCanvas =
document.getElementById("statusChart");


new Chart(
    statusCanvas,
    {

        type: "doughnut",

        data: {

            labels: [
                "Resolved",
                "In Progress",
                "Under Review",
                "Rejected"
            ],

            datasets: [

                {

                    data: [
                        164,
                        42,
                        16,
                        16
                    ],

                    borderWidth: 0

                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            cutout: "68%",

            plugins: {

                legend: {

                    position: "bottom",

                    labels: {

                        boxWidth: 10,

                        padding: 15,

                        font: {
                            size: 9
                        }

                    }

                }

            }

        }

    }
);


/* =========================
   PRINT
========================= */

function printReport() {

    window.print();

}


/* =========================
   EXPORT
========================= */

function downloadReport() {

    alert(
        "Report export functionality will be connected with PHP/MySQL later."
    );

}

</script>


</body>

</html>