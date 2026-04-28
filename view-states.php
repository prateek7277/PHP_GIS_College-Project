<?php include('db.php'); 
include('header.php');

$state_details=mysqli_query($con,"select * from  state_master");
?>

<!-- recent projects -->


<div class="container">

	<div class="info"style="margin-top:5%;">
			<div class="framed-box">
				<div class="framed-box-wrap" style="background-color: #C6E3FF;background:-webkit-linear-gradient(rgb(159, 226, 194),rgb(136, 226, 150));">
					<div class="pricing-title" style="background: -webkit-linear-gradient(#00a900,rgb(45, 216, 127));">
					<h3  style="color: #fff;font-weight:bolder;">View State</h3>
					</div>
					<div class="" style="">
                     <table class="gis-table">
						<tr><th>S.No</th><th>State Code</th><th>State Name</th><th>Capital Name</th><th>Dec. Date</th><th>CM Name</th></tr>
					 <?php
					 $sno=0;
					 while($state_detail=mysqli_fetch_array($state_details))
					 {
					 $sno++;
					 echo '<tr><td>'.$sno.'</td><td>'.$state_detail["state_code"].'</td><td>'.$state_detail["state_name"].'</td><td>'.$state_detail["capital_name"].'</td><td>'.$state_detail["dec_date"].'</td><td>'.$state_detail["cm_name"].'</td></tr>';
					 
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