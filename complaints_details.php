<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Complaint Details | CampusCare</title>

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


/* ==============================
   SIDEBAR
============================== */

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


/* ==============================
   MAIN
============================== */

.main {

    margin-left: 250px;

    min-height: 100vh;
}


/* ==============================
   TOPBAR
============================== */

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


/* ==============================
   CONTENT
============================== */

.content {

    padding: 30px 35px;
}


/* BACK BUTTON */

.back-btn {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    margin-bottom: 20px;

    color: #64748b;

    font-size: 10px;

    font-weight: 700;
}

.back-btn:hover {
    color: #4f46e5;
}


/* HEADER */

.complaint-header {

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    margin-bottom: 22px;
}

.complaint-header h2 {

    margin: 0;

    font-size: 23px;

    font-weight: 800;
}

.complaint-id {

    margin-top: 6px;

    color: #4f46e5;

    font-size: 10px;

    font-weight: 700;
}

.header-actions {

    display: flex;

    gap: 8px;
}

.btn-light-custom {

    height: 38px;

    padding: 0 14px;

    display: inline-flex;

    align-items: center;

    gap: 7px;

    border: 1px solid #e2e8f0;

    border-radius: 9px;

    background: white;

    color: #475569;

    font-size: 9px;

    font-weight: 700;
}

.btn-light-custom:hover {

    border-color: #c7d2fe;

    color: #4f46e5;
}


/* GRID */

.details-grid {

    display: grid;

    grid-template-columns: 1.55fr .8fr;

    gap: 20px;
}


/* CARD */

.card-box {

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 15px;

    padding: 23px;

    margin-bottom: 20px;
}

.card-title {

    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 20px;

    padding-bottom: 15px;

    border-bottom: 1px solid #f1f5f9;
}

.card-title h5 {

    margin: 0;

    font-size: 12px;

    font-weight: 800;
}


/* STUDENT */

.student-box {

    display: flex;

    align-items: center;

    gap: 13px;
}

.student-avatar {

    width: 45px;
    height: 45px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #eef2ff;

    color: #4f46e5;

    font-size: 12px;

    font-weight: 800;
}

.student-name {

    font-size: 11px;

    font-weight: 800;
}

.student-details {

    margin-top: 4px;

    color: #94a3b8;

    font-size: 8px;
}


/* COMPLAINT */

.complaint-subject {

    margin-bottom: 18px;

    font-size: 16px;

    font-weight: 800;
}

.complaint-description {

    color: #64748b;

    font-size: 10px;

    line-height: 1.8;
}


/* INFO GRID */

.info-grid {

    display: grid;

    grid-template-columns:
        repeat(2, 1fr);

    gap: 15px;

    margin-top: 22px;
}

.info-item {

    padding: 13px;

    border-radius: 9px;

    background: #f8fafc;
}

.info-label {

    color: #94a3b8;

    font-size: 7px;

    font-weight: 700;

    text-transform: uppercase;
}

.info-value {

    margin-top: 5px;

    font-size: 10px;

    font-weight: 700;
}


/* PRIORITY */

.priority {

    display: inline-flex;

    padding: 5px 10px;

    border-radius: 20px;

    font-size: 7px;

    font-weight: 700;
}

.priority-high {

    background: #fee2e2;

    color: #dc2626;
}


/* IMAGE */

.complaint-image {

    width: 100%;

    height: 210px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 10px;

    background:
        linear-gradient(
            135deg,
            #eef2ff,
            #f8fafc
        );

    color: #64748b;

    font-size: 10px;
}

.complaint-image i {

    display: block;

    margin-bottom: 7px;

    font-size: 30px;

    color: #818cf8;
}


/* STATUS */

.current-status {

    display: flex;

    align-items: center;

    gap: 10px;

    padding: 12px;

    border-radius: 9px;

    background: #dbeafe;

    color: #2563eb;

    font-size: 9px;

    font-weight: 700;
}

.status-dot {

    width: 8px;
    height: 8px;

    border-radius: 50%;

    background: #3b82f6;
}


/* FORM */

.form-label {

    display: block;

    margin-bottom: 7px;

    color: #475569;

    font-size: 8px;

    font-weight: 700;
}

