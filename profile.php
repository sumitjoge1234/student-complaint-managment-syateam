<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | CampusCare</title>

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

    background: white;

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

    margin-bottom: 10px;

    color: #94a3b8;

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

    background: #4f46e5;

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


/* =====================================
   CONTENT
===================================== */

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

    letter-spacing: -.8px;
}


.page-heading p {

    margin: 7px 0 0;

    color: #94a3b8;

    font-size: 11px;
}


/* =====================================
   PROFILE LAYOUT
===================================== */

.profile-grid {

    display: grid;

    grid-template-columns: 280px 1fr;

    gap: 20px;

    max-width: 1050px;
}


/* =====================================
   PROFILE CARD
===================================== */

.profile-card {

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 16px;

    padding: 28px;

    text-align: center;

    height: fit-content;

    box-shadow:
        0 8px 25px rgba(15,23,42,.025);
}


.avatar-large {

    width: 90px;
    height: 90px;

    display: flex;

    align-items: center;
    justify-content: center;

    margin: 0 auto 15px;

    border-radius: 50%;

    background: linear-gradient(
        135deg,
        #4f46e5,
        #6366f1
    );

    color: white;

    font-size: 27px;

    font-weight: 800;

    box-shadow:
        0 8px 20px rgba(79,70,229,.18);
}


.profile-card h4 {

    margin: 0;

    font-size: 15px;

    font-weight: 800;
}


.student-id {

    margin-top: 6px;

    color: #4f46e5;

    font-size: 9px;

    font-weight: 700;
}


.department {

    margin-top: 5px;

    color: #94a3b8;

    font-size: 9px;
}


.profile-divider {

    height: 1px;

    background: #f1f5f9;

    margin: 22px 0;
}


.profile-status {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 6px 11px;

    border-radius: 20px;

    background: #dcfce7;

    color: #15803d;

    font-size: 8px;

    font-weight: 700;
}


.status-dot {

    width: 6px;
    height: 6px;

    border-radius: 50%;

    background: #22c55e;
}


/* =====================================
   DETAILS CARD
===================================== */

.details-card {

    background: white;

    border: 1px solid #edf0f5;

    border-radius: 16px;

    padding: 28px;

    box-shadow:
        0 8px 25px rgba(15,23,42,.025);
}


.card-heading {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding-bottom: 20px;

    margin-bottom: 23px;

    border-bottom: 1px solid #f1f5f9;
}


.card-heading h5 {

    margin: 0;

    font-size: 13px;

    font-weight: 800;
}


.card-heading span {

    color: #94a3b8;

    font-size: 9px;
}


/* =====================================
   FORM
===================================== */

.form-label {

    color: #374151;

    font-size: 9px;

    font-weight: 700;

    margin-bottom: 7px;
}


.form-control {

    height: 44px;

    border: 1px solid #e2e8f0;

    border-radius: 9px;

    font-size: 10px;

    color: #334155;
}


.form-control:focus {

    border-color: #818cf8;

    box-shadow:
        0 0 0 4px rgba(99,102,241,.08);
}


.form-control:disabled {

    background: #f8fafc;

    color: #64748b;
}


/* =====================================
   BUTTON
===================================== */

.save-btn {

    height: 43px;

    padding: 0 20px;

    display: flex;

    align-items: center;

    gap: 7px;

    border: none;

    border-radius: 9px;

    background: linear-gradient(
        135deg,
        #4f46e5,
        #4338ca
    );

    color: white;

    font-size: 10px;

    font-weight: 700;

    transition: .2s;
}


.save-btn:hover {

    transform: translateY(-2px);

    box-shadow:
        0 8px 18px rgba(79,70,229,.2);
}


/* =====================================
   SECURITY
===================================== */

.security-card {

    margin-top: 20px;

    padding-top: 23px;

    border-top: 1px solid #f1f5f9;
}


.security-title {

    margin-bottom: 16px;

    font-size: 12px;

    font-weight: 800;
}


.password-btn {

    height: 40px;

    padding: 0 15px;

    border: 1px solid #e2e8f0;

    border-radius: 9px;

    background: white;

    color: #475569;

    font-size: 9px;

    font-weight: 700;
}


.password-btn:hover {

    border-color: #818cf8;

    color: #4f46e5;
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

    .profile-grid {

        grid-template-columns: 1fr;
    }

}


@media(max-width: 767px) {

    .content {

        padding: 22px 15px;
    }

    .topbar {

        padding: 0 15px;
    }

    .details-card,
    .profile-card {

        padding: 20px;
    }

}

</style>

</head>


<body>


