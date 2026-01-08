<!DOCTYPE html>
<html >
<head>
  <meta charset="UTF-8">
  <title>NABCONS - Change Password</title>
  
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/font-awesome.min.css">
     
     <link rel="stylesheet" href="<?php echo base_url(); ?>bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/AdminLTE.min.css">
     <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/login.css">
<!--for google captcha-->
<style type="text/css">
   .field-icon {
  float: right;
  margin-left: -40px;
  margin-top: -40px;
  position: relative;
  z-index: 2;
}

.container{
  padding-top:50px;
  margin: auto;
}
</style>
</head>

<body>
  <div class="wrapper">

    <div class="login-logo">
      <img src="<?php echo base_url(); ?>assets/admin/images/logo.png" alt="Logo">
    </div>
      
    <form class="login" method="post" role="form">
      <p class="title">Change Password</p>
      <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
      <input type="text" placeholder="Email" autofocus name="email" value="<?php echo set_value('email'); ?>"/>
      <i class="fa fa-envelope"></i>
      <span class="error" style="color: red;"><?Php echo form_error('email');?></span>

      <input type="password" placeholder="Password" name="password" id="password" value="<?php echo set_value('password'); ?>"/>
      <i class="fa fa-key"></i>
      <span class="fa fa-fw fa-eye field-icon" onclick="viewPassword()"></span>
      <span class="error" style="color: red;"><?Php echo form_error('password');?></span>

      <input type="password" placeholder="Confirm Password" name="cpassword" id="cpassword" value="<?php echo set_value('cpassword'); ?>"/>
      <i class="fa fa-key"></i>
      <span class="fa fa-fw fa-eye field-icon" onclick="viewConfirmPassword()"></span>
      <span class="error" style="color: red;"><?Php echo form_error('cpassword');?></span>

      <button type="submit" name="btn_submit" value="btn_submit" id="btn_submit"> <span class="state">Submit</span> </button>
    </form>
      
  </p>
</div>
          
    </body>
</html>
 <script src="<?php echo base_url(); ?>assets/admin/js/jquery.min.js"></script>
 <script type="text/javascript">
  function viewPassword() {
      var x = document.getElementById("password");
      if (x.type === "password") {
         x.type = "text";
      } else {
         x.type = "password";
      }
   }

   function viewConfirmPassword() {
      var x = document.getElementById("cpassword");
      if (x.type === "password") {
         x.type = "text";
      } else {
         x.type = "password";
      }
   }
</script>
