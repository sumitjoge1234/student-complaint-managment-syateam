<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Submit Complaint | CampusCare</title>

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


/* =====================================
   SIDEBAR
===================================== */

.sidebar {

    width: 250px;
    height: 100vh;

    position: fixed;
    left: 0;
    top: 0;

    background: #fff;

    border-right: 1px solid #edf0f5;

    padding: 25px 18px;

    z-index: 1000;
}


.brand {

    display: flex;
    align-items: center;
    gap: 10px;

    padding: 0 12px;

    margin-bottom: 42px;

    color: #111827;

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

    color: white;

    background: linear-gradient(
        135deg,
        #4f46e5,
        #6366f1
    );
}


.menu-title {

    padding: 0 12px;

    color: #94a3b8;

    font-size: 9px;
    font-weight: 700;

    letter-spacing: 1px;

    margin-bottom: 10px;
}


.menu-item {

    display: flex;
    align-items: center;

    gap: 13px;

    height: 44px;

    padding: 0 13px;

    margin-bottom: 5px;

    border-radius: 10px;

    color: #64748b;

    font-size: 12px;
    font-weight: 600;

    transition: .2s;
}


.menu-item i {
    font-size: 16px;
}


.menu-item:hover {

    background: #f1f3ff;
    color: #4f46e5;
}


.menu-item.active {

    background: #eef2ff;
    color: #4f46e5;
}


.sidebar-bottom {

    position: absolute;

    left: 18px;
    right: 18px;
    bottom: 22px;
}


.logout {
    color: #ef4444;
}


.logout:hover {

    color: #dc2626;

    background: #fef2f2;
}


/* =====================================
   MAIN
===================================== */

.main {

    margin-left: 250px;

    min-height: 100vh;
}


/* =====================================
   TOPBAR
===================================== */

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

    color: #94a3b8;

    font-size: 10px;

    margin-top: 4px;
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

    color: white;

    background: #4f46e5;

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


/* =====================================
   CONTENT
===================================== */

.content {

    padding: 32px 35px;
}


/* =====================================
   PAGE HEADING
===================================== */

.page-heading {

    margin-bottom: 25px;
}


.page-heading h2 {

    margin: 0;

    font-size: 24px;

    font-weight: 800;

    letter-spacing: -.8px;
}


.page-heading p {

    margin-top: 7px;

    color: #94a3b8;

    font-size: 11px;
}


/* =====================================
   FORM CARD
===================================== */

.form-card {

    max-width: 900px;

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 16px;

    padding: 28px;

    box-shadow:
        0 8px 25px rgba(15,23,42,.025);
}


.form-section {

    margin-bottom: 30px;
}


.form-section-title {

    display: flex;
    align-items: center;

    gap: 10px;

    margin-bottom: 20px;
}


.section-number {

    width: 28px;
    height: 28px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 8px;

    background: #eef2ff;

    color: #4f46e5;

    font-size: 10px;
    font-weight: 800;
}


.form-section-title h5 {

    margin: 0;

    font-size: 13px;

    font-weight: 800;
}


.form-label {

    color: #374151;

    font-size: 10px;

    font-weight: 700;

    margin-bottom: 7px;
}


.form-control,
.form-select {

    height: 46px;

    border: 1px solid #e2e8f0;

    border-radius: 10px;

    font-size: 11px;

    color: #334155;

    transition: .2s;
}


.form-control:focus,
.form-select:focus {

    border-color: #818cf8;

    box-shadow:
        0 0 0 4px rgba(99,102,241,.08);
}


textarea.form-control {

    height: 130px;

    resize: vertical;

    padding-top: 13px;
}


.form-text {

    color: #94a3b8;

    font-size: 9px;

    margin-top: 6px;
}


/* =====================================
   PRIORITY
===================================== */

.priority-options {

    display: flex;

    gap: 10px;
}


.priority-option {

    flex: 1;
}


.priority-option input {

    display: none;
}


.priority-label {

    display: flex;
    align-items: center;
    justify-content: center;

    height: 45px;

    border: 1px solid #e2e8f0;

    border-radius: 10px;

    cursor: pointer;

    font-size: 10px;
    font-weight: 700;

    color: #64748b;

    transition: .2s;
}


