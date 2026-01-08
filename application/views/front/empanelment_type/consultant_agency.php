<style>
.text-muted {
    color: #6c757d!important;
    text-align: center;
}
.emp-login{ display:none;}
#pan_card_no {text-transform: uppercase;}
#gst_no {text-transform: uppercase;}
#ifsc_code{text-transform: uppercase;}
</style>
<input type="hidden" id="base" value="<?php echo base_url(); ?>">
<div id="preloader-loader" style="display:none;"></div>
<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>/assets/front/images/banner/agriculture-banner.jpg);">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col banner-content">
          <div class="banner-heading">
            <h1 class="banner-title"><?php echo lang('nes_NES'); ?></h1>
            <div class="inner-breadcrumb">
              <ol class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>"><?php echo lang('nes_home'); ?></a></li>
                <li><?php echo lang('nes_empanelment_consultant_agency'); ?></li>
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
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12" id="content-div">
            <h2 class="column-title title-small"><?php echo lang('nes_consultant_agency'); ?><a href="<?php echo base_url().'nes_empanelment/nes_logout' ?>" class="btn btn-primary btn-sm float-right"><?php echo lang('nes_logout'); ?></a></h2>
            <div id="alert-message" ></div> 
        </div>
      </div>
    </div>
    <?php 
    // $CI= &get_instance();
    // $basic_record = $this->master_model->getRecord("nes_basic_details", array('nes_login_id'=>$this->session->nes_login_id,'is_deleted'=>0));
    // $cnt_visitor_fiancial = $this->master_model->getRecordCount('nabcons_nes_bd_financial_details', array('basic_details_id'=>$basic_record['id'],'is_deleted'=>0));
    ?>
    <div class="signup-step-container project_details pt-0">
      <div class="wizard">
          
          
          <!--<div class="wizard-inner">-->
          <!--    <ul class="nav nav-tabs align-item-center justify-content-center" role="tablist">-->
          <!--        <li role="presentation" class="active nav-item" id="step1">-->
          <!--            <a class="nav-link active" data-toggle="tab" href="#"><?php echo lang('nes_step1'); ?></a>-->
          <!--        </li>-->
          <!--        <li role="presentation" class="disabled nav-item" id="step2">-->
          <!--            <a class="nav-link" data-toggle="tab" href="#"><?php echo lang('nes_step2'); ?></a>-->
          <!--        </li>-->
          <!--        <li role="presentation" class="disabled nav-item" id="step3">-->
          <!--            <a class="nav-link" data-toggle="tab" href="#"><?php echo lang('nes_step3'); ?></a>-->
          <!--        </li> -->
          <!--    </ul>-->
          <!--</div>-->
          
          
           <div class="wizard-inner">
              <ul class="nav nav-tabs align-item-center justify-content-center" role="tablist">
                  <li role="presentation" class="disabled active nav-item " id="st1">
                      <a class="nav-link active" data-toggle="tab" href="#general-details"><?php echo lang('nes_step1'); ?></a>
                  </li>
                  <li role="presentation" class="disabled nav-item " id="st2">
                      <a class="nav-link" data-toggle="tab" href="#financial-details"><?php echo lang('nes_step2'); ?></a>
                  </li>
                  <li role="presentation" class="disabled nav-item ">
                      <a class="nav-link" data-toggle="tab" href="#manpower-details"><?php echo lang('nes_step3'); ?></a>
                  </li> 
              </ul>
          </div>

          <!--<form role="form" id="consultant-agency-form" method="post" enctype="multipart/form-data">-->
			<div class="tab-content" id="main_form">
            	
          <div class="tab-pane active" role="tabpanel" id="general-details">
            <form role="form" id="general-details-form" method="post" enctype="multipart/form-data">
                <input type="hidden" id="general_csrf_id" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                <div class="container-fluid">
                    <div class="">
                        <div class="col-md-12 termtabbox">
                          <h4 class="project-title"><?php echo lang('nes_general_details'); ?></h4>
                           <small style="color:#dc3545">Please Note : Upload jpg/jpeg/png/pdf/doc with size upto 2MB</small>
                          <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo 'Name of the Agency';//lang('nes_name_individual_company'); ?> <em>*</em></label>
                                <div class=""  id="div-name">
                                	<input class="form-control validate" type="text" name="name" placeholder="" value="<?php echo set_value('name', isset($record['name']) ? $record['name'] : '')?>" readonly="readonly"> 
                           			 
                                </div>
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_core_sector_business'); ?> <em>*</em></label>
                                <div class=""  id="div-coresector">
                                    <select name="coresector" id="coresector" class="form-control requireds validate" onchange="optionDisabled(this.value)">
                                      <option value="">-- <?php echo lang('nes_select'); ?> --</option> 
                                      <?php foreach($sectors as $sector): ?>
                                      <option value="<?php echo $sector['id']; ?>" <?php echo set_select('coresector', $sector['id']); ?> <?php if(isset($record['coresector']) && $record['coresector'] == $sector['id']): ?> selected="selected" <?php endif; ?>><?php echo $sector['title']; ?></option>
                                      <?php endforeach; ?>  
                                     
                                  </select>
                                    
                                </div>
                            </div>
                          </div>
                          
                          <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo 'Other sectors of business'; //lang('nes_other_sector_business'); ?> <em>*</em></label>
                                <div class=""  id="div-sector">
                                    <select name="sector[]" id="sector" class="form-control requireds validate" multiple="multiple">
                                     
                                      <?php foreach($sectors as $sector): ?>
                                      
                                      <?php if((isset($record['coresector']) && $record['coresector'] != $sector['id']) or !isset($record['coresector'])){ ?> 
                                      <option value="<?php echo $sector['id']; ?>" data-group="<?php echo $sector['id']; ?>" <?php echo set_select('sector[]', $sector['id']); ?> <?php if(isset($record['sector']) && in_array($sector['id'],$record['sector'])): ?> selected="selected" <?php endif; ?>><?php echo $sector['title']; ?></option>
                                      <?php } ?>
                                      <?php endforeach; ?> 
                                      
                                  </select>
                                    
                                </div>
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_services'); ?> <em>*</em></label>
                                <div class=""  id="div-service">
                                    	<!--<input class="form-control validate" type="text" name="service" placeholder="" value="<?php //echo set_value('service', isset($record['service']) ? $record['service'] : '')?>"> -->
                                    	
                                  <select name="service" id="service" class="form-control requireds validate"> 
                                    	<option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                    	<option value="test1" <?php if(isset($record['service']) && $record['service'] == 'test1'): ?> selected="selected" <?php endif; ?>>Test 1</option>
                                    	<option value="test2" <?php if(isset($record['service']) && $record['service'] == 'test2'): ?> selected="selected" <?php endif; ?>>Test 2</option>
                                     
                                  </select>
                           			 
                                </div>
                            </div>
                          </div>
                          
                          <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_nature_of_organization'); ?> <em>*</em></label>
                                <div class="">
                                     <div class="form-row">
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-nature">
                                                	<input class="form-control validate" type="text" name="nature" placeholder="<?php echo lang('nes_nature_placeholder'); ?>" value="<?php echo set_value('nature', isset($record['nature_of_organization']) ? $record['nature_of_organization'] : '')?>"> 
                               					 
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-nature-upload">
                                            	<input class="form-control validate checkSize100KB1 uploadDoc1" id="nature_upload" name="nature_upload" type="file">
                                            	<?php if($record && array_key_exists('registration_doc',$record) && $record['registration_doc'] != NULL){ ?>
                                               	<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['registration_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                               	<a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$record['registration_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
											 <?php } ?>
                                            	<small class="text-danger"><?php echo form_error('nature_upload');?></small>
                                            </div>
                                              
                                        </div>
                                    </div> 
                                </div>
                            </div>
                                                     
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_date_of_establishment'); ?> <em>*</em></label>
                                <div class="">
                                     <div class="form-row">
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-establish-date">
                                            	<input class="form-control validate datepicker" autocomplete="off" type="text" id="establish_date" name="establish_date" placeholder="" value="<?php echo set_value('establish_date', isset($record['incorporation_date']) ? date('d-m-Y',strtotime($record['incorporation_date'])) : '')?>" > 
                                                <small style="color:#dc3545" id="dterr" style="font-size:13px;"><p></p></small>   
                                                <small  class="text-danger" style="font-size:13px;"><p></p></small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group"  id="div-establish-upload">
                                            	<input class="form-control validate checkSize100KB1 uploadDoc1" id="establish_upload" name="establish_upload" type="file">
                                   					 <?php if($record && array_key_exists('incorporate_doc',$record) && $record['incorporate_doc'] != NULL){ ?>
                                          	<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['incorporate_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                          	<a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$record['incorporate_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
    								                <?php } ?>
                                   					 <small class="text-danger"><?php echo form_error('establish_upload');?></small>
                                            </div>
                                            
                                        </div>
                                    </div> 
                                </div>
                            </div>
                          </div>

                          <div class="row">  
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo 'Whether Single State or Multiple State Organization?' ?> <em>*</em></label>
                                <div class="">
                                     <div class="form-row ">
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-state_single_multiple" >
                                                	<select class="form-control requireds validate" name="state_single_multiple" id="state_single_multiple" onchange="statetype_fun(this.value)">
                                                	    <option value="">-Select-</option>
                                                	    <option value="single" <?php echo set_select('state_single_multiple', 'single'); ?> <?php if(isset($record['state_single_multiple']) && $record['state_single_multiple'] == 'single' ): ?> selected="selected" <?php endif; ?>>Single</option>
                                                	    <option value="multiple" <?php echo set_select('state_single_multiple', 'multiple'); ?> <?php if(isset($record['state_single_multiple']) && $record['state_single_multiple'] == 'multiple' ): ?> selected="selected" <?php endif; ?>>Multiple</option>
                                                	</select>
                                                   
                                            </div>
                                        </div>
                                        <div class="col-md-6" id="div-single_state" style="<?php if(isset($record['state_single_multiple']) && $record['state_single_multiple'] == 'single' ){ ?>display:block;<?php }else{?>display:none;<?php }?>">
                                            <div class="input-group" >
                                                <span id="single_state_divx" >
                                                	<select name="single_state" id="single_state" class="form-control validate requireds" >
                                                  <option value="">-- <?php echo lang('nes_select'); ?> --</option> 
                                                      <?php foreach($states as $state): ?>
                                                      <option value="<?php echo $state['name']; ?>" <?php echo set_select('single_state', $state['name']); ?> <?php if(isset($record['state_single_multiple_stored']) && $record['state_single_multiple_stored'] == $state['name'] ){ ?> selected="selected" <?php } ?>><?php echo $state['name']; ?></option>
                                                      <?php endforeach; ?>  
                                                  </select>
                                                  </span>
                                            </div>
                                        </div>
                                        <div class="col-md-6" id="div-multi_state" style="<?php if(isset($record['state_single_multiple']) && $record['state_single_multiple'] == 'multiple' ){ ?>display:block;<?php }else{?>display:none;<?php }?>">
                                            <div class="input-group" >
                                                  <span id="multi_state_div" >
                                                  <select name="multi_state[]" multiple id="multi_state" class="form-control validate requireds" >
                                                  <option value="">-- <?php echo lang('nes_select'); ?> --</option> 
                                                      <?php foreach($states as $state): ?>
                                                      <option value="<?php echo $state['name']; ?>" <?php echo set_select('multi_state', $state['name']); ?> <?php if(isset($record['state_single_multiple_stored']) && is_array($record['state_single_multiple_stored']) && in_array($state['name'],$record['state_single_multiple_stored']) ): ?> selected="selected" <?php endif; ?>><?php echo $state['name']; ?></option>
                                                      <?php endforeach; ?>  
                                                  </select>
                                                  </span>
                                            </div>
                                        </div>
                                    </div> 
                                </div>
                            </div> 
                          
                            
                             <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_years_of_establishment'); ?> <em>*</em></label>
                                <div class="" id="div-years_establishment">
                                  	<input class="form-control validate" type="text" onkeypress="return isNumber(event)" name="years_establishment" id="years_establishment" placeholder="" value="<?php echo set_value('years_establishment', isset($record['years_establishment']) ? $record['years_establishment'] : '')?>"> 
                           			 
                                </div>
                            </div>
                          </div>
                          
                          <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_head_oraganization'); ?> <em>*</em></label>
                                <div class="">
                                     <div class="form-row">
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-ho-name">
                                                	<input class="form-control validate" type="text" name="ho_name" placeholder="<?php echo lang('nes_ho_name'); ?>" value="<?php echo set_value('ho_name', isset($record['head_name']) ? $record['head_name'] : '')?>" > 
                                                   
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-ho-desig">
                                                	<input class="form-control validate" type="text" name="ho_desig" placeholder="<?php echo lang('nes_ho_designation'); ?>" value="<?php echo set_value('ho_desig', isset($record['head_designation']) ? $record['head_designation'] : '')?>" > 
                                                   
                                            </div>
                                        </div>
                                    </div> 
                                </div>
                            </div>                                     
                            
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_address_reg_office'); ?> <em>*</em></label>
                                <div class=""  id="div-address">
                                    	<input class="form-control validate" type="text" name="address" id="address" placeholder="" value="<?php echo set_value('address', isset($record['address']) ? $record['address'] : '')?>"> 
                           			 
                                </div>
                            </div>
                          </div>
                          
                          <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_state'); ?> <em>*</em></label>
                                <div class="" id="div-state">
                                    	<!--<input class="form-control validate" type="text" name="state" placeholder="" value="<?php //echo set_value('state', isset($record['state']) ? $record['state'] : '')?>"> -->
                           			
                           		<select name="state" id="state" class="form-control validate requireds">
                           		    <option value="">-- <?php echo lang('nes_select'); ?> --</option> 
                                      <?php foreach($states as $state): ?>
                                      <option value="<?php echo $state['name']; ?>" <?php echo set_select('state', $state['name']); ?> <?php if(isset($record['state']) && $record['state'] == $state['name'] ): ?> selected="selected" <?php endif; ?>><?php echo $state['name']; ?></option>
                                      <?php endforeach; ?>  
                                  </select>
                                  
                                </div>
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_pincode'); ?> <em>*</em></label>
                                <div class="" id="div-pincode">
                                	<input class="form-control validate" type="text" name="pincode" id="pincode" placeholder="Enter Pincode" value="<?php echo set_value('pincode', isset($record['pincode']) ? $record['pincode'] : '')?>">
                                  <!-- <small id="pincode_err" style="color:#dc3545" style="font-size:13px;"><p></p></small> -->
                                  <small  class="text-danger" style="font-size:13px;"><p></p></small>
                                </div>
                            </div>
                            </div>

                            
                            <div class="form-group">
                                <div class=""  id="div-corraddress">
                                    	<div class="checkbox">
                                    	<?php
                                    	 $chekflag = '';
                                    	 if(isset($record) && isset($record['address']) && $record['address']==$record['corraddress'] && $record['state']==$record['corr_state'] &&  $record['pincode']==$record['corr_pincode'])
                                    	 {
                                    	     $chekflag = 'checked';
                                    	 }
                                    	 ?>   
                                        <label><input type="checkbox" value="1" id="sameaddress" <?php echo $chekflag; ?>> &nbsp; Correspondence office address same as registered office address</label>
                                      </div> 
                                </div>
                            </div>
                            
                            <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_address_corr_office'); ?><em>*</em></label>
                                <div class=""  id="div-corraddress">
                                	<input class="form-control validate" type="text" name="corraddress" id="corraddress" placeholder="Enter Address" value="<?php echo set_value('corraddress', isset($record['corraddress']) ? $record['corraddress'] : '')?>"> 
                           			 
                                </div>
                            </div>
                            
                            
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_state'); ?> <em>*</em></label>
                                <div class="" id="div-state">
                                    	<!--<input class="form-control validate" type="text" name="state" placeholder="" value="<?php //echo set_value('state', isset($record['state']) ? $record['state'] : '')?>"> -->
                           			
                           		<select name="corr_state" id="corr_state" class="form-control validate requireds">
                           		    <option value="">-- <?php echo lang('nes_select'); ?> --</option> 
                                      <?php foreach($states as $states): ?>
                                      <option value="<?php echo $states['name']; ?>" <?php echo set_select('state', $states['name']); ?> <?php if(isset($record['corr_state']) && $record['corr_state'] == $states['name'] ): ?> selected="selected" <?php endif; ?>><?php echo $states['name']; ?></option>
                                      <?php endforeach; ?>  
                                  </select>
                                  
                                </div>
                            </div>
                            </div>
                            
                            <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_pincode'); ?> <em>*</em></label>
                                <div class="" id="div-pincode">
                                    	<input class="form-control validate" type="text" name="corr_pincode" id="corr_pincode" placeholder="Enter Pincode" value="<?php echo set_value('corr_pincode', isset($record['corr_pincode']) ? $record['corr_pincode'] : '')?>">
                                      <!-- <small id="corr_pincode_err" style="color:#dc3545" style="font-size:13px;"><p></p></small> -->
                                      <small class="text-danger" style="font-size:13px;"><p></p></small>
                                </div>
                            </div>

                            
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_email_id'); ?> <em>*</em></label>
                                <div class="" id="div-email">
                                    	<input class="form-control validate" type="text" name="email" placeholder="" value="<?php echo set_value('email', isset($record['email']) ? $record['email'] : '')?>" readonly="readonly"> 
                           			 
                                </div>
                            </div>
                          </div>
                            
                          <div class="row"> 
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_pricontact_details'); ?> <em>*</em></label>
                                <div class="">
                                     <div class="form-row">
                                         <div class="col-md-4">
                                            <div class="input-group" id="div-pricontactname">
                                                	<input class="form-control validate" type="text" name="pricontactname" placeholder="Name" value="<?php echo set_value('pricontactname', isset($record['pricontactname']) ? $record['pricontactname'] : '')?>"> 
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="input-group" id="div-pricontactemail">
                                                	<input class="form-control validate" type="text" name="pricontactemail" placeholder="Email" value="<?php echo set_value('pricontactemail', isset($record['pricontactemail']) ? $record['pricontactemail'] : '')?>"> 
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="input-group" id="div-pricontact">
                                                	<input class="form-control validate" type="text" minlength="10" maxlength="10" onkeypress="return isNumber(event)" name="contact" placeholder="Mobile" value="<?php echo set_value('contact', isset($record['phone']) ? $record['phone'] : '')?>"> 
                                            </div>
                                        </div>
                                    </div> 
                                </div>
                            </div> 
                            
                            
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_seccontact_details'); ?> <em>*</em></label>
                                <div class="">
                                     <div class="form-row">
                                         <div class="col-md-4">
                                            <div class="input-group" id="div-seccontactname">
                                                	<input class="form-control validate" type="text" name="seccontactname" placeholder="Name" value="<?php echo set_value('seccontactname', isset($record['seccontactname']) ? $record['seccontactname'] : '')?>"> 
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="input-group" id="div-seccontactemail">
                                                	<input class="form-control validate" type="text" name="seccontactemail" placeholder="Email" value="<?php echo set_value('seccontactemail', isset($record['seccontactemail']) ? $record['seccontactemail'] : '')?>"> 
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="input-group" id="div-seccontact">
                                                	<input class="form-control validate" type="text" minlength="10" maxlength="10" onkeypress="return isNumber(event)" name="seccontact" placeholder="Mobile" value="<?php echo set_value('seccontact', isset($record['seccontact']) ? $record['seccontact'] : '')?>"> 
                                            </div>
                                        </div>
                                    </div> 
                                </div>
                            </div> 
                            </div>
                            
                          <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_pan_card_no'); ?> <em>*</em></label>
                                <div class="">
                                     <div class="form-row">
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-pan-card-no">
                                                <input class="form-control validate" type="text" id="pan_card_no" name="pan_card_no" placeholder="" value="<?php echo set_value('pan_card_no', isset($record['pan_card_no']) ? $record['pan_card_no'] : '')?>"> 
                               					<small id="pan_err" style="color:#dc3545" style="font-size:13px;"><p></p></small>
                               					<small  class="text-danger" style="font-size:13px;"><p></p></small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-pan-card-upload">
                                              <input class="form-control validate checkSize100KB1 uploadDoc1" id="pan_card_upload" name="pan_card_upload" type="file">
                               				  <?php if($record && array_key_exists('pan_card_doc',$record) && $record['pan_card_doc'] != NULL){ ?>
                                                <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['pan_card_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
											   <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$record['pan_card_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
											 <?php } ?>
                               				  <small class="text-danger"><?php echo form_error('pan_card_upload');?></small>	 
                                            </div>
                                            
                                        </div>
                                    </div> 
                                </div>
                            </div> 
                            
         <!--                   <div class="form-group row">-->
         <!--                       <label class="form-label col-md-4"><?php //echo lang('nes_aadhar_card_no'); ?> <em>*</em></label>-->
         <!--                       <div class="col-md-8">-->
         <!--                            <div class="form-row float-left">-->
         <!--                               <div class="col-md-6">-->
         <!--                                   <div class="input-group" id="div-aadhar-card-no">-->
         <!--                                       	<input class="form-control validate" type="text" name="aadhar_card_no" placeholder="" value="<?php //echo set_value('aadhar_card_no', isset($record['aadhar_card_no']) ? $record['aadhar_card_no'] : '')?>"> -->
                               					 
         <!--                                   </div>-->
         <!--                               </div>-->
         <!--                               <div class="col-md-6">-->
         <!--                                   <div class="input-group" id="div-aadhar-card-upload">-->
         <!--                                       	<input class="form-control validate" id="aadhar_card_upload" name="aadhar_card_upload" type="file">-->
         <!--                                         <?php //if($record && array_key_exists('aadhar_card_doc',$record) && $record['aadhar_card_doc'] != NULL){ ?>-->
         <!--                                          	<a href = "<?php //echo base_url();?>assets/uploads/nes/consultant_agency/<?php //echo $record['aadhar_card_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a>-->
											 <!--<?php //} ?> -->
                                                   
         <!--                                   </div>-->
         <!--                               </div>-->
         <!--                           </div> -->
         <!--                       </div>-->
         <!--                   </div>       -->
                            
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_gst_registered'); ?> <em>*</em></label>
                                <div class="">
                                	<select name="gst" id="gst" class="form-control  validate requireds">
                                      <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                      <option value="yes" <?php echo  set_select('gst', 'yes'); ?> <?php if(isset($record['gst_no']) && $record['gst_no']): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_yes'); ?></option>
                                      <option value="no" <?php echo  set_select('gst', 'no'); ?> <?php if(array_key_exists('gst_no',$record) && $record['gst_no']==NULL): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_no'); ?></option> 
                         			</select>
                                  <div id="div-gst"></div>
                           		 
                                     <div class="form-row mt-2">
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-gst-no">
                                                	<input class="form-control validate" type="text" onkeyup="javascript:if(this.value.length>=15){ checksum(this.value); }" onblur="checksum(this.value)" name="gst_no" id="gst_no" placeholder="<?php echo lang('nes_gst_no'); ?>" value="<?php echo set_value('gst_no', isset($record['gst_no']) ? $record['gst_no'] : '')?>"> 
                               					  <small id="gst_err" style="color:#dc3545" style="font-size:13px;"><p></p></small>
                               					  <small  class="text-danger" style="font-size:13px;"><p></p></small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-gst-upload">
                                                	<input class="form-control validate checkSize100KB1 uploadDoc1" id="gst_upload" name="gst_upload" type="file">
                               					     <?php if($record && array_key_exists('gst_doc',$record) && $record['gst_doc'] != NULL){ ?>
                                                   	<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['gst_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
											        <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$record['gst_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
											 <?php } ?> 
                               					     <small class="text-danger"><?php echo form_error('gst_upload');?></small>                                                   
                                            </div>
                                             
                                        </div>
                                    </div> 
                                </div>
                            </div> 
                            </div> 
                            
                            <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_msme'); ?> <em>*</em></label>
                                <div class="">
                                	<select name="msme" id="msme" class="form-control requireds validate">
                                      <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                      <option value="yes" <?php echo  set_select('msme', 'yes'); ?> <?php if(isset($record['msme_no']) && $record['msme_no']): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_yes'); ?></option>
                                      <option value="no" <?php echo  set_select('msme', 'no'); ?> <?php if(array_key_exists('msme_no',$record) && $record['msme_no']==NULL): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_no'); ?></option> 
                                  </select>
                                  <div id="div-msme"></div>
                                    
                                     <div class="form-row mt-2">
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-msme-no">
                                                	<input class="form-control validate" type="text" name="msme_no" id="msme_no" placeholder="<?php echo lang('nes_msme_no'); ?>" value="<?php echo set_value('msme_no', isset($record['msme_no']) ? $record['msme_no'] : '')?>"> 
                               					 
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-msme-upload">
                                                	<input class="form-control validate checkSize100KB1 uploadDoc1" id="msme_upload" name="msme_upload" type="file">
                               					     <?php if($record && array_key_exists('msme_doc',$record) && $record['msme_doc'] != NULL){ ?>
                                                   	<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['msme_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
											        <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$record['msme_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
											 <?php } ?>
                               					     <small class="text-danger"><?php echo form_error('msme_upload');?></small>                                                     
                                            </div>
                                            
                                        </div>
                                    </div> 
                                </div>
                            </div> 
                            
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_startup_india'); ?> <em>*</em></label>
                                <div class="">
                                	<select name="dipa" id="dipa" class="form-control requireds validate">
                                      <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                      <option value="yes" <?php echo  set_select('dipa', 'yes'); ?> <?php if(isset($record['dipa_no']) && $record['dipa_no']): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_yes'); ?></option>
                                      <option value="no" <?php echo  set_select('dipa', 'no'); ?> <?php if(array_key_exists('dipa_no',$record) && $record['dipa_no']==NULL): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_no'); ?></option> 
                                  </select>
                                  <div id="div-dipa"></div>
                                    
                                     <div class="form-row mt-2">
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-dipa-no">
                                                	<input class="form-control validate" type="text" name="dipa_no" id="dipa_no" placeholder="<?php echo lang('nes_dipa_no'); ?>" value="<?php echo set_value('dipa_no', isset($record['dipa_no']) ? $record['dipa_no'] : '')?>"> 
                               					 
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-dipa-upload">
                                                	<input class="form-control validate checkSize100KB1 uploadDoc1" id="dipa_upload" name="dipa_upload" type="file">
                               					    <?php if($record && array_key_exists('dipa_doc',$record) && $record['dipa_doc'] != NULL){ ?>
                                                   	<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['dipa_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
											        <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$record['dipa_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
											 <?php } ?>
                               					    <small class="text-danger"><?php echo form_error('dipa_upload');?></small>                                                       
                                            </div>
                                            
                                        </div>
                                    </div> 
                                </div>
                            </div> 
                          </div>
                          
                          <div class="row">  
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_bank_account_detail'); ?> <em>*</em></label>
                                <div class="">                                        
                                     <div class="form-row">                                        
                                        <div class="col-md-6">
                                        <div class="form-row">
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-acc-no">
                                                  <input class="form-control validate" type="text" onkeypress="return IsAlphaNumeric(event)" maxlength="15" minlength="15" name="bank_account_no" id="bank_account_no" placeholder="<?php echo lang('nes_account_no'); ?>" value="<?php echo set_value('bank_account_no', isset($record['bank_account_no']) ? $record['bank_account_no'] : '')?>"> 
                                                  <small id="bank_account_no_err" style="color:#dc3545" style="font-size:13px;"><p></p></small>
                                                  <small  class="text-danger" style="font-size:13px;"><p></p></small>
                                            </div>
                                            
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-ifsc">
                                                  <input class="form-control validate" type="text" name="ifsc_code" id="ifsc_code" placeholder="<?php echo lang('nes_ifsc_code'); ?>" value="<?php echo set_value('ifsc_code', isset($record['ifsc_code']) ? $record['ifsc_code'] : '')?>" > 
                                                  <small id="ifsc_code_err" style="color:#dc3545" style="font-size:13px;"><p></p></small>
                                                  <small  class="text-danger" style="font-size:13px;"><p></p></small>
                                            </div>
                                        </div>
                                        </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group" id="div-bank-upload">
                                                  <input class="form-control validate checkSize100KB1 uploadDoc1" id="bank_upload" name="bank_upload" type="file">
                                                     <?php if($record && array_key_exists('bank_doc',$record) && $record['bank_doc'] != NULL){ ?>
                                                    <?php /*?><a class="viewfile" href="<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['bank_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                    <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$record['bank_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                            <?php } ?>
                                                     <small class="text-danger"><?php echo form_error('bank_upload');?></small>                                  
                                            </div>
                                                      
                                        </div>
                                        <div class="col-md-6" style="display:none;">
                                          <div class="input-group" id="div-bank">
                                            <select name="bank_account" id="bank_account" class="form-control validate requireds">
                                                <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                                <option value="yes" selected <?php echo  set_select('bank_account', 'yes'); ?> <?php if(isset($record['bank_account_no']) && $record['bank_account_no']): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_yes'); ?></option>
                                                <option value="no" <?php echo  set_select('bank_account', 'no'); ?> <?php if(array_key_exists('bank_account_no',$record)  && $record['bank_account_no']==NULL): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_no'); ?></option> 
                                            </select>                                                  
                                                  
                                          </div>
                                        </div>
                                          
                                    </div>                                         
                                    
                                </div>
                            </div> 
                          
                            
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_hsn_or_sac'); ?> <em>*</em></label>
                                <div class="" id="dynamic_hsn_sac">
                                	<select name="hsn_sac" id="hsn_sac" class="form-control requireds validate">
                                    <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                    <option value="yes" <?php echo  set_select('hsn_sac', 'yes'); ?> <?php if(isset($record['hsn_sac']) && !empty($record['hsn_sac'])): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_yes'); ?></option>
                                    <option value="no" <?php echo  set_select('hsn_sac', 'no'); ?> <?php if(array_key_exists('hsn_sac',$record) && empty($record['hsn_sac'])): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_no'); ?></option> 
                                  </select>
                                  <div id="div-hsn-sac"></div>
                                	<div class="form-row mt-3 float-left">
                                    <div class="col-md-4">
                                        <div class="input-group">
                                          <input type="text" name="hsn_sac_title[][title]" placeholder="HSN/SAC Number" class="form-control hsn_sac-title-list validate clear-hsn" value="<?php echo set_value('', (isset($record['hsn_sac']) && !empty($record['hsn_sac'])) ? $record['hsn_sac'][0]['title'] : '')?>" /> 
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group" >
                                        		<input type="hidden" name="hsn_sac_hidden[][doc]" value="<?php echo set_value('', (isset($record['hsn_sac']) && !empty($record['hsn_sac'])) ? $record['hsn_sac'][0]['doc'] : '')?>" />
                                            	<input class="form-control validate clear-hsn checkSize100KB1 uploadDoc1" name="hsn_sac_upload[]" type="file"> 
                                                <?php if($record && array_key_exists('hsn_sac',$record) && !empty($record['hsn_sac'])){ ?>
                                               	<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['hsn_sac'][0]['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
									            <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$record['hsn_sac'][0]['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
									   <?php } ?>
                                                <small class="text-danger"><?php echo form_error('hsn_sac_upload');?></small>
                                        </div>
                                         
									   
                                    </div>
                                    <div class="col-md-2">
                                        <div class="input-group">
                                        	<button type="button" name="add_hsn_sac" id="add_hsn_sac" class="btn btn-success" value="1"><?php echo lang('nes_add'); ?></button>    	                             
                                        </div>
                                    </div>
                                         
                                    </div>
                                    <!-- Dynamic data-->
                                   <?php if(isset($record['hsn_sac']) && count($record['hsn_sac'])>1){ 
                                 		foreach($record['hsn_sac'] as $key => $val){ 
                                     		if($key == 0){
                                   			continue;
                                 			}
                                    		$hsn_sac_id = $key+1;
                                 	?>
                                        
                                      <div class="form-row mt-3 float-left dynamic-added" id="hs-div-<?php echo $hsn_sac_id; ?>">
                                      <div class="col-md-4 mt-3">
                                      <div class="input-group" >
                                      <input type="text" name="hsn_sac_title[][title]" placeholder="HSN/SAC Number" class="form-control validate hsn_sac-title-list clear-hsn" value="<?php echo set_value('', isset($record['hsn_sac']) ? $record['hsn_sac'][$key]['title'] : '')?>" /> 
                                      </div></div><div class="col-md-6 mt-3">
                                      <div class="input-group" >
                                      <input type="hidden" name="hsn_sac_hidden[][doc]" value="<?php echo set_value('', $val['doc'])?>" />
                                      <input class="form-control validate clear-hsn checkSize100KB1 uploadDoc1" name="hsn_sac_upload[]" type="file">
                                      <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $val['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                      <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$val['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                      <small class="text-danger"></small>
                                      </div></div><div class="col-md-2 mt-3"><div class="input-group">
                                      <button type="button" name="remove" id="<?php echo $hsn_sac_id; ?>" class="btn btn-danger btn_hs_remove" value="<?php echo $hsn_sac_id; ?>">X</button>
                                      </div></div></div>
                              <?php } } ?>
                                     
                                     
                                </div>
                                <div id="hsnsac_err" class="text-danger"></div>
                            </div> 
                            </div>

					                 <div class="text-center mt-4 btn-grp"> 
                            	<button type="submit"  class="btn btn-primary next-step-submit btn-sm form-submit nxtsp" name="btn_submit" value="save_next" data-cur-tab="tab2" id="save-next-step1" ><?php echo lang('nes_save_and_next'); ?></button>
                             	<button type="submit"  class="btn btn-success form-submit-draft" name="btn_submit" value="save_draft" id="draft-step1" ><?php echo lang('nes_save_and_draft'); ?></button>
                              <button type="submit"  class="btn btn-warning form-validate" name="btn_submit" value="validate" id="validate-step1" ><?php echo lang('nes_validate'); ?></button>
                              <button type="button" class="btn btn-danger form_reset" name="btn_reset" value="btn_reset" onclick="clearForm(this.form);"><?php echo lang('nes_reset'); ?></button>
                            </div> 

                        </div>

                        

                    </div>
                    

                </div>
			</form>
            </div>
         
          <!-- End of general details tab -->
	
            <div class="tab-pane" role="tabpanel" id="financial-details">
            	<form role="form" id="financial-details-form" method="post" enctype="multipart/form-data">
            	    <input type="hidden" id="finance_csrf_id" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                <div class="container-fluid">                          
                    <div class="">
                     
                  <div class="col-md-12 termtabbox table-responsive">
                      <label class="form-label">Financial Details <em>*</em></label>
                  <!--<a href="javascript:void(0);"  class="btn btn-success"  name="add" id="financial_details_class" title="Add Language"><i class="fa fa fa-plus"></i> Add New </a>-->
                   <table id="dynamic_lang_field" class="table table-bordered table-striped">
                     <thead>
                        <tr>
                           <!--<th>No.</th>-->
                           <th><?php echo lang('nes_financial_details'); ?><span class="text-danger-star">*</span></th>
                           <th><?php echo lang('nes_turn_over'); ?> in INR<span class="text-danger-star">*</span></th>
                           <th><?php echo lang('nes_net_worth'); ?> in INR<span class="text-danger-star">*</span></th>
                           <th><?php echo lang('nes_profit'); ?> in INR<span class="text-danger-star">*</span></th>
                           <th class="acctionwidth">Action</th>
                        </tr>
                     </thead>
                     <tbody id="dynamic_financial_details">
                        <?php 
                           $lang_data=$record['financials'];
    
                           
                           if(!empty($lang_data)){ 
                             
                           foreach ($lang_data as $key => $res_lang)  
                            {   
                              ?>
                        <!--<tr class="row_lang_<?php echo $res_lang['id']; ?> " >
                           
                           <td><?php
                              echo isset($res_lang['financial_year'])&&
                              $res_lang['financial_year']!=''?$res_lang['financial_year']:''; ?></td>
                           <td><?php
                              echo isset($res_lang['turn_over'])&&$res_lang['turn_over']!=''?$res_lang['turn_over']:''; ?></td>
                           <td><?php
                              echo isset($res_lang['net_worth'])&&$res_lang['net_worth']!=''? $res_lang['net_worth'] :''; ?></td>
                           <td><?php
                              echo isset($res_lang['profit'])&&$res_lang['profit']!=''? $res_lang['profit'] :''; ?></td>
                           <td>
                              <?php  if($key==0){ ?>
                               <a href="javascript:void(0);"  class=""  name="add" id="financial_details_class" title="Add Language"><i class="fa fa fa-plus"></i></a> &nbsp;
                              
                              <?php }else{ ?>
                              <a href="javascript:void(0);" class="remove_financial_details" data-id="<?php echo $res_lang['id']; ?>"><i class="fa fa-trash-o" class="btn-danger"></i></a>
                              <?php } ?>
                           </td>
                        </tr>-->
                        
                        <tr data-id='0' id="rowFianancial<?php echo $res_lang['id']; ?>" class="row_lang_<?php echo $res_lang['id']; ?> ">
                           <!--<td></td>-->
                           <td>
                              <select class="form-control requireds  validate" name="financial_year[]" id="financial_year0">
                                 <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                 <?php foreach($year_list as $year): if($year<date('Y')){
                                 $eq=$year-2000+1;
                                 $vall = $year.'-'.$eq;
                                 ?>
                                 <option <?php if(isset($res_lang['financial_year']) && $res_lang['financial_year']==$vall) echo 'selected'; ?> value="<?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1?>" ><?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1?></option>
                                 <?php }?>
                                 <?php endforeach; ?>  
                              </select>
                              <span class="text-danger" id="financial_year_error0" ></span>
                              <div class="text-danger"><?php echo form_error('financial_year[]');?></div>
                           </td>
                           <td>
                              <input onkeypress="return isNumberKey(event)" class="form-control  validate" type="text" name="turn_over[]" id="turn_over0" placeholder="" value="<?php echo isset($res_lang['turn_over'])&&$res_lang['turn_over']!=''?$res_lang['turn_over']:''; ?>"> 
                              <span class="text-danger" id="turn_over_error0" ></span>
                              <div class="text-danger"><?php echo form_error('turn_over[]');?></div>
                           </td>
                           <td>
                              <input onkeypress="return isNumberKey(event)" class="form-control  validate" type="text" name="net_worth[]" id="net_worth0" placeholder="" value="<?php echo isset($res_lang['net_worth'])&&$res_lang['net_worth']!=''? $res_lang['net_worth'] :''; ?>"> 
                              <span class="text-danger" id="net_worth_error0" ></span>
                              <div class="text-danger"><?php echo form_error('net_worth[]');?></div>
                           </td>
                           <td>
                              <input onkeypress="return isNumberKey(event)" class="form-control  validate" type="text" name="profit[]" id="profit0" placeholder="" value="<?php echo isset($res_lang['profit'])&&$res_lang['profit']!=''? $res_lang['profit'] :''; ?>"> 
                              <span class="text-danger" id="profit_error0" ></span>
                              <div class="text-danger"><?php echo form_error('profit[]');?></div>
                           </td>
                           <td>  <!--<a href="javascript:void(0);"  class=""  name="add" id="financial_details_class" title="Add Language"><i class="fa fa fa-plus"></i></a>-->
                           <?php  if($key==0){ ?>
                               <a href="javascript:void(0);"  class=""  name="add" id="financial_details_class" title="Add Language"><i class="fa fa fa-plus"></i></a> &nbsp;
                              
                              <?php }else{ ?>
                              <a href="javascript:void(0);" class="remove_financial_details" data-id="<?php echo $res_lang['id']; ?>"><i class="fa fa-trash-o" class="btn-danger"></i></a>
                              <?php } ?>
                           </td>
                        </tr>
                        
                        
                        <?php   }  }  ?>
                        <?php  if(empty($lang_data)){ ?>
                        <tr data-id='0'>
                           <!--<td></td>-->
                           <td>
                              <select class="form-control requireds  validate" name="financial_year[]" id="financial_year0">
                                 <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                 <?php foreach($year_list as $year): if($year<date('Y')){?>
                                 <option value="<?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1?>" ><?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1?></option>
                                 <?php }?>
                                 <?php endforeach; ?>  
                              </select>
                              <span class="text-danger" id="financial_year_error0" ></span>
                              <div class="text-danger"><?php echo form_error('financial_year[]');?></div>
                           </td>
                           <td>
                              <input onkeypress="return isNumberKey(event)" class="form-control  validate" type="text" name="turn_over[]" id="turn_over0" placeholder="" value=""> 
                              <span class="text-danger" id="turn_over_error0" ></span>
                              <div class="text-danger"><?php echo form_error('turn_over[]');?></div>
                           </td>
                           <td>
                              <input onkeypress="return isNumberKey(event)" class="form-control  validate" type="text" name="net_worth[]" id="net_worth0" placeholder="" value=""> 
                              <span class="text-danger" id="net_worth_error0" ></span>
                              <div class="text-danger"><?php echo form_error('net_worth[]');?></div>
                           </td>
                           <td>
                              <input onkeypress="return isNumberKey(event)" class="form-control  validate" type="text" name="profit[]" id="profit0" placeholder="" value=""> 
                              <span class="text-danger" id="profit_error0" ></span>
                              <div class="text-danger"><?php echo form_error('profit[]');?></div>
                           </td>
                           <td>  <a href="javascript:void(0);"  class=""  name="add" id="financial_details_class" title="Add Language"><i class="fa fa fa-plus"></i></a> </td>
                        </tr>
                        <?php  } ?> 
                     </tbody>
                  </table>
                  <span id="message_alert" class="text-danger"></span>
                   <div class="text-center mt-4 btn-grp"> 
                    	<button type="submit"  class="btn btn-primary next-step-submit btn-sm form-submit nxtsp" name="btn_submit" value="save_next" data-cur-tab="tab3" id="save-next-step2" ><?php echo lang('nes_save_and_next'); ?></button>
                     	<button type="submit"  class="btn btn-success form-submit-draft" name="btn_submit" value="save_draft" id="draft-step2" ><?php echo lang('nes_save_and_draft'); ?></button>
                      <button type="submit"  class="btn btn-warning form-validate" name="btn_submit" value="validate" id="validate-step2" ><?php echo lang('nes_validate'); ?></button>
                      <button type="button" class="btn btn-danger form_reset" name="btn_reset" value="btn_reset" onclick="clearForm(this.form);"><?php echo lang('nes_reset'); ?></button>
                      <button type="button" class="btn btn-warning" name="btn_prev" value="btn_prev" onclick="previous_step(1);"><?php echo 'Previous'; ?></button>
                    </div> 
                  </div>
                    </div>
                </div>
                </form>
                
            </div>
          
          <!-- End of financial details Tab -->
	
            <div class="tab-pane" role="tabpanel" id="manpower-details">
            	<form role="form" id="manpower-details-form" method="post" enctype="multipart/form-data">
            	    <input type="hidden" id="manpower_csrf_id" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                <div class="container-fluid">
                    <div class="">
                        <div class="col-md-12 termtabbox">
                          <h4 class="project-title"><?php echo lang('nes_manpower_details'); ?></h4>
                          <small style="color:#dc3545">Please Note : Upload jpg/jpeg/png/pdf/doc with size upto 2MB</small>
                          <div class="form-group row">
                          <label class="form-label"><?php echo lang('nes_list_of_assignments_label'); ?> <em>*</em></label>
                          
                                <div class="table-responsive" id="div-assignment">
                                    <table class="table table-bordered prosum-table">
                                        <thead>
                                            <tr>
                                                <th id="div-assign-year"><?php echo lang('nes_year'); ?></th>
                                                <th id="div-assign-year"><?php echo lang('nes_assignment_project'); ?></th>
                                                <th id="div-assign-year"><?php echo 'Duration In Months'//lang('nes_duration'); ?></th>
                                                <th id="div-assign-year"><?php echo lang('nes_location'); ?></th>
                                                <th id="div-assign-year"><?php echo lang('nes_client'); ?></th>
                                                <th id="div-assign-year"><?php echo lang('nes_position_held'); ?></th>
                                                <th id="div-assign-year"><?php echo lang('nes_activity_performed'); ?></th>
                                                <th id="div-assign-year"><?php echo lang('nes_weigtage'); ?></th> 
                                                <th id="div-assign-year"><?php echo lang('nes_action'); ?></th>                                                     
                                            </tr>
                                        </thead>
                                        <tbody id="tbody-assign">
                                            <tr> 
                                                <td><input type="text" name="assign_year[][value]" placeholder="" class="form-control assign_year-list validate" value="<?php echo set_value('', (isset($record['assignments']) && !empty($record['assignments'])) ? $record['assignments'][0]['year'] : '')?>" /></td>
                                                <td><input type="text" name="assign_project[][value]" placeholder="" class="form-control assign_project-list validate" value="<?php echo set_value('', (isset($record['assignments']) && !empty($record['assignments'])) ? $record['assignments'][0]['assignment'] : '')?>" /></td>
                                                <td><input type="text" onkeypress="return isNumberKey(event);" name="assign_duration[][value]" placeholder="" class="form-control assign_year-list validate" value="<?php echo set_value('', (isset($record['assignments']) && !empty($record['assignments'])) ? $record['assignments'][0]['duration'] : '')?>" /></td>
                                                <td><input type="text" name="assign_location[][value]" placeholder="" class="form-control assign_location-list validate" value="<?php echo set_value('', (isset($record['assignments']) && !empty($record['assignments'])) ? $record['assignments'][0]['location'] : '')?>" /></td>
                                                <td><input type="text" name="assign_client[][value]" placeholder="" class="form-control assign_client-list validate" value="<?php echo set_value('', (isset($record['assignments']) && !empty($record['assignments'])) ? $record['assignments'][0]['client'] : '')?>" /></td>
                                                <td><input type="text" name="assign_position[][value]" placeholder="" class="form-control assign_position-list validate" value="<?php echo set_value('', (isset($record['assignments']) && !empty($record['assignments'])) ? $record['assignments'][0]['position'] : '')?>" /></td>
                                                <td><input type="text" name="assign_activity[][value]" placeholder="" class="form-control assign_activity-list validate" value="<?php echo set_value('', (isset($record['assignments']) && !empty($record['assignments'])) ? $record['assignments'][0]['activity'] : '')?>" /></td>
                                                <td><input type="text" name="assign_weightage[][value]" placeholder="" class="form-control assign_weightage-list validate" value="<?php echo set_value('', (isset($record['assignments']) && !empty($record['assignments'])) ? $record['assignments'][0]['weigtage'] : '')?>" /></td>
                                                <td rowspan="2"><a id="add-assignment" href="javascript:void(0)"><i class="fa fa-plus"></i></a></td>
                                            </tr>
                                            <tr> 
                                            	<td colspan="4"><?php echo lang('nes_copy_of_work_order'); ?><br/>
                                              	<input type="hidden" name="work_order_hidden[][doc]" value="<?php echo set_value('', (isset($record['assignments']) && !empty($record['assignments'])) ? $record['assignments'][0]['work_order_doc'] : '')?>" />
                                              	<input class="form-control inputsmfile validate checkSize100KB1 uploadDoc1" name="work_order_upload[]" type="file">
                                                  <?php if($record && array_key_exists('assignments',$record) && !empty($record['assignments'])){ ?>
                                                   	<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['assignments'][0]['work_order_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
											        <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$record['assignments'][0]['work_order_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
											    <?php } ?>
											    <small class="text-danger"></small>
                                                  </td>
                                              <td colspan="4"><?php echo lang('nes_completion_certificate'); ?><br/>
                                              	<input type="hidden" name="comp_certificate_hidden[][doc]" value="<?php echo set_value('', (isset($record['assignments']) && !empty($record['assignments'])) ? $record['assignments'][0]['certificate_doc'] : '')?>"  />
                                              	<input class="form-control inputsmfile validate checkSize100KB1 uploadDoc1" name="comp_certificate_upload[]" type="file">
                                                  <?php if($record && array_key_exists('assignments',$record) && !empty($record['assignments'])){ ?>
                                                   	<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['assignments'][0]['certificate_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
											        <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$record['assignments'][0]['certificate_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
											 <?php } ?>
											 <small class="text-danger"></small>
                                                  </td>
                                            </tr> 
                                            <!-- Dynamic data-->
									 <?php if(isset($record['assignments']) && count($record['assignments'])>1){ 
                                              foreach($record['assignments'] as $key => $val){ 
                                                  if($key == 0){
                                                      continue;
                                                  }
                                                  $assign_id = $key+1;
                                          ?>
                                                
                                              <tr id="assign-text-<?php echo $assign_id; ?>">
                                              <td><input type="text" name="assign_year[][value]" placeholder="" class="form-control validate assign_year-list" value="<?php echo set_value('', $val['year'])?>"/></td>
                                              <td><input type="text" name="assign_project[][value]" placeholder="" class="form-control validate assign_project-list" value="<?php echo set_value('', $val['assignment'])?>"/></td>
                                              <td><input type="text" name="assign_duration[][value]" placeholder="" class="form-control validate assign_year-list" value="<?php echo set_value('', $val['duration'])?>"/></td>
                                              <td><input type="text" name="assign_location[][value]" placeholder="" class="form-control validate assign_location-list" value="<?php echo set_value('', $val['location'])?>"/></td>
                                              <td><input type="text" name="assign_client[][value]" placeholder="" class="form-control validate assign_client-list" value="<?php echo set_value('', $val['client'])?>"/></td>
                                              <td><input type="text" name="assign_position[][value]" placeholder="" class="form-control validate assign_position-list" value="<?php echo set_value('', $val['position'])?>"/></td>
                                              <td><input type="text" name="assign_activity[][value]" placeholder="" class="form-control validate assign_activity-list" value="<?php echo set_value('', $val['activity'])?>"/></td>
                                              <td><input type="text" name="assign_weightage[][value]" placeholder="" class="form-control validate assign_weightage-list" value="<?php echo set_value('', $val['weigtage'])?>"/></td>
                                              <td rowspan="2">
                                                  <!--<a id="add-assignment" href="javascript:void(0)"><i class="fa fa-plus"></i> Add New</a> &nbsp;-->
                                                  <button type="button" name="remove" id="<?php echo $assign_id; ?>" class="btn btn-danger btn_assign_remove" value="<?php echo $assign_id; ?>">X</button></td></tr>
                                              <tr id="assign-upload-<?php echo $assign_id; ?>">
                                              <td colspan="4"> 
                                              	<input type="hidden" name="work_order_hidden[][doc]" value="<?php echo set_value('', $val['work_order_doc'])?>"/>
                                              	<input class="form-control inputsmfile validate checkSize100KB1 uploadDoc1" name="work_order_upload[]" type="file">
                                                  <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $val['work_order_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                  <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$val['work_order_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                  <small class="text-danger"></small>
                                              </td>
                                              <td colspan="4"> 
                                              	<input type="hidden" name="comp_certificate_hidden[][doc]" value="<?php echo set_value('', $val['certificate_doc'])?>"/>
                                              	<input class="form-control inputsmfile validate checkSize100KB1 uploadDoc1" name="comp_certificate_upload[]" type="file">
                                                  <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $val['certificate_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                  <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$val['certificate_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                  <small class="text-danger"></small>
                                              </td></tr>
                                      <?php } } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>  
					
                          <!--<div class="addnew-title"><a id="add-assignment" href="javascript:void(0)"><i class="fa fa-plus"></i> Add New</a></div>-->
                          
                          <div class="form-group row">
                          		<label class="form-label"><?php echo lang('nes_name_education_key_persons'); ?> <em>*</em></label>
                          
                                <div class="table-responsive" id="div-qn">
                                    <table class="table table-bordered prosum-table">
                                        <thead>
                                            <tr>
                                                <th><?php echo lang('nes_name'); ?></th>
                                                <th><?php echo lang('nes_age'); ?></th>
                                                <th><?php echo lang('nes_degree'); ?></th>
                                                <th><?php echo lang('nes_institute_university'); ?></th>
                                                <th><?php echo lang('nes_sector'); ?></th>
                                                <th><?php echo lang('nes_year'); ?></th> 
                                                <th id="div-assign-year"><?php echo lang('nes_action'); ?></th> 
                                            </tr>
                                        </thead>
                                        <tbody id="tbody-qualification">
                                            <tr> 
                                                 <td><input type="text" name="qn_name[][value]" placeholder="" class="form-control qn_name-list validate" value="<?php echo set_value('', (isset($record['qualification']) && !empty($record['qualification'])) ? $record['qualification'][0]['name'] : '')?>" /></td>
                                                 <td><input type="text" name="qn_age[][value]" placeholder="" class="form-control qn_age-list validate" value="<?php echo set_value('', (isset($record['qualification']) && !empty($record['qualification'])) ? $record['qualification'][0]['age'] : '')?>" /></td>
                                                 <td><input type="text" name="qn_degree[][value]" placeholder="" class="form-control qn_degree-list validate" value="<?php echo set_value('', (isset($record['qualification']) && !empty($record['qualification'])) ? $record['qualification'][0]['degree'] : '')?>" /></td>
                                                 <td><input type="text" name="qn_institute[][value]" placeholder="" class="form-control qn_institute-list validate" value="<?php echo set_value('', (isset($record['qualification']) && !empty($record['qualification'])) ? $record['qualification'][0]['institute'] : '')?>" /></td>
                                                 <td><input type="text" name="qn_sector[][value]" placeholder="" class="form-control qn_sector-list validate" value="<?php echo set_value('', (isset($record['qualification']) && !empty($record['qualification'])) ? $record['qualification'][0]['sector'] : '')?>" /></td>
                                                 <td><input type="text" name="qn_year[][value]" placeholder="" class="form-control qn_year-list validate" value="<?php echo set_value('', (isset($record['qualification']) && !empty($record['qualification'])) ? $record['qualification'][0]['year'] : '')?>" /></td>
                                                 <td rowspan="2">
                                                     <a id="add-qualification" href="javascript:void(0)"><i class="fa fa-plus"></i></a>
                                                 </td>
                                            </tr>
                                            <tr> 
                                            	<td colspan="2"><?php echo lang('nes_cv'); ?><br/>
                                               	<input type="hidden" name="cv_hidden[][doc]" value="<?php echo set_value('', (isset($record['qualification']) && !empty($record['qualification'])) ? $record['qualification'][0]['cv'] : '')?>" />
                                              	<input class="form-control inputsmfile validate checkSize100KB1 uploadDoc1" name="cv_upload[]" type="file">
                                                  <?php if($record && array_key_exists('qualification',$record) && !empty($record['qualification'])){ ?>
                                                   	<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['qualification'][0]['cv']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
											        <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$record['qualification'][0]['cv'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
											 <?php } ?>
											 <small class="text-danger"></small>
                                                  </td>
                                              <td colspan="2"><?php echo lang('nes_copy_of_degree'); ?> <br/>
                                              	<input type="hidden" name="degree_hidden[][doc]" value="<?php echo set_value('', (isset($record['qualification']) && !empty($record['qualification'])) ? $record['qualification'][0]['degree_doc'] : '')?>" />
                                              	<input class="form-control inputsmfile validate checkSize100KB1 uploadDoc1" name="degree_upload[]" type="file">
                                                  <?php if($record && array_key_exists('qualification',$record) && !empty($record['qualification'])){ ?>
                                                   	<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['qualification'][0]['degree_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
											        <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$record['qualification'][0]['degree_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
											 <?php } ?>
											 <small class="text-danger"></small>
                                                  </td>
                                             	<td colspan="2"><?php echo lang('nes_experience_certificate'); ?>  <br/>
                                              	<input type="hidden" name="exp_cert_hidden[][doc]" value="<?php echo set_value('', (isset($record['qualification']) && !empty($record['qualification'])) ? $record['qualification'][0]['exp_doc'] : '')?>" />
                                              	<input class="form-control inputsmfile validate checkSize100KB1 uploadDoc1" name="exp_cert_upload[]" type="file">
                                                  <?php if($record && array_key_exists('qualification',$record) && !empty($record['qualification'])){ ?>
                                                   	<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['qualification'][0]['exp_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
											        <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$record['qualification'][0]['exp_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
											 <?php } ?>
											 <small class="text-danger"></small>
                                                  </td>
                                            </tr> 
                                            
                                            <!-- Dynamic data-->
									 <?php if(isset($record['qualification']) && count($record['qualification'])>1){ 
                                              foreach($record['qualification'] as $key => $val){ 
                                                  if($key == 0){
                                                      continue;
                                                  }
                                                  $qn_id = $key+1;
                                          ?>
                                                
                                              <tr id="qn-text-<?php echo $qn_id; ?>">
											<td><input type="text" name="qn_name[][value]" placeholder="" class="form-control qn_name-list validate" value="<?php echo set_value('', $val['name'])?>" /></td>
                                                 <td><input type="text" name="qn_age[][value]" placeholder="" class="form-control qn_age-list validate" value="<?php echo set_value('', $val['age'])?>" /></td>
                                                 <td><input type="text" name="qn_degree[][value]" placeholder="" class="form-control qn_degree-list validate" value="<?php echo set_value('', $val['degree'])?>" /></td>
                                                 <td><input type="text" name="qn_institute[][value]" placeholder="" class="form-control qn_institute-list validate" value="<?php echo set_value('', $val['institute'])?>" /></td>
                                                 <td><input type="text" name="qn_sector[][value]" placeholder="" class="form-control qn_sector-list validate" value="<?php echo set_value('', $val['sector'])?>" /></td>
                                                 <td><input type="text" name="qn_year[][value]" placeholder="" class="form-control qn_year-list validate" value="<?php echo set_value('', $val['year'])?>" /></td><td rowspan="2">
                                                    <!-- <a id="add-qualification" href="javascript:void(0)"><i class="fa fa-plus"></i></a> &nbsp;-->
                                                  <button type="button" name="remove" id="<?php echo $qn_id; ?>" class="btn btn-danger btn_qn_remove" value="<?php echo $qn_id; ?>">X</button>
                                                  </td>
                                                  </tr>
                                                  <tr id="qn-upload-<?php echo $qn_id; ?>">
                                                  <td colspan="2">
                                                      <input type="hidden" name="cv_hidden[][doc]" value="<?php echo set_value('', $val['cv'])?>" />
                                                      <input class="form-control inputsmfile validate checkSize100KB1 uploadDoc1" name="cv_upload[]" type="file">
                                                      <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $val['cv']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                      <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$val['cv'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                      <small class="text-danger"></small>
                                                  </td>
                                                  <td colspan="2"> 
                                                      <input type="hidden" name="degree_hidden[][doc]" value="<?php echo set_value('', $val['degree_doc'])?>" />
                                                      <input class="form-control inputsmfile validate checkSize100KB1 uploadDoc1" name="degree_upload[]" type="file">
                                                      <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $val['degree_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                      <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$val['degree_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                      <small class="text-danger"></small>
                                                  </td>
                                                  <td colspan="2"> 
                                                      <input type="hidden" name="exp_cert_hidden[][doc]" value="<?php echo set_value('', $val['exp_doc'])?>" />
                                                      <input class="form-control inputsmfile validate checkSize100KB1 uploadDoc1" name="exp_cert_upload[]" type="file">
                                                      <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $val['exp_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                      <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$val['exp_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                      <small class="text-danger"></small>
                                                  </td>
                                                  </tr>
                                      <?php } } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div> 
					
                          <!--<div class="addnew-title"><a id="add-qualification" href="javascript:void(0)"><i class="fa fa-plus"></i> Add New</a></div>-->
                          
                          <div class="form-group row">
                          		<label class="form-label"><?php echo lang('nes_manpower_details'); ?> <em>*</em></label>
                          
                                <div class="table-responsive" id="div-manpower">
                                  <!--<a href="javascript:void(0);"  class="btn btn-success"  name="add" id="addmanpower" title="Add Manpoer"><i class="fa fa fa-plus"></i> Add New </a>-->
                                  <table id="dynamic_manpower_field" class="table table-bordered table-striped">
                                     <thead>
                                        <tr>
                                          <!--<th>No.</th>-->
                                          <th><?php echo lang('nes_total_manpower_strength'); ?></th>
                                          <th><?php echo lang('nes_no_of_specialist_manpower'); ?></th>
                                          <th><?php echo lang('nes_presence_name_office_details'); ?></th> 
                                           <th class="acctionwidth">Action</th>
                                        </tr>
                                     </thead>
                                     <tbody id="dynamic_field_manpower">
                                        <?php 
                                           $manpowet_details=$record['manpower'];
                    
                                           
                                           if(!empty($manpowet_details)){ 
                                             
                                           foreach ($manpowet_details as $key => $res_mnapower_details)  
                                            {   
                                              ?>
                                        <tr class="row_lang_<?php echo $res_mnapower_details['id']; ?> " >
                                           <!--<td><?php echo $key+1; ?></td>-->
                                           <td><?php
                                              echo isset($res_mnapower_details['total_manpower'])&&
                                              $res_mnapower_details['total_manpower']!=''?$res_mnapower_details['total_manpower']:''; ?></td>
                                           <td><?php
                                              echo isset($res_mnapower_details['specialist_manpower'])&&$res_mnapower_details['specialist_manpower']!=''?$res_mnapower_details['specialist_manpower']:''; ?></td>
                                           <td><?php
                                              echo isset($res_mnapower_details['presence'])&&$res_mnapower_details['presence']!=''? $res_mnapower_details['presence'] :''; ?>
                                              </td>
                                           <td>
                                              <?php  if($key==0){ ?>
                                              <a href="javascript:void(0);"  class=""  name="add" id="addmanpower" title="Add Manpoer"><i class="fa fa fa-plus"></i></a> &nbsp;
                                              
                                              <?php }else{?>
                                              <a href="javascript:void(0);" class="mnapower_details" data-id="<?php echo $res_mnapower_details['id']; ?>"><i class="fa fa-trash-o" class="btn-danger"></i></a>
                                              <?php } ?>
                                           </td>
                                        </tr>
                                        <?php   }  }  ?>
                                        <?php  if(empty($manpowet_details)){ ?>
                                        <tr data-id='0'>
                                           <!--<td></td>-->
                                           <td>
                                              <input class="form-control  validate" type="text" name="total_manpower[]" id="total_manpower0" placeholder="" value=""> 
                                              <span class="text-danger" id="total_manpower_error0" ></span>
                                              <div class="text-danger"><?php echo form_error('total_manpower[]');?></div>
                                           </td>
                                           <td>
                                              <input class="form-control  validate" type="text" name="specialist_manpower[]" id="specialist_manpower0" placeholder="" value=""> 
                                              <span class="text-danger" id="specialist_manpower_error0" ></span>
                                              <div class="text-danger"><?php echo form_error('specialist_manpower[]');?></div>
                                           </td>
                                           <td>
                                              <input class="form-control  validate" type="text" name="presence[]" id="presence0" placeholder="" value=""> 
                                              <span class="text-danger" id="presence_error0" ></span>
                                              <div class="text-danger"><?php echo form_error('presence[]');?></div>
                                           </td>
                                          
                                           <td><a href="javascript:void(0);"  class=""  name="add" id="addmanpower" title="Add Manpoer"><i class="fa fa fa-plus"></i></a></td>
                                        </tr>
                                        <?php  } ?> 
                                     </tbody>
                                  </table>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label class="form-label col-md-4"><?php echo lang('nes_preferred_regions_states'); ?> <em>*</em></label>
                                <div class="col-md-8" id="div-region">
                                    	<input class="form-control validate" type="text" name="preferred_region" placeholder="" value="<?php echo set_value('preferred_region', isset($record['preferred_region']) ? $record['preferred_region'] : '')?>"> 
                           			 
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label class="form-label col-md-4"><?php echo lang('nes_awards_publication'); ?></label>
                                <div class="col-md-8" id="dynamic_award">
                                	<div class="form-row mt-3 float-left">
                                        <div class="col-md-4">
                                            <div class="input-group" >
                                                	<input type="text" name="award_title[][title]" placeholder="" class="form-control award-title-list validate" value="<?php echo set_value('', (isset($record['awards']) && !empty($record['awards'])) ? $record['awards'][0]['title'] : '')?>" /> 
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group" >
                                            		<input type="hidden" name="award_hidden[][doc]" value="<?php echo set_value('', (isset($record['awards']) && !empty($record['awards'])) ? $record['awards'][0]['doc'] : '')?>" />
                                                	<input class="form-control validate checkSize100KB1 uploadDoc1" name="award_upload[]" type="file">
                                                  <?php if($record && array_key_exists('awards',$record) && !empty($record['awards'])){ ?>
                                                   <?php /*?>	<a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['awards'][0]['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
											        <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$record['awards'][0]['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
											 <?php } ?>
											 <small class="text-danger"></small>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="input-group">
                                            	<button type="button" name="add_award" id="add_award" class="btn btn-success" value="1"><?php echo lang('nes_add'); ?></button>    	                             
                                            </div>
                                        </div> 
                                    </div>
                                    
                                    <!--Dynamic data-->
                                <?php if(isset($record['awards']) && count($record['awards'])>1){ 
                                 		foreach($record['awards'] as $key => $val){ 
                                     		if($key == 0){
                                   			continue;
                                 			}
                                    		$award_id = $key+1;
                                 	?>
                                        
                                       <div class="form-row mt-3 float-left dynamic-added" id="award-div-<?php echo $award_id; ?>">
                                       	<div class="col-md-4 mt-3"><div class="input-group" >
                                          	<input type="text" name="award_title[][title]"  placeholder="" class="form-control validate award-title-list form-block" value="<?php echo set_value('', $val['title'])?>" /> 
                                              </div>
                                              </div>
                                              <div class="col-md-6 mt-3">
                                              <div class="input-group" >
                                              <input type="hidden" name="award_hidden[][doc]" value="<?php echo set_value('', $val['doc'])?>" />
                                              <input class="form-control validate checkSize100KB1 uploadDoc1" name="award_upload[]" type="file">
                                               <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $val['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                               <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$val['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                               <small class="text-danger"></small>
                                              </div>
                                              </div>
                                              <div class="col-md-2 mt-3"><div class="input-group"><button type="button" name="remove" id="<?php echo $award_id; ?>" class="btn btn-danger btn_award_remove" value="<?php echo $award_id; ?>">X</button>
                                              </div>
                                              </div>
                                              </div>
                              <?php } } ?>  
                                     
                                </div> 
                            </div>
                            
                            <div class="form-group row">
                          		<label class="form-label"><?php echo lang('nes_employment_record'); ?> <em>*</em></label>
                          
                                <div class="table-responsive" id="div-employment">
                                    <table class="table table-bordered prosum-table">
                                        <thead>
                                            <tr>
                                                <th><?php echo lang('nes_organization'); ?></th> 
                                                <th><?php echo lang('nes_position_held'); ?></th> 
                                                <th><?php echo lang('nes_period_from'); ?></th>
                                                <th><?php echo lang('nes_period_to'); ?></th>
  
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><input type="text" name="organization" class="form-control validate" placeholder="" value="<?php echo set_value('organization', isset($record['organization']) ? $record['organization'] : '')?>"><span id="div-org"></span></td> 
                                                <td><input type="text" name="position" class="form-control validate" placeholder="" value="<?php echo set_value('position', isset($record['position']) ? $record['position'] : '')?>"><span id="div-pos"></span></td>
                                                <td><input type="text" id="employment_from" autocomplete="off" name="employment_from" class="form-control validate datepicker" placeholder="" value="<?php echo set_value('employment_from', isset($record['employment_from']) ? $record['employment_from'] : '')?>"><span id="div-from"></span></td>
                                                <td><input type="text" id="employment_to" autocomplete="off" name="employment_to" class="form-control validate datepicker" placeholder="" value="<?php echo set_value('employment_to', isset($record['employment_to']) ? $record['employment_to'] : '')?>"><span id="div-to"></span></td>
 
                                            </tr> 
                                        </tbody>
                                    </table>
                                    <span id="emp_err" class="text-danger"></span>
                                    <small  class="text-danger" style="font-size:13px;"></small>
                                </div>
                            </div>
                            
                            <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_previously_worked_with_nabcons'); ?> <em>*</em></label>
                                <div class="" id="div-prev-work">
                                    <select name="prev_work" id="prev_work" class="form-control requireds validate" onchange="prev_work_function(this.value)">
                                      <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                      <option value="yes" <?php echo  set_select('prev_work', 'yes'); ?> <?php if(isset($record['previous_work_doc']) && $record['previous_work_doc']): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_yes'); ?></option>
                                      <option value="no" <?php echo  set_select('prev_work', 'no'); ?> <?php if(array_key_exists('previous_work_doc',$record)&& $record['previous_work_doc']==NULL): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_no'); ?></option> 
                         			</select>
                                   
                                </div>
                            </div> 
                            
                           <div class="form-group col-md-6" id="prev_work_doc_div" <?php if(array_key_exists('previous_work_doc',$record)&& $record['previous_work_doc']==NULL){?> style="display:none;" <?php }?>>
                                <label class="form-label"><?php echo lang('nes_copy_relevant_certificate'); ?> <em>*</em></label>
                                <div class=""  id="div-prev-doc">
                                    	<input class="form-control validate checkSize100KB1 uploadDoc1" id="prev_work_doc" name="prev_work_doc" type="file">
                                    	<?php if($record && array_key_exists('previous_work_doc',$record) && $record['previous_work_doc'] != NULL){ ?>
                                                   	<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['previous_work_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
											        <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$record['previous_work_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
											 <?php } ?>
                                         <small class="text-danger"><?php echo form_error('prev_work_doc');?></small>
                                </div>
                                
                            </div>
                            
                           </div>
                           
                           <div class="table-responsive" id="div-project" <?php if(array_key_exists('previous_work_doc',$record)&& $record['previous_work_doc']==NULL){?> style="display:none;" <?php }?>>
                               <label class="form-label">Project Details <em></em></label>
                                     <!--<a href="javascript:void(0);"  class="btn btn-success"  name="add" id="addassignment" title="Add Assignment"><i class="fa fa fa-plus"></i> Add New </a>-->
                                  <table id="dynamic_lang_field" class="table table-bordered table-striped">
                                     <thead>
                                        <tr>
                                          <!--<th>No.</th>-->
                                          <th><?php echo lang('nes_name_of_assignments'); ?></th>
                                                <th><?php echo lang('nes_consultancy_fees'); ?></th>
                                                <th><?php echo lang('nes_survey_sample'); ?></th> 
                                                <th><?php echo 'Year of Assignment'; //lang('nes_year_start_end_date'); ?></th> 
                                                <th><?php echo lang('nes_survey_location'); ?></th> 
                                                <th style="display:none;"><?php echo 'If empanelled with Govt. organization?'; ?></th> 
                                           <th class="acctionwidth">Action</th>
                                        </tr>
                                     </thead>
                                     <tbody id="dynamic_field_assignment">
                                        <?php 
                                           $manpowet_details=$record['assignment'];
                    
                                           
                                           if(!empty($manpowet_details)){ 
                                             
                                           foreach ($manpowet_details as $key => $res_mnapower_details)  
                                            {   
                                              ?>
                                        <tr class="row_lang_<?php echo $res_mnapower_details['id']; ?> " >
                                           <!--<td><?php echo $key+1; ?></td>-->
                                           <td><?php
                                              echo isset($res_mnapower_details['assignment_name'])&&
                                              $res_mnapower_details['assignment_name']!=''?$res_mnapower_details['assignment_name']:''; ?></td>
                                           <td><?php
                                              echo isset($res_mnapower_details['consultancy_fees'])&&$res_mnapower_details['consultancy_fees']!=''?$res_mnapower_details['consultancy_fees']:''; ?></td>
                                           <td><?php
                                              echo isset($res_mnapower_details['survey_sample'])&&$res_mnapower_details['survey_sample']!=''? $res_mnapower_details['survey_sample'] :''; ?>
                                              </td>
                                          <td><?php
                                          echo isset($res_mnapower_details['assignment_year'])&&$res_mnapower_details['assignment_year']!=''? $res_mnapower_details['assignment_year'] :''; ?>
                                          </td>
                                          <td><?php
                                          echo isset($res_mnapower_details['survey_location'])&&$res_mnapower_details['survey_location']!=''? $res_mnapower_details['survey_location'] :''; ?>
                                          </td>
                                          <td style="display:none;">
                                              <?php
                                          echo isset($res_mnapower_details['empanelled'])&&$res_mnapower_details['empanelled']!=''? $res_mnapower_details['empanelled'] :''; 
                                          
                                          echo isset($res_mnapower_details['empanelled_desc'])&&$res_mnapower_details['empanelled_desc']!=''? ', '.$res_mnapower_details['empanelled_desc'] :''; 
                                          
                                          ?>
                                          </td>
                                              
                                              
                                           <td>
                                              <?php  if($key==0){ ?>
                                               <a href="javascript:void(0);"  class=""  name="add" id="addassignment" title="Add Assignment"><i class="fa fa fa-plus"></i></a> &nbsp;
                                              
                                              <?php }else{ 
                                              ?>
                                              <a href="javascript:void(0);" class="assignment_details" data-id="<?php echo $res_mnapower_details['id']; ?>"><i class="fa fa-trash-o" class="btn-danger"></i></a>
                                              <?php
                                              } ?>
                                           </td>
                                        </tr>
                                        <?php   }  }  ?>
                                        <?php  if(empty($manpowet_details)){ ?>
                                        <tr data-id='0'>
                                           <!--<td></td>-->
                                           <td>
                                              <input class="form-control  validate" type="text" name="assignment_name[]" id="assignment_name0" placeholder="" value=""> 
                                              <span class="text-danger" id="assignment_name_error0" ></span>
                                              <div class="text-danger"><?php echo form_error('assignment_name[]');?></div>
                                           </td>
                                           <td>
                                              <input onkeypress="return isNumberKey(event)" class="form-control  validate" type="text" name="consultancy_fees[]" id="consultancy_fees0" placeholder="" value=""> 
                                              <span class="text-danger" id="consultancy_fees_error0" ></span>
                                              <div class="text-danger"><?php echo form_error('consultancy_fees[]');?></div>
                                           </td>
                                           <td>
                                              <input class="form-control  validate" type="text" name="survey_sample[]" id="survey_sample0" placeholder="" value=""> 
                                              <span class="text-danger" id="survey_sample_error0" ></span>
                                              <div class="text-danger"><?php echo form_error('survey_sample[]');?></div>
                                           </td>
                                           <td>
                                              <input class="form-control  validate" type="text" name="assignment_year[]" id="assignment_year0" placeholder="" value=""> 
                                              <span class="text-danger" id="assignment_year_error0" ></span>
                                              <div class="text-danger"><?php echo form_error('assignment_year[]');?></div>
                                           </td>
                                          <td>
                                              <input class="form-control  validate" type="text" name="survey_location[]" id="survey_location0" placeholder="" value=""> 
                                              <span class="text-danger" id="survey_location_error0" ></span>
                                              <div class="text-danger"><?php echo form_error('survey_location[]');?></div>
                                           </td>
                                           
                                           <td style="display:none;">
                                              <select name="empanelled[]" id="empanelled0" class="form-control validate requireds" onchange="empanelled_fun(this.value,0);">
                                                  <option value="">-- <?php echo lang('nes_select'); ?> --</option> 
                                                      <option value="yes" >Yes</option>  
                                                      <option value="no" selected>No</option>  
                                                  </select>
                                                  <div class="text-danger"><?php echo form_error('empanelled[]');?></div>
                                                  <span class="text-danger" id="empanelled_error0" ></span>
                                                  <textarea disabled class="form-control validate " type="text" name="empanelled_desc[]" id="empanelled_desc0" placeholder="Description" ></textarea>
                                              <span class="text-danger" id="empanelled_desc_error0" ></span>
                                              <div class="text-danger"><?php echo form_error('empanelled_desc[]');?></div>
                                           </td>
                                          
                                           <td> <a href="javascript:void(0);"  class=""  name="add" id="addassignment" title="Add Assignment"><i class="fa fa fa-plus"></i></a> </td>
                                        </tr>
                                        <?php  } ?> 
                                     </tbody>
                                  </table>
                                </div> 
                                
                                <!--empanelled -->
                            <div class="form-group row">
                                <label class="form-label col-md-3"><?php echo 'Are you empaneled with Government Agency?'; ?> <em>*</em></label>
                                <div class="col-md-9" id="div-empanelled">
                                     <div class="form-row mt-3">
                                        <div class="col-md-6">
                                            <div class="input-group" >
                                                 <select name="empanelled_1" id="empanelled_1" class="form-control validate requireds" onchange="empanelled_fun(this.value);">
                                                  <option value="">-- <?php echo lang('nes_select'); ?> --</option> 
                                                      <option value="yes" <?php if($record && !empty($record['empanelled']) && $record['empanelled']=='yes') echo 'selected';?>>Yes</option>  
                                                      <option value="no" <?php if($record && !empty($record['empanelled']) && $record['empanelled']=='no') echo 'selected';?>>No</option>  
                                                  </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6" id="div-empanelled_desc">
                                            <div class="input-group newclassx" >
                                                  <textarea class="form-control validate " type="text" name="empanelled_desc_1" id="empanelled_desc_1" placeholder="Description" <?php if($record && !empty($record['empanelled']) && $record['empanelled']=='no') echo 'disabled';?>><?php if($record && !empty($record['empanelled_desc'])) echo $record['empanelled_desc'];?></textarea>
                                            </div>
                                            
                                        </div>
                                    </div> 
                                </div>
                            </div> 
                             
                             <div class="text-center mt-4 btn-grp"> 
                            	<button type="submit"  class="btn btn-primary next-step btn-sm form-submit" name="btn_submit" value="save_next" id="save-next-step3" ><?php echo 'Submit';//lang('nes_save_and_next'); ?>
                             	<button type="submit"  class="btn btn-success form-submit-draft" name="btn_submit" value="save_draft" id="draft-step3" ><?php echo lang('nes_save_and_draft'); ?></button>

                              <button type="submit"  class="btn btn-success form-preview" name="btn_preview" value="btn_preview" id="btn_preview" ><?php echo 'Preview'; ?></button>
                              
                              <button type="submit"  class="btn btn-warning form-validate" name="btn_submit" value="validate" id="validate-step3" ><?php echo lang('nes_validate'); ?></button>
                              <button type="button" class="btn btn-danger form_reset" name="btn_reset" value="btn_reset" onclick="clearForm(this.form);"><?php echo lang('nes_reset'); ?></button>
                                <button type="button" class="btn btn-warning" name="btn_prev" value="btn_prev" onclick="previous_step(2);"><?php echo 'Previous'; ?></button>
                            </div>

                        </div>
                    </div>

                   
                </div>
                </form>
            </div>
        
        <!-- End of member details tab --> 
    </div>
    <!--</form> -->
		</div>
    </div>
  </div> 

  <!---preview-->
<!-- /.modal -->
<div class="modal fade" id="modal-new">
    <div class="modal-dialog modal-lg" >
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Preview</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body" style="padding: 28px;">

      <div class="row" id="layoutPreview" style="font-family: 'arial';">
              
      </div>
          
          </div>
           <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
  <!-- /.modal -->
<!------>
  
 <script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>
  <script type="text/javascript">
   /*function empanelled_fun(val,id) {
    if(val == "no"){ 
    $('#empanelled_desc'+id).val('');  
      $('#empanelled_desc'+id).attr('disabled',true);  
    }else if(val == "yes"){ 
      $('#empanelled_desc'+id).attr('disabled',false);
    }
  }*/
  
   function empanelled_fun(val) {
    if(val == "no"){ 
    $('#empanelled_desc_1').val('');  
      $('#empanelled_desc_1').attr('disabled',true);
      //$('#empanelled_desc_1_err').html("");
      //$('#empanelled_desc_1').next(".text-danger").html("").hide();
      $('.newclassx').next(".text-danger").html("").hide();
      
    }else if(val == "yes"){ 
      $('#empanelled_desc_1').attr('disabled',false);
    }
  }
  
  
      $(document).ready(function() {
           $(".nav li.disabled a").click(function() {
             return false;
           });
});
 
  $(document).ready(function () {
        $('#multi_state').multiselect();
    });
    
    function statetype_fun(val)
    {
        if(val=='single')
        {
            $('#div-multi_state').hide();
            $('#div-single_state').show();
        }
        else if(val=='multiple')
        {
            $('#div-single_state').hide();
            $('#div-multi_state').show();
        }
        else
        {
            $('#div-single_state').hide();
            $('#div-multi_state').hide();
        }
    }
    
    //================
    

    $(document).ready(function(){     
      var j=100;  

        var k_array = 0;
      $('#financial_details_class').click(function(){  
           j++; 
          
            var element = !!document.getElementById("financial_year"+k_array); 
            if (element) 
            { 
                
                var finacial_detail=$("#financial_year"+k_array).val();
                var turn_over=$("#turn_over"+k_array).val();
                var net_worth=$("#net_worth"+k_array).val();
                var profit=$("#profit"+k_array).val();
    
              	if(finacial_detail=='' || turn_over=='' || net_worth==''  || profit=='' || finacial_detail==null || turn_over==null || net_worth==null  || profit==null)
          		{  
          			$('#financial_year_error'+k_array).next(".text-danger").html("Please select fianancial details").show();
          			$('#turn_over_error'+k_array).next(".text-danger").html("Please enter all fields related to turn over details").show();
          			$('#net_worth_error'+k_array).next(".text-danger").html("Please enter net worth details").show();
          			$('#profit_error'+k_array).next(".text-danger").html("Please enter profit details").show();
          		}
          		else
          		{
          		  
              		k_array++; 
              	    //$('#dynamic_financial_details').append('<tr  id="rowFianancial'+j+'" data-id="'+k_array+'" class="tbl-row"><td></td><td><input maxlength="20"  type="text" name="language[]" required id="language_'+k_array+'" class="form-control mytlang" placeholder="Language" /><span class="text-danger" id="language_error" ></span><div class="text-danger"><?php echo form_error('language[]');?></div></td><td><input type="checkbox" name="read[]"  id="read_'+k_array+'" class="read" placeholder="Read"  value="yes"  /><input type="checkbox" name="read_original[]"  id="read_second" checked class="read_original hideData" value="no"><span class="text-danger" id="read_error" ></span><div class="text-danger"><?php echo form_error('read[]');?></div></td><td><input type="checkbox" name="write[]"  id="write_'+k_array+'" class="write" placeholder="Write" value="yes"   /><input type="checkbox" name="write_original[]" checked class="write_original hideData" value="no" ><span class="text-danger" id="write_error" ></span><div class="text-danger"><?php echo form_error('write[]');?></div></td><td> <input type="checkbox" name="speak[]"  id="speak_'+k_array+'" class="speak" placeholder="Speak"  value="yes" /><input type="checkbox" checked name="speak_original[]" class="speak_original hideData" value="no" ><span class="text-danger" id="speak_error" ></span><div class="text-danger"><?php echo form_error('speak[]');?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button> </td></tr>');
              	     //$('#dynamic_financial_details').append('<tr  id="rowFianancial'+j+'" data-id="'+k_array+'" class="tbl-row"><td><select class="form-control requireds  validate" name="financial_year[]" id="financial_year'+k_array+'"><option value="">-- <?php echo lang('nes_select'); ?> --</option><?php foreach($year_list as $year): ?><option value="<?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?>" ><?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?></option><?php endforeach; ?></select><span class="text-danger" id="financial_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('financial_year[]');?></div></td><td><input class="form-control  validate" type="text" name="turn_over[]" id="turn_over'+k_array+'" placeholder="" value=""><span class="text-danger" id="turn_over_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('turn_over[]');?></div></td><td><input class="form-control  validate" type="text" name="net_worth[]" id="net_worth'+k_array+'" placeholder="" value=""><span class="text-danger" id="net_worth_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('net_worth[]');?></div></td><td><input class="form-control  validate" type="text" name="profit[]" id="profit'+k_array+'" placeholder="" value=""><span class="text-danger" id="profit_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('profit[]');?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button></td></tr>');
              	     $('#dynamic_financial_details').append('<tr id="rowFianancial'+j+'" data-id="'+k_array+'" class="tbl-row"><td><select class="form-control requireds  validate" name="financial_year[]" id="financial_year'+k_array+'"><option value="">-- <?php echo lang("nes_select"); ?> --</option><?php foreach($year_list as $year): if($year<date('Y')){?><option value="<?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?>" ><?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?></option><?php }?><?php endforeach; ?></select><span class="text-danger" id="financial_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("financial_year[]");?></div></td><td><input class="form-control  validate" onkeypress="return isNumberKey(event)" type="text" name="turn_over[]" id="turn_over'+k_array+'" placeholder="" value=""><span class="text-danger" id="turn_over_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("turn_over[]");?></div></td><td><input onkeypress="return isNumberKey(event)" class="form-control  validate" type="text" name="net_worth[]" id="net_worth'+k_array+'" placeholder="" value=""><span class="text-danger" id="net_worth_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("net_worth[]");?></div></td><td><input class="form-control  validate" onkeypress="return isNumberKey(event)" type="text" name="profit[]" id="profit'+k_array+'" placeholder="" value=""><span class="text-danger" id="profit_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("profit[]");?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button></td></tr>');
              	     
    
               }
         
            } 
            else 
            { 
               	k_array++; 
                //$('#dynamic_financial_details').append('<tr  id="rowFianancial'+j+'" data-id="'+k_array+'" class="tbl-row"><td><select class="form-control requireds  validate" name="financial_year[]" id="financial_year'+k_array+'"><option value="">-- <?php echo lang('nes_select'); ?> --</option><?php foreach($year_list as $year): ?><option value="<?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?>" ><?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?></option><?php endforeach; ?></select><span class="text-danger" id="financial_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('financial_year[]');?></div></td><td><input class="form-control  validate" type="text" name="turn_over[]" id="turn_over'+k_array+'" placeholder="" value=""><span class="text-danger" id="turn_over_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('turn_over[]');?></div></td><td><input class="form-control  validate" type="text" name="net_worth[]" id="net_worth'+k_array+'" placeholder="" value=""><span class="text-danger" id="net_worth_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('net_worth[]');?></div></td><td><input class="form-control  validate" type="text" name="profit[]" id="profit'+k_array+'" placeholder="" value=""><span class="text-danger" id="profit_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('profit[]');?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button></td></tr>');
        	     $('#dynamic_financial_details').append('<tr id="rowFianancial'+j+'" data-id="'+k_array+'" class="tbl-row"><td><select class="form-control requireds  validate" name="financial_year[]" id="financial_year'+k_array+'"><option value="">-- <?php echo lang("nes_select"); ?> --</option><?php foreach($year_list as $year): if($year<date('Y')){?><option value="<?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?>" ><?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?></option><?php }?><?php endforeach; ?></select><span class="text-danger" id="financial_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("financial_year[]");?></div></td><td><input onkeypress="return isNumberKey(event)" class="form-control  validate" type="text" name="turn_over[]" id="turn_over'+k_array+'" placeholder="" value=""><span class="text-danger" id="turn_over_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("turn_over[]");?></div></td><td><input onkeypress="return isNumberKey(event)" class="form-control  validate" type="text" name="net_worth[]" id="net_worth'+k_array+'" placeholder="" value=""><span class="text-danger" id="net_worth_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("net_worth[]");?></div></td><td><input onkeypress="return isNumberKey(event)" class="form-control  validate" type="text" name="profit[]" id="profit'+k_array+'" placeholder="" value=""><span class="text-danger" id="profit_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("profit[]");?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button></td></tr>');
              	     
            
            } 
            
        
            
     });
     
     $(document).on('click', '.btn_financial_remove_class', function(){  
         var button_id_lang = $(this).attr("id");
        swal({

                  title: "Are you sure ?",
                  text: "Do you realy want to remove this record?",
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
                        $('#rowFianancial'+button_id_lang+'').remove();  
                        $('#'+button_id_lang+'').remove();  
                    }
               });
         });


         /*Alreday existing delete */
      $(document).on('click', '.remove_financial_details', function(){  
          var button_id = $(this).attr("data-id"); 
          swal({

                  title: "Are you sure ?",
                  text: "Do you realy want to delete this record?",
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
                        var csrf_token = getCSRFToken();
                        
                            var base_url = $('#base').val();
                            var url='<?php echo base_url(); ?>nes_empanelment_type/remove_financials';
                            $.ajax({
                                url:url,
                                method:"POST",
                                data:{button_id:button_id,'<?php echo $this->security->get_csrf_token_name(); ?>':$('#finance_csrf_id').val()},
                                success:function(data)
                                {

                                    if(data == 'success')
                                    {

                                        $('.row_lang_'+button_id+'').remove();  
                                    }
                                    else
                                    {
                                        swal('Oops,something went wrong,please try again later');
                                    }
                                }
                           });  
                    }
               });
           
         
      });  
  
    });
    
    
</script>

<script>
$("#establish_date").blur(function(e){

    //var dt = $(this).val();
    
    /*//alert(dt);
    $('#dterr').html('');
    $('#dterr').next(".text-danger").html('').show();
    
    var today = new Date();
    var dd = String(today.getDate()).padStart(2, '0');
    var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
    var yyyy = today.getFullYear();
    
    today = yyyy + '-' + mm + '-' + dd;
    //alert(today+' >> '+dt)
    if(today <= dt)
    {
        //$('#dterr').html('Please select valid date.');
        $('#dterr').next(".text-danger").html('Please select valid date.').show();
        //$(this).val('');
    }
    		var tot_days=0;
    		dt = $("#establish_date").val();
    		dt = dt.split('-');
    		//alert(dt);
    		var date1 = new Date(dt[2]+'-'+dt[1]+'-'+dt[0]); 
            var date2 = new Date(); 

    		var Difference_In_Time = date2.getTime() - date1.getTime();   
    		//alert(date1.getTime());
            days = Difference_In_Time / (1000 * 3600 * 24); 
            tot_days = tot_days + days;
          
          var years = ((tot_days)/365).toFixed(2);
          $('#years_establishment').val(years);
          //$('#years_establishment').attr('readonly',true);
          $('#establish_date').focus();*/

});


var intervalId = window.setInterval(function(){
  		
	var tot_days=0;
	dt = $("#establish_date").val();
	if(dt!='')
	{
		//alert(dt);
	    $('#dterr').html('');
	    $('#dterr').next(".text-danger").html('').show();
	    
	    var today = new Date();
	    var dd = String(today.getDate()).padStart(2, '0');
	    var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
	    var yyyy = today.getFullYear();
	    
	    today = yyyy + '-' + mm + '-' + dd;
	    //alert(today+' >> '+dt)
	    if(today <= dt)
	    {
	        //$('#dterr').html('Please select valid date.');
	        //$('#dterr').next(".text-danger").html('Please select valid date.').show();
	        //$(this).val('');
	    }

	    //=====no of years
		dt = dt.split('-');
		//alert(dt);
		var date1 = new Date(dt[2]+'-'+dt[1]+'-'+dt[0]); 
	    var date2 = new Date(); 

		var Difference_In_Time = date2.getTime() - date1.getTime();   
		//alert(date1.getTime());
	    days = Difference_In_Time / (1000 * 3600 * 24); 
	    tot_days = tot_days + days;
	  
	  var years = ((tot_days)/365).toFixed(1);
	  $('#years_establishment').val(years);
	  $('#years_establishment').attr('readonly',true);
	}
        
}, 1000);

$("#employment_from").blur(function(e){
    var dt = $(this).val();
    //alert(dt);
    $('#emp_err').html('');
    $('#emp_err').next(".text-danger").html('').show();
    
    var today = new Date();
    var dd = String(today.getDate()).padStart(2, '0');
    var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
    var yyyy = today.getFullYear();
    
    today = yyyy + '-' + mm + '-' + dd;
    
    if(today <= dt)
    {
        //$('#dterr').html('Please select valid date.');
        $('#emp_err').next(".text-danger").html('Please select valid date.').show();
        $(this).val('');
    }
});

$("#employment_to").blur(function(e){
    var dt = $(this).val();
    //alert(dt);
    $('#emp_err').html('');
    $('#emp_err').next(".text-danger").html('').show();
    
    var today = new Date();
    var dd = String(today.getDate()).padStart(2, '0');
    var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
    var yyyy = today.getFullYear();
    
    today = yyyy + '-' + mm + '-' + dd;
    
    if(today <= dt)
    {
        //$('#dterr').html('Please select valid date.');
        $('#emp_err').next(".text-danger").html('Please select valid date.').show();
        $(this).val('');
    }
    if($('#employment_from').val()>=dt)
    {
       //$('#dterr').html('Please select valid date.');
        $('#emp_err').next(".text-danger").html('To date must be greator than from date.').show();
        $(this).val(''); 
    }
});


$(".datepicker").keypress(function(e){
         e.preventDefault();
});
    
function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
} 
function isNumberKey(evt)
       {
          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if (charCode != 46 && charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
       }
  
$('#pan_card_no').blur(function(){
    var pan = $(this).val();
    
    var zipRegexPan =  /^[a-zA-Z]{5}\d{4}[a-zA-Z]{1}$/;

    if (zipRegexPan.test(pan))
    { 
        //alert('success'); 
        $('#pan_err').html('');
        $('#pan_err').next(".text-danger").html("").show();
    }
    else
    { 
        //alert('wrong pan number'); 
        //$('#pan_err').html('Please enter valid pan number');
        $('#pan_err').next(".text-danger").html('Please enter valid pan number').show();
        //$(this).val('');
    }
});

$('#bank_account_no').blur(function(){
    var account_no = $(this).val();
    if(account_no.length!=15)
    {
        //$('#bank_account_no_err').html('Please enter valid 12 digit account no');
        $('#bank_account_no_err').next(".text-danger").html('Please enter valid 15 alphanumeric account no').show();
       // $(this).val('');
    }
    else
    {
        $('#bank_account_no_err').html('');
        $('#bank_account_no_err').next(".text-danger").html('').show();
    }
});

$('#ifsc_code').blur(function(){
    var ifsc_code = $(this).val();
    var reg = /[A-Z|a-z]{4}[0][a-zA-Z0-9]{6}$/;    
    if (ifsc_code.match(reg)) {    
        $('#ifsc_code_err').html('');  
        $('#ifsc_code_err').next(".text-danger").html('').show();
    }    
    else {    
         $('#ifsc_code_err').next(".text-danger").html('Please enter valid IFSC Code').show();
    }   
    
});

$('#pincode').blur(function(){
  var pin_code = $(this).val();
  var reg = /^\d{6}$/;
  if(pin_code.match(reg)) {
    $('#pincode_err').html('');  
    $('#pincode_err').next(".text-danger").html('').show();
  }
  else {
     $('#pincode_err').next(".text-danger").html('Please enter valid PIN Code').show();
  }
});

$('#corr_pincode').blur(function(){
  var pin_code = $(this).val();
  var reg = /^\d{6}$/;
  if(pin_code.match(reg)) {
    $('#corr_pincode_err').html('');  
    $('#corr_pincode_err').next(".text-danger").html('').show();
  }
  else {
     $('#corr_pincode_err').next(".text-danger").html('Please enter valid PIN Code').show();
  }
});

function checksum(g){
    let a=65,b=55,c=36;
    var d =  Array['from'](g).reduce((i,j,k,g)=>{ 
    p=(p=(j.charCodeAt(0)<a?parseInt(j):j.charCodeAt(0)-b)*(k%2+1))>c?1+(p-c):p;
    return k<14?i+p:j==((c=(c-(i%c)))<10?c:String.fromCharCode(c+b));
    },0); 
    if(d==true){ $('#gst_err').html(''); $('#gst_err').next(".text-danger").html('').show();  }else{
        //$('#gst_err').html('Please enter valid GST number');
        $('#gst_err').next(".text-danger").html('Please enter valid GST number').show();
        //$('#gst_no').val('');
        
    }
}

$('.checkSize100KB1').bind('change', function() {
         //this.files[0].size gets the size of your file.
          var file_size = this.files[0].size;
          if(file_size>2097152 ) {

             $(this).nextAll(".text-danger").html("File size should be less than 2MB").show();
            $(this).val('');
            return false;
          } 
           $(this).nextAll(".text-danger").html("").show();
          return true;
        
    });

    $('.uploadDoc1').change(function () {
        var ext = this.value.match(/\.(.+)$/)[1];
        switch (ext) {
            case 'jpg':
            case 'jpeg':
            case 'png':
            case 'pdf':
            case 'doc':
                $(this).attr('disabled', false);
                break;
            default:
                
                $(this).nextAll(".text-danger").html("Please upload jpg/jpeg/png/pdf/doc").show();
                this.value = '';
        }
    });
    
    function prev_work_function(val)
    {
        if(val=='yes')
        {
            $('#prev_work_doc_div').show();
            $('#div-project').show();
        }
        else
        {
            $('#prev_work_doc_div').hide();
            $('#div-project').hide();
        }
    }
    
    function getCSRFToken() {
        
        $.ajax({
                      url: ""+site_path+"nes_empanelment_type/getCSRFToken",
                      type: 'GET',
                      dataType: 'text',
                      async:false,
                      success: function (response) {
                          
                          var res = response.split('***');
                         // alert('>>'+res[1]);
                          if(res[1]!='1') location.reload();
                          
                          $('#general_csrf_id').val(res[0]);
                          $('#finance_csrf_id').val(res[0]);
                          $('#manpower_csrf_id').val(res[0]);
                         
                      }
                      
        });

    }
    
    
    function optionDisabled(val)
      {
        //alert(val);
        getCSRFToken();
       $.ajax({
                 url: "<?php echo base_url('nes_empanelment_type/getSectors'); ?>",
                 type: 'POST',
                 dataType: "text",
                 async:false,
                 data: { 'val':val,'<?php echo $this->security->get_csrf_token_name(); ?>':$('#finance_csrf_id').val() },
                 success: function (response) {
                  //alert(response);
                   $('#div-sector').html(response);
                   
                  
       	 			$(function (){
       	 			$('#sector').multiselect({
            			  nonSelectedText: 'Select',
            			  enableFiltering: true,
            			  enableCaseInsensitiveFiltering: true,
            			  buttonWidth:'400px'
            			 });
       	 			});	 
                   
                   
             }
       });
      }
      
     
 
     function IsAlphaNumeric(e) {
         var specialKeys = new Array();
         specialKeys.push(8);  //Backspace
         specialKeys.push(9);  //Tab
         specialKeys.push(46); //Delete
         specialKeys.push(36); //Home
         specialKeys.push(35); //End
         specialKeys.push(37); //Left
         specialKeys.push(39); //Right
         specialKeys.push(32); //space
         
         
         var keyCode = e.keyCode == 0 ? e.charCode : e.keyCode;
         var ret = ((keyCode >= 48 && keyCode <= 57) || (keyCode >= 65 && keyCode <= 90) || (keyCode >= 97 && keyCode <= 122) || (specialKeys.indexOf(e.keyCode) != -1 && e.charCode != e.keyCode));
         //document.getElementById("error").style.display = ret ? "none" : "inline";
         return ret;
     }
</script>
