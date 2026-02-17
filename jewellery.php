<?php
include('admin/config.php');
$getjewellery = mysqli_query($conn, "SELECT * FROM our_jewellery WHERE status = '1' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>bridal jewellery for rent in coimbatore|best bridal jewellery for rent in coimbatore</title>
  <meta content="Discover elegance at the finest bridal jewellery rental in Coimbatore. Elevate your bridal look with exquisite pieces tailored just for you" name="description">
  <meta content="Bridal Jewellery Sets With Price, Top Bridal Jewellery On Rent In Coimbatore, Jewellery On Rent Near Me, Rental Jewellery Near Me, Bridal Jewellery On Rent, Bridal Jewellery On Rent Near Me, Bridal Jewellery For Rent, Rental Jewellery Shop Near Me, Bridal Jewellery Set On Rent, Rent Bridal Jewellery Set For Reception, Jewellery For Rent Near Me, Bridal Set For Rent, Bridal Jewellery On Rent With Price, Artificial Jewellery On Rent Near Me, Rent Jewelry For Wedding, Bridal Rental Jewellery Near Me, Jewellery Rent Shop Near Me, Jewelry Rental Near Me, Jewellery Set For Rent Near Me, Bridal Jewellery Set For Rent Near Me, Rental Bridal Jewellery Near Me, Jewellery Rental Near Me, Bridal Jewellery For Rent Near Me, Rent Diamond Jewelry, Jewellery On Rent For Wedding Near Me, Gold Jewellery On Rent, Bridal Ornaments For Rent Near Me, Artificial Jewellery For Rent Near Me, Wedding Jewellery On Rent Near Me" name="keywords">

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
  <img src="assets/img/sub-banner/Jwellery.webp" class="img-fluid" alt="rent bridal jewellery set for reception">
</div>



<main id="about-main">




<?PHP 
$prott=1;
if(isset($_GET['product'])){
          $aa=explode('%',$_GET['product']);
          $gow=count($aa);
  if($gow>1){

  $protit=trim($aa[0]);
  $proti=trim($aa[1]);
  // echo' <li>'. $protit.'</li>';
  // echo' <li>'. $proti.'</li>';
  $prott=0;
}
else{
  $protit=$_GET['product'];
  $proti=1;
  // echo' <li>'. $protit.'</li>';
  $prott=0;
}
if(!$proti==1){
  // echo' <li>'. $proti.'</li>';
  $prott=0;
}
         
}
 
?>

    <section class="rental-jewellery01">
        <div class="container">

            <h1 class="sub-headi01">Top bridal jewellery on rent in Coimbatore</h1>
            
           
            <h3> <?php  if(!$prott ==1){
               echo $protit ;
            ?></h3>

            <div class="row flex-row flex-wrap border-0 photos">
              <?php
            foreach($getjewellery as $value){
                $cat=$value['cat'];
                $subcat=$value['subcat'];
                $img=$value['image_path'];
                $alt=$value['alt'];

                if($cat==$protit && $subcat==$proti){
                  ?>
                    <div class="card-header border-0 col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <a href="<?php echo $img ?>" data-lightbox="photos">
                  <img src="<?php echo $img ?>" alt="<?php echo $alt ?>">
                    </a>
                  <p class="card-text">
                  <a href="tel:+917418258245"> <i class="bi bi-telephone-fill"></i> call us </a>
                </p>
              </div>
                  <?php
                   }else if($cat==$protit && $proti==1){
                  ?>
              <div class="card-header border-0 col-lg-4 col-md-4 col-sm-6 col-xs-12">
                  <img src="<?php echo $img ?>" alt="<?php echo $alt ?>">
                  <p class="card-text">
                  <a href="tel:+917418258245"> <i class="bi bi-telephone-fill"></i> call us </a>
                </p>
              </div>
                  <?php
                }
              }}else{
                ?>
                <div class="row flex-row flex-wrap border-0">
                  <?php
                foreach($getjewellery as $value){
                  $cat=$value['cat'];
                  $subcat=$value['subcat'];
                  $img=$value['image_path'];
                  $alt=$value['alt'];
                ?>
            <div class="card-header border-0 col-lg-4 col-md-4 col-sm-6 col-xs-12 photos">
            <a href="<?php echo $img ?>" data-lightbox="photos">
                  <img src="<?php echo $img ?>" alt="<?php echo $alt ?>">
            </a>
                  <p class="card-text">
                  <a href="tel:+917418258245"> <i class="bi bi-telephone-fill"></i> call us </a>
                </p>
              </div>
                <?php

              }
            }
               ?>
           
              <!-- <div class="card-header border-0 col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <img src="assets/img/jewellery/1.jpg" class="img-fluid" alt="">
                <p class="card-text">
                  <a href="tel:+917418258245"> <i class="bi bi-telephone-fill"></i> call us </a>
                </p>
              </div>

              <div class="card-header border-0 col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <img src="assets/img/jewellery/1.jpg" class="img-fluid" alt="">
                <p class="card-text">
                  <a href="tel:+917418258245"> <i class="bi bi-telephone-fill"></i> call us </a>
                </p>
              </div> -->

            </div>


            <hr>


            <!-- <div class="card flex-row flex-wrap border-0">

              <div class="card-header border-0 col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <img src="assets/img/jewellery/1.jpg" class="img-fluid" alt="">
                <p class="card-text">
                  <a href="tel:+917418258245"> <i class="bi bi-telephone-fill"></i> call us </a>
                </p>
              </div>

              <div class="card-header border-0 col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <img src="assets/img/jewellery/1.jpg" class="img-fluid" alt="">
                <p class="card-text">
                  <a href="tel:+917418258245"> <i class="bi bi-telephone-fill"></i> call us </a>
                </p>
              </div>

              <div class="card-header border-0 col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <img src="assets/img/jewellery/1.jpg" class="img-fluid" alt="">
                <p class="card-text">
                  <a href="tel:+917418258245"> <i class="bi bi-telephone-fill"></i> call us </a>
                </p>
              </div>

            </div> -->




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






</body>
</html>