<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
  <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>


<?php
include('admin/config.php');
?>


<!-- click to top btn -->
<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>



<header id="header" class=" d-flex align-items-center">
  <div class="container-fluid d-flex align-items-center">

    <a href="index.php" class="logo me-auto"><img src="assets/img/logo.webp" alt="Best Beauty, Lounge and spa services in coimbatore" class="img-fluid"></a>

    <nav id="navbar" class="navbar">
      <ul>
        <li><a href="about-us.php">About Us</a></li>

        <li class="dropdown"><a href="#"><span>Services</span> <i class="bi bi-chevron-down"></i></a>
          <ul>
            <li><a href="hair-care.php">Hair Care</a></li>
            <li><a href="skin-care.php">skin Care</a></li>
            <li><a href="nail-care.php">nail Care</a></li>
          </ul>
        </li>

        <li><a href="bridal.php">Bridal</a></li>

        <li class="dropdown"><a href="jewellery.php"><span>Jewellery</span> <i class="bi bi-chevron-down"></i></a>
          <ul>
            <?php


            $sql_categories = mysqli_query($conn, "SELECT * FROM our_category");

            while ($cat = mysqli_fetch_array($sql_categories)) {
              $cat_id = $cat['id'];
              $cat_name = $cat['cat_name'];
            ?>
              <li class="dropdown"><a href="jewellery.php?product=<?php echo $cat_name; ?>"><?php echo $cat_name; ?></a>
                <ul>
                  <?php
                  $sql_subcategories = mysqli_query($conn, "SELECT * FROM our_sub_cat WHERE catName='$cat_name'");

                  while ($sub_cat = mysqli_fetch_assoc($sql_subcategories)) {
                    $sub_cat_id = $sub_cat['id'];
                    $sub_cat_name = $sub_cat['sub_cat'];
                  ?>
                    <li><a href="jewellery.php?product=<?php echo $cat_name; ?> % <?php echo $sub_cat_name; ?>"><?php echo $sub_cat_name; ?></a></li>
                  <?php
                  }
                  ?>
                </ul>
              </li>
            <?php
            }
            ?>

          </ul>
        </li>
        <li><a href="courses.php">courses</a></li>
        <li><a href="franchise.php">franchise</a></li>
        <li><a href="careers.php">careers</a></li>

        <li class="dropdown"><a href="#"><span>Gallery</span> <i class="bi bi-chevron-down"></i></a>
          <ul>
            <li><a href="photo-gallery.php">Photo Gallery</a></li>
            <li><a href="video-gallery.php">Video Gallery</a></li>
          </ul>
        </li>
        <li onclick="showElement()">
          <button class="btn ml-3" style="background:goldenrod;color: white;margin-left: 10px;">Appointment</button>
        </li>

      </ul>

      <i class="bi bi-list mobile-nav-toggle"></i>

    </nav>

    <div class="floatright">

      <li><a href="tel:+918637406245" class="getstarted"> <i class="bi bi-telephone-fill"></i> </a></li>
      <li><a href="https://www.instagram.com/pratismakeoverartistry/" aria-label="instagram" target="_blank" class="getstarted"> <i class="bi bi-instagram"></i> </a></li>
      <li><a href="https://www.facebook.com/pratismakeover/" aria-label="facebook" target="_blank" class="getstarted"> <i class="bi bi-facebook"></i> </a></li>
      <li><a href="https://www.youtube.com/@pratisbeautyloungeboutique" aria-label="youtube" target="_blank" class="getstarted"> <i class="bi bi-youtube"></i> </a></li>
      <li><a href=" https://www.linkedin.com/in/pratibha-meganathan/" aria-label="youtube" target="_blank" class="getstarted"><i class="bi bi-linkedin"></i> </a></li>
      <li><a href=" https://x.com/prati1458825149" aria-label="youtube" target="_blank" class="getstarted"><i class="fa-brands fa-x-twitter"></i> </a></li>

    </div>
    <div class="floatleft">

      <li><a href="https://wa.me/+918637406245" aria-label="phone" target="_blank" class="getstarted"> <i class="bi bi-whatsapp"></i> </a></li>

    </div>

  </div>
