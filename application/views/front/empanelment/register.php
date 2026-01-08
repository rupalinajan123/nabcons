<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>/assets/front/images/banner/agriculture-banner.jpg);">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col banner-content">
          <div class="banner-heading">
            <h1 class="banner-title"><?php echo lang('nes_nabcons_empanelment_system'); ?></h1>
            <div class="inner-breadcrumb">
              <ol class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>"><?php echo lang('nes_home'); ?></a></li>
                <li><?php echo lang('nes_signup_to_nes'); ?></li>
              </ol>
            </div>
          </div>
        </div>
        <!-- Col end-->
      </div>
      <!-- Row end-->
    </div>
    <!-- Container end-->
  </div>

  <div class="wrapper inner-body">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
            <h2 class="column-title title-small"><?php echo lang('nes_register'); ?></h2> 
            <!--Alert -->
            <?php if ($this->session->flashdata('reg_success') != "") { ?>
                   			<div class="alert alert-success alert-dismissable">
                   				<button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
                   				<?php echo $this->session->flashdata('reg_success'); ?>          
                   			</div>
                		<?php } else if ($this->session->flashdata('reg_error') != ""){ ?>
                   			<div class="alert alert-danger alert-dismissable">
                                <i class="fa fa-ban"></i>
                                <button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
                                <b>Alert!</b> <?php echo $this->session->flashdata('reg_error'); ?>          
                   			</div>
                		<?php } ?>
                         
        </div>
      </div>
    </div>
    
    <div class="signup-step-container project_details">
      <div class="wizard">  
          <form role="form" method="post"> 
              <div class="tab-content" id="main_form">
                  <div class="tab-pane active" role="tabpanel" id="activity-chart">
                      <div class="container">
                          <div class="row align-item-center justify-content-center">
                          
                              <div class="col-md-8 termtabbox">
                                <!--<h4 class="project-title">Project activity Chart</h4>-->
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_name'); ?><em>*</em></label>
                                      <div class="col-md-8">
                                          	<input class="form-control" autocomplete="off" type="text" name="name" placeholder="<?php echo lang('nes_name_of_firm_company'); ?>" value="<?php echo set_value('name')?>"> 
                                 			<span class="error"><?Php echo form_error('name');?></span>
                                      </div>
                                  </div> 
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_email_id'); ?><em>*</em></label>
                                      <div class="col-md-8">
                                          	<input class="form-control" autocomplete="off" type="text" name="email" placeholder="<?php echo lang('nes_enter_email_id'); ?>" value="<?php echo set_value('email')?>"> 
                                 			<span class="error"><?Php echo form_error('email');?></span>
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_password'); ?><em>*</em></label>
                                      <div class="col-md-8 pass-position">
                                          	<input class="form-control" autocomplete="off" type="password" name="password" id="password" placeholder="<?php echo lang('nes_enter_password'); ?>" value="<?php echo set_value('password')?>"><i class="fa fa-eye view_pass" aria-hidden="true" id="togglePassword" onclick="showhidepass()"></i>
                                 			<span class="error"><?Php echo form_error('password');?></span> 
                                      </div>
                                  </div> 
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_confirm_password'); ?><em>*</em></label>
                                      <div class="col-md-8 pass-position">
                                          	<input class="form-control" autocomplete="off" type="password" name="cpassword" id="cpassword" placeholder="<?php echo lang('nes_reenter_password'); ?>" value="<?php echo set_value('cpassword')?>"><i class="fa fa-eye view_pass" aria-hidden="true" id="togglePassword1" onclick="showhidepass1()"></i>
                                 			<span class="error"><?Php echo form_error('cpassword');?></span> 
                                      </div>
                                  </div> 
                                  
                                   
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_mobile_number'); ?><em>*</em></label>
                                      <div class="col-md-8">
                                      <div class="input-group">
                                      <div class="input-group-addon">+91</div>
                                      <input class="form-control" type="text" autocomplete="off" name="phone" minlength="10" maxlength="10"  placeholder="Enter mobile number" value="<?php echo set_value('phone','')?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" pattern="[0-9]+">
                                      </div> 
                                 			<span class="error"><?Php echo form_error('phone');?></span> 
                                      </div>
                                  </div> 
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_empanelment_for'); ?><em>*</em></label>
                                      <div class="col-md-8">
                                          	<select name="ep_for" id="ep_for" class="form-control requireds" >
                                                <option value="">-- select --</option>
                                                <option value="1" <?php echo  set_select('ep_for', '1'); ?>>Consultant Agency</option>
                                                <option value="2" <?php echo  set_select('ep_for', '2'); ?>>Consultant Individual</option>
                                                <option value="3" <?php echo  set_select('ep_for', '3'); ?>>Vendor Agency</option>
                                                <option value="4" <?php echo  set_select('ep_for', '4'); ?>>Vendor individual</option>
                                                 
                                            </select>
                                            <span class="error"><?Php echo form_error('ep_for');?></span>
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row"> 
                                      <div class="col-md-12">
                                          	<input type="checkbox" id="accept" name="accept" value="1" <?php echo set_checkbox('accept', '1'); ?>>  I Agree and confirm that I have read and understood all the above instructions and agree to abide by all conditions during the process of empanelment of Vendors. 
                                 			<span class="error"><?Php echo form_error('accept');?></span>
                                      </div>
                                  </div> 
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"> </label>
                                      <div class="col-md-8">
                                          	<!-- <div class="g-recaptcha" data-sitekey="<?php echo $this->config->item('google_key');?>"></div>  -->
                                                <div class="g-recaptcha" data-sitekey="6LenS0IpAAAAALSba651POeXTbgOu9f20xX8W8_Y"></div> 
                                      </div>
                                  </div> 
                                  
                                  <div class="text-center mt-4 btn-grp">
                                  	<button type="submit"  class="btn btn-warning" name="btn_submit" value="btn_submit" id="btn_submit" ><?php echo lang('nes_sign_up'); ?></button>  									
                                  	<button type="button" class="btn btn-danger form_reset" name="btn_reset" value="btn_reset" onclick="clearForm(this.form);"><?php echo lang('nes_reset'); ?></button>
                                  </div>
                                  <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
                              </div> 
                          </div>                          

                      </div>
                  </div>                  

              </div>

          </form><br/>
		<div class="text-center"><?php echo lang('nes_have_account'); ?> <a href="<?php echo base_url(); ?>nes_empanelment"><?php echo lang('nes_sign_in'); ?></a></div>  
      </div>
    </div> 
  </div>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>
  <script type="text/javascript">
  
  function showhidepass()
  {
      const togglePassword = document.querySelector('#togglePassword');
      const password = document.querySelector('#password');
          //togglePassword.addEventListener('click', function (e) {
            // toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            // toggle the eye slash icon
            togglePassword.classList.toggle('fa-eye-slash');
    //});
  }
  function showhidepass1()
  {
      const togglePassword = document.querySelector('#togglePassword1');
      const password = document.querySelector('#cpassword');
          //togglePassword.addEventListener('click', function (e) {
            // toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            // toggle the eye slash icon
            togglePassword.classList.toggle('fa-eye-slash');
    //});
  }
  
  </script>
