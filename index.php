<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: home");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SkillBee - Find Verified Services Near You</title>
<link rel="icon" type="image/png" href="assets/images/fav.png">

  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

  <!-- GSAP -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      /* background: linear-gradient(to right, #eef2f3, #8e9eab); */
      overflow-x: hidden;
    }

    .hero {
      height: 100vh;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    .bg-video {
      position: absolute;
      top: 0;
      left: 0;
      min-width: 100%;
      min-height: 100%;
      object-fit: cover;
      z-index: 0;
    }

    .hero::after {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.6);
      z-index: 1;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      color: #fff;
      text-align: center;
    }

    .hero-content h1 {
      font-size: 3.5rem;
      font-weight: bold;
    }

    .hero-content p {
      font-size: 1.25rem;
    }

    .btn-primary {
      background: #00a8ff;
      border: none;
    }

    .navbar {
      background-color: #00000078 !important;
      /* position: fixed; */
      width: 100%;
      /* z-index: 1000; */
    }

    .navbar-brand img {
      width:120px;
      height:40px;
    }

    .menu-btn {
      border: none;
      background: transparent;
      cursor: pointer;
      z-index: 1001;
    }

    .menu-btn span {
      display: block;
      width: 25px;
      height: 3px;
      margin: 5px;
      background: #fff;
      transition: 0.4s;
    }

    .menu-btn.active span:nth-child(1) {
      transform: rotate(45deg) translate(5px, 5px);
    }

    .menu-btn.active span:nth-child(2) {
      opacity: 0;
    }

    .menu-btn.active span:nth-child(3) {
      transform: rotate(-45deg) translate(6px, -6px);
    }

    .side-menu {
      position: fixed;
      top: 0;
      right: -300px;
      height: 100vh;
      width: 300px;
      background-color: rgba(0, 0, 0, 0.9);
      backdrop-filter: blur(10px);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      z-index: 1000;
      transition: right 0.5s ease;
    }

    .side-menu.open {
      right: 0;
    }

    .side-menu a {
      color: #fff;
      font-size: 22px;
      margin: 15px 0;
      text-decoration: none;
      transition: color 0.3s;
    }

    .side-menu a:hover {
      color: #00ffff;
      letter-spacing: 1px;
    }

    .close-btn {
      position: absolute;
      top: 20px;
      right: 20px;
      font-size: 30px;
      background: none;
      border: none;
      color: #fff;
      cursor: pointer;
    }

    .nav-link {
      color: #fff;
      font-weight: 500;
      margin-left: 20px;
      font-size: 18px;
    }

    .nav-link:hover {
      color: #00ffff;
    }

    .btn-banner {
      background: yellow;
      color: black;
      font-weight: bold;
    }

    .btn-banner:hover {
      background: none;
      color: white;
      border: 2px solid white;
      transition: 0.3s ease;
      font-weight: bold;
    }
        .services-show {
      padding: 80px 0;
    }

    .services-show h4 {
      font-weight: 700;
      color: #222;
      margin-bottom: 50px;
    }

    .service-card {
      text-align: center;
    }

    .service-card .card {
      border: none;
      border-radius: 16px;
      padding: 30px 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
      background: #fff;
      transition: 0.3s ease-in-out;
      height: 100%;
    }

    .service-card .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .service-card img {
      width: 100%;
      height: 60px;
      object-fit: contain;
      margin-bottom: 15px;
    }

    .service-card h5 {
      font-size: 17px;
      font-weight: 600;
      margin-top: 10px;
      color: #333;
    }

    @media (max-width: 992px) {
      .col-lg-2 {
        flex: 0 0 auto;
        width: 33.333%;
      }
    }

    @media (max-width: 576px) {
      .col-lg-2 {
        flex: 0 0 auto;
        width: 50%;
      }
    }
    .error p{
        color:red;
        
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar px-4 py-3">
    <a class="navbar-brand" href="index"><img src="assets/images/skillbee.png" alt="SkillBee Logo"></a>
    <div class="ms-auto d-none d-md-block">
      <a href="signup" class="nav-link d-inline-block"><i class="fa fa-user-plus"></i> Sign Up</a>
      <a href="signin" class="nav-link d-inline-block"><i class="fa fa-sign-in"></i> Sign In</a>
    </div>
    <button class="menu-btn ms-3" id="menuToggle">
      <span></span>
      <span></span>
      <span></span>
    </button>
  </nav>

  <!-- Side Menu -->
  <div class="side-menu" id="sideMenu">

    <a href="index">Home</a>
    <a href="signin">My Bookings</a>
    <a href="signin">Services (Explore)</a>
    <a href="signin">Support</a>
    <a href="signup">Sign Up</a>
    <a href="signin">Sign In</a>
  </div>

  <!-- Hero Section with Video Background -->
  <header class="hero">
    <video autoplay muted loop playsinline preload="auto" class="bg-video">
      <source src="assets/videos/banner2.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
    <div class="hero-content container">
      <h1 id="heroText">Welcome to <span style="color:yellow;">SkillBee</span></h1>
      <p class="lead">Book trusted and verified freelancers for your everyday needs</p>
      <a href="signin" class="btn btn-banner btn-lg mt-3 me-2">Explore Services</a>
      <a href="workerregister" class="btn btn-banner btn-lg mt-3">Become a Worker</a>
    </div>
  </header>


  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.2/dist/ScrollTrigger.min.js"></script>

<section class="services-show">
  <div class="container">
    <center>
      <h4>How can i help you? (Select Service)</h4>
    </center>
     <div class="error"><p>Please Login Before use this service (Options Are Disabled)</p></div>
    <div class="row g-4 justify-content-center">
      <!-- 1 -->
      <div class="col-lg-2 col-md-4 col-sm-6 service-card">
        <div class="card">
          <img src="assets/images/plumber.png" alt="Plumber">
          <h5>Plumber</h5>
        </div>
      </div>

      <!-- 2 -->
      <div class="col-lg-2 col-md-4 col-sm-6 service-card">
        <div class="card">
          <img src="assets/images/electrician.png" alt="Electrician">
          <h5>Electrician</h5>
        </div>
      </div>

      <!-- 3 -->
      <div class="col-lg-2 col-md-4 col-sm-6 service-card">
        <div class="card">
          <img src="assets/images/carpenter.png" alt="Carpenter">
          <h5>Carpenter</h5>
        </div>
      </div>

      <!-- 4 -->
      <div class="col-lg-2 col-md-4 col-sm-6 service-card">
        <div class="card">
          <img src="assets/images/mobile.png" alt="Mobile Repair">
          <h5>Mobile Repair</h5>
        </div>
      </div>

      <!-- 5 -->
      <div class="col-lg-2 col-md-4 col-sm-6 service-card">
        <div class="card">
          <img src="assets/images/cleaning.png" alt="Cleaning">
          <h5>Cleaning</h5>
        </div>
      </div>

      <!-- 6 -->
      <div class="col-lg-2 col-md-4 col-sm-6 service-card">
        <div class="card">
          <img src="assets/images/pc.png" alt="PC Repair">
          <h5>PC Repair</h5>
        </div>
      </div>

            <!-- 6 -->
      <div class="col-lg-2 col-md-4 col-sm-6 service-card">
        <div class="card">
          <img src="assets/images/ac.png" alt="PC Repair">
          <h5>AC Technician</h5>
        </div>
      </div>

            <!-- 6 -->
      <div class="col-lg-2 col-md-4 col-sm-6 service-card">
        <div class="card">
          <img src="assets/images/painter.png" alt="PC Repair">
          <h5>Painter</h5>
        </div>
      </div>

            <!-- 6 -->
      <div class="col-lg-2 col-md-4 col-sm-6 service-card">
        <div class="card">
          <img src="assets/images/generator.png" alt="PC Repair">
          <h5>Generator Mechanic</h5>
        </div>
      </div>

            <!-- 6 -->
      <div class="col-lg-2 col-md-4 col-sm-6 service-card">
        <div class="card">
          <img src="assets/images/electric-motor.png" alt="PC Repair">
          <h5>Water Motor Mechanic</h5>
        </div>
      </div>

            <!-- 6 -->
      <div class="col-lg-2 col-md-4 col-sm-6 service-card">
        <div class="card">
          <img src="assets/images/guard.png" alt="PC Repair">
          <h5>Security Guard</h5>
        </div>
      </div>

            <!-- 6 -->
      <div class="col-lg-2 col-md-4 col-sm-6 service-card">
        <div class="card">
          <img src="assets/images/tutoring.png" alt="PC Repair">
          <h5>Home Tutor</h5>
        </div>
      </div>

      <!-- You can add more if needed -->
    </div>
  </div>
</section>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- GSAP Animation -->
<script>
  gsap.registerPlugin(ScrollTrigger);

  gsap.from(".service-card", {
    scrollTrigger: {
      trigger: ".services-show",
      start: "top 85%",
    },
    opacity: 0,
    y: 60,
    duration: 1,
    ease: "power2.out",
    stagger: 0.15
  });
</script>


<!-- How It Works Section -->
<!-- How It Works Section -->
<section id="how-it-works" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold mb-2">How It Works</h2>
      <p class="text-muted fs-5">Simple 3-Step Process to Get Your Service Done</p>
    </div>

    <div class="row g-4">
      <!-- Step 1 -->
      <div class="col-md-4">
        <div class="how-card text-center h-100">
          <div class="how-icon bg-primary text-white mb-4">
            <i class="fas fa-search-location"></i>
          </div>
          <h5 class="fw-semibold mb-2">Choose a Service</h5>
          <p class="text-muted small">Select the service you need from our wide range of options.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-4">
        <div class="how-card text-center h-100">
          <div class="how-icon bg-success text-white mb-4">
            <i class="fas fa-calendar-check"></i>
          </div>
          <h5 class="fw-semibold mb-2">Pick Date & Time</h5>
          <p class="text-muted small">Select your preferred schedule for when you want the service.</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-4">
        <div class="how-card text-center h-100">
          <div class="how-icon bg-danger text-white mb-4">
            <i class="fas fa-tools"></i>
          </div>
          <h5 class="fw-semibold mb-2">Relax & Get It Done</h5>
          <p class="text-muted small">Our verified expert will complete the task at your doorstep.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  gsap.registerPlugin(ScrollTrigger);

  gsap.from(".step-box", {
    opacity: 0,
    y: 50,
    duration: 1,
    stagger: 0.3,
    scrollTrigger: {
      trigger: "#how-it-works",
      start: "top 80%",
    },
  });
</script>
<style>
  .how-card {
  background: #fff;
  border-radius: 16px;
  padding: 30px 20px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.07);
  transition: all 0.3s ease;
}

