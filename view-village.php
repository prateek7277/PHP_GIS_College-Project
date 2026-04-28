<?php 
include('db.php'); 
include('header.php'); 
$village_details=mysqli_query($con,"select * from  village_master");
 ?>

<!-- recent projects -->


<div class="container">

	<div class="info"style="margin-top:5%;">
			<div class="framed-box">
				<div class="framed-box-wrap" style="background-color: #C6E3FF;background:-webkit-linear-gradient(rgb(159, 226, 194),rgb(136, 226, 150));">
					<div class="pricing-title" style="background: -webkit-linear-gradient(#00a900,rgb(45, 216, 127));">
					<h3  style="color: #fff;font-weight:bolder;">View Village</h3>
					</div>
					<div class="" style="">
                     <table class="gis-table">
						<tr><th>S.No</th><th>Village Code</th><th>Village Name</th><th>No. of Hospital</th><th>Dec. Date</th><th>State Name</th><th>District Name</th><th>Panchayat Name</th></tr>
					 <?php
					 $sno=0;
					 while($village_detail=mysqli_fetch_array($village_details))
					 {
					 $sno++;
					 echo '<tr><td>'.$sno.'</td><td>'.$village_detail["village_code"].'</td><td>'.$village_detail["village_name"].'</td><td>'.$village_detail["no_of_hospital"].'</td><td>'.$village_detail["dec_date"].'</td><td>'.$village_detail["state_name"].'</td><td>'.$village_detail["district_name"].'</td><td>'.$village_detail["panchayat_name"].'</td></tr>';
					 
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