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
                <li><?php echo lang('nes_empanelment_consultant_individual'); ?></li>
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
        <div class="col-md-12" id="content-div">
            <h2 class="column-title title-small"><?php echo lang('nes_consultant_individual'); ?><a href="<?php echo base_url().'nes_empanelment/nes_logout' ?>" class="btn btn-primary btn-sm float-right"><?php echo lang('nes_logout'); ?></a></h2>
            <div id="alert-message" ></div>
        </div>
      </div>
    </div>
    
    <div class="signup-step-container project_details">
      <div class="wizard"> 

          <form role="form" id="consultant-individual-form" method="post" enctype="multipart/form-data" onsubmit="validateeducationaldetailsForm();">
              
              <input type="hidden" id="<?php echo $this->security->get_csrf_token_name(); ?>" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
              <div class="tab-content" id="main_form">
                  <div class="tab-pane active" role="tabpanel" id="activity-chart">
                      <div class="container">
                          <div class="row align-item-center justify-content-center">
                              <div class="col-md-10 termtabbox">
                                <!--<h4 class="project-title">Project activity Chart</h4>-->
                                <small style="color:#dc3545">Please Note : Upload jpg/jpeg/png/pdf/doc with size upto 2MB</small>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo 'Name of the individual';//lang('nes_name_individual_company'); ?> <em>*</em></label>
                                      <div class="col-md-8"  id="div-name">
                                            <input class="form-control validate" type="text" name="name" placeholder="" value="<?php echo set_value('name', isset($record['name']) ? $record['name'] : '')?>" readonly="readonly"> 
                                       
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_dob'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-dob"><!--datepicker-->
                                            <input autocomplete="off" min="<?php echo date('Y-m-d')?>" class="form-control validate " type="text" name="dob" id='dob' placeholder="" value="<?php echo set_value('dob', isset($record['dob']) ? date('d-m-Y',strtotime($record['dob'])) : '')?>" > 
                                            <small style="color:#dc3545" id="dterr" style="font-size:13px;"><p></p></small>
                                            <small  class="text-danger" style="font-size:13px;"><p></p></small>
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_gender'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-gender">
                                            <select name="gender" id="gender" class="form-control validate requireds">
                                            <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                            <option value="male" <?php echo  set_select('gender', 'male'); ?> <?php if(isset($record['gender']) && $record['gender']=='male'): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_male'); ?></option>
                                            <option value="female" <?php echo  set_select('gender', 'female'); ?> <?php if(isset($record['gender']) && $record['gender']=='female'): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_female'); ?></option>
                                            <option value="other" <?php echo  set_select('gender', 'other'); ?> <?php if(isset($record['gender']) && $record['gender']=='other'): ?> selected="selected" <?php endif; ?>><?php echo 'Other';//lang('nes_other'); ?></option> 
                                        </select>
                                          
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_category'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-category">
                                            <select name="category" id="category" class="form-control validate requireds">
                                            <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                            <option value="SC" <?php if(array_key_exists('category',$record) && $record['category'] == 'SC'): ?> selected="selected" <?php endif; ?>>SC</option> 
                                            <option value="ST" <?php if(array_key_exists('category',$record) && $record['category'] == 'ST'): ?> selected="selected" <?php endif; ?>>ST</option> 
                                            <!--<option value="BC" <?php //if(array_key_exists('category',$record) && $record['category'] == 'BC'): ?> selected="selected" <?php //endif; ?>>BC</option> -->
                                            <option value="General" <?php if(array_key_exists('category',$record) && $record['category'] == 'General'): ?> selected="selected" <?php endif; ?>>General</option> 
                                            <option value="OBC" <?php if(array_key_exists('category',$record) && $record['category'] == 'OBC'): ?> selected="selected" <?php endif; ?>>OBC</option> 
                                    </select>
                                          
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_email_id'); ?> <em>*</em></label>
                                      <div class="col-md-8"   id="div-email">
                                            <input class="form-control validate" type="text" name="email" placeholder="" value="<?php echo set_value('email', isset($record['email']) ? $record['email'] : '')?>" readonly="readonly"> 
                                       
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_contact_details'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-contact">
                                            <input class="form-control validate" onkeypress="return isNumberKey(event)" minlength='10' maxlength='10' type="text" name="contact" placeholder="" value="<?php echo set_value('contact', isset($record['phone']) ? $record['phone'] : '')?>"> 
                                       
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_state'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-state">
                                            <!--<input class="form-control validate" type="text" name="state" placeholder="" value="<?php //echo set_value('state', isset($record['state']) ? $record['state'] : '')?>"> -->
                                      
                                    <select name="state" class="form-control validate requireds"> 
                                            <?php foreach($state as $state): ?>
                                            <option value="<?php echo $state['name']; ?>" <?php echo set_select('state', $state['name']); ?> <?php if(isset($record['state']) && $record['state'] == $state['name'] ): ?> selected="selected" <?php endif; ?>><?php echo $state['name']; ?></option>
                                            <?php endforeach; ?>  
                                        </select>
                                        
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_pincode'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-pincode">
                                            <input class="form-control validate" type="text" name="pincode" id="pincode" placeholder="" value="<?php echo set_value('pincode', isset($record['pincode']) ? $record['pincode'] : '')?>"> 
                                              <small id="pincode_err" style="color:#dc3545" style="font-size:13px;"><p></p></small>
                                              <small  class="text-danger" style="font-size:13px;"><p></p></small>
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_address'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-address">
                                            <!--<input class="form-control validate" type="text" name="address" placeholder="" value="<?php //echo set_value('address', isset($record['address']) ? $record['address'] : '')?>"> -->
                                       <textarea class="form-control validate" name="address" placeholder="" value="<?php echo set_value('address', isset($record['address']) ? $record['address'] : '')?>"><?php echo set_value('address', isset($record['address']) ? $record['address'] : '')?></textarea>
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo 'Pan card number';//lang('nes_pan_card_no'); ?> <em>*</em></label>
                                      <div class="col-md-8">
                                           <div class="form-row mt-3 float-left">
                                              <div class="col-md-6">
                                                  <div class="input-group" id="div-pan-card-no">
                                                        <input class="form-control validate" type="text" name="pan_card_no" id="pan_card_no" placeholder="" value="<?php echo set_value('pan_card_no', isset($record['pan_card_no']) ? $record['pan_card_no'] : '')?>"> 
                                                        <small id="pan_err" style="color:#dc3545" style="font-size:13px;"><p></p></small>
                                                        <small  class="text-danger" style="font-size:13px;"><p></p></small>
                                                  </div>
                                              </div>
                                              <div class="col-md-6">
                                                  <div class="input-group" id="div-pan-card-upload">
                                                        <input class="form-control validate checkSize100KB1 uploadDoc1" id="pan_card_upload" name="pan_card_upload" type="file" >
                                                        <?php if($record && array_key_exists('pan_card_doc',$record) && $record['pan_card_doc'] != NULL){ ?>
                                                          <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['pan_card_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                          <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$record['pan_card_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                <?php } ?>
                                                        <small class="text-danger"></small>
                                                  </div>
                                                  
                                              </div>
                                          </div> 
                                      </div>
                                  </div> 
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_aadhar_card_no'); ?> <em>*</em></label>
                                      <div class="col-md-8">
                                           <div class="form-row mt-3 float-left">
                                              <div class="col-md-6">
                                                  <div class="input-group" id="div-aadhar-card-no">
                                                        <input class="form-control validate" type="text" maxlength="12" minlength="12" onkeypress="return isNumber(event)" name="aadhar_card_no" placeholder="" value="<?php echo set_value('aadhar_card_no', isset($record['aadhar_card_no']) ? $record['aadhar_card_no'] : '')?>"> 
                                               
                                                  </div>
                                              </div>
                                              <div class="col-md-6">
                                                  <div class="input-group" id="div-aadhar-card-upload">
                                                        <input class="form-control validate checkSize100KB1 uploadDoc1" id="aadhar_card_upload" name="aadhar_card_upload" type="file">
                                                         <?php if($record && array_key_exists('aadhar_card_doc',$record) && $record['aadhar_card_doc'] != NULL){ ?>
                                                          <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['aadhar_card_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                          <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$record['aadhar_card_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                  <?php } ?> 
                                                         <small class="text-danger"></small>
                                                  </div>
                                                  
                                              </div>
                                          </div> 
                                      </div>
                                  </div>       
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_gst_registered'); ?> <em>*</em></label>
                                      <div class="col-md-8">
                                        <select name="gst" id="gst" class="form-control validate requireds">
                                            <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                            <option value="yes" <?php echo  set_select('gst', 'yes'); ?> <?php if(isset($record['gst_no']) && $record['gst_no']): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_yes'); ?></option>
                                            <option value="no" <?php echo  set_select('gst', 'no'); ?> <?php if(array_key_exists('gst_no',$record) && $record['gst_no'] == NULL): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_no'); ?></option> 
                                    </select>
                                        <div id="div-gst"></div>
                                     
                                           <div class="form-row mt-3 float-left">
                                              <div class="col-md-6">
                                                  <div class="input-group"  id="div-gst-no">
                                                        <input class="form-control validate" onkeyup="javascript:if(this.value.length>=15){ checksum(this.value); }" onblur="checksum(this.value)" type="text" name="gst_no" id="gst_no" placeholder="<?php echo lang('nes_gst_no'); ?>" value="<?php echo set_value('gst_no', isset($record['gst_no']) ? $record['gst_no'] : '')?>"> 
                                                        <small id="gst_err" style="color:#dc3545" style="font-size:13px;"><p></p></small>
                                                        <small  class="text-danger" style="font-size:13px;"><p></p></small>
                                                  </div>
                                              </div>
                                              <div class="col-md-6">
                                                  <div class="input-group"  id="div-gst-upload">
                                                        <input class="form-control validate checkSize100KB1 uploadDoc1" id="gst_upload" name="gst_upload" type="file">
                                                          <?php if($record && array_key_exists('gst_doc',$record) && $record['gst_doc'] != NULL){ ?>
                                                          <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['gst_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                          <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$record['gst_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                        <?php } ?>         
                                                           <small class="text-danger"></small>                                    
                                                  </div>
                                                  
                                              </div>
                                          </div> 
                                      </div>
                                  </div>  
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_msme'); ?> <em>*</em></label>
                                      <div class="col-md-8">
                                        <select name="msme" id="msme" class="form-control validate requireds">
                                            <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                            <option value="yes" <?php echo  set_select('msme', 'yes'); ?> <?php if(isset($record['msme_no']) && $record['msme_no']): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_yes'); ?></option>
                                            <option value="no" <?php echo  set_select('msme', 'no'); ?> <?php if(array_key_exists('msme_no',$record) && $record['msme_no']==NULL): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_no'); ?></option> 
                                        </select>
                                        <div id="div-msme"></div>
                                          
                                           <div class="form-row mt-3 float-left">
                                              <div class="col-md-6">
                                                  <div class="input-group">
                                                        <input class="form-control validate" type="text" name="msme_no" id="msme_no" placeholder="<?php echo lang('nes_msme_no'); ?>" value="<?php echo set_value('msme_no', isset($record['msme_no']) ? $record['msme_no'] : '')?>"> 
                                               
                                                  </div>
                                              </div>
                                              <div class="col-md-6">
                                                  <div class="input-group">
                                                        <input class="form-control validate checkSize100KB1 uploadDoc1" id="msme_upload" name="msme_upload" type="file">
                                                          <?php if($record && array_key_exists('msme_doc',$record) && $record['msme_doc'] != NULL){ ?>
                                                          <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['msme_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                            <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$record['msme_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                        <?php } ?>         
                                                         <small class="text-danger"></small>                                        
                                                  </div>
                                                 
                                              </div>
                                          </div> 
                                      </div>
                                  </div> 
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_startup_india'); ?> <em>*</em></label>
                                      <div class="col-md-8">
                                        <select name="dipa" id="dipa" class="form-control validate requireds">
                                            <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                            <option value="yes" <?php echo  set_select('dipa', 'yes'); ?> <?php if(isset($record['dipa_no']) && $record['dipa_no']): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_yes'); ?></option>
                                            <option value="no" <?php echo  set_select('dipa', 'no'); ?> <?php if(array_key_exists('dipa_no',$record) && $record['dipa_no']==NULL): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_no'); ?></option> 
                                        </select>
                                        <div id="div-dipa"></div>
                                          
                                           <div class="form-row mt-3 float-left">
                                              <div class="col-md-6">
                                                  <div class="input-group">
                                                        <input class="form-control validate" type="text" name="dipa_no" id="dipa_no" placeholder="<?php echo lang('nes_dipa_no'); ?>" value="<?php echo set_value('dipa_no', isset($record['dipa_no']) ? $record['dipa_no'] : '')?>"> 
                                               
                                                  </div>
                                              </div>
                                              <div class="col-md-6">
                                                  <div class="input-group">
                                                        <input class="form-control validate checkSize100KB1 uploadDoc1" id="dipa_upload" name="dipa_upload" type="file">
                                                          <?php if($record && array_key_exists('dipa_doc',$record) && $record['dipa_doc'] != NULL){ ?>
                                                          <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['dipa_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                          <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$record['dipa_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                        <?php } ?>          
                                                          <small class="text-danger"></small>                                          
                                                  </div>
                                                  
                                              </div>
                                          </div> 
                                      </div>
                                  </div> 
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_bank_account_detail'); ?> <em>*</em></label>
                                      <div class="col-md-8">                                        
                                           <div class="form-row  float-left">
                                              
                                              <div class="col-md-6">
                                              <div class="form-row  float-left">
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
                                              <div class="col-md-6">
                                                  <div class="input-group" id="div-bank-upload">
                                                        <input class="form-control validate checkSize100KB1 uploadDoc1" id="bank_upload" name="bank_upload" type="file">
                                                        <?php if($record && array_key_exists('bank_doc',$record) && $record['bank_doc'] != NULL){ ?>
                                                          <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['bank_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                          <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$record['bank_doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                 <?php } ?>
                                                        <small class="text-danger"></small>     
                                                                                             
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
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_sector_empanel_for'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-coresector">
                                          <select name="coresector" id="coresector" class="form-control validate requireds" onchange="optionDisabled(this.value)">
                                          <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                            <?php foreach($sectors as $sector): ?>
                                            <option value="<?php echo $sector['id']; ?>" <?php echo set_select('coresector', $sector['id']); ?> <?php if(isset($record['coresector']) && $record['coresector'] == $sector['id'] ): ?> selected="selected" <?php endif; ?>><?php echo $sector['title']; ?></option>
                                            <?php endforeach; ?> 
                                        </select>
                                          
                                        </select>
                                          
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo 'Other Sectors for Empanelment';//lang('nes_other_sector_empanel'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-sector">
                                         <select name="sector[]" id="sector" class="form-control requireds validate" multiple="multiple">
                                              
                                            <?php foreach($sectors as $sector): ?>
                                            <?php if((isset($record['coresector']) && $record['coresector'] != $sector['id']) or !isset($record['coresector'])){ ?>
                                            <option value="<?php echo $sector['id']; ?>" <?php echo set_select('sector[]', $sector['id']); ?> <?php if(isset($record['sector']) && in_array($sector['id'],$record['sector'])): ?> selected="selected" <?php endif; ?>><?php echo $sector['title']; ?></option>
                                            <?php }?>
                                            <?php endforeach; ?> 
                                        </select>
                                          
                                          
                                      </div>
                                  </div>
                                  
                              
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_area_of_expertise'); ?> </label>
                                      <div class="col-md-8" id="div-expert-area">
                                       <select name="expert_area[]" id="expert_area" class="form-control requireds validate" multiple="multiple">
                                              <option value="">-- <?php echo lang('nes_select'); ?> --</option> 
                                            <?php foreach($area_expertise as $rec): ?>
                                                <option value="<?php echo $rec['id']; ?>" <?php echo set_select('expert_area[]', $rec['id']); ?> <?php if(isset($record['area_of_expertise']) && ($rec['id']==$record['area_of_expertise'])): ?> selected="selected" <?php endif; ?>><?php echo $rec['title']; ?></option>
                                            <?php endforeach; ?> 
                                        </select>
                                      </div>
                                  </div> 
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_hsn_or_sac'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="dynamic_hsn_sac">
                                        <select name="hsn_sac" id="hsn_sac" class="form-control validate requireds">
                                            <option value="">-- <?php echo lang('nes_select'); ?> --</option>
                                            <option value="yes" <?php echo  set_select('hsn_sac', 'yes'); ?>  <?php if(isset($record['hsn_sac']) && !empty($record['hsn_sac'])): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_yes'); ?></option>
                                            <option value="no" <?php echo  set_select('hsn_sac', 'no'); ?> <?php if(array_key_exists('hsn_sac',$record) && empty($record['hsn_sac'])): ?> selected="selected" <?php endif; ?>><?php echo lang('nes_no'); ?></option> 
                                        </select>
                                        <div id="div-hsn-sac"></div>
                                         
                                        <div class="form-row mt-3 float-left">
                                              <div class="col-md-4">
                                                  <div class="input-group" >
                                                        <input type="text" name="hsn_sac_title[][title]" placeholder="" class="form-control validate hsn_sac-title-list clear-hsn" value="<?php echo set_value('', (!empty($record['hsn_sac'])) ? $record['hsn_sac'][0]['title'] : '')?>" /> 
                                                  </div>
                                              </div>
                                              <div class="col-md-6">
                                                  <div class="input-group" >
                                                      <input type="hidden" name="hsn_sac_hidden[][doc]" value="<?php echo set_value('', (isset($record['hsn_sac']) && !empty($record['hsn_sac'])) ? $record['hsn_sac'][0]['doc'] : '')?>" />
                                                        <input class="form-control validate clear-hsn checkSize100KB1 uploadDoc1" name="hsn_sac_upload[]" type="file">
                                                        <?php if($record && array_key_exists('hsn_sac',$record) && !empty($record['hsn_sac'])){ ?>
                                                          <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['hsn_sac'][0]['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                          <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$record['hsn_sac'][0]['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                <?php } ?>
                                                        <small class="text-danger"></small>
                                                        
                                                  </div>
                                                   
                                              </div>
                                              <div class="col-md-2">
                                                  <div class="input-group">
                                                    <button type="button" name="add_hsn_sac" id="add_hsn_sac" value="1" class="btn btn-success"><?php echo lang('nes_add'); ?></button>                                  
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
                                            <input type="text" name="hsn_sac_title[][title]" placeholder="" class="form-control validate hsn_sac-title-list clear-hsn" value="<?php echo set_value('', isset($record['hsn_sac']) ? $record['hsn_sac'][$key]['title'] : '')?>" /> 
                                            </div></div><div class="col-md-6 mt-3"><div class="input-group" >
                                              <input type="hidden" name="hsn_sac_hidden[][doc]" value="<?php echo set_value('', $val['doc'])?>" />
                                              <input class="form-control validate clear-hsn checkSize100KB1 uploadDoc1" name="hsn_sac_upload[]" type="file">
                                              <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $val['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                              <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$val['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                              <small class="text-danger"></small>
                                            </div>
                                            
                                            </div><div class="col-md-2 mt-3"><div class="input-group">
                                            <button type="button" name="remove" id="<?php echo $hsn_sac_id; ?>" class="btn btn-danger btn_hs_remove" value="<?php echo $hsn_sac_id; ?>">X</button>
                                            </div></div></div>
                                    <?php } } ?>
                                           
                                      </div> 
                                  </div>
                                  
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_language_known'); ?> <em>*</em></label>
                                        
                                       <!-- if form is already filled  --> 
                                       <table id="dynamic_lang_field" class="table table-bordered table-striped">
                                          <thead>
                                            <tr>
                                              <!--<th>No.</th>-->
                                              <th>Language<span class="text-danger-star">*</span></th>
                                              <th>Read<span class="text-danger-star"></span></th>
                                              <th>Write<span class="text-danger-star"></span></th>
                                              <th>Speak<span class="text-danger-star"></span></th>
                                              <th class="acctionwidth">Action</th>
                                            </tr>
                                          </thead>
                                          <tbody id="dynamic_field_language">
                                          <?php 
                                          
                                          $lang_data=$record['lang_data'];
                                          
                                          if(!empty($lang_data)){ 
                                            
                                          foreach ($lang_data as $key => $res_lang)  
                                           {   
                                             ?>
                                             <tr class="row_lang_<?php echo $res_lang['langid']; ?> " >
                                              <!--<td><?php //echo $key+1; ?></td>-->
                                              <td>
                                              <input maxlength="20"  type="text" name="language[]" id="language_0" class="form-control"  placeholder="Language"  value="<?php echo isset($res_lang['language'])&&$res_lang['language']!=''?$res_lang['language']:''; ?>">
                                              </td>
                                              <td><input type="checkbox" name="read[]" id=""  class="write lang0" placeholder="Write" value="yes"    <?php
                                              echo isset($res_lang['read'])&&$res_lang['read']!='no'? "checked" :''; ?> />
                                              </td>
                                              <td>
                                              <input type="checkbox" name="write[]" id=""  class="write lang0" placeholder="Write" value="yes" <?php
                                              echo isset($res_lang['write'])&&$res_lang['write']!='no'? "checked" :''; ?>  />
                                               </td>
                                               <td>
                                               <input type="checkbox" name="speak[]" id=""  class="write lang0" placeholder="Write" value="yes" <?php
                                              echo isset($res_lang['speak'])&&$res_lang['speak']!='no'? "checked" :''; ?>/>
                                               </td>
                                              <td>
                                                <?php  if($key==0){ ?>
                                                <a href="javascript:void(0);"  class="addlanguage"  name="add" id="" title="Add Language"><i class="fa fa fa-plus"></i></a> &nbsp;
                                                <!---->
                                                <?php }else{ ?>
                                               <a href="javascript:void(0);" class="lang_details" data-id="<?php echo $res_lang['langid']; ?>"><i class="fa fa-trash-o" class="btn-danger"></i></a>
                                                <?php } ?>
                                            </td>
                                             </tr>
                                            <?php   }  }  ?>
                                            <?php  if(empty($lang_data)){ ?>
                                            <tr data-id='0'>
                                              <!--<td></td>-->
                                              <td><input maxlength="20"  type="text" name="language[]" id="language_0" class="form-control" data-id="0" placeholder="Language" >
                                                <span class="text-danger" id="language_error" ></span>
                                                <div class="text-danger"><?php echo form_error('language[]');?></div></td>
                                              <td> 
                                              <input type="checkbox" name="read[]" id="read_0" class="read lang0" placeholder="Read"  value="yes"  />

                                                <input type="checkbox" name="read_original[]" data-id="0"  id="read_second" checked class="read_original hideData lang0" value="no" hidden>

                                                <span class="text-danger" id="read_error" ></span>
                                                <div class="text-danger"><?php echo form_error('read[]');?></div></td>
                                              <td>
                                               <input type="checkbox" name="write[]" id="write_0"  class="write lang0" placeholder="Write" value="yes"   />

                                                  <input type="checkbox" name="write_original[]" data-id="0" checked class="write_original hideData lang0" value="no" hidden>



                                                <span class="text-danger" id="write_error" ></span>
                                                <div class="text-danger"><?php echo form_error('write[]');?></div>
                                              </td>
                                              <td> <input type="checkbox" name="speak[]" id="speak_0" class="speak lang0"  placeholder="Speak"  value="yes" />

                                                <input type="checkbox" checked name="speak_original[]" class="speak_original hideData lang0" value="no" data-id="0" hidden>


                                                <span class="text-danger" id="speak_error" ></span>
                                                <div class="text-danger"><?php echo form_error('speak[]');?></div></td>
                                              
                                              <td><a href="javascript:void(0);"  class="addlanguage"  name="add" id="" title="Add Language"><i class="fa fa fa-plus"></i></a> </td>

                                            </tr>
                                            <?php  } ?> 
                                           </tbody>
                                        </table>

                                     </div>
                                 
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_education'); ?> <em>*</em></label>
                                     
                                  
                                      <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                              <!--<th>No.</th>-->
                                              <th>Course Details<span class="text-danger-star">*</span></th>
                                              <th>Passing Year<span class="text-danger-star">*</span></th>
                                              <th>University/Institute<span class="text-danger-star">*</span></th>
                                              <th>Duration<span class="text-danger-star">*</span></th>
                                              <th>Percentage/Grade<span class="text-danger-star">*</span></th>
                                              <th>Document<span class="text-danger-star">*</span></th>
                                              <th class="acctionwidth">Action</th>
                                            </tr>
                                          </thead>
                                          <tbody id="dynamic_field">
                                         <?php 
                                         $educ_data=$record['educ_data'];
                                         if(!empty($educ_data)){  
                                          foreach ($educ_data as $key => $res_value)  
                                           { 
                                             ?>
                                             <tr class="row_educ_<?php echo $res_value['eduid']; ?>">
                                              <!--<td><?php //echo $key+1; ?>  </td>-->
                                              <td><?php
                                              echo isset($res_value['coursedetails'])&&$res_value['coursedetails']!=''?$res_value['coursedetails']:''; ?></td>
                                              <td><?php
                                              echo isset($res_value['passingyear'])&&$res_value['passingyear']!=''?$res_value['passingyear']:''; ?></td>
                                              <td><?php
                                              echo isset($res_value['university_or_institute'])&&$res_value['university_or_institute']!=''? $res_value['university_or_institute'] :''; ?></td>
                                               <td><?php
                                              echo isset($res_value['duration'])&&$res_value['duration']!=''? $res_value['duration'] :''; ?></td>
                                               <td><?php
                                              echo isset($res_value['percentage_or_grade'])&&$res_value['percentage_or_grade']!=''? $res_value['percentage_or_grade'] :''; ?></td>
                                               <td>  <?php  
                                                     if(isset($res_value)&&!empty($res_value['document'])){ 
                                                        ?>
                                                        
                                                        <?php /*?><a class="viewfile" href="<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $res_value['document']; ?>" title="Certificate"   target="_blank"><i class="fa fa-eye"></i></a><?php */?>
                                                        <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$res_value['document'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                        

                                                    <?php  } ?></td>
                                              <td>
                                              <?php  if($key==0){ ?>
                                              <a href="javascript:void(0);" name="add" id="" class="addeducationaldetails" title="Add Educational Details"><i class="fa fa fa-plus"></i></a></h4> &nbsp;
                                                <?php }else{ ?>
                                                <a href="javascript:void(0);" class="educ_details" data-id="<?php echo $res_value['eduid']; ?>"><i class="fa fa-trash-o" class="btn-danger"></i></a>
                                                <?php } ?> 
                                            </td>

                                             </tr>

                                            <?php   }  } ?>

                                            <?php if(empty($educ_data)){ ?>

                                            <tr  >
                                              <!--<td></td>-->
                                              <td>
                                                <!-- <input maxlength="100" type="text" name="coursedetails[]" id="coursedetails" class="form-control" placeholder="Course Details" > -->
                                                <select name="coursedetails[]" id="coursedetails" class="form-control coursedetails" >
                                                <option value="">Select Course Details</option>
                                                <!--<option   <?php echo set_select('coursedetails','10th');  set_select('coursedetails','Temporary'); ?>     <?php if(isset($user_info)&&!empty($user_info['coursedetails']) &&$user_info['coursedetails']=="10th") { ?> selected="selected"  <?php } ?> value="10th">10th</option>
                                                <option <?php echo set_select('coursedetails','12th');  set_select('coursedetails','12th'); ?>     <?php if(isset($user_info)&&!empty($user_info['coursedetails']) &&$user_info['coursedetails']=="12th") { ?> selected="selected"  <?php } ?>  value="12th">12th</option>-->
                                                <option <?php echo set_select('coursedetails','Under Graduation');  set_select('coursedetails','Under Graduation'); ?>     <?php if(isset($user_info)&&!empty($user_info['coursedetails']) &&$user_info['coursedetails']=="Under Graduation") { ?> selected="selected"  <?php } ?>  value="Under Graduation">Under Graduation</option>
                                                <option <?php echo set_select('coursedetails','Graduation');  set_select('coursedetails','Graduation'); ?>     <?php if(isset($user_info)&&!empty($user_info['coursedetails']) &&$user_info['coursedetails']=="Graduation") { ?> selected="selected"  <?php } ?>  value="Graduation">Graduation</option>
                                                <option <?php echo set_select('coursedetails','Post Grdauation');  set_select('coursedetails','Post Grdauation'); ?>     <?php if(isset($user_info)&&!empty($user_info['coursedetails']) &&$user_info['coursedetails']=="Post Grdauation") { ?> selected="selected"  <?php } ?>  value="Post Grdauation">Post Grdauation</option>
                                                <option value="Professional" <?php echo set_select('coursedetails','Professional');  set_select('coursedetails','Professional'); ?>     <?php if(isset($user_info)&&!empty($user_info['coursedetails']) &&$user_info['coursedetails']=="Professional") { ?> selected="selected"  <?php } ?> >Professional</option>
                                                <option <?php echo set_select('coursedetails','PHD');  set_select('coursedetails','PHD'); ?>     <?php if(isset($user_info)&&!empty($user_info['coursedetails']) &&$user_info['coursedetails']=="PHD") { ?> selected="selected"  <?php } ?>  value="PHD">PHD</option>
                                                <option <?php echo set_select('coursedetails','Diploma');  set_select('coursedetails','Diploma'); ?>     <?php if(isset($user_info)&&!empty($user_info['coursedetails']) &&$user_info['coursedetails']=="Diploma") { ?> selected="selected"  <?php } ?>  value="Diploma">Diploma</option>
                                                
                                            </select>    

                                                <span class="text-danger" id="coursedetails_error" ></span>
                                                <div class="text-danger"><?php echo form_error('coursedetails[]');?></div>
                                                </td>

                                              <td>
                                               <input   type="text" name="passingyear[]" id="passingyear" autocomplete="off" 
                                                 class="form-control monthAndYear" placeholder="Passing Year (Year Only)" maxlength="4" >
                                                <span class="text-danger" id="passingyear_error" ></span>
                                                <div class="text-danger"><?php echo form_error('passingyear[]');?></div>

                                              </td>
                                              <td>
                                                <input maxlength="100" type="text" name="university_or_institute[]" id="university_or_institute" class="form-control university_or_institute" placeholder="University/Institute"  >
                                                <span class="text-danger" id="university_or_institute_error" ></span>
                                                <div class="text-danger"><?php echo form_error('university_or_institute[]');?></div>
                                              </td>
                                              
                                              <td> <input  maxlength="100" type="text" 
                                                name="duration[]" id="duration" class="form-control duration" placeholder="Duration" >
                                                <span class="text-danger" id="duration_error" ></span>
                                                <div class="text-danger"><?php echo form_error('duration[]');?></div></td>
                                               
                                                
                                              <td> <input maxlength="20" type="text" name="percentage_or_grade[]" id="percentage_or_grade" class="form-control" placeholder="Percentage/Grade" >
                                                <span class="text-danger" id="percentage_or_grade_error" maxlength="2" ></span>
                                                <div class="text-danger"><?php echo form_error('percentage_or_grade[]');?></div>
                                               </td>
                                               <td>
                                                   
                                                    <input type="file" name="educ_document[]" id="educ_document " class="form-control checkSize100KB uploadDoc"  placeholder="Other" />
                                                    <small class="text-danger"><?php echo form_error('educ_document');?></small>
                                                    <small>Please Note : Upload jpg/jpeg/png/pdf/doc with size upto 2MB</small>

                                               </td>
                                               <td>
                                                <a href="javascript:void(0);" name="add" id="" class="addeducationaldetails" title="Add Educational Details"><i class="fa fa fa-plus"></i> </a></h4>
                                               </td>

                                            </tr>

                                            <?php } ?>
                                          </tbody>

                                        </table>
                                        
                                  </div>     
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_computer_proficiency'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="dynamic_com_pro">
                                        <div class="form-row mt-3 float-left">
                                              <div class="col-md-4">
                                                  <div class="input-group" >
                                                        <input type="text" name="com_pro_title[][title]" placeholder="" class="form-control validate com-pro-title-list form-block" value="<?php echo set_value('', (isset($record['computer_proficiency']) && !empty($record['computer_proficiency'])) ? $record['computer_proficiency'][0]['title'] : '')?>" /> 
                                                  </div>
                                              </div>
                                              <div class="col-md-6">
                                                  <div class="input-group" >
                                                      <input type="hidden" name="com_pro_hidden[][doc]" value="<?php echo set_value('', (isset($record['computer_proficiency']) && !empty($record['computer_proficiency'])) ? $record['computer_proficiency'][0]['doc'] : '')?>" /> 
                                                        <input class="form-control validate form-block checkSize100KB1 uploadDoc1" name="com_pro_upload[]" type="file" >
                                                        <?php if($record && array_key_exists('computer_proficiency',$record) && !empty($record['computer_proficiency'])){ ?>
                                                          <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['computer_proficiency'][0]['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                          <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$record['computer_proficiency'][0]['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                <?php } ?>
                                                        <small class="text-danger"></small>
                                                  </div>
                                                     
                                              </div>
                                              <div class="col-md-2">
                                                  <div class="input-group">
                                                    <button type="button" name="add_com_pro" id="add_com_pro" class="btn btn-success" value="1"><?php echo lang('nes_add'); ?></button>                                  
                                                  </div>
                                              </div>
                                              
                                          </div>
                                          
                                          <?php if(isset($record['computer_proficiency']) && count($record['computer_proficiency'])>1){ 
                                          foreach($record['computer_proficiency'] as $key => $val){ 
                                              if($key == 0){
                                              continue;
                                            }
                                              $com_pro_id = $key+1;
                                        ?>
                                              
                                            <div class="form-row mt-3 float-left dynamic-added" id="com-pro-div-<?php echo $com_pro_id; ?>">
                                                <div class="col-md-4 mt-3"><div class="input-group" >
                                                    <input type="text" name="com_pro_title[][title]" placeholder="" class="form-control validate com-pro-title-list" value="<?php echo set_value('', $val['title'])?>"  />
                                                 </div>
                                             </div>
                                             <div class="col-md-6 mt-3">
                                                <div class="input-group" >
                                                  <input type="hidden" name="com_pro_hidden[][doc]" value="<?php echo set_value('', $val['doc'])?>"  />
                                                    <input class="form-control validate checkSize100KB1 uploadDoc1" name="com_pro_upload[]" type="file">
                                                    <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $val['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                    <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$val['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                    <small class="text-danger"></small>
                                                 </div>
                                                 
                                             </div>
                                             <div class="col-md-2 mt-3"><div class="input-group">
                                                 <button type="button" name="remove" id="<?php echo $com_pro_id; ?>" class="btn btn-danger btn_com_pro_remove" value="<?php echo $com_pro_id; ?>">X</button>
                                             </div>
                                           </div>
                                         </div>
                                    <?php } } ?>
                                           
                                      </div> 
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_awards_publication'); ?> </label>
                                      <div class="col-md-8" id="dynamic_award">
                                        <div class="form-row mt-3 float-left">
                                              <div class="col-md-4">
                                                  <div class="input-group" >
                                                        <input type="text" name="award_title[][title]"  placeholder="" class="form-control validate award-title-list form-block" value="<?php echo set_value('', (isset($record['awards']) && !empty($record['awards'])) ? $record['awards'][0]['title'] : '')?>" /> 
                                                  </div>
                                              </div>
                                              <div class="col-md-6">
                                                  <div class="input-group" >
                                                      <input type="hidden" name="award_hidden[][doc]" value="<?php echo set_value('', (isset($record['awards']) && !empty($record['awards'])) ? $record['awards'][0]['doc'] : '')?>" />
                                                        <input class="form-control validate form-block checkSize100KB1 uploadDoc1" name="award_upload[]" type="file"> 
                                                        <?php if($record && array_key_exists('awards',$record) && !empty($record['awards'])){ ?>
                                                          <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['awards'][0]['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                          <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$record['awards'][0]['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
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
                                                    <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $val['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                    <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$val['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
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
                                      <label class="form-label col-md-4"><?php echo lang('nes_past_experience'); ?> <em>*</em></label>
                                      

                                          <table class="table table-bordered table-striped" id="dynamic_exp">
                                            <tr>
                                              <th>Org Name*</th>
                                              <th>Designation*</th>
                                              <th>From Date*</th>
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
                                                <input type="date" name="from_date[][title]" id="from_date0" placeholder="From Date" class="form-control validate experience-title-list form-block" value="<?php echo set_value('', (isset($record['past_experience']) && !empty($record['past_experience'])) ? $record['past_experience'][0]['from_date'] : '')?>" onchange="getTotalExp()" />
                                              </td>
                                              <td>
                                                <input type="date" name="to_date[][title]" id="to_date0" placeholder="To Date" class="form-control validate experience-title-list form-block" value="<?php echo set_value('', (isset($record['past_experience']) && !empty($record['past_experience'])) ? $record['past_experience'][0]['to_date'] : '')?>" onchange="getTotalExp()" />
                                              </td>
                                              <td>
                                                <input type="hidden" name="experience_hidden[][doc]" value="<?php echo set_value('', (isset($record['past_experience']) && !empty($record['past_experience'])) ? $record['past_experience'][0]['doc'] : '')?>"/>
                                                        <input class="form-control validate <?php if(!isset($record['past_experience'])){?> experience-title-list <?php }?> form-block checkSize100KB1 uploadDoc1" name="experience_upload[]" type="file" > 
                                                        <?php if($record && array_key_exists('past_experience',$record) && !empty($record['past_experience'])){ ?>
                                                          <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['past_experience'][0]['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                          <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$record['past_experience'][0]['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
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
                                            <input type="date" name="from_date[][title]" onchange="getTotalExp()" id="from_date<?=$key?>" placeholder="From Date" class="form-control validate experience-title-list form-block" value="<?php echo set_value('', $val['from_date'])?>" />
                                          </td>
                                          <td>
                                             <input type="date" name="to_date[][title]" onchange="getTotalExp()" id="to_date<?=$key?>" placeholder="To Date" class="form-control validate experience-title-list form-block" value="<?php echo set_value('', $val['to_date'])?>" />
                                          </td>
                                          <td>
                                             <input type="hidden" name="experience_hidden[][doc]" value="<?php echo set_value('', $val['doc'])?>"/> 
                                                    <input class="form-control validate checkSize100KB1 uploadDoc1" name="experience_upload[]" type="file">
                                                    <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $val['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                                    <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$val['doc'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                                    <small class="text-danger"></small>
                                                    
                                          </td>
                                          <td>
                                             <button type="button" name="remove" id="<?php echo $exp_id; ?>" class="btn btn-danger btn_exp_remove3" value="<?php echo $exp_id; ?>">X</button>
                                          </td>

                                        </tr>

                                              
                                       
                                    <?php } } ?>
                                           
                                           </table> 
                                           <span id="pasterror" class="text-danger"></span>
                                      
                                  </div> 
                                  
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_experience'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-experience">
                                            <input class="form-control validate" type="text" name="experience" readonly="" id="experience" placeholder="" value="<?php echo set_value('experience', isset($record['experience']) ? $record['experience'] : '')?>"> 
                                       
                                      </div>
                                  </div>
                                  
                                  
                                  
                                  
                                  <?php //print_r(array_key_exists('have_membership',$record)); exit; ?>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_have_membership'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-have_membership">
                                         <!-- <input type="radio" id="yes" name="have_membership" value="yes" 
                                         <?php if(isset($record['have_membership']) && $record['have_membership']=='yes')  { echo "checked"; } ?>>
                                        <label for="yes">Yes</label> &nbsp;
                                        <input type="radio" id="no" name="have_membership" value="no"
                                       <?php if(array_key_exists('have_membership',$record)  && $record['have_membership']=='no') { echo "checked"; } ?>>
                                        <label for="no">No</label>-->

                                        <select class="form-control" id="yes" name="have_membership">
                                          <option value="">-Select-</option>
                                          <option value="yes" <?php if(isset($record['have_membership']) && $record['have_membership']=='yes')  { echo "selected"; } ?>>Yes</option>
                                          <option value="no" <?php if(array_key_exists('have_membership',$record)  && $record['have_membership']=='no') { echo "selected"; } ?>>No</option>
                                        </select>


                                      </div>
                                  </div> 
                                  
                                  <div id="mem_det_div" <?php if(array_key_exists('have_membership',$record)  && $record['have_membership']=='no'): ?> style="display:none;"<?php endif; ?>>
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo 'Enter membership details';//lang('nes_have_membership_detail'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-membership_details">
                                       <textarea class="form-control validate" name="membership_details" placeholder="" value="<?php echo set_value('membership_details', isset($record['membership_details']) ? $record['membership_details'] : '')?>"><?php echo set_value('membership_details', isset($record['membership_details']) ? $record['membership_details'] : '')?></textarea>
                                      </div>
                                  </div>
                                  </div>
                                  
                                  
                                  
                                <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_pastexp_in_research'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-have_past_exp_research">
                                          
                                        <!--  <input type="radio" id="yes" name="have_past_exp_research" value="yes" 
                                         <?php if(isset($record['have_pastexp_in_research']) && $record['have_pastexp_in_research']=='yes')  { echo "checked"; } ?>>
                                        <label for="yes">Yes</label> &nbsp;
                                        <input type="radio" id="no" name="have_past_exp_research" value="no"
                                       <?php if(array_key_exists('have_pastexp_in_research',$record)  && $record['have_pastexp_in_research']=='no') { echo "checked"; } ?>>
                                        <label for="no">No</label>-->

                                        <select class="form-control" id="yes" name="have_past_exp_research">
                                          <option value="">-Select-</option>
                                          <option value="yes" <?php if(isset($record['have_pastexp_in_research']) && $record['have_pastexp_in_research']=='yes')  { echo "selected"; } ?>>Yes</option>
                                          <option value="no" <?php if(array_key_exists('have_pastexp_in_research',$record)  && $record['have_pastexp_in_research']=='no') { echo "selected"; } ?>>No</option>
                                        </select>

                                             
                                      
                                                        
                                      </div>
                                  </div> 
                                  
                                  <div id="past_research_exp_detail_div" <?php if(array_key_exists('have_pastexp_in_research',$record)  && $record['have_pastexp_in_research']=='no'): ?> style="display:none;"<?php endif; ?>>
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo 'Enter experience in research details';//lang('nes_pastexp_in_research_detail'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-past_research_exp_detail">
                                       <textarea class="form-control validate" name="past_research_exp_detail" placeholder="" value="<?php echo set_value('past_research_exp_detail', isset($record['pastexp_in_research_details']) ? $record['pastexp_in_research_details'] : '')?>"><?php echo set_value('past_research_exp_detail', isset($record['pastexp_in_research_details']) ? $record['pastexp_in_research_details'] : '')?></textarea>
                                      </div>
                                  </div>
                                  </div>

                                <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_pastexp_in_consultancy'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-have_past_exp_consultancy">
                                          <!-- <input type="radio" id="yes" name="have_past_exp_consultancy" value="yes" 
                                         <?php if(isset($record['have_pastexp_in_consultancy']) && $record['have_pastexp_in_consultancy']=='yes')  { echo "checked"; } ?>>
                                        <label for="yes">Yes</label> &nbsp;
                                        <input type="radio" id="no" name="have_past_exp_consultancy" value="no"
                                       <?php if(array_key_exists('have_pastexp_in_consultancy',$record)  && $record['have_pastexp_in_consultancy']=='no') { echo "checked"; } ?>>
                                        <label for="no">No</label>-->

                                        <select class="form-control" id="yes" name="have_past_exp_consultancy">
                                          <option value="">-Select-</option>
                                          <option value="yes" <?php if(isset($record['have_pastexp_in_consultancy']) && $record['have_pastexp_in_consultancy']=='yes')  { echo "selected"; } ?>>Yes</option>
                                          <option value="no" <?php if(array_key_exists('have_pastexp_in_consultancy',$record)  && $record['have_pastexp_in_consultancy']=='no') { echo "selected"; } ?>>No</option>
                                        </select>
                                             
                                      
                                                        
                                      </div>
                                  </div> 
                                  
                                 <div id="pastexp_in_consultancy_div" <?php if(array_key_exists('have_pastexp_in_consultancy',$record)  && $record['have_pastexp_in_consultancy']=='no'): ?> style="display:none;"<?php endif; ?>>
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo 'Enter experience in consultancy details';//lang('nes_pastexp_in_consultancy_detail'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-pastexp_in_consultancy_detail">
                                       <textarea class="form-control validate" name="pastexp_in_consultancy_detail" placeholder="" value="<?php echo set_value('pastexp_in_consultancy_detail', isset($record['pastexp_in_consultancy_details']) ? $record['pastexp_in_consultancy_details'] : '')?>"><?php echo set_value('pastexp_in_consultancy_detail', isset($record['pastexp_in_consultancy_details']) ? $record['pastexp_in_consultancy_details'] : '')?></textarea>
                                      </div>
                                  </div>
                                  </div>
                                    
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_cv'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-cv">
                                        <div class="input-group" >
                                            <input class="form-control validate checkSize100KB1 uploadDoc1" id="cv" name="cv" type="file">
                                            <?php if($record && array_key_exists('cv',$record) && $record['cv'] != NULL){ ?>
                                              <?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['cv']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php */?>
                                             <a class="viewfile" href = "<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_individual___'.$record['cv'] ?>" title = "Download the document" ><i class="fa fa-file"></i></a>
                                        <?php } ?>
                                            <small class="text-danger"></small>
                                        </div> 
                                        
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo lang('nes_reference'); ?> <em>*</em></label>
                                      <div class="col-md-8" id="div-reference">
                                            <input class="form-control validate" type="text" name="reference" placeholder="" value="<?php echo set_value('reference', isset($record['reference']) ? $record['reference'] : '')?>"> 
                                       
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
  
  $(function (){
      
       $(".monthAndYear").datepicker({ 
                             format: "yyyy",
                             viewMode: "years", 
                             minViewMode: "years"
                     });
  });          
  $(document).ready(function () {
            $('#expert_area').multiselect();
        });



  $('#add_exp_new').click(function(){ 
      var is_valid = true; 
      var classArr = ["experience-title-list","experience-list"];
       
      is_valid = validate_field(classArr);
      var expe = parseInt($('#dynamic_exp button:last').attr('value'));  // increment variable for experience  
      var rowcnt = expe;
      
      if(is_valid){  
        expe++; 
        
        $('#dynamic_exp').append('<tr id="exp-div-'+expe+'"><td><input type="text" name="experience_title[][title]" placeholder="Org Name" class="form-control validate experience-title-list form-block" value=""  /></td><td><input type="text" name="designation[][title]" placeholder="Designation" class="form-control validate experience-title-list form-block" value="" /></td><td><input type="date" id="from_date'+rowcnt+'" name="from_date[][title]" onchange="getTotalExp()" placeholder="From Date" class="form-control validate experience-title-list form-block" value="" /></td><td><input type="date" id="to_date'+rowcnt+'" name="to_date[][title]" placeholder="To Date" onchange="getTotalExp()" class="form-control validate experience-title-list form-block" value="" /></td><td><input type="hidden" name="experience_hidden[][doc]" value=""/><input class="form-control experience-title-list validate form-block checkSize100KB uploadDoc" name="experience_upload[]" type="file" ><small class="text-danger"></small></td><td><button type="button" name="remove" id="'+expe+'" class="btn btn-danger btn_exp_remove3"  value="'+expe+'">X</button></td></tr>');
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
    
    $(document).on('click', '.btn_exp_remove3', function(){  	
			var btn_exp_id = $(this).attr("id");	
			$('#exp-div-'+btn_exp_id+'').remove(); 
			getTotalExp();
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
            
            if((to_date[i].value>today || from_date[i].value>today) && to_date[i].value!='' && from_date[i].value!='')
            {
                $('#pasterror').html('Date must be less than today');
                
                $('#from_date'+i).val('');
                $('#to_date'+i).val('');
                return false;
                
            }
            
            var Difference_In_Time = date2.getTime() - date1.getTime();   
            days = Difference_In_Time / (1000 * 3600 * 24); 
            tot_days = tot_days + days;
          }
          var years = ((tot_days)/365).toFixed(2);
          $('#experience').val(years);
          $('#experience').attr('readonly',true);
          $('#pasterror').html('');
    } 
  </script>

<script>
$("#dob").blur(function(e){
    var dt = $(this).val();
    //alert(dt);
    $('#dterr').html('');
    $('#dterr').next(".text-danger").html('').show();
    
    var today = new Date();
    var dd = String(today.getDate()).padStart(2, '0');
    var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
    var yyyy = today.getFullYear();
    
    today = yyyy + '-' + mm + '-' + dd;
    
    if(today <= dt)
    {
        //$('#dterr').html('Please select valid date.');
        $('#dterr').next(".text-danger").html('Please select valid date.').show();
        //$(this).val('');
    }
});
    $("#dob").keypress(function(e){
         e.preventDefault();
    });
    $(function() {
          $( "#dob" ).datepicker({  
              maxDate: '0', 
              format: 'dd-mm-yyyy'
          });
        });
        
        
        
        
        
    /*$("#dob").datepicker({ maxDate: '0', format: 'yyyy-mm-dd',
        onSelect: function(dateText, inst) {
            alert('on select triggered');
        }
    });    */
       /* $(function () {
    	    $("#dob").datepicker({
    	        format: 'yyyy-mm-dd',
    	        //maxDate: "-1d",
    	        'option', {minDate: 0, maxDate: '2021-01-01' }
    	        //minDate: new Date(2007, 6, 12)
    	    });
	});*/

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