.how-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
}

.how-icon {
  font-size: 2.5rem;
  width: 70px;
  height: 70px;
  margin: 0 auto 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
}

</style>




<!-- Why Choose Us Section -->
<section id="why-choose-us" class="py-5 bg-white">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Why Choose Us</h2>
      <p class="text-muted fs-5">What makes us different from others</p>
    </div>

    <div class="row g-4">
      <!-- Card 1 -->
      <div class="col-md-4 col-lg-3">
        <div class="choose-card text-center p-4">
          <div class="choose-icon bg-primary text-white mb-3">
            <i class="fas fa-user-shield"></i>
          </div>
          <h6 class="fw-semibold">Verified Professionals</h6>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4 col-lg-3">
        <div class="choose-card text-center p-4">
          <div class="choose-icon bg-success text-white mb-3">
            <i class="fas fa-thumbs-up"></i>
          </div>
          <h6 class="fw-semibold">Top Quality Service</h6>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4 col-lg-3">
        <div class="choose-card text-center p-4">
          <div class="choose-icon bg-danger text-white mb-3">
            <i class="fas fa-clock"></i>
          </div>
          <h6 class="fw-semibold">On Time Arrival</h6>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-4 col-lg-3">
        <div class="choose-card text-center p-4">
          <div class="choose-icon bg-warning text-white mb-3">
            <i class="fas fa-wallet"></i>
          </div>
          <h6 class="fw-semibold">Affordable Prices</h6>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="col-md-4 col-lg-3">
        <div class="choose-card text-center p-4">
          <div class="choose-icon bg-info text-white mb-3">
            <i class="fas fa-shield-alt"></i>
          </div>
          <h6 class="fw-semibold">Secure & Reliable</h6>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="col-md-4 col-lg-3">
        <div class="choose-card text-center p-4">
          <div class="choose-icon bg-secondary text-white mb-3">
            <i class="fas fa-headset"></i>
          </div>
          <h6 class="fw-semibold">24/7 Support</h6>
        </div>
      </div>
    </div>
  </div>
