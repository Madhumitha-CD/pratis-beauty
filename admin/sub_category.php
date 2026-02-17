<?php include("header.php") ?>
<?php include("nav_bar.php") ?>
<?php include("nav_left.php") ?>
<?php
if (isset($_GET['delid'])) {
}
?>

   
            <div class="main">
            <!-- MAIN CONTENT -->
            <div class="main-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6">
                            <!-- BASIC TABLE -->
                            <div class="panel">
                                <div class="panel-heading">
                                    <h3 class="panel-title"> Sub Category</h3>
                                </div>
                                <div class="panel-body">
                                    <?php if(isset($_GET['msg'])){ ?> 
                                    <div class="alert alert-info">
                                    <strong>Info!</strong> <?=$_GET['msg'];?></div>
                                     <?php } ?>
                                    <form class="" action="insert.php" method="POST"novalidate="">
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
                                          
                                            
                                        </div>
                                        <div class="form-group">
                                            <label><strong> Sub Category</strong></label>
                                            <input type="input"  name="sub-cat" multiple class="form-control" required="">
                                            
                                        </div>

                                        <div class="form-group">
                                            <div>
                                              <button type="submit"   name="sub-submit" class="btn btn-primary waves-effect waves-light">
                                                    Submit
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
    <div class="col-md-6">
    <!-- BASIC TABLE -->
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Sub Category List</h3>
            </div>
            <div class="panel-body">
                <div class="col-sm-12">
                    <table id="datatable" class="table responsive-data-table  dataTable" role="grid" aria-describedby="datatable_info">
                        <thead>
                            <tr role="row">
                                 <th> S.no</th>
                                 <th > Category</th>
                                 <th>Sub Category</th>
                                 <th> Status</th>
                                 <th> Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $banview = mysqli_query($conn,"select * from our_sub_cat");
                                $i=1;  while($bv = mysqli_fetch_array($banview)){ ?> 
                            <tr>
                                <td><?php echo   $i++; ?></td>
                               
                                <td><p><?php echo $bv['catName']?></p>
                                </td>
                                <td><p><?php echo $bv['sub_cat']?></p>
                                </td>
                                <td><?php $sta= $bv['status'];
                                if($sta=='1'){ echo "Active"; }else{ echo "Inactive"; } ?>
                                </td>
                                <td> 
                                    <a class="btn btn-warning btn-sm" href="edit.php?SucatEdit=<?php echo $bv['id']; ?>"><i class="fa fa-pencil"></i></a>
                                    <a class="btn btn-danger btn-sm"href="delete.php?SucatDelete=<?php echo $bv['id']; ?>"><i class="fa fa-trash-o"></i></a>
                                </td>
                            </tr>
                        </tbody>
                   
                    
                    <?php } ?> 
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
    </div>
         </div>
            </div>
                <?php include("footer.php") ?>