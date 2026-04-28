<?php include('db.php'); 
include('header.php'); 

	if($_POST){

$panchayat_code=$_POST["panchayat_code"];
$panchayat_name=$_POST["panchayat_name"];
$mukhiya_name=$_POST["mukhiya_name"];
$add_date=date('y-m-d');
$state_name=$_POST["state_name"];
$district_name=$_POST["district_name"];
$res=mysqli_query($con,"insert into panchayat_master(panchayat_code,panchayat_name,mukhiya_name,dec_name,state_name,district_name) values('$panchayat_code','$panchayat_name','$mukhiya_name','$add_date','$state_name','$district_name')");
}
?>

<!-- recent projects -->


<div class="container">

	<div class="info"style="margin-top:5%;">
	<?php if(@$res){ echo '<div id="div4" class="error">
		<div class="message-box-wrap">
		   Panchayat Has been Added. <a href="view-panchayat.php">View Panchayat</a>
		</div></div>'; }?>
			<div class="framed-box">
				<div class="framed-box-wrap" style="background-color: #C6E3FF;background: -webkit-linear-gradient(#00a900,rgb(45, 216, 127));">
					<div class="pricing-title" style="background: -webkit-linear-gradient(#00a900,rgb(45, 216, 127))">
					<h3  style="color: #fff;font-weight:bolder;">ADD NEW PANCHAYAT.</h3>
					</div>
					<div class="" style="padding-left: 38px;padding-bottom:22px;margin-left: 21%;">
                     <form action="#" method="post">
						<fieldset style="">
						<label for="name" class="blocklabel">Panchayat Code</label>
						<p class=""><input name="panchayat_code" class="input_bg" type="text" id="gistitle" value=""></p>
						
						<label for="name" class="blocklabel">Panchayat Name</label>
						<p class=""><input name="panchayat_name" class="input_bg" type="text" id="gistitle" value=""></p>
						
						<label for="name" class="blocklabel">Mukhiya Name</label>
						<p class=""><input name="mukhiya_name" class="input_bg" type="text" id="gistitle" value=""></p>
											
						<label for="name" class="blocklabel">State Name</label>
						
						<p class=""><select name="state_name" class="input_bg" id="gistitle" style="width: 72%;height: 36px;">
						<option>- Select State -</option>
						<?php $state_details=mysqli_query($con,"select * from  state_master");
						while($state_detail=mysqli_fetch_array($state_details))
						{ ?>
						<option value="<?php echo $state_detail["state_name"]; ?>"><?php echo $state_detail["state_name"]; ?></option>
						<?php }?>
						</select></p>
						
						<label for="name" class="blocklabel">District Name</label>
						
						<p class=""><select name="district_name" class="input_bg" id="gistitle" style="width: 72%;height: 36px;">
						<option>- Select District -</option>
						<?php $district_details=mysqli_query($con,"select * from  district_master");
						while($district_detail=mysqli_fetch_array($district_details))
						{ ?>
						<option value="<?php echo $district_detail["district_name"]; ?>"><?php echo $district_detail["district_name"]; ?></option>
						<?php }?>
						</select></p>
						
						<div class="clearfix"></div>
						<p><input type="submit" value="Add Panchayat" class="button red  small full" style="width: 72%;padding: 5px;line-height:32px!important;margin-top:14px;height: 45px;"/></p>
											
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