<?php include('db.php'); 
include('header.php'); 

	if($_POST){

$state_code=$_POST["state_code"];
$state_name=$_POST["state_name"];
$capital_name=$_POST["capital_name"];
$cm_name=$_POST["cm_name"];
$add_date=date('y-m-d');
$res=mysqli_query($con,"insert into state_master(state_code,state_name,capital_name,dec_date,cm_name) values('$state_code','$state_name','$capital_name','$add_date','$cm_name')");
}



?>


<!-- recent projects -->


<div class="container">

	<div class="info"style="margin-top:5%;">
	<?php if(@$res){ echo '<div id="div4" class="error">
		<div class="message-box-wrap">
		   State Has been Added. <a href="view-states.php">View States</a>
		</div></div>'; }?>
			<div class="framed-box">
				<div class="framed-box-wrap" style="background-color: #C6E3FF;background:-webkit-linear-gradient(rgb(159, 226, 194),rgb(136, 226, 150));">
					<div class="pricing-title" style="background: -webkit-linear-gradient(#00a900,rgb(45, 216, 127));">
					<h3  style="color: #fff;font-weight:bolder;">Add New State</h3>
					</div>
					<div class="" style="padding-left: 38px;padding-bottom:22px;margin-left: 21%;">
                     <form action="" method="post">
						<fieldset style="">
						<label for="name" class="blocklabel">State Code</label>
						<p class=""><input name="state_code" class="input_bg" type="text" id="gistitle" value=""></p>
						
						<label for="name" class="blocklabel">State Name</label>
						<p class=""><input name="state_name" class="input_bg" type="text" id="gistitle" value=""></p>
						
						<label for="name" class="blocklabel">Capital Name</label>
						<p class=""><input name="capital_name" class="input_bg" type="text" id="gistitle" value=""></p>
											
						<label for="name" class="blocklabel">CM Name</label>
						<p class=""><input name="cm_name" class="input_bg" type="text" id="gistitle" value=""></p>
						
						<div class="clearfix"></div>
						<p><input type="submit" value="Add State" class="button red  small full" style="width: 72%;padding: 5px;line-height:32px!important;margin-top:14px;height: 45px;"/></p>
											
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