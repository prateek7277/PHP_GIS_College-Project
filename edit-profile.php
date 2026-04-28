<?php 
include('db.php');
include('header.php');

if($_POST){

$email=$_POST["email"];
$upass=$_POST["upass"];
$fname=$_POST["fname"];
$lname=$_POST["lname"];
$udob=$_POST["udob"];
$umobile=$_POST["umobile"];
$ugender=$_POST["ugender"];
$states=$_POST["ustate"];
$uaddress=$_POST["uaddress"];



$res=mysqli_query($con,"update user_master set email='$email', upass='$upass', fname='$fname', lname='$lname', udob='$udob', umobile='$umobile', gender='$ugender', states='$states', uaddress='$uaddress' where uid=$_SESSION[id]");
}

if(@$res){
	$_SESSION["id"]=$user_info["uid"];
			
		$_SESSION["email"]=$email;
		$_SESSION["upass"]=$upass;
		$_SESSION["fname"]=$fname;
		$_SESSION["lname"]=$lname;
		$_SESSION["udob"]=$udob;
		$_SESSION["umobile"]=$umobile;
		$_SESSION["gender"]=$gender;
		$_SESSION["states"]=$states;
		$_SESSION["uaddress"]=$uaddress;
		$_SESSION["urole"]=$urole;
?>
<h1 style="padding: 64px;">Hey <?php echo $fname.' '.$lname; ?> , Your Profile Has been Updated in GIS records Successfully.<br>
Please <a href="login.php" style="color:red">Login</a> to contunue with <b>GIS</b>.

</h1>
<style>
.info{
display:none!important;
}
</style>
<?php
}else if($_POST && !$res){
echo '<h1>Something Wrong in your data, Plz retry.</h1>';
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
						<p class=""><input name="email" class="input_bg" type="text" id="name"  value="<?php echo $_SESSION["email"]; ?>" readonly style="cursor:no-drop;background-color: #FDD;" title="You can't change your Login ID"></p>
						
						<label for="website" class="blocklabel">Password</label>
						<p><input name="upass" class="input_bg" type="password" id="website" value="<?php echo $_SESSION["upass"]; ?>"></p>
						
						<label for="website" class="blocklabel">Retype Password</label>
						<p><input name="urepass" class="input_bg" type="password" id="website" value="<?php echo $_SESSION["upass"]; ?>"></p>
						
						<label for="website" class="blocklabel">First Name</label>
						<p><input name="fname" class="input_bg" type="text" id="website" value="<?php echo $_SESSION["fname"]; ?>"></p>
						
						<label for="website" class="blocklabel">Last Name</label>
						<p><input name="lname" class="input_bg" type="text" id="website" value="<?php echo $_SESSION["lname"]; ?>"></p>
						
						<label for="website" class="blocklabel">Date of Birth</label>
						<p><input name="udob" class="input_bg" type="date" id="website" value="<?php echo $_SESSION["udob"]; ?>"></p>
						
						</fieldset>
						</div>
						
						
						<div class="one_third">
						<fieldset style="width: 118%;">
						<label for="website" class="blocklabel">Mobile</label>
						<p><input name="umobile" class="input_bg" type="text" id="website" value="<?php echo $_SESSION["umobile"]; ?>"></p>
						
						<label for="website" class="blocklabel">Gender</label>
						<p style="clear: both;padding: 7px;"><input name="ugender" class="" type="radio" id="website" value="male" <?php if($_SESSION["gender"]=='male'){ echo 'checked';}?>>Male <input name="ugender" class="" type="radio" id="website" value="female" <?php if($_SESSION["gender"]=='female'){ echo 'checked';}?>>Female </p>
							
						<label for="website" class="blocklabel">State</label>
						<p><select name="ustate" class="input_bg" id="website" style="padding: 0px;height: 31px;width: 75%;">
							<option value="">Select State</option>
							<option value="delhi" <?php if($_SESSION["states"]=='delhi'){ echo 'selected';}?>>Delhi</option>
							<option value="haryana" <?php if($_SESSION["states"]=='haryana'){ echo 'selected';}?>>Haryana</option>
						
						</select>
						</p>
						
						<label for="website" class="blocklabel">Address</label>
						<p><textarea name="uaddress" class="textarea_bg" style="width: 67%;height: 90px;" id="website"><?php echo $_SESSION["uaddress"]; ?></textarea></p>
						
						<div class="clearfix"></div>
						<p><input type="submit" value="Update Records" class="button red  small full" style="width: 78%;padding: 0px;line-height:32px!important;margin-top:14px;"/></p>
											
						</fieldset>
						
						</div>
						</form>
					 
					</div>
				</div>
				
			</div>
		</div>

</div>
<?php include('footer.php'); ?>