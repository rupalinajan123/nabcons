<!--Developed by Satish Aurange-->

<div class="content-wrapper" style="min-height: 946px;">


    <!-- Content Header (Page header) -->
    <section class="content-header p-3">
      <h1>
       <?php echo $page_title; ?>
       <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin">Back</a>
      </div>  
      </h1>
    </section>
  <span class="clearfix"> </span>
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-primary">
            <?php $this->load->view('admin/layout/admin_alert'); ?>
            <div class="card card-primary card-outline">
              <div class="card-body  table-responsive">
                <form role="form" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">

           <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> 
            
                  
                    <div class="box-body">
                      <div class="row">
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                    Name <font color="red">*</font>
                            </label>
                            
                            <input type="text" placeholder="Name" name="name" class="form-control" id="name"  value="<?php echo set_value('name'); ?>" >
                            <span class="text-danger" id="name_error" style="display:none"></span>
                          </div>
                        </div>

                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputPassword1">
                                   Email <font color="red">*</font>
                            </label>
                              <input type="text" placeholder="Email" name="emailid" class="form-control" id="emailid" value="<?php echo set_value('emailid'); ?>" >
                              <span class="text-danger" id="emailid_error" style="display:none"></span>
                          </div>
                        </div>
                        <div class="col-md-4">
					                 <div class="form-group">
                              <label for="exampleInputEmail1">
                                  Mobile <font color="red">*</font>
                              </label>
                              <input type="text" placeholder="Mobile" name="mobile" class="form-control" id="mobile" value="<?php echo set_value('mobile'); ?>" >
                              <span class="text-danger" id="mobile_error" style="display:none"></span>
                           </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="type_of_lead">
                                    Type of Lead <font color="red">*</font>
                                </label>
                                <select name="type_of_lead" id="type_of_lead" class="form-control" >
                                    <option value="">Select Type of Lead</option>
                                    <option value="EOI" <?php if(isset($_POST['type_of_lead']) && $_POST['type_of_lead'] == "EOI") {echo 'selected' ; }?>>EOI</option>
                                    <option value="BID" <?php if(isset($_POST['type_of_lead']) &&  $_POST['type_of_lead'] == "BID") {echo 'selected' ; }?>>BID</option>
                                    <option value="QUOTE" <?php if(isset($_POST['type_of_lead']) && $_POST['type_of_lead'] == "QUOTE") {echo 'selected' ; }?>>QUOTE</option>
                                   
                                </select>
                                <span class="text-danger" id="type_of_lead_error" style="display:none"></span>
                            </div>
                          </div>
                        
                          <div class="col-md-4">
                            <div class="form-group">
                                <label for="source_of_lead">
                                        Source of Lead <font color="red">*</font>
                                </label>
                                <select name="source_of_lead" id="source_of_lead" class="form-control" >
                                    <option value="">Select Source of Lead</option>
                                    <option value="Through known person" <?php if(isset($_POST['source_of_lead']) && $_POST['source_of_lead'] == "known_person") {echo 'selected' ; }?>>Through known person</option>
                                    <option value="Through reference" <?php if(isset($_POST['source_of_lead']) &&  $_POST['source_of_lead'] == "reference") {echo 'selected' ; }?>>Through reference</option>
                                    <option value="Through public information" <?php if(isset($_POST['source_of_lead']) && $_POST['source_of_lead'] == "public_information") {echo 'selected' ; }?>>Through public information</option>
                                    <option value="Emerge through discussion" <?php if(isset($_POST['source_of_lead']) && $_POST['source_of_lead'] == "through_discussion") {echo 'selected' ; }?>>Emerge through discussion</option>
                                    <option value="Others" <?php if(isset($_POST['source_of_lead']) && $_POST['source_of_lead'] == "others") {echo 'selected' ; }?>>Others</option>

                                </select>
                                <!-- <input type="text" placeholder="Source of Lead" name="source_of_lead" class="form-control" id="source_of_lead"  value="<?php echo set_value('source_of_lead'); ?>" > -->
                                <span class="text-danger" id="source_of_lead_error" style="display:none"></span>
                            </div>
                          </div>
                        
                          <div class="col-md-4">
                            <div class="form-group">
                                <label for="area_of_operation">
                                    Sectors or Area of Operations <font color="red">*</font>
                                </label>
                                <select name="area_of_operation" id="area_of_operation" class="form-control" >
                                    <option value="">Select Sectors or Area of Operations</option>
                                    <option value="Agriculture" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Agriculture") {echo 'selected' ; }?>>Agriculture</option>
                                    <option value="Animal Husbandry" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Animal Husbandry") {echo 'selected' ; }?> >Animal Husbandry</option>
                                    <option value="Food Processing" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Food Processing") {echo 'selected' ; }?>>Food Processing</option>
                                    <option value="Infrastructure" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Infrastructure") {echo 'selected' ; }?>>Infrastructure (Civil)</option>
                                    <option value="Climate Change" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Climate Change") {echo 'selected' ; }?>>Climate Change</option>
                                    <option value="Socio-Economic Studies" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Socio-Economic Studies") {echo 'selected' ; }?>>Socio-Economic Studies</option>
                                    <option value="Skills for Livelihood" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Skills for Livelihood") {echo 'selected' ; }?>>Skills for Livelihood</option>
                                    <option value="Banking" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Banking") {echo 'selected' ; }?>>Banking others (kindly mention)</option>
                                    <option value="IT Consultancy" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "IT Consultancy") {echo 'selected' ; }?>>IT Consultancy</option>
                                    <option value="Third Party Monitoring" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "IT Consultancy") {echo 'selected' ; }?>>Third Party Monitoring</option>
                                    <option value="Water Resources and Civil Engineering Vertical" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "IT Consultancy") {echo 'selected' ; }?>>Water Resources and Civil Engineering Vertical</option>
                                    <option value="Others" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "IT Consultancy") {echo 'selected' ; }?>>Others</option>
                                </select>
                                <span class="text-danger" id="area_of_operation_error" style="display:none"></span>
                            </div>
                          </div>
                      </div> 

                      <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                    Probable Value Of Likely Assignment <font color="red">*</font>
                            </label>
                            
                            <input type="text" placeholder="Probable Value Of Likely Assignment" name="assign_val" class="form-control" id="assign_val"  value="<?php echo set_value('assign_val'); ?>" >
                            <span class="text-danger" id="assign_val_error" style="display:none"></span>
                          </div>
                        </div>
                        
                      <div class="form-group">
                        <label for="lead_description">
                                Lead Description <font color="red">*</font>
                        </label>
                        <textarea type="text" placeholder="Lead Description" id="lead_description" name="lead_description" class="form-control ckeditor" ><?php echo set_value('lead_description'); ?></textarea>
                        <span class="text-danger" id="lead_description_error" style="display:none"></span>
                      </div>
                    <div class="row">

                      <div class="col-md-6">
                        <div class="form-group">
                            <label for="exampleInputEmail1">
                            Lead Reference, if any/Link<font color="red"></font>
                            </label>
                            <input type="url" placeholder="Lead Link" name="link" class="form-control" id="link"  value="<?php echo set_value('link'); ?>" >
                        </div>
                      </div>
                      </div>
                      <div class="row addtr">

                      <div class="col-md-6">
                        <div class="form-group">
                              <label for="document">
                                Document<font color="red">*</font>
                              </label>
                              <br/>
                              <input class="form-control" type="file" name="image[]" id="document" class="">
                                <span class="text-danger" id="document_error" style="display:none"></span>
                              <?php if(!empty($arr_data)){ ?>
                              <br/>
                              <img src="<?php echo base_url(); ?>uploads/leads/internal/<?php echo $arr_data[0]['document']; ?>">
                              <input type="hidden" name="old_document" id="old_document" value="<?php echo $arr_data[0]['document']; ?>">
                              <?php } ?>
                        </div>
                      </div>
                      
                      <div class="col-md-5">
                        <div class="form-group">
                              <label for="document">
                                Document About<font color="red">*</font>
                              </label>
                              <br/>
                              
                              <input type="text" placeholder="Enter Document About" name="image_document_about[]" class="form-control" id="document_about"  value="<?php echo set_value('document_about'); ?>" >
                              <span class="text-danger" id="document_about_error" style="display:none"></span>
                        </div>
                      </div>
                      
                      <div class="col-md-1" style="float: right; padding-left: 56px;">
                            <label>&nbsp;</label>
                            <a href="javascript:void(0);" class="btn btn-success appendleads1"><span class="fa fa-plus"></span></a> 
                      </div>
                    </div>
                      </div>
                    
                    <div class="box-footer">
                      <button type="submit" class="btn btn-primary sub_but" name="submit" id="add_tender">Submit</button>
                      </div></div>
                    </form>
                </div>
         	 </div>
         </div>
       </div>
      </div>
     </section>
   </div>
   
  <script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script> 
   <script>
