<section class="services-show" id="allservices">
  <div class="container">
    <center>
      <h4>How can I help you? (Select Service)</h4>
    </center>

    <div class="row g-4 justify-content-center">
      <?php
      include 'db.php'; // your DB connection file

      $query = "SELECT * FROM services";
      $result = mysqli_query($conn, $query);

      while ($row = mysqli_fetch_assoc($result)) {
          $service_id = $row['id'];
          $name = $row['name'];
          $image = $row['image'];
          echo '
          <div class="col-lg-2 col-md-4 col-sm-6 service-card">
            <div class="card text-center p-2">
              <a href="service?id=' . $service_id . '" style="text-decoration:none; color:inherit;">
                <img src="assets/images/' . $image . '" alt="' . $name . '" class="img-fluid mb-2">
                <h5>' . $name . '</h5>
              </a>
            </div>
          </div>';
      }
      ?>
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

