<?php 
include('db.php'); 
include('header.php');
$district_details=mysqli_query($con,"select * from  district_master");

 ?>

<!-- recent projects -->


<div class="container">

	<div class="info"style="margin-top:5%;">
			<div class="framed-box">
				<div class="framed-box-wrap" style="background-color: #C6E3FF;background:-webkit-linear-gradient(rgb(159, 226, 194),rgb(136, 226, 150));">
					<div class="pricing-title" style="background: -webkit-linear-gradient(#00a900,rgb(45, 216, 127));">
					<h3  style="color: #fff;font-weight:bolder;">View District</h3>
					</div>
					<div class="" style="">
                     <table class="gis-table">
						<tr><th>S.No</th><th>District Code</th><th>District Name</th><th>Dec. Date</th><th>No. of MP</th><th>State Name</th></tr>
					 <?php
					 $sno=0;
					 while($district_detail=mysqli_fetch_array($district_details))
					 {
					 $sno++;
					 echo '<tr><td>'.$sno.'</td><td>'.$district_detail["district_code"].'</td><td>'.$district_detail["district_name"].'</td><td>'.$district_detail["dec_date"].'</td><td>'.$district_detail["no_of_mp"].'</td><td>'.$district_detail["state_name"].'</td></tr>';
					 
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