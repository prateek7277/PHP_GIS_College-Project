<?php include('header.php'); ?>

<?php include('db.php'); ?>

<?php
error_reporting(0);
if($_POST['Send'])
{

$name=$_POST['name'];
$email=$_POST['email'];
$mobile=$_POST['mobile'];
$textarea=$_POST['textarea'];

$res=mysqli_query($con,"insert into contact_master(name,email,mobile,textarea) values('$name','$email','$mobile','$textarea')");
}

?>


<!-- page title -->
<div class="page-main-title">

	<div class="container">
		<div class="leaft-title"><h1>CONTACT GIS Team for more Information</h1></div>
	</div>
</div><!-- end page title -->
<?php if(@$res){

?>
<center><div class="success"><div class="message-box-wrap">Hey, You Message has been Sent successfully...<br>
</div></div></center>
<style>
.info{
display:none!important;
}
</style>
<?php
}else if($_POST && !$res){
echo '<h1 class="header">Plese Enter Valid Data.</h1>';
}
?>	

<!-- Content
======================================= -->  

<!-- content left area -->
<div id="content">
	<div class="container">
    
    	<div class="content-fullwidth">
        	
			<div id="content_area">
        	
            <div class="one_half">
            
            
            <div class="address-info">
				
            <p>Feel free to use this contact form for our instant messaging programs.</p>
            
            <p><br />Please be patient while waiting for response. (24/7 Support!)<br /><br />
            <strong>Phone General Inquiries: +91-9592225549</strong></p>
			<br /><br />
			<h4>Address Info</h4>
                        <ul>
                        <li>
                        <strong>Bhattachaya Lane</strong><br />
                        Mhavir Chowk,<br />
						Upper Bazar<br />
						Ranchi, Jharkhand-834001<br />
                        E-mail: <a href="mailto:prateekkumar7277@gmail.com">prateekkumar7277@gmail.com</a><br />
                       </li>
                        
                    </ul>
                </div>
            </div>
              
            
            <div class="one_half last">	            
            
            <h4>Contact Form</h4>
		
					<form action="#" method="post">
					
						<fieldset>
						
												
						<label for="name" class="blocklabel">Your Name*</label>
						<p class="" ><input name="yourname" class="input_bg" type="text" id="name" value=''/></p>
						
						
						<label for="email" class="blocklabel">E-Mail*</label>
						<p class="" ><input name="email" class="input_bg" type="text" id="email" value='' /></p>
						
						<label for="message" class="blocklabel">Your Message*</label>
						<p class=""><textarea name="textarea" class="textarea_bg" id="message" cols="20" rows="7" style="height: 97px;width: 68%;"></textarea></p>
						
						
						<p>
						<div class="clearfix"></div>
						<input name="Send" type="submit" value="CONTACT" class="button medium red align" id="send"  style="width: 72%;padding: 0px;line-height:32px!important;margin-top:0px;"/></p>
												
						</fieldset>
						
						</form> 
			</div>
            
            <div class="clearfix"></div>
            <div class="mar_top1"></div>
            
</div>

        </div><!-- end full width page -->

    
    </div>
</div>
<?php include('footer.php'); ?>