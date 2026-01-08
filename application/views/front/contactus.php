<style type="text/css">
  #preloader-loader {
position: fixed;
top: 0;
left: 0;
right: 0;
bottom: 0;
z-index: 9999;
overflow: hidden;
background: rgba(0,0,0,0.5);
}

#preloader-loader:before {
content: "";
position: fixed;
top: calc(50% - 30px);
left: calc(50% - 30px);
border: 6px solid #f2f2f2;
border-top: 6px solid #c80032;
border-radius: 50%;
width: 60px;
height: 60px;
-webkit-animation: animate-preloader 1s linear infinite;
animation: animate-preloader 1s linear infinite;
}
</style>
<div id="preloader-loader" style="display:none;"></div>
<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>/assets/front/images/banner/agriculture-banner.jpg);">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col banner-content">
          <div class="banner-heading">
            <h1 class="banner-title"> <?php  if($this->session->userdata('nabcons_site_language')=='EN'){  
                echo 'Contact Us';
                }else{  
                  echo 'संपर्क करें';
              } ?>
              
            </h1>
            <div class="inner-breadcrumb">
              <ol class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>"> <?php  if($this->session->userdata('nabcons_site_language')=='EN'){  
                echo 'Home';
                }else{  
                  echo 'होम';
              } ?></a></li>
                <li><?php  if($this->session->userdata('nabcons_site_language')=='EN'){  
                echo 'Contact Us';
                }else{  
                  echo 'संपर्क करें';
              } ?>
              </li>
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
 
    <script src='https://www.google.com/recaptcha/api.js'></script>
