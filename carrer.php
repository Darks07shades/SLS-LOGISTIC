<?php
$page_title = 'Careers at SLS Logistic – Join Our Growing Team';
$page_description = 'Explore career opportunities at SLS Logistic. We are hiring accountants, traffic managers, loading staff, and marketing managers. Apply online today.';
$page_keywords = 'careers SLS Logistic, logistics jobs India, transport jobs Ankleshwar, warehouse jobs, apply now SLS';
include('components/head.php');
include('components/navbar.php');
?>

<body class="page-body">

  <!-- ======= Career Hero Banner ======= -->
  <section class="carrer-img-hs">
    <img loading="lazy" src="img/career.webp" class="banner-img-hs" alt="Career Banner">
    <div class="banner-overlay-hs">
      <h1 class="carrer-h1">Career</h1>
    </div>
  </section>

  <!-- ======= Work Culture + Application Form ======= -->
  <section class="sec-prty-career">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">

          <!-- Work Culture -->
          <div class="col-md-6">
            <div class="carrer-work">
              <h3>Work Culture at SLS Logistic</h3>
            </div>
            <div class="carrer-para">
              <p>
                At SLS Logistic, we believe that our people are our greatest asset. We have cultivated a
                workplace environment that is built on mutual respect, open communication, and a shared
                passion for excellence in logistics. Every team member — from field operations to
                management — plays a vital role in driving the company forward, and we ensure that
                each individual feels valued, heard, and empowered.
              </p>
              <p>
                We foster a culture of continuous learning and professional growth. Our employees are
                encouraged to develop their skills through hands-on experience, mentorship, and structured
                training programmes. Whether you are starting your career or bringing years of expertise,
                SLS Logistic offers a platform where ambition meets opportunity.
              </p>
              <p>
                Integrity, teamwork, and accountability are at the core of everything we do. We are
                committed to building a diverse and inclusive workforce that reflects the communities we
                serve, ensuring equal opportunity for all — because at SLS Logistic, your growth is
                our growth.
              </p>
            </div>
          </div>

          <!-- Application Form -->
          <div class="col-md-6">
            <form class="bhgt" action="resume" method="post" id="resumeform" enctype="multipart/form-data" novalidate>

              <div class="mb-3">
                <label class="form-label" for="name">Name</label>
                <input class="form-control" placeholder="Enter Your Name" type="text" name="name" id="name" required>
              </div>

              <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" placeholder="Enter Email" type="email" name="email" id="email" required>
              </div>

              <div class="mb-3">
                <label class="form-label" for="mobile">Mobile</label>
                <input maxlength="10" minlength="10" class="form-control" placeholder="Enter Your Mobile No." type="tel"
                  name="mobile" id="mobile" required>
              </div>

              <div class="mb-3">
                <label class="form-label" for="age">Age</label>
                <input class="form-control" id="age" placeholder="Enter Your Age" type="number" name="age" min="18"
                  max="65" required>
              </div>

              <div class="mb-3">
                <label class="form-label" for="position">Position</label>
                <select class="form-controld" id="position" name="position" required>
                  <option value="" disabled selected>Select a position</option>
                  <option value="accountant">Accountant</option>
                  <option value="traffic_manager">Traffic Manager</option>
                  <option value="loading_staff">Loading Staff</option>
                  <option value="marketing_manager">Marketing Manager</option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label" for="experience">Experience (Years)</label>
                <input class="form-control" id="experience" placeholder="Enter Your Experience" type="number"
                  name="experience" min="0" required>
              </div>

              <div class="mb-3">
                <label class="form-label" for="file">Resume</label>
                <input class="form-control" type="file" name="resume" id="file" accept=".pdf,.doc,.docx" required>
              </div>

              <div class="text-end">
                <button type="submit" class="btn btn-danger rounded-pill">Submit</button>
              </div>

            </form>
          </div>

        </div>
      </div>
    </div>
  </section>

  <?php include('components/footer.php'); ?>

  <script src="js/web.js"></script>

  <!-- Error Popup Modal -->
  <div id="career-error-modal" style="
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(0,0,0,0.45);
    align-items: center;
    justify-content: center;
  ">
    <div style="
      background: #fff;
      border-radius: 14px;
      padding: 36px 32px 28px;
      max-width: 400px;
      width: 90%;
      text-align: center;
      box-shadow: 0 20px 60px rgba(0,0,0,0.25);
      animation: popIn 0.25s ease;
    ">
      <div style="font-size: 2.8rem; margin-bottom: 10px;">⚠️</div>
      <h5 style="color: #dc3545; font-weight: 700; margin-bottom: 10px; font-size: 1.1rem;">Upload Error</h5>
      <p style="color: #444; font-size: 0.95rem; margin-bottom: 24px; line-height: 1.6;">
        Error in file uploading. Please try again later.
      </p>
      <button onclick="document.getElementById('career-error-modal').style.display='none';" style="
        background: #dc3545;
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 9px 32px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
      ">OK</button>
    </div>
  </div>

  <style>
    @keyframes popIn {
      from { transform: scale(0.85); opacity: 0; }
      to   { transform: scale(1);    opacity: 1; }
    }
  </style>

  <script>
    document.getElementById('resumeform').addEventListener('submit', function(e) {
      e.preventDefault(); // stop page refresh & any form submission
      var modal = document.getElementById('career-error-modal');
      modal.style.display = 'flex';
    });

    // Close modal on backdrop click
    document.getElementById('career-error-modal').addEventListener('click', function(e) {
      if (e.target === this) this.style.display = 'none';
    });
  </script>

</body>

</html>