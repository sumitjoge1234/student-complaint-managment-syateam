<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | CampusCare</title>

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

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }

        .login-wrapper {
            max-width: 1050px;
            margin: auto;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(30, 41, 59, 0.10);
            border: 1px solid #eef2f7;
        }

        /* LEFT SIDE */

        .login-left {
            min-height: 650px;
            padding: 55px;
            color: white;
            position: relative;
            overflow: hidden;

            background:
                radial-gradient(
                    circle at 80% 20%,
                    rgba(255,255,255,.15),
                    transparent 30%
                ),
                linear-gradient(
                    145deg,
                    #3730a3,
                    #4f46e5
                );
        }

        .login-left-decoration {
            position: absolute;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            right: -160px;
            bottom: -130px;
            border: 1px solid rgba(255,255,255,.12);
        }

        .login-left-decoration::before {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            right: 50px;
            bottom: 50px;
            border: 1px solid rgba(255,255,255,.12);
        }

        .login-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 21px;
            font-weight: 800;
            position: relative;
            z-index: 2;
        }

        .login-brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.15);
        }

        .login-left-content {
            position: relative;
            z-index: 2;
            margin-top: 100px;
        }

        .login-left-content h1 {
            font-size: 43px;
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .login-left-content p {
            color: #c7d2fe;
            font-size: 14px;
            line-height: 1.8;
            max-width: 390px;
            margin-top: 20px;
        }

        .login-features {
            margin-top: 40px;
        }

        .login-feature {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 17px;
        }

        .login-feature-icon {
            width: 35px;
            height: 35px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.12);
        }

        .login-feature span {
            font-size: 12px;
            color: #e0e7ff;
        }

        /* RIGHT SIDE */

        .login-right {
            min-height: 650px;
            padding: 55px;
            display: flex;
            align-items: center;
        }

        .login-form-wrapper {
            width: 100%;
            max-width: 390px;
            margin: auto;
        }

        .login-heading h2 {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .login-heading p {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 8px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: #374151;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper > i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            z-index: 2;
        }

        .form-control-custom {
            height: 48px;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            padding-left: 42px;
            padding-right: 42px;
            font-size: 13px;
            outline: none;
            transition: .25s;
        }

        .form-control-custom:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 4px rgba(99,102,241,.08);
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #94a3b8;
            cursor: pointer;
        }

        .login-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #64748b;
            font-size: 11px;
        }

        .remember input {
            accent-color: #4f46e5;
        }

        .forgot {
            color: #4f46e5;
            font-size: 11px;
            font-weight: 600;
        }

        .login-submit {
            width: 100%;
            height: 49px;
            border: 0;
            border-radius: 11px;
            margin-top: 25px;
            color: white;
            background: linear-gradient(
                135deg,
                #4f46e5,
                #4338ca
            );
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .login-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(79,70,229,.22);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            font-size: 10px;
            margin: 28px 0;
        }

        .divider::before,
        .divider::after {
            content: "";
            height: 1px;
            flex: 1;
            background: #e2e8f0;
        }

        .register-text {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }

        .register-text a {
            color: #4f46e5;
            font-weight: 700;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #64748b;
            font-size: 11px;
            margin-bottom: 35px;
        }

        .back-home:hover {
            color: #4f46e5;
        }

        @media(max-width: 767px) {

            .login-page {
                padding: 15px;
            }

            .login-left {
                display: none;
            }

            .login-right {
                min-height: auto;
                padding: 35px 25px;
            }

            .login-wrapper {
                width: 100%;
            }

        }

    </style>

</head>


<body>


<div class="login-page">

    <div class="container">

        <div class="row login-wrapper g-0">


            <!-- =========================
                 LEFT
            ========================== -->

            <div class="col-lg-6">

                <div class="login-left">

                    <a href="index.php" class="login-brand">

                        <span class="login-brand-icon">

                            <i class="bi bi-mortarboard-fill"></i>

                        </span>

                        CampusCare

                    </a>


                    <div class="login-left-content">

                        <h1>

                            Welcome back,
                            <br>

                            student.

                        </h1>


                        <p>

                            Login to manage your complaints,
                            track their progress and make your
                            campus experience better.

                        </p>


                        <div class="login-features">

                            <div class="login-feature">

                                <div class="login-feature-icon">

                                    <i class="bi bi-check2"></i>

                                </div>

                                <span>
                                    Track your complaint in real-time
                                </span>

                            </div>


                            <div class="login-feature">

                                <div class="login-feature-icon">

                                    <i class="bi bi-bell"></i>

                                </div>

                                <span>
                                    Receive complaint status updates
                                </span>

                            </div>


                            <div class="login-feature">

                                <div class="login-feature-icon">

                                    <i class="bi bi-shield-check"></i>

                                </div>

                                <span>
                                    Your complaints stay secure
                                </span>

                            </div>

                        </div>

                    </div>


                    <div class="login-left-decoration"></div>

                </div>

            </div>



            <!-- =========================
                 RIGHT
            ========================== -->

            <div class="col-lg-6">

                <div class="login-right">

                    <div class="login-form-wrapper">


                        <a href="index.php" class="back-home">

                            <i class="bi bi-arrow-left"></i>

                            Back to Home

                        </a>


                        <div class="login-heading">

                            <h2>
                                Sign in
                            </h2>

                            <p>
                                Enter your student account details
                                to continue.
                            </p>

                        </div>


                        <form
                            action="#"
                            method="POST"
                            class="mt-4"
                            id="loginForm">


                            <!-- Email -->

                            <div class="mb-3">

                                <label class="form-label">
                                    College Email
                                </label>

                                <div class="input-wrapper">

                                    <i class="bi bi-envelope"></i>

                                    <input
                                        type="email"
                                        name="email"
                                        class="form-control form-control-custom"
                                        placeholder="student@college.edu"
                                        required>

                                </div>

                            </div>


                            <!-- Password -->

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
                                        class="form-control form-control-custom"
                                        placeholder="Enter your password"
                                        required>


                                    <button
                                        type="button"
                                        class="password-toggle"
                                        id="togglePassword">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                </div>

                            </div>


                            <div class="login-options">

                                <label class="remember">

                                    <input
                                        type="checkbox"
                                        name="remember">

                                    Remember me

                                </label>


                                <a
                                    href="#"
                                    class="forgot">

                                    Forgot password?

                                </a>

                            </div>


                            <button
                                type="submit"
                                class="login-submit">

                                Sign In

                                <i class="bi bi-arrow-right ms-1"></i>

                            </button>


                        </form>


                        <div class="divider">
                            OR
                        </div>


                        <div class="register-text">

                            Don't have an account?

                            <a href="register.php">
                                Create account
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



<script>

    /* Password Show / Hide */

    const password =
        document.getElementById("password");

    const toggle =
        document.getElementById("togglePassword");


    toggle.addEventListener("click", function () {

        if (password.type === "password") {

            password.type = "text";

            toggle.innerHTML =
                '<i class="bi bi-eye-slash"></i>';

        } else {

            password.type = "password";

            toggle.innerHTML =
                '<i class="bi bi-eye"></i>';

        }

    });


    /* Demo Login */

    document
        .getElementById("loginForm")
        .addEventListener("submit", function(e) {

            e.preventDefault();

            alert(
                "Login backend will be connected after we create the database."
            );

        });

</script>


</body>
</html>