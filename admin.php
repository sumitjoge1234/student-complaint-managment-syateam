<?php
require_once 'db.php';

/* ==============================
   DASHBOARD STATISTICS
============================== */

// Total complaints
$total_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM complaints"
);

$total_complaints = mysqli_fetch_assoc($total_result)['total'];


// Pending complaints
$pending_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM complaints
     WHERE status = 'pending'"
);

$pending_complaints = mysqli_fetch_assoc($pending_result)['total'];


// In progress complaints
$progress_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM complaints
     WHERE status = 'in_progress'"
);

$in_progress = mysqli_fetch_assoc($progress_result)['total'];


// Resolved complaints
$resolved_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM complaints
     WHERE status = 'resolved'"
);

$resolved = mysqli_fetch_assoc($resolved_result)['total'];


/* ==============================
   RECENT COMPLAINTS
============================== */

$recent_query = "
    SELECT 
        c.complaint_id,
        c.subject,
        c.status,
        c.created_at,
        u.full_name
    FROM complaints c
    LEFT JOIN users u 
        ON c.student_id = u.id
    ORDER BY c.created_at DESC
    LIMIT 4
";

$recent_result = mysqli_query($conn, $recent_query);

?>
<!DOCTYPE html>
<html lang="en">
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard | CampusCare</title>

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

/* SIDEBAR */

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
    color: white;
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

/* MAIN */

.main {
    margin-left: 250px;
    min-height: 100vh;
}

/* TOPBAR */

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
    border: 1px solid white;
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

/* CONTENT */

.content {
    padding: 32px 35px;
}

.page-heading {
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

/* STATS */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 20px;
}

.stat-card {
    background: white;
    border: 1px solid #edf0f5;
    border-radius: 14px;
    padding: 20px;
}

.stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.stat-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    font-size: 16px;
}

.blue {
    background: #eef2ff;
    color: #4f46e5;
}

.orange {
    background: #fff7ed;
    color: #ea580c;
}

.yellow {
    background: #fefce8;
    color: #ca8a04;
}

.green {
    background: #f0fdf4;
    color: #16a34a;
}

.stat-label {
    color: #94a3b8;
    font-size: 9px;
    font-weight: 700;
    margin-top: 16px;
}

.stat-number {
    margin-top: 5px;
    font-size: 25px;
    font-weight: 800;
}

.stat-change {
    margin-top: 7px;
    color: #16a34a;
    font-size: 8px;
    font-weight: 600;
}

/* GRID */

.dashboard-grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 20px;
}

.card-box {
    background: white;
    border: 1px solid #edf0f5;
    border-radius: 15px;
    padding: 22px;
}

.card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.card-heading h5 {
    margin: 0;
    font-size: 12px;
    font-weight: 800;
}

.card-heading a {
    color: #4f46e5;
    font-size: 9px;
    font-weight: 700;
}

/* TABLE */

.complaint-table {
    width: 100%;
    border-collapse: collapse;
}

.complaint-table th {
    padding: 10px;
    text-align: left;
    color: #94a3b8;
    font-size: 8px;
    font-weight: 700;
    border-bottom: 1px solid #f1f5f9;
}

.complaint-table td {
    padding: 13px 10px;
    font-size: 9px;
    border-bottom: 1px solid #f8fafc;
}

.complaint-title {
    font-weight: 700;
}

.complaint-id {
    margin-top: 3px;
    color: #4f46e5;
    font-size: 8px;
}

.status {
    display: inline-flex;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 7px;
    font-weight: 700;
}

.status-review {
    color: #b45309;
    background: #fef3c7;
}

.status-progress {
    color: #2563eb;
    background: #dbeafe;
}

.status-resolved {
    color: #15803d;
    background: #dcfce7;
}

/* DEPARTMENT */

.department-item {
    margin-bottom: 19px;
}

.department-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 7px;
}

.department-header span {
    font-size: 9px;
    font-weight: 600;
}

.department-header small {
    color: #94a3b8;
    font-size: 8px;
}

.progress {
    height: 7px;
    background: #f1f5f9;
    border-radius: 10px;
}

.progress-bar {
    border-radius: 10px;
}

