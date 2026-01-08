  <?php  
  $csrf = array(
          'name' => $this->security->get_csrf_token_name(),
          'hash' => $this->security->get_csrf_hash()
  );    ?>
  <div class="emp-loginpg">
      <div class="emplogin-box">
          <h3>Employee Login</h3>
            <?php 
           if ($msg != "" || validation_errors()!="" )
            { ?> 
                <div class="alert alert-danger alert-dismissible">
              
                <h4><i class="icon fa fa-ban"></i> Alert!</h4>
               <?php echo validation_errors();  echo $msg;?>
              </div>
            <?php } ?>
            <form name="login-form" action="" method="post">
              <input type="hidden" name="<?php echo $csrf['name']; ?>" value="<?php echo  $csrf['hash'];?>">
              <div class="input-group mb-4">
                  <div class="input-group-prepend">
                      <div class="input-group-text"><i class="fa fa-user"></i></div>
                  </div>
                  <input id="username" type="email" name="username" class="form-control" placeholder="Username">
              </div>
              <div class="input-group mb-4">
                  <div class="input-group-prepend">
                      <div class="input-group-text"><i class="fa fa-lock"></i></div>
                  </div>
                  <input id="password" type="password" name="password" class="form-control" placeholder="Password">
              </div>
              <div class="input-group mb-4 captcha-code">
                  <div class="row">
                      <div class="col-lg-5" id="captImg">
                         <?php echo $captchaImg; ?>
                      </div>
                      <div class="col-lg-5 p-0">
                          <input id="captcha" type="text" name="captcha" class="form-control" placeholder="Enter Capcha Code">
                      </div>
                      <div class="col-lg-2">
                          <a name="refreshcaptcha" class="btn btn-primary refreshCaptcha"><i class="fa fa-refresh text-white"></i></a>
                      </div>
                  </div>
              </div>
              <div class="input-group mb-3">
                  <button type="submit" id="login" name="submit" value="submit" class="btn btn-primary">Login</button>
              </div>
              <!-- <div class="input-group mb-4 text-right">
                  <a href="#" class="btn-link">Forgot Password?</a>
              </div> -->
            </form>
      </div>
  </div>