<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo $this->config->item('project_name'); ?> Admin <?php if(isset($page_title)){echo ' | '.$page_title; }?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/font-awesome.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/datatables-responsive/css/responsive.bootstrap4.min.css">
   <link href="<?php echo base_url(); ?>assets/admin/css/datatables-responsive/css/responsive.bootstrap4.css" rel="stylesheet" type="text/css" />
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/adminlte.css">
  <!-- Google Font: Source Sans Pro -->
  <!-- <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet"> -->

  <link rel="stylesheet" href="<?php echo base_url(); ?>/assets/admin/sweetalert/sweetalert.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>/assets/admin/css/owl.carousel.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>/assets/admin/css/owl.theme.default.min.css">

  <!--File upload library-->
  <link rel="stylesheet" href="//ajax.googleapis.com/ajax/libs/jqueryui/1.8.9/themes/base/jquery-ui.css" type="text/css" />
  <link rel="stylesheet" href="<?php echo base_url(); ?>/assets/admin/plupload-2.3.6/js/jquery.ui.plupload/css/jquery.ui.plupload.css" type="text/css" />
  <link rel="stylesheet" href="<?php echo base_url(); ?>/assets/admin/plupload-2.3.6/js/jquery.ui.plupload/css/jquery.ui.plupload.css" type="text/css" />

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/bootstrap-datetimepicker.min.css" type="text/css" />


  <!-- daterange picker -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/datepicker/datepicker3.css">

<!--Style for Data table in Location search popoup-->
<style>
	#modal-loc-search .modal-header{
		border-bottom: none;
	}
	#modal-loc-search th{
		border-top: none;
		border-bottom: none;
	}

</style>
  
</head>
<body class="hold-transition sidebar-mini text-sm">
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="javascript:void(0);" class="nav-link nabTitle"  style="cursor:default;">NABARD Consultancy Services</a>
      </li>
       
    </ul>
	
    <!-- SEARCH FORM -->
    <!-- <form class="form-inline ml-3">
      <div class="input-group input-group-sm">
        <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-navbar" type="submit">
            <i class="fas fa-search"></i>
          </button>
        </div>
      </div>
    </form> -->

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
    <?php
				$user_details =  get_user_details(); 
				if($user_details && $user_details['photo'] != NULL){
					$photo = $user_details['photo'];
				}else{
					$photo = 'user_dummy.png';
				}
			?>
     	<!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="<?php echo base_url(); ?>/assets/uploads/admin/user_image/<?php echo $photo; ?>" class="user-image" alt="User Image">
              <span class="hidden-xs"><?php echo $this->session->userdata('nabcons_full_name'); ?></span>
            </a>
             <!-- <a href="<?php echo base_url(); ?>webmanager/login/changepass"><b>Change Password</b></a> -->
            <ul class="dropdown-menu">
            
              <!-- User image -->
              <li class="user-header">
                <img src="<?php echo base_url(); ?>/assets/uploads/admin/user_image/<?php echo $photo; ?>" class="img-circle" alt="User Image">

                <p>
                  <?php echo $this->session->userdata('nabcons_full_name'); ?>
                  <!--<small>Member since Nov. 2012</small>-->
                </p>
              </li>
              
              <!-- Menu Footer-->
              <li class="user-footer">
                <div class="pull-left">
                  <a href="<?php echo base_url(); ?>webmanager/profile" class="btn btn-default btn-flat">Profile</a>
                </div>
                <div class="pull-right">
                  <a href="<?php echo base_url(); ?>webmanager/login/logout" class="btn btn-default btn-flat">Sign out</a>
                </div>
              </li>
            </ul>
          </li> 
   
      <?php /*?><li class="nav-item">
      <a href="<?php echo base_url(); ?>webmanager/login/logout" class="nav-link"> Logout <li class="fa fa-sign-out pt-2" ></li> </a>
      </li><?php */?>
    </ul>
  </nav>
  <!-- /.navbar -->
  <style type="text/css">
    .error-red{ color: red!important; }
  </style>
   