function validateForm() 
{

  $("#name_error").hide();
  $("#emailid_error").hide();
  $("#mobile_error").hide();
  $("#type_of_lead_error").hide();
  $("#source_of_lead_error").hide();
  $("#area_of_operation_error").hide();
  $("#lead_description_error").hide();
  $("#document_error").hide();
    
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
  
  var type_of_lead = $('#type_of_lead').val();
  if (type_of_lead == '' || type_of_lead ==null) 
  {
    $('#type_of_lead_error').text('Please Select Type of Lead.');
    $( "#type_of_lead" ).focus();
    $('#type_of_lead_error').show();
    return false;
  }
  
  var source_of_lead = $('#source_of_lead').val();
  if (source_of_lead == '' || source_of_lead ==null) 
  {
    $('#source_of_lead_error').text('Please Enter Source of Lead.');
    $( "#source_of_lead" ).focus();
    $('#source_of_lead_error').show();
    return false;
  }
  
  var area_of_operation = $('#area_of_operation').val();
  if (area_of_operation == '' || area_of_operation ==null) 
  {
    $('#area_of_operation_error').text('Please Select Area of Operation.');
    $( "#area_of_operation" ).focus();
    $('#area_of_operation_error').show();
    return false;
  }
  
  var lead_description = CKEDITOR.instances['lead_description'].getData();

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
  
  

}



