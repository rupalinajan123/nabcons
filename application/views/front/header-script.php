<!-- CSS
   ================================================== -->
   <link rel="icon" type="image/png" href="<?php echo base_url(); ?>assets/front/images/favicon.png">	
   <!-- Bootstrap -->
   <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/css/bootstrap.min.css">
   <!-- FontAwesome -->
   <!-- <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/css/font-awesome.min.css"> -->
   <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
   <!-- Morris CSS -->
   <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/css/morris.css">
   <!-- Icon font -->
   <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/css/icon-font.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
   <!-- Animation -->
   <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/css/animate.css">
   <!-- Slick Slider -->
   <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/css/slick.css">
   <!-- Owl Carousel -->
   <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/css/owl.carousel.min.css">
   <!-- Owl Theme -->
   <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/css/owl.theme.default.min.css">
    <!-- fancybox -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/css/jquery.fancybox.min.css">
   <!-- Colorbox -->
   <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/css/colorbox.css">
   <!-- Template styles-->
   <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/css/style.css?v=0.1">
   <!-- Template styles-->
   <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/css/custom.css">
   <!-- Template styles-->
   <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/css/new-style.css">
   <!-- Responsive styles-->
   <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/css/responsive.css">
	<!--Date Picker-->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/front/plugins/datepicker/datepicker3.css">
    <!--Sweet alert-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.min.css">
    <!--Multi select dropdown-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.16/css/bootstrap-multiselect.min.css">
   <!-- HTML5 shim, for IE6-8 support of HTML5 elements. All other JS at the end of file. -->
   <!--[if lt IE 9]>
   <script src="js/html5shiv.js"></script>
   <script src="js/respond.min.js"></script>
   <![endif]-->
   <?php if($this->session->userdata('nabcons_site_language')==NULL )
  {
    $this->session->set_userdata('nabcons_site_language','EN');
  }

  if($this->session->userdata('nabcons_site_language')=="HI")
  {
      $langfolder = "hindi"; 
  }
  else
  {
    $langfolder = "english"; 
  }
    $this->lang->load(array('field_lable'),$langfolder );  
    $this->lang->load(array('nes'),$langfolder );  
    $this->lang->load(array('nlms'),$langfolder );  
  //$this->lang->load('filename', 'language');
   
  ?>
<style type="text/css">
#preloader-loader {
position: fixed;
top: 0;
left: 0;
right: 0;
bottom: 0;
z-index: 9999;
overflow: hidden;
background: rgba(0,0,0,0.5);
}

#preloader-loader:before {
content: "";
position: fixed;
top: calc(50% - 30px);
left: calc(50% - 30px);
border: 6px solid #f2f2f2;
border-top: 6px solid #c80032;
border-radius: 50%;
width: 60px;
height: 60px;
-webkit-animation: animate-preloader 1s linear infinite;
animation: animate-preloader 1s linear infinite;
}
small.text-danger{
	color:red;
	width:100%;
	float:left;
	font-size:14px;
}
small.text-danger p{
	
	font-size:14px;}
</style>