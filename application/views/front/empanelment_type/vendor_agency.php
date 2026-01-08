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
                <li><?php echo lang('nes_empanelment_vendor_agency'); ?></li>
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
            <h2 class="column-title title-small"><?php echo lang('nes_vendor_agency'); ?><a href="<?php echo base_url().'nes_empanelment/nes_logout' ?>" class="btn btn-primary btn-sm float-right"><?php echo lang('nes_logout'); ?></a></h2>
            <div id="alert-message" ></div> 
        </div>
      </div>
    </div>
    
    <div class="signup-step-container project_details pt-0">
      <div class="wizard"> 

          <form role="form" id="vendor-agency-form" name="vendor-agency-form" method="post" enctype="multipart/form-data">
              <input type="hidden" id="<?php echo $this->security->get_csrf_token_name(); ?>" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
              <div class="tab-content" id="main_form">
                  <div class="tab-pane active" role="tabpanel" id="activity-chart">
                      <div class="container-fluid">
                          <div class="">
                              <div class="col-md-12 termtabbox">
                                <!--<h4 class="project-title">Project activity Chart</h4>-->
                                <small style="color:#dc3545">Please Note : Upload jpg/jpeg/png/pdf/doc with size upto 2MB</small>
                                
                                <div class="row">
                                  <div class="form-group col-md-6">
                                      <label class="form-label"><?php echo 'Name of the Agency';//lang('nes_name_individual_company'); ?> <em>*</em></label>
                                      <div class=""  id="div-name">
                                          	<input class="form-control validate" type="text" name="name" placeholder="" value="<?php echo set_value('name', isset($record['name']) ? $record['name'] : '')?>" readonly="readonly"> 
                                 			 
                                      </div>
                                  </div>
                                  
                                  <div class="form-group col-md-6">
                                      <label class="form-label"><?php echo lang('nes_nature_of_organization'); ?> <em>*</em></label>
                                      <div class="">
                                           <div class="form-row">
                                              <div class="col-md-6">
                                                  <div class="input-group" id="div-nature">
                                                      	<input class="form-control validate" type="text" name="nature" id="nature_of_organization" placeholder="<?php echo lang('nes_nature_placeholder'); ?>" value="<?php echo set_value('nature', isset($record['nature_of_organization']) ? $record['nature_of_organization'] : '')?>">
                                                        <small id="nature_of_organization_err" style="color:#dc3545" style="font-size:13px;"><p></p></small>
                                                        <small  class="text-danger" style="font-size:13px;"><p></p></small>
                                     					 
                                                  </div>
                                              </div>
                                              <div class="col-md-6">
                                                  <div class="input-group" id="div-nature-upload">
                                                      	<input class="form-control validate checkSize100KB1 uploadDoc1" id="nature_upload" name="nature_upload" type="file">
                                                         <?php if($record && array_key_exists('registration_doc',$record) && $record['registration_doc'] != NULL){ ?>
                                                         	<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $record['registration_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
														    <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'vendor_agency___'.$record['registration_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
														 <?php } ?>
                                                         <small class="text-danger"></small>
                                     					 
                                                  </div>
                                                  
                                              </div>
                                          </div> 
                                      </div>
                                  </div> 
                                </div>
                                
                                <div class="row">
                                  <div class="form-group col-md-6">
                                      <label class="form-label"><?php echo lang('nes_email_id'); ?> <em>*</em></label>
                                      <div class="" id="div-email">
                                          	<input class="form-control validate" type="text" name="email" placeholder="" value="<?php echo set_value('email', isset($record['email']) ? $record['email'] : '')?>" readonly="readonly"> 
                                 			 
                                      </div>
                                  </div>
                                  
                                  <div class="form-group col-md-6">
                                      <label class="form-label"><?php echo 'Mobile number'; ?> <em>*</em></label>
                                      <div class="" id="div-contact">
                                          	<input class="form-control validate"  minlength='10' maxlength='10' type="text" name="contact" placeholder="" value="<?php echo set_value('contact', isset($record['phone']) ? $record['phone'] : '')?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" pattern="[0-9]+"> 
                                 			 
                                      </div>
                                  </div>
                                </div>
                            <!---->    
                            <div class="row"> 
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_pricontact_details'); ?> <em>*</em></label>
                                <div class="">
                                     <div class="form-row">
                                         <div class="col-md-3">
                                            <div class="input-group" id="div-pricontactname">
                                                	<input class="form-control validate" type="text" name="pricontactname" placeholder="Name" value="<?php echo set_value('pricontactname', isset($record['pricontactname']) ? $record['pricontactname'] : '')?>"> 
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="input-group" id="div-pricontactemail">
                                                	<input class="form-control validate" type="text" name="pricontactemail" placeholder="Email" value="<?php echo set_value('pricontactemail', isset($record['pricontactemail']) ? $record['pricontactemail'] : '')?>"> 
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="input-group" id="div-pridesination">
                                                	<input class="form-control validate" type="text" name="pridesination" placeholder="Designation" value="<?php echo set_value('pridesination', isset($record['pridesination']) ? $record['pridesination'] : '')?>"> 
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="input-group" id="div-pricontactno">
                                                	<input class="form-control validate" type="text" minlength="10" maxlength="10" onkeypress="return isNumber(event)" name="pricontactno" placeholder="Mobile" value="<?php echo set_value('contact', isset($record['pricontactno']) ? $record['pricontactno'] : '')?>"> 
                                            </div>
                                        </div>
                                    </div> 
                                </div>
                            </div> 
                            
                            
                            <div class="form-group col-md-6">
                                <label class="form-label"><?php echo lang('nes_seccontact_details'); ?> <em>*</em></label>
                                <div class="">
                                     <div class="form-row">
                                         <div class="col-md-3">
                                            <div class="input-group" id="div-seccontactname">
                                                	<input class="form-control validate" type="text" name="seccontactname" placeholder="Name" value="<?php echo set_value('seccontactname', isset($record['seccontactname']) ? $record['seccontactname'] : '')?>"> 
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="input-group" id="div-seccontactemail">
                                                	<input class="form-control validate" type="text" name="seccontactemail" placeholder="Email" value="<?php echo set_value('seccontactemail', isset($record['seccontactemail']) ? $record['seccontactemail'] : '')?>"> 
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="input-group" id="div-secdesignation">
                                                	<input class="form-control validate" type="text" name="secdesignation" placeholder="Designation" value="<?php echo set_value('secdesignation', isset($record['secdesignation']) ? $record['secdesignation'] : '')?>"> 
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="input-group" id="div-seccontact">
                                                	<input class="form-control validate" type="text" minlength="10" maxlength="10" onkeypress="return isNumber(event)" name="seccontact" placeholder="Mobile" value="<?php echo set_value('seccontact', isset($record['seccontact']) ? $record['seccontact'] : '')?>"> 
                                            </div>
                                        </div>
                                    </div> 
                                </div>
                            </div> 
                            </div>
                            <!---->
                                
                                <div class="row">
                                  <div class="form-group col-md-6">
                                      <label class="form-label"><?php echo 'Register Address'; ?> <em>*</em></label>
                                      <div class="" id="div-address">
                                          	<input class="form-control validate" type="text" name="address" placeholder="" id="address" value="<?php echo set_value('address', isset($record['address']) ? $record['address'] : '')?>"> 
                                 			 
                                      </div>
                                  </div>

                                  <div class="form-group col-md-6">
                                      <label class="form-label"><?php echo 'State'; ?> <em>*</em></label>
                                      <div class="" id="div-state">
                                           <div class="form-row">
                                              <div class="col-md-6">
                                                  <div class="input-group" >
                                                       <select name="state" id="state" class="form-control validate requireds">
                                                        <option value="">-- <?php echo lang('nes_select'); ?> --</option> 
                                                            <?php foreach($states as $state): ?>
                                                            <option value="<?php echo $state['name']; ?>" <?php echo set_select('state', $state['name']); ?> <?php if(isset($record['state']) && $record['state'] == $state['name'] ): ?> selected="selected" <?php endif; ?>><?php echo $state['name']; ?></option>
                                                            <?php endforeach; ?>  
                                                        </select>
                                                  </div>
                                              </div>
                                              <div class="col-md-6" id="div-pincode">
                                                  <div class="input-group" >
                                                        <input class="form-control validate" type="text" name="pincode" id="pincode" placeholder="Enter Pincode" value="<?php echo set_value('pincode', isset($record['pincode']) ? $record['pincode'] : '')?>"> 
                                                        <small id="pincode_err" style="color:#dc3545" style="font-size:13px;"><p></p></small>
                                                        <small  class="text-danger" style="font-size:13px;"><p></p></small>
                                                  </div>
                                              </div>
                                          </div> 
                                      </div>
                                  </div>
                                </div>

                                  <div class="form-group">
                                      <div class="" id="div-address">
                                          <?php
                                    	 $chekflag = '';
                                    	 if(isset($record) && isset($record['address']) && $record['address']==$record['corraddress'] && $record['state']==$record['corr_state'] &&  $record['pincode']==$record['corr_pincode'])
                                    	 {
                                    	     $chekflag = 'checked';
                                    	 }
                                    	 ?>
                                            <input type="checkbox" name="" id="checkid" onclick="copyAddress();" <?php echo $chekflag; ?>> Correspondence Address Same as Register Address
                                      </div>
                                  </div>

                                  <div class="row">
                                  <div class="form-group col-md-6">
                                      <label class="form-label"><?php echo 'Correspondence Address';//lang('nes_address'); ?> <em>*</em></label>
                                      <div class="" id="div-corraddress">
                                            <input class="form-control validate" type="text" name="corraddress" id="corraddress" placeholder="" value="<?php echo set_value('address', isset($record['corraddress']) ? $record['corraddress'] : '')?>"> 
                                       
                                      </div>
                                  </div>
                                
                                  <div class="form-group col-md-6">
                                      <label class="form-label"><?php echo 'State'; ?> <em>*</em></label>
                                      <div class="" id="div-corr_state">
                                           <div class="form-row">
                                              <div class="col-md-6">
                                                  <div class="input-group" >
                                                       <select name="corr_state" id="corr_state" class="form-control validate requireds">
                                                        <option value="">-- <?php echo lang('nes_select'); ?> --</option> 
                                                            <?php foreach($states as $state): ?>
                                                            <option value="<?php echo $state['name']; ?>" <?php echo set_select('state', $state['name']); ?> <?php if(isset($record['corr_state']) && $record['corr_state'] == $state['name'] ): ?> selected="selected" <?php endif; ?>><?php echo $state['name']; ?></option>
                                                            <?php endforeach; ?>  
                                                        </select>
                                                  </div>
                                              </div>
                                              <div class="col-md-6" id="div-corr_pincode">
                                                  <div class="input-group" >
                                                        <input class="form-control validate" type="text" name="corr_pincode" id="corr_pincode" placeholder="Enter Pincode" value="<?php echo set_value('pincode', isset($record['corr_pincode']) ? $record['corr_pincode'] : '')?>">
                                                        <small id="corr_pincode_err" style="color:#dc3545" style="font-size:13px;"><p></p></small>
                                                        <small  class="text-danger" style="font-size:13px;"><p></p></small>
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
                                                     	<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $record['pan_card_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
													    <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'vendor_agency___'.$record['pan_card_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
													<?php } ?>
                                                      <small class="text-danger"></small>
                                     					      
                                                  </div>
                                                   
                                              </div>
                                          </div> 
                                      </div>
                                  </div> 
                                  
                                  <!--<div class="form-group row">
                                      <label class="form-label col-md-2"><?php echo lang('nes_aadhar_card_no'); ?> <em>*</em></label>
                                      <div class="col-md-10">
                                           <div class="form-row float-left">
                                              <div class="col-md-6">
                                                  <div class="input-group" id="div-aadhar-card-no">
                                                      	<input class="form-control validate" type="text" name="aadhar_card_no" placeholder="" value="<?php echo set_value('aadhar_card_no', isset($record['aadhar_card_no']) ? $record['aadhar_card_no'] : '')?>"> 
                                     					 
                                                  </div>
                                              </div>
                                              <div class="col-md-6">
                                                  <div class="input-group" id="div-aadhar-card-upload">
                                                      	<input class="form-control validate" id="aadhar_card_upload" name="aadhar_card_upload" type="file">
                                                        <?php if($record && array_key_exists('aadhar_card_doc',$record) && $record['aadhar_card_doc'] != NULL){ ?>
                                                         	<a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $record['aadhar_card_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a>
														 <?php } ?> 
                                                         
                                                  </div>
                                              </div>
                                          </div> 
                                      </div>
                                  </div> -->      
                                  
                                  <div class="form-group col-md-6">
                                      <label class="form-label"><?php echo lang('nes_gst_registered'); ?> <em>*</em></label>
                                      <div class="">
                                      	<select name="gst" id="gst" class="form-control validate requireds">
                                            <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                            <option value="yes" <?php echo  set_select('gst', 'yes'); ?> <?php if(isset($record['gst_no']) && $record['gst_no']): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_yes'); ?></option>
                                            <option value="no" <?php echo  set_select('gst', 'no'); ?> <?php if(array_key_exists('gst_no',$record) && $record['gst_no'] == NULL): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_no'); ?></option> 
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
                                                         	<?php /*?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $record['gst_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
														    <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'vendor_agency___'.$record['gst_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
														 <?php } ?>
                                     					  <small class="text-danger"></small>                                                        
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
                                      	<select name="msme" id="msme" class="form-control validate requireds">
                                            <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                            <option value="yes" <?php echo  set_select('msme', 'yes'); ?> <?php if(isset($record['msme_no']) && $record['msme_no']): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_yes'); ?></option>
                                            <option value="no" <?php echo  set_select('msme', 'no'); ?> <?php if(array_key_exists('msme_no',$record) && $record['msme_no'] == NULL): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_no'); ?></option> 
                                        </select>
                                        <div id="div-msme"></div>
                                          
                                           <div class="form-row mt-3">
                                              <div class="col-md-6">
                                                  <div class="input-group" id="div-msme-no">
                                                      	<input class="form-control validate" type="text" name="msme_no" id="msme_no" placeholder="<?php echo lang('nes_msme_no'); ?>" value="<?php echo set_value('msme_no', isset($record['msme_no']) ? $record['msme_no'] : '')?>"> 
                                     					 
                                                  </div>
                                              </div>
                                              <div class="col-md-6">
                                                  <div class="input-group" id="div-msme-upload">
                                                      	<input class="form-control validate checkSize100KB1 uploadDoc1" id="msme_upload" name="msme_upload" type="file">
                                                      	<?php if($record && array_key_exists('msme_doc',$record) && $record['msme_doc'] != NULL){ ?>
                                                         	<?php /*?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $record['msme_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
														    <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'vendor_agency___'.$record['msme_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
														 <?php } ?> 
                                                      	<small class="text-danger"></small>
                                     					                                                          
                                                  </div>
                                                  
                                              </div>
                                          </div> 
                                      </div>
                                  </div> 
                                  
                                  <div class="form-group col-md-6">
                                      <label class="form-label"><?php echo lang('nes_startup_india'); ?> <em>*</em></label>
                                      <div class="">
                                      	<select name="dipa" id="dipa" class="form-control validate requireds">
                                            <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                            <option value="yes" <?php echo  set_select('dipa', 'yes'); ?> <?php if(isset($record['dipa_no']) && $record['dipa_no']): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_yes'); ?></option>
                                            <option value="no" <?php echo  set_select('dipa', 'no'); ?> <?php if(array_key_exists('dipa_no',$record) && $record['dipa_no'] == NULL): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_no'); ?></option> 
                                        </select>
                                        <div id="div-dipa"></div>
                                          
                                           <div class="form-row mt-3">
                                              <div class="col-md-6">
                                                  <div class="input-group" id="div-dipa-no">
                                                      	<input class="form-control validate" type="text" name="dipa_no" id="dipa_no" placeholder="<?php echo lang('nes_dipa_no'); ?>" value="<?php echo set_value('dipa_no', isset($record['dipa_no']) ? $record['dipa_no'] : '')?>">  
                                                  </div>
                                              </div>
                                              <div class="col-md-6">
                                                  <div class="input-group" id="div-dipa-upload">
                                                      	<input class="form-control validate checkSize100KB1 uploadDoc1" id="dipa_upload" name="dipa_upload" type="file">
                                                      	<?php if($record && array_key_exists('dipa_doc',$record) && $record['dipa_doc'] != NULL){ ?>
                                                         	<?php /*?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $record['dipa_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
														    <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'vendor_agency___'.$record['dipa_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
														 <?php } ?>
                                                      	<small class="text-danger"></small>
                                     					                                                          
                                                  </div>
                                                  
                                              </div>
                                          </div> 
                                      </div>
                                  </div>
                                </div>
                                
                                <div class="">  
                                  <div class="">
                                    <label class="form-label"><?php echo lang('nes_hsn_or_sac'); ?> <em>*</em></label>
                                  </div>
                                      <div class="row" id="dynamic_hsn_sac">
                                        <div class="form-group col-md-6">
                                      	<select name="hsn_sac" id="hsn_sac" class="form-control validate requireds">
                                            <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                            <option value="yes" <?php echo  set_select('hsn_sac', 'yes'); ?> <?php if(isset($record['hsn_sac']) && !empty($record['hsn_sac'])): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_yes'); ?></option>
                                            <option value="no" <?php echo  set_select('hsn_sac', 'no'); ?> <?php if(array_key_exists('hsn_sac',$record) && empty($record['hsn_sac'])): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_no'); ?></option> 
                                        </select>
                                        <div id="div-hsn-sac"></div>
                                      </div>
                                        
                                      <div class="form-group col-md-6">
                                      	<div class="form-row">
                                              <div class="col-md-4">
                                                  <div class="input-group" >
                                                      	<input type="text" name="hsn_sac_title[][title]" placeholder="" class="form-control validate hsn_sac-title-list clear-hsn" value="<?php echo set_value('', (isset($record['hsn_sac']) && !empty($record['hsn_sac'])) ? $record['hsn_sac'][0]['title'] : '')?>" /> 
                                                  </div>
                                              </div>
                                              <div class="col-md-6">
                                                  <div class="input-group" >
                                                      	<input class="form-control validate clear-hsn checkSize100KB1 uploadDoc1" name="hsn_sac_upload[]" type="file">
                                                        <?php if($record && array_key_exists('hsn_sac',$record) && !empty($record['hsn_sac'])){ ?>
                                                         	<?php /*?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $record['hsn_sac'][0]['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
														    <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'vendor_agency___'.$record['hsn_sac'][0]['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
														 <?php } ?>
                                                        <small class="text-danger"></small>
                                                  </div>
                                                    
                                              </div>
                                              <div class="col-md-2">
                                                  <div class="input-group">
                                                  	<input type="hidden" name="hsn_sac_hidden[][doc]" value="<?php echo set_value('', (isset($record['hsn_sac']) && !empty($record['hsn_sac'])) ? $record['hsn_sac'][0]['doc'] : '')?>" /> 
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
                                                    	<input type="text" name="hsn_sac_title[][title]" placeholder="" class="form-control validate hsn_sac-title-list clear-hsn" value="<?php echo set_value('', $val['title'])?>" /> 
                                                    </div>
                                                 </div>
                                                <div class="col-md-6 mt-3"><div class="input-group" >
                                                		<input type="hidden" name="hsn_sac_hidden[][doc]" value="<?php echo set_value('', $val['doc'])?>" />
                                                		<input class="form-control validate clear-hsn checkSize100KB1 uploadDoc1" name="hsn_sac_upload[]" type="file" >
                                                        <?php /*?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $val['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                        <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'vendor_agency___'.$val['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                        <small class="text-danger"></small>
                                                </div>
                                                 
                                                </div>
                                                <div class="col-md-2 mt-3">
                                                <div class="input-group">
                                                <button type="button" name="remove" id="<?php echo $hsn_sac_id; ?>" class="btn btn-danger btn_hs_remove" value="<?php echo $hsn_sac_id; ?>">X</button>
                                                </div>
                                                </div>
                                            </div>
                                    <?php } } ?>
                                           
                                      </div> 
                                  </div> 
                                </div>
                                
                                <div class="row">
                                  <div class="col-md-12">
                                      <label class="form-label"><?php echo lang('nes_bank_account_detail'); ?> <em>*</em></label>
                                    </div>
                                      <div class="form-group col-md-6">  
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
                                                    <input class="form-control validate" type="text" name="ifsc_code" id="ifsc_code" placeholder="<?php echo lang('nes_ifsc_code'); ?>" value="<?php echo set_value('ifsc_code', isset($record['ifsc_code']) ? $record['ifsc_code'] : '')?>"> 
                                                     <small id="ifsc_code_err" style="color:#dc3545" style="font-size:13px;"><p></p></small>   
                                                     <small  class="text-danger" style="font-size:13px;"><p></p></small>
                                              </div>
                                          </div>
                                          </div>
                                          </div>
                                          <div class="col-md-6 form-group ">
                                              <div class="input-group" id="div-bank-upload">
                                                <input class="form-control validate checkSize100KB1 uploadDoc1" id="bank_upload" name="bank_upload" type="file">
                                                 <?php if($record && array_key_exists('bank_doc',$record) && $record['bank_doc'] != NULL){ ?>
                                                  <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['bank_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                  <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'vendor_agency___'.$record['bank_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                            <?php } ?>
                                                 <small class="text-danger"></small>                                       
                                              </div>
                                                         
                                          </div>

                                          <div class="col-md-6 form-group " style="display:none;">
                                            <div class="input-group" id="div-bank">
                                              <select name="bank_account" id="bank_account" class="form-control validate requireds">
                                                  <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                                  <option value="yes" selected <?php echo  set_select('bank_account', 'yes'); ?> <?php if(isset($record['bank_account_no']) && $record['bank_account_no']): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_yes'); ?></option>
                                                  <option value="no" <?php echo  set_select('bank_account', 'no'); ?> <?php if(array_key_exists('bank_account_no',$record)  && $record['bank_account_no']==NULL): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_no'); ?></option> 
                                              </select>                                                   
                                                    
                                            </div>
                                        </div>
                                          
                                  
                                </div>
                                 
                                <div class="row"> 
                                    <div class="col-md-6 form-group">
                                        <label class="form-label"><?php echo lang('nes_sector_empanel_for'); ?> <em>*</em></label>
                                        <div class=""  id="div-coresector">
                                            <select name="coresector" id="coresector" class="form-control requireds validate" onchange="optionDisabled(this.value)">
                                              <option value="">-- <?php echo lang('nes_select'); ?> --</option> 
                                              <?php foreach($sectors as $sector): ?>
                                              <option value="<?php echo $sector['id']; ?>" <?php echo set_select('coresector', $sector['id']); ?> <?php if(isset($record['coresector']) && $record['coresector'] == $sector['id']): ?> selected="selected" <?php endif; ?>><?php echo $sector['title']; ?></option>
                                              <?php endforeach; ?>  
                                             
                                          </select>
                                            
                                        </div>
                                    </div>
                                
                                
                                   <div class="form-group col-md-6">
                                      <label class="form-label"><?php echo 'Sector of Services'; ?> <em>*</em></label>
                                      <div class=""  id="div-sector">
                                          <select name="sector[]" id="sector" class="form-control requireds validate" multiple="multiple">
                                            
                                            <?php foreach($sectors as $sector): ?>
                                            <?php if((isset($record['coresector']) && $record['coresector'] != $sector['id']) or !isset($record['coresector'])){ ?> 
                                            <option value="<?php echo $sector['id']; ?>" <?php echo set_select('sector[]', $sector['id']); ?> <?php if(isset($record['sector']) && in_array($sector['id'],$record['sector'])): ?> selected="selected" <?php endif; ?>><?php echo $sector['title']; ?></option>
                                            <?php }?>
                                            <?php endforeach; ?> 
                                            
                                        </select>
                                          
                                      </div>
                                  </div> 
                                  </div>

                                  <div class="form-group">
                                      <label class="form-label"><?php echo lang('nes_past_experience'); ?> <em>*</em></label>
                                      <div class="">

                                          <table class="table table-bordered table-striped" id="dynamic_exp">
                                            <tr>
                                              <th>Org Name*</th>
                                              <th>Designation*</th>
                                              <th>From Date*</td>
                                              <th>To Date*</th>
                                              <th>Upload*</th>
                                              <th>Action</th>
                                            </tr>

                                            <tr>
                                              <td>
                                                <input type="text" name="experience_title[][title]" placeholder="Org Name" class="form-control validate experience-title-list form-block" value="<?php echo set_value('', (isset($record['past_experience']) && !empty($record['past_experience'])) ? $record['past_experience'][0]['title'] : '')?>"  /> 
                                              </td>
                                              <td>
                                                   <input type="text" name="designation[][title]" placeholder="Designation" class="form-control validate experience-title-list form-block" value="<?php echo set_value('', (isset($record['past_experience']) && !empty($record['past_experience'])) ? $record['past_experience'][0]['designation'] : '')?>" />
                                              </td>
                                              <td>
                                                <input type="date" onchange="getTotalExp()" id="from_date0" name="from_date[][title]" placeholder="From Date" class="form-control validate experience-title-list form-block" value="<?php echo set_value('', (isset($record['past_experience']) && !empty($record['past_experience'])) ? $record['past_experience'][0]['from_date'] : '')?>" />
                                              </td>
                                              <td>
                                                <input type="date" onchange="getTotalExp()" id="to_date0" name="to_date[][title]" placeholder="To Date" class="form-control validate experience-title-list form-block" value="<?php echo set_value('', (isset($record['past_experience']) && !empty($record['past_experience'])) ? $record['past_experience'][0]['to_date'] : '')?>" />
                                              </td>
                                              <td>
                                                <input type="hidden" name="experience_hidden[][doc]" value="<?php echo set_value('', (isset($record['past_experience']) && !empty($record['past_experience'])) ? $record['past_experience'][0]['doc'] : '')?>"/>
                                                  <input class="form-control checkSize100KB1 uploadDoc1 <?php if(!isset($record['past_experience'])){?> experience-title-list <?php }?> validate inputsmfile form-block" name="experience_upload[]" type="file" > 
                                                  <?php if($record && array_key_exists('past_experience',$record) && !empty($record['past_experience'])){ ?>
                                                    <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $record['past_experience'][0]['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                    <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'vendor_agency___'.$record['past_experience'][0]['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                    <?php } ?>
                                                  <small class="text-danger"></small>
                                                  
                                              </td>
                                              <td>
                                                <button type="button" name="add_exp_new" id="add_exp_new" class="btn btn-success" value="1"><?php echo lang('nes_add'); ?></button>   
                                              </td>
                                            </tr>
                                            
                                          
                                          
                                          <!--Dynamic data-->
                                      <?php if(isset($record['past_experience']) && count($record['past_experience'])>1){ 
                                          foreach($record['past_experience'] as $key => $val){ 
                                              if($key == 0){
                                              continue;
                                            }
                                              $exp_id = $key+1;
                                        ?>
                                        <tr id="exp-div-<?php echo $exp_id; ?>">
                                          <td>
                                            <input type="text" name="experience_title[][title]" placeholder="Org Name" class="form-control validate experience-title-list form-block" value="<?php echo set_value('', $val['title'])?>" />
                                          </td>
                                          <td>
                                             <input type="text" name="designation[][title]" placeholder="Designation" class="form-control validate experience-title-list form-block" value="<?php echo set_value('', $val['designation'])?>" />
                                          </td>
                                          <td>
                                            <input type="date" onchange="getTotalExp()" id="from_date<?=$key?>" name="from_date[][title]" placeholder="From Date" class="form-control validate experience-title-list form-block" value="<?php echo set_value('', $val['from_date'])?>" />
                                          </td>
                                          <td>
                                             <input type="date" onchange="getTotalExp()" id="to_date<?=$key?>" name="to_date[][title]" placeholder="To Date" class="form-control validate experience-title-list form-block" value="<?php echo set_value('', $val['to_date'])?>" />
                                          </td>
                                          <td>
                                             <input type="hidden" name="experience_hidden[][doc]" value="<?php echo set_value('', $val['doc'])?>"/> 
                                                    <input class="form-control inputsmfile validate checkSize100KB1 uploadDoc1" name="experience_upload[]" type="file">
                                                    <?php /*?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $val['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                    <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'vendor_agency___'.$val['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                    <small class="text-danger"></small>
                                                    
                                          </td>
                                          <td>
                                             <button type="button" name="remove" id="<?php echo $exp_id; ?>" class="btn btn-danger btn_exp_remove" value="<?php echo $exp_id; ?>">X</button>
                                          </td>

                                        </tr>

                                              
                                       
                                    <?php } } ?>
                                           
                                           </table> 
                                           <span id="pasterror" class="text-danger"></span>
                                      </div> 
                                  </div> 

                                  <!----finacial details-->
                                   <div class="form-group">
                                      <label class="form-label"><?php echo 'Financial Details'; ?> <em>*</em></label>
                                      <div class="" >
                                  <table id="dynamic_lang_field" class="table table-bordered table-striped">
                                   <thead>
                                      <tr>
                                         <!--<th>No.</th>-->
                                         <th><?php echo lang('nes_financial_details'); ?><span class="text-danger-star">*</span></th>
                                         <th><?php echo lang('nes_turn_over'); ?> in INR<span class="text-danger-star">*</span></th>
                                         <th><?php echo lang('nes_net_worth'); ?> in INR <span class="text-danger-star">*</span></th>
                                         <th><?php echo lang('nes_profit'); ?> in INR<span class="text-danger-star">*</span></th>
                                         <th class="acctionwidth">Action</th>
                                      </tr>
                                   </thead>
                                   <tbody id="dynamic_financial_details">
                                      <?php 
                                        
                  
                                         
                                         if(isset($record['financials']) && !empty($record['financials'])){
                                          $lang_data=$record['financials']; 
                                           
                                         foreach ($lang_data as $key => $res_lang)  
                                          {   
                                            ?>
                                      <tr class="row_lang_<?php echo $res_lang['id']; ?> " >
                                         <!--<td><?php echo $key+1; ?></td>-->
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
                                      </tr>
                                      <?php   }  }  ?>
                                      <?php  if(empty($lang_data)){ ?>
                                      <tr data-id='0'>
                                         <!--<td></td>-->
                                         <td>
                                            <select class="form-control requireds  validate" name="financial_year[]" id="financial_year0">
                                               <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                               <?php foreach($year_list as $year): 
                                                if($year<date('Y')){
                                                ?>
                                               <option value="<?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1?>" ><?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1?></option>
                                             <?php }?>
                                               <?php endforeach; ?>  
                                            </select>
                                            <span class="text-danger" id="financial_year_error0" ></span>
                                            <div class="text-danger"><?php echo form_error('financial_year[]');?></div>
                                         </td>
                                         <td>
                                            <input class="form-control  validate" type="text" name="turn_over[]" id="turn_over0" placeholder="" value=""> 
                                            <span class="text-danger" id="turn_over_error0" ></span>
                                            <div class="text-danger"><?php echo form_error('turn_over[]');?></div>
                                         </td>
                                         <td>
                                            <input class="form-control  validate" type="text" name="net_worth[]" id="net_worth0" placeholder="" value=""> 
                                            <span class="text-danger" id="net_worth_error0" ></span>
                                            <div class="text-danger"><?php echo form_error('net_worth[]');?></div>
                                         </td>
                                         <td>
                                            <input class="form-control  validate" type="text" name="profit[]" id="profit0" placeholder="" value=""> 
                                            <span class="text-danger" id="profit_error0" ></span>
                                            <div class="text-danger"><?php echo form_error('profit[]');?></div>
                                         </td>
                                         <td>  <a href="javascript:void(0);"  class=""  name="add" id="financial_details_class" title="Add Language"><i class="fa fa fa-plus"></i></a> </td>
                                      </tr>
                                      <?php  } ?> 
                                   </tbody>
                                </table>
                              </div>
                            </div>
                                  

                                   <!--empanelled -->
                                  <div class="form-group">
                                      <label class="form-label"><?php echo 'Are you empaneled with Government Agency?'; ?> <em>*</em></label>
                                      <div class="" id="div-empanelled">
                                           <div class="form-row mt-3">
                                              <div class="col-md-6">
                                                  <div class="input-group" >
                                                       <select name="empanelled" id="empanelled" class="form-control validate requireds" onchange="empanelled_fun(this.value);">
                                                        <option value="">-- <?php echo lang('nes_select'); ?> --</option> 
                                                            <option value="yes" <?php if($record && !empty($record['empanelled']) && $record['empanelled']=='yes') echo 'selected';?>>Yes</option>  
                                                            <option value="no" <?php if($record && !empty($record['empanelled']) && $record['empanelled']=='no') echo 'selected';?>>No</option>  
                                                        </select>
                                                  </div>
                                              </div>
                                              <div class="col-md-6" id="div-empanelled_desc">
                                                  <div class="input-group newclassx" >
                                                        <textarea class="form-control validate " type="text" name="empanelled_desc" id="empanelled_desc" placeholder="Description" <?php if($record && !empty($record['empanelled']) && $record['empanelled']=='no') echo 'disabled';?>><?php if($record && !empty($record['empanelled_desc'])) echo $record['empanelled_desc'];?></textarea>
                                                  </div>
                                              </div>
                                          </div> 
                                      </div>
                                  </div>                   
                                   
                                  <div class="text-center mt-4 btn-grp"> 
                                   <button type="submit"  class="btn btn-success form-submit" name="btn_submit" value="btn_submit" id="btn_submit" ><?php echo lang('nes_submit'); ?></button>
                                   <button type="submit"  class="btn btn-success form-preview" name="btn_preview" value="btn_preview" id="btn_preview" ><?php echo 'Preview'; ?></button>
                                   <button type="submit"  class="btn btn-warning form-validate" name="btn_validate" value="btn_validate" id="btn_validate" ><?php echo lang('nes_validate'); ?></button>
                                   <button type="button" class="btn btn-danger form_reset" name="btn_reset" value="btn_reset" id="btn_reset" onclick="clearForm(this.form);"><?php echo lang('nes_reset'); ?></button>
                                  
                                  </div>

                              </div>

                              

                          </div>
                          

                      </div>

                  </div>
   
                  

              </div>

          </form>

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
    function copyAddress()
    {
      if(document.getElementById("checkid").checked == true)
      {
        var address = $('#address').val();
        var state = $('#state').val();
        var pincode = $('#pincode').val();

          $('#corraddress').val(address);
          $('#corr_state').val(state);
          $('#corr_pincode').val(pincode);

      }
      else
      {
          $('#corraddress').val('');
          $('#corr_state').val('');
          $('#corr_pincode').val('');

      }

      
    }
    function empanelled_fun(val) {
    if(val == "no"){ 
    $('#empanelled_desc').val('');  
      $('#empanelled_desc').attr('disabled',true);  
      $('.newclassx').next(".text-danger").html("").hide();
    }else if(val == "yes"){ 
      $('#empanelled_desc').attr('disabled',false);
    }
  }

  $('#add_exp_new').click(function(){ 
      var is_valid = true; 
      var classArr = ["experience-title-list","experience-list"];
       
      is_valid = validate_field(classArr);
      var expe = parseInt($('#dynamic_exp button:last').attr('value'));  // increment variable for experience  
      var rowcnt = expe;
      
      if(is_valid){  
        expe++; 
        
        $('#dynamic_exp').append('<tr id="exp-div-'+expe+'"><td><input type="text" name="experience_title[][title]" placeholder="Org Name" class="form-control validate experience-title-list form-block" value=""  /></td><td><input type="text" name="designation[][title]" placeholder="Designation" class="form-control validate experience-title-list form-block" value="" /></td><td><input type="date" id="from_date'+rowcnt+'" onchange="getTotalExp()" name="from_date[][title]" placeholder="From Date" class="form-control validate experience-title-list form-block" value="" /></td><td><input type="date" id="to_date'+rowcnt+'" onchange="getTotalExp()" name="to_date[][title]" placeholder="To Date" class="form-control validate experience-title-list form-block" value="" /></td><td><input type="hidden" name="experience_hidden[][doc]" value=""/><input class="form-control validate form-block experience-title-list checkSize100KB uploadDoc" name="experience_upload[]" type="file" ><small class="text-danger"></small></td><td><button type="button" name="remove" id="'+expe+'" class="btn btn-danger btn_exp_remove" value="'+expe+'">X</button></td></tr>');
      }
      
      $(function (){
                    $(".monthAndYear").datepicker({ 
                             format: "yyyy",
                             viewMode: "years", 
                             minViewMode: "years"
                     });

                    $('.checkSize100KB').bind('change', function() {
                     //this.files[0].size gets the size of your file.
                      var file_size = this.files[0].size;
                      if(file_size>2097152 ) {

                         $(this).next(".text-danger").html("File size should be less than 2MB").show();
                        $(this).val('');
                        return false;
                      } 
                       $(this).next(".text-danger").html("").show();
                      return true;
                    
                });

                $('.uploadDoc').change(function () {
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
                            
                            $(this).next(".text-danger").html("Please upload jpg/jpeg/png/pdf/doc").show();
                            this.value = '';
                    }
                });
             });
      
      
    }); 
  </script>

  <script type="text/javascript">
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
    
                if(finacial_detail=='' || turn_over=='' || net_worth==''  || profit=='' || finacial_detail==null || turn_over==null || net_worth==null  || profit==null  )
              {  
                $('#financial_year_error'+k_array).next(".text-danger").html("Please select fianancial details").show();
                $('#turn_over_error'+k_array).next(".text-danger").html("Please enter all fields related to turn over details").show();
                $('#net_worth_error'+k_array).next(".text-danger").html("Please enter net worth details").show();
                $('#profit_error'+k_array).next(".text-danger").html("Please enter profit details").show();
              }
              else
              {
                
                  k_array++; 
                    
                     $('#dynamic_financial_details').append('<tr id="rowFianancial'+j+'" data-id="'+k_array+'" class="tbl-row"><td><select class="form-control requireds  validate" name="financial_year[]" id="financial_year'+k_array+'"><option value="">-- <?php echo lang("nes_select"); ?> --</option><?php foreach($year_list as $year): if($year<date('Y')){ ?><option value="<?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?>" ><?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?></option><?php }?><?php endforeach; ?></select><span class="text-danger" id="financial_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("financial_year[]");?></div></td><td><input class="form-control  validate" type="text" name="turn_over[]" id="turn_over'+k_array+'" placeholder="" value=""><span class="text-danger" id="turn_over_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("turn_over[]");?></div></td><td><input class="form-control  validate" type="text" name="net_worth[]" id="net_worth'+k_array+'" placeholder="" value=""><span class="text-danger" id="net_worth_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("net_worth[]");?></div></td><td><input class="form-control  validate" type="text" name="profit[]" id="profit'+k_array+'" placeholder="" value=""><span class="text-danger" id="profit_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("profit[]");?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button></td></tr>');
                     
    
               }
         
            } 
            else 
            { 
                k_array++; 
                
               $('#dynamic_financial_details').append('<tr id="rowFianancial'+j+'" data-id="'+k_array+'" class="tbl-row"><td><select class="form-control requireds  validate" name="financial_year[]" id="financial_year'+k_array+'"><option value="">-- <?php echo lang("nes_select"); ?> --</option><?php foreach($year_list as $year): if($year<date('Y')){?><option value="<?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?>" ><?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?></option><?php }?><?php endforeach; ?></select><span class="text-danger" id="financial_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("financial_year[]");?></div></td><td><input class="form-control  validate" type="text" name="turn_over[]" id="turn_over'+k_array+'" placeholder="" value=""><span class="text-danger" id="turn_over_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("turn_over[]");?></div></td><td><input class="form-control  validate" type="text" name="net_worth[]" id="net_worth'+k_array+'" placeholder="" value=""><span class="text-danger" id="net_worth_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("net_worth[]");?></div></td><td><input class="form-control  validate" type="text" name="profit[]" id="profit'+k_array+'" placeholder="" value=""><span class="text-danger" id="profit_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("profit[]");?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button></td></tr>');
                     
            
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
                                data:{button_id:button_id,'<?php echo $this->security->get_csrf_token_name(); ?>':$('#<?php echo $this->security->get_csrf_token_name(); ?>').val()},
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
    
    
    
    function getTotalExp()
    {
          var from_date = document.getElementsByName('from_date[][title]');
          var to_date = document.getElementsByName('to_date[][title]');
          var tot_days=0;
          var days=0;
    
          for(i=0;i<from_date.length;i++)
          {
            var date1 = new Date(from_date[i].value); 
            var date2 = new Date(to_date[i].value); 
            
            if (to_date[i].value < from_date[i].value && to_date[i].value!='' && from_date[i].value!='') 
            {
                //alert('Please select proper date');
                $('#pasterror').html('Please select proper from date & to date');
                
                $('#from_date'+i).val('');
                $('#to_date'+i).val('');
                return false;
            }
            
            var today = new Date();
            var dd = String(today.getDate()).padStart(2, '0');
            var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
            var yyyy = today.getFullYear();
            
            today = yyyy + '-' + mm + '-' + dd;
            //alert(to_date[i].value+''+today);
            
            if((to_date[i].value>today ||  from_date[i].value>today) && to_date[i].value!='' && from_date[i].value!='')
            {
                $('#pasterror').html('Date must be less than today');
                
                $('#from_date'+i).val('');
                $('#to_date'+i).val('');
                return false;
                
            }
            
            
            
          }
          $('#pasterror').html('');
    }

</script>
<script>
    $(".datepicker").keypress(function(e){
         e.preventDefault();
    });
    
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
         //$('#ifsc_code_err').html('Please enter valid IFSC Code');
         $('#ifsc_code_err').next(".text-danger").html('Please enter valid IFSC Code').show();
        //$(this).val('');     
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

$('#nature_of_organization').blur(function(){
  var nature_of_organization = $(this).val();
  var reg = /^[A-Za-z]{1}/;
  if(nature_of_organization.match(reg)) {
    $('#nature_of_organization_err').html('');  
    $('#nature_of_organization_err').next(".text-danger").html('').show();
  }
  else {
     $('#nature_of_organization_err').next(".text-danger").html('First letter should be character').show();
  }
});


$('.checkSize100KB1').bind('change', function() {
         //this.files[0].size gets the size of your file.
          var file_size = this.files[0].size;
          if(file_size>2097152 ) {

             $(this).nextAll(".text-danger").html("File size should be less than 2MB").show();
            //$(this).closest('small.text-danger').html("File size should be less than 2MB").show();
            //$(this).closest('small.text-danger');
            //$(this).closest('.viewfile').next('.text-danger').html("File size should be less than 2MB").show();
             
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
                          
                          $('#<?php echo $this->security->get_csrf_token_name(); ?>').val(res[0]);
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
                 data: { 'val':val,'<?php echo $this->security->get_csrf_token_name(); ?>':$('#<?php echo $this->security->get_csrf_token_name(); ?>').val() },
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
