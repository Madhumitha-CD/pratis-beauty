<?php
include('admin/config.php');
$getvideos = mysqli_query($conn, "SELECT * FROM our_videos WHERE status = '1' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title >Best Beauty Salon in Coimbatore | Hair Spa | Nail Art | Make Up</title>
  <meta content="Experience the best hair treatment in Coimbatore at our top-notch hair and beauty salon. Discover a range of services, from hair care to makeup that will enhance your beauty." name="description">
  <meta content="Best Hair Salon Treatment, Best Hair Treatment In Coimbatore, Care Beauty Parlour, Hair And Beauty Salon, Hair And Care Salon, Hair Beauty Parlour, Hair Beauty Salon, Hair Care Salon, Hair Salon Coimbatore, Hair Salon Services, Hair Salon Treatment, Hair Service, Hair Treatment In Parlour, Look Hair Salon, Makeup Salons, Parlour Beauty Parlour, Parlour Services, Parlour Treatment, Purple Beauty Salon, Purple Salon, Salon Beauty, Salon Skin Care, Services In Beauty Parlour, The Beauty Lounge, The Hair Salon, Top Beauty Parlour, Top Hair Salon." name="keywords">

<!---Open Graph Meta Properties-->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Best Beauty Salon in Coimbatore | Hair Spa | Nail Art | Make Up">
    <meta property="og:url" content="https://www.pratis.in/">
    <meta property="og:image" content="https://www.pratis.in/assets/img/logo.png">
    <meta property="og:description" content="Experience the best hair treatment in Coimbatore at our top-notch hair and beauty salon. Discover a range of services, from hair care to makeup that will enhance your beauty."/>
    <meta property="og:locale" content="en_US" />
    <meta property="og:title" content=  "Best Beauty Salon in Coimbatore | Hair Spa | Nail Art | Make Up" />
    <meta property="og:description" content="Experience the best hair treatment in Coimbatore at our top-notch hair and beauty salon. Discover a range of services, from hair care to makeup that will enhance your beauty."/>
    <meta property="og:site_name" content="Pratis Beauty Lounge & Boutique"/>
    <meta property="fb:admins" content="Prati's Beauty Lounge & Boutique"/>
    <meta property="twitter:card" content="summary" />
    <meta name="twitter:description" content="Experience the best hair treatment in Coimbatore at our top-notch hair and beauty salon. Discover a range of services, from hair care to makeup that will enhance your beauty."/>
    <meta name="twitter:title" content="Best Beauty Salon in Coimbatore | Hair Spa | Nail Art | Make Up" />
    <meta charset="UTF-8" />
    <meta name="Robots" content="INDEX,ALL"/>
    <meta name="googlebot" content="INDEX, FOLLOW"/>
    <meta name="language" content="english" />
    <meta name="region" content="India"/>
    <meta name="geo.region" content="Coimbatore"/>
    <meta name="geo.region" content="Tamilnadu"/>
    <meta name="geo.region" content="India"/>
    <meta name="search engines" content="ALL"/>
    <meta name="copyright" content="Pratis Beauty Lounge & Boutique" />
    <meta name="email" content="pratis.blb@gmail.com"/>
    <meta name="yandex-verification" content="18039d11d070744d" />
    <meta name="google-site-verification" content="hh65YrQffPzTtXHl7ihK8UZXtprdxNBblkd7HQq-VMI">
    <link rel="canonical" href="https://www.pratis.in/video-gallery.php" />
  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">


  <!-- Vendor CSS Files -->
  <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">


  <link rel="stylesheet" href="assets/slider/animate.min.css">
  <link rel="stylesheet" href="assets/slider/owl.carousel.min.css">
  <link rel="stylesheet" href="assets/slider/owl.theme.default.css">
  <link rel="stylesheet" href="assets/slider/slider.css">
  <link rel="stylesheet" href="assets/slider/lightbox.min.css">


  <link href="assets/css/responsive.css" rel="stylesheet">
<script type='application/ld+json'> 
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "Pratis Beauty Lounge & Boutique - Coimbatore",
  "image": "https://www.pratis.in/assets/img/favicon.png",
  "@id": "https://www.pratis.in/",
  "url": "https://www.pratis.in/index.php",
  "telephone": "086374 06245",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Parsn sesh nestle, Nanjundapuram Rd",
    "addressLocality": "Coimbatore, Tamil Nadu",
    "postalCode": "641036",
    "addressCountry": "IN"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 10.9865277,
    "longitude": 77.0011121
  },
  "openingHoursSpecification": {
    "@type": "OpeningHoursSpecification",
    "dayOfWeek": [
      "Monday",
      "Tuesday",
      "Wednesday",
      "Thursday",
      "Friday",
      "Saturday",
      "Sunday"
    ],
    "opens": "10:00",
    "closes": "19:30"
  },
  
  "sameAs": [
    "https://www.facebook.com/pratismakeover/",
    "https://www.instagram.com/pratismakeoverartistry/",
    "https://www.youtube.com/@pratisbeautyloungeboutique"
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "WebSite",
  "name": "Pratis Beauty Lounge & Boutique",
  "url": "https://www.pratis.in/",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "{search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "https://www.pratis.in/",
  "url": "https://www.pratis.in/",
  "logo": "https://www.pratis.in/assets/img/favicon.png",
  "sameAs": [
    "https://www.facebook.com/pratismakeover/",
    "https://www.instagram.com/pratismakeoverartistry/",
    "https://www.youtube.com/@pratisbeautyloungeboutique"
  ]
}
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-ZSNPYE3L6Q"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-ZSNPYE3L6Q');
</script>

