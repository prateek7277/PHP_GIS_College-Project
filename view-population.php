<?php 
include('db.php'); 
include('header.php');
$population_details=mysqli_query($con,"select * from  population_master");

?>

<!-- recent projects -->


<div class="container">

	<div class="info"style="margin-top:5%;">
			<div class="framed-box">
				<div class="framed-box-wrap" style="background-color: #C6E3FF;background:-webkit-linear-gradient(rgb(159, 226, 194),rgb(136, 226, 150));">
					<div class="pricing-title" style="background: -webkit-linear-gradient(#00a900,rgb(45, 216, 127));">
					<h3  style="color: #fff;font-weight:bolder;">View Population</h3>
					</div>
					<div class="" style="">
                     <table class="gis-table">
						<tr><th>S.No</th><th>Male Population</th><th>Female Population</th><th>Child Population</th><th>State Name</th><th>District Name</th><th>Panchayat Name</th><th>Village Name</th></tr>
					 <?php
					 $sno=0;
					 while($population_detail=mysqli_fetch_array($population_details))
					 {
					 $sno++;
					 echo '<tr><td>'.$sno.'</td><td>'.$population_detail["male_population"].'</td><td>'.$population_detail["female_population"].'</td><td>'.$population_detail["child_population"].'</td><td>'.$population_detail["state_name"].'</td><td>'.$population_detail["district_name"].'</td><td>'.$population_detail["panchayat_name"].'</td><td>'.$population_detail["village_name"].'</td></tr>';
					 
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