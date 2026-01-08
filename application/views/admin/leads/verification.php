<div class="content-wrapper" style="min-height: 946px;">
    <!-- Content Header (Page header) -->
    <section class="content-header p-3">
      <h1>
       <?php echo $page_title; ?>
       <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>/leads"><button class="btn bg-info margin">Back</button></a>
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
            <?php $this->load->view('admin/layout/admin_alert'); ?>
            
            <div class="card-body table-responsive">
                <form role="form" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" id="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> 
                  <div class="box-body">
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label for="exampleInputEmail1">
                              Name <font color="red">*</font>
                          </label>
                          <input type="text" name="name" class="form-control" id="name"  value="<?php echo $page_info[0]['name']; ?>" readonly="true">
                          <span class="text-danger" id="name_error" style="display:none"></span>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label for="exampleInputEmail1">
                              Email <font color="red">*</font>
                          </label>
                          <input type="text" name="emailid" class="form-control" id="emailid"  value="<?php echo $page_info[0]['emailid']; ?>" readonly="true">
                          <span class="text-danger" id="emailid_error" style="display:none"></span>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label for="exampleInputEmail1">
                              Mobile <font color="red">*</font>
                          </label>
                          <input type="text" name="mobile" class="form-control" id="mobile"  value="<?php echo $page_info[0]['mobile']; ?>" readonly="true">
                          <span class="text-danger" id="mobile_error" style="display:none"></span>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label for="exampleInputEmail1">
                              Type of Lead <font color="red">*</font>
                          </label>
                          <select name="type_of_lead" id="type_of_lead" class="form-control" readonly="true">
                              <option value="">Select Type of Lead</option>
                              <option value="EOI" <?php if($page_info[0]['type_of_lead']=='EOI') {echo 'selected="selected"' ; } ?>>EOI</option>
                              <option value="BID" <?php if($page_info[0]['type_of_lead']=='BID') {echo 'selected="selected"' ; } ?>>BID</option>
                              <option value="QUOTE" <?php if($page_info[0]['type_of_lead']=='QUOTE') {echo 'selected="selected"' ; } ?>>QUOTE</option>
                              <option value="SAP" <?php if($page_info[0]['type_of_lead']=='SAP') {echo 'selected="selected"' ; } ?>>SAP</option>
                              <option value="DPR" <?php if($page_info[0]['type_of_lead']=='DPR') {echo 'selected="selected"' ; } ?>>DPR</option>
                              <option value="ME" <?php if($page_info[0]['type_of_lead']=='ME') {echo 'selected="selected"' ; } ?>>ME</option>
                              <option value="Impact Assessment (IA)" <?php if($page_info[0]['type_of_lead']=='Impact Assessment (IA)') {echo 'selected="selected"' ; } ?>>Impact Assessment (IA)</option>
                              <option value="PMC" <?php if($page_info[0]['type_of_lead']=='PMC') {echo 'selected="selected"' ; } ?>>PMC</option>
                              <option value="TPM/IA" <?php if($page_info[0]['type_of_lead']=='TPM/IA') {echo 'selected="selected"' ; } ?>>TPM/IA</option>
                              <option value="Documentation" <?php if($page_info[0]['type_of_lead']=='Documentation') {echo 'selected="selected"' ; } ?>>Documentation</option>
                          </select>
                          <span class="text-danger" id="type_of_lead_error" style="display:none"></span>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label for="exampleInputEmail1">
                              Sectors or Area of Operations <font color="red">*</font>
                          </label>
                          <select name="area_of_operation" id="area_of_operation" class="form-control"  readonly="true"> 
                              <option value="">Select Sectors or Area of Operations</option>
                              <option value="Agriculture" <?php if($page_info[0]['sectors_or_area_of_operation']=='Agriculture') {echo 'selected="selected"' ; } ?>>Agriculture</option>
                              <option value="AH" <?php if($page_info[0]['sectors_or_area_of_operation']=='AH') {echo 'selected="selected"' ; } ?>>Animal Husbandry</option>
                              <option value="FP" <?php if($page_info[0]['sectors_or_area_of_operation']=='FP') {echo 'selected="selected"' ; } ?>>Food Processing</option>
                              <option value="Infrastructure" <?php if($page_info[0]['sectors_or_area_of_operation']=='Infrastructure') {echo 'selected="selected"' ; } ?>>Infrastructure (Civil)</option>
                              <option value="CC" <?php if($page_info[0]['sectors_or_area_of_operation']=='CC') {echo 'selected="selected"' ; } ?>>Climate Change</option>
                              <option value="SES" <?php if($page_info[0]['sectors_or_area_of_operation']=='SES') {echo 'selected="selected"' ; } ?>>Socio-economic studies</option>
                              <option value="SL" <?php if($page_info[0]['sectors_or_area_of_operation']=='SL') {echo 'selected="selected"' ; } ?>>Skills for livelihood</option>
                              <option value="Banking" <?php if($page_info[0]['sectors_or_area_of_operation']=='Banking') {echo 'selected="selected"' ; } ?>>Banking others (kindly mention)</option>
                              <option value="IT Consultancy" <?php if($page_info[0]['sectors_or_area_of_operation']=='IT Consultancy') {echo 'selected="selected"' ; } ?>>IT Consultancy</option>
                            </select>
                            <span class="text-danger" id="area_of_operation_error" style="display:none"></span>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label for="exampleInputEmail1">
                              Type of Service <font color="red">*</font>
                          </label>
                          <select name="type_of_services" id="type_of_services" class="form-control" readonly="true" >
                          <option value="">Select Type of Service</option>
                          <option value="DPR" <?php if($page_info[0]['type_of_service']=='DPR') {echo 'selected="selected"' ; } ?>>DPR</option>
                          <option value="ME" <?php if($page_info[0]['type_of_service']=='ME') {echo 'selected="selected"' ; } ?>>ME</option>
                          <option value="IA" <?php if($page_info[0]['type_of_service']=='IA') {echo 'selected="selected"' ; } ?>>IA</option>
                          <option value="SAP" <?php if($page_info[0]['type_of_service']=='SAP') {echo 'selected="selected"' ; } ?>>SAP</option>
                          <option value="others" <?php if($page_info[0]['type_of_service']=='others') {echo 'selected="selected"' ; } ?>>others</option>
                          
                        </select>
                        <span class="text-danger" id="type_of_services_error" style="display:none"></span>
                        </div>
                      </div>
                    </div>

                      <div class="form-group">
                        <label for="exampleInputEmail1">
                            Lead Description <font color="red">*</font>
                        </label>
                       <textarea type="text" placeholder="Lead Description" id="lead_descriptions" name="lead_descriptions" class="form-control ckeditor"  readonly="true"><?php echo set_value('lead_description'); ?><?php echo $page_info[0]['lead_description']; ?></textarea>
                       <span class="text-danger" id="lead_description_error" style="display:none"></span>
                      </div>
                    
                    
                    <div class="form-group">
                        
                        <label for="exampleInputEmail1">View Lead Document</label>
                        <div class="row">
                        <?php foreach($exleadDoc as  $key => $res  ){ ?>
                          <div class="col-md-4" id="exleadDoc<?php echo $res['id']; ?>">
                            
                              
                                <a class="lead-prev-doc" href="<?php echo base_url(); ?>uploads/leads/document/<?php echo $res['document']; ?>" target="_blank" download><?php echo ucfirst($res['document_about']); ?></a>
                              
                            </div>
                          
                        <?php } ?>
                        </div>
                      </div>
                      
                      
                      
                      
                      
                      <div class="form-group">
                        <label for="exampleInputEmail1">View Assessment Document</label>
                        <div class="row">
                        <?php foreach($exassesDoc as  $key => $res  ){ ?>
                            
                              <div class="col-md-4">
                                <a class="lead-prev-doc" href="<?php echo base_url(); ?>uploads/leads/document/<?php echo $res['document']; ?>" target="_blank" download><?php echo ucfirst($res['document_about']); ?></a>
                              </div>
                           

                        <?php } ?>
                         </div>
                      </div>
                      
                      
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label for="exampleInputEmail1">
                              Lead Link (If Any) <font color="red">*</font>
                          </label>
                         <input type="url" name="link" id="link"   class="form-control" pattern="https?://.+" value="<?php echo isset($page_info[0]['link']) && $page_info[0]['link']!=''?$page_info[0]['link']:set_value('link'); ?>" readonly="true">

                         <?php if(isset($page_info[0]['link']) && $page_info[0]['link']!=''){ ?>
                         <a href="<?php echo $page_info[0]['link']; ?>" target="_blank"> Previous Link </a>
                          <?php } ?>
                        </div>
                      </div>
                      <div class="col-md-4">
                        
                      </div>
                      <div class="col-md-4">
                        
                      </div>
                    </div>

                    
                    <div class="row leads-checklist">
                          <div class="col-md-3">
                          <div class="form-group">
                            <label for="exampleInputEmail1">Sectoral Eligibility <font color="red"></font>
                            </label>
                            <input type="checkbox" class="form-control" name="sectoral_eligibility" id="sectoral_eligibility" disabled value="yes" <?php if(!empty($assessmt_info) && $assessmt_info[0]['sectoral_eligibility'] == 'yes') { echo "checked"; } ?> > 
                          </div>
                        </div>
                        
                        <div class="col-md-3">
                          <div class="form-group">
                            <label for="exampleInputEmail1">Financial Eligibility <font color="red"></font></label>
                            <input type="checkbox" class="form-control" name="financial_eligibility" id="financial_eligibility" disabled value="yes" <?php if(!empty($assessmt_info) && $assessmt_info[0]['financial_eligibility'] == 'yes') { echo "checked"; } ?> > 
                          </div>
                        </div>
                        
                        
                        <div class="col-md-3">
                          <div class="form-group">
                            <label for="exampleInputEmail1">Experience Eligibility <font color="red"></font></label>
                            <input type="checkbox" class="form-control" name="experience_eligibility" id="experience_eligibility" disabled value="yes" <?php if(!empty($assessmt_info) && $assessmt_info[0]['experience_eligibility'] == 'yes') { echo "checked"; } ?> >
                          </div>
                        </div>
                       
                        
                        <div class="col-md-3">
                          <div class="form-group">
                            <label for="exampleInputEmail1">Human Resource Eligibility <font color="red"></font></label>
                            <input type="checkbox" class="form-control" name="human_resource_eligibility" id="human_resource_eligibility" disabled value="yes" <?php if(!empty($assessmt_info) && $assessmt_info[0]['human_resource_eligibility'] == 'yes') { echo "checked"; } ?> > 
                          </div>
                        </div>
                        
                        
                      </div>
                      
                      
                      <div class="form-group">
                        <label for="exampleInputEmail1">
                            Details <font color="red"></font>
                        </label>
                       <textarea type="text" placeholder="Details" id="details" name="details" class="form-control ckeditor" disabled><?php echo set_value('details'); ?><?php echo !empty($assessmt_info)&&$assessmt_info[0]['details']!=''?$assessmt_info[0]['details']:set_value('details'); ?></textarea>
                       
                      </div>
                      
                      
                      
                      <div class="row">
                        <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Date of Issue of RFP/RFQ/REOI/Inquiry <font color="red">*</font>
                            </label>
                           <input type="date" name="date_of_issue" id="date_of_issue" class="form-control " placeholder="Date of Issue of RFP/RFQ/REOI/Inquiry" readonly value="<?php echo !empty($assessmt_info)&&$assessmt_info[0]['date_of_issue']!=''?$assessmt_info[0]['date_of_issue']:set_value('date_of_issue'); ?>" autocomplete="off">
                           <span class="text-danger" id="date_of_issue_error" style="display:none"></span>
                          </div>
                          
                        </div>
                        
                        <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Last Date for sending Queries to Client <font color="red"></font>
                            </label>
                           <input type="date" name="last_date_sending_query" id="last_date_sending_query" class="form-control " readonly placeholder="Last Date for sending Queries to Client" value="<?php echo !empty($assessmt_info)&&$assessmt_info[0]['last_date_sending_query']!=''?$assessmt_info[0]['last_date_sending_query']:set_value('last_date_sending_query'); ?>" autocomplete="off">
                          </div>
                        </div>
                    </div>
                    
                    

                    <div class="row">
                        <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Date of Pre-bid meeting if any <font color="red"></font>
                            </label>
                           <input type="date" name="date_of_prebid_meeting" id="date_of_prebid_meeting" class="form-control " readonly placeholder="Date of Pre-bid meeting if any" value="<?php echo !empty($assessmt_info)&&$assessmt_info[0]['date_of_prebid_meeting']!=''?$assessmt_info[0]['date_of_prebid_meeting']:set_value('date_of_prebid_meeting'); ?>" autocomplete="off">
                          </div>
                        </div>
                        
                        <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Date of Submission of EMD/Tender Fees if any <font color="red"></font>
                            </label>
                           <input type="date" name="date_submission_tender" id="date_submission_tender" class="form-control " readonly placeholder="Date of Submission of EMD/Tender Fees if any" value="<?php echo !empty($assessmt_info)&&$assessmt_info[0]['date_submission_tender']!=''?$assessmt_info[0]['date_submission_tender']:set_value('date_submission_tender'); ?>" autocomplete="off">
                          </div>
                        </div>
                        
                        
                        
                    </div>
                    
                    
                    
                      <div class="row">
                        <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Date of Submission of Bid/Quote <font color="red">*</font>
                            </label>
                           <input type="date" name="date_of_submission_bid" id="date_of_submission_bid" class="form-control " readonly placeholder="Date of Submission of Bid/Quote" value="<?php echo !empty($assessmt_info)&&$assessmt_info[0]['date_of_submission_bid']!=''?$assessmt_info[0]['date_of_submission_bid']:set_value('date_of_submission_bid'); ?>" autocomplete="off">
                           <span class="text-danger" id="date_of_submission_bid_error" style="display:none"></span>
                          </div>
                        </div>
                        
                        
                        <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Date of Technical Bid Opening <font color="red"></font>
                            </label>
                           <input type="date" name="date_technical_bid_opening" id="date_technical_bid_opening" class="form-control " readonly placeholder="Date of Technical Bid Opening" value="<?php echo !empty($assessmt_info)&&$assessmt_info[0]['date_technical_bid_opening']!=''?$assessmt_info[0]['date_technical_bid_opening']:set_value('date_technical_bid_opening'); ?>" autocomplete="off">
                          </div>
                        </div>
                        
                      </div>
                      
                      
                      <div class="row">
                          <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Date of Presentation if any<font color="red"></font>
                            </label>
                           
                           <input type="date" name="date_presentation" id="date_presentation" class="form-control " readonly placeholder="Date of Presentation if any" value="<?php echo !empty($assessmt_info)&&$assessmt_info[0]['date_presentation']!=''?$assessmt_info[0]['date_presentation']:set_value('date_presentation'); ?>" autocomplete="off">
                          </div>
                        </div>
                        
                        <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Date of Financial Bid Opening <font color="red"></font>
                            </label>
                           <input type="date" name="date_financial_bid_opening" id="date_financial_bid_opening" class="form-control " readonly placeholder="Date of Financial Bid Opening" value="<?php echo !empty($assessmt_info)&&$assessmt_info[0]['date_financial_bid_opening']!=''?$assessmt_info[0]['date_financial_bid_opening']:set_value('date_financial_bid_opening'); ?>" autocomplete="off">
                          </div>
                        </div>
                      </div>
                      
                      
                      
                      

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="exampleInputEmail1">
                              Remark by Vertical Head<font color="red"></font>
                          </label>
                         <input type="text" name="remark" id="remark" class="form-control" placeholder="Remark" value="<?php echo !empty($ass_verification)&&isset($ass_verification[0]['remark'])?$ass_verification[0]['remark']:set_value('remark'); ?>"  > 
                         
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="exampleInputEmail1">
                              Action <font color="red">*</font>
                          
                         <select id="action" name="action" class="form-control">
                            <option  <?php if(isset($ver_info) && !empty($ver_info) && $ver_info[0]['action']=='Forward') {echo 'selected="selected"' ; } ?> value="Forward">Forward</option>
                             <option  <?php if(isset($ver_info) && !empty($ver_info) && $ver_info[0]['action']=='Hold') {echo 'selected="selected"' ; } ?> value="Hold">Hold</option>
                             <option  <?php if(isset($ver_info) && !empty($ver_info) && $ver_info[0]['action']=='Cancel') {echo 'selected="selected"' ; } ?> value="Cancel">Cancel</option>
                            
                        </select>
                        <span class="text-danger" id="action_error" style="display:none"></span>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="exampleInputEmail1">
                              Assign Employee <font color="red">*</font>
                          </label>
                          <input type="text" name="assign_employee" id="assign_employee" class="form-control" placeholder="Assign Employee" value="<?php echo !empty($ass_verification_record)&&$ass_verification_record[0]['assign_employee']!=''?$ass_verification_record[0]['assign_employee']:set_value('assign_employee'); ?>" >
                          <span class="text-danger" id="assign_employee_error" style="display:none"></span>
                         
                        </div>
                      </div>
                      
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="exampleInputEmail1">
                              Employee Name <font color="red">*</font>
                          </label>
                          <?php if(!empty($page_info && $page_info[0]['vertical_submission_by']!='')) {
                        $emp_nm = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$page_info[0]['vertical_submission_by']));
                    ?>
                    <input type="text" name="assign_employee_name" class="form-control assign_employee_name" placeholder="Employee Name" value="<?php echo $emp_nm[0]['full_name']; ?>" readonly>
                    
                    <? } 
                    else
                    {?>
                          <input type="text" class="form-control assign_employee_name" value="" readonly>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  </div>
                    
                    <div class="box-footer">
                        <?php if(empty($page_info[0]['verification_date'])) { ?>
                      <button type="submit" class="btn btn-success sub_but" name="save_as_draft" id="add_tender" value="save_as_draft">Save as Draft</button>
                      <button type="submit" class="btn btn-primary sub_but" name="submit" id="add_tender" value="submit">Final Submit</button>
                      <a href="<?php echo base_url(); ?>webmanager/employee_master/user_directory" class="btn btn-primary" target="_blank"><b>Search Employee</b></a>
                      <?php }elseif(!empty($page_info[0]['verification_date'] && $ver_info[0]['action'] != 'Forward' or $ver_info[0]['final_submit']==0)) { ?>
                      <button type="submit" class="btn btn-success sub_but" name="save_as_draft" id="add_tender" value="save_as_draft">Save as Draft</button>
                      <button type="submit" class="btn btn-primary sub_but" name="submit" id="add_tender" value="submit">Final Submit</button>
                      <?php } ?>
                      </div>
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
</script>




<script>
function validateForm() 
{
    getCSRFToken();
    
  $("#name_error").hide();
  $("#emailid_error").hide();
  $("#mobile_error").hide();
  $("#type_of_lead_error").hide();
  $("#area_of_operation_error").hide();
  $("#type_of_services_error").hide();
  $("#lead_description_error").hide();
  $("#document_error").hide();
  $("#date_of_submission_bid_error").hide();
  $("#date_of_issue_error").hide();
  $("#remark_error").hide();
  $("#expected_date_submission_error").hide();
  $("#action_error").hide();
  $("#assign_employee_error").hide();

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
    
    $('#mobile_error').text('Please Enter Mobile.');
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
  
  
  var area_of_operation = $('#area_of_operation').val();
  if (area_of_operation == '' || area_of_operation ==null) 
  {
    
    $('#area_of_operation_error').text('Please Select Area of Operation.');
    $( "#area_of_operation" ).focus();
    $('#area_of_operation_error').show();
    return false;
  }
  
  
  var type_of_services = $('#type_of_services').val();
  if (type_of_services == '' || type_of_services ==null) 
  {
    
    $('#type_of_services_error').text('Please Select Type of Service.');
    $( "#type_of_services" ).focus();
    $('#type_of_services_error').show();
    return false;
  }
  
  
  
  
  
   var date_of_issue = $('#date_of_issue').val();
  if (date_of_issue == '' || date_of_issue ==null) 
  {
    $('#date_of_issue_error').text('Please Enter Date of Issue of RFP/RFQ/REOI/Inquiry.');
    $( "#date_of_issue" ).focus();
    $('#date_of_issue_error').show();
    return false;
  }
  
  var date_of_submission_bid = $('#date_of_submission_bid').val();
  if (date_of_submission_bid == '' || date_of_submission_bid ==null) 
  {
    
    $('#date_of_submission_bid_error').text('Please Enter Date of Submission of Bid/Quote.');
    $( "#date_of_submission_bid" ).focus();
    $('#date_of_submission_bid_error').show();
    return false;
  }
  
  var action = $('#action').val();
  if (action == '' || action ==null) 
  {
    
    $('#action_error').text('Please Select Action.');
    $( "#action" ).focus();
    $('#action_error').show();
    return false;
  }
  
  
  var assign_employee = $('#assign_employee').val();
  if (assign_employee == '' || assign_employee ==null) 
  {
    
    $('#assign_employee_error').text('Please Enter Assign Employee.');
    $( "#assign_employee" ).focus();
    $('#assign_employee_error').show();
    return false;
  }
}
</script>