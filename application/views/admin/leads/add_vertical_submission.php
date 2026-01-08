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
                     
                       <b><p>Assign Employee for Costing and Document</p></b>
                    <div class="row">
                      <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                    Employee Id <font color="red">*</font>
                            </label>
                            <input type="text" name="costempid" id="assign_employee" class="form-control" placeholder="Assign Employee" value="<?php echo !empty($vertical_submission_record)&&$vertical_submission_record[0]['costempid']!=''?$vertical_submission_record[0]['costempid']:set_value('costempid'); ?>" >
                             
                             <span class="text-danger" id="costempid_error" style="display:none"></span>
                             <div class="text-danger"><?php echo form_error('costempid');?></div>
                          </div>
                      </div>
                        
                      
                      
                      <div class="col-md-4">
                        <div class="form-group">
                          <label for="exampleInputEmail1">
                              Employee Name <font color="red">*</font>
                          </label>
                          <input type="text" class="form-control assign_employee_name" id="costempname" name="costempname" placeholder="Employee Name" value="<?php echo !empty($vertical_submission_record)&&$vertical_submission_record[0]['costempname']!=''?$vertical_submission_record[0]['costempname']:set_value('costempname'); ?>" readonly>
                          <span class="text-danger" id="costempname_error" style="display:none"></span>
                          <div class="text-danger"><?php echo form_error('costempname');?></div>
                        </div>
                      </div>
                      

					        <div class="col-md-4">  
                        <div class="form-group">
                          <label for="exampleInputEmail1">
                              Date of Final Submission <font color="red">*</font>
                          </label>
                          <input type="date" name="costfinalsubmissiondate" id="costfinalsubmissiondate" class="form-control" placeholder="Date of Final Submission" value="<?php echo !empty($vertical_submission_record)&&$vertical_submission_record[0]['costfinalsubmissiondate']!=''?$vertical_submission_record[0]['costfinalsubmissiondate']:set_value('costfinalsubmissiondate'); ?>" autocomplete="off">
                          <span class="text-danger" id="costfinalsubmissiondate_error" style="display:none"></span>
                        <div class="text-danger"><?php echo form_error('costfinalsubmissiondate');?></div>
                        </div>
                      </div>
                    </div>
              </div>
                    
                    <div class="box-footer">
                        <?php if(empty($page_info[0]['vertical_submission_date'])) { ?>
                      <button type="submit" class="btn btn-success sub_but" name="save_as_draft" id="add_tender" value="save_as_draft">Save as Draft</button>
                      <button type="submit" class="btn btn-primary sub_but" name="submit" id="add_tender" value="submit">Final Submit</button>
                      <a href="<?php echo base_url(); ?>webmanager/employee_master/user_directory" class="btn btn-primary" target="_blank"><b>Search Employee</b></a>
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

  
function validateForm() 
{
    getCSRFToken();
    $("#costempid_error").hide();
    $("#costempname_error").hide();
    $("#costfinalsubmissiondate_error").hide();

  
  var assign_employee = $('#assign_employee').val();
  if (assign_employee == '' || assign_employee ==null) 
  {
    
    $('#costempid_error').text('Please Enter Employee Id.');
    $( "#assign_employee" ).focus();
    $('#costempid_error').show();
    return false;
  }
  
  var costempname = $('#costempname').val();
  if (costempname == '' || costempname ==null) 
  {
    
    $('#costempname_error').text('Please Enter Employee Name.');
    $( "#costempname" ).focus();
    $('#costempname_error').show();
    return false;
  }
  
  var costfinalsubmissiondate = $('#costfinalsubmissiondate').val();
  if (costfinalsubmissiondate == '' || costfinalsubmissiondate ==null) 
  {
    
    $('#costfinalsubmissiondate_error').text('Please Enter Date of Final Submission.');
    $( "#costfinalsubmissiondate" ).focus();
    $('#costfinalsubmissiondate_error').show();
    return false;
  }

}
</script>