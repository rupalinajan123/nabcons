<?php 
$this->load->view('front/front_header');
?>
<div class="signup-step-container project_details">
      <div class="wizard">
          <form role="form" method="post" action="<?php echo base_url();?>nlms/externaluserlead" enctype="multipart/form-data" onsubmit="return validateForm()">
            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> 
    
              <div class="tab-content" id="main_form">
                  <div class="tab-pane active" role="tabpanel" id="activity-chart">
                      <div class="container">
                          <div class="row align-item-center justify-content-center">
                              <div class="col-md-8 termtabbox">
                                  <?php 
 		   if ($msg != ""   )
            { ?> 
                  <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                <h4><i class="icon fa fa-ban"></i> Alert!</h4>
               <?php  echo $msg;?>
              </div>
            <?php } ?>
                                  <?php //$this->load->view('front/alert'); ?>
                                <!--alert-->
                                <?php if ($this->session->flashdata('error_message') != "") { ?>
                                <div class="alert alert-danger alert-dismissable p-10">
                                    <i class="fa fa-ban"></i>
                                    <button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
                                    <b>Alert!</b>
                                    <?php echo $this->session->flashdata('error_message'); ?>
                                </div>
                                <?php } ?>
                                <?php if ($this->session->flashdata('success_message') != "") { ?>
                                <div class="alert alert-success alert-dismissable">
                                    <i class="fa fa-ban"></i>
                                    <button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
                                    <b>Alert!</b>
                                    <?php echo $this->session->flashdata('success_message'); ?>
                                </div>
                                <?php }  ?>
                                <!--alert-->
                                <h4 class="project-title"><?php echo $this->lang->line("nlms_external_user_lead");?></h4>
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo $this->lang->line("nlms_name");?> <em>*</em></label>
                                      <div class="col-md-8">
                                          <input type="text" name="name" id="name" class="form-control" placeholder="Name" value="<?php echo set_value('name'); ?>" >
                                          <div class="text-danger"><?php echo form_error('name');?></div>
                                          <span class="text-danger" id="name_error" style="display:none"></span>
                                      </div>
                                  </div>
                                  
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo $this->lang->line("nlms_email");?> <em>*</em></label>
                                      <div class="col-md-8">
                                          <input type="text" name="emailid" id="emailid" class="form-control" placeholder="Email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$" value="<?php echo set_value('emailid'); ?>" >
                                          <div class="text-danger"><?php echo form_error('emailid');?></div>
                                          <span class="text-danger" id="emailid_error" style="display:none"></span>
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo $this->lang->line("nlms_mobile");?> <em>*</em></label>
                                      <div class="col-md-8">
                                          <input type="text" name="mobile" id="mobile" class="form-control" placeholder="Mobile Number"  value="<?php echo set_value('mobile'); ?>" >
                                          <div class="text-danger"><?php echo form_error('mobile');?></div>
                                          <span class="text-danger" id="mobile_error" style="display:none"></span>
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo $this->lang->line("nlms_sector_or_area_of_operation");?> <em>*</em></label>
                                      <div class="col-md-8">
                                          <select name="core_sector_business" id="core_sector_business" class="form-control" >
                                            <option value="">Select Core Sector of Business</option>
                                            <option value="Agriculture" <?php if(isset($_POST['core_sector_business']) && $_POST['core_sector_business'] == "Agriculture") {echo 'selected' ; }?>>Agriculture</option>
                                            <option value="AH" <?php if(isset($_POST['core_sector_business']) && $_POST['core_sector_business'] == "AH") {echo 'selected' ; }?> >Animal Husbandry</option>
                                            <option value="FP" <?php if(isset($_POST['core_sector_business']) && $_POST['core_sector_business'] == "FP") {echo 'selected' ; }?>>Food Processing</option>
                                            <option value="Infrastructure" <?php if(isset($_POST['core_sector_business']) && $_POST['core_sector_business'] == "Infrastructure") {echo 'selected' ; }?>>Infrastructure (Civil)</option>
                                            <option value="CC" <?php if(isset($_POST['core_sector_business']) && $_POST['core_sector_business'] == "CC") {echo 'selected' ; }?>>Climate Change</option>
                                            <option value="SES" <?php if(isset($_POST['core_sector_business']) && $_POST['core_sector_business'] == "SES") {echo 'selected' ; }?>>Socio-economic studies</option>
                                            <option value="SL" <?php if(isset($_POST['core_sector_business']) && $_POST['core_sector_business'] == "SL") {echo 'selected' ; }?>>Skills for livelihood</option>
                                            <option value="Banking" <?php if(isset($_POST['core_sector_business']) && $_POST['core_sector_business'] == "Banking") {echo 'selected' ; }?>>Banking others (kindly mention)</option>
                                            <option value="IT Consultancy" <?php if(isset($_POST['core_sector_business']) && $_POST['core_sector_business'] == "IT Consultancy") {echo 'selected' ; }?>>IT Consultancy</option>
                                    
                                          </select>
                                          <div class="text-danger"><?php echo form_error('core_sector_business');?></div>
                                          <span class="text-danger" id="core_sector_business_error" style="display:none"></span>
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                          <label class="form-label col-md-4"><?php echo $this->lang->line("nlms_type_of_service");?> <em>*</em></label>
                                      <div class="col-md-8">
                                          <select name="type_of_service" id="type_of_service" class="form-control" >
                                            <option value="">Select Type of Service</option>
                                            <option value="DPR" <?php if(isset($_POST['type_of_service']) && $_POST['type_of_service'] == "DPR") {echo 'selected' ; }?>>DPR</option>
                                            <option value="ME" <?php if(isset($_POST['type_of_service']) && $_POST['type_of_service'] == "ME") {echo 'selected' ; }?>>ME</option>
                                            <option value="IA" <?php if(isset($_POST['type_of_service']) && $_POST['type_of_service'] == "IA") {echo 'selected' ; }?>>IA</option>
                                            <option value="SAP" <?php if(isset($_POST['type_of_service']) && $_POST['type_of_service'] == "SAP") {echo 'selected' ; }?>>SAP</option>
                                            <option value="others" <?php if(isset($_POST['type_of_service']) && $_POST['type_of_service'] == "others") {echo 'selected' ; }?>>others</option>
                                            
                                          </select>
                                  <div class="text-danger"><?php echo form_error('type_of_service');?></div>
                                  <span class="text-danger" id="type_of_service_error" style="display:none"></span>
                                      </div>
                                  </div>
                                  
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo $this->lang->line("nlms_lead_description");?> <em>*</em></label>
                                      <div class="col-md-8">
                                          <textarea type="text" placeholder="Lead Description" id="lead_description" name="lead_description" class="form-control" value="<?php echo set_value('lead_description'); ?>" ><?php echo set_value('lead_description'); ?></textarea>
                                          <div class="text-danger"><?php echo form_error('lead_description');?></div>
                                          <span class="text-danger" id="lead_description_error" style="display:none"></span>
                                      </div>
                                  </div>
                                  
                                  <div class="row rm-2">
                                 <div class="col-md-5">
                                <div class="form-group">
                                          <label for="document" class="form-label col-md-4">
                                            Document<font color="red">*</font>
                                          </label>
                                          
                                              <input type="file" name="image[]" id="document" class="form-control">
                                              <span class="text-danger" id="document_error" style="display:none"></span>
                                </div>
                                 </div>
                                   <div class="col-md-6">
                                  <div class="form-group">
                                          <label for="document" class="form-label">
                                            Document About<font color="red">*</font>
                                          </label>
                                         
                                              <input type="text" placeholder="Enter Document About" name="image_document_about[]" class="form-control" id="document_about" value="<?php echo set_value('document_about'); ?>" >
                                              <span class="text-danger" id="document_about_error" style="display:none"></span>
                                           
                                  </div>
                                   </div>
                                      <div class="col-md-1 mt-4"  >
                                        <a href="javascript:void(0);" class="btn btn-success appendleads1 "><span class="fa fa-plus"></span></a> 
                                        </div>
                                  </div>
                                <div class="form-group row addtr">
                                 <!--<div class="form-group addtr"></div>-->
                                </div>
                                
                                  
                                  <div class="form-group row">
                                      <label class="form-label col-md-4"><?php echo $this->lang->line("nlms_lead_link");?> <em></em></label>
                                      <div class="col-md-8">
                                          <input type="url" name="link" id="link" class="form-control" pattern="https?://.+" value="<?php echo set_value('link'); ?>">
                                      </div>
                                  </div>
                                  
                                  <div class="form-group row">
                                    <label class="form-label col-md-4"> <em></em></label>
                                    <div class="col-md-8">
                                        <span id="captImg"><?php echo $captchaImg; ?></span>
                                            <a style="margin-left:5px; color: #fff;" class="btn btn-primary refreshCaptcha"><i class="fa fa-refresh"></i></a>
                                            <input type="text" name="captcha" id="captcha" autocomplete="off" value="" placeholder="Submit the word you see above" style="margin-top:8px;" />
                                            <span class="text-danger" id="captcha_error" style="display:none"></span>
                                    </div>
                                  </div>
                                
                                  <div class="text-center mt-5 btn-grp">
                                      <button type="submit" class="btn btn-primary next-step btn-sm" name="submit"><?php echo $this->lang->line("nlms_submit");?></button>
                                    
                                  </div>
                              </div>
                          </div>
                      </div>

                  </div>
                  <!-- End of Project activity Chart tab -->
              </div>
          </form>
      </div>
    </div>