.priority-option input:checked + .priority-label {

    border-color: #4f46e5;

    background: #eef2ff;

    color: #4f46e5;
}


.priority-low input:checked + .priority-label {

    border-color: #16a34a;

    background: #f0fdf4;

    color: #15803d;
}


.priority-high input:checked + .priority-label {

    border-color: #dc2626;

    background: #fef2f2;

    color: #dc2626;
}


/* =====================================
   FILE UPLOAD
===================================== */

.upload-box {

    border: 1.5px dashed #cbd5e1;

    border-radius: 12px;

    padding: 30px 20px;

    text-align: center;

    cursor: pointer;

    transition: .2s;
}


.upload-box:hover {

    border-color: #818cf8;

    background: #fafaff;
}


.upload-icon {

    width: 42px;
    height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin: auto;

    border-radius: 11px;

    background: #eef2ff;

    color: #4f46e5;

    font-size: 18px;
}


.upload-box strong {

    display: block;

    margin-top: 12px;

    font-size: 11px;
}


.upload-box span {

    display: block;

    margin-top: 5px;

    color: #94a3b8;

    font-size: 9px;
}


#fileInput {

    display: none;
}


.file-name {

    margin-top: 10px;

    color: #4f46e5;

    font-size: 10px;

    font-weight: 600;
}


/* =====================================
   ANONYMOUS OPTION
===================================== */

.anonymous-box {

    display: flex;
    align-items: center;

    gap: 10px;

    padding: 13px 15px;

    background: #f8fafc;

    border-radius: 10px;
}


.anonymous-box input {

    accent-color: #4f46e5;
}


.anonymous-box strong {

    display: block;

    font-size: 10px;
}


.anonymous-box span {

    display: block;

    color: #94a3b8;

    font-size: 8px;

    margin-top: 3px;
}


/* =====================================
   BUTTONS
===================================== */

.form-actions {

    display: flex;

    justify-content: flex-end;

    gap: 10px;

    padding-top: 22px;

    border-top: 1px solid #f1f5f9;
}


.cancel-btn {

    height: 45px;

    padding: 0 22px;

    display: flex;
    align-items: center;

    border: 1px solid #e2e8f0;

    border-radius: 10px;

    background: white;

    color: #64748b;

    font-size: 10px;

    font-weight: 700;
}


.submit-btn {

    height: 45px;

    padding: 0 23px;

    display: flex;
    align-items: center;

    gap: 7px;

    border: none;

    border-radius: 10px;

    color: white;

    background: linear-gradient(
        135deg,
        #4f46e5,
        #4338ca
    );

    font-size: 10px;

    font-weight: 700;

    transition: .2s;
}


.submit-btn:hover {

    transform: translateY(-2px);

    box-shadow:
        0 10px 20px rgba(79,70,229,.2);
}


/* =====================================
   MOBILE
===================================== */

@media(max-width: 991px) {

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

}


@media(max-width: 767px) {

    .content {

        padding: 22px 15px;
    }

    .topbar {

        padding: 0 15px;
    }

    .form-card {

        padding: 20px;
    }

    .priority-options {

        flex-direction: column;
    }

    .form-actions {

        flex-direction: column;
    }

    .cancel-btn,
    .submit-btn {

        justify-content: center;

        width: 100%;
    }

}

</style>

</head>


<body>


<!-- =====================================
     SIDEBAR
===================================== -->

