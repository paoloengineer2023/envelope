<?php
session_start();
if($_SESSION['user_type']<>0)
{
	unset($_SESSION['sess_user_id']);
	unset($_SESSION['user_type']);
	header("Location:../index.php");
}
if($_SESSION['sess_user_id']>0 && $_SESSION['user_type']==0)
{	
		include("connexion.php");
		echo '<div id="login_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true" data-backdrop="false" style="margin-top:40px!important;">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div id="show_popup"></div>
				</div>
			</div>
		</div>

		<!DOCTYPE html>

		<html lang="en">
		<head>
		  <meta charset="utf-8">
		  <meta name="viewport" content="width=device-width, initial-scale=1">
		  <title>Administration</title>
		  <link rel="stylesheet" href="ZXCVRTYHTDVJ/JS/popup/css/bootstrap.min.css">
		  <script src="ZXCVRTYHTDVJ/AJAX/jquery.min.js"></script>
		  <script src="ZXCVRTYHTDVJ/JS/popup/js/bootstrap.bundle.min.js"></script>
		  <link rel="stylesheet" href="template/template/themes/v3/dist/css/css.css">
		  <link rel="stylesheet" href="template/template/themes/v3/plugins/fontawesome-free/css/all.min.css">
		  <link rel="stylesheet" href="template/code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
		  <link rel="stylesheet" href="template/template/themes/v3/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
		  <link rel="stylesheet" href="template/template/themes/v3/plugins/icheck-bootstrap/icheck-bootstrap.min.css">';
		  if(!isset($_GET["p"]) || $_GET["p"]=="0") echo '<link rel="stylesheet" href="template/template/themes/v3/plugins/jqvmap/jqvmap.min.css">';
		  echo '<link rel="stylesheet" href="template/template/themes/v3/dist/css/adminlte.min2167.css?v=3.2.0">
		  <link rel="stylesheet" href="template/template/themes/v3/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
		  <link rel="stylesheet" href="template/template/themes/v3/plugins/daterangepicker/daterangepicker.css">
		  <link rel="stylesheet" href="template/template/themes/v3/dist/css/sensu.css">
		  <script language="JavaScript" type="text/javascript">
		  function show_popup(t,u,en,abc)
		  {
					if(en==1) jQuery.noConflict();
					$("#login_modal").modal("show");
					$("#login_modal").modal("handleUpdate");
					$.ajax({
							type: "POST",
							url: "ZXCVRTYHTDVJ/AJAX/AJAX_show_popup.php",
							cache: false,
							data: {t:t,u:u,abc:abc},
							dataType: "html"
					})
					.done(function( html ) 
					{
						if(u==7)
						{
							$.getScript("ZXCVRTYHTDVJ/JS/datetime-picker/build/jquery.datetimepicker.full.min.js").done(function( script, textStatus )
							{
								jQuery("#f2").datetimepicker({
									  format:"Y-m-d G:i:s",
									  timepicker:true
								});
							});
						}
						$("#show_popup").empty();
						$("#show_popup").append( html );
					});
			}
			function addRow(nb) 
			{
								   document.form1.nb.value=nb;
									$.ajax({
											  type: \'POST\',
											  url: \'ZXCVRTYHTDVJ/AJAX/AJAX_product_pic.php\',
											  cache: false,
											  data: { nb:nb },
											  dataType: \'html\'
											})
											  .done(function( html ) 
											  {
													$( \'#ppc\').empty();
													$( \'#ppc\').append( html );
											  });
					}
			</script>
		</head>

		<body class="sidebar-mini layout-fixed sidebar-collapse sidebar-closed">
		  <div class="wrapper">

			<div class="preloader flex-column justify-content-center align-items-center">
			  <img class="animation__shake" src="icons/loading.gif" alt="AdminLTELogo" height="60" width="60">
			</div>

			<nav class="main-header navbar navbar-expand navbar-white navbar-light">

			  <ul class="navbar-nav">
				<li class="nav-item">
				  <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
				</li>
			  </ul>

			  <ul class="navbar-nav ml-auto">
				<li class="nav-item">
				  <a class="nav-link" data-widget="fullscreen" href="index.php?p=100" role="button">
					<img src="icons/logout.png" height="20px" width="20px"></img>
				  </a>
				</li>
				
				<li class="nav-item">
				  <a class="nav-link" data-widget="fullscreen" href="#" role="button">
					<i class="fas fa-expand-arrows-alt"></i>
				  </a>
				</li>
				<li class="nav-item">
				  <a class="nav-link" data-widget="control-sidebar" data-controlsidebar-slide="true" href="#" role="button">
					<i class="fas fa-th-large"></i>
				  </a>
				</li>
			  </ul>
			</nav>


			<aside class="main-sidebar sidebar-dark-primary elevation-4">

			  <a href="index.php" class="brand-link">
				<center>Digital Dynamics</center>
			  </a>

			  <div class="sidebar">

				<div class="user-panel mt-3 pb-3 mb-3 d-flex">
				  <div class="image">
					<img src="template/template/themes/v3/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
				  </div>
				  <div class="info">
					<a href="#" class="d-block">'.$_SESSION['sess_fullname'].'</a>
				  </div>
				</div>

				<div class="form-inline">
				  <div class="input-group" data-widget="sidebar-search">
					<input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
					<div class="input-group-append">
					  <button class="btn btn-sidebar">
						<i class="fas fa-search fa-fw"></i>
					  </button>
					</div>
				  </div>
				</div>

				<nav class="mt-2">
				  <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
					<li class="nav-item menu-open">
					  <ul class="nav nav-treeview">
						<li class="nav-item">
						  <a href="index.php" class="nav-link">
							<i class="nav-icon fas fa-tachometer-alt"></i>
							<p>Dashboard</p>
						  </a>
						</li>
					  </ul>
					</li>


					<li class="nav-item menu-open">
					  <a href="#" class="nav-link">
						<p>
						  Users
						  <i class="right fas fa-angle-left"></i>
						</p>
					  </a>
					  <ul class="nav nav-treeview">
						<li class="nav-item">
						  <a href="index.php?p=1" class="nav-link">
							<i class="fa fa-users text-light nav-icon"></i>
							<p>Admin</p>
						  </a>
						</li>
					  </ul>
					</li>

					<li class="nav-item menu-open">
					  <a href="#" class="nav-link">                
						<p>
						  Products
						  <i class="right fas fa-angle-left"></i>
						</p>
					  </a>
					  <ul class="nav nav-treeview">
						<li class="nav-item">
						  <a href="index.php?p=2" class="nav-link">
							<img src="icons/purchase_order.png" width="20px" height="20px">
							<p style="padding-left:10px;">Update Invoices</p>
						  </a>
						</li>
						<li class="nav-item">
						  <a href="index.php?p=3" class="nav-link">
							<img src="icons/purchase_order.png" width="20px" height="20px">
							<p style="padding-left:10px;">Print Invoices</p>
						  </a>
						</li>
<li class="nav-item">
						  <a href="index.php?p=10" class="nav-link">
							<img src="icons/purchase_order.png" width="20px" height="20px">
							<p style="padding-left:10px;">Print Invoices - Settings</p>
						  </a>
						</li>
						<li class="nav-item">
						  <a href="index.php?p=4" class="nav-link">
							<i class="fa fa-users text-light nav-icon"></i>
							<p>Clients</p>
						  </a>
						</li>
						<li class="nav-item">
						  <a href="index.php?p=300" class="nav-link">
							<i class="fa fa-users text-light nav-icon"></i>
							<p>Clients => Collectors</p>
						  </a>
						</li>
						<li class="nav-item">
						  <a href="index.php?p=5" class="nav-link">
							<img src="icons/product.png" width="20px" height="20px">
							<p style="padding-left:10px;">Buildings</p>
						  </a>
						</li>
						<li class="nav-item">
						  <a href="index.php?p=6" class="nav-link">
							<img src="icons/product_category.png" width="20px" height="20px"></img>
							<p style="padding-left:10px;">Prices</p>
						  </a>
						</li>
						<li class="nav-item">
						  <a href="index.php?p=8" class="nav-link">
							<img src="icons/supplier.png" width="20px" height="20px"></img>
							<p style="padding-left:10px;">Years</p>
						  </a>
						</li>
					  </ul>
					</li>

					<li class="nav-item menu-open">
					  <a href="#" class="nav-link">
						<i class="nav-icon fas fa-list"></i>
						<p>
						  Reports
						  <i class="right fas fa-angle-left"></i>
						</p>
					  </a>
					  <ul class="nav nav-treeview">
					    <li class="nav-item">
						  <a href="index.php?p=9" class="nav-link">
							<img src="icons/purchase_order.png" width="20px" height="20px">
							<p style="padding-left:10px;">Monthly report</p>
						  </a>
						</li>                
					  </ul>
					</li>
				  </ul>
				</nav>

			  </div>

			</aside>
			
			<div class="content-wrapper">
			<div id="loading-image" style="display:none;position: absolute;top: 50%;left: 50%;transform: translate(0, -50%);z-index:99999!important;"><img src="icons/loading.gif" width="60px" height="60px"></div>';
		switch ($_GET["p"]) 
		{
			default: {
				include("home.php");
				break;
			  }
			case "0": {
				include("home.php");
				break;
			  }
			case "1": {
				$t=1;
				include("manage.php");
				break;
			  }
			case "2": 
			{
				include("update_invoices.php");
				break;
			}
			case "3": {
				include("print_invoices.php");
				break;
			  }
			case "4": {
				$t=2;
				include("manage.php");
				break;
			  }
			case "5": {
				$t=3;
				include("manage.php");
				break;
			  }
			case "6": {
				$t=4;
				include("manage.php");
				break;
			  }
			case "7": {
				$t=5;
				include("manage.php");
				break;
			  }
			case "8": {
				$t=6;
				include("manage.php");
				break;
			  }
			case "9": {
				$t=7;
				include("manage.php");
				break;
			  }
			case "10": {
				include("receipt_settings.php");
				break;
			  }
			case "100": {
				unset($_SESSION['sess_user_id']);
				unset($_SESSION['sess_fullname']);
				echo '<script>window.location="index.php";</script>';
				break;
			  }
			  case "300": 
			{
				include("collector_client.php");
				break;
			}
		  }
		echo '</div>

			<footer class="main-footer">
			  <strong>Copyright &copy; '.date("Y").' <a href="https://sensuessentials.com/">Digital Dynamics</a>.</strong>
			  All rights reserved.
			</footer>

			<aside class="control-sidebar control-sidebar-dark">

			</aside>

		  </div>

		  <script src="template/template/themes/v3/plugins/jquery-ui/jquery-ui.min.js"></script>
		  <script>
			$.widget.bridge(\'uibutton\', $.ui.button)
		  </script>';
		  if(!isset($_GET["p"]) || $_GET["p"]=="0")
		  {
			  echo '<script src="template/template/themes/v3/plugins/chart.js/Chart.min.js"></script>
			  <script src="template/template/themes/v3/plugins/sparklines/sparkline.js"></script>
			  <script src="template/template/themes/v3/plugins/jqvmap/jquery.vmap.min.js"></script>
			  <script src="template/template/themes/v3/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
			  <script src="template/template/themes/v3/plugins/jquery-knob/jquery.knob.min.js"></script>
			  <script src="template/template/themes/v3/plugins/moment/moment.min.js"></script>
			  <script src="template/template/themes/v3/plugins/daterangepicker/daterangepicker.js"></script>
			  <script src="template/template/themes/v3/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
			  <script src="template/template/themes/v3/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
			  <script src="template/template/themes/v3/dist/js/dashboard.js"></script>';
		  }  
		  echo '<script src="template/template/themes/v3/dist/js/adminlte2167.js?v=3.2.0"></script>
		  </body>
		</html>';
	}
	else
	{
		echo '<!DOCTYPE html>
		<html lang="en">
		<head>
		<title>Login</title>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="icon" type="image/png" href="template/login/template/etc/lf/login/images/icons/favicon.ico" />
		<link rel="stylesheet" type="text/css" href="template/login/template/etc/lf/login/vendor/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" type="text/css" href="template/login/template/etc/lf/login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
		<link rel="stylesheet" type="text/css" href="template/login/template/etc/lf/login/fonts/iconic/css/material-design-iconic-font.min.css">
		<link rel="stylesheet" type="text/css" href="template/login/template/etc/lf/login/vendor/animate/animate.css">
		<link rel="stylesheet" type="text/css" href="template/login/template/etc/lf/login/vendor/css-hamburgers/hamburgers.min.css">
		<link rel="stylesheet" type="text/css" href="template/login/template/etc/lf/login/vendor/animsition/css/animsition.min.css">
		<link rel="stylesheet" type="text/css" href="template/login/template/etc/lf/login/css/util.css">
		<link rel="stylesheet" type="text/css" href="template/login/template/etc/lf/login/css/main.css">
		<script language="JavaScript" type="text/javascript">
		function check_login()
		{
					if (document.login_form.f1.value== "")
					{
						document.login_form.f1.focus();
						return false;
					}
					if (document.login_form.f2.value== "")
					{
						document.login_form.f2.focus();
						return false;
					}
					var res="";
					res=$.ajax({
												  type: "POST",
												  url: "ZXCVRTYHTDVJ/AJAX/AJAX_login.php",
												  cache: false,
												  data: { f1:document.login_form.f1.value, f2:document.login_form.f2.value },
												  dataType: "html",
												  async: false,
													success: function(data) 
													{
														result = data;
													}	
						}).responseText;
						if(res=="empty")
						{
							$("#wrong_credentials").hide();
							$("#account_disabled").hide();
							$("#empty").show();
						}
						else if(res=="0")
						{
							$("#empty").hide();
							$("#account_disabled").hide();
							$("#wrong_credentials").show();
						}
						else if(res=="account_disabled")
						{
							$("#empty").hide();
							$("#wrong_credentials").hide();
							$("#account_disabled").show();
						}
						else if(res=="1") 
						{
							window.location.href="index.php";
						}
						return res;
		}
		$("#login_modal").on("hidden.bs.modal", function () {
				$(this).removeData("bs.modal");
		});
		</script>
		</head>

		<body>
		<div class="limiter">
		<div class="container-login100" style="background-image: url(\'template/login/template/etc/lf/login/images/bg-01.jpg\');">
		<div class="wrap-login100 p-l-55 p-r-55 p-t-65 p-b-54">
		<form id="login_form" name="login_form" class="login100-form validate-form" method="POST" action="index.php">
		<input type="hidden" id="CSRF_token" name="CSRF_token" value="AXZ234'.rand(1,50).'QA)U%TVZ">
		<span class="login100-form-title p-b-49">
		Digital Dynamics
		</span>
		
		<div id="empty" style="display:none;">Please fill the empty fields.</div>
		<div id="wrong_credentials" style="display:none;"><font color="red"><b>The username/password are incorrect.</b></font></div>
		<div id="account_disabled" style="display:none;"><font color="red"><b>Your account has not been disabled after 3 failed attempts. Please contact us to reactivate it.</b></font></div>
		
		<div class="wrap-input100 validate-input m-b-23" data-validate="Username is required">
		<span class="label-input100">Username</span>
		<input class="input100" type="text" name="f1" placeholder="Type your username">
		<span class="focus-input100" data-symbol="&#xf206;"></span>
		</div>
		<div class="wrap-input100 validate-input" data-validate="Password is required">
		<span class="label-input100">Password</span>
		<input class="input100" type="password" name="f2" placeholder="Type your password">
		<span class="focus-input100" data-symbol="&#xf190;"></span>
		</div>
		<div class="text-right p-t-8 p-b-31">
		</div>
		<div class="container-login100-form-btn">
		<div class="wrap-login100-form-btn">
		<div class="login100-form-bgbtn"></div>
		<button class="login100-form-btn" onClick="javascript: check_login();">
		Login
		</button>
		</div>
		</div>
		</form>
		</div>
		</div>
		</div>
		<script src="template/login/template/etc/lf/login/vendor/jquery/jquery-3.7.0.min.js"></script>
		<script src="template/login/template/etc/lf/login/vendor/animsition/js/animsition.min.js"></script>
		<script src="template/login/template/etc/lf/login/vendor/bootstrap/js/popper.js"></script>
		<script src="template/login/template/etc/lf/login/vendor/bootstrap/js/bootstrap.min.js"></script>
		<script src="template/login/template/etc/lf/login/vendor/countdowntime/countdowntime.js"></script>
		<script src="template/login/template/etc/lf/login/js/main.js"></script>
		</body>
		</html>';
}
?>
