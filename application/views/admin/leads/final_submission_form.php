<!--Developed by Satish Aurange-->

<div class="content-wrapper" style="min-height: 946px;">


    <!-- Content Header (Page header) -->
    <section class="content-header p-3">
      <h1>
       <?php echo $page_title; ?>
       <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>/leads"><button class="btn bg-info margin">&nbsp;Back </button></a>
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

           <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" id="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> 
                  
                    <div class="box-body">
                      
                        <div class="form-group addtr">
                          <div class="row">
                          <div class="col-md-6">
                              <label for="document">Copy of Final Quote<font color="red">*</font>
                              </label>
                              <br/>
                            <input type="file" class="form-control" name="image[]" id="copy_of_final_quote" class="custom-file-input" accept=".pdf, .xls, .xlsx, .doc, .docx" value="<?php if(!empty($extraDoc)) { echo $extraDoc[0]['document']; } ?>" >
                             <!--<input type="hidden" name="document_hidden" id="document_hidden" value="<?php //if(!empty($extraDoc)) { echo $extraDoc[0]['document']; } ?>">-->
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
                              <?php if(empty($page_info[0]['final_vertical_submission_date'])) { ?>
                          <a href="javascript:void(0);" class="btn btn-success appendleads1  mt-4"><span class="fa fa-plus"></span></a> 
                          <?php } ?>
                        </div>
                        </div>
                         </div>
                        <div class="form-group">
                            <?php if(!empty($finalquoteDoc)) { ?>
                            <label for="exampleInputEmail1">Previous Documents</label>
                         <div class="row">
                        <?php foreach($finalquoteDoc as  $key => $res  ){ ?>
                              <div class="col-md-4">
                                <a class="lead-prev-doc" href="<?php echo base_url(); ?>uploads/leads/finalsubmission/<?php echo $res['document']; ?>" target="_blank" download><?php echo ucfirst($res['document_about']); ?></a>
                              </div>
                        <?php } ?> 
                          </div>
                        <?php } ?>
                        
                      </div>
                      
                      
                      
                      
                      
                      
                      <div class="form-group">
                            <?php if(!empty($Copy_of_Costing)) { ?>
                            <label for="exampleInputEmail1">Copy of Costing</label>
                         <div class="row">
                        <?php foreach($Copy_of_Costing as  $key => $res  ){ ?>
                              <div class="col-md-4">
                                <a class="lead-prev-doc" href="<?php echo base_url(); ?>uploads/leads/costing/<?php echo $res['copy_of_costing']; ?>" target="_blank" download><?php echo 'Copy of Costing or Other Document'; ?></a>
                              </div>
                        <?php } ?> 
                          </div>
                        <?php } ?>
                        
                      </div>
                     
                      
                      
                        
                      <div class="form-group">
                        <label for="exampleInputPassword1">
                               Uploaded by Employee <font color="red">*</font>
                        </label>
                          <input type="text" name="uploaded_by_employee" id="uploaded_by_employee" class="form-control" placeholder="Uploaded by Employee" value="<?php if(!empty($emp_name)) { echo $emp_name[0]['full_name']; } ?>" readonly >
                          <div class="text-danger"><?php echo form_error('uploaded_by_employee');?></div>
                          <span class="text-danger" id="uploaded_by_employee_error" style="display:none"></span>

                        </div>


					   
                       <div class="form-group">
                        <label for="exampleInputEmail1">
                            Remark <font color="red">*</font>
                        </label>
                        <input type="text" name="remark" id="remark" class="form-control" placeholder="Remarks" value="<?php if(!empty($final_vertical_submission_record)) { echo $final_vertical_submission_record[0]['remark']; } ?>" >
                         <div class="text-danger"><?php echo form_error('remark');?></div>
                         <span class="text-danger" id="remark_error" style="display:none"></span>
                       </div>
                       
                       <div class="row">
                         <div class="col-sm-6">
                          <div class="form-group">
                        <label for="exampleInputEmail1">
                            Assign Cordinator for Review <font color="red">*</font>
                        </label>
                        <input type="text" name="assign_for_review" id="assign_employee" class="form-control" placeholder="Assign Cordinator for Review" value="<?php if(!empty($final_vertical_submission_record)) { echo $final_vertical_submission_record[0]['assign_for_review']; } else { echo $ld_info[0]['assesment_by']; }?>" readonly>
                        <div class="text-danger"><?php echo form_error('assign_for_review');?></div>
                        <span class="text-danger" id="assign_employee_error" style="display:none"></span>
                       </div>
 

                          </div>

                          <div class="col-sm-6">
                             
                            <div class="form-group">
                        <label for="exampleInputEmail1">
                            Employee Name <font color="red">*</font>
                        </label>
                        <input type="text" name="assign_emp_name" id="assign_emp_name" class="form-control assign_employee_name" placeholder="Employee Name" value="<?php if(!empty($final_vertical_submission_record)) { echo $final_vertical_submission_record[0]['assign_emp_name']; } ?>">
                        <div class="text-danger"><?php echo form_error('assign_emp_name');?></div>
                       </div>
                          

                          </div>
                       </div>
                       
                      </div>
                    
                    <div class="box-footer">
                        <?php if(empty($page_info[0]['final_vertical_submission_date'])) { ?>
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
   
   
   
   <script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>
<script type="text/javascript">



$(document).ready(function()
  {
      var countLeads = 1;   
      $(".appendleads1").click(function(){
        
        // $(".addtr").after('<div class="form-group rm-' + countLeads + '"> <div class="custom-file"><input type="file" name="image[]" accept=".pdf, .xls, .xlsx, .doc, .docx" class="imagecls custom-file-label" required/>  <label  for="exampleInputFile">Choose file</label><div class="custom-file"><input type="text" name="default_document_about[]" placeholder="Enter Document About" class="custom-file-label" required/>  <label  for="exampleInputFile">Choose file</label></div><div class="" style="float: right;"><a href="javascript:void(0);" class="btn btn-danger removeleads1" data-id="' + countLeads + '"><span class="fa fa-minus"></span></a></div></div><span class="file_error_image"></span></div>');
        $(".addtr").after('<div class="row rm-' + countLeads + '"><div class="col-md-6"><div class="form-group"><label for="document">Document<font color="red">*</font></label><br/><input type="file" name="image[]" accept=".pdf, .xls, .xlsx, .doc, .docx" class="imagecls form-control" required/></div></div><div class="col-md-5"><div class="form-group"><label for="document">Document About<font color="red">*</font></label><input type="text" name="default_document_about[]" placeholder="Enter Document About" class="form-control" required/></div></div><div class="col-md-1"><div class="" style="float: right;"><a href="javascript:void(0);" class="btn btn-danger removeleads1 mt-4" data-id="' + countLeads + '"><span class="fa fa-minus"></span></a></div></div></div>');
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
    
    

  var  emp_id = $('#assign_employee').val();
 
  var site_path = '<?php echo base_url(); ?>';
    if( emp_id != ''){
        $.ajax({
            url: ""+site_path+"webmanager/nlms/get_employee",
            method: 'POST',

            data :  {emp_id:emp_id,'ci_csrf_token':''},
            beforeSend: function(){
                       $('#preloader-loader').css("display", "block");
                     },
            success: function(response){
                
               if(response!='' &&  response !='error')
               {
                  //$('.assign_employee_name').text(response);
                  $('.assign_employee_name').val(response);
               }
               else
               {
                  $("#assign_employee").val("");
                  $('.assign_employee_name').val('No data found ');
               }
               
            },
            complete: function(){
                          $('#preloader-loader').css("display", "none");
                    },
        })
    }
   
   
   
   function getCSRFToken() {
        
        $.ajax({
                        url: ""+site_path+"webmanager/nlms/getCSRFToken",
                      
                      type: 'GET',
                      dataType: 'text',
                      async:false,
                      success: function (response) {
                          
                          $('#<?php echo $this->security->get_csrf_token_name(); ?>').val(response);
                      }
                      
        });
    
    }
    
    
    
function validateForm() 
{
  getCSRFToken();
  $("#default_document_about_error").hide();
  $("#copy_of_final_quote_error").hide();
  $("#uploaded_by_employee_error").hide();
  $("#remark_error").hide();
  $("#assign_employee_error").hide();
  
  var copy_of_final_quote = $('#copy_of_final_quote').val();
  if (copy_of_final_quote == '' || copy_of_final_quote ==null) 
  {
    $('#copy_of_final_quote_error').text('Please Choose Copy.');
    $( "#copy_of_final_quote" ).focus();
    $('#copy_of_final_quote_error').show();
    return false;
  }
  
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
  
  var uploaded_by_employee = $('#uploaded_by_employee').val();
  if (uploaded_by_employee == '' || uploaded_by_employee ==null) 
  {
    $('#uploaded_by_employee_error').text('Please Enter Employee.');
    $( "#uploaded_by_employee" ).focus();
    $('#uploaded_by_employee_error').show();
    return false;
  }
  
  
  var remark = $('#remark').val();
  if (remark == '' || remark ==null) 
  {
    $('#remark_error').text('Please Enter Remark.');
    $( "#remark" ).focus();
    $('#remark_error').show();
    return false;
  }
  
  var assign_employee = $('#assign_employee').val();
  if (assign_employee == '' || assign_employee ==null) 
  {
    $('#assign_employee_error').text('Please Assign Emplyee.');
    $( "#assign_employee" ).focus();
    $('#assign_employee_error').show();
    return false;
  }
  
  
}
</script>