</script>

<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>
<script type="text/javascript">
$(document).ready(function()
  {
      var countLeads = 1;   
      $(".appendleads1").click(function(){
        //$(".addtr").after('<div class="form-group rm-' + countLeads + '"> <div class="custom-file"><input type="file" name="image[]"  class="imagecls custom-file-label" required/>  <label  for="exampleInputFile">Choose file</label><div class="custom-file"><input type="text" name="image_document_about[]" placeholder="Enter Document About" class="custom-file-label" required/>  <label  for="exampleInputFile">Choose file</label></div><div class="" style="float: right;"><a href="javascript:void(0);" class="btn btn-danger removeleads1" data-id="' + countLeads + '"><span class="fa fa-minus"></span></a></div></div><span class="file_error_image"></span></div>');
        $(".addtr").after('<div class="row rm-' + countLeads + '"><div class="col-md-6"><div class="form-group"><label for="document">Document<font color="red">*</font></label><br/><input type="file" name="image[]"  class="imagecls form-control" required/></div></div><div class="col-md-5"><div class="form-group"><label for="document">Document About<font color="red">*</font></label><input type="text" name="image_document_about[]" placeholder="Enter Document About" class="form-control" required/></div></div><div class="col-md-1"><div  style="float: right;"><a href="javascript:void(0);" class="btn btn-danger removeleads1 mt-4" data-id="' + countLeads + '"><span class="fa fa-minus"></span></a></div></div></div>');
        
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