<aside class="sidebar">


    <a href="student_dashboard.php" class="brand">

        <span class="brand-icon">

            <i class="bi bi-mortarboard-fill"></i>

        </span>

        <span>
            CampusCare
        </span>

    </a>


    <div class="menu-title">
        MAIN MENU
    </div>


    <a
        href="student_dashboard.php"
        class="menu-item">

        <i class="bi bi-grid-1x2-fill"></i>

        <span>
            Dashboard
        </span>

    </a>


    <a
        href="submit_complaint.php"
        class="menu-item active">

        <i class="bi bi-plus-circle"></i>

        <span>
            Submit Complaint
        </span>

    </a>


    <a
        href="my_complaints.php"
        class="menu-item">

        <i class="bi bi-file-earmark-text"></i>

        <span>
            My Complaints
        </span>

    </a>


    <a
        href="feedback.php"
        class="menu-item">

        <i class="bi bi-star"></i>

        <span>
            Feedback
        </span>

    </a>


    <div class="menu-title mt-4">
        ACCOUNT
    </div>


    <a
        href="profile.php"
        class="menu-item">

        <i class="bi bi-person"></i>

        <span>
            My Profile
        </span>

    </a>


    <div class="sidebar-bottom">

        <a
            href="login.php"
            class="menu-item logout">

            <i class="bi bi-box-arrow-left"></i>

            <span>
                Logout
            </span>

        </a>

    </div>

</aside>



<!-- =====================================
     MAIN
===================================== -->

