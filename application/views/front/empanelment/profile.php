<style>
.emp-login{ display:none;}
</style>
<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>/assets/front/images/banner/agriculture-banner.jpg);">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col banner-content">
          <div class="banner-heading">
            <h1 class="banner-title"><?php echo lang('nes_nabcons_empanelment_system'); ?></h1>
            <div class="inner-breadcrumb">
              <ol class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>"><?php echo lang('nes_home'); ?></a></li>
                <li><?php echo lang('nes_profile'); ?></li>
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
            <h2 class="column-title title-small"><?php echo lang('nes_profile'); ?>  <a href="<?php echo base_url().'nes_empanelment/nes_logout' ?>" class="btn btn-primary btn-sm float-right ml-3"><?php echo lang('nes_logout'); ?></a>&nbsp;&nbsp; &nbsp;&nbsp;<a class="btn btn-success float-right" href="#" onclick="history.go(-1);">Back </a>  </h2>
            
            <?php if(!$record || empty($record)){ ?>
            	<div class="alert alert-danger alert-dismissable">
                  <i class="fa fa-ban"></i>
                  <b>Alert!</b>
                  Sorry No records available
                </div>
            <?php } ?>
        </div>
      </div>
    </div>
    
    <div class="signup-step-container project_details">
      <div class="wizard"> 
              <div class="tab-content" id="main_form">
              	
                  <div class="tab-pane active" role="tabpanel" id="activity-chart">
                  
                      <div class="container">
                      <?php if($record && !empty($record)){ ?>
                          <div class="row align-item-center justify-content-center">
                          
                              <div class="col-md-8 termtabbox">
                                <!--<h4 class="project-title">Project activity Chart</h4>-->
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_name'); ?></label>
                                      <div class="col-md-8">
                                          	<label class="form-label"><?php echo $record['name']; ?></label>
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_email_id'); ?></label>
                                      <div class="col-md-8">
                                          	<label class="form-label"><?php echo $record['email']; ?></label>
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_mobile_number'); ?></label>
                                      <div class="col-md-8">
                                          	<label class="form-label"><?php echo $record['phone']; ?></label>
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_empanelment_for'); ?></label>
                                      <div class="col-md-8">
                                          	<label class="form-label"><?php echo $record['empanelment_type']; ?></label>
                                      </div>
                                  </div> 
                              </div> 
                          </div>                          
							<?php } ?> 
                      </div>
                      
                  </div>                  
				
              </div>

         

      </div>
    </div> 
  </div> 