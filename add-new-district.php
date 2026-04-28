<?php include('db.php'); 
include('header.php'); 

	if($_POST){

$district_code=$_POST["district_code"];
$district_name=$_POST["district_name"];
$add_date=date('y-m-d');
$no_of_mp=$_POST["no_of_mp"];
$state_name=$_POST["state_name"];
$res=mysqli_query($con,"insert into district_master(district_code,district_name,dec_date,no_of_mp,state_name) values('$district_code','$district_name','$add_date','$no_of_mp','$state_name')");
}
?>

<!-- recent projects -->


<div class="container">

	<div class="info"style="margin-top:5%;">
	<?php if(@$res){ echo '<div id="div4" class="error">
		<div class="message-box-wrap">
		   State Has been Added. <a href="view-district.php">View district</a>
		</div></div>'; }?>
			<div class="framed-box">
				<div class="framed-box-wrap" style="background-color: #C6E3FF;background:-webkit-linear-gradient(rgb(159, 226, 194),rgb(136, 226, 150));">
					<div class="pricing-title" style="background: -webkit-linear-gradient(#00a900,rgb(45, 216, 127))">
					<h3  style="color: #fff;font-weight:bolder;">ADD NEW DISTRICT.</h3>
					</div>
					<div class="" style="padding-left: 38px;padding-bottom:22px;margin-left: 21%;">
                     <form action="#" method="post">
						<fieldset style="">
						<label for="name" class="blocklabel">District Code</label>
						<p class=""><input name="district_code" class="input_bg" type="text" id="gistitle" value=""></p>
						
						<label for="name" class="blocklabel">District Name</label>
						<p class=""><input name="district_name" class="input_bg" type="text" id="gistitle" value=""></p>
						
						<label for="name" class="blocklabel">No of MP</label>
						<p class=""><input name="no_of_mp" class="input_bg" type="text" id="gistitle" value=""></p>
											
						<label for="name" class="blocklabel">State Name</label>
						
						<p class=""><select name="state_name" class="input_bg" id="gistitle" style="width: 72%;height: 36px;">
						<option>- Select State -</option>
						<?php $state_details=mysqli_query($con,"select * from  state_master");
						while($state_detail=mysqli_fetch_array($state_details))
						{ ?>
						<option value="<?php echo $state_detail["state_name"]; ?>"><?php echo $state_detail["state_name"]; ?></option>
						<?php }?>
						</select></p>
						
						<div class="clearfix"></div>
						<p><input type="submit" value="Add District" class="button red  small full" style="width: 72%;padding: 5px;line-height:32px!important;margin-top:14px;height: 45px;"/></p>
											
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