</section>
<style>
    .choose-card {
  background: #f9f9f9;
  border-radius: 14px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
  transition: all 0.3s ease;
}

.choose-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
}

.choose-icon {
  font-size: 2rem;
  width: 60px;
  height: 60px;
  margin: 0 auto 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
}
.city-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
  transition: all 0.3s ease;
}

.city-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
}

</style>
<!-- Cities We Serve Section -->
<section id="cities" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Cities We Serve</h2>
      <p class="text-muted fs-5">Currently serving in major cities of Pakistan</p>
    </div>

    <div class="row g-4 justify-content-center">
      <!-- City Card -->
      <div class="col-md-4 col-lg-3">
        <div class="city-card text-center p-4">
          <i class="fas fa-map-marker-alt fa-2x text-primary mb-3"></i>
          <h5 class="fw-semibold">Karachi</h5>
        </div>
      </div>

      <div class="col-md-4 col-lg-3">
        <div class="city-card text-center p-4">
          <i class="fas fa-map-marker-alt fa-2x text-success mb-3"></i>
          <h5 class="fw-semibold">Lahore</h5>
        </div>
      </div>

      <div class="col-md-4 col-lg-3">
        <div class="city-card text-center p-4">
          <i class="fas fa-map-marker-alt fa-2x text-danger mb-3"></i>
          <h5 class="fw-semibold">Islamabad</h5>
        </div>
      </div>

      <div class="col-md-4 col-lg-3">
        <div class="city-card text-center p-4">
          <i class="fas fa-map-marker-alt fa-2x text-warning mb-3"></i>
          <h5 class="fw-semibold">Rawalpindi</h5>
        </div>
      </div>

      <div class="col-md-4 col-lg-3">
        <div class="city-card text-center p-4">
          <i class="fas fa-map-marker-alt fa-2x text-info mb-3"></i>
          <h5 class="fw-semibold">Faisalabad</h5>
        </div>
      </div>

      <div class="col-md-4 col-lg-3">
        <div class="city-card text-center p-4">
          <i class="fas fa-map-marker-alt fa-2x text-secondary mb-3"></i>
          <h5 class="fw-semibold">Multan</h5>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- FAQs Section -->
