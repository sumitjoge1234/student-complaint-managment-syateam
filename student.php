<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Students | CampusCare</title>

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

    justify-content: space-between;

    align-items: flex-start;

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
   STAT CARDS
========================= */

.stats-grid {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 15px;

    margin-bottom: 22px;
}

.stat-card {

    display: flex;

    align-items: center;

    gap: 13px;

    padding: 17px;

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 13px;
}

.stat-icon {

    width: 42px;
    height: 42px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 11px;

    background: #eef2ff;

    color: #4f46e5;

    font-size: 18px;
}

.stat-label {

    color: #94a3b8;

    font-size: 8px;

    font-weight: 700;
}

.stat-number {

    margin-top: 4px;

    font-size: 20px;

    font-weight: 800;
}


/* =========================
   TABLE CARD
========================= */

.table-card {

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 14px;

    overflow: hidden;
}


/* TOOLBAR */

.toolbar {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    padding: 18px 20px;

    border-bottom: 1px solid #edf0f5;
}

.search-box {

    width: 270px;

    position: relative;
}

.search-box i {

    position: absolute;

    left: 12px;

    top: 11px;

    color: #94a3b8;

    font-size: 13px;
}

.search-box input {

    width: 100%;

    height: 37px;

    padding: 0 12px 0 34px;

    border: 1px solid #e2e8f0;

    border-radius: 8px;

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

    height: 37px;

    padding: 0 30px 0 10px;

    border: 1px solid #e2e8f0;

    border-radius: 8px;

    background: white;

    color: #475569;

    font-size: 9px;

    outline: none;
}


/* TABLE */

.table-responsive {
    width: 100%;
}

table {

    width: 100%;

    border-collapse: collapse;
}

thead {

    background: #f8fafc;
}

th {

    padding: 12px 20px;

    color: #94a3b8;

    font-size: 7px;

    font-weight: 800;

    text-transform: uppercase;

    text-align: left;

    white-space: nowrap;
}

td {

    padding: 15px 20px;

    border-top: 1px solid #f1f5f9;

    font-size: 9px;

    vertical-align: middle;
}

tbody tr {

    transition: .15s;
}

tbody tr:hover {

    background: #fafbff;
}


/* STUDENT */

.student-cell {

    display: flex;

    align-items: center;

    gap: 10px;
}

.student-avatar {

    width: 34px;
    height: 34px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #eef2ff;

    color: #4f46e5;

    font-size: 8px;

    font-weight: 800;
}

.student-name {

    font-weight: 800;

    font-size: 9px;
}

.student-email {

    margin-top: 3px;

    color: #94a3b8;

    font-size: 7px;
}


/* BADGE */

.badge-custom {

    display: inline-flex;

    padding: 5px 8px;

    border-radius: 6px;

    font-size: 7px;

    font-weight: 700;
}

.badge-blue {

    background: #eef2ff;

    color: #4f46e5;
}

.badge-green {

    background: #dcfce7;

    color: #16a34a;
}


/* COMPLAINT COUNT */

.complaint-count {

    font-weight: 800;

    color: #475569;
}


/* ACTION */

.view-btn {

    width: 30px;
    height: 30px;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    border: 1px solid #e2e8f0;

    border-radius: 7px;

    background: white;

    color: #64748b;

    cursor: pointer;
}

.view-btn:hover {

    color: #4f46e5;

    border-color: #c7d2fe;

    background: #eef2ff;
}


/* PAGINATION */

.pagination-area {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 15px 20px;

    border-top: 1px solid #edf0f5;
}

.pagination-info {

    color: #94a3b8;

    font-size: 8px;
}

.pagination {

    display: flex;

    gap: 5px;

    margin: 0;
}

.page-btn {

    width: 28px;
    height: 28px;

    display: flex;

    align-items: center;
    justify-content: center;

    border: 1px solid #e2e8f0;

    border-radius: 6px;

    background: white;

    color: #64748b;

    font-size: 8px;

    cursor: pointer;
}

