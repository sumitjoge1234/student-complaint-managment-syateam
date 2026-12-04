<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Complaints | CampusCare</title>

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
   HEADING
===================================== */

.page-heading {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 25px;
}

.page-heading h2 {

    margin: 0;

    font-size: 24px;

    font-weight: 800;

    letter-spacing: -.8px;
}

.page-heading p {

    margin: 7px 0 0;

    color: #94a3b8;

    font-size: 11px;
}

.new-btn {

    display: flex;

    align-items: center;

    gap: 7px;

    padding: 11px 16px;

    background: #4f46e5;

    color: white;

    border-radius: 9px;

    font-size: 10px;

    font-weight: 700;
}

.new-btn:hover {
    color: white;
}


/* =====================================
   FILTER BAR
===================================== */

.filter-bar {

    display: flex;

    gap: 10px;

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 12px;

    padding: 13px;

    margin-bottom: 20px;
}

.search-box {

    position: relative;

    flex: 1;
}

.search-box i {

    position: absolute;

    left: 13px;

    top: 50%;

    transform: translateY(-50%);

    color: #94a3b8;

    font-size: 13px;
}

.search-box input {

    width: 100%;

    height: 39px;

    border: 1px solid #e2e8f0;

    border-radius: 8px;

    padding-left: 36px;

    font-size: 10px;

    outline: none;
}

.filter-select {

    width: 160px;

    height: 39px;

    border: 1px solid #e2e8f0;

    border-radius: 8px;

    padding: 0 10px;

    color: #64748b;

    font-size: 10px;

    outline: none;
}


/* =====================================
   COMPLAINT CARD
===================================== */

.complaint-card {

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 15px;

    margin-bottom: 15px;

    overflow: hidden;

    transition: .2s;
}

.complaint-card:hover {

    box-shadow:
        0 10px 30px rgba(15,23,42,.05);
}


/* CARD HEADER */

.complaint-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    padding: 20px 22px;

    border-bottom: 1px solid #f1f5f9;
}

.complaint-left {

    display: flex;

    align-items: center;

    gap: 13px;
}

.complaint-icon {

    width: 40px;
    height: 40px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 10px;

    background: #eef2ff;

    color: #4f46e5;

    font-size: 16px;
}

.complaint-id {

    color: #4f46e5;

    font-size: 9px;

    font-weight: 700;
}

.complaint-title {

    margin-top: 4px;

    font-size: 12px;

    font-weight: 700;
}

.complaint-date {

    color: #94a3b8;

    font-size: 9px;
}


/* STATUS */

.status {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding: 6px 10px;

    border-radius: 20px;

    font-size: 8px;

    font-weight: 700;
}

.status-progress {

    color: #2563eb;

    background: #dbeafe;
}

.status-resolved {

    color: #15803d;

    background: #dcfce7;
}

.status-review {

    color: #b45309;

    background: #fef3c7;
}


/* CARD BODY */

.complaint-body {

    padding: 20px 22px;
}

.info-row {

    display: flex;

    gap: 45px;

    margin-bottom: 20px;
}

.info-item label {

    display: block;

    color: #94a3b8;

    font-size: 8px;

    font-weight: 700;

    margin-bottom: 5px;
}

.info-item span {

    font-size: 10px;

    font-weight: 600;
}


/* =====================================
   TIMELINE
===================================== */

.timeline {

    display: flex;

    align-items: flex-start;

    position: relative;

    padding: 10px 0 5px;

    margin-top: 5px;
}

.timeline-line {

    position: absolute;

    top: 20px;

    left: 8%;

    right: 8%;

    height: 2px;

    background: #e2e8f0;

    z-index: 0;
}

.timeline-progress {

    position: absolute;

    top: 20px;

    left: 8%;

    width: 60%;

    height: 2px;

    background: #4f46e5;

    z-index: 1;
}

.timeline-step {

    width: 20%;

    text-align: center;

    position: relative;

    z-index: 2;
}

.timeline-dot {

    width: 21px;
    height: 21px;

    display: flex;

    align-items: center;
    justify-content: center;

    margin: auto;

    border-radius: 50%;

    background: white;

    border: 2px solid #cbd5e1;

    color: white;

    font-size: 8px;
}

