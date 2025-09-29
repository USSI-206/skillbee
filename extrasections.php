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
