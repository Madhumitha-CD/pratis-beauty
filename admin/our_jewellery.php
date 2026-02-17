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
                        <div class="col-md-8">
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
                                    <form class="" action="insert.php" method="POST" enctype="multipart/form-data" novalidate="">
                                    <div class="form-group">
                                            <label><strong> Category</strong></label>
                                            <select name="oid" id="oid"  class="form-control" required >
	                                                        <option value="">Category</option>
                                            <?php
                                            $ad=mysqli_query($conn,"SELECT * FROM our_category");
                                            while($cat=mysqli_fetch_array($ad)){
                                                echo'<option value="'.$cat['cat_name'].'">'.$cat['cate_code'].'</option>';
                                            }

                                            ?>
                                            </select>
                                          
                                        </div>  
                                        <div class="form-group">
                                            <label><strong>Sub Category</strong></label>
                                            <select name="oids" id="oids" class="form-control" required >
	                                                        <option value=""> Sub Category</option>
                                            <?php
                                            $ad=mysqli_query($conn,"SELECT * FROM our_sub_cat");
                                            while($cat=mysqli_fetch_array($ad)){
                                                echo'<option value="'.$cat['sub_cat'].'">'.$cat['sub_cat'].'</option>';
                                            }

                                            ?>
                                            </select>
                                          





                                            
                                        </div>

                                        <!-- <div class="form-group">
                                               
                                                    <label for="validationCustom03">Sub Category</label> <br>
                                                    <select class=" form-control form-select" name="oids" id="oids">
                                                    </select>
                                                    <div class="invalid-feedback">Please provide a valid Sub category name.</div>
                                              
                                            </div> -->








                                        <div class="form-group">
                                            <label><strong>Image</strong></label>
                                            <input type="file"  name="our_jewellery[]" multiple class="form-control" required="">
                                            
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Alt Tag</strong></label>
                                            <input type="text"  name="altImg"  class="form-control" required="">
                                            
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
                        </div>
    <div class="col-md-12">
    <!-- BASIC TABLE -->
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Our Images List</h3>
            </div>
            <div class="panel-body">
                <div class="col-sm-12">
                    <table id="datatable" class="table responsive-data-table  dataTable" role="grid" aria-describedby="datatable_info">
                        <thead>
                            <tr role="row">
                                 <th> S.no</th>
                                 <th>Category</th>
                                 <th> Sub Category</th>
                                 
                                 <th style="text-align: center;"> Image</th>
                                 <th>Alt Tag</th>
                                 <th> Status</th>
                                 <th> Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $banview = mysqli_query($conn,"select * from our_jewellery  ORDER BY id DESC");
                                $i=1;  while($bv = mysqli_fetch_array($banview)){ ?> 
                            <tr>
                            <td><?php echo   $i++; ?></td>
                             <td><?php echo   $bv['cat'] ?></td>
                                <td><?php echo   $bv['subcat'] ?></td>
                                

                                <td><img src="<?php echo '../'.$bv['image_path']; ?>" width="150px" height="100px">
                                </td>
                                <td><?php echo   $bv['alt'] ?></td>

                                <td><?php $sta= $bv['status'];
                                if($sta=='1'){ echo "Active"; }else{ echo "Inactive"; } ?>
                                </td>
                                <td> 
                                    <a class="btn btn-warning btn-sm" href="edit.php?jewellery=<?php echo $bv['id']; ?>"><i class="fa fa-pencil"></i></a>
                                    <a class="btn btn-danger btn-sm" data-toggle="modal" data-target=".delete<?php echo $bv['id']; ?>"><i class="fa fa-trash-o"></i></a>
                                </td>
                            </tr>
                        </tbody>
                        <div class="modal fade edit<?php echo $bv['id']; ?>" >
                            <div class="modal-dialog modal-md">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title  col-xs-6" id="mySmallModalLabel"> Update  </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="update.php" method="POST">
                                            <div class="form-group">
                                                <select name="bstatus" class="form-control">
                                                    <option value="1"  <?php if($sta=='1') { echo 'selected'; } ?> > Active</option>
                                                    <option value="0" <?php if($sta=='0') { echo 'selected'; } ?> >Inactive</option>
                                                </select> 
                                                <div class="modal-footer">
                                                    <input type="hidden" value="<?php echo $bv[0]; ?>"  name="jewelid">
                                                    <button type="submit"  name="jewelstatus" class="btn btn-primary">Save</button>
                                                    <button  class="btn btn-secondary" data-dismiss="modal">No</button>
                                                </div>
                                             </div>
                                        </form>
                                      </div>
                                </div><!-- /.modal-content -->
                            </div><!-- /.modal-dialog -->
                        </div><!-- /.modal -->
                        <!-- Delete -->
                        <div class="modal fade delete<?php echo $bv['id']; ?>" >
                            <div class="modal-dialog modal-md">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title col-xs-6" id="mySmallModalLabel"> Confirm Delete This Jewellery?  </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                                    </div>
                                    <div class="modal-footer">
                                        <form action="delete.php" method="POST">
                                            <input type="hidden" value="<?php echo $bv[0]; ?>"  name="jewelid">
                                            <button type="submit"  name="deletejewel" class="btn btn-primary">Save</button>
                                            <button  class="btn btn-secondary" data-dismiss="modal">No</button>
                                        </form>
                                    </div>
                                </div><!-- /.modal-content -->
                            </div><!-- /.modal-dialog -->
                        </div><!-- /.modal -->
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