.page-btn.active {

    background: #4f46e5;

    border-color: #4f46e5;

    color: white;
}


/* =========================
   MODAL
========================= */

.modal-content {

    border: none;

    border-radius: 15px;

    overflow: hidden;
}

.modal-header {

    padding: 20px;

    border-bottom: 1px solid #f1f5f9;
}

.modal-title {

    font-size: 14px;

    font-weight: 800;
}

.modal-body {

    padding: 22px;
}

.detail-row {

    display: flex;

    justify-content: space-between;

    padding: 11px 0;

    border-bottom: 1px solid #f1f5f9;
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-label {

    color: #94a3b8;

    font-size: 8px;

    font-weight: 600;
}

.detail-value {

    font-size: 9px;

    font-weight: 700;

    text-align: right;
}


/* RESPONSIVE */

@media(max-width: 1000px) {

    .stats-grid {

        grid-template-columns:
            repeat(2, 1fr);
    }

}

@media(max-width: 800px) {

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


<a href="students.php" class="menu-item active">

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



<!-- =========================
     MAIN
========================= -->

<main class="main">


<!-- TOPBAR -->

<header class="topbar">

<div class="page-title">

<h5>
Students
</h5>

<span>
Manage registered college students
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


<!-- HEADING -->

<div class="page-heading">

<div>

<h2>
Students
</h2>

<p>
View registered students and their complaint activity.
</p>

</div>

</div>



<!-- STATISTICS -->

<div class="stats-grid">


<div class="stat-card">

<div class="stat-icon">

<i class="bi bi-people-fill"></i>

</div>

<div>

<div class="stat-label">
TOTAL STUDENTS
</div>

<div class="stat-number">
486
</div>

</div>

</div>


<div class="stat-card">

<div class="stat-icon">

<i class="bi bi-person-check"></i>

</div>

<div>

<div class="stat-label">
ACTIVE STUDENTS
</div>

<div class="stat-number">
472
</div>

</div>

</div>


<div class="stat-card">

<div class="stat-icon">

<i class="bi bi-file-earmark-text"></i>

</div>

<div>

<div class="stat-label">
TOTAL COMPLAINTS
</div>

<div class="stat-number">
238
</div>

</div>

</div>


</div>



<!-- TABLE -->

<div class="table-card">


<!-- TOOLBAR -->

<div class="toolbar">


<div class="search-box">

<i class="bi bi-search"></i>

<input
type="text"
id="searchInput"
placeholder="Search student name, ID or email..."
onkeyup="filterStudents()">

</div>


<div class="filters">


<select
class="filter-select"
id="departmentFilter"
onchange="filterStudents()">

<option value="">
All Departments
</option>

<option value="Computer Engineering">
Computer Engineering
</option>

<option value="Information Technology">
Information Technology
</option>

<option value="Mechanical Engineering">
Mechanical Engineering
</option>

<option value="Civil Engineering">
Civil Engineering
</option>

<option value="Electrical Engineering">
Electrical Engineering
</option>

</select>


<select
class="filter-select"
id="yearFilter"
onchange="filterStudents()">

<option value="">
All Years
</option>

<option value="1st Year">
1st Year
</option>

<option value="2nd Year">
2nd Year
</option>

<option value="3rd Year">
3rd Year
</option>

</select>

</div>

</div>



<!-- TABLE -->

<div class="table-responsive">

<table>

<thead>

<tr>

<th>
Student
</th>

<th>
Student ID
</th>

<th>
Department
</th>

<th>
Year
</th>

<th>
Complaints
</th>

<th>
Status
</th>

<th>
Action
</th>

</tr>

</thead>


<tbody id="studentTable">


<tr
data-department="Computer Engineering"
data-year="3rd Year">


<td>

<div class="student-cell">

<div class="student-avatar">
SJ
</div>

<div>

<div class="student-name">
Sumit Joge
</div>

<div class="student-email">
sumit@example.com
</div>

</div>

</div>

</td>


<td>
CE2026-025
</td>


<td>
Computer Engineering
</td>


<td>
3rd Year
</td>


<td class="complaint-count">
7
</td>


<td>

<span class="badge-custom badge-green">
Active
</span>

</td>


<td>

<button
class="view-btn"
onclick="viewStudent(
'Sumit Joge',
'CE2026-025',
'Computer Engineering',
'3rd Year',
'sumit@example.com',
'9876543210',
'7'
)">

<i class="bi bi-eye"></i>

</button>

</td>

</tr>



<tr
data-department="Information Technology"
data-year="2nd Year">


<td>

<div class="student-cell">

<div class="student-avatar">
AR
</div>

<div>

<div class="student-name">
Aarav Raj
</div>

<div class="student-email">
aarav@example.com
</div>

</div>

</div>

</td>


<td>
IT2026-041
</td>


<td>
Information Technology
</td>


<td>
2nd Year
</td>


<td class="complaint-count">
4
</td>


<td>

<span class="badge-custom badge-green">
Active
</span>

</td>


<td>

<button
class="view-btn"
onclick="viewStudent(
'Aarav Raj',
'IT2026-041',
'Information Technology',
'2nd Year',
'aarav@example.com',
'9876543211',
'4'
)">

