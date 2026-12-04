<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CampusCare | Student Complaint Management System</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- =====================================================
     NAVBAR
===================================================== -->

<nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNavbar">

    <div class="container">

        <a class="navbar-brand" href="#home">

            <span class="brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </span>

            <span>
                Campus<span class="brand-highlight">Care</span>
            </span>

        </a>


        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarContent">

            <i class="bi bi-list"></i>

        </button>


        <div class="collapse navbar-collapse" id="navbarContent">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="#home">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#how-it-works">
                        How It Works
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#categories">
                        Categories
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">
                        About
                    </a>
                </li>

            </ul>


            <div class="navbar-buttons">

                <a href="login.php" class="login-link">
                    Login
                </a>

                <a href="register.php" class="btn-primary-custom">
                    Get Started
                    <i class="bi bi-arrow-up-right"></i>
                </a>

            </div>

        </div>

    </div>

</nav>



<!-- =====================================================
     HERO
===================================================== -->

<section class="hero" id="home">

    <div class="hero-background-circle circle-one"></div>
    <div class="hero-background-circle circle-two"></div>

    <div class="container">

        <div class="row align-items-center">

            <!-- LEFT -->

            <div class="col-lg-6">

                <div class="hero-content reveal">

                    <div class="hero-label">

                        <span class="live-dot"></span>

                        <span>
                            College Grievance Platform
                        </span>

                    </div>


                    <h1>

                        Your Campus.
                        <br>

                        <span>Your Voice.</span>

                    </h1>


                    <p class="hero-description">

                        Report college problems, track your complaint
                        in real-time, and stay informed until your
                        issue gets resolved.

                    </p>


                    <div class="hero-buttons">

                        <a href="login.php" class="hero-btn-primary">

                            Report an Issue

                            <i class="bi bi-arrow-right"></i>

                        </a>


                        <a href="login.php" class="hero-btn-secondary">

                            <i class="bi bi-search"></i>

                            Track Complaint

                        </a>

                    </div>


                    <div class="hero-trust">

                        <div class="avatars">

                            <div class="avatar">
                                A
                            </div>

                            <div class="avatar">
                                R
                            </div>

                            <div class="avatar">
                                S
                            </div>

                            <div class="avatar">
                                +
                            </div>

                        </div>


                        <div>

                            <div class="stars">

                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>

                            </div>

                            <span>
                                Trusted by students
                            </span>

                        </div>

                    </div>

                </div>

            </div>



            <!-- RIGHT -->

            <div class="col-lg-6">

                <div class="hero-visual reveal">

                    <!-- Floating notification -->

                    <div class="floating-notification">

                        <div class="notification-icon">

                            <i class="bi bi-check-lg"></i>

                        </div>

                        <div>

                            <strong>
                                Complaint Resolved
                            </strong>

                            <small>
                                CMP1021 • Just now
                            </small>

                        </div>

                    </div>


                    <!-- Complaint card -->

                    <div class="complaint-preview">

                        <div class="preview-top">

                            <div>

                                <span class="small-label">
                                    COMPLAINT ID
                                </span>

                                <h4>
                                    CMP1025
                                </h4>

                            </div>


                            <span class="status-pill">
                                In Progress
                            </span>

                        </div>


                        <div class="preview-title">

                            <div class="preview-category-icon">

                                <i class="bi bi-projector"></i>

                            </div>

                            <div>

                                <h5>
                                    Projector not working
                                </h5>

                                <p>
                                    Computer Lab • Room 204
                                </p>

                            </div>

                        </div>


                        <div class="preview-divider"></div>


                        <!-- Timeline -->

                        <div class="timeline">

                            <div class="timeline-item completed">

                                <div class="timeline-icon">
                                    <i class="bi bi-check-lg"></i>
                                </div>

                                <div>

                                    <strong>
                                        Complaint Submitted
                                    </strong>

                                    <span>
                                        Today, 09:42 AM
                                    </span>

                                </div>

                            </div>


                            <div class="timeline-line completed-line"></div>


                            <div class="timeline-item completed">

                                <div class="timeline-icon">
                                    <i class="bi bi-check-lg"></i>
                                </div>

                                <div>

                                    <strong>
                                        Under Review
                                    </strong>

                                    <span>
                                        Today, 10:15 AM
                                    </span>

                                </div>

                            </div>


                            <div class="timeline-line active-line"></div>


                            <div class="timeline-item active">

                                <div class="timeline-icon">
                                    <i class="bi bi-tools"></i>
                                </div>

                                <div>

                                    <strong>
                                        In Progress
                                    </strong>

                                    <span>
                                        Technician assigned
                                    </span>

                                </div>

                            </div>


                            <div class="timeline-line"></div>


                            <div class="timeline-item">

                                <div class="timeline-icon">
                                    <i class="bi bi-check-lg"></i>
                                </div>

                                <div>

                                    <strong>
                                        Resolved
                                    </strong>

                                    <span>
                                        Waiting for resolution
                                    </span>

                                </div>

                            </div>

                        </div>


                        <div class="progress-wrapper">

                            <div class="progress-info">

                                <span>
                                    Resolution progress
                                </span>

                                <strong>
                                    75%
                                </strong>

                            </div>

                            <div class="progress">

                                <div
                                    class="progress-bar"
                                    style="width: 75%">
                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- Floating priority -->

                    <div class="priority-card">

                        <div class="priority-icon">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>

                        <div>

                            <small>
                                Priority
                            </small>

                            <strong>
                                High
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     STATISTICS
===================================================== -->

