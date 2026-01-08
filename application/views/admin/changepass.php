<!DOCTYPE html>
<html >
<head>
  <meta charset="UTF-8">
  <title>ESDS Purchase Portal | Sign In</title>
  
<link rel="stylesheet" href="<?php echo base_url(); ?>css/font-awesome.min.css">
      
     <link rel="stylesheet" href="<?php echo base_url(); ?>bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>css/AdminLTE.min.css">
     <link rel="stylesheet" href="<?php echo base_url(); ?>css/login.css">
<!--for google captcha-->
</head>

<body>
  <div class="wrapper">
           <?php 
 		   if ($msg != "" || validation_errors()!="" )
            { ?> 
                  <div class="alert alert-danger alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                <h4><i class="icon fa fa-ban"></i> Alert!</h4>
               <?php echo validation_errors();  echo $msg;?>
              </div>
            <?php } ?>
			
		<form class="login" method="post" action="">
			<p class="title">Change Password</p>
			
			<input type="password" placeholder="Old Password" autofocus name="oldusername"/>
			<i class="fa fa-key"></i>
			
			<input type="password" placeholder="New Password" name="newpassword"/>
			<i class="fa fa-key"></i>
		   
			<input type="password" placeholder="Confirm Password" name="conpassword"/>
			<i class="fa fa-key"></i>
			<input type="hidden" name="form_type" value="changepass_form" />
			<button type="submit"><span class="state">Change Password</span> </button>
		</form>
 
  </p>
</div>
          <script src="<?php echo base_url(); ?>js/jquery.min.js"></script>
        <script src="<?php echo base_url(); ?>js/bootstrap.min.js" type="text/javascript"></script>        
         <script src="js/index.js"></script>
       <script type="text/javascript" src="<?php echo base_url(); ?>js/md5.js"></script>
    </body>
</html>
