<?php include('db.php'); 
include('header.php'); 

	if($_POST){

$male_population=$_POST["male_population"];
$female_population=$_POST["female_population"];
$child_population=$_POST["child_population"];
$state_name=$_POST["state_name"];
$district_name=$_POST["district_name"];
$panchayat_name=$_POST["panchayat_name"];
$village_name=$_POST["village_name"];

$res=mysqli_query($con,"insert into population_master(male_population,female_population,child_population,state_name,district_name,panchayat_name,village_name) values('$male_population','$female_population','$child_population','$state_name','$district_name','$panchayat_name','$village_name')");
}
?>

<!-- recent projects -->


<div class="container">

	<div class="info"style="margin-top:5%;">
	<?php if(@$res){ echo '<div id="div4" class="error">
		<div class="message-box-wrap">
		   Village Has been Added. <a href="view-population.php">View Population</a>
		</div></div>'; }?>
			<div class="framed-box">
				<div class="framed-box-wrap" style="background-color: #C6E3FF;background:-webkit-linear-gradient(rgb(159, 226, 194),rgb(136, 226, 150));">
					<div class="pricing-title" style="background: -webkit-linear-gradient(#00a900,rgb(45, 216, 127));">
					<h3  style="color: #fff;font-weight:bolder;">ADD POPULATION.</h3>
					</div>
					<div class="" style="padding-left: 38px;padding-bottom:22px;margin-left: 21%;">
                     <form action="#" method="post">
						<fieldset style="">
						<label for="name" class="blocklabel">Male Population</label>
						<p class=""><input name="male_population" class="input_bg" type="text" id="gistitle" value=""></p>
						
						<label for="name" class="blocklabel">Female Population</label>
						<p class=""><input name="female_population" class="input_bg" type="text" id="gistitle" value=""></p>
						
						<label for="name" class="blocklabel">Child Population</label>
						<p class=""><input name="child_population" class="input_bg" type="text" id="gistitle" value=""></p>
						
						<label for="name" class="blocklabel">State Name</label>
						
						<p class=""><select name="state_name" class="input_bg" id="gistitle" style="width: 72%;height: 36px;" required>
						<option value="">- Select State -</option>
						<?php $state_details=mysqli_query($con,"select * from  state_master");
						while($state_detail=mysqli_fetch_array($state_details))
						{ ?>
						<option value="<?php echo $state_detail["state_name"]; ?>"><?php echo $state_detail["state_name"]; ?></option>
						<?php }?>
						</select></p>
						
						<label for="name" class="blocklabel">District Name</label>
						
						<p class=""><select name="district_name" class="input_bg" id="gistitle" style="width: 72%;height: 36px;" required>
						<option value="">- Select District -</option>
						<?php $district_details=mysqli_query($con,"select * from  district_master");
						while($district_detail=mysqli_fetch_array($district_details))
						{ ?>
						<option value="<?php echo $district_detail["district_name"]; ?>"><?php echo $district_detail["district_name"]; ?></option>
						<?php }?>
						</select></p>
						
						<label for="name" class="blocklabel">Panchayat Name</label>
						
						<p class=""><select name="panchayat_name" class="input_bg" id="gistitle" style="width: 72%;height: 36px;" required>
						<option value="">- Select Panchayat -</option>
						<?php $panchayat_details=mysqli_query($con,"select * from  panchayat_master");
						while($panchayat_detail=mysqli_fetch_array($panchayat_details))
						{ ?>
						<option value="<?php echo $panchayat_detail["panchayat_name"]; ?>"><?php echo $panchayat_detail["panchayat_name"]; ?></option>
						<?php }?>
						</select></p>
						
						<label for="name" class="blocklabel">Village Name</label>
						
						<p class=""><select name="village_name" class="input_bg" id="gistitle" style="width: 72%;height: 36px;" required>
						<option value="">- Select Village -</option>
						<?php $village_details=mysqli_query($con,"select * from  village_master");
						while($village_details=mysqli_fetch_array($village_details))
						{ ?>
						<option value="<?php echo $village_details["village_name"]; ?>"><?php echo $village_details["village_name"]; ?></option>
						<?php }?>
						</select></p>
						
						<div class="clearfix"></div>
						<p><input type="submit" value="Add Village" class="button red  small full" style="width: 72%;padding: 5px;line-height:32px!important;margin-top:14px;height: 45px;"/></p>
											
						</fieldset>
						
						</form>
					 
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