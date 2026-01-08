<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>/assets/front/images/banner/agriculture-banner.jpg);">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col banner-content">
          <div class="banner-heading">
            <h1 class="banner-title"><?php echo lang('nes_nabcons_empanelment_system'); ?></h1>
            <div class="inner-breadcrumb">
              <ol class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>"><?php echo lang('nes_home'); ?></a></li>
                <li><?php echo lang('nes_declaration'); ?></li>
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
            <h2 class="column-title title-small"><?php echo lang('nes_terms_and_conditions'); ?></h2> 
            <?php if ($this->session->flashdata('fp_success') != "") { ?>
                   			<div class="alert alert-success alert-dismissable">
                   				<button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
                   				<?php echo $this->session->flashdata('fp_success'); ?>          
                   			</div>
                		<?php } else if ($this->session->flashdata('fp_error') != ""){ ?>
                   			<div class="alert alert-danger alert-dismissable">
                                <i class="fa fa-ban"></i>
                                <button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
                                <b>Alert!</b> <?php echo $this->session->flashdata('fp_error'); ?>          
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
                                      <div class="col-md-12">
                                          	<input type="checkbox" id="accept" name="accept" value="1" <?php echo set_checkbox('accept', '1'); ?>>  I Agree and confirm that I have read and understood all the above instructions and agree to abide by all conditions during the process of empanelment of Vendors. 
                                 			<span class="error"><?Php echo form_error('accept');?></span>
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