<section class="statistics-section">

    <div class="container">

        <div class="statistics-box reveal">

            <div class="stat-item">

                <strong
                    class="counter"
                    data-target="2500">
                    0
                </strong>

                <span>
                    Registered Students
                </span>

            </div>


            <div class="stat-divider"></div>


            <div class="stat-item">

                <strong
                    class="counter"
                    data-target="1842">
                    0
                </strong>

                <span>
                    Complaints Resolved
                </span>

            </div>


            <div class="stat-divider"></div>


            <div class="stat-item">

                <strong>
                    95<span>%</span>
                </strong>

                <span>
                    Resolution Rate
                </span>

            </div>


            <div class="stat-divider"></div>


            <div class="stat-item">

                <strong>
                    4.8<span class="star-text">★</span>
                </strong>

                <span>
                    Student Rating
                </span>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     CATEGORIES
===================================================== -->

<section class="section" id="categories">

    <div class="container">

        <div class="section-heading reveal">

            <span>
                COMPLAINT CATEGORIES
            </span>

            <h2>
                What can you report?
            </h2>

            <p>
                From classroom facilities to campus services,
                report problems directly through CampusCare.
            </p>

        </div>


        <div class="row g-4">

            <!-- Category 1 -->

            <div class="col-md-6 col-lg-3">

                <div class="category-card reveal">

                    <div class="category-icon blue">
                        <i class="bi bi-building"></i>
                    </div>

                    <h4>
                        Classroom
                    </h4>

                    <p>
                        Furniture, infrastructure and classroom issues.
                    </p>

                    <span class="category-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </span>

                </div>

            </div>


            <!-- Category 2 -->

            <div class="col-md-6 col-lg-3">

                <div class="category-card reveal">

                    <div class="category-icon purple">
                        <i class="bi bi-pc-display"></i>
                    </div>

                    <h4>
                        Computer Lab
                    </h4>

                    <p>
                        Computers, projectors and lab equipment.
                    </p>

                    <span class="category-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </span>

                </div>

            </div>


            <!-- Category 3 -->

            <div class="col-md-6 col-lg-3">

                <div class="category-card reveal">

                    <div class="category-icon green">
                        <i class="bi bi-wifi"></i>
                    </div>

                    <h4>
                        Internet
                    </h4>

                    <p>
                        Wi-Fi and network-related problems.
                    </p>

                    <span class="category-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </span>

                </div>

            </div>


            <!-- Category 4 -->

            <div class="col-md-6 col-lg-3">

                <div class="category-card reveal">

                    <div class="category-icon orange">
                        <i class="bi bi-book"></i>
                    </div>

                    <h4>
                        Library
                    </h4>

                    <p>
                        Library facilities and service issues.
                    </p>

                    <span class="category-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </span>

                </div>

            </div>


            <!-- Category 5 -->

            <div class="col-md-6 col-lg-3">

                <div class="category-card reveal">

                    <div class="category-icon red">
                        <i class="bi bi-lightning-charge"></i>
                    </div>

                    <h4>
                        Electrical
                    </h4>

                    <p>
                        Fans, lights and electrical equipment.
                    </p>

                    <span class="category-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </span>

                </div>

            </div>


            <!-- Category 6 -->

            <div class="col-md-6 col-lg-3">

                <div class="category-card reveal">

                    <div class="category-icon cyan">
                        <i class="bi bi-droplet"></i>
                    </div>

                    <h4>
                        Water & Washroom
                    </h4>

                    <p>
                        Water supply and sanitation issues.
                    </p>

                    <span class="category-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </span>

                </div>

            </div>


            <!-- Category 7 -->

            <div class="col-md-6 col-lg-3">

                <div class="category-card reveal">

                    <div class="category-icon yellow">
                        <i class="bi bi-bus-front"></i>
                    </div>

                    <h4>
                        Transport
                    </h4>

                    <p>
                        College bus and transport problems.
                    </p>

                    <span class="category-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </span>

                </div>

            </div>


            <!-- Category 8 -->

            <div class="col-md-6 col-lg-3">

                <div class="category-card reveal">

                    <div class="category-icon dark">
                        <i class="bi bi-three-dots"></i>
                    </div>

                    <h4>
                        Other
                    </h4>

                    <p>
                        Any other college-related issue.
                    </p>

                    <span class="category-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     HOW IT WORKS
