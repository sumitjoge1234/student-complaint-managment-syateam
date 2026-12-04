<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard | CampusCare</title>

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

            background: #ffffff;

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
            font-weight: 700;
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


        .welcome {

            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-bottom: 28px;
        }


        .welcome h2 {

            margin: 0;

            font-size: 24px;
            font-weight: 800;

            letter-spacing: -.8px;
        }


        .welcome p {

            margin: 7px 0 0;

            color: #94a3b8;

            font-size: 11px;
        }


        .submit-btn {

            display: inline-flex;
            align-items: center;

            gap: 8px;

            padding: 12px 18px;

            border-radius: 10px;

            color: white;

            background: #4f46e5;

            font-size: 11px;
            font-weight: 700;

            transition: .2s;
        }


        .submit-btn:hover {

            color: white;

            transform: translateY(-2px);

            box-shadow:
                0 10px 20px rgba(79,70,229,.18);
        }


        /* =====================================
           STAT CARDS
        ===================================== */

        .stat-card {

            height: 135px;

            padding: 22px;

            background: white;

            border: 1px solid #edf0f5;

            border-radius: 15px;

            transition: .25s;
        }


        .stat-card:hover {

            transform: translateY(-3px);

            box-shadow:
                0 12px 30px rgba(15,23,42,.05);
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


        .stat-number {

            margin-top: 17px;

            font-size: 22px;
            font-weight: 800;
        }


        .stat-label {

            color: #94a3b8;

            font-size: 9px;
        }


        /* =====================================
           COMPLAINT TABLE
        ===================================== */

        .section-card {

            margin-top: 25px;

            background: white;

            border: 1px solid #edf0f5;

            border-radius: 15px;

            overflow: hidden;
        }


        .section-header {

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 20px 22px;

            border-bottom: 1px solid #f1f5f9;
        }


        .section-header h5 {

            margin: 0;

            font-size: 13px;
            font-weight: 800;
        }


        .view-all {

            color: #4f46e5;

            font-size: 10px;
            font-weight: 700;
        }


        .complaint-table {

            width: 100%;

            border-collapse: collapse;
        }


        .complaint-table th {

            padding: 13px 20px;

            color: #94a3b8;

            background: #fafbfc;

            font-size: 9px;
            font-weight: 700;

            text-align: left;
        }


        .complaint-table td {

            padding: 16px 20px;

            border-top: 1px solid #f1f5f9;

            font-size: 10px;
        }


        .complaint-id {

            color: #4f46e5;

            font-weight: 700;
        }


        .complaint-name {

            font-weight: 600;
        }


        .date {

            color: #94a3b8;
        }


        /* Status */

        .status {

            display: inline-flex;
            align-items: center;

            padding: 5px 9px;

            border-radius: 20px;

            font-size: 8px;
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


        .status-submitted {

            color: #64748b;

            background: #f1f5f9;
        }


        /* =====================================
           QUICK ACTIONS
        ===================================== */

        .quick-card {

            margin-top: 25px;

            padding: 22px;

            background: white;

            border: 1px solid #edf0f5;

            border-radius: 15px;
        }


        .quick-card h5 {

            margin: 0 0 18px;

            font-size: 13px;
            font-weight: 800;
        }


        .quick-action {

            display: flex;
            align-items: center;

            gap: 12px;

            padding: 13px;

            border: 1px solid #edf0f5;

            border-radius: 10px;

            color: #475569;

            transition: .2s;
        }


        .quick-action:hover {

            border-color: #c7d2fe;

            background: #f8f9ff;

            color: #4f46e5;
        }


        .quick-icon {

            width: 34px;
            height: 34px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 9px;

            background: #eef2ff;

            color: #4f46e5;
        }


        .quick-action strong {

            display: block;

            font-size: 10px;
        }


        .quick-action span {

            display: block;

            margin-top: 3px;

            color: #94a3b8;

            font-size: 8px;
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
            .menu-item span,
            .sidebar-bottom .menu-item span {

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


            .welcome {

                align-items: flex-start;

                flex-direction: column;

                gap: 18px;
            }


            .submit-btn {

                width: 100%;

                justify-content: center;
            }


            .complaint-table {

                min-width: 700px;
            }


            .section-card {

                overflow-x: auto;
            }

        }

    </style>

</head>


<body>


<!-- =========================================
     SIDEBAR
========================================== -->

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
        class="menu-item active">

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



<!-- =========================================
     MAIN
========================================== -->

<main class="main">


    <!-- TOPBAR -->

    <header class="topbar">


        <div class="page-title">

            <h5>
                Student Dashboard
            </h5>

            <span>
                Manage your campus complaints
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

                <i class="bi bi-chevron-down"
                   style="font-size:9px;color:#94a3b8;">
                </i>

            </div>


        </div>


    </header>



    <!-- CONTENT -->

    <div class="content">


        <!-- WELCOME -->

        <div class="welcome">


            <div>

                <h2>
                    Good Morning, Sumit 👋
                </h2>

                <p>
                    Here's what's happening with your complaints.
                </p>

            </div>


            <a
                href="submit_complaint.php"
                class="submit-btn">

                <i class="bi bi-plus-lg"></i>

                Submit New Complaint

            </a>


        </div>



        <!-- =================================
             STATISTICS
        ================================== -->

        <div class="row g-3">


            <!-- Total -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-top">

                        <div>

                            <div class="stat-label">
                                TOTAL COMPLAINTS
                            </div>

                            <div class="stat-number">
                                05
                            </div>

                        </div>

                        <div class="stat-icon">

                            <i class="bi bi-file-earmark-text"></i>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Pending -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-top">

                        <div>

                            <div class="stat-label">
                                PENDING
                            </div>

                            <div class="stat-number">
                                02
                            </div>

                        </div>

                        <div class="stat-icon">

                            <i class="bi bi-hourglass-split"></i>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Progress -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-top">

                        <div>

                            <div class="stat-label">
                                IN PROGRESS
                            </div>

                            <div class="stat-number">
                                01
                            </div>

                        </div>

                        <div class="stat-icon">

                            <i class="bi bi-arrow-repeat"></i>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Resolved -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-top">

                        <div>

                            <div class="stat-label">
                                RESOLVED
                            </div>

                            <div class="stat-number">
                                02
                            </div>

                        </div>

                        <div class="stat-icon">

                            <i class="bi bi-check2-circle"></i>

                        </div>

                    </div>

                </div>

            </div>


        </div>



        <!-- =================================
             RECENT COMPLAINTS
        ================================== -->

        <div class="section-card">


            <div class="section-header">

                <h5>
                    Recent Complaints
                </h5>

                <a
                    href="my_complaints.php"
                    class="view-all">

                    View All

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>


            <table class="complaint-table">

                <thead>

                    <tr>

                        <th>
                            COMPLAINT ID
                        </th>

                        <th>
                            COMPLAINT
                        </th>

                        <th>
                            DEPARTMENT
                        </th>

                        <th>
                            DATE
                        </th>

                        <th>
                            STATUS
                        </th>

                    </tr>

                </thead>


                <tbody>


                    <tr>

                        <td class="complaint-id">
                            CMP1025
                        </td>

                        <td class="complaint-name">
                            Classroom Projector
                        </td>

                        <td>
                            IT Department
                        </td>

                        <td class="date">
                            20 Aug 2026
                        </td>

                        <td>

                            <span class="status status-progress">

                                <i class="bi bi-circle-fill me-1"
                                   style="font-size:5px;">
                                </i>

                                In Progress

                            </span>

                        </td>

                    </tr>


                    <tr>

                        <td class="complaint-id">
                            CMP1021
                        </td>

                        <td class="complaint-name">
                            Wi-Fi Connectivity
                        </td>

                        <td>
                            IT Department
                        </td>

                        <td class="date">
                            18 Aug 2026
                        </td>

                        <td>

                            <span class="status status-resolved">

                                <i class="bi bi-circle-fill me-1"
                                   style="font-size:5px;">
                                </i>

                                Resolved

                            </span>

                        </td>

                    </tr>


                    <tr>

                        <td class="complaint-id">
                            CMP1018
                        </td>

                        <td class="complaint-name">
                            Classroom Fan
                        </td>

                        <td>
                            Maintenance
                        </td>

                        <td class="date">
                            16 Aug 2026
                        </td>

                        <td>

                            <span class="status status-review">

                                <i class="bi bi-circle-fill me-1"
                                   style="font-size:5px;">
                                </i>

                                Under Review

                            </span>

                        </td>

                    </tr>


                    <tr>

                        <td class="complaint-id">
                            CMP1014
                        </td>

                        <td class="complaint-name">
                            Library Computer
                        </td>

                        <td>
                            IT Department
                        </td>

                        <td class="date">
                            14 Aug 2026
                        </td>

                        <td>

                            <span class="status status-submitted">

                                <i class="bi bi-circle-fill me-1"
                                   style="font-size:5px;">
                                </i>

                                Submitted

                            </span>

                        </td>

                    </tr>


                </tbody>

            </table>


        </div>



        <!-- =================================
             QUICK ACTIONS
        ================================== -->

        <div class="quick-card">


            <h5>
                Quick Actions
            </h5>


            <div class="row g-3">


                <div class="col-md-4">

                    <a
                        href="submit_complaint.php"
                        class="quick-action">

                        <div class="quick-icon">

                            <i class="bi bi-plus-lg"></i>

                        </div>

                        <div>

                            <strong>
                                Submit Complaint
                            </strong>

                            <span>
                                Report a new campus issue
                            </span>

                        </div>

                    </a>

                </div>


                <div class="col-md-4">

                    <a
                        href="my_complaints.php"
                        class="quick-action">

                        <div class="quick-icon">

                            <i class="bi bi-search"></i>

                        </div>

                        <div>

                            <strong>
                                Track Complaint
                            </strong>

                            <span>
                                Check complaint status
                            </span>

                        </div>

                    </a>

                </div>


                <div class="col-md-4">

                    <a
                        href="feedback.php"
                        class="quick-action">

                        <div class="quick-icon">

                            <i class="bi bi-star"></i>

                        </div>

                        <div>

                            <strong>
                                Give Feedback
                            </strong>

                            <span>
                                Rate your resolved complaint
                            </span>

                        </div>

                    </a>

                </div>


            </div>


        </div>


    </div>


</main>


</body>

</html>