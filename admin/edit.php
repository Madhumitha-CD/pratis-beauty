<?php

include('config.php');


?>
<?php include("header.php") ?>
<?php include("nav_bar.php") ?>
<?php include("nav_left.php") ?>



<div class="main">
            <!-- MAIN CONTENT -->
            <div class="main-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6">

<?php
if(isset($_GET['catEdit'])){
    $id=$_GET['catEdit']; 

if(isset($_POST['catsubmit'])){
$sql=mysqli_query($conn,"UPDATE our_category SET cat_name='$_POST[category]' , status='$_POST[select]' WHERE id ='$id'  ");

echo ("<SCRIPT LANGUAGE='JavaScript'>
 window.location.href='our_category.php?msg=Category Updated successfully';
 </SCRIPT>");
}

   
    $sa=mysqli_query($conn,"SELECT * FROM our_category WHERE id ='$id'");
    if($sf=mysqli_fetch_array($sa)){
    ?>


<div class="panel">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Category</h3>
                                </div>
                                <div class="panel-body">
                                    <?php if(isset($_GET['msg'])){ ?> 
                                    <div class="alert alert-info">
                                    <strong>Info!</strong> <?=$_GET['msg'];?></div>
                                     <?php } ?>
                                    <form class="" action="" method="POST"novalidate="">
                                        <div class="form-group">
                                            <label><strong>Category</strong></label>
                                            <input type="input"  name="category" multiple class="form-control" value="<?php echo $sf['cat_name']?>" required="">
                                            
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Status</strong></label>
                                           <select name="select" id="">
                                            <option value="0">Inactive</option>
                                            <option value="1">Active</option>

                                           </select>
                                            
                                        </div>

                                        <div class="form-group">
                                            <div>
                                              <button type="submit"   name="catsubmit" class="btn btn-primary waves-effect waves-light">
                                                    Submit
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

<?php
}
}
elseif(isset($_GET['SucatEdit'])){
    $id=$_GET['SucatEdit']; 

if(isset($_POST['catsubmit'])){
$sql=mysqli_query($conn,"UPDATE our_sub_cat SET catName='$_POST[oid]' ,sub_cat='$_POST[category]',  status='$_POST[select]' WHERE id ='$id'  ");

echo ("<SCRIPT LANGUAGE='JavaScript'>
 window.location.href='sub_category.php?msg=Category Updated successfully';
 </SCRIPT>");
}

   
    $sa=mysqli_query($conn,"SELECT * FROM our_sub_cat WHERE id ='$id'");
    if($sf=mysqli_fetch_array($sa)){
    ?>


<div class="panel">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Sub Category</h3>
                                </div>
                                <div class="panel-body">
                                    <?php if(isset($_GET['msg'])){ ?> 
                                    <div class="alert alert-info">
                                    <strong>Info!</strong> <?=$_GET['msg'];?></div>
                                     <?php } ?>
                                    <form class="" action="" method="POST"novalidate="">
                                    <div class="form-group">
                                            <label><strong> Category</strong></label>
                                            <select name="oid" class="form-control" required >
	                                                        <option value=""> Category</option>
                                            <?php
                                            $ad=mysqli_query($conn,"SELECT * FROM our_category");
                                            while($cat=mysqli_fetch_array($ad)){
                                                echo'<option value="'.$cat['cat_name'].'">'.$cat['cat_name'].'</option>';
                                            }

                                            ?>
                                            </select>
                                          
                                            
                                        </div>
                                        <div class="form-group">
                                            <label><strong> SUbCategory</strong></label>
                                            <input type="input"  name="category" multiple class="form-control" value="<?php echo $sf['sub_cat']?>" required="">
                                            
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Status</strong></label>
                                           <select name="select"  class="form-control" required>
                                            <option value="0">Inactive</option>
                                            <option value="1">Active</option>

                                           </select>
                                            
                                        </div>

                                        <div class="form-group">
                                            <div>
                                              <button type="submit"   name="catsubmit" class="btn btn-primary waves-effect waves-light">
                                                    Submit
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

<?php
}
} 
 
if (isset($_GET['jewellery'])) {
    $id = $_GET['jewellery'];
    
                                           $q = mysqli_query($conn, "SELECT * FROM our_jewellery WHERE id = $id");
                                            if ($sz = mysqli_fetch_assoc($q)) {
                                                echo $sz['alt'];
                                            }
                                          

    if (isset($_POST['jewelsubmit'])) {
        $aa = $_POST['oid'];
        $ab = $_POST['oids'];
        $ac = $_POST['altImg'];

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
                        // Use a prepared statement to update the record
                        $stmt = mysqli_prepare($conn, "UPDATE our_jewellery SET cat=?, subcat=?, image_path=?, alt=? WHERE id=?");
                        mysqli_stmt_bind_param($stmt, "ssssi", $aa, $ab, $targetpath, $ac, $id);

                        if (mysqli_stmt_execute($stmt)) {
                            $statusMsg = "Record updated successfully.";
                            echo '<script>window.location.href = "our_jewellery.php";</script>';
                        } else {
                            $statusMsg = "Sorry, there was an error updating the record.";
                        }
                    } else {
                        $errorUpload .= $_FILES['our_jewellery']['name'][$key] . ' | ';
                    }
                } else {
                    $errorUploadType .= $_FILES['our_jewellery']['name'][$key] . ' | ';
                    echo '<script>window.location.href = "our_jewellery.php";</script>';
                }
               
            }
        } else {
            $statusMsg = 'Please select a file to upload.';
            header("Location:our_jewellery.php");
        }
       
      
    }


   
    

