<?php
include('admin/config.php');
$getimages = mysqli_query($conn, "SELECT * FROM our_images WHERE status = '1' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Beauty parlour in Coimbatore | Hair Salon </title>
  <meta content="Discover the best beauty parlour in Coimbatore offering top-notch hair and nail treatments. Our beauty salon services provide exceptional care for your beauty needs. Visit us today!" name="description">
  <meta content="Beauty Parlour, Beauty Salon, Hair Salon, Hair Treatment, Nails Salon, Beauty Care, Best Beauty Parlour, Best Hair Treatment, Best Salon, Salon Service, Beauty Parlour, Beauty Care Parlour, Beauty Care Salon, Beauty Hair Salon, Beauty Lounge, Beauty Lounge Salon, Beauty Parlour Beauty Parlour, Beauty Parlour Coimbatore, Beauty Parlour Hair Treatment, Beauty Parlour  Salon, Beauty Salon Services, Beauty Services, Best Beauty Parlour Coimbatore, Best Beauty Parlour In Coimbatore, Best Beauty Salon, Best Hair Salon, Best Hair Salon Coimbatore." name="keywords">
 <!---Open Graph Meta Properties-->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Beauty parlour in Coimbatore | Hair Salon">
    <meta property="og:url" content="https://www.pratis.in/">
    <meta property="og:image" content="https://www.pratis.in/assets/img/logo.png">
    <meta property="og:description" content="Discover the best beauty parlour in Coimbatore offering top-notch hair and nail treatments. Our beauty salon services provide exceptional care for your beauty needs. Visit us today!"/>
    <meta property="og:locale" content="en_US" />
    <meta property="og:title" content=  "Beauty parlour in Coimbatore | Hair Salon" />
    <meta property="og:description" content="Discover the best beauty parlour in Coimbatore offering top-notch hair and nail treatments. Our beauty salon services provide exceptional care for your beauty needs. Visit us today!"  />
    <meta property="og:site_name" content="Pratis Beauty Lounge & Boutique"/>
    <meta property="fb:admins" content="Prati's Beauty Lounge & Boutique"/>
    <meta property="twitter:card" content="summary" />
    <meta name="twitter:description" content="Discover the best beauty parlour in Coimbatore offering top-notch hair and nail treatments. Our beauty salon services provide exceptional care for your beauty needs. Visit us today!"/>
    <meta name="twitter:title" content="Beauty parlour in Coimbatore | Hair Salon" />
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
    <link rel="canonical" href="https://www.pratis.in/photo-gallery.php" />

  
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
  <img src="assets/img/sub-banner/Photo-Gallery.webp" class="img-fluid" alt="Beauty Parlour In Coimbatore">
</div>



<main id="main">






    <section class="photo-gallery">
        <div class="container">

            <h1>gallery</h1>
            
            <div class="row photos">
                <?php foreach($getimages as $value){ ?>
                <div class="col-sm-6 col-md-4 col-lg-4 item">
                  <a href="<?php echo $value['our_img'];?>" data-lightbox="photos">
                    <img class="img-fluid" src="<?php echo $value['our_img'];?>">
                  </a>
                </div>
                <?php } ?>
                <!-- <div class="col-sm-6 col-md-4 col-lg-4 item">
                  <a href="assets/img/gallery/2.jpg" data-lightbox="photos">
                    <img class="img-fluid" src="assets/img/gallery/2.jpg">
                  </a>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-4 item">
                  <a href="assets/img/gallery/3.jpg" data-lightbox="photos">
                    <img class="img-fluid" src="assets/img/gallery/3.jpg">
                  </a>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-4 item">
                  <a href="assets/img/gallery/4.jpg" data-lightbox="photos">
                    <img class="img-fluid" src="assets/img/gallery/4.jpg">
                  </a>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-4 item">
                  <a href="assets/img/gallery/5.jpg" data-lightbox="photos">
                    <img class="img-fluid" src="assets/img/gallery/5.jpg">
                  </a>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-4 item">
                  <a href="assets/img/gallery/6.jpg" data-lightbox="photos">
                    <img class="img-fluid" src="assets/img/gallery/6.jpg">
                  </a>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-4 item">
                  <a href="assets/img/gallery/7.jpg" data-lightbox="photos">
                    <img class="img-fluid" src="assets/img/gallery/7.jpg">
                  </a>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-4 item">
                  <a href="assets/img/gallery/8.jpg" data-lightbox="photos">
                    <img class="img-fluid" src="assets/img/gallery/8.jpg">
                  </a>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-4 item">
                  <a href="assets/img/gallery/9.jpg" data-lightbox="photos">
                    <img class="img-fluid" src="assets/img/gallery/9.jpg">
                  </a>
                </div>  -->               

            </div>

        </div>
    </section>






</main>




  <!-- ======= Footer ======= -->
  <?php
  include('footer.php');
  ?><!-- End Footer -->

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