/* QUICK ACTIONS */

.quick-actions {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-top: 20px;
}

.quick-action {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px;
    border: 1px solid #edf0f5;
    border-radius: 10px;
    color: #475569;
    font-size: 9px;
    font-weight: 700;
    transition: .2s;
}

.quick-action:hover {
    border-color: #c7d2fe;
    background: #fafaff;
    color: #4f46e5;
}

.quick-icon {
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: #eef2ff;
    color: #4f46e5;
}

/* RESPONSIVE */

@media(max-width: 1100px) {

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .dashboard-grid {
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

    .topbar {
        padding: 0 15px;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .card-box {
        overflow-x: auto;
    }
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<aside class="sidebar">

    <a href="admin.php" class="brand">

        <span class="brand-icon">
            <i class="bi bi-shield-check"></i>
        </span>

        <span>CampusCare</span>

    </a>

    <div class="menu-title">
        ADMIN PANEL
    </div>

    <a href="admin.php" class="menu-item active">

        <i class="bi bi-grid-1x2-fill"></i>

        <span>Dashboard</span>

    </a>

    <a href="manage_complaint.php" class="menu-item">

        <i class="bi bi-file-earmark-text"></i>

        <span>Complaints</span>

    </a>

    <a href="department.php" class="menu-item">

        <i class="bi bi-diagram-3"></i>

        <span>Departments</span>

    </a>

    <a href="student.php" class="menu-item">

        <i class="bi bi-people"></i>

        <span>Students</span>

    </a>

    <div class="menu-title mt-4">
        REPORTS
    </div>

    <a href="reports.php" class="menu-item">

        <i class="bi bi-bar-chart"></i>

        <span>Reports</span>

    </a>

    <a href="admin_setting.php" class="menu-item">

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

<!-- MAIN -->

<main class="main">

    <!-- TOPBAR -->

    <header class="topbar">

        <div class="page-title">

            <h5>Admin Dashboard</h5>

            <span>Complaint management overview</span>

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

    <!-- CONTENT -->

    <div class="content">

        <div class="page-heading">

            <h2>Dashboard</h2>

            <p>
                Monitor and manage student complaints across the college.
            </p>

        </div>

        <!-- STATISTICS -->

        <div class="stats-grid">

            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon blue">
                        <i class="bi bi-files"></i>
                    </div>

                </div>

                <div class="stat-label">
                    TOTAL COMPLAINTS
                </div>

                <div class="stat-number">
                    <?php echo $total_complaints;?> 
                </div>

                <div class="stat-change">
                    ↑ 12% from last month
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon orange">
                        <i class="bi bi-hourglass-split"></i>
                    </div>

                </div>

                <div class="stat-label">
                    PENDING REVIEW
                </div>

                <div class="stat-number">
                       <?php echo $pending_complaints; ?>
                </div>

                <div class="stat-change" style="color:#ea580c;">
                    Needs attention
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon yellow">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>

                </div>

                <div class="stat-label">
                    IN PROGRESS
                </div>

                <div class="stat-number">
                        <?php echo $in_progress; ?>
                </div>

                <div class="stat-change" style="color:#ca8a04;">
                    Currently assigned
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon green">
                        <i class="bi bi-check-circle"></i>
                    </div>

                </div>

                <div class="stat-label">
                    RESOLVED
                </div>

                <div class="stat-number">
                      <?php echo $resolved; ?>
                </div>

                <div class="stat-change">
                    ↑ 8% this month
                </div>

            </div>

        </div>

        <!-- DASHBOARD GRID -->

        <div class="dashboard-grid">

            <!-- RECENT COMPLAINTS -->

            <div class="card-box">

                <div class="card-heading">

                    <h5>
                        Recent Complaints
                    </h5>

                    <a href="manage_complaint.php">
                        View All →
                    </a>

                </div>

                <div style="overflow-x:auto;">

                    <table class="complaint-table">

                        <thead>

                            <tr>

                                <th>COMPLAINT</th>

                                <th>STUDENT</th>

                                <th>DEPARTMENT</th>

                                <th>STATUS</th>

                            </tr>

                        </thead>

                        <tbody>

                            <tr>

                                <td>

                                    <div class="complaint-title">
                                        Projector not working
                                    </div>

                                    <div class="complaint-id">
                                        CMP1025
                                    </div>

                                </td>

                                <td>
                                    Sumit Joge
                                </td>

                                <td>
                                    IT Department
                                </td>

                                <td>

                                    <span class="status status-progress">
                                        In Progress
                                    </span>

                                </td>

                            </tr>

                            <tr>

                                <td>

                                    <div class="complaint-title">
                                        Classroom fan issue
                                    </div>

                                    <div class="complaint-id">
                                        CMP1024
                                    </div>

                                </td>

                                <td>
                                    Rahul Patil
                                </td>

                                <td>
                                    Maintenance
                                </td>

                                <td>

                                    <span class="status status-review">
                                        Under Review
                                    </span>

                                </td>

                            </tr>

                            <tr>

                                <td>

                                    <div class="complaint-title">
                                        Wi-Fi not available
                                    </div>

                                    <div class="complaint-id">
                                        CMP1023
                                    </div>

                                </td>

                                <td>
                                    Priya Sharma
                                </td>

                                <td>
                                    IT Department
                                </td>

                                <td>

                                    <span class="status status-resolved">
                                        Resolved
                                    </span>

                                </td>

                            </tr>

                            <tr>

                                <td>

                                    <div class="complaint-title">
                                        Water leakage
                                    </div>

                                    <div class="complaint-id">
                                        CMP1022
                                    </div>

                                </td>

                                <td>
                                    Aman Verma
                                </td>

                                <td>
                                    Maintenance
                                </td>

                                <td>

                                    <span class="status status-progress">
                                        In Progress
                                    </span>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- DEPARTMENT OVERVIEW -->

            <div class="card-box">

                <div class="card-heading">

                    <h5>
                        Department Overview
                    </h5>

                    <a href="department.php">
                        Details →
                    </a>

                </div>

                <div class="department-item">

                    <div class="department-header">

                        <span>IT Department</span>

                        <small>82 complaints</small>

                    </div>

                    <div class="progress">

                        <div
                            class="progress-bar bg-primary"
                            style="width:78%;">
                        </div>

                    </div>

                </div>

                <div class="department-item">

                    <div class="department-header">

                        <span>Maintenance</span>

                        <small>64 complaints</small>

                    </div>

                    <div class="progress">

                        <div
                            class="progress-bar bg-warning"
                            style="width:61%;">
                        </div>

                    </div>

                </div>

                <div class="department-item">

                    <div class="department-header">

                        <span>Electrical</span>

                        <small>41 complaints</small>

                    </div>

                    <div class="progress">

                        <div
                            class="progress-bar bg-danger"
                            style="width:43%;">
                        </div>

                    </div>

                </div>

                <div class="department-item">

                    <div class="department-header">

                        <span>Administration</span>

                        <small>35 complaints</small>

                    </div>

                    <div class="progress">

                        <div
                            class="progress-bar bg-success"
                            style="width:35%;">
                        </div>

                    </div>

                </div>

                <div class="department-item">

                    <div class="department-header">

                        <span>Library</span>

                        <small>26 complaints</small>

                    </div>

                    <div class="progress">

                        <div
                            class="progress-bar bg-info"
                            style="width:25%;">
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- QUICK ACTIONS -->

        <div class="card-box mt-3">

            <div class="card-heading">

                <h5>
                    Quick Actions
                </h5>

            </div>

            <div class="quick-actions">

                <a
                    href="manage_complaint.php"
                    class="quick-action">

                    <div class="quick-icon">
                        <i class="bi bi-list-check"></i>
                    </div>

                    Manage Complaints

                </a>

                <a
                    href="department.php"
                    class="quick-action">

                    <div class="quick-icon">
                        <i class="bi bi-diagram-3"></i>
                    </div>

                    Manage Departments

                </a>

                <a
                    href="student.php"
                    class="quick-action">

                    <div class="quick-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    View Students

                </a>

                <a
                    href="reports.php"
                    class="quick-action">

                    <div class="quick-icon">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                    </div>

                    Generate Reports

                </a>

            </div>

        </div>

    </div>

</main>

</body>
</html>