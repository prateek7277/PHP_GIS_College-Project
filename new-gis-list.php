<?php include('db.php'); ?>
<?php include('header.php'); ?>

<!-- recent projects -->


<div class="container">
	<div class="info"style="margin-top:5%;">
			<div class="framed-box">
				<div class="framed-box-wrap" style="background-color: #C6E3FF;background:-webkit-linear-gradient(rgb(159, 226, 194),rgb(136, 226, 150));">
					<div class="pricing-title" style="background: -webkit-linear-gradient(#00a900,rgb(45, 216, 127));">
					<h3  style="color: #fff;font-weight:bolder;">Add New GIS List</h3>
					</div>
					<div class="" style="padding-left: 38px;padding-bottom:22px;margin-left: 21%;">
                     <form action="#" method="post">
						<fieldset style="">
						<label for="name" class="blocklabel">GIS Title</label>
						<p class=""><input name="gistitle" class="input_bg" type="text" id="gistitle" value=""></p>
						
						<label for="website" class="blocklabel">State</label>
						<p><select name="ustate" class="input_bg" id="website" style="padding: 0px;height: 31px;width: 72%;">
							<option value="">Select State</option>
							<option value="delhi">Delhi</option>
							<option value="haryana">Haryana</option>
						
						</select>
						</p>
						
						<label for="website" class="blocklabel">City</label>
						<p><select name="ustate" class="input_bg" id="website" style="padding: 0px;height: 31px;width: 72%;">
							<option value="">Select State</option>
							<option value="delhi">Delhi</option>
							<option value="haryana">Haryana</option>
						
						</select>
						</p>
						
						<label for="website" class="blocklabel">District</label>
						<p><select name="ustate" class="input_bg" id="website" style="padding: 0px;height: 31px;width: 72%;">
							<option value="">Select State</option>
							<option value="delhi">Delhi</option>
							<option value="haryana">Haryana</option>
						
						</select>
						</p>
						
						<label for="website" class="blocklabel">Description</label>
						<p><textarea name="uaddress" class="textarea_bg" style="width: 69%;height: 90px;" id="website"></textarea></p>
						
						<div class="clearfix"></div>
						<p><input type="submit" value="Add GIS Record" class="button red  small full" style="width: 72%;padding: 5px;line-height:32px!important;margin-top:14px;height: 45px;"/></p>
											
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