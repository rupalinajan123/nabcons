<!--Developed by Satish Aurange-->

<div class="content-wrapper" style="min-height: 946px;">


    <!-- Content Header (Page header) -->
    <section class="content-header p-3">
      <h1>
       <?php echo $page_title; ?>
       <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>/leads"><button class="btn bg-info margin">Back </button></a>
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
                    
                    <div class="form-group addtr">
                          <div class="row">
                          <div class="col-md-6">
                              <label for="document">Copy of Final Quote<font color="red">*</font>
                              </label>
                              <br/>
                            <input class="form-control" type="file" name="image[]" id="copy_of_final_quote" class="custom-file-input" accept=".pdf, .xls, .xlsx, .doc, .docx" value="<?php if(!empty($extraDoc)) { echo $extraDoc[0]['document']; } ?>" >
                         
                         <div class="text-danger"><?php echo form_error('document');?></div>
                        <span class="text-danger" id="copy_of_final_quote_error" style="display:none"></span>
                          </div>
                          
                          <div class="col-md-5">
                              <label for="document">Document About<font color="red">*</font>
                              </label>
                              <br/>
                            <input type="text" placeholder="Enter Document About" name="default_document_about[]" class="form-control" id="default_document_about"  value="<?php echo set_value('default_document_about'); ?>" >
                            <span class="text-danger" id="default_document_about_error" style="display:none"></span>
                          </div>
                          <div class="col-md-1">
                            <label>&nbsp;</label>
                            <?php if(empty($page_info[0]['closing_lead_date'])) { ?>
                          <a href="javascript:void(0);"  class="btn btn-success appendleads1 mt-4"><span class="fa fa-plus"></span></a> 
                          <?php } ?>
                        </div>
                         </div>
                        </div>

                        
                        <div class="form-group">
                        <?php if(!empty($closeleadDoc)) { ?>
                        <label for="exampleInputEmail1">Previous Documents</label>
                        <div class="row">
                        <?php foreach($closeleadDoc as  $key => $res  ){ ?>
                          
                            
                              <div class="col-md-4">
                                <a class="lead-prev-doc" href="<?php echo base_url(); ?>uploads/leads/closinglead/<?php echo $res['document']; ?>" target="_blank" download><?php echo ucfirst($res['document_about']); ?></a>
                              </div>
                            
                          
                        <?php } ?> 
                        </div>
                        <?php  } ?>
                        
                      </div>
                      
                      
                        
                     
                      
                      
                      <div class="form-group">
                        <label for="exampleInputEmail1">
                                Cordinator Name <font color="red">*</font>
                        </label>
                        <input type="text" name="cordinatorname" id="cordinatorname" class="form-control" placeholder="Cordinator Name" value="<?php if(!empty($closing_lead_record)) { echo $closing_lead_record[0]['cordinatorname']; } else { echo $emp_name[0]['full_name']; } ?>" readonly >
                        <span class="text-danger" id="cordinatorname_error" style="display:none"></span>
                        </div>
                        
                      <div class="form-group">
                        <label for="exampleInputPassword1">
                               Closing Remark <font color="red">*</font>
                        </label>
                          <input type="text" name="closingremark" id="closingremark" class="form-control" placeholder="Remarks" value="<?php if(!empty($closing_lead_record)) { echo $closing_lead_record[0]['closingremark']; } ?>" >
                          <span class="text-danger" id="closingremark_error" style="display:none"></span>
                        </div>

					   
                       <div class="form-group">
                        <label for="exampleInputEmail1">
                            Status <font color="red">*</font>
                        </label>
                        <select id="status" name="status" class="form-control">
                          <option value="">Select Status</option>
                          <option value="Submitted" <?php if(!empty($closing_lead_record) && $closing_lead_record[0]['status']=='Submitted') {echo 'selected="selected"' ; } ?>>Submitted</option>
                          <!--<option value="Not Submitted" <?php //if(!empty($closing_lead_record) && $closing_lead_record[0]['status']=='Not Submitted') {echo 'selected="selected"' ; } ?>>Not Submitted</option>-->
                          <option value="Put On Hold" <?php if(!empty($closing_lead_record) && $closing_lead_record[0]['status']=='Put On Hold') {echo 'selected="selected"' ; } ?>>Put On Hold</option>
                          <option value="Not to be Submitted" <?php if(!empty($closing_lead_record) && $closing_lead_record[0]['status']=='Not to be Submitted') {echo 'selected="selected"' ; } ?>>Not to be Submitted</option>
                          
                          
                       </select>
                       <span class="text-danger" id="status_error" style="display:none"></span>
                       </div>
                       
                       
                       <div class="form-group">
                        <label for="exampleInputEmail1">
                            Date <font color="red">*</font>
                        </label>
                        <input type="text" name="date" id="date" class="form-control mydate1" placeholder="Date" value="<?php if(!empty($closing_lead_record)) { echo $closing_lead_record[0]['date']; } ?>" autocomplete="off">
                        <span class="text-danger" id="date_error" style="display:none"></span>
                       </div>
                      </div>
                    
                    <div class="box-footer">
                        <?php if(empty($page_info[0]['closing_lead_date']) or $closing_lead_record[0]['status']=='Put On Hold') { ?>
                      <button type="submit" class="btn btn-primary sub_but" name="submit" id="add_tender">Submit</button>
                      <?php } ?>
                      </div></div>
                    </form>
                </div>
         	 </div>
         </div>
       </div>
      </div>
     </section>
   </div>
   
   
   <script>
    