</header>

<!-- 
<div id="show">
  <div class="container-flued  formheader">
    <div class="row ">
      <div class="col-md-4">
        <form action="headermail.php" id="contact-main" method="post">
          <div class="form-group mt-2">
            <input type="text" name="name" id="name" class="form-control" placeholder="Enter  Name">
            <span id="name-error" class="error-message" style="color:red;"></span>
          </div>
          <div class="form-group mt-2">
            <input type="email" name="email" id="email" class="form-control" aria-describedby="emailHelp" placeholder="Enter email">
            <span id="email-error" class="error-message" style="color:red;"></span>

          </div>

          <div class="form-group mt-2">
            <input type="number" name="phone" class="form-control" id="phone" placeholder="Enter Number">
            <span id="phone-error" class="error-message" style="color:red;"></span>
          </div>
          <div class="form-group mt-2">
            <select class="form-control" id="appointment" name="appointment" required>
              <option selected>Appointment For</option>
              <option value="haircare">Hair Care</option>
              <option value="skincare">Skin Care</option>
              <option value="nailcare">Nail Care</option>
              <option value="bridal">Bridal</option>


            </select>
            <span id="appointment-error" class="error-message" style="color:red;"></span>
          </div>
          <button type="submit" class="btn mt-3" style="background:goldenrod;color: white">Book Now</button>
        </form>



        <script>
          document.getElementById('contact-main').addEventListener('submit', function(event) {
            event.preventDefault();

            document.querySelectorAll('.error-message').forEach(function(element) {
              element.textContent = '';
            });

            let isValid = true;
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const appointment = document.getElementById('appointment').value;

            if (name === '') {
              document.getElementById('name-error').textContent = 'Name is required';
              isValid = false;
            }

            if (email === '') {
              document.getElementById('email-error').textContent = 'Email is required';
              isValid = false;
            } else if (!validateEmail(email)) {
              document.getElementById('email-error').textContent = 'Invalid email format';
              isValid = false;
            }
            if (phone === '') {
              document.getElementById('phone-error').textContent = 'Phone number is required';
              isValid = false;
            }
            if (appointment === '') {
              document.getElementById('appointment-error').textContent = 'Appointment  is required';
              isValid = false;
            }


            if (isValid) {
              const formData = new FormData(document.getElementById('contact-main'));

              fetch('headermail.php', {
                  method: 'POST',
                  body: formData
                })
                .then(response => response.json())
                .then(data => {
                  if (data.status === 'success') {
                    Toastify({
                      text: data.message,
                      duration: 3000,
                      close: true,
                      gravity: "top",
                      position: "right",
                      backgroundColor: "green",
                    }).showToast();

                    document.getElementById('contact-main').reset();
                  } else {
                    Toastify({
                      text: data.message,
                      duration: 3000,
                      close: true,
                      gravity: "top",
                      position: "right",
                      backgroundColor: "red",
                    }).showToast();
                  }
                })
                .catch(error => {
                  console.error('Error:', error);
                  Toastify({
                    text: "An error occurred. Please try again later.",
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "red",
                  }).showToast();
                });
            }
          });

          function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(String(email).toLowerCase());
          }
        </script>

        <div class="btn deletebut" onclick="hideElement()"><i class="bi bi-x-circle-fill"></i></div>
      </div>
    </div>
  </div>
</div> -->

<script>
  function showElement() {
    document.getElementById('show').style.display = 'block';
  }

  function hideElement() {
    document.getElementById('show').style.display = 'none';
  }

  // Optional: Hide on page load explicitly (for safety)
  window.onload = function() {
    document.getElementById('show').style.display = 'none';
  };
</script>