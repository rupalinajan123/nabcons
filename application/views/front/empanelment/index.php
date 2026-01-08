<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>assets/front/images/banner/agriculture-banner.jpg);">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col banner-content">
          <div class="banner-heading">
            <h1 class="banner-title"><?php echo lang('nes_nabcons_empanelment_system'); ?></h1>
            <div class="inner-breadcrumb">
              <ol class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>"><?php echo lang('nes_home'); ?></a></li>
                <li><?php echo lang('nes_signin'); ?></li>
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

  <div class="wrapper inner-body graybg">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
            <h2 class="column-title title-small"><?php echo lang('nes_login'); ?></h2> 
           <?php if ($this->session->flashdata('login_success') != "") { ?>
                   			<div class="alert alert-success alert-dismissable">
                   				<button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
                   				<?php echo $this->session->flashdata('login_success'); ?>          
                   			</div>
                		<?php } else if ($this->session->flashdata('login_error') != ""){ ?>
                   			<div class="alert alert-danger alert-dismissable">
                                <i class="fa fa-ban"></i>
                                <button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
                                <b>Alert!</b> <?php echo $this->session->flashdata('login_error'); ?>          
                   			</div>
                		<?php } ?>
        </div>
      </div>
    </div>
    
    <div class="signup-step-container project_details pt-2">
      <div class="wizard"> 
          <form role="form" method="post"> 
              <div class="tab-content" id="main_form">
                  <div class="tab-pane active" role="tabpanel" id="activity-chart">
                      <div class="container">
                          <div class="row align-item-center justify-content-center">
                          
                              <div class="col-md-6 termtabbox">
                                <!--<h4 class="project-title">Project activity Chart</h4>-->
                                  <div class="form-group row">
                                      <label class="form-label col-md-3"><?php echo lang('nes_email_id'); ?><em>*</em></label>
                                      <div class="col-md-9">
                                          	<input class="form-control" autocomplete="off" type="text" name="email" placeholder="Enter email id" value="<?php echo set_value('email')?>"> 
                                 			<span class="error"><?Php echo form_error('email');?></span>
                                      </div>
                                  </div> 
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-3"><?php echo lang('nes_password'); ?><em>*</em></label>
                                      <div class="col-md-9">
                                          	<input class="form-control" autocomplete="off" type="password" name="password" placeholder="Enter password" value="<?php echo set_value('password')?>"> 
                                 			<span class="error"><?Php echo form_error('password');?></span>
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-3"> </label> 
                                      <div class="col-md-9">
                                          	<!--<div class="g-recaptcha" data-sitekey="<?php echo $this->config->item('google_key');?>"></div> -->
                                                <!-- <div class="g-recaptcha" data-sitekey="6LenS0IpAAAAALSba651POeXTbgOu9f20xX8W8_Y"></div>  -->
                                                <div class="g-recaptcha" data-sitekey="6Lfr4OYpAAAAAGcX6vWN40T-UiZhy11cPkH0-7yb"></div> 

                                      </div>
                                  </div>
                                  
                                  <div class="text-center mt-4 btn-grp">
                                  	<button type="submit"  class="btn btn-success" name="btn_submit" value="btn_submit" id="btn_submit" >Login</button> 
                            		<a href="<?php echo base_url(); ?>nes_empanelment/register"><li class="btn btn-warning">New User</li></a>
                           			<a href="<?php echo base_url(); ?>nes_empanelment/forgot_password"><li class="btn btn-danger">Forgot Password</li></a>  
                                  </div>
                                  <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
                              </div> 
                          </div>                          

                      </div>
                  </div>                  

              </div>

          </form>

      </div>
    </div> 
  </div>
  <style>
    .text-muted {
        color: #6c757d!important;
        text-align: center;
    }
    </style>
  
  <script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>
  <script type="text/javascript">
  function resend_email(id)
  {
      
      swal({

                   title: "Are you sure ?",
                   text: "Do you really want to resend verification email?",
                   type: "warning",
                   showCancelButton: true,
                   confirmButtonColor: "#0aa89e",
                   confirmButtonText: "Yes",
                   cancelButtonText: "No",
                   closeOnConfirm: true,
                   closeOnCancel: true
                 },
                 function(isConfirm)
                {
                     if(isConfirm==true)
                     {
                         
                         $.ajax({
                                  url: "<?php echo base_url('nes_empanelment/resend_verification_email/'); ?>",
                                  type: 'POST',
                                  dataType: 'json',
                                  async:false,
                                  data: { 'id':id },
                                  success: function (response) {
                                    //location.reload();
                                    window.location='<?php echo base_url('nes_empanelment')?>';
                                  }
                        });
                         
                     }
               });
      
      
      
      
      
      
  }
  </script>