function validateForm() 
{
  $("#default_document_about_error").hide();
  $("#copy_of_final_quote_error").hide();
  $("#cordinatorname_error").hide();
  $("#closingremark_error").hide();
  $("#status_error").hide();
  $("#date_error").hide();
  
  <?php if(empty($closeleadDoc)){?>
  var copy_of_final_quote = $('#copy_of_final_quote').val();
  if (copy_of_final_quote == '' || copy_of_final_quote ==null) 
  {
    $('#copy_of_final_quote_error').text('Please Choose Copy.');
    $( "#copy_of_final_quote" ).focus();
    $('#copy_of_final_quote_error').show();
    return false;
  }
  
  
  <?php }?>
  var copy_of_final_quote = $('#copy_of_final_quote').val();
  if (!(copy_of_final_quote == '' || copy_of_final_quote == null))
  {
  var default_document_about = $('#default_document_about').val();
  if (default_document_about == '' || default_document_about ==null) 
  {
    $('#default_document_about_error').text('Please Enter Document About.');
    $( "#default_document_about" ).focus();
    $('#default_document_about_error').show();
    return false;
  }
  }
  
  var cordinatorname = $('#cordinatorname').val();
  if (cordinatorname == '' || cordinatorname ==null) 
  {
    $('#cordinatorname_error').text('Please Enter Name.');
    $( "#cordinatorname" ).focus();
    $('#cordinatorname_error').show();
    return false;
  }
  
  
  
  var closingremark = $('#closingremark').val();
  if (closingremark == '' || closingremark ==null) 
  {
    $('#closingremark_error').text('Please Enter Closing Remark.');
    $( "#closingremark" ).focus();
    $('#closingremark_error').show();
    return false;
  }
  
  
  var status = $('#status').val();
  if (status == '' || status ==null) 
  {
    $('#status_error').text('Please Select Status.');
    $( "#status" ).focus();
    $('#status_error').show();
    return false;
  }
  
  var date = $('#date').val();
  if (date == '' || date ==null) 
  {
    $('#date_error').text('Please Select Date.');
    $( "#date" ).focus();
    $('#date_error').show();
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
        
        //$(".addtr").after('<div class="form-group rm-' + countLeads + '"> <div class="custom-file"><input type="file" name="image[]" accept=".pdf, .xls, .xlsx, .doc, .docx" class="imagecls custom-file-label" required/>  <label  for="exampleInputFile">Choose file</label><div class="custom-file"><input type="text" name="default_document_about[]" placeholder="Enter Document About" class="custom-file-label" required/>  <label  for="exampleInputFile">Choose file</label></div><div class="" style="float: right;"><a href="javascript:void(0);" class="btn btn-danger removeleads1" data-id="' + countLeads + '"><span class="fa fa-minus"></span></a></div></div><span class="file_error_image"></span></div>');
        $(".addtr").after('<div class="row rm-' + countLeads + '"><div class="col-md-6"><div class="form-group"><label for="document">Copy of Final Quote<font color="red">*</font></label><br/><input type="file" name="image[]" accept=".pdf, .xls, .xlsx, .doc, .docx" class="imagecls form-control" required/></div></div><div class="col-md-5"><div class="form-group"><label for="document">Document About<font color="red">*</font></label><input type="text" name="default_document_about[]" placeholder="Enter Document About" class="form-control" required/></div></div><div class="col-md-1"><div class="" style="float: right;"><a href="javascript:void(0);" class="btn btn-danger removeleads1 mt-4" data-id="' + countLeads + '"><span class="fa fa-minus"></span></a></div></div></div>');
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