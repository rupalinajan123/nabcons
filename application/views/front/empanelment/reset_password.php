<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>/assets/front/images/banner/agriculture-banner.jpg);">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col banner-content">
          <div class="banner-heading">
            <h1 class="banner-title">NABCONS Empanelment System</h1>
            <div class="inner-breadcrumb">
              <ol class="breadcrumb">
               <li><a href="<?php echo base_url(); ?>"><?php echo lang('nes_home'); ?></a></li>
                <li><?php echo lang('nes_reset_password'); ?></li>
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
            <h2 class="column-title title-small"><?php echo lang('nes_reset_password'); ?></h2>
            <!--Alert -->
                          <?php if ($this->session->flashdata('rp_error') != ""){ ?>
                   			<div class="alert alert-danger alert-dismissable">
                                <i class="fa fa-ban"></i>
                                <button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
                                <b>Alert!</b> <?php echo $this->session->flashdata('rp_error'); ?>          
                   			</div>
                		<?php } ?> 
        </div>
      </div>
    </div>
    
    <div class="signup-step-container project_details">
      <div class="wizard">
          <!--<div class="wizard-inner">
              <ul class="nav nav-tabs align-item-center justify-content-center" role="tablist">
                  <li role="presentation" class="active nav-item">
                      <a class="nav-link active" data-toggle="tab" href="#activity-chart">Project activity Chart</a>
                  </li> 
              </ul>
          </div>-->

          <form role="form" method="post"> 
              <div class="tab-content" id="main_form">
                  <div class="tab-pane active" role="tabpanel" id="activity-chart">
                      <div class="container">
                          <div class="row align-item-center justify-content-center">
                          
                        
                              <div class="col-md-8 termtabbox">
                                <!--<h4 class="project-title">Project activity Chart</h4>-->
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_email_id'); ?><em>*</em></label>
                                      <div class="col-md-8">
                                          	<input class="form-control" autocomplete="off" type="text" name="email" placeholder="Enter email id" value="<?php echo set_value('email')?>"> 
                                 			<span class="error"><?Php echo form_error('email');?></span>
                                      </div>
                                  </div>
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_password'); ?><em>*</em></label>
                                      <div class="col-md-8">
                                          	<input class="form-control" autocomplete="off" type="password" name="password" placeholder="Enter password" value="<?php echo set_value('password')?>">
                                 			<span class="error"><?Php echo form_error('password');?></span> 
                                      </div>
                                  </div> 
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_confirm_password'); ?><em>*</em></label>
                                      <div class="col-md-8">
                                          	<input class="form-control" autocomplete="off" type="password" name="cpassword" placeholder="Re-enter password" value="<?php echo set_value('cpassword')?>">
                                 			<span class="error"><?Php echo form_error('cpassword');?></span> 
                                      </div>
                                  </div>
                                  <div class="text-center mt-4 btn-grp">
                                  	<button type="submit"  class="btn btn-warning" name="btn_submit" value="btn_submit" id="btn_submit" >Submit</button>  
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