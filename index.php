<!DOCTYPE html> 
<html lang="en"> 
<head> 
  <meta charset="UTF-8"> 
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
  <title>VisionMate - Eye Health & Protection</title> 
  <link 
href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=s
 wap" rel="stylesheet"> 
  <style> 
    :root { 
      --primary: #005b96; /* Dark blue for header and buttons */ 
      --primary-hover: rgba(0, 91, 150, 0.9); 
      --secondary: #e0f7fa; /* Light blue background */ 
      --accent: #ffeb3b; /* Yellow for registration buttons */ 
      --accent-hover: rgba(255, 235, 59, 0.9); 
      --white: #ffffff; 
      --gray-100: #f3f4f6; 
      --gray-200: #e5e7eb; 
      --gray-300: #d1d5db; 
      --gray-400: #9ca3af; 
      --gray-500: #6b7280; 
      --gray-600: #4b5563; 
      --gray-700: #374151; 
    } 
     
    * { 
      margin: 0; 
      padding: 0; 
      box-sizing: border-box; 
      font-family: 'Inter', sans-serif; 
    } 
     
    body { 
      min-height: 100vh; 
      background-color: var(--secondary); /* Light blue background */ 
      color: var(--gray-700); 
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

     
    .hero { 
      position: relative; 
      height: 60vh; 
      overflow: hidden; 
      margin-bottom: 2rem; 
    } 
     
    .hero-image { 
      width: 100%; 
      height: 100%; 
      object-fit: cover; 
      filter: brightness(0.7); 
    } 
     
    .hero-content { 
      position: absolute; 
      top: 0; 
      left: 0; 
      width: 100%; 
      height: 100%; 
      display: flex; 
      flex-direction: column; 
      justify-content: center; 
      align-items: center; 
      text-align: center; 
      padding: 0 1rem; 
      color: var(--white); 
    } 
     
    .hero-title { 
      font-size: 3rem; 
      font-weight: 800; 
      line-height: 1.2; 
      margin-bottom: 1rem; 
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); 
    } 
     
    .hero-subtitle { 
      font-size: 1.25rem; 
      margin-bottom: 2rem; 
      max-width: 700px; 
      text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3); 
    } 
     
    .services { 
      max-width: 800px; 
      margin: 0 auto; 
      padding: 2rem 1rem; 
      background-color: var(--white); 
      border-radius: 0.5rem; 
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); 
    } 
     
    .service-card { 
      display: flex; 
      align-items: center; 
      padding: 1.5rem 0; 
      border-bottom: 1px solid var(--gray-200); 
    } 
     
    .service-card:last-child { 
      border-bottom: none; 
    } 
     
    .service-icon { 
      width: 3rem; 
      height: 3rem; 
      margin-right: 1.5rem; 
      display: flex; 
      align-items: center; 
      justify-content: center; 
      color: var(--primary); /* Dark blue icons */ 
      flex-shrink: 0; 
    } 
     
    .service-content h3 { 
      font-size: 1.25rem; 
      font-weight: 600; 
      color: var(--gray-700); 
      margin-bottom: 0.5rem; 
    } 
     
    .service-content p { 
      color: var(--gray-500); 
      font-size: 0.95rem; 
    } 
     
    .mobile-nav { 
      position: fixed; 
      bottom: 0; 
      left: 0; 
      right: 0; 
      background-color: var(--white); 
      border-top: 1px solid var(--gray-200); 
      display: flex; 
      justify-content: space-around; 
      padding: 0.75rem 0; 
    } 
     
    .nav-item { 
      display: flex; 
      flex-direction: column; 
      align-items: center; 
      text-decoration: none; 
      color: var(--gray-500); 
      font-size: 0.75rem; 
    } 
     
    .nav-item.active { 
      color: var(--primary); /* Dark blue for active nav item */ 
    } 
     
    .nav-icon { 
      margin-bottom: 0.25rem; 
    } 
     
    .button-section { 
      padding: 2rem 1rem; 
      text-align: center; 
      max-width: 800px; 
      margin: 0 auto; 
    } 
     
    .btn { 
      display: inline-block; 
      padding: 0.75rem 1.5rem; 
      border-radius: 0.375rem; 
      font-weight: 500; 
      text-decoration: none; 
      margin: 0 0.5rem 1rem 0.5rem; 
      transition: background-color 0.2s, transform 0.1s; 
      cursor: pointer; 
    } 
     
    .btn:active { 
      transform: translateY(1px); 
    } 
     
    .btn-primary { 
      background-color: var(--primary); /* Dark blue buttons */ 
      color: var(--white); 
      border: none; 
    } 
     
    .btn-primary:hover { 
      background-color: var(--primary-hover); 
    } 
     
    .btn-accent { 
      background-color: var(--accent); /* Yellow registration buttons */ 
      color: var(--primary); /* Dark blue text on yellow buttons */ 
      border: none; 
    } 
     
    .btn-accent:hover { 
      background-color: var(--accent-hover); 
    } 
     
    @media (min-width: 768px) { 
      .hero-title { 
        font-size: 4rem; 
      } 
       
      .hero-subtitle { 
        font-size: 1.5rem; 
      } 
    } 
     
    /* For demo purposes, creating a personalized hero image with CSS */ 
    .demo-hero-bg { 
      background-color: #2c2c2c; 
      position: relative; 
      height: 100%; 
      width: 100%; 
    } 
     
    .window-frame { 
      position: absolute; 
      left: 0; 
      top: 0; 
      width: 45%; 
      height: 100%; 
      border-right: 8px solid #1a1a1a; 
      background: linear-gradient(135deg, #3a3a3a 0%, #2a2a2a 100%); 
    } 
     
    .silhouette { 
      position: absolute; 
      bottom: 10%; 
      left: 45%; 
      width: 20%; 
      height: 30%; 
      background: #000; 
      border-radius: 10% 10% 0 0; 
    } 
     
    .silhouette::after { 
      content: ''; 
      position: absolute; 
      top: -60%; 
      left: 20%; 
      width: 60%; 
      height: 60%; 
      background: #000; 
      border-radius: 50% 50% 0 0; 
    } 
     
    .tree { 
      position: absolute; 
      right: 15%; 
      bottom: 0; 
      width: 15%; 
      height: 50%; 
      background: #000; 
      clip-path: polygon(50% 0%, 25% 50%, 0% 100%, 100% 100%, 75% 50%); 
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
 
  <!-- Hero Section --> 
  <section class="hero"> 
    <div class="demo-hero-bg"> 
      <div class="window-frame"></div> 
      <div class="silhouette"></div> 
      <div class="tree"></div> 
    </div> 
    <div class="hero-content"> 
      <h1 class="hero-title">Blue light is<br>everywhere. Protect<br>your eyes from it.</h1> 
      <p class="hero-subtitle">Get the best tips for eye care and vision health.</p> 
    </div> 
  </section> 
 
  <!-- Services Section --> 
  <section class="services"> 
    <div class="service-card"> 
      <div class="service-icon"> 
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"> 
          <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path> 
          <circle cx="12" cy="12" r="3"></circle> 
        </svg> 
      </div> 
      <div class="service-content"> 
        <h3>Tips & Tricks</h3> 
        <p>Learn how to protect your eyes from blue light</p> 
      </div> 
    </div> 
     
    <div class="service-card"> 
      <div class="service-icon"> 
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"> 
          <circle cx="6" cy="12" r="4"></circle> 
          <circle cx="18" cy="12" r="4"></circle> 
          <line x1="6" y1="16" x2="18" y2="16"></line> 
        </svg> 
      </div> 
      <div class="service-content"> 
        <h3>Vision Test</h3> 
        <p>Test your vision in 5 minutes</p> 
      </div> 
    </div> 
     
    <div class="service-card"> 
      <div class="service-icon"> 
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"> 
          <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect> 
          <line x1="16" y1="2" x2="16" y2="6"></line> 
          <line x1="8" y1="2" x2="8" y2="6"></line> 
          <line x1="3" y1="10" x2="21" y2="10"></line> 
        </svg> 
      </div> 
      <div class="service-content"> 
        <h3>Book an Appointment</h3> 
        <p>Find an optometrist near you</p> 
      </div> 
    </div> 
  </section> 
</body> 
</html> 