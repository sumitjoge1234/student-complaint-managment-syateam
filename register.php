<?php

include "db.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $department_id = $_POST["department_id"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];


    // 1. Empty fields check

    if (
        empty($full_name) ||
        empty($email) ||
        empty($department_id) ||
        empty($password) ||
        empty($confirm_password)
    ) {

        $message = "Please fill all required fields.";
        $message_type = "error";

    }


    // 2. Email validation

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Invalid email address.";
        $message_type = "error";

    }


    // 3. Password match

    elseif ($password !== $confirm_password) {

        $message = "Passwords do not match.";
        $message_type = "error";

    }


    // 4. Password length

    elseif (strlen($password) < 6) {

        $message =
            "Password must be at least 6 characters.";

        $message_type = "error";

    }


    else {

        // 5. Check existing email

        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param(
            $check,
            "s",
            $email
        );

        mysqli_stmt_execute($check);

        mysqli_stmt_store_result($check);


        if (mysqli_stmt_num_rows($check) > 0) {

            $message =
                "Email is already registered.";

            $message_type = "error";

        }


        else {

            // 6. Hash password

            $hashed_password =
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );


            // 7. Insert student

            $query = "
                INSERT INTO users
                (
                    full_name,
                    email,
                    password,
                    phone,
                    role,
                    department_id
                )
                VALUES
                (?, ?, ?, ?, 'student', ?)
            ";


            $stmt = mysqli_prepare(
                $conn,
                $query
            );


            mysqli_stmt_bind_param(
                $stmt,
                "ssssi",
                $full_name,
                $email,
                $hashed_password,
                $phone,
                $department_id
            );


            // 8. Execute

            if (mysqli_stmt_execute($stmt)) {

                $message =
                    "Registration successful!";

                $message_type = "success";

            }

            else {

                $message =
                    "Registration failed. Please try again.";

                $message_type = "error";

            }

            mysqli_stmt_close($stmt);
        }


        mysqli_stmt_close($check);

    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account | CampusCare</title>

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

    <link rel="stylesheet" href="style.css">

    <style>

        body {
            min-height: 100vh;
            background: #f8faff;
        }

        .register-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 35px 0;
        }

        .register-wrapper {
            max-width: 1080px;
            margin: auto;
            background: #ffffff;
            border-radius: 25px;
            overflow: hidden;
            border: 1px solid #eef2f7;
            box-shadow: 0 30px 80px rgba(30, 41, 59, 0.10);
        }

        /* =====================================
           LEFT SIDE
        ===================================== */

        .register-left {
            min-height: 700px;
            padding: 50px;
            position: relative;
            overflow: hidden;
            color: white;

            background:
                radial-gradient(
                    circle at 20% 80%,
                    rgba(255,255,255,.12),
                    transparent 28%
                ),
                linear-gradient(
                    145deg,
                    #3730a3,
                    #4f46e5
                );
        }

        .register-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 21px;
            font-weight: 800;
            position: relative;
            z-index: 2;
        }

        .register-brand:hover {
            color: white;
        }

        .register-brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.15);
        }

        .register-left-content {
            position: relative;
            z-index: 2;
            margin-top: 75px;
        }

        .register-left-content h1 {
            font-size: 42px;
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .register-left-content p {
            max-width: 390px;
            margin-top: 20px;
            color: #c7d2fe;
            font-size: 14px;
            line-height: 1.8;
        }

        /* Steps */

        .registration-steps {
            margin-top: 42px;
        }

        .registration-step {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 23px;
        }

        .step-number {
            width: 38px;
            height: 38px;
            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 11px;

            color: white;
            background: rgba(255,255,255,.13);

            font-size: 12px;
            font-weight: 800;
        }

        .registration-step strong {
            display: block;
            font-size: 12px;
        }

        .registration-step span {
            display: block;
            margin-top: 3px;
            color: #c7d2fe;
            font-size: 10px;
        }

        /* Decorative circles */

        .register-decoration {
            position: absolute;
            width: 400px;
            height: 400px;
            border: 1px solid rgba(255,255,255,.10);
            border-radius: 50%;
            right: -210px;
            bottom: -170px;
        }

        .register-decoration::before {
            content: "";
            position: absolute;

            width: 270px;
            height: 270px;

            right: 65px;
            bottom: 65px;

            border: 1px solid rgba(255,255,255,.10);
            border-radius: 50%;
        }

        /* =====================================
           RIGHT SIDE
        ===================================== */

        .register-right {
            min-height: 700px;
            padding: 45px 55px;

            display: flex;
            align-items: center;
        }

        .register-form-wrapper {
            width: 100%;
            max-width: 440px;
            margin: auto;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 6px;

            color: #64748b;

            font-size: 11px;
            margin-bottom: 28px;
        }

        .back-home:hover {
            color: #4f46e5;
        }

        .register-heading h2 {
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .register-heading p {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 7px;
        }

        /* Form */

        .form-label {
            color: #374151;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper > i {
            position: absolute;

            left: 13px;
            top: 50%;

            transform: translateY(-50%);

            color: #94a3b8;

            z-index: 2;
        }

        .custom-input,
        .custom-select {
            height: 45px;

            border: 1px solid #e2e8f0;
            border-radius: 10px;

            padding-left: 40px;

            color: #374151;
            font-size: 12px;

            transition: .25s;
        }

        .custom-select {
            padding-left: 40px;
        }

        .custom-input:focus,
        .custom-select:focus {

            border-color: #818cf8;

            box-shadow:
                0 0 0 4px rgba(99,102,241,.08);

        }

        .password-toggle {
            position: absolute;

            right: 12px;
            top: 50%;

            transform: translateY(-50%);

            border: none;
            background: transparent;

            color: #94a3b8;

            cursor: pointer;
        }

        /* Password strength */

        .password-strength {
            display: flex;
            gap: 4px;
            margin-top: 7px;
        }

        .strength-bar {
            height: 3px;
            flex: 1;
            border-radius: 5px;
            background: #e2e8f0;
        }

        .strength-text {
            color: #94a3b8;
            font-size: 9px;
            margin-top: 4px;
        }

        /* Terms */

        .terms {
            display: flex;
            align-items: flex-start;
            gap: 8px;

            margin-top: 17px;

            color: #94a3b8;
            font-size: 10px;
            line-height: 1.6;
        }

        .terms input {
            margin-top: 2px;
            accent-color: #4f46e5;
        }

        .terms a {
            color: #4f46e5;
            font-weight: 600;
        }

        /* Button */

        .register-submit {
            width: 100%;
            height: 47px;

            margin-top: 20px;

            border: none;
            border-radius: 10px;

            color: white;

            background:
                linear-gradient(
                    135deg,
                    #4f46e5,
                    #4338ca
                );

            font-size: 12px;
            font-weight: 700;

            transition: .3s;
        }

        .register-submit:hover {

            transform: translateY(-2px);

            box-shadow:
                0 12px 25px rgba(79,70,229,.22);

        }

        .login-text {
            text-align: center;

            color: #94a3b8;

            font-size: 11px;

            margin-top: 22px;
        }

        .login-text a {
            color: #4f46e5;
            font-weight: 700;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media(max-width: 991px) {

            .register-left {
                display: none;
            }

            .register-right {
                min-height: auto;
            }

        }

        @media(max-width: 576px) {

            .register-page {
                padding: 15px;
            }

            .register-wrapper {
                width: 100%;
            }

            .register-right {
                padding: 35px 22px;
            }

        }

    </style>

</head>


<body>


<div class="register-page">

    <div class="container">

        <div class="row register-wrapper g-0">


            <!-- =================================
                 LEFT
            ================================== -->

            <div class="col-lg-5">

                <div class="register-left">

                    <a
                        href="index.php"
                        class="register-brand">

                        <span class="register-brand-icon">

                            <i class="bi bi-mortarboard-fill"></i>

                        </span>

                        CampusCare

                    </a>


                    <div class="register-left-content">

                        <h1>

                            Make your
                            <br>

                            voice heard.

                        </h1>


                        <p>

                            Create your student account and
                            start reporting problems around
                            your campus.

                        </p>


                        <div class="registration-steps">


                            <div class="registration-step">

                                <div class="step-number">
                                    01
                                </div>

                                <div>

                                    <strong>
                                        Create your account
                                    </strong>

                                    <span>
                                        Enter your student details
                                    </span>

                                </div>

                            </div>


                            <div class="registration-step">

                                <div class="step-number">
                                    02
                                </div>

                                <div>

                                    <strong>
                                        Submit a complaint
                                    </strong>

                                    <span>
                                        Tell us what's wrong
                                    </span>

                                </div>

                            </div>


                            <div class="registration-step">

                                <div class="step-number">
                                    03
                                </div>

                                <div>

                                    <strong>
                                        Track & get updates
                                    </strong>

                                    <span>
                                        Follow your complaint status
                                    </span>

                                </div>

                            </div>


                        </div>

                    </div>


                    <div class="register-decoration"></div>

                </div>

            </div>



            <!-- =================================
                 RIGHT
            ================================== -->

            <div class="col-lg-7">

                <div class="register-right">

                    <div class="register-form-wrapper">


                        <a
                            href="index.php"
                            class="back-home">

                            <i class="bi bi-arrow-left"></i>

                            Back to Home

                        </a>


                        <div class="register-heading">

                            <h2>
                                Create your account
                            </h2>

                            <p>
                                Register as a student to use CampusCare.
                            </p>

                        </div>


                        <form
                            action="#"
                            method="POST"
                            id="registerForm"
                            class="mt-4">


                            <!-- =====================
                                 NAME
                            ====================== -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Full Name
                                </label>

                                <div class="input-wrapper">

                                    <i class="bi bi-person"></i>

                                    <input
                                        type="text"
                                        name="fullname"
                                        class="form-control custom-input"
                                        placeholder="Enter your full name"
                                        required>

                                </div>

                            </div>


                            <!-- =====================
                                 ROW
                            ====================== -->

                            <div class="row">


                                <!-- Roll Number -->

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Roll Number
                                    </label>

                                    <div class="input-wrapper">

                                        <i class="bi bi-card-text"></i>

                                        <input
                                            type="text"
                                            name="roll_number"
                                            class="form-control custom-input"
                                            placeholder="e.g. CE1025"
                                            required>

                                    </div>

                                </div>


                                <!-- Department -->

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Department
                                    </label>

                                    <div class="input-wrapper">

                                        <i class="bi bi-diagram-3"></i>

                                        <select
                                            name="department"
                                            class="form-select custom-select"
                                            required>

                                            <option value="">
                                                Select department
                                            </option>

                                            <option>
                                                Computer Engineering
                                            </option>

                                            <option>
                                                Information Technology
                                            </option>

                                            <option>
                                                Electronics
                                            </option>

                                            <option>
                                                Mechanical
                                            </option>

                                            <option>
                                                Civil
                                            </option>

                                            <option>
                                                Electrical
                                            </option>

                                        </select>

                                    </div>

                                </div>


                            </div>


                            <!-- =====================
                                 YEAR + SEMESTER
                            ====================== -->

                            <div class="row">


                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Year
                                    </label>

                                    <div class="input-wrapper">

                                        <i class="bi bi-calendar3"></i>

                                        <select
                                            name="year"
                                            class="form-select custom-select"
                                            required>

                                            <option value="">
                                                Select year
                                            </option>

                                            <option>
                                                First Year
                                            </option>

                                            <option>
                                                Second Year
                                            </option>

                                            <option>
                                                Third Year
                                            </option>

                                        </select>

                                    </div>

                                </div>


                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Semester
                                    </label>

                                    <div class="input-wrapper">

                                        <i class="bi bi-journal"></i>

                                        <select
                                            name="semester"
                                            class="form-select custom-select"
                                            required>

                                            <option value="">
                                                Select semester
                                            </option>

                                            <option>
                                                Semester 1
                                            </option>

                                            <option>
                                                Semester 2
                                            </option>

                                            <option>
                                                Semester 3
                                            </option>

                                            <option>
                                                Semester 4
                                            </option>

                                            <option>
                                                Semester 5
                                            </option>

                                            <option>
                                                Semester 6
                                            </option>

                                        </select>

                                    </div>

                                </div>


                            </div>


                            <!-- =====================
                                 EMAIL
                            ====================== -->

                            <div class="mb-3">

                                <label class="form-label">
                                    College Email
                                </label>

                                <div class="input-wrapper">

                                    <i class="bi bi-envelope"></i>

                                    <input
                                        type="email"
                                        name="email"
                                        class="form-control custom-input"
                                        placeholder="student@college.edu"
                                        required>

                                </div>

                            </div>


                            <!-- =====================
                                 PHONE
                            ====================== -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Phone Number
                                </label>

                                <div class="input-wrapper">

                                    <i class="bi bi-phone"></i>

                                    <input
                                        type="tel"
                                        name="phone"
                                        class="form-control custom-input"
                                        placeholder="Enter mobile number"
                                        maxlength="10"
                                        required>

                                </div>

                            </div>


                            <!-- =====================
                                 PASSWORD
                            ====================== -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Password
                                </label>

                                <div class="input-wrapper">

                                    <i class="bi bi-lock"></i>

                                    <input
                                        type="password"
                                        name="password"
                                        id="password"
                                        class="form-control custom-input"
                                        placeholder="Create a password"
                                        required>

                                    <button
                                        type="button"
                                        class="password-toggle"
                                        id="togglePassword">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                </div>


                                <div class="password-strength">

                                    <span class="strength-bar"></span>
                                    <span class="strength-bar"></span>
                                    <span class="strength-bar"></span>
                                    <span class="strength-bar"></span>

                                </div>

                                <div
                                    class="strength-text"
                                    id="strengthText">

                                    Enter a password

                                </div>

                            </div>


                            <!-- =====================
                                 TERMS
                            ====================== -->

                            <label class="terms">

                                <input
                                    type="checkbox"
                                    id="terms"
                                    required>

                                <span>

                                    I agree to the
                                    <a href="#">
                                        Terms of Service
                                    </a>
                                    and
                                    <a href="#">
                                        Privacy Policy
                                    </a>.

                                </span>

                            </label>


                            <!-- =====================
                                 SUBMIT
                            ====================== -->

                            <button
                                type="submit"
                                class="register-submit">

                                Create Student Account

                                <i class="bi bi-arrow-right ms-1"></i>

                            </button>


                        </form>


                        <div class="login-text">

                            Already have an account?

                            <a href="login.php">
                                Sign in
                            </a>

                        </div>


                    </div>

                </div>

            </div>


        </div>

    </div>

</div>



<script>


/* ============================================
   PASSWORD SHOW / HIDE
============================================ */

const password =
    document.getElementById("password");

const togglePassword =
    document.getElementById("togglePassword");


togglePassword.addEventListener(
    "click",
    function () {

        if (password.type === "password") {

            password.type = "text";

            togglePassword.innerHTML =
                '<i class="bi bi-eye-slash"></i>';

        }

        else {

            password.type = "password";

            togglePassword.innerHTML =
                '<i class="bi bi-eye"></i>';

        }

    }
);



/* ============================================
   PASSWORD STRENGTH
============================================ */

const strengthBars =
    document.querySelectorAll(".strength-bar");

const strengthText =
    document.getElementById("strengthText");


password.addEventListener(
    "input",
    function () {

        const value = password.value;

        let strength = 0;


        if (value.length >= 6) {
            strength++;
        }

        if (value.length >= 10) {
            strength++;
        }

        if (/[A-Z]/.test(value)) {
            strength++;
        }

        if (/[0-9!@#$%^&*]/.test(value)) {
            strength++;
        }


        strengthBars.forEach(
            function (bar, index) {

                if (index < strength) {

                    bar.style.background =
                        "#4f46e5";

                }

                else {

                    bar.style.background =
                        "#e2e8f0";

                }

            }
        );


        if (value.length === 0) {

            strengthText.textContent =
                "Enter a password";

        }

        else if (strength <= 1) {

            strengthText.textContent =
                "Weak password";

        }

        else if (strength <= 2) {

            strengthText.textContent =
                "Medium password";

        }

        else {

            strengthText.textContent =
                "Strong password";

        }

    }
);



/* ============================================
   FORM DEMO
============================================ */

document
    .getElementById("registerForm")
    .addEventListener(
        "submit",
        function (e) {

            e.preventDefault();

            alert(
                "Registration backend will be connected after we create the MySQL database."
            );

        }
    );


</script>


</body>

</html>