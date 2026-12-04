<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Complaints | CampusCare</title>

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

    margin-bottom: 24px;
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


/* SUMMARY */

.summary-grid {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 14px;

    margin-bottom: 20px;
}

.summary-card {

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 13px;

    padding: 16px 18px;
}

.summary-label {

    color: #94a3b8;

    font-size: 8px;

    font-weight: 700;
}

.summary-number {

    margin-top: 5px;

    font-size: 21px;

    font-weight: 800;
}


/* MAIN CARD */

.complaints-card {

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 15px;

    overflow: hidden;
}


/* TOOLBAR */

.toolbar {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    padding: 20px;

    border-bottom: 1px solid #f1f5f9;
}

.search-box {

    position: relative;

    width: 280px;
}

.search-box i {

    position: absolute;

    left: 12px;
    top: 12px;

    color: #94a3b8;

    font-size: 13px;
}

.search-box input {

    width: 100%;

    height: 38px;

    padding-left: 35px;

    border: 1px solid #e2e8f0;

    border-radius: 9px;

    outline: none;

    font-size: 9px;
}

.search-box input:focus {

    border-color: #818cf8;

    box-shadow:
        0 0 0 3px rgba(99,102,241,.08);
}

.filters {

    display: flex;

    gap: 8px;
}

.filter-select {

    height: 38px;

    padding: 0 12px;

    border: 1px solid #e2e8f0;

    border-radius: 9px;

    background: white;

    color: #475569;

    font-size: 9px;

    outline: none;
}


/* TABLE */

.table-wrapper {

    overflow-x: auto;
}

.complaint-table {

    width: 100%;

    border-collapse: collapse;

    min-width: 900px;
}

.complaint-table th {

    padding: 13px 16px;

    text-align: left;

    color: #94a3b8;

    background: #fafbfc;

    font-size: 8px;

    font-weight: 700;

    border-bottom: 1px solid #edf0f5;
}

.complaint-table td {

    padding: 15px 16px;

    font-size: 9px;

    border-bottom: 1px solid #f1f5f9;
}

.complaint-table tr:hover td {

    background: #fafbff;
}

.complaint-title {

    font-weight: 700;

    color: #334155;
}

.complaint-id {

    margin-top: 4px;

    color: #4f46e5;

    font-size: 8px;

    font-weight: 600;
}


/* STUDENT */

.student-name {

    font-weight: 600;
}

.student-class {

    margin-top: 3px;

    color: #94a3b8;

    font-size: 8px;
}


/* BADGES */

.badge-custom {

    display: inline-flex;

    padding: 5px 9px;

    border-radius: 20px;

    font-size: 7px;

    font-weight: 700;
}

.badge-high {

    background: #fee2e2;

    color: #dc2626;
}

.badge-medium {

    background: #fef3c7;

    color: #b45309;
}

.badge-low {

    background: #dcfce7;

    color: #15803d;
}

.badge-review {

    background: #fef3c7;

    color: #b45309;
}

.badge-assigned {

    background: #ede9fe;

    color: #7c3aed;
}

.badge-progress {

    background: #dbeafe;

    color: #2563eb;
}

.badge-resolved {

    background: #dcfce7;

    color: #15803d;
}


/* ACTION */

.action-btn {

    width: 30px;
    height: 30px;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    border: 1px solid #e2e8f0;

    border-radius: 7px;

    background: white;

    color: #64748b;

    font-size: 12px;
}

.action-btn:hover {

    border-color: #818cf8;

    color: #4f46e5;

    background: #fafaff;
}


/* PAGINATION */

.pagination-area {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 17px 20px;
}

.pagination-info {

    color: #94a3b8;

    font-size: 8px;
}

.page-buttons {

    display: flex;

    gap: 5px;
}

.page-btn {

    width: 30px;
    height: 30px;

    border: 1px solid #e2e8f0;

    border-radius: 7px;

    background: white;

    color: #64748b;

    font-size: 9px;
}

.page-btn.active {

    background: #4f46e5;

    color: white;

    border-color: #4f46e5;
}


/* RESPONSIVE */