.form-control,
.form-select {

    height: 40px;

    border: 1px solid #e2e8f0;

    border-radius: 8px;

    font-size: 9px;
}

.form-control:focus,
.form-select:focus {

    border-color: #818cf8;

    box-shadow:
        0 0 0 3px rgba(99,102,241,.08);
}


/* UPDATE BUTTON */

.update-btn {

    width: 100%;

    height: 42px;

    margin-top: 15px;

    border: none;

    border-radius: 9px;

    background: #4f46e5;

    color: white;

    font-size: 9px;

    font-weight: 700;
}

.update-btn:hover {

    background: #4338ca;
}


/* TIMELINE */

.timeline {

    position: relative;

    padding-left: 24px;
}

.timeline::before {

    content: "";

    position: absolute;

    left: 6px;

    top: 4px;

    bottom: 4px;

    width: 1px;

    background: #e2e8f0;
}

.timeline-item {

    position: relative;

    margin-bottom: 20px;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-dot {

    position: absolute;

    left: -22px;

    top: 2px;

    width: 13px;
    height: 13px;

    border-radius: 50%;

    background: white;

    border: 3px solid #4f46e5;
}

.timeline-item.done .timeline-dot {

    background: #4f46e5;
}

.timeline-title {

    font-size: 9px;

    font-weight: 800;
}

.timeline-time {

    margin-top: 3px;

    color: #94a3b8;

    font-size: 7px;
}

.timeline-note {

    margin-top: 5px;

    color: #64748b;

    font-size: 8px;

    line-height: 1.5;
}


/* RESPONSIVE */

@media(max-width: 1000px) {

    .details-grid {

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

        padding: 20px 15px;
    }

    .complaint-header {

        flex-direction: column;

        gap: 15px;
    }

    .info-grid {

        grid-template-columns: 1fr;
    }

}

</style>

</head>


<body>


<!-- ==============================
     SIDEBAR
============================== -->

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



<!-- ==============================
     MAIN
============================== -->

<main class="main">


<!-- TOPBAR -->

<header class="topbar">

<div class="page-title">

<h5>
Complaint Details
</h5>

<span>
Review and manage complaint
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


<a
href="manage_complaints.php"
class="back-btn">

<i class="bi bi-arrow-left"></i>

Back to Complaints

</a>



<!-- HEADER -->

<div class="complaint-header">


<div>

<h2>
Projector Not Working
</h2>

<div class="complaint-id">
Complaint ID: CMP1025
</div>

</div>


<div class="header-actions">

<button
class="btn-light-custom"
onclick="printComplaint()">

<i class="bi bi-printer"></i>

Print

</button>

</div>


</div>



<!-- DETAILS GRID -->

<div class="details-grid">


<!-- ==========================
     LEFT COLUMN
=========================== -->

<div>


<!-- STUDENT -->

<div class="card-box">


<div class="card-title">

<h5>
Student Information
</h5>

</div>


<div class="student-box">


<div class="student-avatar">
SJ
</div>


<div>

<div class="student-name">
Sumit Joge
</div>

<div class="student-details">
CE2026-025 • Computer Engineering • 3rd Year
</div>

<div class="student-details">
sumit@example.com • 9876543210
</div>

</div>


</div>

</div>



<!-- COMPLAINT -->

<div class="card-box">


<div class="card-title">

<h5>
Complaint Information
</h5>

</div>


<div class="complaint-subject">
Classroom Projector is Not Working
</div>


<div class="complaint-description">

The projector installed in Computer Engineering
classroom CE-302 is not working. The projector
turns on but no display is visible on the screen.
This is affecting regular lectures and presentations.

</div>


<div class="info-grid">


<div class="info-item">

<div class="info-label">
Department
</div>

<div class="info-value">
IT Department
</div>

</div>


<div class="info-item">

<div class="info-label">
Location
</div>

<div class="info-value">
Classroom CE-302
</div>

</div>


<div class="info-item">

<div class="info-label">
Priority
</div>

<div class="info-value">

<span class="priority priority-high">
High
</span>

</div>

</div>


<div class="info-item">

<div class="info-label">
Submitted On
</div>

<div class="info-value">
22 Aug 2026
</div>

</div>


</div>

</div>



<!-- ATTACHMENT -->

<div class="card-box">


<div class="card-title">

<h5>
Attachment
</h5>

<span
style="
font-size:8px;
color:#94a3b8;
">

projector_issue.jpg

</span>

</div>


<div class="complaint-image">

<div class="text-center">

<i class="bi bi-image"></i>

<br>

Complaint image preview

</div>

</div>

</div>



<!-- TIMELINE -->

<div class="card-box">


<div class="card-title">

<h5>
Complaint Timeline
</h5>

</div>


<div class="timeline">


<div class="timeline-item done">

<div class="timeline-dot"></div>

<div class="timeline-title">
Complaint Submitted
</div>

<div class="timeline-time">
22 Aug 2026 • 09:15 AM
</div>

</div>


<div class="timeline-item done">

<div class="timeline-dot"></div>

<div class="timeline-title">
Under Review
</div>

<div class="timeline-time">
22 Aug 2026 • 09:35 AM
</div>

<div class="timeline-note">
Complaint reviewed by administrator.
</div>

</div>


<div class="timeline-item done">

<div class="timeline-dot"></div>

<div class="timeline-title">
Assigned to IT Department
</div>

<div class="timeline-time">
22 Aug 2026 • 10:05 AM
</div>

<div class="timeline-note">
Assigned for technical inspection.
</div>

</div>


<div class="timeline-item">

<div class="timeline-dot"></div>

<div class="timeline-title">
In Progress
</div>

<div class="timeline-time">
Current Status
</div>

</div>


</div>

</div>


</div>



<!-- ==========================
     RIGHT COLUMN
=========================== -->

<div>


<!-- CURRENT STATUS -->

<div class="card-box">


<div class="card-title">

<h5>
Current Status
</h5>

</div>


<div class="current-status">

<span class="status-dot"></span>

In Progress

</div>

</div>



<!-- ASSIGN -->

<div class="card-box">


<div class="card-title">

<h5>
Manage Complaint
</h5>

</div>


<form id="updateForm">


<label class="form-label">
Assign Department
</label>

<select
class="form-select mb-3"
id="department">

<option>
IT Department
</option>

<option>
Maintenance
</option>

<option>
Electrical
</option>

<option>
Administration
</option>

<option>
Library
</option>

</select>


<label class="form-label">
Assign Staff
</label>

<select
class="form-select mb-3"
id="staff">

<option>
Select Staff
</option>

<option>
Rahul — IT Technician
</option>

<option>
Amit — IT Technician
</option>

<option>
Vijay — System Administrator
</option>

</select>


<label class="form-label">
Update Status
</label>

<select
class="form-select"
id="status">

<option>
Under Review
</option>

<option>
Assigned
</option>

<option selected>
In Progress
</option>

<option>
Resolved
</option>

<option>
Rejected / Closed
</option>

</select>


<label class="form-label mt-3">
Admin Note
</label>

<textarea
class="form-control"
rows="4"
placeholder="Write a note about this update..."></textarea>


<button
type="submit"
class="update-btn">

<i class="bi bi-check2-circle me-1"></i>

Update Complaint

</button>


</form>

</div>



<!-- QUICK INFO -->

<div class="card-box">


<div class="card-title">

<h5>
Complaint Summary
</h5>

</div>


<div
class="d-flex justify-content-between mb-3">

<span
style="
font-size:9px;
color:#94a3b8;
">

Days Open

</span>

<strong
style="font-size:10px;">

0 Days

</strong>

</div>


<div
class="d-flex justify-content-between mb-3">

<span
style="
font-size:9px;
color:#94a3b8;
">

Assigned Staff

</span>

<strong
style="font-size:10px;">

Rahul

</strong>

</div>


<div
class="d-flex justify-content-between">

<span
style="
font-size:9px;
color:#94a3b8;
">

Last Updated

</span>

<strong
style="font-size:10px;">

Today

</strong>

</div>


</div>


</div>


</div>


</div>


</main>



<script>

/* UPDATE COMPLAINT */

document
.getElementById("updateForm")
.addEventListener(
    "submit",
    function(e) {

        e.preventDefault();

        const status =
            document.getElementById("status").value;

        alert(
            "Complaint updated successfully!\n\nNew Status: "
            + status
        );

    }
);


/* PRINT */

function printComplaint() {

    window.print();

}

</script>


</body>

</html>