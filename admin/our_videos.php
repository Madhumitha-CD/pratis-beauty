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
                                    <h3 class="panel-title">Our Videos</h3>
                                </div>
                                <div class="panel-body">
                                    <?php if(isset($_GET['msg'])){ ?> 
                                    <div class="alert alert-info">
                                    <strong>Info!</strong> <?=$_GET['msg'];?></div>
                                     <?php } ?>
                                    <form class="" action="insert.php" method="POST" enctype="multipart/form-data" novalidate="">
                                        <div class="form-group">
                                            <label><strong>Video</strong></label>
                                            <input type="file"  name="our_video" class="form-control" required="" accept="video/mp4">
                                            
                                        </div>

                                        <div class="form-group">
                                            <div>
                                              <button type="submit"   name="videosubmit" class="btn btn-primary waves-effect waves-light">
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
                <h3 class="panel-title">Our Videos List</h3>
            </div>
            <div class="panel-body">
                <div class="col-sm-12">
                    <table id="datatable" class="table responsive-data-table  dataTable" role="grid" aria-describedby="datatable_info">
                        <thead>
                            <tr role="row">
                                 <th> S.no</th>
                                 <th style="text-align: center;"> Video</th>
                                 <th> Status</th>
                                 <th> Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $banview = mysqli_query($conn,"select * from our_videos");
                                $i=1;  while($bv = mysqli_fetch_array($banview)){ ?> 
                            <tr>
                                <td><?php echo   $i++; ?></td>
                                <td><video id="video_id" width="200px" height="100px" autoplay muted loop>
                                        <source src="<?php echo '../'.$bv['our_video']; ?>" type="video/mp4">
                                     </video>
                                </td>
                                <td><?php $sta= $bv['status'];
                                if($sta=='1'){ echo "Active"; }else{ echo "Inactive"; } ?>
                                </td>
                                <td> 
                                    <a class="btn btn-warning btn-sm" data-toggle="modal" data-target=".edit<?php echo $bv['id']; ?>"><i class="fa fa-pencil"></i></a>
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
                                                    <input type="hidden" value="<?php echo $bv[0]; ?>"  name="vidid">
                                                    <button type="submit"  name="videostatus" class="btn btn-primary">Save</button>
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
                                        <h5 class="modal-title col-xs-6" id="mySmallModalLabel"> Confirm Delete This Video?  </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                                    </div>
                                    <div class="modal-footer">
                                        <form action="delete.php" method="POST">
                                            <input type="hidden" value="<?php echo $bv[0]; ?>"  name="vidid">
                                            <button type="submit"  name="deletevideo" class="btn btn-primary">Save</button>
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