<div class="wrapper inner-body">
     
     <div class="ts-form" id="ts-form">
        <div class="container">
           <div class="row">
            <div class="col-lg-12">
              
               <?php if ($this->session->flashdata('error_message') != "")  { ?>
          <div class="alert alert-danger alert-dismissable p-10">
            <i class="fa fa-ban"></i>
            <button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
            <b>Alert!</b> <?php echo $this->session->flashdata('error_message'); ?>          </div>
            <?php } ?>
            <?php if ($this->session->flashdata('success_message') != "") { ?>
            <div class="alert alert-success alert-dismissable">
              
              <button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
              <b>Success!</b> <?php echo $this->session->flashdata('success_message'); ?>          </div>
              <?php }  ?>
            </div>
              <div class="col-lg-8">
                  <h3> 
                    <?php
                            if($this->session->userdata('nabcons_site_language')=='EN'){
                            echo 'Fill this form to connect with our experts';}else{echo  'हमारे विशेषज्ञों से जुड़ने के लिए इस फ़ॉर्म को भरें'; } ?>
               </h3>
                 <form  method="post" action="" name="frm-tender" onsubmit="return validateForm()">

                  <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">  

                    <div class="error-container"></div>
                    <div class="row">
                       <div class="col-lg-4">
                          <div class="form-group">
                             <select class="form-control form-name" id="prefix" name="prefix" type="text" >
                               <option value=""><?php
                            if($this->session->userdata('nabcons_site_language')=='EN'){
                            echo 'Select Title';}else{echo  'शीर्षक का चयन करें'; } ?>*</option>
                               <option <?php echo set_select('prefix','Mr.'); ?>   value="Mr.">Mr.</option>
                               <option  <?php echo set_select('prefix','Mrs.'); ?> value="Mrs.">Mrs.</option>
                               <option <?php echo set_select('prefix','Miss.'); ?> value="Miss.">Miss.</option>
                               <option  <?php echo set_select('prefix','Dr.'); ?> value="Dr.">Dr.</option>
                             </select>
                             <span class="error_msg"> <?php echo form_error('prefix'); ?></span>
                          </div>
                       </div>
                       <div class="col-lg-8">
                          <div class="form-group">
                             <input class="form-control form-name" id="name" name="name"  placeholder="<?php
               if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo 'Enter Name';}else{echo  'नाम दर्ज'; } ?>*"  type="text"  value="<?php echo set_value('name');?>" maxlength="40" minlength="1">
                             <span class="error_msg"><?php echo form_error('name'); ?></span>
                          </div>
                       </div>
                       <!-- Col end-->
                       <div class="col-lg-12">
                          <div class="form-group">
                             <input class="form-control form-name" id="company_name" name="company_name" placeholder="<?php
               if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo 'Enter Company Name';}else{echo  'कंपनी का नाम दर्ज करें'; } ?>"  value="<?php echo set_value('company_name');?>" type="text"  maxlength="40" minlength="1" >
                               
                          </div>
                       </div>
                       <!-- Col end-->
                       <div class="col-lg-12">
                          <div class="form-group">
                             <input class="form-control form-website" id="email" name="email"  placeholder="<?php
               if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo 'Email Id';}else{echo  'ईमेल आईडी'; } ?>*"  type="text"   value="<?php echo set_value('email');?>">
                               <span class="error_msg"> <?php echo form_error('email'); ?></span>
                          </div>
                       </div>
                       
                       <div class="col-lg-12">
                          <div class="form-group">
                             <textarea class="form-control form-message required-field"   name="address"    id="address"    placeholder="<?php
               if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo 'Address';}else{echo  'पता'; } ?>"  rows="6"><?php echo set_value('address');?></textarea>
                             
                          </div>
                       </div>
                       <!-- Col 12 end-->
                       <div class="col-lg-6">
                          <div class="form-group">
                             <select class="form-control form-name" id="country" name="country"   >
                               <option value=""><?php
               if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo 'Select Country';}else{echo  'देश चुनिए'; } ?>*</option>
                               <?php foreach($arr_country as $key => $value){ ?>
                                <option <?php echo set_select('country',$value['id']); ?>  value="<?php echo $value['id']; ?> "><?php echo $value['name']; ?> </option>
                               <?php } ?>
                               
                             </select>
                              <span class="error_msg"><?php echo form_error('country'); ?></span>
                          </div>
                       </div>
                       <div class="col-lg-6">
                          <div class="form-group">
                              
                             <select class="form-control form-name" id="state" name="state" type="text" >
                               <option value=""><?php
                     if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo 'Select State';}else{echo  'राज्य चुनें'; } ?>*</option>
                                 <?php foreach($arr_state as $key => $value){ ?>
                                <option <?php echo set_select('state',$value['id']); ?>  value="<?php echo $value['id']; ?> "><?php echo $value['name']; ?> </option>
                               <?php } ?>
                                <span id="stateappend"></span>
                             </select>
                             
                              <span class="error_msg"><?php echo form_error('state'); ?></span>
                              <input type="hidden" value="<?php echo set_value('state'); ?>" id="oldstate">
                          </div>
                       </div>
                       <div class="col-lg-6">
                         <div class="form-row">
                            <div class="form-group col-md-6">
                              <input class="form-control numberOnlyValidation" id="isd" name="isd" placeholder="<?php
               if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo 'ISD';}else{echo  'आईएसडी'; } ?>" maxlength="3" value="<?php echo set_value('isd');?>"  type="text" >
                            </div>
                            <div class="form-group col-md-6">
                              <input class="form-control numberOnlyValidation" id="std" name="std" placeholder="<?php
               if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo 'STD';}else{echo  'एस टी डी'; } ?>"  maxlength="4" value="<?php echo set_value('std');?>" type="text" >
                            </div>
                         <!--    <div class="form-group col-md-6">
                              <input class="form-control numberOnlyValidation" id="fax" name="fax" placeholder="<?php
               if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo 'FAX';}else{echo  'फैक्स'; } ?>"  value="<?php echo set_value('fax');?>" type="text" >
                            </div> -->
                            <span class="text-danger" id="isd_error" ><?php echo form_error('isd'); ?></span>
                          <span class="text-danger" id="std_error" ><?php echo form_error('std'); ?></span>
                         <!--  <span class="text-danger" id="fax_error" ><?php echo form_error('fax'); ?></span> -->
                          </div>
                          
                       </div>
                       <div class="col-lg-6">
                          <div class="form-group">
                             <input class="form-control numberOnlyValidation" id="mobile_no" name="mobile_no" placeholder="<?php
               if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo 'Mobile No';}else{echo  'मोबाइल न'; } ?>*" type="text"  value="<?php echo set_value('mobile_no');?>" >
                              <span class="error_msg"><?php echo form_error('mobile_no'); ?></span>
                          </div>
                       </div>

                      <div class="col-lg-12">
                          <div class="form-group">
                             <textarea class="form-control" id="message"  name="message" placeholder="<?php if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo 'Your Message';}else{echo  'आपका सन्देश'; } ?>*"   rows="6"><?php echo set_value('message');?></textarea>
                             <span class="error_msg"><?php echo form_error('message'); ?> </span>
                          </div>
                       </div>

                       <!-- <div class="col-lg-12">
                          <div class="form-group">
                           <textarea class="form-control form-message required-field" id="message" name="message" placeholder="Your Message" rows="8" spellcheck="false"></textarea>
                         </div>
                       </div> -->

                       <div class="col-sm-12 mb-3">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="gridCheck1"   name="register_newslter"  value="yes">
                          <label class="form-check-label" for="gridCheck1">
                            <?php if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo 'I would like to register for NABCONS\' periodical newsletter';}else{echo  'मैं NABCONS के आवधिक समाचार पत्र के लिए पंजीकरण करना चाहूंगा'; } ?>"
                          </label>
                        </div>
                      </div>

                      <div class="col-lg-12">
                         <div class="form-row">
                            <div class="form-group col-md-4 capcha">
                              <!-- <img src="images/capcha.jpg" alt="img"> -->
                                <!--<div class="g-recaptcha" data-sitekey="<?php echo $this->config->item('google_key'); ?>"></div> -->
                                <div class="g-recaptcha" data-sitekey="6LenS0IpAAAAALSba651POeXTbgOu9f20xX8W8_Y"></div>
                            </div>
                         <!--    <div class="form-group col-md-5">
                              <input class="form-control" id="g-recaptcha-response" name="g-recaptcha-response" placeholder="Enter Capcha Code" type="text" >
                            </div> -->
                            <div class="form-group col-md-3">                                
                              <!--   <input type="submit" name="submit" class="btn btn-sm btn-primary" value="Reset">  -->
                            </div>
                          </div>
                       </div>

                    </div>
                    <!-- Form row end-->
                    <div class="text-left">
                       <input type="submit" name="submit" class="btn btn-sm btn-primary" value="submit"> 
                    </div>
                 </form>
                 <!-- Form end-->
              </div>

              <div class="col-lg-4">
                 <div class="contact-box info-box">
                  <div class="contact-info-right">
                      <h3> Corporate Office</h3>
                      <div class="ts-contact-info"><span class="ts-contact-icon float-left"><i class="icon icon-map-marker2"></i></span>
                         <div class="ts-contact-content">
                            <h3 class="ts-contact-title">Find Us</h3>
                            <p>24 Rajendra Place, 7th Floor, NABARD Building, New Delhi -110125</p>
                         </div>
                         <!-- Contact content end-->
                      </div>
                      <div class="ts-contact-info"><span class="ts-contact-icon float-left"><i class="icon icon-phone3"></i></span>
                         <div class="ts-contact-content">
                            <h3 class="ts-contact-title">Landline </h3>
                            <p><!--+91-11-25753410--> 011-4153 9355 / 25745102 / 25745103</p>
                         </div>
                         <!-- Contact content end-->
                      </div>
                      <div class="ts-contact-info last"><span class="ts-contact-icon float-left"><i class="icon icon-envelope"></i></span>
                         <div class="ts-contact-content">
                            <h3 class="ts-contact-title">Mail Us</h3>
                            <p>headoffice@nabcons.in</p>
                         </div>
                         <!-- Contact content end-->
                      </div>

                       <div class="ts-contact-info"><span class="ts-contact-icon float-left"><i class="icon icon-map-marker2"></i></span>
                         <div class="ts-contact-content">
                            <h3 class="ts-contact-title mt-3"><a href="<?php echo base_url(); ?>zonaloffice" class="text-white"> View Other Offices</a></h3>
                            
                         </div>
                         <!-- Contact content end-->
                      </div>


                      <!-- <ul class="contact-info-social-links">
                         <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                         <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                         <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                         <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                         <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                      </ul> -->
                   </div>
                </div>
              </div>
           </div>
        </div>
     </div>
  </div>
  
  
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  
  <script>
