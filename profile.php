<?php include('db.php'); ?>
<?php include('header.php'); ?>

<!-- recent projects -->


<div class="container"><br>	
<?php if(isset($_SESSION["id"])){
	echo '<div class="success"><div class="message-box-wrap">Hey '.$_SESSION["fname"].' '.$_SESSION["lname"].', Welcome in the world of Geographical Information System.	</div></div>';
	echo '<style>.framed-box{visibility:hidden;}</style>';
?>
<?php 
//session_start();

if($_SESSION["urole"]=='admin') { ?>
<div style="margin-left: 5%;display: inline-block;width: auto;">
	<a href="edit-profile.php" class="button green large align opt">Edit Profile</a><br>	
	<a href="new-gis-list.php" class="button green large align opt">Add new GIS Listing</a><br>	
	<a href="add-new-state.php" class="button green large align opt">Add new State</a><br>	
	<a href="add-new-district.php" class="button green large align opt">Add new District</a><br>
	
</div>
<div style="margin-left: 5%;display: inline-block;width: auto;float:left;">
	<a href="add-new-panchayat.php" class="button green large align opt">Add new Panchayat</a><br>	
	<a href="add-new-villege.php" class="button green large align opt">Add new Villege</a><br>
	<a href="add-population.php" class="button green large align opt">Add Population</a><br>
	<a href="view-states.php" class="button green large align opt">View State</a><br>
</div>
<div style="margin-left: 5%;display: inline-block;width: auto;">
	<a href="view-district.php" class="button green large align opt">View District</a><br>
	<a href="view-panchayat.php" class="button green large align opt">View Panchayat</a><br>	
	<a href="view-village.php" class="button green large align opt">View Villege</a><br>
	<a href="view-population.php" class="button green large align opt">View Population</a><br>
</div>
<?php } else{ ?>
<div style="margin-left: 20%;display: inline-block;width: auto;float:left;">
	<a href="edit-profile.php" class="button green large align opt">Edit Profile</a><br>	
	<a href="view-states.php" class="button green large align opt">View State</a><br>	
	<a href="view-district.php" class="button green large align opt">View District</a><br>
</div>
<div style="margin-left: 20%;display: inline-block;width: auto;">
	<a href="view-panchayat.php" class="button green large align opt">View Panchayat</a><br>	
	<a href="view-village.php" class="button green large align opt">View Villege</a><br>
	<a href="view-population.php" class="button green large align opt">View Population</a><br>
</div>

<?php } ?>
<?php	
}else{
	echo '<div class="error"><div class="message-box-wrap">Login Error</div></div>';
	echo '<style>.framed-box{border-color:#BD6767;}.framed-box-wrap{background-color:#FDD;}</style>';
}?>
	<div class="one_third"style="margin-left: 35%;">
			<div class="framed-box">
				<div class="framed-box-wrap">
					<div class="pricing-title">
					<h3>Login</h3>
					</div>
					<div class="" style="padding-left: 38px;padding-bottom:22px;">
                     <form action="#" method="post" id="login-form">
						<fieldset style="width: 118%;">
						<label for="name" class="blocklabel">Email</label>
						<p class=""><input name="email" class="input_bg" type="text" id="name" value=""></p>
						<label for="website" class="blocklabel">Password</label>
						<p><input name="upass" class="input_bg" type="password" id="website" value=""></p>
						
						<div class="clearfix"></div>
						<label for="name" class="blocklabel"></label>
						<p><input type="submit" value="Login" class="button red  medium full" style="width: 74%;padding: 0px;margin-top:8px;"/></p>
											
						</fieldset>
						
						</form>
					 
					</div>
				</div>
				
			</div>
		</div>

</div>
<?php include('footer.php'); ?>
<style>
.opt{
width:235px;
margin-top:2px;
}
</style>