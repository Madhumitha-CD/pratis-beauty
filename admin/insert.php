<?php include('config.php'); ?>
<?php 
if(isset($_POST['reviewsubmit'])){ 
    // File upload configuration 
    $targetDir = "../uploads/images/"; 

    $allowTypes = array('jpg','png','jpeg','gif'); 
     
    $statusMsg = $errorMsg = $insertValuesSQL = $errorUpload = $errorUploadType = ''; 
    $fileNames = array_filter($_FILES['our_img']['name']); 
    if(!empty($fileNames)){ 
        foreach($_FILES['our_img']['name'] as $key=>$val){ 
            // File upload path 
            $fileName = basename($_FILES['our_img']['name'][$key]); 
            $rand=rand(1,10000);
            $targetFilePath = $targetDir .$rand. $fileName; 
            $targetpath = "uploads/images/".$rand.$fileName;
            // Check whether file type is valid 
            $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION); 
            if(in_array($fileType, $allowTypes)){ 
                // Upload file to server 
                if(move_uploaded_file($_FILES["our_img"]["tmp_name"][$key], $targetFilePath)){ 
                    // Image db insert sql 
                    $insertValuesSQL .= "('".$targetpath."', '1'),"; 
                }else{ 
                    $errorUpload .= $_FILES['our_img']['name'][$key].' | '; 
                } 
            }else{ 
                $errorUploadType .= $_FILES['our_img']['name'][$key].' | '; 
            } 
        } 
         
        // Error message 
        $errorUpload = !empty($errorUpload)?'Upload Error: '.trim($errorUpload, ' | '):''; 
        $errorUploadType = !empty($errorUploadType)?'File Type Error: '.trim($errorUploadType, ' | '):''; 
        $errorMsg = !empty($errorUpload)?'<br/>'.$errorUpload.'<br/>'.$errorUploadType:'<br/>'.$errorUploadType; 
         
        if(!empty($insertValuesSQL)){ 
            $insertValuesSQL = trim($insertValuesSQL, ','); 
            // Insert image file name into database 
            $insert = mysqli_query($conn,"INSERT INTO our_images (our_img, status) VALUES $insertValuesSQL"); 
            if($insert){ 
                $statusMsg = "Files are uploaded successfully.".$errorMsg; 
                      echo ("<SCRIPT LANGUAGE='JavaScript'>
      window.location.href='our_images.php?msg=Image added successfully';
      </SCRIPT>");
            }else{ 
                $statusMsg = "Sorry, there was an error uploading your file."; 
                      echo ("<SCRIPT LANGUAGE='JavaScript'>
      window.location.href='our_images.php?msg=Sorry, there was an error uploading your file.';
      </SCRIPT>");
            } 
        }else{ 
            $statusMsg = "Upload failed! ".$errorMsg; 
                  echo ("<SCRIPT LANGUAGE='JavaScript'>
      window.location.href='our_images.php?msg=Upload failed!';
      </SCRIPT>");
        } 
    }else{ 
        $statusMsg = 'Please select a file to upload.'; 
              echo ("<SCRIPT LANGUAGE='JavaScript'>
      window.location.href='our_images.php?msg=Please select a file to upload.';
      </SCRIPT>");
    } 
}elseif(isset($_POST['videosubmit'])){
  $file_name = $_FILES['our_video']['name'];
  $file_size =$_FILES['our_video']['size'];
  $file_tmp =$_FILES['our_video']['tmp_name'];
  $file_type=$_FILES['our_video']['type'];
     
      $rand=rand(1,10000);
      $rtmp="../uploads/videos/".$rand.$file_name;  
      $rtmp2="uploads/videos/".$rand.$file_name;
      move_uploaded_file($file_tmp,$rtmp);
      $inr=mysqli_query($conn,"insert into our_videos(our_video, status) values ('$rtmp2', '1')");
        
      echo ("<SCRIPT LANGUAGE='JavaScript'>
      window.location.href='our_videos.php?msg=Video added successfully';
      </SCRIPT>");
      } elseif(isset($_POST['catsubmit'])){

 $as=$_POST['category'];
 $sql=mysqli_query($conn,"INSERT INTO our_category (cat_name ,  status) VALUES('$as' , '1')");
 
 echo ("<SCRIPT LANGUAGE='JavaScript'>
 window.location.href='our_category.php?msg=Category added successfully';
 </SCRIPT>");

       }
       elseif(isset($_POST['sub-submit'])){

        $as=$_POST['sub-cat'];
      $sele=$_POST['oid'];

      $catcode =  str_replace("'", "", ($_POST['oid']));
    $coded = strtolower(str_replace(" ", "-", ($catcode)));

        $sql=mysqli_query($conn,"INSERT INTO our_sub_cat (catName ,sub_cat,  status,sub_cate_code) VALUES('$sele', '$as' ,'1','$catcode')");
        
        echo ("<SCRIPT LANGUAGE='JavaScript'>
        window.location.href='sub_category.php?msg=Sub category added successfully';
        </SCRIPT>");
       
              }
      
      elseif (isset($_POST['jewelsubmit'])) {
        $aa = $_POST['oid'];
        $ab = $_POST['oids'];
        $ac = $_POST['altImg'];
    

       
    
        if (!$conn) {
            die("Database connection failed: " . mysqli_connect_error());
        }
    
        $targetDir = "../uploads/jewellery/";
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
        $statusMsg = $errorMsg = $errorUpload = $errorUploadType = '';
    
        if (!empty($_FILES['our_jewellery']['name'])) {
            foreach ($_FILES['our_jewellery']['name'] as $key => $val) {
                $fileName = basename($_FILES['our_jewellery']['name'][$key]);
                $rand = rand(1, 10000);
                $targetFilePath = $targetDir . $rand . $fileName;
                $targetpath = "uploads/jewellery/" . $rand . $fileName;
                $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
    
                if (in_array($fileType, $allowTypes)) {
                    if (move_uploaded_file($_FILES["our_jewellery"]["tmp_name"][$key], $targetFilePath)) {
                        // Insert image file name into database (use prepared statement)
                        $stmt = mysqli_prepare($conn, "INSERT INTO our_jewellery (cat, subcat, image_path, alt, status) VALUES (?, ?, ?, ?, '1')");
                        mysqli_stmt_bind_param($stmt, "ssss", $aa, $ab, $targetpath, $ac);
                        if (mysqli_stmt_execute($stmt)) {
                            $statusMsg = "Files are uploaded successfully.";
                            header("Location:our_jewellery.php");
                        } else {
                            $statusMsg = "Sorry, there was an error uploading your file.";
                            header("Location:our_jewellery.php");
                        }
                    } else {
                        $errorUpload .= $_FILES['our_jewellery']['name'][$key] . ' | ';
                        header("Location:our_jewellery.php");
                    }
                } else {
                    $errorUploadType .= $_FILES['our_jewellery']['name'][$key] . ' | ';
                    header("Location:our_jewellery.php");
                }
            }
        } else {
            $statusMsg = 'Please select a file to upload.';
            header("Location:our_jewellery.php");
        }
    
        mysqli_close($conn);
    }
    

?>