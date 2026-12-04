<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Settings | CampusCare</title>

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

    max-width: 1200px;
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


/* =========================
   SETTINGS GRID
========================= */

.settings-grid {

    display: grid;

    grid-template-columns:
        220px 1fr;

    gap: 20px;

    align-items: start;
}


/* SETTINGS NAV */

.settings-nav {

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 13px;

    padding: 10px;
}

.settings-nav-item {

    width: 100%;

    display: flex;

    align-items: center;

    gap: 10px;

    padding: 11px 12px;

    margin-bottom: 3px;

    border: none;

    border-radius: 8px;

    background: transparent;

    color: #64748b;

    text-align: left;

    font-size: 9px;

    font-weight: 700;

    cursor: pointer;
}

.settings-nav-item i {

    font-size: 14px;
}

.settings-nav-item:hover {

    background: #f8fafc;

    color: #4f46e5;
}

.settings-nav-item.active {

    background: #eef2ff;

    color: #4f46e5;
}


/* SETTINGS CONTENT */

.settings-content {

    min-width: 0;
}

.settings-section {

    display: none;
}

.settings-section.active {

    display: block;
}


/* CARD */

.settings-card {

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 13px;

    padding: 22px;

    margin-bottom: 18px;
}

.section-header {

    padding-bottom: 16px;

    margin-bottom: 20px;

    border-bottom: 1px solid #f1f5f9;
}

.section-header h5 {

    margin: 0;

    font-size: 13px;

    font-weight: 800;
}

.section-header p {

    margin: 5px 0 0;

    color: #94a3b8;

    font-size: 8px;
}


/* PROFILE */

.profile-header {

    display: flex;

    align-items: center;

    gap: 15px;

    margin-bottom: 22px;
}

.large-avatar {

    width: 62px;
    height: 62px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #eef2ff;

    color: #4f46e5;

    font-size: 16px;

    font-weight: 800;
}

.profile-header h6 {

    margin: 0;

    font-size: 12px;

    font-weight: 800;
}

.profile-header span {

    display: block;

    margin-top: 4px;

    color: #94a3b8;

    font-size: 8px;
}


/* FORM */

.form-row {

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 15px;

    margin-bottom: 15px;
}

.form-group label {

    display: block;

    margin-bottom: 7px;

    color: #64748b;

    font-size: 8px;

    font-weight: 700;
}

.form-control-custom {

    width: 100%;

    height: 38px;

    padding: 0 11px;

    border: 1px solid #e2e8f0;

    border-radius: 8px;

    outline: none;

    color: #334155;

    font-size: 9px;
}

.form-control-custom:focus {

    border-color: #818cf8;

    box-shadow:
        0 0 0 3px rgba(99,102,241,.08);
}

textarea.form-control-custom {

    height: 75px;

    padding-top: 10px;

    resize: none;
}


/* BUTTON */

.save-btn {

    height: 37px;

    padding: 0 15px;

    border: none;

    border-radius: 8px;

    background: #4f46e5;

    color: white;

    font-size: 9px;

    font-weight: 700;

    cursor: pointer;
}

.save-btn:hover {

    background: #4338ca;
}


/* PASSWORD */

.password-wrapper {

    position: relative;
}

.password-wrapper input {

    padding-right: 38px;
}

.password-toggle {

    position: absolute;

    right: 10px;

    top: 10px;

    border: none;

    background: none;

    color: #94a3b8;

    cursor: pointer;
}


/* STATUS */

.status-list {

    border: 1px solid #edf0f5;

    border-radius: 10px;

    overflow: hidden;
}

.status-item {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 13px 15px;

    border-bottom: 1px solid #f1f5f9;
}

.status-item:last-child {

    border-bottom: none;
}

