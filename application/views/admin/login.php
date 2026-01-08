<!DOCTYPE html>
<html >
<head>
  <meta charset="UTF-8">
  <title>NABCONS - Employee Portal  | Sign In</title>
  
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
            <?php } ?>

        <?php if ($this->session->flashdata('success') != "") { ?>
                        <div class="alert alert-success alert-dismissable">
                          <button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
                          <?php echo $this->session->flashdata('success'); ?>          
                        </div>
              <?php } ?>

    <div class="login-logo">
      <img src="<?php echo base_url(); ?>assets/admin/images/logo.png" alt="Logo">
    </div>
			
		<form class="login" method="post" action="">
			<p class="title">Sign In </p>
			  <?php  

              $csrf = array(
                      'name' => $this->security->get_csrf_token_name(),
                      'hash' => $this->security->get_csrf_hash()
              );    ?>
			<input type="text" placeholder="Username" autofocus name="username" value="<?php echo set_value('username'); ?>"/>
			<i class="fa fa-user"></i>
			   <input type="hidden" name="<?php echo $csrf['name']; ?>" value="<?php echo  $csrf['hash'];?>" />

			<input type="password" placeholder="Password" name="password" value="<?php echo set_value('password'); ?>"/>
			<i class="fa fa-key"></i>
		   
           <div class="form-group">
            <span id="captImg"><?php echo $captchaImg; ?></span>
            <a style="margin-left:5px; color: #fff;" class="btn btn-primary refreshCaptcha"><i class="fa fa-refresh"></i></a>
            <input type="text" name="captcha" autocomplete="off" value="" placeholder="Enter the characters you see above" style="margin-top:8px;" /><i class="fa fa-key"></i>
            </div>
           
			 
			<button type="submit" onClick return="validateLogin()" name="submit" value="submit"> <span class="state">Log in</span> </button>
		</form>
      <br/>
      <div class="row">
        <a href="<?php echo base_url(); ?>webmanager/login/forgetpassword" style="item-align:left;color: black!important;" > <span>Forgot Password</span></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <a href="<?php echo base_url(); ?>" style="item-align:right;color: black!important;" > <span>Back to Homepage</span> </a>
      </div>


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
      
      function validateLogin(){
          console.log("test");
      }
      
    </script>