<section id="faqs" class="py-5 bg-white">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Frequently Asked Questions</h2>
      <p class="text-muted fs-5">Got questions? We’ve got answers!</p>
    </div>

    <div class="accordion" id="faqAccordion">
      <!-- FAQ 1 -->
      <div class="accordion-item faq-box">
        <h2 class="accordion-header" id="headingOne">
          <button class="accordion-button" type="button" data-bs-toggle="collapse"
            data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
            <i class="fas fa-question-circle me-2 text-primary"></i> How do I book a service?
          </button>
        </h2>
        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
          data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Simply sign up, select the service, choose your location and preferred worker, and confirm the booking!
          </div>
        </div>
      </div>

      <!-- FAQ 2 -->
      <div class="accordion-item faq-box">
        <h2 class="accordion-header" id="headingTwo">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
            data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
            <i class="fas fa-clock me-2 text-success"></i> What are your working hours?
          </button>
        </h2>
        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
          data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            We provide services from 9:00 AM to 9:00 PM, seven days a week.
          </div>
        </div>
      </div>

      <!-- FAQ 3 -->
      <div class="accordion-item faq-box">
        <h2 class="accordion-header" id="headingThree">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
            data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
            <i class="fas fa-user-check me-2 text-danger"></i> Are your workers verified?
          </button>
        </h2>
        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
          data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Yes, all our workers go through a strict verification and training process before they’re allowed to serve customers.
          </div>
        </div>
      </div>

      <!-- FAQ 4 -->
      <div class="accordion-item faq-box">
        <h2 class="accordion-header" id="headingFour">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
            data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
            <i class="fas fa-wallet me-2 text-warning"></i> What payment methods do you accept?
          </button>
        </h2>
        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
          data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            We accept Cash After Service (CAS), JazzCash, Easypaisa, and bank transfers.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<style>
    .faq-box {
  border: 1px solid #e3e3e3;
  border-radius: 8px;
  margin-bottom: 15px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
  transition: all 0.3s ease-in-out;
}
.faq-box:hover {
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
}
.accordion-button {
  font-weight: 600;
  font-size: 1.05rem;
}
.accordion-body {
  font-size: 0.95rem;
  color: #555;
}