<br><br><br>
<?php
$this->load->view('front/front_footer');
?>

<script src="<?php echo base_url(); ?>js/jquery.min.js"></script>
      
 <script>
      $(document).ready(function(){
        $('.refreshCaptcha').on('click', function(){
       
            $.get('<?php echo base_url().'nlms/refresh'; ?>', function(data){
                $('#captImg').html(data);
            });
        });
      });
      
      
      
      $(document).ready(function()
  {
      var countLeads = 1;   
      $(".appendleads1").click(function(){

        //$(".addtr").after('<div class="form-group rm-' + countLeads + '"> <div class="custom-file"><input type="file" name="image[]"  class="imagecls custom-file-label" required/>  <label  for="exampleInputFile">Choose file</label><div class="custom-file"><input type="text" name="image_document_about[]" placeholder="Enter Document About" class="custom-file-label" required/>  <label  for="exampleInputFile">Choose file</label></div><div class="" style="float: right;"><a href="javascript:void(0);" class="btn btn-danger removeleads1" data-id="' + countLeads + '"><span class="fa fa-minus"></span></a></div></div><span class="file_error_image"></span></div>');
        //$(".addtr").after('<span class="row rm-' + countLeads + '"><div class="form-group row"><label for="document" class="form-label col-md-4">Document<font color="red">*</font></label><div class="col-md-7"><input type="file" name="image[]" id="document" class=""><span class="text-danger" id="document_error" style="display:none"></span></div><div class="col-md-1" ><a href="javascript:void(0);" class="btn btn-success appendleads1 "><span class="fa fa-plus"></span></a></div></div><div class="form-group row"><label for="document" class="form-label col-md-4">Document About<font color="red">*</font></label><div class="col-md-7"><input type="text" placeholder="Enter Document About" name="image_document_about[]" class="form-control" id="document_about"  value="<?php //echo set_value('document_about'); ?>" ><span class="text-danger" id="document_about_error" style="display:none"></span></div><div class="col-md-1"><div class="" style="float: right;"><a href="javascript:void(0);" class="btn btn-danger removeleads1" data-id="' + countLeads + '"><span class="fa fa-minus"></span></a></div></div></div></span>');
        // $(".addtr").after('<div class="form-group row rm-' + countLeads + '"><label for="document" class="form-label col-md-4">Document<font color="red">*</font></label><div class="col-md-7"><input type="file" name="image[]" id="document" class=""><span class="text-danger" id="document_error" style="display:none"></span><?php if(!empty($arr_data)){ ?><br/><img src="<?php echo base_url(); ?>uploads/leads/internal/<?php echo $arr_data[0]['document']; ?>"><input type="hidden" name="old_document" id="old_document" value="<?php //echo $arr_data[0]['document']; ?>"><?php } ?></div><div class="col-md-1" ><a href="javascript:void(0);" class="btn btn-success appendleads1 "><span class="fa fa-plus"></span></a></div></div><div class="form-group row rm-' + countLeads + '"><label for="document" class="form-label col-md-4">Document About<font color="red">*</font></label><div class="col-md-8"><input type="text" placeholder="Enter Document About" name="image_document_about[]" class="form-control" id="document_about"  value="<?php echo set_value('document_about'); ?>" ><span class="text-danger" id="document_about_error" style="display:none"></span></div></div>');
        //$(".addtr").after('hi');
        $(".addtr").after('<div class="row rm-' + countLeads + '"><div class="col-md-5"><div class="form-group"><label for="document">Document<font color="red">*</font></label><br/><input type="file" name="image[]"  class="imagecls form-control" required/></div></div><div class="col-md-6"><div class="form-group"><label for="document">Document About<font color="red">*</font></label><input type="text" name="image_document_about[]" placeholder="Enter Document About" class="form-control" required/></div></div><div class="col-md-1"><div class="" style="float: right;"><a href="javascript:void(0);" class="btn btn-danger removeleads1 mt-4" data-id="' + countLeads + '"><span class="fa fa-minus"></span></a></div></div></div>');
        remove1();
        
        countLeads++;
      })

      function remove1(){
        $(".removeleads1").click(function(){
          var id = $(this).data('id');
          $(".rm-" + id).remove();
        })
      }
    });