.status-info {

    display: flex;

    align-items: center;

    gap: 10px;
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

.status-description {

    margin-top: 3px;

    color: #94a3b8;

    font-size: 7px;
}


/* TOGGLE */

.switch {

    position: relative;

    width: 38px;
    height: 21px;

    display: inline-block;
}

.switch input {

    display: none;
}

.slider {

    position: absolute;

    inset: 0;

    background: #cbd5e1;

    border-radius: 20px;

    cursor: pointer;

    transition: .2s;
}

.slider:before {

    content: "";

    position: absolute;

    width: 15px;
    height: 15px;

    left: 3px;
    top: 3px;

    background: white;

    border-radius: 50%;

    transition: .2s;
}

.switch input:checked + .slider {

    background: #4f46e5;
}

.switch input:checked + .slider:before {

    transform: translateX(17px);
}


/* SYSTEM INFO */

.info-row {

    display: flex;

    justify-content: space-between;

    padding: 12px 0;

    border-bottom: 1px solid #f1f5f9;
}

.info-row:last-child {

    border-bottom: none;
}

.info-label {

    color: #94a3b8;

    font-size: 8px;
}

.info-value {

    font-size: 8px;

    font-weight: 700;
}


/* DANGER */

.danger-card {

    border-color: #fee2e2;
}

.danger-title {

    color: #dc2626;

    font-size: 11px;

    font-weight: 800;
}

.danger-text {

    margin: 6px 0 15px;

    color: #94a3b8;

    font-size: 8px;
}

.danger-btn {

    height: 35px;

    padding: 0 13px;

    border: 1px solid #fecaca;

    border-radius: 8px;

    background: #fef2f2;

    color: #dc2626;

    font-size: 8px;

    font-weight: 700;

    cursor: pointer;
}


/* RESPONSIVE */

@media(max-width: 850px) {

    .settings-grid {

        grid-template-columns: 1fr;
    }

    .settings-nav {

        display: flex;

        overflow-x: auto;
    }

    .settings-nav-item {

        min-width: max-content;

        margin-right: 3px;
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

    .form-row {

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


<a href="reports.php" class="menu-item">

<i class="bi bi-bar-chart"></i>

<span>Reports</span>

</a>


<a href="admin_settings.php" class="menu-item active">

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
Settings
</h5>

<span>
Manage your account and system preferences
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


<div class="page-heading">

<h2>
Settings
</h2>

<p>
Configure CampusCare according to your college requirements.
</p>

</div>



<div class="settings-grid">


<!-- =========================
     SETTINGS NAV
========================= -->

<div class="settings-nav">


<button
class="settings-nav-item active"
onclick="showSection('profile',this)">

<i class="bi bi-person"></i>

Profile

</button>


<button
class="settings-nav-item"
onclick="showSection('password',this)">

<i class="bi bi-lock"></i>

Password

</button>


<button
class="settings-nav-item"
onclick="showSection('complaints',this)">

<i class="bi bi-file-earmark-text"></i>

Complaint Settings

</button>


<button
class="settings-nav-item"
onclick="showSection('notifications',this)">

<i class="bi bi-bell"></i>

Notifications

</button>


<button
class="settings-nav-item"
onclick="showSection('system',this)">

<i class="bi bi-info-circle"></i>

System Info

</button>


</div>



<!-- =========================
     SETTINGS CONTENT
========================= -->

<div class="settings-content">



<!-- PROFILE -->

<section
id="profile"
class="settings-section active">


<div class="settings-card">

<div class="section-header">

<h5>
Admin Profile
</h5>

<p>
Update administrator account information.
</p>

</div>


<div class="profile-header">

<div class="large-avatar">
AD
</div>

<div>

<h6>
Admin
</h6>

<span>
System Administrator
</span>

</div>

</div>


<div class="form-row">

<div class="form-group">

<label>
FULL NAME
</label>

<input
type="text"
class="form-control-custom"
value="Admin">

</div>


<div class="form-group">

<label>
USERNAME
</label>

<input
type="text"
class="form-control-custom"
value="admin">

</div>

</div>


<div class="form-row">

<div class="form-group">

<label>
EMAIL ADDRESS
</label>

<input
type="email"
class="form-control-custom"
value="admin@campuscare.com">

</div>


<div class="form-group">

<label>
MOBILE NUMBER
</label>

<input
type="text"
class="form-control-custom"
value="9876543210">

</div>

</div>


<button
class="save-btn"
onclick="saveSettings()">

<i class="bi bi-check2"></i>

&nbsp; Save Changes

</button>


</div>

</section>



<!-- PASSWORD -->

<section
id="password"
class="settings-section">


<div class="settings-card">

<div class="section-header">

<h5>
Change Password
</h5>

<p>
Keep your administrator account secure.
</p>

</div>


<div class="form-group mb-3">

<label>
CURRENT PASSWORD
</label>

<div class="password-wrapper">

<input
type="password"
id="currentPassword"
class="form-control-custom"
placeholder="Enter current password">

<button
class="password-toggle"
onclick="togglePassword('currentPassword')">

<i class="bi bi-eye"></i>

</button>

</div>

</div>


<div class="form-group mb-3">

<label>
NEW PASSWORD
</label>

<div class="password-wrapper">

<input
type="password"
id="newPassword"
class="form-control-custom"
placeholder="Enter new password">

<button
class="password-toggle"
onclick="togglePassword('newPassword')">

<i class="bi bi-eye"></i>

</button>

</div>

</div>


<div class="form-group mb-3">

<label>
CONFIRM NEW PASSWORD
</label>

<div class="password-wrapper">

<input
type="password"
id="confirmPassword"
class="form-control-custom"
placeholder="Confirm new password">

<button
class="password-toggle"
onclick="togglePassword('confirmPassword')">

<i class="bi bi-eye"></i>

</button>

</div>

</div>


<button
class="save-btn"
onclick="changePassword()">

<i class="bi bi-shield-check"></i>

&nbsp; Update Password

</button>


</div>

</section>



<!-- COMPLAINT SETTINGS -->

<section
id="complaints"
class="settings-section">


<div class="settings-card">

<div class="section-header">

<h5>
Complaint Status
</h5>

<p>
Enable or disable complaint workflow statuses.
</p>

</div>


<div class="status-list">


<div class="status-item">

<div class="status-info">

<span
class="status-dot"
style="background:#6366f1">
</span>

<div>

<div class="status-name">
Submitted
</div>

<div class="status-description">
New complaint submitted by student
</div>

</div>

</div>

<label class="switch">

<input
type="checkbox"
checked>

<span class="slider"></span>

</label>

</div>



<div class="status-item">

<div class="status-info">

<span
class="status-dot"
style="background:#f59e0b">
</span>

<div>

<div class="status-name">
Under Review
</div>

<div class="status-description">
Complaint is being reviewed by admin
</div>

</div>

</div>

<label class="switch">

<input
type="checkbox"
checked>

<span class="slider"></span>

</label>

</div>



<div class="status-item">

<div class="status-info">

<span
class="status-dot"
style="background:#3b82f6">
</span>

<div>

<div class="status-name">
In Progress
</div>

<div class="status-description">
Department is working on the complaint
</div>

</div>

</div>

<label class="switch">

<input
type="checkbox"
checked>

<span class="slider"></span>

</label>

</div>



<div class="status-item">

<div class="status-info">

<span
class="status-dot"
style="background:#22c55e">
</span>

<div>

<div class="status-name">
Resolved
</div>

<div class="status-description">
Complaint has been successfully resolved
</div>

</div>

</div>

<label class="switch">

<input
type="checkbox"
checked>

<span class="slider"></span>

</label>

</div>



<div class="status-item">

<div class="status-info">

<span
class="status-dot"
style="background:#ef4444">
</span>

<div>

<div class="status-name">
Rejected / Closed
</div>

<div class="status-description">
Complaint rejected or permanently closed
</div>

</div>

</div>

<label class="switch">

<input
type="checkbox"
checked>

<span class="slider"></span>

</label>

</div>


</div>

</div>



<div class="settings-card">

<div class="section-header">

<h5>
Priority Settings
</h5>

<p>
Configure complaint priority levels.
</p>

</div>


<div class="status-list">


<div class="status-item">

<div class="status-info">

<span
class="status-dot"
style="background:#ef4444">
</span>

<div>

<div class="status-name">
High Priority
</div>

<div class="status-description">
Urgent complaints requiring quick attention
</div>

</div>

</div>

<label class="switch">

<input
type="checkbox"
checked>

<span class="slider"></span>

</label>

</div>



<div class="status-item">

<div class="status-info">

<span
class="status-dot"
style="background:#f59e0b">
</span>

<div>

<div class="status-name">
Medium Priority
</div>

<div class="status-description">
Normal complaints requiring attention
</div>

</div>

</div>

<label class="switch">

<input
type="checkbox"
checked>

<span class="slider"></span>

</label>

</div>



<div class="status-item">

<div class="status-info">

<span
class="status-dot"
style="background:#22c55e">
</span>

<div>

<div class="status-name">
Low Priority
</div>

<div class="status-description">
General complaints with low urgency
</div>

</div>

</div>

<label class="switch">

<input
type="checkbox"
checked>

<span class="slider"></span>

</label>

</div>


</div>

</div>

</section>



<!-- NOTIFICATIONS -->

<section
id="notifications"
class="settings-section">


<div class="settings-card">

<div class="section-header">

<h5>
Notification Settings
</h5>

<p>
Choose which system notifications the admin should receive.
</p>

</div>


<div class="status-list">


<div class="status-item">

<div>

<div class="status-name">
New Complaint
</div>

<div class="status-description">
Notify admin when a new complaint is submitted
</div>

</div>

<label class="switch">

<input
type="checkbox"
checked>

<span class="slider"></span>

</label>

</div>



<div class="status-item">

<div>

<div class="status-name">
Complaint Assigned
</div>

<div class="status-description">
Notify when a complaint is assigned to a department
</div>

</div>

<label class="switch">

<input
type="checkbox"
checked>

<span class="slider"></span>

</label>

</div>



<div class="status-item">

<div>

<div class="status-name">
Complaint Resolved
</div>

<div class="status-description">
Notify when a complaint has been resolved
</div>

</div>

<label class="switch">

<input
type="checkbox"
checked>

<span class="slider"></span>

</label>

</div>



<div class="status-item">

<div>

<div class="status-name">
Email Notifications
</div>

<div class="status-description">
Receive important system updates through email
</div>

</div>

<label class="switch">

<input
type="checkbox">

<span class="slider"></span>

</label>

</div>


</div>

</div>

</section>



<!-- SYSTEM INFO -->

<section
id="system"
class="settings-section">


<div class="settings-card">

<div class="section-header">

<h5>
System Information
</h5>

<p>
Information about the CampusCare application.
</p>

</div>


<div class="info-row">

<span class="info-label">
Application Name
</span>

<span class="info-value">
CampusCare
</span>

</div>


<div class="info-row">

<span class="info-label">
Project Type
</span>

<span class="info-value">
College Complaint Management System
</span>

</div>


<div class="info-row">

<span class="info-label">
Frontend
</span>

<span class="info-value">
HTML / CSS / JavaScript / Bootstrap
</span>

</div>


<div class="info-row">

<span class="info-label">
Backend
</span>

<span class="info-value">
PHP
</span>

</div>


<div class="info-row">

<span class="info-label">
Database
</span>

<span class="info-value">
MySQL
</span>

</div>


<div class="info-row">

<span class="info-label">
Server
</span>

<span class="info-value">
XAMPP / Apache
</span>

</div>


<div class="info-row">

<span class="info-label">
Version
</span>

<span class="info-value">
1.0.0
</span>

</div>


</div>



<div class="settings-card danger-card">

<div class="danger-title">
Danger Zone
</div>

<div class="danger-text">
Be careful with system-level actions. These options will later be connected to the database.
</div>

<button
class="danger-btn"
onclick="dangerAction()">

<i class="bi bi-exclamation-triangle"></i>

&nbsp; Clear Demo Data

</button>

</div>


</section>


</div>

</div>


</div>

</main>



<script>

/* =========================
   SWITCH SETTINGS SECTIONS
========================= */

function showSection(
    sectionId,
    button
) {

    document
        .querySelectorAll(".settings-section")
        .forEach(function(section) {

            section.classList.remove("active");

        });


    document
        .querySelectorAll(".settings-nav-item")
        .forEach(function(item) {

            item.classList.remove("active");

        });


    document
        .getElementById(sectionId)
        .classList.add("active");


    button.classList.add("active");

}


/* =========================
   SAVE SETTINGS
========================= */

function saveSettings() {

    alert(
        "Profile updated successfully!"
    );

}


/* =========================
   PASSWORD TOGGLE
========================= */

function togglePassword(id) {

    const input =
        document.getElementById(id);

    if(input.type === "password") {

        input.type = "text";

    } else {

        input.type = "password";

    }

}


/* =========================
   CHANGE PASSWORD
========================= */

function changePassword() {

    const newPassword =
        document.getElementById(
            "newPassword"
        ).value;

    const confirmPassword =
        document.getElementById(
            "confirmPassword"
        ).value;


    if(newPassword === "") {

        alert(
            "Please enter a new password."
        );

        return;

    }


    if(newPassword !== confirmPassword) {

        alert(
            "New password and confirm password do not match."
        );

        return;

    }


    alert(
        "Password updated successfully!"
    );

}


/* =========================
   DANGER ACTION
========================= */

function dangerAction() {

    const confirmAction =
        confirm(
            "Are you sure you want to clear demo data?"
        );


    if(confirmAction) {

        alert(
            "Demo data clearing will be connected with MySQL later."
        );

    }

}

</script>


</body>

</html>