@media(max-width: 1000px) {

    .summary-grid {

        grid-template-columns:
            repeat(2, 1fr);
    }

    .toolbar {

        flex-direction: column;

        align-items: stretch;
    }

    .search-box {

        width: 100%;
    }

    .filters {

        width: 100%;
    }

    .filter-select {

        flex: 1;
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

    .summary-grid {

        grid-template-columns: 1fr;
    }
}

</style>

</head>


<body>


<!-- SIDEBAR -->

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


<a href="manage_complaints.php" class="menu-item active">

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


<a href="reports.php" class="menu-item">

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



<!-- MAIN -->

<main class="main">


<!-- TOPBAR -->

<header class="topbar">

<div class="page-title">

<h5>
Manage Complaints
</h5>

<span>
Review, assign and track student complaints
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



<!-- CONTENT -->

<div class="content">


<div class="page-heading">

<h2>
Complaints
</h2>

<p>
Manage all complaints submitted by students.
</p>

</div>



<!-- SUMMARY -->

<div class="summary-grid">


<div class="summary-card">

<div class="summary-label">
ALL COMPLAINTS
</div>

<div class="summary-number">
248
</div>

</div>


<div class="summary-card">

<div class="summary-label">
UNDER REVIEW
</div>

<div class="summary-number">
32
</div>

</div>


<div class="summary-card">

<div class="summary-label">
IN PROGRESS
</div>

<div class="summary-number">
47
</div>

</div>


<div class="summary-card">

<div class="summary-label">
RESOLVED
</div>

<div class="summary-number">
169
</div>

</div>


</div>



<!-- COMPLAINT TABLE -->

<div class="complaints-card">


<!-- TOOLBAR -->

<div class="toolbar">


<div class="search-box">

<i class="bi bi-search"></i>

<input
type="text"
id="searchInput"
placeholder="Search complaint ID, student or complaint...">

</div>


<div class="filters">

<select
id="statusFilter"
class="filter-select">

<option value="">
All Status
</option>

<option value="Under Review">
Under Review
</option>

<option value="Assigned">
Assigned
</option>

<option value="In Progress">
In Progress
</option>

<option value="Resolved">
Resolved
</option>

</select>


<select
id="priorityFilter"
class="filter-select">

<option value="">
All Priority
</option>

<option value="High">
High
</option>

<option value="Medium">
Medium
</option>

<option value="Low">
Low
</option>

</select>


</div>

</div>



<!-- TABLE -->

<div class="table-wrapper">

<table
class="complaint-table"
id="complaintTable">


<thead>

<tr>

<th>
COMPLAINT
</th>

<th>
STUDENT
</th>

<th>
DEPARTMENT
</th>

<th>
PRIORITY
</th>

<th>
STATUS
</th>

<th>
DATE
</th>

<th>
ACTION
</th>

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

<div class="student-name">
Sumit Joge
</div>

<div class="student-class">
Computer Engineering • 3rd Year
</div>

</td>

<td>
IT Department
</td>

<td>

<span class="badge-custom badge-high">
High
</span>

</td>

<td>

<span class="badge-custom badge-progress">
In Progress
</span>

</td>

<td>
22 Aug 2026
</td>

<td>

<a
href="complaint_details.php?id=CMP1025"
class="action-btn"
title="View Details">

<i class="bi bi-eye"></i>

</a>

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

<div class="student-name">
Rahul Patil
</div>

<div class="student-class">
Mechanical • 2nd Year
</div>

</td>

<td>
Maintenance
</td>

<td>

<span class="badge-custom badge-medium">
Medium
</span>

</td>

<td>

<span class="badge-custom badge-review">
Under Review
</span>

</td>

<td>
21 Aug 2026
</td>

<td>

<a
href="complaint_details.php?id=CMP1024"
class="action-btn">

<i class="bi bi-eye"></i>

</a>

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

<div class="student-name">
Priya Sharma
</div>

<div class="student-class">
Computer Engineering • 2nd Year
</div>

</td>

<td>
IT Department
</td>

<td>

<span class="badge-custom badge-high">
High
</span>

</td>

<td>

<span class="badge-custom badge-resolved">
Resolved
</span>

</td>

<td>
20 Aug 2026
</td>

<td>

<a
href="complaint_details.php?id=CMP1023"
class="action-btn">

<i class="bi bi-eye"></i>

</a>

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

<div class="student-name">
Aman Verma
</div>

<div class="student-class">
Civil • 3rd Year
</div>

</td>

<td>
Maintenance
</td>

<td>

<span class="badge-custom badge-high">
High
</span>

</td>

<td>

<span class="badge-custom badge-progress">
In Progress
</span>

</td>

<td>
19 Aug 2026
</td>

<td>

<a
href="complaint_details.php?id=CMP1022"
class="action-btn">

<i class="bi bi-eye"></i>

</a>

</td>

</tr>



<tr>

<td>

<div class="complaint-title">
Library computer issue
</div>

<div class="complaint-id">
CMP1021
</div>

</td>

<td>

<div class="student-name">
Neha Singh
</div>

<div class="student-class">
IT • 1st Year
</div>

</td>

<td>
Library
</td>

<td>

<span class="badge-custom badge-low">
Low
</span>

</td>

<td>

<span class="badge-custom badge-assigned">
Assigned
</span>

</td>

<td>
18 Aug 2026
</td>

<td>

<a
href="complaint_details.php?id=CMP1021"
class="action-btn">

<i class="bi bi-eye"></i>

</a>

</td>

</tr>


</tbody>

</table>

</div>



<!-- PAGINATION -->

<div class="pagination-area">


<div class="pagination-info">
Showing 1–5 of 248 complaints
</div>


<div class="page-buttons">

<button class="page-btn">
<i class="bi bi-chevron-left"></i>
</button>

<button class="page-btn active">
1
</button>

<button class="page-btn">
2
</button>

<button class="page-btn">
3
</button>

<button class="page-btn">
4
</button>

<button class="page-btn">
5
</button>

<button class="page-btn">
<i class="bi bi-chevron-right"></i>
</button>

</div>

</div>


</div>


</div>


</main>



<script>

/* SEARCH */

const searchInput =
document.getElementById("searchInput");

const statusFilter =
document.getElementById("statusFilter");

const priorityFilter =
document.getElementById("priorityFilter");


function filterComplaints() {

    const search =
        searchInput.value.toLowerCase();

    const status =
        statusFilter.value.toLowerCase();

    const priority =
        priorityFilter.value.toLowerCase();


    const rows =
        document.querySelectorAll(
            "#complaintTable tbody tr"
        );


    rows.forEach(row => {

        const text =
            row.innerText.toLowerCase();

        const statusText =
            row.cells[4].innerText.toLowerCase();

        const priorityText =
            row.cells[3].innerText.toLowerCase();


        const matchSearch =
            text.includes(search);

        const matchStatus =
            !status ||
            statusText.includes(status);

        const matchPriority =
            !priority ||
            priorityText.includes(priority);


        if (
            matchSearch &&
            matchStatus &&
            matchPriority
        ) {

            row.style.display = "";

        } else {

            row.style.display = "none";

        }

    });

}


searchInput.addEventListener(
    "input",
    filterComplaints
);

statusFilter.addEventListener(
    "change",
    filterComplaints
);

priorityFilter.addEventListener(
    "change",
    filterComplaints
);

</script>


</body>

</html>