<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Departments | CampusCare</title>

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


/* ADD BUTTON */

.add-btn {

    height: 40px;

    padding: 0 15px;

    border: none;

    border-radius: 9px;

    background: #4f46e5;

    color: white;

    font-size: 9px;

    font-weight: 700;

    display: inline-flex;

    align-items: center;

    gap: 7px;

    cursor: pointer;
}

.add-btn:hover {

    background: #4338ca;
}


/* SUMMARY */

.summary-grid {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 15px;

    margin-bottom: 22px;
}

.summary-card {

    display: flex;

    align-items: center;

    gap: 13px;

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 13px;

    padding: 17px 18px;
}

.summary-icon {

    width: 40px;
    height: 40px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 10px;

    background: #eef2ff;

    color: #4f46e5;

    font-size: 17px;
}

.summary-label {

    color: #94a3b8;

    font-size: 8px;

    font-weight: 700;
}

.summary-number {

    margin-top: 4px;

    font-size: 20px;

    font-weight: 800;
}


/* DEPARTMENT GRID */

.department-grid {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 16px;
}


/* DEPARTMENT CARD */

.department-card {

    position: relative;

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 14px;

    padding: 20px;

    transition: .2s;
}

.department-card:hover {

    transform: translateY(-2px);

    border-color: #c7d2fe;

    box-shadow:
        0 8px 25px rgba(15,23,42,.06);
}

.department-top {

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    margin-bottom: 18px;
}

.department-icon {

    width: 44px;
    height: 44px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 11px;

    background: #eef2ff;

    color: #4f46e5;

    font-size: 18px;
}

.menu-button {

    width: 30px;
    height: 30px;

    border: none;

    background: transparent;

    border-radius: 7px;

    color: #94a3b8;

    cursor: pointer;
}

.menu-button:hover {

    background: #f1f5f9;

    color: #475569;
}

.department-name {

    margin-bottom: 5px;

    font-size: 13px;

    font-weight: 800;
}

.department-code {

    color: #94a3b8;

    font-size: 8px;

    font-weight: 600;
}

.department-stats {

    display: grid;

    grid-template-columns:
        repeat(2, 1fr);

    gap: 8px;

    margin-top: 18px;
}

.stat-box {

    padding: 10px;

    border-radius: 8px;

    background: #f8fafc;
}

.stat-label {

    color: #94a3b8;

    font-size: 7px;

    font-weight: 700;
}

.stat-number {

    margin-top: 4px;

    font-size: 12px;

    font-weight: 800;
}


/* STATUS */

.status-active {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    margin-top: 16px;

    color: #16a34a;

    font-size: 7px;

    font-weight: 700;
}

.status-dot {

    width: 6px;
    height: 6px;

    border-radius: 50%;

    background: #22c55e;
}


/* MODAL */

.modal-content {

    border: none;

    border-radius: 15px;

    overflow: hidden;
}

.modal-header {

    border-bottom: 1px solid #f1f5f9;

    padding: 20px 22px;
}

.modal-title {

    font-size: 14px;

    font-weight: 800;
}

.modal-body {

    padding: 22px;
}

.modal-footer {

    border-top: 1px solid #f1f5f9;

    padding: 15px 22px;
}

.form-label {

    margin-bottom: 7px;

    font-size: 8px;

    font-weight: 700;

    color: #475569;
}

.form-control {

    height: 40px;

    border: 1px solid #e2e8f0;

    border-radius: 8px;

    font-size: 9px;
}

.form-control:focus {

    border-color: #818cf8;

    box-shadow:
        0 0 0 3px rgba(99,102,241,.08);
}

.save-btn {

    height: 38px;

    padding: 0 16px;

    border: none;

    border-radius: 8px;

    background: #4f46e5;

    color: white;

    font-size: 9px;

    font-weight: 700;
}


/* RESPONSIVE */

@media(max-width: 1100px) {

    .department-grid {

        grid-template-columns:
            repeat(2, 1fr);
    }

}

