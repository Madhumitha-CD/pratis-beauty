<?php include("header.php"); ?>
<?php include("nav_bar.php"); ?>
<?php include("nav_left.php"); ?>

<?php
$overallproducts=mysqli_query($conn,"SELECT count(*) as overallproducts from our_images");
$row = mysqli_fetch_row($overallproducts);
$overallproducts = $row[0];
$overalluser=mysqli_query($conn,"SELECT count(*) as overalluser from our_videos");
$row = mysqli_fetch_row($overalluser);
$overalluser = $row[0];
$overalljewel=mysqli_query($conn,"SELECT count(*) as overalljewel from our_jewellery");
$row = mysqli_fetch_row($overalljewel);
$overalljewel = $row[0];

?>
 <!-- Notification --> 
		<div class="main">
			<!-- MAIN CONTENT -->
			<div class="main-content">
				<div class="container-fluid">
					<!-- OVERVIEW -->
					<div class="panel panel-headline">
						<div class="panel-heading">
							<h3 class="panel-title">Dashboard</h3>
							<p class="panel-subtitle"></p>
						</div>
						<div class="panel-body">
							<div class="col-md-12" style="margin-top: 10px;">
							<div class="row"> 
								<div class="col-md-3">
									<div class="metric">
										<span class="icon"><i class="fa fa-image"></i></span>
										<p>
											<span class="customer_number number"><?=$overallproducts;?></span>
											<span class="title">Images</span>
										</p>
									</div>
								</div>
								
								<div class="col-md-3">
									<div class="metric">
										<span class="icon"><i class="fa fa-video-camera"></i></span>
										<p>
											<span class="order_number number"><?=$overalluser;?></span>
											<span class="title">Videos</span>
										</p>
									</div>
								</div>
								<div class="col-md-3">
									<div class="metric">
										<span class="icon"><i class="fa fa-diamond"></i></span>
										<p>
											<span class="order_number number"><?=$overalljewel;?></span>
											<span class="title">Jewellery </span>
										</p>
									</div>
								</div>
							</div>
						</div>
						</div>
					</div>
					<!-- END OVERVIEW -->


				</div>

			</div>
		</div>
<?php include("footer.php"); ?>