===================================================== -->

<section class="how-section" id="how-it-works">

    <div class="container">

        <div class="section-heading reveal">

            <span>
                SIMPLE PROCESS
            </span>

            <h2>
                From complaint to resolution.
            </h2>

            <p>
                Four simple steps to make your campus
                experience better.
            </p>

        </div>


        <div class="process-wrapper">

            <div class="process-item reveal">

                <div class="process-number">
                    01
                </div>

                <div class="process-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>

                <h4>
                    Submit
                </h4>

                <p>
                    Describe the problem and submit
                    your complaint online.
                </p>

            </div>


            <div class="process-connector"></div>


            <div class="process-item reveal">

                <div class="process-number">
                    02
                </div>

                <div class="process-icon">
                    <i class="bi bi-search"></i>
                </div>

                <h4>
                    Review
                </h4>

                <p>
                    College administration reviews
                    and assigns your complaint.
                </p>

            </div>


            <div class="process-connector"></div>


            <div class="process-item reveal">

                <div class="process-number">
                    03
                </div>

                <div class="process-icon">
                    <i class="bi bi-tools"></i>
                </div>

                <h4>
                    Resolve
                </h4>

                <p>
                    The responsible department
                    works on your issue.
                </p>

            </div>


            <div class="process-connector"></div>


            <div class="process-item reveal">

                <div class="process-number">
                    04
                </div>

                <div class="process-icon">
                    <i class="bi bi-star"></i>
                </div>

                <h4>
                    Feedback
                </h4>

                <p>
                    Rate your experience after
                    the issue is resolved.
                </p>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     CTA
===================================================== -->

<section class="cta-section" id="about">

    <div class="container">

        <div class="cta-box reveal">

            <div class="cta-content">

                <span>
                    HAVE A PROBLEM ON CAMPUS?
                </span>

                <h2>
                    Don't wait in queues.
                    <br>
                    Report it online.
                </h2>

                <p>
                    Make your voice heard and help us
                    build a better campus experience.
                </p>

                <a href="register.php" class="cta-button">

                    Get Started

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>


            <div class="cta-decoration">

                <i class="bi bi-chat-square-text"></i>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     FOOTER
===================================================== -->

<footer class="footer">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <a class="footer-brand" href="#home">

                    <span class="brand-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </span>

                    Campus<span>Care</span>

                </a>

                <p>
                    Student Complaint & Grievance Management System
                </p>

            </div>


            <div class="col-lg-6">

                <div class="footer-right">

                    <a href="#home">
                        Home
                    </a>

                    <a href="#how-it-works">
                        How It Works
                    </a>

                    <a href="#categories">
                        Categories
                    </a>

                    <a href="login.php">
                        Login
                    </a>

                </div>

            </div>

        </div>


        <div class="footer-bottom">

            <span>
                © 2026 CampusCare. All rights reserved.
            </span>

            <span>
                Built for a better campus.
            </span>

        </div>

    </div>

</footer>



<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<!-- Custom JS -->

<script src="script.js"></script>

</body>
</html>