.timeline-step.completed .timeline-dot {

    background: #4f46e5;

    border-color: #4f46e5;
}

.timeline-step.current .timeline-dot {

    background: white;

    border-color: #4f46e5;

    color: #4f46e5;

    box-shadow:
        0 0 0 5px #eef2ff;
}

.timeline-step span {

    display: block;

    margin-top: 9px;

    color: #94a3b8;

    font-size: 8px;

    font-weight: 600;
}

.timeline-step.completed span,
.timeline-step.current span {

    color: #334155;
}


/* =====================================
   CARD FOOTER
===================================== */

.complaint-footer {

    display: flex;

    justify-content: space-between;

    align-items: center;

    padding: 13px 22px;

    background: #fafbfc;

    border-top: 1px solid #f1f5f9;
}

.department {

    color: #64748b;

    font-size: 9px;
}

.department i {
    color: #4f46e5;
}

.view-btn {

    color: #4f46e5;

    font-size: 9px;

    font-weight: 700;
}


/* =====================================
   RESPONSIVE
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

    .page-heading {

        align-items: flex-start;

        flex-direction: column;

        gap: 15px;
    }

    .new-btn {

        width: 100%;

        justify-content: center;
    }

    .filter-bar {

        flex-direction: column;
    }

    .filter-select {

        width: 100%;
    }

    .complaint-header {

        align-items: flex-start;

        gap: 12px;

        flex-direction: column;
    }

    .info-row {

        flex-wrap: wrap;

        gap: 15px;
    }

    .timeline {

        overflow-x: auto;

        min-width: 600px;
    }

    .complaint-body {

        overflow-x: auto;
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
        class="menu-item">

        <i class="bi bi-plus-circle"></i>

        <span>
            Submit Complaint
        </span>

    </a>


    <a
        href="my_complaints.php"
        class="menu-item active">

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


    <header class="topbar">


        <div class="page-title">

            <h5>
                My Complaints
            </h5>

            <span>
                Track and manage your complaints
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



    <!-- CONTENT -->

    <div class="content">


        <!-- HEADING -->

        <div class="page-heading">


            <div>

                <h2>
                    My Complaints
                </h2>

                <p>
                    Track the progress of complaints submitted by you.
                </p>

            </div>


            <a
                href="submit_complaint.php"
                class="new-btn">

                <i class="bi bi-plus-lg"></i>

                New Complaint

            </a>


        </div>



        <!-- =================================
             SEARCH / FILTER
        ================================== -->

        <div class="filter-bar">


            <div class="search-box">

                <i class="bi bi-search"></i>

                <input
                    type="text"
                    id="searchComplaint"
                    placeholder="Search complaint ID or title...">

            </div>


            <select
                class="filter-select"
                id="statusFilter">

                <option value="all">
                    All Status
                </option>

                <option value="progress">
                    In Progress
                </option>

                <option value="review">
                    Under Review
                </option>

                <option value="resolved">
                    Resolved
                </option>

            </select>


        </div>



        <!-- =================================
             COMPLAINT 1
        ================================== -->

        <div
            class="complaint-card"
            data-status="progress">


            <div class="complaint-header">


                <div class="complaint-left">


                    <div class="complaint-icon">

                        <i class="bi bi-display"></i>

                    </div>


                    <div>

                        <div class="complaint-id">
                            CMP1025
                        </div>

                        <div class="complaint-title">
                            Classroom Projector Not Working
                        </div>

                        <div class="complaint-date">
                            Submitted on 20 Aug 2026
                        </div>

                    </div>


                </div>


                <span class="status status-progress">

                    <i class="bi bi-circle-fill"
                       style="font-size:5px;">
                    </i>

                    In Progress

                </span>


            </div>



            <div class="complaint-body">


                <div class="info-row">


                    <div class="info-item">

                        <label>
                            CATEGORY
                        </label>

                        <span>
                            IT & Internet
                        </span>

                    </div>


                    <div class="info-item">

                        <label>
                            DEPARTMENT
                        </label>

                        <span>
                            IT Department
                        </span>

                    </div>


                    <div class="info-item">

                        <label>
                            PRIORITY
                        </label>

                        <span>
                            <span style="color:#dc2626;">
                                High
                            </span>
                        </span>

                    </div>


                    <div class="info-item">

                        <label>
                            LOCATION
                        </label>

                        <span>
                            Room 204, Block A
                        </span>

                    </div>


                </div>



                <!-- TIMELINE -->

                <div class="timeline">


                    <div class="timeline-line"></div>

                    <div class="timeline-progress"></div>


                    <div class="timeline-step completed">

                        <div class="timeline-dot">

                            <i class="bi bi-check"></i>

                        </div>

                        <span>
                            Submitted
                        </span>

                    </div>


                    <div class="timeline-step completed">

                        <div class="timeline-dot">

                            <i class="bi bi-check"></i>

                        </div>

                        <span>
                            Under Review
                        </span>

                    </div>


                    <div class="timeline-step completed">

                        <div class="timeline-dot">

                            <i class="bi bi-check"></i>

                        </div>

                        <span>
                            Assigned
                        </span>

                    </div>


                    <div class="timeline-step current">

                        <div class="timeline-dot">

                            <i class="bi bi-arrow-right"></i>

                        </div>

                        <span>
                            In Progress
                        </span>

                    </div>


                    <div class="timeline-step">

                        <div class="timeline-dot"></div>

                        <span>
                            Resolved
                        </span>

                    </div>


                </div>


            </div>



            <div class="complaint-footer">


                <div class="department">

                    <i class="bi bi-person-check me-1"></i>

                    Assigned to:
                    <strong>
                        IT Support Team
                    </strong>

                </div>


                <a
                    href="#"
                    class="view-btn">

                    View Details

                    <i class="bi bi-arrow-right"></i>

                </a>


            </div>


        </div>



        <!-- =================================
             COMPLAINT 2
        ================================== -->

        <div
            class="complaint-card"
            data-status="resolved">


            <div class="complaint-header">


                <div class="complaint-left">

                    <div class="complaint-icon">

                        <i class="bi bi-wifi"></i>

                    </div>


                    <div>

                        <div class="complaint-id">
                            CMP1021
                        </div>

                        <div class="complaint-title">
                            Wi-Fi Connectivity Issue
                        </div>

                        <div class="complaint-date">
                            Submitted on 18 Aug 2026
                        </div>

                    </div>

                </div>


                <span class="status status-resolved">

                    <i class="bi bi-circle-fill"
                       style="font-size:5px;">
                    </i>

                    Resolved

                </span>


            </div>



            <div class="complaint-body">


                <div class="info-row">


                    <div class="info-item">

                        <label>
                            CATEGORY
                        </label>

                        <span>
                            IT & Internet
                        </span>

                    </div>


                    <div class="info-item">

                        <label>
                            DEPARTMENT
                        </label>

                        <span>
                            IT Department
                        </span>

                    </div>


                    <div class="info-item">

                        <label>
                            PRIORITY
                        </label>

                        <span style="color:#f59e0b;">
                            Medium
                        </span>

                    </div>


                    <div class="info-item">

                        <label>
                            LOCATION
                        </label>

                        <span>
                            Computer Lab 2
                        </span>

                    </div>


                </div>



                <div class="timeline">


                    <div class="timeline-line"></div>

                    <div
                        class="timeline-progress"
                        style="width:84%;">
                    </div>


                    <div class="timeline-step completed">

                        <div class="timeline-dot">

                            <i class="bi bi-check"></i>

                        </div>

                        <span>
                            Submitted
                        </span>

                    </div>


                    <div class="timeline-step completed">

                        <div class="timeline-dot">

                            <i class="bi bi-check"></i>

                        </div>

                        <span>
                            Under Review
                        </span>

                    </div>


                    <div class="timeline-step completed">

                        <div class="timeline-dot">

                            <i class="bi bi-check"></i>

                        </div>

                        <span>
                            Assigned
                        </span>

                    </div>


                    <div class="timeline-step completed">

                        <div class="timeline-dot">

                            <i class="bi bi-check"></i>

                        </div>

                        <span>
                            In Progress
                        </span>

                    </div>


                    <div class="timeline-step completed">

                        <div class="timeline-dot">

                            <i class="bi bi-check"></i>

                        </div>

                        <span>
                            Resolved
                        </span>

                    </div>


                </div>


            </div>



            <div class="complaint-footer">


                <div class="department">

                    <i class="bi bi-check-circle me-1"></i>

                    Resolved on:
                    <strong>
                        19 Aug 2026
                    </strong>

                </div>


                <a
                    href="feedback.php"
                    class="view-btn">

                    Give Feedback

                    <i class="bi bi-arrow-right"></i>

                </a>


            </div>


        </div>



        <!-- =================================
             COMPLAINT 3
        ================================== -->

        <div
            class="complaint-card"
            data-status="review">


            <div class="complaint-header">


                <div class="complaint-left">


                    <div class="complaint-icon">

                        <i class="bi bi-lightbulb"></i>

                    </div>


                    <div>

                        <div class="complaint-id">
                            CMP1018
                        </div>

                        <div class="complaint-title">
                            Classroom Fan Not Working
                        </div>

                        <div class="complaint-date">
                            Submitted on 16 Aug 2026
                        </div>

                    </div>


                </div>


                <span class="status status-review">

                    <i class="bi bi-circle-fill"
                       style="font-size:5px;">
                    </i>

                    Under Review

                </span>


            </div>



            <div class="complaint-body">


                <div class="info-row">


                    <div class="info-item">

                        <label>
                            CATEGORY
                        </label>

                        <span>
                            Electrical
                        </span>

                    </div>


                    <div class="info-item">

                        <label>
                            DEPARTMENT
                        </label>

                        <span>
                            Maintenance
                        </span>

                    </div>


                    <div class="info-item">

                        <label>
                            PRIORITY
                        </label>

                        <span style="color:#64748b;">
                            Low
                        </span>

                    </div>


                    <div class="info-item">

                        <label>
                            LOCATION
                        </label>

                        <span>
                            Room 105
                        </span>

                    </div>


                </div>



                <div class="timeline">


                    <div class="timeline-line"></div>

                    <div
                        class="timeline-progress"
                        style="width:27%;">
                    </div>


                    <div class="timeline-step completed">

                        <div class="timeline-dot">

                            <i class="bi bi-check"></i>

                        </div>

                        <span>
                            Submitted
                        </span>

                    </div>


                    <div class="timeline-step current">

                        <div class="timeline-dot">

                            <i class="bi bi-arrow-right"></i>

                        </div>

                        <span>
                            Under Review
                        </span>

                    </div>


                    <div class="timeline-step">

                        <div class="timeline-dot"></div>

                        <span>
                            Assigned
                        </span>

                    </div>


                    <div class="timeline-step">

                        <div class="timeline-dot"></div>

                        <span>
                            In Progress
                        </span>

                    </div>


                    <div class="timeline-step">

                        <div class="timeline-dot"></div>

                        <span>
                            Resolved
                        </span>

                    </div>


                </div>


            </div>



            <div class="complaint-footer">


                <div class="department">

                    <i class="bi bi-clock me-1"></i>

                    Waiting for department review

                </div>


                <a
                    href="#"
                    class="view-btn">

                    View Details

                    <i class="bi bi-arrow-right"></i>

                </a>


            </div>


        </div>


    </div>

</main>



<script>

/* =====================================
   SEARCH
===================================== */

const searchInput =
    document.getElementById("searchComplaint");

const cards =
    document.querySelectorAll(".complaint-card");


searchInput.addEventListener(
    "input",
    function() {

        const search =
            this.value.toLowerCase();

        cards.forEach(card => {

            const text =
                card.innerText.toLowerCase();

            card.style.display =
                text.includes(search)
                ? "block"
                : "none";

        });

    }
);


/* =====================================
   STATUS FILTER
===================================== */

const statusFilter =
    document.getElementById("statusFilter");


statusFilter.addEventListener(
    "change",
    function() {

        const selected =
            this.value;

        cards.forEach(card => {

            if (
                selected === "all" ||
                card.dataset.status === selected
            ) {

                card.style.display = "block";

            } else {

                card.style.display = "none";

            }

        });

    }
);

</script>


</body>

</html>