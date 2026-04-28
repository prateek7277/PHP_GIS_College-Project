<!doctype html>
<head>
	<title>GIS by Prateek Kumar</title>
	
	<meta charset="utf-8">
	<meta name="keywords" content="" />
	<meta name="description" content="" />
    
    <!-- Favicon --> 
	<link rel="shortcut icon" href="images/favicon.html">
    
    <!-- this styles only adds some repairs on idevices  -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <!-- ######### CSS STYLES ######### -->
	
    <link rel="stylesheet" href="css/reset.css" type="text/css" />
	<link rel="stylesheet" href="css/style.css" type="text/css" />
    <link rel="stylesheet" href="css/gis.css" type="text/css" />
    
    <!-- responsive devices styles -->
	<link rel="stylesheet" media="screen" href="css/responsive-leyouts.css" type="text/css" />
    
<link rel="stylesheet" href="css/colors/green.css" />
<link rel="stylesheet" href="css/bg-patterns/pattern-default.css" />
    <!-- REVOLUTION BANNER CSS SETTINGS -->
	<link rel="stylesheet" type="text/css" href="js/rs-plugin/css/responsive.css" media="screen" />
	<link rel="stylesheet" type="text/css" href="js/rs-plugin/css/settings.css" media="screen" />
    
    <!-- jquery jcarousel -->
    <link rel="stylesheet" type="text/css" href="js/jcarousel/skin.css" />
    
    <!-- style switcher -->
    <script src="js/style-switcher/jquery-1.js"></script>
    <script src="js/style-switcher/styleselector.js"></script>
    
    <!-- main menu -->
    <script type="text/javascript" src="js/mainmenu/ddsmoothmenu.js"></script>
    <script type="text/javascript" src="js/mainmenu/jquery-1.7.1.min.js"></script>
    <script type="text/javascript" src="js/mainmenu/selectnav.js"></script>
    
	<!-- jquery jcarousel -->
 	<script type="text/javascript" src="js/jcarousel/jquery.jcarousel.min.js"></script>
    
	<!-- REVOLUTION jQuery KenBurn Slider  -->
	<script type="text/javascript" src="js/rs-plugin/js/jquery.themepunch.plugins.min.js"></script>
    <script type="text/javascript" src="js/rs-plugin/js/jquery.themepunch.revolution.min.js"></script>

    
</head>

<body>
<?php  session_start(); ?>
<div id="page_wrapper_full">

	<div class="top_section">
    
    	<div class="container">

    		<div class="two_one"><a href="index.php" class="site_logo"><img src="images/colors/green/logo.png" style="height: 118px;margin-top: -24px;"/></a></div><!-- end logo -->
        
        	<div class="two_third last">
            	
       <nav id="access" class="access" role="navigation">
        <div id="menu" class="menu">
        	
        	<ul id="tiny">
            	<li><a href="index.php" class="active">HOME</a></li>
				<li><a href="contact.php">CONTACT US</a></li>
                <?php 
				if(isset($_SESSION["id"])){
				//session_start();
				?>
					<li><a href="profile.php" >MY PROFILE</a></li>
					<li><a href="logout.php" >LOGOUT</a></li>
				<?php }else{ ?>
					<li><a href="register.php" >REGISTER</a></li>
					<li><a href="login.php" >LOGIN</a></li>
                <?php } ?>
				
			</ul>
		</div>
  	</nav>
                
            </div>

		</div>

	</div><!-- end top -->