<i class="bi bi-eye"></i>

</button>

</td>

</tr>



<tr
data-department="Mechanical Engineering"
data-year="3rd Year">


<td>

<div class="student-cell">

<div class="student-avatar">
VK
</div>

<div>

<div class="student-name">
Vivek Kumar
</div>

<div class="student-email">
vivek@example.com
</div>

</div>

</div>

</td>


<td>
ME2026-018
</td>


<td>
Mechanical Engineering
</td>


<td>
3rd Year
</td>


<td class="complaint-count">
2
</td>


<td>

<span class="badge-custom badge-green">
Active
</span>

</td>


<td>

<button
class="view-btn"
onclick="viewStudent(
'Vivek Kumar',
'ME2026-018',
'Mechanical Engineering',
'3rd Year',
'vivek@example.com',
'9876543212',
'2'
)">

<i class="bi bi-eye"></i>

</button>

</td>

</tr>



<tr
data-department="Civil Engineering"
data-year="1st Year">


<td>

<div class="student-cell">

<div class="student-avatar">
NP
</div>

<div>

<div class="student-name">
Neha Patil
</div>

<div class="student-email">
neha@example.com
</div>

</div>

</div>

</td>


<td>
CV2026-009
</td>


<td>
Civil Engineering
</td>


<td>
1st Year
</td>


<td class="complaint-count">
1
</td>


<td>

<span class="badge-custom badge-green">
Active
</span>

</td>


<td>

<button
class="view-btn"
onclick="viewStudent(
'Neha Patil',
'CV2026-009',
'Civil Engineering',
'1st Year',
'neha@example.com',
'9876543213',
'1'
)">

<i class="bi bi-eye"></i>

</button>

</td>

</tr>



<tr
data-department="Electrical Engineering"
data-year="2nd Year">


<td>

<div class="student-cell">

<div class="student-avatar">
RS
</div>

<div>

<div class="student-name">
Rohan Sharma
</div>

<div class="student-email">
rohan@example.com
</div>

</div>

</div>

</td>


<td>
EE2026-033
</td>


<td>
Electrical Engineering
</td>


<td>
2nd Year
</td>


<td class="complaint-count">
5
</td>


<td>

<span class="badge-custom badge-green">
Active
</span>

</td>


<td>

<button
class="view-btn"
onclick="viewStudent(
'Rohan Sharma',
'EE2026-033',
'Electrical Engineering',
'2nd Year',
'rohan@example.com',
'9876543214',
'5'
)">

