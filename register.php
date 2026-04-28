<?php include('db.php'); ?>
<?php include('header.php'); ?>
<?php
if($_POST){

$email=$_POST['email'];
$upass=$_POST['upass'];
$fname=$_POST['fname'];
$lname=$_POST['lname'];
$udob=$_POST['udob'];
$umobile=$_POST['umobile'];
$ugender=$_POST['ugender'];
$states=$_POST['ustate'];
$uaddress=$_POST['uaddress'];



$res=mysqli_query($con,"insert into user_master(email,upass,fname,lname,udob,umobile,gender,states,uaddress) values('$email','$upass','$fname','$lname','$udob','$umobile','$ugender','$states','$uaddress')");
}

if(@$res){
?>
<h2>Hey <?php echo $fname.' '.$lname; ?>,You have successfully Registered.<br>
Please <a href="login.php" style="color:red">Login</a> Now.

</h2>
<style>
.info{
display:none!important;
}
</style>
<?php
}else if($_POST && !$res){
echo '<h1>Invalid Data Plz Retry.</h1>';
}




?>

<!-- recent projects -->


<div class="container">
	<div class="info"style="margin:5%;">
			<div class="framed-box">
				<div class="framed-box-wrap">
					<div class="pricing-title">
					<h3>GIS Registration</h3>
					</div>
					<div class="" style="padding-left: 38px;padding-bottom:22px;height: 456px;margin-left: 21%;">
                     <form action="#" method="post">
						<div class="one_third">
						<fieldset style="width: 118%;">
						<label for="name" class="blocklabel">Email</label>
						<p class=""><input name="email" class="input_bg" type="text" id="name" value=""></p>
						
						<label for="website" class="blocklabel">Password</label>
						<p><input name="upass" class="input_bg" type="password" id="website" value=""></p>
						
						<label for="website" class="blocklabel">Retype Password</label>
						<p><input name="urepass" class="input_bg" type="password" id="website" value=""></p>
						
						<label for="website" class="blocklabel">First Name</label>
						<p><input name="fname" class="input_bg" type="text" id="website" value=""></p>
						
						<label for="website" class="blocklabel">Last Name</label>
						<p><input name="lname" class="input_bg" type="text" id="website" value=""></p>
						
						<label for="website" class="blocklabel">Date of Birth</label>
						<p><input name="udob" class="input_bg" type="date" id="website" value=""></p>
						
						</fieldset>
						</div>
						
						
						<div class="one_third">
						<fieldset style="width: 118%;">
						<label for="website" class="blocklabel">Mobile</label>
						<p><input name="umobile" class="input_bg" type="text" id="website" value=""></p>
						
						<label for="website" class="blocklabel">Gender</label>
						<p style="clear: both;padding: 7px;"><input name="ugender" class="" type="radio" id="website" value="male">Male <input name="ugender" class="" type="radio" id="website" value="female">Female </p>
							
						<label for="website" class="blocklabel">State</label>
						<p><select name="ustate" class="input_bg" id="website" style="padding: 0px;height: 31px;width: 75%;">
							<option value="">Select State</option>
							<option value="haryana">Punjab</option>
							<option value="delhi">Delhi</option>
							<option value="haryana">Haryana</option>
							<option value="haryana">Jharkhand</option>
							<option value="haryana">Bihar</option>
							<option value="haryana">Uttrakhand</option>
							<option value="haryana">Rajasthan</option>
							<option value="haryana">Uttar Pradesh</option>
							<option value="haryana">Maharashtra</option>
							<option value="haryana">Tamilnadu</option>
							<option value="haryana">Karnataka</option>
							<option value="haryana">Sikkim</option>
							<option value="haryana">Mizoram</option>
							<option value="haryana">Telangana</option>
							
					
						
						
						</select>
						</p>
						
						<label for="website" class="blocklabel">Address</label>
						<p><textarea name="uaddress" class="textarea_bg" style="width: 67%;height: 90px;" id="website"></textarea></p>
						
						<div class="clearfix"></div>
						<p><input type="submit" value="Register" class="button red  small full" style="width: 78%;padding: 0px;line-height:32px!important;margin-top:14px;"/></p>
											
						</fieldset>
						
						</div>
						</form>
					 
					</div>
				</div>
				
			</div>
		</div>

</div>
<?php include('footer.php'); ?>