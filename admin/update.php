<?php include('config.php'); ?>
<?php 
if(isset($_POST['feedbackstatus'])){
  mysqli_query($conn,"UPDATE our_images set status='$_POST[bstatus]' WHERE id='$_POST[banid]'");
  echo ("<script language='javascript'>
  window.location.href='our_images.php?msg=Image status updated successfully';
    </SCRIPT>");
}else if(isset($_POST['videostatus'])){
        mysqli_query($conn,"UPDATE our_videos set status='$_POST[bstatus]' WHERE id='$_POST[vidid]'");
         echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.location.href='our_videos.php?msg=Video status updated successfully';
    </SCRIPT>");
}else if(isset($_POST['jewelstatus'])){
        mysqli_query($conn,"UPDATE our_jewellery set status='$_POST[bstatus]' WHERE id='$_POST[jewelid]'");
         echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.location.href='our_jewellery.php?msg=Jewellery status updated successfully';
    </SCRIPT>");
}



?>