function validateForm() 
{
    
    $("#isd_error").hide();
    $("#std_error").hide();
  //  $("#fax_error").hide();
    
 /* var fax = $('#fax').val();
  if (!(fax=== '' || fax ===null) )
  {
    var faxNum = $('#fax').val();
      
         var msg = '';
      <?php if($this->session->userdata('nabcons_site_language')=='EN'){ ?>
         msg = 'Please Enter Valid FAX No.';
      <?php }else{ ?>
        msg = 'कृपया मान्य FAX No. दर्ज करें' ;
      <?php }  ?>
    
            if((faxNum.length<4) || (faxNum.length>10)){
                  $('#fax_error').text(msg);
              $('#fax_error').show();
              return false;
            
             } 
          
  }
  */
  
  var isd = $('#isd').val();

  if (!(isd=== '' || isd ===null)) 
  {
    var isdNum = $('#isd').val();
      var msg = '';
      <?php if($this->session->userdata('nabcons_site_language')=='EN'){ ?>
         msg = 'Please Enter 3 Digit ISD No.';
      <?php }else{ ?>
        msg = 'कृपया ISD no.  के लिए 3 अंक दर्ज करें.';
      <?php }  ?>
    
            if(isdNum.length>3 ||isdNum.length<3)
            {
              $('#isd_error').text(msg);
              $('#isd_error').show();
              return false;
          
             } 
        
  }
  
  
  var std = $('#std').val();
 
  if (!(std=== '' || std ===null) )
  {
    var stdNum = $('#std').val();
        

      var msg = '';
      <?php if($this->session->userdata('nabcons_site_language')=='EN'){ ?>
         msg = 'Please Enter 4 Digit for STD No.';
      <?php }else{ ?>
        msg = 'कृपया STD No. के लिए 4 अंक दर्ज करें।';
      <?php }  ?>
    
            if(stdNum.length>4 ||stdNum.length<4){
                  $('#std_error').text(msg);
              $('#std_error').show();
              return false;
          
             } 
            
  }
  
}
</script>
