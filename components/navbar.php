<?php
/* navbar.php — included after head.php on every page */
?>

<nav class="mu-nav" role="navigation" aria-label="Main navigation">
  <div class="nav-outter-hs">

    <!-- LEFT: Hamburger toggle (mobile only) -->
    <button class="nav-toggle-hs" id="navToggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="main-nav">
      <span class="icon-bar-hs"></span>
      <span class="icon-bar-hs"></span>
      <span class="icon-bar-hs"></span>
    </button>

    <!-- CENTER: Logo (desktop) / RIGHT: Logo (mobile) -->
    <div class="navbar-logo-hs">
      <a class="vivgh" href="index.php" aria-label="Home">
        <video class="limg-hs" autoplay muted loop playsinline>
          <source src="img/main-vd.mp4" type="video/mp4">
        </video>
      </a>
    </div>

    <!-- Nav links (collapse on mobile) -->
    <div class="nav-collapse-hs" id="main-nav">
      <ul class="nav-mid-hs">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="services.php">Service</a></li>
        <li><a href="carrer.php">Career</a></li>
        <li><a href="client.php">Clients</a></li>
        <li><a href="gallery.php">Gallery</a></li>
      </ul>
      <ul class="nav-right-hs">
        <li><a href="https://wa.me/917043161809" target="_blank" rel="noopener noreferrer" id="reachUsWhatsApp" aria-label="Contact us on WhatsApp"><span class="fa fa-whatsapp"></span> Reach us</a></li>
      </ul>
    </div>

  </div>
</nav>