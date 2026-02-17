<?php include('config.php'); ?>
 <?php
  if(isset($_POST['feedbackdelete'])){
    $userdel =mysqli_query($conn,"DELETE FROM  our_images WHERE id='$_POST[banid]'");
    echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.location.href='our_images.php?msg=Image deleted successfully';
    </SCRIPT>");
  }else if(isset($_POST['deletevideo'])){
    $userdel =mysqli_query($conn,"DELETE FROM our_videos WHERE id='$_POST[vidid]'");
    echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.location.href='our_videos.php?msg=Video deleted successfully';
    </SCRIPT>");
  }else if(isset($_POST['deletejewel'])){
    $userdel =mysqli_query($conn,"DELETE FROM our_jewellery WHERE id='$_POST[jewelid]'");
    echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.location.href='our_jewellery.php?msg=Jewellery deleted successfully';
    </SCRIPT>");
  }else if(isset($_GET['catDelete'])){
    $userdel =mysqli_query($conn,"DELETE FROM our_category WHERE id='$_GET[catDelete]'");
    echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.location.href='our_category.php?msg=Category deleted successfully';
    </SCRIPT>");
  }else if(isset($_GET['SucatDelete'])){
    $userdel =mysqli_query($conn,"DELETE FROM our_sub_cat WHERE id='$_GET[SucatDelete]'");
    echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.location.href='sub_category.php?msg= Sub Category deleted successfully';
    </SCRIPT>");
  }
  
  

?>