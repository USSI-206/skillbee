<!-- Hero Section -->
<header class="hero">
  <video autoplay muted loop playsinline preload="auto" class="bg-video">
    <source src="assets/videos/searchbanner.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>

  <div class="hero-content container position-relative">
    <h1 id="heroText">Find Your <span style="color:yellow;">Service</span></h1>
    <input type="text" placeholder="Search Service..." class="searchbox" id="serviceSearch" autocomplete="off">
    <div id="suggestions" class="suggestions"></div>
  </div>
</header>

<!-- jQuery CDN -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- JavaScript for Search -->
<script>
$(document).ready(function() {
  $('#serviceSearch').on('input', function() {
    let query = $(this).val().trim();
    if (query.length > 1) {
      $.ajax({
        url: 'search-handler.php',
        method: 'POST',
        data: { query: query },
        success: function(data) {
          $('#suggestions').html(data).show();
        }
      });
    } else {
      $('#suggestions').empty().hide();
    }
  });

  // Click to redirect
  $(document).on('click', '.suggestion-item', function() {
    let serviceId = $(this).data('id');
    window.location.href = "service.php?id=" + serviceId;
  });

  // Enter to go to first suggestion
  $('#serviceSearch').keypress(function(e) {
    if (e.which == 13) {
      e.preventDefault();
      let firstItem = $('#suggestions .suggestion-item').first();
      if (firstItem.length) {
        let serviceId = firstItem.data('id');
        window.location.href = "service.php?id=" + serviceId;
      }
    }
  });
});
</script>

<!-- Optional CSS for better suggestion box -->
<style>
.suggestions {
  background: #222;
  border: 1px solid #ccc;
  max-width: 500px;
  position: absolute;
  z-index: 999;
  width: 80%;
  color:white;
  display: none;
  border-radius: 5px;
}

.suggestion-item {
  padding: 10px;
  cursor: pointer;
  border-bottom: 1px solid #eee;
}

.suggestion-item:hover {
  background-color: #000;
}
</style>