<!-- =====================================
     SIDEBAR
===================================== -->

<aside class="sidebar">


    <a
        href="student_dashboard.php"
        class="brand">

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
        class="menu-item">

        <i class="bi bi-file-earmark-text"></i>

        <span>
            My Complaints
        </span>

    </a>


    <div class="menu-title mt-4">
        ACCOUNT
    </div>


    <a
        href="profile.php"
        class="menu-item active">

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
                My Profile
            </h5>

            <span>
                Manage your student account
            </span>

        </div>


        <div class="top-actions">


            <a
                href="#"
                class="notification">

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
                My Profile
            </h2>

            <p>
                View and manage your personal and academic information.
            </p>

        </div>



        <div class="profile-grid">


            <!-- =================================
                 PROFILE SUMMARY
            ================================== -->

            <div class="profile-card">


                <div class="avatar-large">
                    SJ
                </div>


                <h4>
                    Sumit Joge
                </h4>


                <div class="student-id">
                    STUDENT ID: CE2026-025
                </div>


                <div class="department">
                    Computer Engineering
                </div>


                <div class="profile-divider"></div>


                <span class="profile-status">

                    <span class="status-dot"></span>

                    Active Student

                </span>


            </div>



            <!-- =================================
                 PROFILE DETAILS
            ================================== -->

            <div class="details-card">


                <div class="card-heading">

                    <h5>
                        Personal Information
                    </h5>

                    <span>
                        Last updated: Today
                    </span>

                </div>



                <form id="profileForm">


                    <div class="row g-3">


                        <!-- NAME -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="Sumit Joge"
                                required>

                        </div>


                        <!-- STUDENT ID -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Student ID
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="CE2026-025"
                                disabled>

                        </div>


                        <!-- EMAIL -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Email Address
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                value="sumit@example.com"
                                required>

                        </div>


                        <!-- MOBILE -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Mobile Number
                            </label>

                            <input
                                type="tel"
                                class="form-control"
                                value="9876543210">

                        </div>


                        <!-- DEPARTMENT -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Department
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="Computer Engineering"
                                disabled>

                        </div>


                        <!-- YEAR -->

                        <div class="col-md-3">

                            <label class="form-label">
                                Year
                            </label>

                            <select class="form-control">

                                <option>
                                    1st Year
                                </option>

                                <option>
                                    2nd Year
                                </option>

                                <option selected>
                                    3rd Year
                                </option>

                            </select>

                        </div>


                        <!-- SEMESTER -->

                        <div class="col-md-3">

                            <label class="form-label">
                                Semester
                            </label>

                            <select class="form-control">

                                <option>
                                    1st
                                </option>

                                <option>
                                    2nd
                                </option>

                                <option>
                                    3rd
                                </option>

                                <option>
                                    4th
                                </option>

                                <option>
                                    5th
                                </option>

                                <option selected>
                                    6th
                                </option>

                            </select>

                        </div>


                    </div>



                    <!-- SECURITY -->

                    <div class="security-card">


                        <div class="security-title">
                            Account Security
                        </div>


                        <div
                            class="d-flex align-items-center justify-content-between">


                            <div>

                                <div
                                    style="
                                    font-size:10px;
                                    font-weight:700;
                                    ">

                                    Password

                                </div>

                                <div
                                    style="
                                    color:#94a3b8;
                                    font-size:9px;
                                    margin-top:4px;
                                    ">

                                    Keep your account secure with a strong password.

                                </div>

                            </div>


                            <button
                                type="button"
                                class="password-btn"
                                onclick="changePassword()">

                                <i class="bi bi-shield-lock me-1"></i>

                                Change Password

                            </button>


                        </div>


                    </div>



                    <!-- SAVE -->

                    <div
                        class="d-flex justify-content-end mt-4">


                        <button
                            type="submit"
                            class="save-btn">

                            <i class="bi bi-check2"></i>

                            Save Changes

                        </button>


                    </div>


                </form>


            </div>


        </div>


    </div>


</main>



<script>


/* =====================================
   SAVE PROFILE
===================================== */

document
    .getElementById("profileForm")
    .addEventListener(
        "submit",
        function(e) {

            e.preventDefault();

            alert(
                "Profile updated successfully!"
            );

        }
    );



/* =====================================
   CHANGE PASSWORD
===================================== */

function changePassword() {

    const password =
        prompt(
            "Enter your new password:"
        );


    if (password) {

        if (password.length < 6) {

            alert(
                "Password must contain at least 6 characters."
            );

            return;

        }

        alert(
            "Password changed successfully!"
        );

    }

}

</script>


</body>

</html>