<i class="bi bi-eye"></i>

</button>

</td>

</tr>


</tbody>

</table>

</div>



<!-- PAGINATION -->

<div class="pagination-area">

<div class="pagination-info">

Showing 1–5 of 486 students

</div>


<div class="pagination">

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



<!-- =========================
     STUDENT DETAILS MODAL
========================= -->

<div
class="modal fade"
id="studentModal"
tabindex="-1">

<div class="modal-dialog modal-dialog-centered">

<div class="modal-content">


<div class="modal-header">

<h5 class="modal-title">
Student Details
</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>


<div class="modal-body">


<div
class="text-center mb-3">

<div
id="modalAvatar"
class="student-avatar mx-auto mb-2"
style="
width:55px;
height:55px;
font-size:12px;
">

SJ

</div>

<strong
id="modalName"
style="
font-size:13px;
">

Student Name

</strong>

</div>


<div class="detail-row">

<span class="detail-label">
Student ID
</span>

<span
id="modalId"
class="detail-value">

-

</span>

</div>


<div class="detail-row">

<span class="detail-label">
Department
</span>

<span
id="modalDepartment"
class="detail-value">

-

</span>

</div>


<div class="detail-row">

<span class="detail-label">
Academic Year
</span>

<span
id="modalYear"
class="detail-value">

-

</span>

</div>


<div class="detail-row">

<span class="detail-label">
Email
</span>

<span
id="modalEmail"
class="detail-value">

-

</span>

</div>


<div class="detail-row">

<span class="detail-label">
Mobile
</span>

<span
id="modalMobile"
class="detail-value">

-

</span>

</div>


<div class="detail-row">

<span class="detail-label">
Total Complaints
</span>

<span
id="modalComplaints"
class="detail-value">

-

</span>

</div>


</div>


<div class="modal-footer">

<button
type="button"
class="btn btn-light btn-sm"
data-bs-dismiss="modal">

Close

</button>

</div>


</div>

</div>

</div>



<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<script>

/* =========================
   SEARCH + FILTER
========================= */

function filterStudents() {

    const search =
        document
        .getElementById("searchInput")
        .value
        .toLowerCase();

    const department =
        document
        .getElementById("departmentFilter")
        .value;

    const year =
        document
        .getElementById("yearFilter")
        .value;

    const rows =
        document
        .querySelectorAll("#studentTable tr");


    rows.forEach(function(row) {

        const text =
            row.innerText.toLowerCase();

        const rowDepartment =
            row.dataset.department;

        const rowYear =
            row.dataset.year;


        const searchMatch =
            text.includes(search);

        const departmentMatch =
            department === ""
            || rowDepartment === department;

        const yearMatch =
            year === ""
            || rowYear === year;


        if (
            searchMatch
            &&
            departmentMatch
            &&
            yearMatch
        ) {

            row.style.display = "";

        } else {

            row.style.display = "none";

        }

    });

}


/* =========================
   STUDENT DETAILS
========================= */

function viewStudent(
    name,
    id,
    department,
    year,
    email,
    mobile,
    complaints
) {


    document
    .getElementById("modalName")
    .innerText = name;


    document
    .getElementById("modalAvatar")
    .innerText =
        name
        .split(" ")
        .map(n => n[0])
        .join("")
        .substring(0,2);


    document
    .getElementById("modalId")
    .innerText = id;


    document
    .getElementById("modalDepartment")
    .innerText = department;


    document
    .getElementById("modalYear")
    .innerText = year;


    document
    .getElementById("modalEmail")
    .innerText = email;


    document
    .getElementById("modalMobile")
    .innerText = mobile;


    document
    .getElementById("modalComplaints")
    .innerText = complaints;


    const modal =
        new bootstrap.Modal(
            document.getElementById(
                "studentModal"
            )
        );


    modal.show();

}

</script>


</body>

</html>