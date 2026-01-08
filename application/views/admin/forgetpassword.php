<!DOCTYPE html>
<html >
<head>
  <meta charset="UTF-8">
  <title>Nabcon Admin | Sign In</title>
  
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/font-awesome.min.css">
     
     <link rel="stylesheet" href="<?php echo base_url(); ?>bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/AdminLTE.min.css">
     <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/login.css">
<!--for google captcha-->
</head>

<body>
  <div class="wrapper">
           <?php 
 		   if ($msg != "" || validation_errors()!="" )
            { ?> 
                  <div class="alert alert-danger alert-dismissible">
               <!--  <button class="close" aria-hidden="true" data-dismiss="alert" type="button">x</button> -->
                <h4><i class="icon fa fa-ban"></i> Alert!</h4>
               <?php echo validation_errors();  echo $msg;?>
              </div>
            <?php }else if($success_msg!=''){?>
            
            <div class="alert alert-success alert-dismissable" style="margin: 10px;">
        <i class="fa fa-check"></i>
        <button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
        <b>Success!</b> <?php  echo $success_msg;?>          </div>
            
            <?php } ?>

    <div class="login-logo">
      <img src="<?php echo base_url(); ?>assets/admin/images/logo.png" alt="Logo">
    </div>
			
		<form class="login" method="post" action="">
			<p class="title">Forgot Password </p>
			  <?php  

              $csrf = array(
                      'name' => $this->security->get_csrf_token_name(),
                      'hash' => $this->security->get_csrf_hash()
              );    ?>
			<input type="email" placeholder="Email" autofocus name="email" value="<?php echo set_value('email'); ?>"/>
			<i class="fa fa-user"></i>
			   <input type="hidden" name="<?php echo $csrf['name']; ?>" value="<?php echo  $csrf['hash'];?>" />

			 
			<button type="submit" name="submit" value="submit"> <span class="state">Send </span> </button>
			
		</form>
		<a href="<?php echo base_url(); ?>webmanager/login" style="item-align:left;margin-top:20px;color: black!important;" > <span>Login</span> </a>
		
  </p>
</div>
          
    </body>
</html>
 <script src="<?php echo base_url(); ?>assets/admin/js/jquery.min.js"></script>
      
 <script>
      $(document).ready(function(){
        $('.refreshCaptcha').on('click', function(){
       
            $.get('<?php echo base_url().'webmanager/login/refresh'; ?>', function(data){
                $('#captImg').html(data);
            });
        });
      });
      setTimeout(function(){ $('.alert-dismissible').hide(); }, 3000);
    </script>