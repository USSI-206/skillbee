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
          <p><a href="home" class="text-white text-decoration-none">Home</a></p>
          <p><a href="home#allservices" class="text-white text-decoration-none">Services</a></p>
          <p><a href="workerregister" class="text-white text-decoration-none">Become a Worker</a></p>
          <p><a href="support" class="text-white text-decoration-none">Contact Us</a></p>
        </div>

        <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
          <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Help</h5>
          <p><a href="profile" class="text-white text-decoration-none">Your Account</a></p>
          <p><a href="signup" class="text-white text-decoration-none">Register</a></p>
          <p><a href="signin" class="text-white text-decoration-none">Login</a></p>
          <p><a href="terms.php" class="text-white text-decoration-none">Terms & Conditions</a></p>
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