</script>
    
    <script>
function validateForm() 
{

  $("#name_error").hide();
  $("#emailid_error").hide();
  $("#mobile_error").hide();
  $("#core_sector_business_error").hide();
  $("#type_of_service_error").hide();
  $("#lead_description_error").hide();
  $("#document_error").hide();
  $("#document_about_error").hide();
    
  var name = $('#name').val();
  if (name == '' || name ==null) 
  {
    $('#name_error').text('Please Enter Name.');
    $( "#name" ).focus();
    $('#name_error').show();
    return false;
  }
  
  
  var emailid = $('#emailid').val();
  if (emailid == '' || emailid ==null) 
  {
    $('#emailid_error').text('Please Enter Email Id.');
    $( "#emailid" ).focus();
    $('#emailid_error').show();
    return false;
  }
  
  
  var mobile = $('#mobile').val();
  if (mobile == '' || mobile ==null) 
  {
    $('#mobile_error').text('Please Enter Mobile Number.');
    $( "#mobile" ).focus();
    $('#mobile_error').show();
    return false;
  }
  
  var core_sector_business = $('#core_sector_business').val();
  if (core_sector_business == '' || core_sector_business ==null) 
  {
    $('#core_sector_business_error').text('Please Select Core Sector Business.');
    $( "#core_sector_business" ).focus();
    $('#core_sector_business_error').show();
    return false;
  }
  
  var type_of_service = $('#type_of_service').val();
  if (type_of_service == '' || type_of_service ==null) 
  {
    $('#type_of_service_error').text('Please Select Type of Service.');
    $( "#type_of_service" ).focus();
    $('#type_of_service_error').show();
    return false;
  }
  
  
//   var lead_description = CKEDITOR.instances['lead_description'].getData();
var lead_description = $('#lead_description').val();

  if (lead_description == '' || lead_description ==null) 
  {
    $('#lead_description_error').text('Please Enter Lead Description.');
    $( "#lead_description" ).focus();
    $('#lead_description_error').show();
    return false;
  }
  
  
  var document = $('#document').val();
  if (document == '' || document ==null) 
  {
    $('#document_error').text('Please Select Document.');
    $( "#document" ).focus();
    $('#document_error').show();
    return false;
  }
  
  var document_about = $('#document_about').val();
  if (document_about == '' || document_about ==null) 
  {
    $('#document_about_error').text('Please Enter Document About.');
    $( "#document_about" ).focus();
    $('#document_about_error').show();
    return false;
  }
  
  var captcha = $('#captcha').val();
  if (captcha == '' || captcha ==null) 
  {
    $('#captcha_error').text('Please Enter Captcha.');
    $( "#captcha" ).focus();
    $('#captcha_error').show();
    return false;
  }
  
  
}

</script>
    
    

