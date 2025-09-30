<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VisionMate - Eye Health</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #005b96;
            --primary-hover: rgba(0, 91, 150, 0.9);
            --secondary: #e0f7fa;
            --accent: #ffeb3b;
            --accent-hover: rgba(255, 235, 59, 0.9);
            --white: #ffffff;
            --gray-200: #e5e7eb;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --destructive: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background-color: var(--secondary);
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Header */
        header {
            background-color: var(--primary);
            color: var(--white);
            padding: 1rem 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo h1 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 1.5rem;
        }

        nav a {
            color: var(--white);
            text-decoration: none;
            transition: color 0.2s;
        }

        nav a:hover {
            color: var(--accent);
        }

        /* Main Content */
        main {
            padding: 3rem 1rem;
        }

        .card-container {
            max-width: 28rem;
            margin: 0 auto;
        }

        .card {
            background-color: var(--white);
            border-radius: 0.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .card-header {
            background-color: var(--primary);
            padding: 1rem 1.5rem;
            color: var(--white);
        }

        .card-header h2 {
            font-size: 1.25rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            border-bottom: 1px solid var(--gray-200);
        }

        .tab-trigger {
            background: none;
            border: none;
            padding: 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tab-trigger.active {
            border-bottom: 2px solid var(--primary);
            color: var(--primary);
        }

        .tab-content {
            padding: 2rem 1.5rem;
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .form-item {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .input-container {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
        }

        .form-input {
            width: 100%;
            padding: 0.5rem 0.75rem 0.5rem 2.5rem;
            border: 1px solid var(--gray-200);
            border-radius: 0.375rem;
            font-size: 0.875rem;
        }

        .password-toggle {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray-400);
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }

        .forgot-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 0.625rem 1.25rem;
            border: none;
            border-radius: 0.375rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-bottom: 0.75rem;
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-accent {
            background-color: var(--accent);
            color: var(--primary);
        }

        .btn-accent:hover {
            background-color: var(--accent-hover);
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--gray-200);
            color: var(--gray-600);
        }

        .btn-outline:hover {
            background-color: var(--gray-200);
        }

        /* Info Card */
        .info-card {
            margin-top: 2rem;
            padding: 1.5rem;
            background-color: var(--white);
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .info-card h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .features-list {
            list-style: none;
            color: var(--gray-600);
        }

        .features-list li {
            display: flex;
            align-items: flex-start;
            margin-bottom: 0.5rem;
            gap: 0.5rem;
        }

        /* Footer */
        footer {
            background-color: var(--white);
            border-top: 1px solid var(--gray-200);
            margin-top: 3rem;
            padding: 1rem;
        }

        .footer-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary);
            font-weight: 600;
        }

        .copyright {
            font-size: 0.875rem;
            color: var(--gray-500);
        }

        @media (min-width: 768px) {
            .footer-content {
                flex-direction: row;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header>
        <div class="container header-content">
            <div class="logo">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke- linejoin="round">
                    <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
                <h1>VisionMate</h1>
            </div>
            <nav>
            <ul>
              <li><a href="index.php">Home</a></li>
              <li><a href="patientlog-reg.php">Patient Login&Register </a></li>
              <li><a href="doctorlog-reg.php">Doctor Login&Register</a></li>
              <li><a href="admin-login.php">Admin Login </a></li>
          </ul>
            </nav>
        </div>
    </header>
    <!-- Main Content -->
    <main>
        <div class="container">
            <div class="card-container">
                <!-- Login/Register Card -->
                <div class="card">
                    <div class="card-header">
                        <h2>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke- linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <span id="card-title">Patient Login</span>
                        </h2>
                    </div>
                    <div class="tabs">
                        <button class="tab-trigger active" onclick="switchTab('login')">Login</button>
                        <button class="tab-trigger" onclick="switchTab('register')">Register</button>
                    </div>
                    <!-- Login Tab -->
                    <div id="login-tab" class="tab-content active">
                        <form id="login-form" action="db_pages/patient_login.php" method="POST">
                            <div class="form-item">
                                <label class="form-label" for="login-username">Username</label>
                                <div class="input-container">
                                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    <input class="form-input" type="text" name="username" id="login-username"
                                        placeholder="Enter your username">
                                </div>
                            </div>
                            <div class="form-item">
                                <label class="form-label" for="login-password">Password</label>
                                <div class="input-container">
                                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                    </svg>
                                    <input class="form-input" type="password" name="password" id="login-password"
                                        placeholder="Enter your password">
                                    <button type="button" class="password-toggle"
                                        onclick="togglePassword('login-password')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke- linejoin="round">
                                            <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7- 1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="remember-forgot">
                                <div class="checkbox-container">
                                    <input type="checkbox" id="remember">
                                    <label for="remember">Remember me</label>
                                </div>
                                <a href="#" class="forgot-link">Forgot password?</a>
                            </div>
                            <input type="submit" class="btn btn-primary" value="Log in">
                            <button type="button" class="btn btn-accent" onclick="switchTab('register')">Register New Account</button>
                        </form>
                    </div>
                    <!-- Register Tab -->
                    <div id="register-tab" class="tab-content">
                        <form id="register-form" action="db_pages/patient_register.php" method="POST">
                            <div class="form-item">
                                <label class="form-label" for="register-username">Username</label>
                                <div class="input-container">
                                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    <input class="form-input" type="text" id="register-username" name="username"
                                        placeholder="Choose a username">
                                </div>
                            </div>
                            <div class="form-item">
                                <label class="form-label" for="register-password">Password</label>
                                <div class="input-container">
                                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                    </svg>
                                    <input class="form-input" type="password" id="register-password" name="password"
                                        placeholder="Create a password">
                                    <button type="button" class="password-toggle"
                                        onclick="togglePassword('register-password')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke- linejoin="round">
                                            <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7- 1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="form-item">
                                <label class="form-label" for="confirm-password">Confirm Password</label>
                                <div class="input-container">
                                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                    </svg>
                                    <input class="form-input" type="password" id="confirm-password" name="confirm_password" placeholder="Confirm your password"><button type="button"
                                        class="password-toggle" onclick="togglePassword('confirm-password')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke- linejoin="round">
                                            <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7- 1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <input type="submit" class="btn btn-accent" value="Register">
                            <button type="button" class="btn btn-outline" onclick="switchTab('login')">Back to Login</button>
                        </form>
                    </div>
                </div>
                <!-- Info Card -->
                <div class="info-card">
                    <h3>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke- linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                        Why Choose VisionMate?
                    </h3>
                    <ul class="features-list">
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0
24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke- linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Access your eye health records anytime
                        </li>
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0
24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke- linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Schedule appointments with your eye care provider
                        </li>
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0
24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke- linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Receive prescription reminders and eye care tips
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </main>
    <!-- Footer -->
    <footer>
        <div class="container footer-content">
            <div class="footer-logo">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24
24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke- linejoin="round">
                    <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274
4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
                <span>VisionMate</span>
            </div>
            <div class="copyright">
                &copy; 2025 VisionMate. All rights reserved.
            </div>
        </div>
    </footer>
    <script>
        function switchTab(tabId) {// Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            // Deactivate all tab triggers
            document.querySelectorAll('.tab-trigger').forEach(trigger => {
                trigger.classList.remove('active');
            });
            // Activate selected tab
            document.getElementById(tabId + '-tab').classList.add('active');
            // Activate selected tab trigger (using index, 0 for login, 1 for register)
            const index = tabId === 'login' ? 0 : 1;
            document.querySelectorAll('.tab-trigger')[index].classList.add('active');
            // Update card title
            document.getElementById('card-title').textContent =
                tabId === 'login' ? 'Patient Login' : 'Patient Registration';
        }
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
        // Form submission handlers (prevents default form submission)
        // document.getElementById('login-form').addEventListener('submit', function (event) {
        //     event.preventDefault();
        //     const username = document.getElementById('login-username').value;
        //     const password = document.getElementById('login-password').value;
        //     console.log('Login attempt:', { username, password });
        //     // Add your login logic here
        // });
        // document.getElementById('register-form').addEventListener('submit', function (event) {
        //     event.preventDefault();
        //     const username = document.getElementById('register-username').value;
        //     const password = document.getElementById('register-password').value;
        //     const confirmPassword = document.getElementById('confirm-password').value;
        //     if (password !== confirmPassword) {
        //         alert('Passwords do not match!');
        //         return;
        //     }
        //     console.log('Registration attempt:', { username, password });
        //     // Add your registration logic here
        // });
        </script>
</body>

</html>