</style>


  <!-- Footer -->
  <footer class="text-white pt-5 pb-4" style="background-color: #222;">
    <div class="container text-md-left">
      <div class="row">

        <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
          <h5 class="text-uppercase mb-4 font-weight-bold text-warning"><img src="assets/images/skillbee.png" alt=""></h5>
          <p>SkillBee connects you with trusted local workers for all your service needs. Book easily and get the job done reliably.</p>
        </div>

        <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
          <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Links</h5>
          <p><a href="index" class="text-white text-decoration-none">Home</a></p>
          <p><a href="signin" class="text-white text-decoration-none">Services</a></p>
          <p><a href="workerregister" class="text-white text-decoration-none">Become a Worker</a></p>
          <p><a href="signin" class="text-white text-decoration-none">Contact Us</a></p>
        </div>

        <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
          <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Help</h5>
          <p><a href="signin" class="text-white text-decoration-none">Your Account</a></p>
          <p><a href="signup" class="text-white text-decoration-none">Register</a></p>
          <p><a href="signin" class="text-white text-decoration-none">Login</a></p>
          <p><a href="signin" class="text-white text-decoration-none">Terms & Conditions</a></p>
        </div>

        <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
          <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Contact</h5>
          <p><i class="fas fa-home me-2"></i> Karachi, Pakistan</p>
          <p><i class="fas fa-envelope me-2"></i> info@skillbee.pk</p>
          <p><i class="fas fa-phone me-2"></i> +92 325 6064099</p>
          <div class="mt-3">
            <a href="#" class="text-white me-3"><i class="fab fa-facebook-f fa-lg"></i></a>
            <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
            <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
            <a href="#" class="text-white"><i class="fab fa-linkedin fa-lg"></i></a>
          </div>
        </div>
      </div>

      <hr class="mb-4" style="border-color: rgba(255,255,255,0.1);">

      <div class="row align-items-center">
        <div class="col-md-7 col-lg-8">
          <p class="text-white mb-0">© 2025 SkillBee. All rights reserved.</p>
        </div>
        <div class="col-md-5 col-lg-4 text-end">
          <p class="text-white mb-0">Developed by <a href="https://www.crevola.solutions" class="text-warning text-decoration-none">Crevola Solutions</a></p>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- JS for Menu Toggle -->
  <script>
    const menuBtn = document.getElementById('menuToggle');
    const sideMenu = document.getElementById('sideMenu');
    const closeBtn = document.getElementById('closeMenu');

    menuBtn.addEventListener('click', () => {
      sideMenu.classList.toggle('open');
      menuBtn.classList.toggle('active');
    });

    closeBtn.addEventListener('click', () => {
      sideMenu.classList.remove('open');
      menuBtn.classList.remove('active');
    });

    // Close side menu when a link is clicked (optional)
    document.querySelectorAll('.side-menu a').forEach(link => {
      link.addEventListener('click', () => {
        sideMenu.classList.remove('open');
        menuBtn.classList.remove('active');
      });
    });
  </script>

  <!-- GSAP Animation -->
  <script>
    gsap.from("#heroText", {
      opacity: 0,
      y: -50,
      duration: 1.5,
      delay: 0.5,
      ease: "power3.out"
    });
  </script>
</body>
</html>
