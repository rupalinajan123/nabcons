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
border-top: 6px solid #007bff;
border-radius: 50%;
width: 60px;
height: 60px;
-webkit-animation: animate-preloader 1s linear infinite;
animation: animate-preloader 1s linear infinite;
}
</style>
<div id="preloader-loader" style="display:none;"></div>
<div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header p-3">
      <h1>
          <?php echo $page_title; ?>
          <div style="float:right; padding:2px;">
            <a  href="<?php echo $module_url_path; ?>/leads"><button class="btn bg-info margin">Back</button></a>
          </div>
      </h1> 
    </section>
    <!-- Content Header (Page header) -->
    <!-- <section class="content-header p-3">
      <h1>
       <?php echo $page_title; ?>
       <div style="float:right; padding:2px;">
      
      </div>  
      </h1>
    </section> -->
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
                    
                <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> 
                <input type="hidden" name="leadid" class="form-control" id="leadid"  value="<?php echo $page_info[0]['leadid']; ?>" >
                    <div class="box-body">
                      <div class="row">
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Name<font color="red">*</font>
                            </label>
                            <input type="text" name="name" class="form-control" id="name"  value="<?php echo $page_info[0]['name']; ?>" readonly>
                            <span class="text-danger" id="name_error" style="display:none"></span>
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Email <font color="red">*</font>
                            </label>
                            <input type="text" name="emailid" class="form-control" id="emailid"  value="<?php echo $page_info[0]['emailid']; ?>" readonly>
                            <span class="text-danger" id="emailid_error" style="display:none"></span>
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Mobile <font color="red">*</font>
                            </label>
                            <input type="text" name="mobile" class="form-control" id="mobile"  value="<?php echo $page_info[0]['mobile']; ?>" readonly>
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
                            <select name="type_of_lead" id="type_of_lead" class="form-control" >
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
                            <select name="area_of_operation" id="area_of_operation" class="form-control" >
                                <option value="">Select Sectors or Area of Operations</option>
                                <option value="Agriculture" <?php if($page_info[0]['sectors_or_area_of_operation']=='Agriculture') {echo 'selected="selected"' ; } ?>>Agriculture</option>
                                <option value="AH" <?php if($page_info[0]['sectors_or_area_of_operation']=='AH') {echo 'selected="selected"' ; } ?>>Animal Husbandry</option>
                                <option value="FP" <?php if($page_info[0]['sectors_or_area_of_operation']=='FP') {echo 'selected="selected"' ; } ?>>Food Processing</option>
                                <option value="Infrastructure" <?php if($page_info[0]['sectors_or_area_of_operation']=='Infrastructure') {echo 'selected="selected"' ; } ?>>Infrastructure (Civil)</option>
                                <option value="CC" <?php if($page_info[0]['sectors_or_area_of_operation']=='CC') {echo 'selected="selected"' ; } ?>>Climate Change</option>
                                <option value="SES" <?php if($page_info[0]['sectors_or_area_of_operation']=='SES') {echo 'selected="selected"' ; } ?>>Socio-economic studies</option>
                                <option value="SL" <?php if($page_info[0]['sectors_or_area_of_operation']=='SL') {echo 'selected="selected"' ; } ?>>Skills for livelihood</option>
                                <option value="Banking" <?php if($page_info[0]['sectors_or_area_of_operation']=='Banking') {echo 'selected="selected"' ; } ?>>Banking others (kindly mention)</option>
                              </select>
                              <span class="text-danger" id="area_of_operation_error" style="display:none"></span>
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Type of Service <font color="red">*</font>
                            </label>
                            <select name="type_of_services" id="type_of_services" class="form-control" >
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
                       <textarea type="text" placeholder="Lead Description" id="lead_descriptions" name="lead_descriptions" class="form-control ckeditor" ><?php echo set_value('lead_descriptions'); ?><?php echo $page_info[0]['lead_description']; ?></textarea>
                       <span class="text-danger" id="lead_description_error" style="display:none"></span>
                      </div>
                  
                  
                  
                    <div class="form-group">
                        
                        <label for="exampleInputEmail1"> View Lead Document</label>
                          <div class="row">
                        <?php foreach($exleadDoc as  $key => $res  ){ ?>
                        
                          <div class="col-md-4" id="exleadDoc<?php echo $res['id']; ?>">
                            <a  class="lead-prev-doc" href="<?php echo base_url(); ?>uploads/leads/document/<?php echo $res['document']; ?>" target="_blank" download><?php echo ucfirst($res['document_about']); ?></a>
                          </div>
                             
                         
                        <?php } ?>
                         </div>
                      </div>
      
                      
                      <div class="form-group addtr">
                          <div class="row">
                          <div class="col-md-6">
                              <label for="document">Document<font color="red"></font>
                              </label>
                              <br/>
                            <input type="file"   name="image[]" id="documentfile" class="custom-file-input form-control" accept=".png,.jpg,.jpeg,.pdf,.zip,.doc" value="<?php if(!empty($extraDoc)) { echo $extraDoc[0]['document']; } ?>" >
                         <input type="hidden" name="document_hidden" id="document_hidden" value="<?php if(!empty($extraDoc)) { echo $extraDoc[0]['document']; } ?>">
                         
                          </div>
                          
                          <div class="col-md-5">
                              <label for="document">Document About<font color="red"></font>
                              </label>
                              <br/>
                            <input type="text" placeholder="Enter Document About" name="default_document_about[]" class="form-control" id="default_document_about"  value="<?php echo set_value('default_document_about'); ?>" >
                            <span class="text-danger" id="default_document_about_error" style="display:none"></span>
                          </div>
                          <div class="col-md-1">
                          <a href="javascript:void(0);" class="btn btn-success appendleads1 "><span class="fa fa-plus"></span></a> 
                        </div>
                        </div>
                      </div>
                   
                      <div class="form-group ">
                      <?php if(isset($extraDoc) && !empty($extraDoc)) { ?>
                      <div class="row">
                        <?php foreach($extraDoc as  $key => $res  ){ ?>
                        
                        <div class="col-md-4" id="extraDoc<?php echo $res['id']; ?>">
                             <a class="lead-prev-doc" href="<?php echo base_url(); ?>uploads/leads/document/<?php echo $res['document']; ?>" target="_blank" download><?php echo ucfirst($res['document_about']); ?></a>
                              </div>
                        <?php } ?>
                        </div> 
                        <?php } ?>
                      </div>
                   
                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Lead Link (If Any) <font color="red">*</font>
                            </label>
                           <input type="url" name="link" id="link"   class="form-control" pattern="https?://.+" value="<?php echo isset($page_info[0]['link']) && $page_info[0]['link']!=''?$page_info[0]['link']:set_value('link'); ?>">

                           <?php if(isset($page_info[0]['link']) && $page_info[0]['link']!=''){ ?>
                           <a href="<?php echo $page_info[0]['link']; ?>" target="_blank"> Previous Link </a>
                            <?php } ?>
                          </div>
                        </div>
                        <div class="col-md-6">
                          
                        </div>
                        
                      </div>
                      
                      <div class="row leads-checklist">
                          <div class="col-md-3">
                          <div class="form-group">
                            <label for="exampleInputEmail1">Sectoral Eligibility <font color="red"></font>
                            </label>
                             <input type="checkbox" class="form-control" name="sectoral_eligibility" id="sectoral_eligibility" value="yes" <?php if(!empty($assementData) && $assementData[0]['sectoral_eligibility'] == 'yes') { echo "checked"; } ?> > 
                           
                          </div>
                          </div>
                        
                        <div class="col-md-3">
                          <div class="form-group">
                            <label for="exampleInputEmail1">Financial Eligibility <font color="red"></font></label>

                            <input type="checkbox" class="form-control" name="financial_eligibility" id="financial_eligibility" value="yes" <?php if(!empty($assementData) && $assementData[0]['financial_eligibility'] == 'yes') { echo "checked"; } ?> >
                          </div>
                        </div>
                        
                        
                        <div class="col-md-3">
                          <div class="form-group">
                            <label for="exampleInputEmail1">Experience Eligibility <font color="red"></font></label>

                            <input type="checkbox" class="form-control" name="experience_eligibility" id="experience_eligibility"  value="yes" <?php if(!empty($assementData) && $assementData[0]['experience_eligibility'] == 'yes') { echo "checked"; } ?> >
                          </div>
                        </div>
                        
                        <div class="col-md-3">
                          <div class="form-group">
                            <label for="exampleInputEmail1">Human Resource Eligibility <font color="red"></font></label>
                            <input type="checkbox" class="form-control" name="human_resource_eligibility" id="human_resource_eligibility"  value="yes" <?php if(!empty($assementData) && $assementData[0]['human_resource_eligibility'] == 'yes') { echo "checked"; } ?> >
                          </div>
                        </div>
                         
                        
                      </div>
                        
                        
                        <div class="form-group">
                        <label for="exampleInputEmail1">
                            Details <font color="red"></font>
                        </label>
                       <textarea type="text" placeholder="Details" id="details" name="details" class="form-control ckeditor" ><?php echo set_value('details'); ?><?php if(!empty($assementData)) { echo $assementData[0]['details']; } ?></textarea>
                       
                      </div>
                      
                    <div class="row">
                        <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Date of Issue of RFP/RFQ/REOI/Inquiry <font color="red">*</font>
                            </label>
                           <input type="date" name="date_of_issue" id="date_of_issue" class="form-control " placeholder="Date of Issue of RFP/RFQ/REOI/Inquiry" value="<?php echo !empty($assementData)&&$assementData[0]['date_of_issue']!=''?$assementData[0]['date_of_issue']:set_value('date_of_issue'); ?>" autocomplete="off">
                           <span class="text-danger" id="date_of_issue_error" style="display:none"></span>
                          </div>
                          
                        </div>
                        
                        <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Last Date for sending Queries to Client <font color="red"></font>
                            </label>
                           <input type="date" name="last_date_sending_query" id="last_date_sending_query" class="form-control " placeholder="Last Date for sending Queries to Client" value="<?php echo !empty($assementData)&&$assementData[0]['last_date_sending_query']!=''?$assementData[0]['last_date_sending_query']:set_value('last_date_sending_query'); ?>" autocomplete="off">
                           <span class="text-danger" id="last_date_sending_query_error" style="display:none"></span>
                          </div>
                        </div>
                    </div>
                    
                    

                    <div class="row">
                        <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Date of Pre-bid meeting if any <font color="red"></font>
                            </label>
                           <input type="date" name="date_of_prebid_meeting" id="date_of_prebid_meeting" class="form-control " placeholder="Date of Pre-bid meeting if any" value="<?php echo !empty($assementData)&&$assementData[0]['date_of_prebid_meeting']!=''?$assementData[0]['date_of_prebid_meeting']:set_value('date_of_prebid_meeting'); ?>" autocomplete="off">
                           <span class="text-danger" id="date_of_prebid_meeting_error" style="display:none"></span>
                          </div>
                        </div>
                        
                        <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Date of Submission of EMD/Tender Fees if any <font color="red"></font>
                            </label>
                           <input type="date" name="date_submission_tender" id="date_submission_tender" class="form-control " placeholder="Date of Submission of EMD/Tender Fees if any" value="<?php echo !empty($assementData)&&$assementData[0]['date_submission_tender']!=''?$assementData[0]['date_submission_tender']:set_value('date_submission_tender'); ?>" autocomplete="off">
                           <span class="text-danger" id="date_submission_tender_error" style="display:none"></span>
                          </div>
                        </div>
                    </div>
                      
                      
                      

                        <div class="row">
                        <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Date of Submission of Bid/Quote <font color="red">*</font>
                            </label>
                           <input type="date" name="date_of_submission_bid" id="date_of_submission_bid" class="form-control " placeholder="Date of Submission of Bid/Quote" value="<?php echo !empty($assementData)&&$assementData[0]['date_of_submission_bid']!=''?$assementData[0]['date_of_submission_bid']:set_value('date_of_submission_bid'); ?>" autocomplete="off">
                           <span class="text-danger" id="date_of_submission_bid_error" style="display:none"></span>
                          </div>
                        </div>
                        
                        <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Date of Technical Bid Opening <font color="red"></font>
                            </label>
                           <input type="date" name="date_technical_bid_opening" id="date_technical_bid_opening" class="form-control " placeholder="Date of Technical Bid Opening" value="<?php echo !empty($assementData)&&$assementData[0]['date_technical_bid_opening']!=''?$assementData[0]['date_technical_bid_opening']:set_value('date_technical_bid_opening'); ?>" autocomplete="off">
                           <span class="text-danger" id="date_technical_bid_opening_error" style="display:none"></span>
                          </div>
                        </div>
                      </div>
                      
                      
                      
                      
                      
                      <div class="row">
                        <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Date of Presentation if any<font color="red"></font>
                            </label>
                           
                           <input type="date" name="date_presentation" id="date_presentation" class="form-control " placeholder="Date of Presentation if any" value="<?php echo !empty($assementData)&&$assementData[0]['date_presentation']!=''?$assementData[0]['date_presentation']:set_value('date_presentation'); ?>" autocomplete="off">
                           <span class="text-danger" id="date_presentation_error" style="display:none"></span>
                          </div>
                        </div>
                        
                        <div class="col-md-6">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Date of Financial Bid Opening <font color="red"></font>
                            </label>
                           <input type="date" name="date_financial_bid_opening" id="date_financial_bid_opening" class="form-control " placeholder="Date of Financial Bid Opening" value="<?php echo !empty($assementData)&&$assementData[0]['date_financial_bid_opening']!=''?$assementData[0]['date_financial_bid_opening']:set_value('date_financial_bid_opening'); ?>" autocomplete="off">
                           <span class="text-danger" id="date_financial_bid_opening_error" style="display:none"></span>
                          </div>
                        </div>
                      </div>
                      
                      
                      
                      
                      
                      
                      <div class="row">
                        
                        <div class="col-md-6">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Action <font color="red">*</font>
                            </label>
                           <select id="action" name="action" class="form-control">
                                                  <option value="">Select Action</option>
                                                  <option  <?php if(isset($assementData) && !empty($assementData) && $assementData[0]['action']=='Forward') {echo 'selected="selected"' ; } ?> value="Forward">Forward</option>
                                                  <!--<option  <?php if(isset($assementData) && !empty($assementData) && $assementData[0]['action']=='Completed') {echo 'selected="selected"' ; } ?> value="Completed">Completed</option>-->
                                                  <option  <?php if(isset($assementData) && !empty($assementData) && $assementData[0]['action']=='Hold') {echo 'selected="selected"' ; } ?>  value="Hold">Hold</option>
                                                  <!--<option  <?php if(isset($assementData) && !empty($assementData) && $assementData[0]['action']=='Reopen') {echo 'selected="selected"' ; } ?>  value="Reopen">Reopen</option>-->
                                                  <option  <?php if(isset($assementData) && !empty($assementData) && $assementData[0]['action']=='Cancel') {echo 'selected="selected"' ; } ?> value="Cancel">Cancel</option>
                                              </select>
                                              <span class="text-danger" id="action_error" style="display:none"></span>
                          </div>
                        </div>
                      </div>

                      <div class="row">
                         <div class="col-sm-6">
                            <div class="form-group">
                        <label for="exampleInputEmail1">
                            Assign for Review Id <font color="red">*</font>
                        </label>
                       <input type="text" name="assign_employee" id="assign_employee" class="form-control"  placeholder="Assign Employee" value="<?php echo !empty($assementData)&&$assementData[0]['assign_employee']!=''?$assementData[0]['assign_employee']:set_value('assign_employee'); ?>" >
                       <span class="text-danger" id="assign_employee_error" style="display:none"></span>
                          <div class="text-danger"></div>

                       </div>
                         </div>
                         <div class="col-sm-6">
                            <div class="form-group">
                        <label for="exampleInputEmail1">
                            Employee Name <font color="red">*</font>
                        </label>
                        <input type="text" name="assign_employee_name" id="assign_employee_name" class="form-control assign_employee_name" placeholder="Employee Name" value="" readonly>
                        <div class="text-danger"></div>
                       </div>
                         </div>
                       </div>
                  </div>
                    
                 
                    <div class="clearfix">&nbsp;</div>
                      <div class="box-footer">
                          <?php if(empty($page_info[0]['assesment_date'])) { ?>
                        <button type="submit" class="btn btn-success sub_but" name="save_as_draft" id="add_tender" value="save_as_draft">Save as Draft</button>
                        <button type="submit" class="btn btn-primary sub_but" name="submit" id="add_tender" value="submit">Final Submit</button>
                        <?php }elseif(!empty($page_info[0]['assesment_date'] && $assementData[0]['action'] != 'Forward')) { ?>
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

function validateForm() 
{
  $("#name_error").hide();
  $("#emailid_error").hide();
  $("#mobile_error").hide();
  $("#type_of_lead_error").hide();
  $("#area_of_operation_error").hide();
  $("#type_of_services_error").hide();
  $("#lead_description_error").hide();
  $("#date_of_submission_bid_error").hide();
  $("#date_of_issue_error").hide();
  $("#last_date_sending_query_error").hide();
  $("#date_of_prebid_meeting_error").hide();
  $("#date_submission_tender_error").hide();
  $("#date_technical_bid_opening_error").hide();
  $("#date_presentation_error").hide();
  $("#date_financial_bid_opening_error").hide();
  $("#default_document_about_error").hide();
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
    
    $('#type_of_services_error').text('Please Select Type of Services.');
    $( "#type_of_services" ).focus();
    $('#type_of_services_error').show();
    return false;
  }
  
  
  var lead_descriptions = $('#lead_descriptions').val();
  if (lead_descriptions == '' || lead_descriptions ==null) 
  {
    
    $('#lead_description_error').text('Please Enter Lead Description.');
    $( "#lead_descriptions" ).focus();
    $('#lead_description_error').show();
    return false;
  }
  
  var documentfile = $('#documentfile').val();
  if (!(documentfile == '' || documentfile == null))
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
  
  
  var date_of_issue = $('#date_of_issue').val();
  if (date_of_issue == '' || date_of_issue ==null) 
  {
    
    $('#date_of_issue_error').text('Please Enter Date of Issue of RFP/RFQ/REOI/Inquiry.');
    $( "#date_of_issue" ).focus();
    $('#date_of_issue_error').show();
    return false;
  }
  
  
  var last_date_sending_query = $('#last_date_sending_query').val();
  if ((date_of_issue != '' || date_of_issue != null) && (!(last_date_sending_query == '' || last_date_sending_query == null)))
  {
    if(last_date_sending_query<date_of_issue)
    {
        $('#last_date_sending_query_error').text('Last Date for sending Queries should be Greater than Date of Issue of RFP/RFQ/REOI/Inquiry.');
        $( "#last_date_sending_query" ).focus();
        $('#last_date_sending_query_error').show();
        return false;
    }
  }
  
  // Validation for Prebid Meeting Start
  
  var date_of_prebid_meeting = $('#date_of_prebid_meeting').val();
  if ((date_of_issue != '' || date_of_issue != null) && (!(date_of_prebid_meeting == '' || date_of_prebid_meeting == null))) 
  {
    if(date_of_prebid_meeting<date_of_issue)
    {
        $('#date_of_prebid_meeting_error').text('Prebid Meeting should be Greater than Date of Issue of RFP/RFQ/REOI/Inquiry.');
        $( "#date_of_prebid_meeting" ).focus();
        $('#date_of_prebid_meeting_error').show();
        return false;
    }
  }
  
  
  
  if ((last_date_sending_query != '' || last_date_sending_query != null) && (!(date_of_prebid_meeting == '' || date_of_prebid_meeting == null)))
  {
    if(date_of_prebid_meeting<last_date_sending_query)
    {
        $('#date_of_prebid_meeting_error').text('Prebid Meeting should be Greater than Last Date for sending Queries.');
        $( "#date_of_prebid_meeting" ).focus();
        $('#date_of_prebid_meeting_error').show();
        return false;
    }
  }
  
  
  
  
  // Validation for Prebid Meeting End
  
  // Code for Date Submission Tender Start
  var date_submission_tender = $('#date_submission_tender').val();
  if ((date_of_issue != '' || date_of_issue != null) && (!(date_submission_tender == '' || date_submission_tender == null))) 
  {
    if(date_submission_tender<date_of_issue)
    {
        $('#date_submission_tender_error').text('Date of Submission of EMD/Tender should be Greater than Date of Issue of RFP/RFQ/REOI/Inquiry.');
        $( "#date_submission_tender" ).focus();
        $('#date_submission_tender_error').show();
        return false;
    }
  }
  
  
  
  if ((last_date_sending_query != '' || last_date_sending_query != null) && (!(date_submission_tender == '' || date_submission_tender == null)))
  {
    if(date_submission_tender<last_date_sending_query)
    {
        $('#date_submission_tender_error').text('Date of Submission of EMD/Tender should be Greater than Last Date for sending Queries.');
        $( "#date_submission_tender" ).focus();
        $('#date_submission_tender_error').show();
        return false;
    }
  }
  
  
  if ((date_of_prebid_meeting != '' || date_of_prebid_meeting != null) && (!(date_submission_tender == '' || date_submission_tender == null)))
  {
    if(date_submission_tender<date_of_prebid_meeting)
    {
        $('#date_submission_tender_error').text('Date of Submission of EMD/Tender should be Greater than Date of Pre-bid meeting.');
        $( "#date_submission_tender" ).focus();
        $('#date_submission_tender_error').show();
        return false;
    }
  }
  
  // Code for Date Submission Tender End
  
  var date_of_submission_bid = $('#date_of_submission_bid').val();
  if (date_of_submission_bid == '' || date_of_submission_bid ==null) 
  {
    
    $('#date_of_submission_bid_error').text('Please Enter Date of Submission of Bid/Quote.');
    $( "#date_of_submission_bid" ).focus();
    $('#date_of_submission_bid_error').show();
    return false;
  }
  
  
  // Code for Date of Submission of Bid/Quote Start
  
  if ((date_of_issue != '' || date_of_issue != null) && (!(date_of_submission_bid == '' || date_of_submission_bid == null))) 
  {
    if(date_of_submission_bid<date_of_issue)
    {
        $('#date_of_submission_bid_error').text('Date of Submission of Bid/Quote should be Greater than Date of Issue of RFP/RFQ/REOI/Inquiry.');
        $( "#date_of_submission_bid" ).focus();
        $('#date_of_submission_bid_error').show();
        return false;
    }
  }
  
  if ((last_date_sending_query != '' || last_date_sending_query != null) && (!(date_of_submission_bid == '' || date_of_submission_bid == null))) 
  {
    if(date_of_submission_bid<last_date_sending_query)
    {
        $('#date_of_submission_bid_error').text('Date of Submission of Bid/Quote should be Greater than Last Date for sending Queries.');
        $( "#date_of_submission_bid" ).focus();
        $('#date_of_submission_bid_error').show();
        return false;
    }
  }
  
  
  if ((date_of_prebid_meeting != '' || date_of_prebid_meeting != null) && (!(date_of_submission_bid == '' || date_of_submission_bid == null))) 
  {
    if(date_of_submission_bid<date_of_prebid_meeting)
    {
        $('#date_of_submission_bid_error').text('Date of Submission of Bid/Quote should be Greater than Date of Pre-bid meeting.');
        $( "#date_of_submission_bid" ).focus();
        $('#date_of_submission_bid_error').show();
        return false;
    }
  }
  
  if ((date_submission_tender != '' || date_submission_tender != null) && (!(date_of_submission_bid == '' || date_of_submission_bid == null))) 
  {
    if(date_of_submission_bid<date_submission_tender)
    {
        $('#date_of_submission_bid_error').text('Date of Submission of Bid/Quote should be Greater than Date of Submission of EMD/Tender.');
        $( "#date_of_submission_bid" ).focus();
        $('#date_of_submission_bid_error').show();
        return false;
    }
  }
  
  // Code for Date of Submission of Bid/Quote End
  
  
  // Code for Date of Technical Bid Opening Start
  var date_technical_bid_opening = $('#date_technical_bid_opening').val();

  if ((date_of_issue != '' || date_of_issue != null) && (!(date_technical_bid_opening == '' || date_technical_bid_opening == null))) 
  {
    if(date_technical_bid_opening<date_of_issue)
    {
        $('#date_technical_bid_opening_error').text('Date of Technical Bid Opening should be Greater than Date of Issue of RFP/RFQ/REOI/Inquiry.');
        $( "#date_technical_bid_opening" ).focus();
        $('#date_technical_bid_opening_error').show();
        return false;
    }
  }
  
  if ((last_date_sending_query != '' || last_date_sending_query != null) && (!(date_technical_bid_opening == '' || date_technical_bid_opening == null))) 
  {
    if(date_technical_bid_opening<last_date_sending_query)
    {
        $('#date_technical_bid_opening_error').text('Date of Technical Bid Opening should be Greater than Last Date for sending Queries.');
        $( "#date_technical_bid_opening" ).focus();
        $('#date_technical_bid_opening_error').show();
        return false;
    }
  }
  
  if ((date_of_prebid_meeting != '' || date_of_prebid_meeting != null) && (!(date_technical_bid_opening == '' || date_technical_bid_opening == null))) 
  {
    if(date_technical_bid_opening<date_of_prebid_meeting)
    {
        $('#date_technical_bid_opening_error').text('Date of Technical Bid Opening should be Greater than Date of Pre-bid meeting.');
        $( "#date_technical_bid_opening" ).focus();
        $('#date_technical_bid_opening_error').show();
        return false;
    }
  }
  
  if ((date_submission_tender != '' || date_submission_tender != null) && (!(date_technical_bid_opening == '' || date_technical_bid_opening == null))) 
  {
    if(date_technical_bid_opening<date_submission_tender)
    {
        $('#date_technical_bid_opening_error').text('Date of Technical Bid Opening should be Greater than Date of Submission of EMD/Tender.');
        $( "#date_technical_bid_opening" ).focus();
        $('#date_technical_bid_opening_error').show();
        return false;
    }
  }
  
  if ((date_of_submission_bid != '' || date_of_submission_bid != null) && (!(date_technical_bid_opening == '' || date_technical_bid_opening == null))) 
  {
    if(date_technical_bid_opening<date_of_submission_bid)
    {
        $('#date_technical_bid_opening_error').text('Date of Technical Bid Opening should be Greater than Date of Submission of Bid/Quote.');
        $( "#date_technical_bid_opening" ).focus();
        $('#date_technical_bid_opening_error').show();
        return false;
    }
  }
  
  
  
  // Code for Date of Technical Bid Opening End
  
  
  
  
  // Code for Date of Presentation Start
  var date_presentation = $('#date_presentation').val();
  if ((date_of_issue != '' || date_of_issue != null) && (!(date_presentation == '' || date_presentation == null))) 
  {
    if(date_presentation<date_of_issue)
    {
        $('#date_presentation_error').text('Date of Presentation should be Greater than Date of Issue of RFP/RFQ/REOI/Inquiry.');
        $( "#date_presentation" ).focus();
        $('#date_presentation_error').show();
        return false;
    }
  }
  
  
  if ((last_date_sending_query != '' || last_date_sending_query != null) && (!(date_presentation == '' || date_presentation == null))) 
  {
    if(date_presentation<last_date_sending_query)
    {
        $('#date_presentation_error').text('Date of Presentation should be Greater than Last Date for sending Queries.');
        $( "#date_presentation" ).focus();
        $('#date_presentation_error').show();
        return false;
    }
  }
  
  if ((date_of_prebid_meeting != '' || date_of_prebid_meeting != null) && (!(date_presentation == '' || date_presentation == null))) 
  {
    if(date_presentation<date_of_prebid_meeting)
    {
        $('#date_presentation_error').text('Date of Presentation should be Greater than Date of Pre-bid meeting.');
        $( "#date_presentation" ).focus();
        $('#date_presentation_error').show();
        return false;
    }
  }
  
  if ((date_submission_tender != '' || date_submission_tender != null) && (!(date_presentation == '' || date_presentation == null))) 
  {
    if(date_presentation<date_submission_tender)
    {
        $('#date_presentation_error').text('Date of Presentation should be Greater than Date of Submission of EMD/Tender.');
        $( "#date_presentation" ).focus();
        $('#date_presentation_error').show();
        return false;
    }
  }
  
  if ((date_of_submission_bid != '' || date_of_submission_bid != null) && (!(date_presentation == '' || date_presentation == null))) 
  {
    if(date_presentation<date_of_submission_bid)
    {
        $('#date_presentation_error').text('Date of Presentation should be Greater than Date of Submission of Bid/Quote.');
        $( "#date_presentation" ).focus();
        $('#date_presentation_error').show();
        return false;
    }
  }
  
  if ((date_technical_bid_opening != '' || date_technical_bid_opening != null) && (!(date_presentation == '' || date_presentation == null))) 
  {
    if(date_presentation<date_technical_bid_opening)
    {
        $('#date_presentation_error').text('Date of Presentation should be Greater than Date of Technical Bid Opening.');
        $( "#date_presentation" ).focus();
        $('#date_presentation_error').show();
        return false;
    }
  }
  
  
  // Code for Date of Presentation End
  
  
  
  
  
  
  
  
  
  // Code for Date of Financial Bid Opening Start
  
  var date_financial_bid_opening = $('#date_financial_bid_opening').val();
  if ((date_of_issue != '' || date_of_issue != null) && (!(date_financial_bid_opening == '' || date_financial_bid_opening == null))) 
  {
    if(date_financial_bid_opening<date_of_issue)
    {
        $('#date_financial_bid_opening_error').text('Date of Financial Bid Opening should be Greater than Date of Issue of RFP/RFQ/REOI/Inquiry.');
        $( "#date_financial_bid_opening" ).focus();
        $('#date_financial_bid_opening_error').show();
        return false;
    }
  }
  
  
  if ((last_date_sending_query != '' || last_date_sending_query != null) && (!(date_financial_bid_opening == '' || date_financial_bid_opening == null))) 
  {
    if(date_financial_bid_opening<last_date_sending_query)
    {
        $('#date_financial_bid_opening_error').text('Date of Financial Bid Opening should be Greater than Last Date for sending Queries.');
        $( "#date_financial_bid_opening" ).focus();
        $('#date_financial_bid_opening_error').show();
        return false;
    }
  }
  
  if ((date_of_prebid_meeting != '' || date_of_prebid_meeting != null) && (!(date_financial_bid_opening == '' || date_financial_bid_opening == null))) 
  {
    if(date_financial_bid_opening<date_of_prebid_meeting)
    {
        $('#date_financial_bid_opening_error').text('Date of Financial Bid Opening should be Greater than Date of Pre-bid meeting.');
        $( "#date_financial_bid_opening" ).focus();
        $('#date_financial_bid_opening_error').show();
        return false;
    }
  }
  
  if ((date_submission_tender != '' || date_submission_tender != null) && (!(date_financial_bid_opening == '' || date_financial_bid_opening == null))) 
  {
    if(date_financial_bid_opening<date_submission_tender)
    {
        $('#date_financial_bid_opening_error').text('Date of Financial Bid Opening should be Greater than Date of Submission of EMD/Tender.');
        $( "#date_financial_bid_opening" ).focus();
        $('#date_financial_bid_opening_error').show();
        return false;
    }
  }
  
  if ((date_of_submission_bid != '' || date_of_submission_bid != null) && (!(date_financial_bid_opening == '' || date_financial_bid_opening == null))) 
  {
    if(date_financial_bid_opening<date_of_submission_bid)
    {
        $('#date_financial_bid_opening_error').text('Date of Financial Bid Opening should be Greater than Date of Submission of Bid/Quote.');
        $( "#date_financial_bid_opening" ).focus();
        $('#date_financial_bid_opening_error').show();
        return false;
    }
  }
  
  if ((date_technical_bid_opening != '' || date_technical_bid_opening != null) && (!(date_financial_bid_opening == '' || date_financial_bid_opening == null))) 
  {
    if(date_financial_bid_opening<date_technical_bid_opening)
    {
        $('#date_financial_bid_opening_error').text('Date of Financial Bid Opening should be Greater than Date of Technical Bid Opening.');
        $( "#date_financial_bid_opening" ).focus();
        $('#date_financial_bid_opening_error').show();
        return false;
    }
  }
  
  if ((date_presentation != '' || date_presentation != null) && (!(date_financial_bid_opening == '' || date_financial_bid_opening == null))) 
  {
    if(date_financial_bid_opening<date_presentation)
    {
        $('#date_financial_bid_opening_error').text('Date of Financial Bid Opening should be Greater than Date of Presentation.');
        $( "#date_financial_bid_opening" ).focus();
        $('#date_financial_bid_opening_error').show();
        return false;
    }
  }
  
  
  // Code for Date of Financial Bid Opening End
  
  
  
  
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

$(document).ready(function()
  {
      var countLeads = 1;   
      $(".appendleads1").click(function(){
        // $(".addtr").after('<div class="form-group rm-' + countLeads + '"> <div class="custom-file"><input type="file" name="image[]" class="imagecls custom-file-label" required/>  <label  for="exampleInputFile">Choose file</label><input type="text" name="document_about[]" placeholder="Enter Document About" class="custom-file-label" required/><div class="" style="float: right;"><a href="javascript:void(0);" class="btn btn-danger removeleads1" data-id="' + countLeads + '"><span class="fa fa-minus"></span></a></div></div><span class="file_error_image"></span></div>');
        // $(".addtr").after('<div class="form-group rm-' + countLeads + '"> <div class="custom-file"><input type="file" name="image[]" class="imagecls custom-file-label" required/>  <label  for="exampleInputFile">Choose file</label><div class="custom-file"><input type="text" name="default_document_about[]" placeholder="Enter Document About" class="custom-file-label" required/>  <label  for="exampleInputFile">Choose file</label></div><div class="" style="float: right;"><a href="javascript:void(0);" class="btn btn-danger removeleads1" data-id="' + countLeads + '"><span class="fa fa-minus"></span></a></div></div><span class="file_error_image"></span></div>');
        $(".addtr").after('<div class="row rm-' + countLeads + '"><div class="col-md-6"><div class="form-group"><label for="document">Document<font color="red">*</font></label><br/><input type="file" name="image[]" class="imagecls form-control" required/></div></div><div class="col-md-5"><div class="form-group"><label for="document">Document About<font color="red">*</font></label><input type="text" name="default_document_about[]" placeholder="Enter Document About" class="form-control" required/></div></div><div class="col-md-1"><div class="" style="float: right;"><a href="javascript:void(0);" class="btn btn-danger removeleads1" data-id="' + countLeads + '"><span class="fa fa-minus"></span></a></div></div></div>');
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
   