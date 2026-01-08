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
      <div class="card card-primary card-outline">
       
        <div class="card-body table-responsive">
          <table id="ex" class="table table-bordered table-striped">
           <tbody>
            <tr>
              <td><strong><?php echo 'Date of Issue of RFP/RFQ/REOI/Inquiry'; ?></strong></td>
              <td><?php if(!empty($date_record[0]['date_of_issue'])) { echo date('d-m-Y', strtotime($date_record[0]['date_of_issue'])); } ?></td>
            </tr>

            <tr>
              <td><strong><?php echo 'Last Date for sending Queries to Client';  ?></strong></td>
              <td><?php if(!empty($date_record[0]['last_date_sending_query'])) { echo date('d-m-Y', strtotime($date_record[0]['last_date_sending_query'])); } ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Date of Pre-bid meeting' ?></strong></td>
              <td><?php if(!empty($date_record[0]['date_of_prebid_meeting'])) { echo date('d-m-Y', strtotime($date_record[0]['date_of_prebid_meeting'])); } ?></td>
            </tr>

            <tr>
              <td><strong><?php echo 'Date of Submission of EMD/Tender Fees';  ?></strong></td>
              <td><?php if(!empty($date_record[0]['date_submission_tender'])) { echo date('d-m-Y', strtotime($date_record[0]['date_submission_tender'])); } ?></td>
            </tr>
           
            
            <tr>
              <td><strong><?php echo 'Date of Submission of Bid/Quote'; ?></strong></td>
              <td><?php if(!empty($date_record[0]['date_of_submission_bid'])) { echo date('d-m-Y', strtotime($date_record[0]['date_of_submission_bid'])); } ?></td>
            </tr>

            <tr>
              <td><strong><?php echo 'Date of Technical Bid Opening' ?></strong></td>
              <td><?php if(!empty($date_record[0]['date_technical_bid_opening'])) { echo date('d-m-Y', strtotime($date_record[0]['date_technical_bid_opening'])); } ?></td>
            </tr>
            
            <tr>
                <td><strong><?php echo 'Date of Presentation' ?></strong></td>
              <td><?php if(!empty($date_record[0]['date_presentation'])) { echo date('d-m-Y', strtotime($date_record[0]['date_presentation'])); } ?></td>
            </tr>

            <tr>
              <td><strong><?php echo 'Date of Financial Bid Opening' ?></strong></td>
              <td><?php if(!empty($date_record[0]['date_financial_bid_opening'])) { echo date('d-m-Y', strtotime($date_record[0]['date_financial_bid_opening'])); } ?></td>
            </tr>

            <tr>
              <td><strong>Lead Description</strong></td>
              <td><?php if(!empty($ld_info[0]['lead_description'])) { echo $ld_info[0]['lead_description']; } ?></td>
            </tr>

            <?php if(!empty($documents_record)) { ?>
            <?php foreach ($documents_record as $key => $value) { ?>
              <tr>
                <td>Document<?php echo $key+1; ?></td>
                <td><a class="lead-prev-doc" href="<?php echo base_url(); ?>uploads/leads/document/<?php echo $value['document']; ?>" target="_blank" download><?php echo ucfirst($value['document_about']); ?></a></td>
              </tr>
            <?php } ?>
            <?php } ?>
           
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </div>
  
  
  
  
  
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
                      <div class="row">
                        <div class="col-md-6">  
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                    Copy of Costing or Other Document <font color="red">*</font>
                            </label>
                            <input type="file" name="document" id="copy_of_costing" accept=".pdf,.PDF" class="form-control" value="<?php echo set_value('document'); ?>" >
                            <?php if(!empty($costing_record)) { ?>
                            <a href="<?php echo base_url(); ?>uploads/leads/costing/<?php echo $costing_record[0]['copy_of_costing']; ?>" target="_blank" download><?php echo 'Copy of Costing or Other Document'; ?></a>
                            <?php } ?>
                            <div class="text-danger"><?php echo form_error('document');?></div>
                            <span class="text-danger" id="copy_of_costing_error" style="display:none"></span>
                          </div>
                        </div>
                        
                        <div class="col-md-6">
                          <div class="form-group">
                            <label for="exampleInputPassword1">
                                   Uploaded by Employee <font color="red">*</font>
                            </label>
                              <input type="text" name="uploaded_by_employee" id="uploaded_by_employee" class="form-control" placeholder="Uploaded by Employee" value="<?php if(!empty($costing_record)) { echo $costing_record[0]['uploaded_by_employee']; } else { echo $emp_name[0]['full_name']; } ?>" readonly>
                              <div class="text-danger"><?php echo form_error('uploaded_by_employee');?></div>
                              <span class="text-danger" id="uploaded_by_employee_error" style="display:none"></span>
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Uploaded Date <font color="red">*</font>
                            </label>
                            
                            <input type="date" name="uploaded_date" id="uploaded_date" class="form-control " placeholder="Uploaded Date" value="<?php echo !empty($costing_record)&&$costing_record[0]['uploaded_date']!=''?$costing_record[0]['uploaded_date']:set_value('uploaded_date'); ?>" autocomplete="off">
                             <div class="text-danger"><?php echo form_error('uploaded_date');?></div>
                             <span class="text-danger" id="uploaded_date_error" style="display:none"></span>
                          </div>
                        </div>
                       
                        <div class="col-md-6">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Remark <font color="red">*</font>
                            </label>
                            <input type="text" name="remark" id="remark" class="form-control" placeholder="Remarks" value="<?php if(!empty($costing_record)) { echo $costing_record[0]['remark']; } ?>" >
                             <div class="text-danger"><?php echo form_error('remark');?></div>
                             <span class="text-danger" id="remark_error" style="display:none"></span>
                          </div>
                        </div>
                      </div>
                       
                       
                       <div class="row">
                         <div class="col-sm-6">
                            <div class="form-group">
                              <label for="exampleInputEmail1">
                                  Assign for Review Id <font color="red">*</font>
                              </label>
                              <input type="text" name="assign_for_review" id="assign_employee" class="form-control" placeholder="Assign for Review" value="<?php if(!empty($costing_record)) { echo $costing_record[0]['assign_for_review']; } else { echo $ld_info[0]['assesment_by']; } ?>" readonly>
                                <div class="text-danger"><?php echo form_error('assign_for_review');?></div>
                                <span class="text-danger" id="assign_employee_error" style="display:none"></span>
                            </div>
                         </div>
                         <div class="col-sm-6">
                            <div class="form-group">
                              <label for="exampleInputEmail1">
                                  Employee Name <font color="red">*</font>
                              </label>
                              <?php if(!empty($ld_info)) {
                                    $emp_nm = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$ld_info[0]['assesment_by']));
                                ?>
                              <input type="text" name="assign_emp_name" id="assign_emp_name" class="form-control assign_employee_name" placeholder="Employee Name" readonly value="<?php echo $emp_nm[0]['full_name']; ?>" >
                              <?php } ?>
                              <div class="text-danger"><?php echo form_error('assign_emp_name');?></div>
                            </div>
                         </div>
                       </div>
                    </div>
                    
                    
                    <div class="box-footer">
                        <?php if(empty($page_info[0]['costing_date'])) { ?>
                      <button type="submit" class="btn btn-success sub_but" name="save_as_draft" id="add_tender" value="save_as_draft">Save as Draft</button>
                      <button type="submit" class="btn btn-primary sub_but" name="submit" id="add_tender" value="submit">Final Submit</button>
                      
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
  $("#copy_of_costing_error").hide();
  $("#uploaded_by_employee_error").hide();
  $("#uploaded_date_error").hide();
  $("#remark_error").hide();
  $("#assign_employee_error").hide();
    
  var copy_of_costing = $('#copy_of_costing').val();
  if (copy_of_costing == '' || copy_of_costing ==null) 
  {
    
    $('#copy_of_costing_error').text('Please Choose Copy of Costing');
    $( "#copy_of_costing" ).focus();
    $('#copy_of_costing_error').show();
    return false;
  }
  
  var uploaded_by_employee = $('#uploaded_by_employee').val();
  if (uploaded_by_employee == '' || uploaded_by_employee ==null) 
  {
    
    $('#uploaded_by_employee_error').text('Please Enter Uploaded by Employee');
    $( "#uploaded_by_employee" ).focus();
    $('#uploaded_by_employee_error').show();
    return false;
  }
  
  var uploaded_date = $('#uploaded_date').val();
  if (uploaded_date == '' || uploaded_date ==null) 
  {
    
    $('#uploaded_date_error').text('Please Select Uploaded Date');
    $( "#uploaded_date" ).focus();
    $('#uploaded_date_error').show();
    return false;
  }
  
  var remark = $('#remark').val();
  if (remark == '' || remark ==null) 
  {
    
    $('#remark_error').text('Please Enter Remark');
    $( "#remark" ).focus();
    $('#remark_error').show();
    return false;
  }
  
  var assign_employee = $('#assign_employee').val();
  if (assign_employee == '' || assign_employee ==null) 
  {
    
    $('#assign_employee_error').text('Please Enter Assign for Review');
    $( "#assign_employee" ).focus();
    $('#assign_employee_error').show();
    return false;
  }
  

}
</script>