@media(max-width: 850px) {

    .summary-grid {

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

    .department-grid {

        grid-template-columns: 1fr;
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


<a href="admin.php" class="menu-item">

<i class="bi bi-grid-1x2-fill"></i>

<span>Dashboard</span>

</a>


<a href="complaints_details.php" class="menu-item">

<i class="bi bi-file-earmark-text"></i>

<span>Complaints</span>

</a>


<a href="departments.php" class="menu-item active">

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
Departments
</h5>

<span>
Manage college departments and complaint assignments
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


<!-- PAGE HEADING -->

<div class="page-heading">

<div>

<h2>
Departments
</h2>

<p>
Manage departments responsible for handling student complaints.
</p>

</div>


<button
class="add-btn"
data-bs-toggle="modal"
data-bs-target="#addDepartmentModal">

<i class="bi bi-plus-lg"></i>

Add Department

</button>

</div>



<!-- SUMMARY -->

<div class="summary-grid">


<div class="summary-card">

<div class="summary-icon">
<i class="bi bi-diagram-3"></i>
</div>

<div>

<div class="summary-label">
TOTAL DEPARTMENTS
</div>

<div class="summary-number">
6
</div>

</div>

</div>


<div class="summary-card">

<div class="summary-icon">
<i class="bi bi-people"></i>
</div>

<div>

<div class="summary-label">
TOTAL STAFF
</div>

<div class="summary-number">
24
</div>

</div>

</div>


<div class="summary-card">

<div class="summary-icon">
<i class="bi bi-file-earmark-text"></i>
</div>

<div>

<div class="summary-label">
ACTIVE COMPLAINTS
</div>

<div class="summary-number">
79
</div>

</div>

</div>


</div>



<!-- DEPARTMENT CARDS -->

<div class="department-grid">


<!-- COMPUTER -->

<div class="department-card">

<div class="department-top">

<div class="department-icon">

<i class="bi bi-pc-display"></i>

</div>


<button
class="menu-button"
onclick="editDepartment('Computer Engineering')">

<i class="bi bi-three-dots-vertical"></i>

</button>

</div>


<div class="department-name">
Computer Engineering
</div>

<div class="department-code">
CE • Department
</div>


<div class="department-stats">

<div class="stat-box">

<div class="stat-label">
STAFF
</div>

<div class="stat-number">
6
</div>

</div>


<div class="stat-box">

<div class="stat-label">
COMPLAINTS
</div>

<div class="stat-number">
18
</div>

</div>

</div>


<div class="status-active">

<span class="status-dot"></span>

Active

</div>

</div>



<!-- IT -->

<div class="department-card">

<div class="department-top">

<div class="department-icon">

<i class="bi bi-code-slash"></i>

</div>


<button
class="menu-button"
onclick="editDepartment('Information Technology')">

<i class="bi bi-three-dots-vertical"></i>

</button>

</div>


<div class="department-name">
Information Technology
</div>

<div class="department-code">
IT • Department
</div>


<div class="department-stats">

<div class="stat-box">

<div class="stat-label">
STAFF
</div>

<div class="stat-number">
5
</div>

</div>


<div class="stat-box">

<div class="stat-label">
COMPLAINTS
</div>

<div class="stat-number">
21
</div>

</div>

</div>


<div class="status-active">

<span class="status-dot"></span>

Active

</div>

</div>



<!-- MECHANICAL -->

<div class="department-card">

<div class="department-top">

<div class="department-icon">

<i class="bi bi-gear"></i>

</div>


<button
class="menu-button"
onclick="editDepartment('Mechanical Engineering')">

<i class="bi bi-three-dots-vertical"></i>

</button>

</div>


<div class="department-name">
Mechanical Engineering
</div>

<div class="department-code">
ME • Department
</div>


<div class="department-stats">

<div class="stat-box">

<div class="stat-label">
STAFF
</div>

<div class="stat-number">
4
</div>

</div>


<div class="stat-box">

<div class="stat-label">
COMPLAINTS
</div>

<div class="stat-number">
12
</div>

</div>

</div>


<div class="status-active">

<span class="status-dot"></span>

Active

</div>

</div>



<!-- CIVIL -->

<div class="department-card">

<div class="department-top">

<div class="department-icon">

<i class="bi bi-building"></i>

</div>


<button
class="menu-button"
onclick="editDepartment('Civil Engineering')">

<i class="bi bi-three-dots-vertical"></i>

</button>

</div>


<div class="department-name">
Civil Engineering
</div>

<div class="department-code">
CV • Department
</div>


<div class="department-stats">

<div class="stat-box">

<div class="stat-label">
STAFF
</div>

<div class="stat-number">
3
</div>

</div>


<div class="stat-box">

<div class="stat-label">
COMPLAINTS
</div>

<div class="stat-number">
9
</div>

</div>

</div>


<div class="status-active">

<span class="status-dot"></span>

Active

</div>

</div>



<!-- ELECTRICAL -->

<div class="department-card">

<div class="department-top">

<div class="department-icon">

<i class="bi bi-lightning-charge"></i>

</div>


<button
class="menu-button"
onclick="editDepartment('Electrical Engineering')">

<i class="bi bi-three-dots-vertical"></i>

</button>

</div>


<div class="department-name">
Electrical Engineering
</div>

<div class="department-code">
EE • Department
</div>


<div class="department-stats">

<div class="stat-box">

<div class="stat-label">
STAFF
</div>

<div class="stat-number">
3
</div>

</div>


<div class="stat-box">

<div class="stat-label">
COMPLAINTS
</div>

<div class="stat-number">
11
</div>

</div>

</div>


<div class="status-active">

<span class="status-dot"></span>

Active

</div>

</div>



<!-- MAINTENANCE -->

<div class="department-card">

<div class="department-top">

<div class="department-icon">

<i class="bi bi-tools"></i>

</div>


<button
class="menu-button"
onclick="editDepartment('Maintenance')">

<i class="bi bi-three-dots-vertical"></i>

</button>

</div>


<div class="department-name">
Maintenance
</div>

<div class="department-code">
MNT • Service
</div>


<div class="department-stats">

<div class="stat-box">

<div class="stat-label">
STAFF
</div>

<div class="stat-number">
3
</div>

</div>


<div class="stat-box">

<div class="stat-label">
COMPLAINTS
</div>

<div class="stat-number">
8
</div>

</div>

</div>


<div class="status-active">

<span class="status-dot"></span>

Active

</div>

</div>


</div>


</div>

</main>



<!-- ==============================
     ADD DEPARTMENT MODAL
============================== -->

<div
class="modal fade"
id="addDepartmentModal"
tabindex="-1">

<div class="modal-dialog modal-dialog-centered">

<div class="modal-content">


<div class="modal-header">

<h5 class="modal-title">
Add New Department
</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>


<form id="departmentForm">


<div class="modal-body">


<label class="form-label">
Department Name
</label>

<input
type="text"
id="departmentName"
class="form-control mb-3"
placeholder="e.g. Electronics Engineering"
required>


<label class="form-label">
Department Code
</label>

<input
type="text"
id="departmentCode"
class="form-control"
placeholder="e.g. EN"
required>


</div>


<div class="modal-footer">

<button
type="button"
class="btn btn-light btn-sm"
data-bs-dismiss="modal">

Cancel

</button>


<button
type="submit"
class="save-btn">

Save Department

</button>

</div>


</form>

</div>

</div>

</div>



<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<script>

/* ADD DEPARTMENT */

document
.getElementById("departmentForm")
.addEventListener(
    "submit",
    function(e) {

        e.preventDefault();

        const name =
            document.getElementById(
                "departmentName"
            ).value;

        const code =
            document.getElementById(
                "departmentCode"
            ).value;

        alert(
            "Department added successfully!\n\n"
            + name
            + " (" + code + ")"
        );

        document
        .getElementById("departmentForm")
        .reset();

        const modal =
            bootstrap.Modal.getInstance(
                document.getElementById(
                    "addDepartmentModal"
                )
            );

        modal.hide();

    }
);


/* EDIT DEPARTMENT */

function editDepartment(name) {

    alert(
        "Edit Department\n\n"
        + name
        + "\n\n"
        + "Edit/Delete functionality will be connected to MySQL later."
    );

}

</script>


</body>

</html>