</head>

<body>

  <!-- ======= Header ======= -->
  <?php 
 include('header.php');
 ?><!-- End Header -->



<div class="sub-banner">
  <img src="assets/img/sub-banner/Video Gallery.webp" class="img-fluid" alt="Pre and Post Wedding Makeup services in coimbatore">
</div>



<main id="main">






    <section class="photo-gallery">
        <div class="container">

            <h1>gallery</h1>
            
            <div class="row photos">
                <?php foreach($getvideos as $value){ ?>
                <div class="col-sm-6 col-md-4 col-lg-4 item">
                  <video id="video_id" width="100%" height="auto" controls="">
                    <source src="<?php echo $value['our_video'];?>" type="video/mp4">
                  </video>
                </div>
                <?php } ?>
                <!-- <div class="col-sm-6 col-md-4 col-lg-4 item">
                  <video id="video_id" width="100%" height="auto" controls="">
                    <source src="assets/img/about/Prati's Beauty Lounge and Boutique Tour - For bookings call (7418258245).mp4" type="video/mp4">
                  </video>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-4 item">
                  <video id="video_id" width="100%" height="auto" controls="">
                    <source src="assets/img/about/Prati's Beauty Lounge and Boutique Tour - For bookings call (7418258245).mp4" type="video/mp4">
                  </video>
                </div> -->


            </div>

        </div>
    </section>






</main>




  <!-- ======= Footer ======= -->
  <footer id="footer">
    <div class="footer-top">
      <div class="container">
        <div class="row">

          <div class="col-lg-3 col-md-3">
            <div class="footer-info">
              <img src="assets/img/home/15.webp" class="img-fluid" alt="bridal wedding makeup in coimbatore">
            </div>
          </div>

          <div class="col-lg-3 col-md-3 footer-newsletter">
            <h4>Contact Info</h4>
            <p>              
              Parsn sesh nestle, <br>
              Nanjundapuram Road, <br>
              Coimbatore, Tamil Nadu 641036.
            </p>
            <p>
              <a href="tel:+918637406245"> <i class="bi bi-telephone-fill"></i> +91 86374 06245</a>
              <a href="tel:+917418258245"> <i class="bi bi-telephone-fill"></i> +91 74182 58245</a>
              <a href="mailto:pratis.blb@gmail.com"> <i class="bi bi-envelope-fill"></i> pratis.blb@gmail.com</a>
            </p>
          </div>

          <div class="col-lg-2 col-md-2 footer-links">
            <h4>Useful Links</h4>
            <ul>
              <li><i class="bx bx-chevron-right"></i> <a href="index.php">Home</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="about-us.php">About us</a></li>              
              <li><i class="bx bx-chevron-right"></i> <a href="photo-gallery.php">Gallery</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="video-gallery.php">Videos</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="contact-us.php">Contact Us</a></li>
            </ul>
          </div>

          <div class="col-lg-2 col-md-2 footer-links">
            <h4>Our Services</h4>
            <ul>
              <li><i class="bx bx-chevron-right"></i> <a href="services.php">Services</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="bridal.php">Bridal</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="jewellery.php">Jewellery</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="courses.php">Courses</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="franchise.php">Franchise</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="careers.php">Careers</a></li>              
            </ul>
          </div>

          <div class="col-lg-2 col-md-2 footer-links">
            <a href="https://goo.gl/maps/4XUtijL8EZuvpWyS6" aria-label="pratis"> <img src="assets/img/home/16.webp" class="img-fluid" alt="googlemap "> </a>
          </div>

          

        </div>
      </div>
    </div>

    <div class="container">
      
      <div class="copyright">
      
      <p>
        © Copyright <script>document.write(new Date().getFullYear())</script> Pratis Beauty Lounge & Boutique. All Rights Reserved Designed and Developed by <a href="https://www.clouddreams.in/" target="_blank">CLOUD DREAMS</a>
      </p>

    </div>

    </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>


<script src="assets/slider/jquery.min.js"></script> 
<script src="assets/slider/owl.carousel.js"></script>
<script src="assets/slider/lightbox.min.js"></script>

<script type="text/javascript">
      $('#slidermaster').owlCarousel({
      loop:true,
      margin:10,
      dots:false,
      nav:true,
      navText : ["<i class='bi bi-chevron-left'></i>","<i class='bi bi-chevron-right'></i>"],
      mouseDrag:true,
      autoplay:true,      
      autoplayTimeout:5000,
      responsive:{
              0:{
                  items:1
              },
              600:{
                  items:1
              },
              1000:{
                  items:1
              }
          }
      });
</script>



<script type="text/javascript">
  

$('#what-people-say').owlCarousel({
    items:3,
    loop:true,
    margin:30,
    dots:false,
    nav:true,
    navText : ["<i class='bi bi-chevron-left'></i>","<i class='bi bi-chevron-right'></i>"],
    startPosition: 0,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:3
        }
    }
});


</script>



</body>
</html>