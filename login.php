<?php include('db.php'); 

if($_POST){

$res=mysqli_query($con,"select * from user_master where email='$_POST[email]' and upass='$_POST[upass]' ");
if($user_info=mysqli_fetch_array($res)){
		session_start();
		$_SESSION["id"]=$user_info["uid"];
		$_SESSION["email"]=$user_info["email"];
		$_SESSION["upass"]=$user_info["upass"];
		$_SESSION["fname"]=$user_info["fname"];
		$_SESSION["lname"]=$user_info["lname"];
		$_SESSION["udob"]=$user_info["udob"];
		$_SESSION["umobile"]=$user_info["umobile"];
		$_SESSION["gender"]=$user_info["gender"];
		$_SESSION["states"]=$user_info["states"];
		$_SESSION["uaddress"]=$user_info["uaddress"];
		$_SESSION["urole"]=$user_info["urole"];
		
		?>
		<script>
			alert("Login Success.");
			document.location.href="profile.php";
		</script>
		<?php
	}
}


?>
<?php include('header.php'); ?>

<!-- recent projects -->


<div class="container"><br>	
<?php if(isset($_SESSION["id"])){
	echo '<div class="success"><div class="message-box-wrap">Hey '.$_SESSION["fname"].' '.$_SESSION["lname"].', Welcome in the world of Geographical Information System.	</div></div>';
	echo '<style>.framed-box{visibility:hidden;}</style>';
?>

<?php	
}else if($_POST){
	echo '<div class="error"><div class="message-box-wrap">Login Error</div></div>';
	echo '<style>.framed-box{border-color:#BD6767;}.framed-box-wrap{background-color:#FDD;}</style>';
}?>
	<div class="one_third"style="margin-left: 35%;">
			<div class="framed-box">
				<div class="framed-box-wrap">
					<div class="pricing-title">
					<h3>Login</h3>
					</div>
					<div class="" style="padding-left: 38px;padding-bottom:22px;background-color: rgb(162, 243, 171);">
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