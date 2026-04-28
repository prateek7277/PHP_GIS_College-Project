<?php 
include('db.php'); 
include('header.php');
$panchayat_details=mysqli_query($con,"select * from  panchayat_master");

 ?>

<!-- recent projects -->


<div class="container">

	<div class="info"style="margin-top:5%;">
			<div class="framed-box">
				<div class="framed-box-wrap" style="background-color: #C6E3FF;background:-webkit-linear-gradient(rgb(159, 226, 194),rgb(136, 226, 150));">
					<div class="pricing-title" style="background: -webkit-linear-gradient(#00a900,rgb(45, 216, 127));">
					<h3  style="color: #fff;font-weight:bolder;">View Panchayat</h3>
					</div>
					<div class="" style="">
                     <table class="gis-table">
						<tr><th>S.No</th><th>Panchayat Code</th><th>Panchayat Name</th><th>Mukhiya Name</th><th>Dec. Date</th><th>State Name</th><th>District Name</th></tr>
					 <?php
					 $sno=0;
					 while($panchayat_detail=mysqli_fetch_array($panchayat_details))
					 {
					 $sno++;
					 echo '<tr><td>'.$sno.'</td><td>'.$panchayat_detail["panchayat_code"].'</td><td>'.$panchayat_detail["panchayat_name"].'</td><td>'.$panchayat_detail["mukhiya_name"].'</td><td>'.$panchayat_detail["dec_name"].'</td><td>'.$panchayat_detail["state_name"].'</td><td>'.$panchayat_detail["district_name"].'</td></tr>';
					 
					 }
					 
					 ?>
					 
					 </table>
					</div>
				</div>
				
			</div>
		</div>

</div>
<style>
form p{
color :white;
}
</style>
<?php include('footer.php'); ?>