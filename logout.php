<?php 
session_start();
unset($_SESSION['id']);
session_destroy();

include('header.php');
?>
<!-- recent projects -->


<div class="container"style="margin-top:100px">
	<div id="div4" class="error">
		<div class="message-box-wrap">
		   You have successsfully logged out.
		</div>
	</div>


</div>
<?php include('footer.php'); ?>