?>


                            <!-- BASIC TABLE -->
                            <div class="panel">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Our Images</h3>
                                </div>
                                <div class="panel-body">
                                    <?php if(isset($_GET['msg'])){ ?> 
                                    <div class="alert alert-info">
                                    <strong>Info!</strong> <?=$_GET['msg'];?></div>
                                     <?php } ?>
                                    <form class="" action="" method="POST" enctype="multipart/form-data" novalidate="">
                                    <div class="form-group">
                                            <label><strong> Category</strong></label>
                                            <select name="oid" class="form-control" required >
	                                                        <option value="">Category</option>
                                            <?php
                                            $ad=mysqli_query($conn,"SELECT * FROM our_category");
                                            while($cat=mysqli_fetch_array($ad)){
                                                echo'<option value="'.$cat['cat_name'].'">'.$cat['cat_name'].'</option>';
                                            }

                                            ?>
                                            </select>
                                          
                                            
                                        </div>  <div class="form-group">
                                            <label><strong>Sub Category</strong></label>
                                            <select name="oids" class="form-control" required >
	                                                        <option value=""> Sub Category</option>
                                            <?php
                                            $ad=mysqli_query($conn,"SELECT * FROM our_sub_cat");
                                            while($cat=mysqli_fetch_array($ad)){
                                                echo'<option value="'.$cat['sub_cat'].'">'.$cat['sub_cat'].'</option>';
                                            }

                                            ?>
                                            </select>
                                          
                                            
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Image</strong></label>
                                            <input type="file"  name="our_jewellery[]" multiple class="form-control" required="">
                                            
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Alt Tag</strong></label>
                                            
                                            
                                            <input type="text"  name="altImg"  class="form-control" value="<?php echo $sz['alt'];  ?> " required="">
                                            <?php
                                              
                                              ?>
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Status</strong></label>
                                           <select name="select"  class="form-control" required>
                                            <option value="0">Inactive</option>
                                            <option value="1">Active</option>

                                           </select>
                                            
                                        </div>

                                        <div class="form-group">
                                            <div>
                                              <button type="submit"   name="jewelsubmit" class="btn btn-primary waves-effect waves-light">
                                                    Submit
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        

<?php
}
        
?>
                        </div></div>
                        </div></div>
                        </div>