  <nav class="navbar px-4 py-3">
    <a class="navbar-brand" href="index"><img src="assets/images/skillbee.png" alt="SkillBee Logo"></a>
    <div class="ms-auto d-none d-md-block">
   <div class="dropdown d-inline-block">
  <a href="#" class="nav-link dropdown-toggle" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" tabindex="0">
    <?= htmlspecialchars($_SESSION['user_name']) ?>
  </a>
  <ul class="dropdown-menu" aria-labelledby="userDropdown">
    <li><a class="dropdown-item" href="profile">My Profile</a></li>
    <li><a class="dropdown-item" href="settings">Settings</a></li>
    <li><a class="dropdown-item" href="logout">Logout</a></li>
  </ul>
</div>
<script>
  const userDropdown = document.getElementById('userDropdown');
  userDropdown.addEventListener('focus', function () {
    new bootstrap.Dropdown(this).show();
  });
  userDropdown.addEventListener('blur', function () {
    setTimeout(() => new bootstrap.Dropdown(this).hide(), 200); // delay to allow clicking
  });
</script>
<style>
.nav-link{
    color:white !important;
}
/* Style the dropdown toggle link */
#userDropdown {
  cursor: pointer;
  outline: none;
}

/* Dropdown menu custom look (optional) */
.dropdown-menu {
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  min-width: 180px;
  padding: 10px 0;
  transition: all 0.3s ease;
}

/* Dropdown items */
.dropdown-item {
  padding: 10px 20px;
  font-size: 15px;
  color: #333;
  transition: background-color 0.2s ease;
}

/* Hover or focus on dropdown items */
.dropdown-item:hover,
.dropdown-item:focus {
  background-color: #f0f0f0;
  color: #000;
}

/* Show dropdown on focus (for accessibility) */
.dropdown:focus-within .dropdown-menu {
  display: block;
}

</style>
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
    <a href="mybookings">My Bookings</a>
    <a href="home#allservices">Services (Explore)</a>
    <a href="support">Support</a>
    <a href="settings">Settings</a>
    <a href="logout">Logout</a>
  </div>
