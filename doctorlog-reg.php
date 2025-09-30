<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VisionMate - Doctor Portal</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap
 " rel="stylesheet">
  <style>
    :root {
      --primary: #005b96;
      --primary-hover: rgba(0, 91, 150, 0.9);
      --secondary: #e0f7fa;
      --accent: #ffeb3b;
      --accent-hover: rgba(255, 235, 59, 0.9);
      --white: #ffffff;
      --gray-100: #f3f4f6;
      --gray-200: #e5e7eb;
      --gray-400: #9ca3af;
      --gray-500: #6b7280;
      --gray-600: #4b5563;
      --gray-700: #374151;
      --red-500: #ef4444;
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

    .auth-container {
      display: grid;
      grid-template-columns: 1fr;
      gap: 2rem;
      max-width: 1000px;
      margin: 0 auto;
    }

    @media (min-width: 768px) {
      .auth-container {
        grid-template-columns: 1fr 1fr;
      }
    }

    .auth-card {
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
      padding: 2rem;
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

    .error-message {
      color: var(--red-500);
      font-size: 0.75rem;
      margin-top: 0.25rem;
    }

    .checkbox-container {
      display: flex;
      margin-bottom: 1.5rem;
    }

    .checkbox-container input {
      margin-right: 0.5rem;
    }

    .checkbox-container label {
      font-size: 0.875rem;
      color: var(--gray-600);
    }

    .checkbox-container a {
      color: var(--primary);
      text-decoration: none;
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

    .btn-accent {
      background-color: var(--accent);
      color: var(--primary);
    }

    .btn-accent:hover {
      background-color: var(--accent-hover);
    }

    .btn-primary {
      background-color: var(--primary);
      color: var(--white);
    }

    .btn-primary:hover {
      background-color: var(--primary-hover);
    }

    .btn-outline {
      background-color: transparent;
      border: 1px solid var(--gray-200);
      color: var(--gray-600);
    }

    .btn-outline:hover {
      background-color: var(--gray-100);
    }

    /* Doctor Info */
    .doctor-info {
      display: flex;
      flex-direction: column;
      height: 100%;
      justify-content: center;
      padding: 2rem;
    }

    .doctor-info h2 {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 1rem;
    }

    .doctor-info p {
      color: var(--gray-600);
      margin-bottom: 1.5rem;
      line-height: 1.6;
    }

    .benefits-list {
      list-style: none;
      margin-bottom: 1.5rem;
    }

    .benefits-list li {
      display: flex;
      align-items: flex-start;
      margin-bottom: 0.75rem;
      color: var(--gray-600);
    }

    .benefits-list svg {
      color: var(--primary);
      margin-right: 0.5rem;
      flex-shrink: 0;
    }

    .doctor-illustration {
      margin: 2rem 0;
      text-align: center;
    }

    .doctor-illustration svg {
      width: 150px;
      height: 150px;
      color: var(--primary);
    }

    .credential-note {
      background-color: var(--gray-100);
      border-left: 4px solid var(--primary);
      padding: 1rem;
      margin-top: 1.5rem;
      border-radius: 0 0.25rem 0.25rem 0;
    }

    .credential-note h4 {
      color: var(--primary);
      margin-bottom: 0.5rem;
      font-size: 1rem;
    }

    .credential-note p {
      margin-bottom: 0;
      font-size: 0.875rem;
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
      <div class="auth-container">
        <!-- Auth Card -->
        <div class="auth-card">
          <div class="card-header">
            <h2>
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 
24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                <path d="M19 12h4"></path>
                <path d="M16 7h7"></path>
              </svg>
              <span id="card-title">Doctor Portal</span>
            </h2>
          </div>

          <div class="tabs">
            <button class="tab-trigger active" onclick="switchTab('login')">Sign In</button>
            <button class="tab-trigger" onclick="switchTab('register')">Sign Up</button>
          </div>

          <!-- Login Tab -->
          <div id="login-tab" class="tab-content active">
            <form id="login-form" action="db_pages/doctor_login.php" method="POST">
              <div class="form-item">
                <label class="form-label" for="login-email">Email or License Number</label>
                <div class="input-container">
                  <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="16" rx="2" ry="2"></rect>
                    <line x1="12" y1="2" x2="12" y2="4"></line>
                    <line x1="12" y1="20" x2="12" y2="22"></line>
                    <line x1="2" y1="12" x2="4" y2="12"></line>
                    <line x1="20" y1="12" x2="22" y2="12"></line>
                  </svg>
                  <input class="form-input" type="text" name="login_identifier" id="login-email" placeholder="Enter your email or license number">
                </div>
              </div>

              <div class="form-item">
                <label class="form-label" for="login-password">Password</label>
                <div class="input-container">
                  <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                  </svg>
                  <input class="form-input" type="password" name="password" id="login-password" placeholder="Enter your password">
                  <button type="button" class="password-toggle" onclick="togglePassword('login password')">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0  0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke linejoin="round">
                      <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7 1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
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

              <button type="submit" class="btn btn-primary">Sign In</button>
              <button type="button" class="btn btn-outline" onclick="switchTab('register')">Create New Account</button>
            </form>
          </div>

          <!-- Register Tab -->
          <div id="register-tab" class="tab-content">
            <form id="register-form" action="db_pages/doctor_register.php" method="POST">
              <div class="form-item">
                <label class="form-label" for="full-name">Full Name</label>
                <div class="input-container">
                  <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                  </svg>
                  <input class="form-input" type="text" name="full_name" id="full-name" placeholder="Enter your full name" required>
                </div>
              </div>

              <div class="form-item">
                <label class="form-label" for="license-number">Medical License Number</label>
                <div class="input-container">
                  <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                  </svg>
                  <input class="form-input" type="text" name="license_number" id="license-number" placeholder="Enter your medical license number" required>
                </div>
              </div>

              <div class="form-item">
                <label class="form-label" for="specialty">Specialty</label>
                <div class="input-container">
                  <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7 1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                  </svg>
                  <select class="form-input" name="specialty" id="specialty" required>
                    <option value="" disabled selected>Select your specialty</option>
                    <option value="ophthalmologist">Ophthalmologist</option>
                    <option value="optometrist">Optometrist</option>
                    <option value="optician">Optician</option>
                    <option value="ocularist">Ocularist</option>
                    <option value="orthoptist">Orthoptist</option>
                  </select>
                </div>
              </div>

              <div class="form-item">
                <label class="form-label" for="email">Email Address</label>
                <div class="input-container">
                  <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0 1.1.9-2 2-2z"></path>
                    <polyline points="22,6 12,13 2,6"></polyline>
                  </svg>
                  <input class="form-input" type="email" name="email" id="email" placeholder="Enter your professional email" required>
                </div>
              </div>

              <div class="form-item">
                <label class="form-label" for="password">Password</label>
                <div class="input-container">
                  <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                  </svg>
                  <input class="form-input" type="password" name="password" id="password" placeholder="Create a password" required>
                  <button type="button" class="password-toggle" onclick="togglePassword('password')">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke linejoin="round">
                      <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7 1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                      <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                  </button>
                </div>
                <div class="error-message" id="password-error"></div>
              </div>

              <div class="form-item">
                <label class="form-label" for="confirm-password">Confirm Password</label>
                <div class="input-container">
                  <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                  </svg>
                  <input class="form-input" type="password" name="confirm_password" id="confirm-password" placeholder="Confirm your password"
                    required>
                  <button type="button" class="password-toggle" onclick="togglePassword('confirm-password')">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke linejoin="round">
                      <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7 1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                      <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                  </button>
                </div>
                <div class="error-message" id="confirm-password-error"></div>
              </div>

              <div class="checkbox-container">
                <input type="checkbox" name="terms" id="terms" required>
                <label for="terms">I agree to VisionMate's <a href="#">Terms of Service</a> and
                  <a href="#">Privacy Policy</a></label>
              </div>

              <button type="submit" class="btn btn-accent">Create Doctor Account</button>
              <button type="button" class="btn btn-outline" onclick="switchTab('login')">Already
                have an account? Sign In</button>
            </form>
          </div>
        </div>

        <!-- Doctor Info -->
        <div class="doctor-info">
          <h2>Welcome to VisionMate Doctor Portal</h2>
          <p>Join our platform to connect with patients, manage appointments, and provide
            virtual consultations for eye care.</p>

          <div class="doctor-illustration">
            <svg xmlns="http://www.w3.org/2000/svg" width="150" height="150" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke linejoin="round">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
              <rect x="9" y="9" width="6" height="6"></rect>
              <line x1="9" y1="15" x2="15" y2="15"></line>
            </svg>
          </div>

          <h3 style="color: var(--primary); font-size: 1.25rem; margin-bottom: 1rem;">Benefits
            for Eye Care Professionals</h3>
          <ul class="benefits-list">
            <li>
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
              Streamlined patient management and scheduling
            </li>
            <li>
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
              Secure electronic medical records access
            </li>
            <li>
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
              Integrated telemedicine capabilities
            </li>
            <li>
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
              Digital prescription management
            </li>
            <li>
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
              Improved patient communication tools
            </li>
          </ul>

          <div class="credential-note">
            <h4>Credential Verification</h4>
            <p>VisionMate verifies all doctor credentials to ensure the highest standards of care.
              Your medical license will be verified during registration.</p>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer>
    <div class="container footer-content">
      <div class="footer-logo">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke linejoin="round">
          <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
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
    function switchTab(tabId) {
      // Hide all tab contents 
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
    }

    function togglePassword(inputId) {
      const input = document.getElementById(inputId);
      input.type = input.type === 'password' ? 'text' : 'password';
    }

    // Form validation 
    document.getElementById('register-form').addEventListener('submit', function (event) {
      event.preventDefault();
      let isValid = true;

      // Password validation 
      const password = document.getElementById('password').value;
      if (password.length < 8) {
        document.getElementById('password-error').textContent = 'Password must be at least 8 haracters'; 
        isValid = false;
      } else {
        document.getElementById('password-error').textContent = '';
      }

      // Confirm password validation 
      const confirmPassword = document.getElementById('confirm-password').value;
      if (password !== confirmPassword) {
        document.getElementById('confirm-password-error').textContent = 'Passwords do not match'; 
        isValid = false;
      } else {
        document.getElementById('confirm-password-error').textContent = '';
      }

      if (isValid) {
        // alert('Registration submitted. Your account will be active after credential verification.');
        document.getElementById('register-form').submit();
      }
    });

    // Login form submission 
    document.getElementById('login-form').addEventListener('submit', function (event) {
      event.preventDefault();
      const username = document.getElementById('login-email').value;
      const password = document.getElementById('login-password').value;

      // alert('Signing in to doctor portal...');
      document.getElementById('login-form').submit();
    }); 
  </script>
</body>

</html>