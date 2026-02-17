<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mega Brand Billboard Advertising</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #0b1d3a;
      --primary-light: #1a2f57;
      --accent: #ffae00;
      --accent-dark: #e69a00;
      --text: #333333;
      --text-light: #666666;
      --white: #ffffff;
      --light-bg: #f8f9fa;
      --card-bg: #1c1c1c;
      --card-bg-light: #2a2a2a;
      --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      --shadow-hover: 0 8px 32px rgba(0, 0, 0, 0.12);
      --transition: all 0.3s ease;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }
    
    body {
      background-color: var(--white);
      color: var(--text);
      line-height: 1.6;
      overflow-x: hidden;
    }
    
    /* Navigation */
    .navbar {
      background-color: var(--primary);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
      color: var(--white);
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      transition: var(--transition);
    }
    
    .navbar.scrolled {
      padding: 0.8rem 2rem;
    }
    
    .logo {
      font-size: 1.8rem;
      font-weight: 800;
      color: var(--white);
      display: flex;
      align-items: center;
    }
    
    .logo span {
      color: var(--accent);
    }
    
    .hamburger {
      display: none;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      width: 36px;
      height: 36px;
      cursor: pointer;
      z-index: 1002;
    }
    
    .hamburger span {
  display: block;
  width: 26px;
  height: 3px;
  margin: 4px 0;
  background: var(--accent);
  border-radius: 2px;
  transition: var(--transition);
    }
    
    .hamburger.active span:nth-child(1) {
      transform: rotate(45deg) translate(6px, 6px);
    }
    
    .hamburger.active span:nth-child(2) {
      opacity: 0;
    }
    
    .hamburger.active span:nth-child(3) {
      transform: rotate(-45deg) translate(5px, -5px);
    }
    
    .nav-links {
      list-style: none;
      display: flex;
      gap: 1.8rem;
      align-items: center;
    }
    
    .nav-links a {
      color: var(--white);
      text-decoration: none;
      font-weight: 500;
      transition: var(--transition);
      padding: 0.5rem 0.8rem;
      border-radius: 4px;
      position: relative;
    }
    
    .nav-links a:after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: 0;
      left: 50%;
      background-color: var(--accent);
      transition: var(--transition);
    }
    
    .nav-links a:hover:after,
    .nav-links a:focus:after {
      width: 100%;
      left: 0;
    }
    
    .nav-links a:hover,
    .nav-links a:focus {
      color: var(--accent);
      outline: none;
    }
    
    .btn {
      padding: 0.8rem 1.5rem;
      background-color: var(--accent);
      color: var(--primary);
      border: none;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
      transition: var(--transition);
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      box-shadow: var(--shadow);
    }
    
    .btn:hover,
    .btn:focus {
      background-color: var(--accent-dark);
      transform: translateY(-2px);
      box-shadow: var(--shadow-hover);
      color: var(--white);
    }
    
    .btn-outline {
      background: transparent;
      border: 2px solid var(--accent);
      color: var(--accent);
    }
    
    .btn-outline:hover,
    .btn-outline:focus {
      background: var(--accent);
      color: var(--primary);
    }
    
    /* Hero Section */
    .hero {
      height: 100vh;
      background: linear-gradient(rgba(11, 29, 58, 0.8), rgba(11, 29, 58, 0.9)), url('images/hero\ billboard.png');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: var(--white);
      padding: 0 1rem;
      margin-top: 80px;
    }
    
    .hero-content {
      max-width: 900px;
    }
    
    .hero-content h1 {
      font-size: 3.5rem;
      margin-bottom: 1.5rem;
      font-weight: 800;
      line-height: 1.2;
    }
    
    .hero-content p {
      font-size: 1.2rem;
      margin-bottom: 2.5rem;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }
    
    .hero-buttons {
      display: flex;
      gap: 1rem;
      justify-content: center;
      flex-wrap: wrap;
    }
    
    /* Sections */
    .section {
      padding: 5rem 2rem;
    }
    
    .section-header {
      text-align: center;
      margin-bottom: 3rem;
    }
    
    .section-header h2 {
      font-size: 2.5rem;
      margin-bottom: 1rem;
      color: var(--primary);
      position: relative;
      display: inline-block;
    }
    
    .section-header h2:after {
      content: '';
      position: absolute;
      width: 60px;
      height: 4px;
      background: var(--accent);
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      border-radius: 2px;
    }
    
    .section-header p {
      color: var(--text-light);
      max-width: 700px;
      margin: 0 auto;
    }
    
    /* Billboard Cards */
    .cards-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 2.5rem;
      margin-top: 2rem;
    }
    
    .card {
      background-color: var(--card-bg);
      color: var(--white);
      border-radius: 12px;
      overflow: hidden;
      box-shadow: var(--shadow);
      transition: var(--transition);
      position: relative;
    }
    
    .card:hover {
      transform: translateY(-10px);
      box-shadow: var(--shadow-hover);
    }
    
    .card-badge {
      position: absolute;
      top: 15px;
      right: 15px;
      background: var(--accent);
      color: var(--primary);
      padding: 0.3rem 0.8rem;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 600;
      z-index: 2;
    }
    
    .card-img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      transition: var(--transition);
    }
    
    .card:hover .card-img {
      transform: scale(1.05);
    }
    
    .card-body {
      padding: 1.5rem;
    }
    
    .card-body h3 {
      font-size: 1.4rem;
      margin-bottom: 0.8rem;
      color: var(--accent);
    }
    
    .card-body p {
      margin-bottom: 1rem;
      color: #ccc;
    }
    
    .card-features {
      display: flex;
      gap: 1rem;
      margin-bottom: 1.2rem;
    }
    
    .card-feature {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      font-size: 0.9rem;
      color: #aaa;
    }
    
    .card-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 1.5rem;
      border-top: 1px solid #444;
      background: var(--card-bg-light);
    }
    
    .card-price {
      font-weight: 700;
      color: var(--accent);
    }
    
    /* About Section */
    .about-section {
      background-color: var(--light-bg);
    }
    
    .about-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 3rem;
      align-items: center;
    }
    
    .about-image {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: var(--shadow);
    }
    
    .about-image img {
      width: 100%;
      height: auto;
      display: block;
      transition: var(--transition);
    }
    
    .about-image:hover img {
      transform: scale(1.03);
    }
    
    .about-text h2 {
      font-size: 2.2rem;
      margin-bottom: 1.5rem;
      color: var(--primary);
    }
    
    .about-text p {
      margin-bottom: 1.2rem;
      color: var(--text-light);
    }
    
    .about-stats {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.5rem;
      margin-top: 2rem;
    }
    
    .stat-item {
      text-align: center;
      padding: 1.5rem;
      background: var(--white);
      border-radius: 8px;
      box-shadow: var(--shadow);
    }
    
    .stat-number {
      font-size: 2.2rem;
      font-weight: 800;
      color: var(--accent);
      margin-bottom: 0.5rem;
    }
    
    .stat-text {
      font-size: 0.9rem;
      color: var(--text-light);
    }
    
    /* Services Section */
    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
    }
    
    .service-card {
      background: var(--white);
      padding: 2.5rem 2rem;
      border-radius: 12px;
      text-align: center;
      box-shadow: var(--shadow);
      transition: var(--transition);
      border-bottom: 4px solid transparent;
    }
    
    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-hover);
      border-bottom-color: var(--accent);
    }
    
    .service-icon {
      width: 70px;
      height: 70px;
      background: rgba(255, 174, 0, 0.1);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.5rem;
      font-size: 2rem;
      color: var(--accent);
    }
    
    .service-card h3 {
      font-size: 1.3rem;
      margin-bottom: 1rem;
      color: var(--primary);
    }
    
    .service-card p {
      color: var(--text-light);
    }
    
    /* Footer */
    footer {
      background-color: var(--primary);
      color: var(--white);
      padding: 4rem 2rem 2rem;
    }
    
    .footer-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 3rem;
      max-width: 1200px;
      margin: 0 auto;
    }
    
    .footer-logo {
      font-size: 1.8rem;
      font-weight: 800;
      margin-bottom: 1rem;
      color: var(--white);
    }
    
    .footer-logo span {
      color: var(--accent);
    }
    
    .footer-about p {
      margin-bottom: 1.5rem;
      color: #ccc;
    }
    
    .footer-heading {
      font-size: 1.2rem;
      margin-bottom: 1.5rem;
      color: var(--white);
      position: relative;
      padding-bottom: 0.5rem;
    }
    
    .footer-heading:after {
      content: '';
      position: absolute;
      width: 40px;
      height: 3px;
      background: var(--accent);
      bottom: 0;
      left: 0;
    }
    
    .footer-links {
      list-style: none;
    }
    
    .footer-links li {
      margin-bottom: 0.8rem;
    }
    
    .footer-links a {
      color: #ccc;
      text-decoration: none;
      transition: var(--transition);
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .footer-links a:hover {
      color: var(--accent);
      transform: translateX(5px);
    }
    
    .social-media {
      display: flex;
      gap: 1rem;
      margin-top: 1.5rem;
    }
    
    .social-media a {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: var(--primary-light);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: var(--transition);
    }
    
    .social-media a:hover {
      background: var(--accent);
      transform: translateY(-3px);
    }
    
    .social-media img {
      width: 20px;
      height: 20px;
    }
    
    .copyright {
      text-align: center;
      margin-top: 3rem;
      padding-top: 2rem;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      color: #999;
    }
    
    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes float {
      0% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
      100% { transform: translateY(0); }
    }
    
    .animate {
      opacity: 0;
      transform: translateY(30px);
      transition: opacity 0.8s ease, transform 0.8s ease;
    }
    
    .animate.visible {
      opacity: 1;
      transform: translateY(0);
    }
    
    .float-animation {
      animation: float 5s ease-in-out infinite;
    }
    
    /* Responsive Styles */
    @media (max-width: 992px) {
      .hero-content h1 {
        font-size: 2.8rem;
      }
      
      .nav-links {
  position: fixed;
  top: 0;
  right: -100%;
  width: 280px;
  height: 100vh;
  background: var(--primary);
  flex-direction: column;
  align-items: flex-start;
  justify-content: flex-start;
  padding: 2rem;
  gap: 1.5rem;
  transition: var(--transition);
  z-index: 1001;
      }
      
      .nav-links.active {
        right: 0;
        box-shadow: -5px 0 25px rgba(0, 0, 0, 0.15);
      }
      
      .hamburger {
        display: flex;
      }
      
      .about-stats {
        grid-template-columns: 1fr;
      }
    }
    
    @media (max-width: 768px) {
      .navbar {
        padding: 1rem;
      }
      
      .hero-content h1 {
        font-size: 2.2rem;
      }
      
      .hero-content p {
        font-size: 1rem;
      }
      
      .hero-buttons {
        flex-direction: column;
        align-items: center;
      }
      
      .section {
        padding: 3rem 1.5rem;
      }
      
      .section-header h2 {
        font-size: 2rem;
      }
      
      .card {
        max-width: 400px;
        margin: 0 auto;
      }
    }
    
    @media (max-width: 480px) {
      .hero-content h1 {
        font-size: 1.8rem;
      }
      
      .logo {
        font-size: 1.5rem;
      }
      
      .btn {
        padding: 0.7rem 1.2rem;
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>
  <!-- Navigation -->
  <header>
    <nav class="navbar">
      <div class="logo" aria-label="Mega Brand Logo">
        <img src="images/logo.png" alt="Mega Brand Logo" style="height:144px;vertical-align:middle;">
      </div>
      <div class="hamburger" id="hamburger">
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
      </div>
      <ul class="nav-links" id="navLinks">
        <li><a href="index.php" aria-label="Home">Home</a></li>
        <li><a href="billboard.php" aria-label="Billboards">Billboards</a></li>
        <li><a href="#about" aria-label="About">About</a></li>
        <li><a href="#services" aria-label="Services">Services</a></li>
        <li><a href="#contact" aria-label="Contact">Contact</a></li>
        <!-- Move navigation buttons inside the menu for mobile -->
        <li class="nav-buttons-mobile">
          <?php if (isset($_SESSION['user_id'])): ?>
            <a href="user_dashboard.php" class="btn">
              <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="php/logout.php" class="btn btn-outline">Logout</a>
          <?php else: ?>
            <a href="login.html" class="btn">Login</a>
            <a href="signup.html" class="btn btn-outline">Sign Up</a>
          <?php endif; ?>
        </li>
      </ul>
      <!-- Keep navigation buttons for desktop -->
      <div class="nav-buttons-desktop">
        <?php /* Desktop dashboard/logout removed as requested */ ?>
      </div>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content animate">
      <h1>MAXIMIZE YOUR BRAND'S VISIBILITY</h1>
      <p>Strategic billboard advertising solutions that drive results and elevate your brand presence</p>
      <div class="hero-buttons">
        <a href="billboard.php" class="btn"><i class="fas fa-billboard"></i> Explore Billboards</a>
        <a href="#contact" class="btn btn-outline"><i class="fas fa-phone-alt"></i> Contact Us</a>
      </div>
    </div>
  </section>

  <!-- Billboards Section -->
  <section class="section" id="billboards">
    <div class="section-header animate">
      <h2>Premium Billboard Locations</h2>
      <p>Strategic placements in high-traffic areas to maximize your brand exposure</p>
    </div>
    
    <div class="cards-container">
      <!-- Billboard 1 -->
      <div class="card animate">
        <div class="card-badge">Popular</div>
        <img src="images/Picture1.png" alt="Billboard 1" class="card-img">
        <div class="card-body">
          <h3>City Center Billboard</h3>
          <p>Prime location in the heart of the city with high visibility and traffic</p>
          <div class="card-features">
            <span class="card-feature"><i class="fas fa-eye"></i> 50K+ daily views</span>
            <span class="card-feature"><i class="fas fa-car"></i> High traffic</span>
          </div>
          <p><i class="fas fa-map-marker-alt"></i> ABUJA – ALONG BALLA MOHAMMED ROAD FTT NNPC GUZAPE</p>
          <p><i class="fas fa-ruler-combined"></i> BOARD SIZE: 25FT X 15FT</p>
        </div>
        <div class="card-footer">
          <div class="card-price">From $999/month</div>
          <?php if (isset($_SESSION['user_id'])): ?>
            <a href="booking.php?location=ABUJA%20%E2%80%93%20ALONG%20BALLA%20MOHAMMED%20ROAD%20FTT%20NNPC%20GUZAPE" class="btn">Book Now</a>
          <?php else: ?>
            <a href="signup.html" class="btn">Book Now</a>
          <?php endif; ?>
        </div>
      </div>
      
      <!-- Billboard 2 -->
      <div class="card animate">
        <img src="images/Picture2.png" alt="Billboard 2" class="card-img">
        <div class="card-body">
          <h3>Highway Billboard</h3>
          <p>Perfect for reaching commuters and long-distance travelers</p>
          <div class="card-features">
            <span class="card-feature"><i class="fas fa-eye"></i> 45K+ daily views</span>
            <span class="card-feature"><i class="fas fa-highway"></i> Major highway</span>
          </div>
          <p><i class="fas fa-map-marker-alt"></i> ABUJA – ALONG MURTALA MOHAMMED WAY BY MPAPE JUNCTION</p>
          <p><i class="fas fa-ruler-combined"></i> BOARD SIZE: 32FT X 20FT</p>
        </div>
        <div class="card-footer">
          <div class="card-price">From $1,199/month</div>
          <?php if (isset($_SESSION['user_id'])): ?>
            <a href="booking.php?location=ABUJA%20%E2%80%93%20ALONG%20MURTALA%20MOHAMMED%20WAY%20BY%20MPAPE%20JUNCTION" class="btn">Book Now</a>
          <?php else: ?>
            <a href="signup.html" class="btn">Book Now</a>
          <?php endif; ?>
        </div>
      </div>
      
      <!-- Billboard 3 -->
      <div class="card animate">
        <img src="images/Picture3.png" alt="Billboard 3" class="card-img">
        <div class="card-body">
          <h3>Event Center Billboard</h3>
          <p>Ideal for promoting events, concerts, and special occasions</p>
          <div class="card-features">
            <span class="card-feature"><i class="fas fa-eye"></i> 35K+ daily views</span>
            <span class="card-feature"><i class="fas fa-calendar-alt"></i> Event area</span>
          </div>
          <p><i class="fas fa-map-marker-alt"></i> ABUJA – LADI KWALI BY CONSTANTINE STREET FTT SHERATON HOTEL</p>
          <p><i class="fas fa-ruler-combined"></i> BOARD SIZE: 25FT X 15FT</p>
        </div>
        <div class="card-footer">
          <div class="card-price">From $899/month</div>
          <?php if (isset($_SESSION['user_id'])): ?>
            <a href="booking.php?location=ABUJA%20%E2%80%93%20LADI%20KWALI%20BY%20CONSTANTINE%20STREET%20FTT%20SHERATON%20HOTEL" class="btn">Book Now</a>
          <?php else: ?>
            <a href="signup.html" class="btn">Book Now</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    
    <div style="text-align: center; margin-top: 3rem;" class="animate">
      <a href="billboard.php" class="btn"><i class="fas fa-billboard"></i> View All Billboards</a>
    </div>
  </section>

  <!-- About Section -->
  <section class="section about-section" id="about">
    <div class="section-header animate">
      <h2>Why Choose Mega Brand</h2>
      <p>We deliver exceptional outdoor advertising solutions with measurable results</p>
    </div>
    
    <div class="about-content">
      <div class="about-image animate">
        <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="About Mega Brand">
      </div>
      
      <div class="about-text animate">
        <h2>Your Partner in Outdoor Advertising</h2>
        <p>Mega Brand is a leading force in outdoor advertising, dedicated to helping businesses of all sizes reach their target audience through strategic billboard placements. With years of experience and a network of premium locations, we ensure your brand gets the visibility it deserves.</p>
        <p>Our team of experts works closely with clients to design, install, and manage impactful advertising campaigns that deliver results.</p>
        
        <div class="about-stats">
          <div class="stat-item animate">
            <div class="stat-number">500+</div>
            <div class="stat-text">Happy Clients</div>
          </div>
          <div class="stat-item animate">
            <div class="stat-number">120+</div>
            <div class="stat-text">Billboard Locations</div>
          </div>
          <div class="stat-item animate">
            <div class="stat-number">98%</div>
            <div class="stat-text">Client Satisfaction</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section class="section" id="services">
    <div class="section-header animate">
      <h2>Our Services</h2>
      <p>Comprehensive advertising solutions tailored to your business needs</p>
    </div>
    
    <div class="services-grid">
      <div class="service-card animate">
        <div class="service-icon">
          <i class="fas fa-billboard"></i>
        </div>
        <h3>Billboard Rentals</h3>
        <p>Get access to premium billboard placements in major cities and high-traffic areas.</p>
      </div>
      
      <div class="service-card animate">
        <div class="service-icon">
          <i class="fas fa-paint-brush"></i>
        </div>
        <h3>Custom Advertising</h3>
        <p>We help you create compelling ads that match your brand identity and campaign goals.</p>
      </div>
      
      <div class="service-card animate">
        <div class="service-icon">
          <i class="fas fa-tools"></i>
        </div>
        <h3>Design & Installation</h3>
        <p>Our expert team provides full design, production, and installation services.</p>
      </div>
      
      <div class="service-card animate">
        <div class="service-icon">
          <i class="fas fa-chart-line"></i>
        </div>
        <h3>Campaign Management</h3>
        <p>Track, manage, and optimize your advertising campaigns for maximum ROI.</p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer id="contact">
    <div class="footer-content">
      <div class="footer-about">
        <div class="footer-logo">MEGA <span>BRAND</span></div>
        <p>We provide strategic outdoor advertising solutions that help businesses reach their target audience and achieve their marketing goals.</p>
        <div class="social-media">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
      
      <div class="footer-links">
        <h3 class="footer-heading">Quick Links</h3>
        <ul>
          <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
          <li><a href="billboard.php"><i class="fas fa-chevron-right"></i> Billboards</a></li>
          <li><a href="#about"><i class="fas fa-chevron-right"></i> About Us</a></li>
          <li><a href="#services"><i class="fas fa-chevron-right"></i> Services</a></li>
          <li><a href="#contact"><i class="fas fa-chevron-right"></i> Contact</a></li>
        </ul>
      </div>
      
      <div class="footer-links">
        <h3 class="footer-heading">Contact Info</h3>
        <ul>
          <li><a href="#"><i class="fas fa-map-marker-alt"></i> 123 Advertising Street, Abuja</a></li>
          <li><a href="tel:+1234567890"><i class="fas fa-phone"></i> +123 456 7890</a></li>
          <li><a href="mailto:info@megabrand.com"><i class="fas fa-envelope"></i> info@megabrand.com</a></li>
          <li><a href="#"><i class="fas fa-clock"></i> Mon-Fri: 9AM - 5PM</a></li>
            <li>
              <a href="https://wa.me/2348038363350" target="_blank" class="btn" style="background-color:#25D366;color:white;display:inline-flex;align-items:center;gap:0.5rem;">
                <i class="fab fa-whatsapp"></i> WhatsApp Us
              </a>
            </li>
        </ul>
      </div>
    </div>
    
    <div class="copyright">
      <p>&copy; 2025 Mega Brand. All rights reserved.</p>
    </div>
  </footer>

  <script>
    // Navigation toggle
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');

    hamburger.addEventListener('click', (e) => {
      e.stopPropagation();
      hamburger.classList.toggle('active');
      navLinks.classList.toggle('active');
    });

    // Close mobile nav when clicking on links
    document.querySelectorAll('.nav-links a').forEach(link => {
      link.addEventListener('click', () => {
        hamburger.classList.remove('active');
        navLinks.classList.remove('active');
      });
    });

    // Close mobile nav when clicking outside
    document.addEventListener('click', (e) => {
      if (!navLinks.contains(e.target) && !hamburger.contains(e.target)) {
        hamburger.classList.remove('active');
        navLinks.classList.remove('active');
      }
    });

    // Close on escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        hamburger.classList.remove('active');
        navLinks.classList.remove('active');
      }
    });
    
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
      const navbar = document.querySelector('.navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });
    
    // Animation on scroll
    const animateElements = document.querySelectorAll('.animate');
    
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });
    
    animateElements.forEach(el => {
      observer.observe(el);
    });
  </script>
</body>
</html>