<main class="main">


    <!-- TOPBAR -->

    <header class="topbar">


        <div class="page-title">

            <h5>
                Submit Complaint
            </h5>

            <span>
                Report an issue on your campus
            </span>

        </div>


        <div class="top-actions">


            <a href="#" class="notification">

                <i class="bi bi-bell"></i>

                <span class="dot"></span>

            </a>


            <div class="profile">

                <div class="profile-avatar">
                    SJ
                </div>

                <div class="profile-info">

                    <strong>
                        Sumit Joge
                    </strong>

                    <span>
                        Computer Engineering
                    </span>

                </div>

            </div>


        </div>

    </header>



    <!-- =====================================
         CONTENT
    ====================================== -->

    <div class="content">


        <div class="page-heading">

            <h2>
                Report a New Complaint
            </h2>

            <p>
                Please provide accurate information so we can resolve your issue quickly.
            </p>

        </div>



        <!-- FORM -->

        <div class="form-card">


            <form
                id="complaintForm"
                action="#"
                method="POST"
                enctype="multipart/form-data">


                <!-- =================================
                     SECTION 1
                ================================== -->

                <div class="form-section">


                    <div class="form-section-title">

                        <div class="section-number">
                            01
                        </div>

                        <h5>
                            Complaint Details
                        </h5>

                    </div>


                    <div class="row g-3">


                        <!-- Title -->

                        <div class="col-12">

                            <label class="form-label">
                                Complaint Title
                            </label>

                            <input
                                type="text"
                                name="title"
                                class="form-control"
                                placeholder="e.g. Classroom projector is not working"
                                required>

                        </div>


                        <!-- Category -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Complaint Category
                            </label>

                            <select
                                name="category"
                                class="form-select"
                                required>

                                <option value="">
                                    Select category
                                </option>

                                <option>
                                    Classroom & Infrastructure
                                </option>

                                <option>
                                    IT & Internet
                                </option>

                                <option>
                                    Electrical
                                </option>

                                <option>
                                    Water & Sanitation
                                </option>

                                <option>
                                    Library
                                </option>

                                <option>
                                    Laboratory
                                </option>

                                <option>
                                    Hostel
                                </option>

                                <option>
                                    Canteen
                                </option>

                                <option>
                                    Other
                                </option>

                            </select>

                        </div>


                        <!-- Department -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Responsible Department
                            </label>

                            <select
                                name="department"
                                class="form-select"
                                required>

                                <option value="">
                                    Select department
                                </option>

                                <option>
                                    IT Department
                                </option>

                                <option>
                                    Maintenance
                                </option>

                                <option>
                                    Electrical Department
                                </option>

                                <option>
                                    Library Department
                                </option>

                                <option>
                                    Administration
                                </option>

                                <option>
                                    Hostel Department
                                </option>

                            </select>

                        </div>


                        <!-- Location -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Location
                            </label>

                            <input
                                type="text"
                                name="location"
                                class="form-control"
                                placeholder="e.g. Room 204, Block A"
                                required>

                        </div>


                    </div>

                </div>



                <!-- =================================
                     SECTION 2
                ================================== -->

                <div class="form-section">


                    <div class="form-section-title">

                        <div class="section-number">
                            02
                        </div>

                        <h5>
                            Priority
                        </h5>

                    </div>


                    <div class="priority-options">


                        <div class="priority-option priority-low">

                            <input
                                type="radio"
                                name="priority"
                                value="Low"
                                id="low"
                                checked>

                            <label
                                class="priority-label"
                                for="low">

                                <i class="bi bi-arrow-down me-2"></i>

                                Low

                            </label>

                        </div>


                        <div class="priority-option">

                            <input
                                type="radio"
                                name="priority"
                                value="Medium"
                                id="medium">

                            <label
                                class="priority-label"
                                for="medium">

                                <i class="bi bi-dash me-2"></i>

                                Medium

                            </label>

                        </div>


                        <div class="priority-option priority-high">

                            <input
                                type="radio"
                                name="priority"
                                value="High"
                                id="high">

                            <label
                                class="priority-label"
                                for="high">

                                <i class="bi bi-arrow-up me-2"></i>

                                High

                            </label>

                        </div>


                    </div>


                    <div class="form-text">

                        Select High only when the issue requires urgent attention.

                    </div>


                </div>



                <!-- =================================
                     SECTION 3
                ================================== -->

                <div class="form-section">


                    <div class="form-section-title">

                        <div class="section-number">
                            03
                        </div>

                        <h5>
                            Description
                        </h5>

                    </div>


                    <label class="form-label">
                        Describe your complaint
                    </label>


                    <textarea
                        name="description"
                        class="form-control"
                        placeholder="Explain the problem in detail. Include any useful information that can help the department understand and resolve the issue."
                        required></textarea>


                    <div class="form-text">
                        Please avoid sharing passwords or other sensitive information.
                    </div>


                </div>



                <!-- =================================
                     SECTION 4
                ================================== -->

                <div class="form-section">


                    <div class="form-section-title">

                        <div class="section-number">
                            04
                        </div>

                        <h5>
                            Supporting Evidence
                        </h5>

                    </div>


                    <label
                        for="fileInput"
                        class="upload-box">


                        <div class="upload-icon">

                            <i class="bi bi-cloud-arrow-up"></i>

                        </div>


                        <strong>
                            Click to upload an image or document
                        </strong>


                        <span>
                            JPG, PNG, PDF • Maximum 5 MB
                        </span>


                        <div
                            class="file-name"
                            id="fileName">
                        </div>


                    </label>


                    <input
                        type="file"
                        name="attachment"
                        id="fileInput"
                        accept=".jpg,.jpeg,.png,.pdf">


                </div>



                <!-- =================================
                     ANONYMOUS
                ================================== -->

                <div class="form-section">


                    <label class="anonymous-box">


                        <input
                            type="checkbox"
                            name="anonymous"
                            value="1">


                        <div>

                            <strong>
                                Submit anonymously
                            </strong>

                            <span>
                                Your identity will not be displayed to the department.
                            </span>

                        </div>


                    </label>

                </div>



                <!-- =================================
                     ACTIONS
                ================================== -->

                <div class="form-actions">


                    <a
                        href="student_dashboard.php"
                        class="cancel-btn">

                        Cancel

                    </a>


                    <button
                        type="submit"
                        class="submit-btn">

                        <i class="bi bi-send"></i>

                        Submit Complaint

                    </button>


                </div>


            </form>


        </div>


    </div>


</main>



<script>


/* =========================================
   FILE NAME
========================================= */

const fileInput =
    document.getElementById("fileInput");

const fileName =
    document.getElementById("fileName");


fileInput.addEventListener(
    "change",
    function () {

        if (this.files.length > 0) {

            const file = this.files[0];

            fileName.textContent =
                "Selected: " + file.name;

        } else {

            fileName.textContent = "";

        }

    }
);



/* =========================================
   FORM DEMO
========================================= */

document
    .getElementById("complaintForm")
    .addEventListener(
        "submit",
        function(e) {

            e.preventDefault();

            alert(
                "Complaint submitted successfully! Demo Complaint ID: CMP1026"
            );

        }
    );

</script>


</body>

</html>