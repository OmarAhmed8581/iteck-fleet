<?php
    session_start();
    session_unset();     // Unsets all session variables
    session_destroy();   // Destroys the session itself
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fleet Dashboard Login</title>
    <link href="assets/css/plugins/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/lobibox@1.2.7/dist/css/lobibox.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        .login {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100vw;
            height: 100vh;
            background: linear-gradient(180deg, #C9E0F8 33.38%, #6CB2FC 129.74%);
        }

        .loginContainer {
            max-width: 1100px;
            width: 90%;
            height: 700px;
            border-radius: 28px;
            background: #fff;
            display: flex;
            overflow: hidden;
            box-shadow: 7px 4px 15px rgba(0, 0, 0, 0.08);
        }

        .sliderContainer {
            flex: 1;
            background: #167FE1EB;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #fff;
            padding: 20px;
        }

        .sliderContainer h1 {
            font-size: 35px;
            font-weight: 600;
        }

        .sliderContainer h4 {
            font-size: 20px;
            font-weight: 500;
        }

        .sliderContainer p {
            font-size: 11px;
            line-height: 1.4;
            max-width: 450px;
        }

        .slideshow-image-container {
            position: relative;
            width: 350px;
            height: 350px;
        }

        .slideshow-image-container img {
            position: absolute;
            width: 100%;
            height: 100%;
            left: 0;
            object-fit: contain;
            opacity: 0;
            animation: fadeEffect 8s infinite alternate;
        }

        .slideshow-image-container img:nth-child(1) {
            animation-delay: 0s;
        }

        .slideshow-image-container img:nth-child(2) {
            animation-delay: 4s;
        }

        @keyframes fadeEffect {

            0%,
            75% {
                opacity: 0;
            }

            25%,
            50% {
                opacity: 1;
            }
        }

        .formContainer {
            width: 100%;
            max-width: 375px;
            text-align: center;
            padding: 40px;
        }

        .logo img {
            width: 175px;
        }

        .input-container {
            position: relative;
            width: 100%;
            margin-bottom: 15px;
        }

        .input-container input {
            width: 100%;
            padding: 14px 45px;
            border: 1px solid #ccc;
            border-radius: 50px;
            font-size: 16px;
        }

        .input-container .fa {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(0, 0, 0, 0.42);
        }

        .submitbtn {
            border-radius: 50px;
            padding: 10px 45px;
            background: #167FE1 !important;
            border: none;
        }

        @media (max-width: 768px) {
            .sliderContainer {
                display: none;
            }
            .loginContainer {
                height: 500px;
            }
            .formTab{
                flex-grow: 1;
            }
        }
    </style>
</head>

<body>
    <section class="login">
        <div class="loginContainer">
            <div class="col-md-7 d-md-flex d-none sliderContainer">
                <div class="slideshow-image-container">
                    <img src="./assets/img/login/image-1.png" alt="Image 1">
                    <img src="./assets/img/login/image-2.png" alt="Image 2">
                </div>
                <h4>Welcome Back to</h4>
                <h1>Fleet Dashboard</h1>
                <p>Sign in to monitor your fleet's activity in real-time. View location data, track fleet performance, and ensure smooth operations with actionable insights.</p>
            </div>

            <div class="col-md-5 col-sm-12 d-flex justify-content-center align-items-center formTab">
                <div class="formContainer">
                    <form id="loginForm">
                        <div class="logo">
                            <img src="./assets/img/new_logo.png" alt="logo">
                        </div>
                        <div class="mt-5">
                            <div class="input-container">
                                <i class="fa fa-user"></i>
                                <input type="text" placeholder="UserName" id="username" required>
                            </div>
                            <div class="input-container mt-4">
                                <i class="fa fa-lock"></i>
                                <input type="password" placeholder="Password" id="password" required>
                            </div>
                        </div>
                        <button type="submit" id="loginBtn" class="btn btn-primary w-100 submitbtn mt-4">LOGIN</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="assets/js/plugins/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lobibox@1.2.7/dist/js/lobibox.min.js"></script>

    <script>
        function showNotification(type, message) {
            Lobibox.notify(type, {
                pauseDelayOnHover: true,
                size: 'mini',
                lines: 5,
                rounded: true,
                icon: type === 'success' ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle-xmark',
                delayIndicator: true,
                // delay: 10000000,
                continueDelayOnInactiveTab: false,
                position: 'top right',
                msg: message,
                sound: false,
            });
        }


        document.getElementById('password').addEventListener('keydown', handleKeyDown);
        // Get the form and button elements
        let loginForm = document.getElementById('loginForm');
        let loginBtn = document.getElementById('loginBtn');

        function handleKeyDown(event) {
            if (event.key === 'Enter') {
                loginBtn.click()
            }
        }



        loginForm.addEventListener('submit', function(event) {
            event.preventDefault();

            // Get userName and password values
            let userName = document.getElementById('username').value.toLowerCase().trim();
            let password = document.getElementById('password').value.trim();

            // Basic validation
            if (userName === '' || password === '') {
                showNotification('error', 'All fields are required');
            } else {
                // Disable the login button
                loginBtn.disabled = true;
                loginBtn.textContent = 'Logging in...';

                const formData = new FormData();
                formData.append('email', userName);
                formData.append('password', password);

                // AJAX request
                $.ajax({
                    url: './controller/login.php',
                    type: 'POST',
                    processData: false,
                    contentType: false,
                    data: formData,
                    success: function(response) {
                        if (response.Status) {
                            showNotification('success', 'Login Successful! Redirecting...');
                            setTimeout(() => {
                                window.location.href = './dashboard.php';
                            }, 500);
                        } else {
                            showNotification('error', 'Validation failed. Please try again.');
                            loginBtn.disabled = false;
                            loginBtn.textContent = 'Login';
                        }
                    },
                    error: function() {
                        showNotification('error', 'Login failed. Please try again.');
                        loginBtn.disabled = false;
                        loginBtn.textContent = 'Login';
                    },
                });
            }
        });

        // Toggle password visibility function
        function toggleFunction() {
            var x = document.getElementById('password');
            x.type = x.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>

</html>